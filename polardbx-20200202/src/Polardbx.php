<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardbx\V20200202;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AlignStoragePrimaryAzoneRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AlignStoragePrimaryAzoneResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateColdDataVolumeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateColdDataVolumeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateContext0PublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateContext0PublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateContextDBPublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateContextDBPublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateInstancePublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateInstancePublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateMem0PublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocateMem0PublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocatePxfsPublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AllocatePxfsPublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AttachColumnarInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\AttachColumnarInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CancelActiveOperationTasksRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CancelActiveOperationTasksResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CheckCloudResourceAuthorizedRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CheckCloudResourceAuthorizedResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CheckHealthRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CheckHealthResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CheckSqlAuditSlsStatusRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CheckSqlAuditSlsStatusResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CloseEngineMigrationRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CloseEngineMigrationResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ConfirmNoConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ConfirmNoConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateBackupRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateBackupResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateContext0Request;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateContext0Response;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateContextDBRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateContextDBResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateCustomEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateCustomEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDataImportTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDataImportTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBInstanceShrinkRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateDBResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateGatewayConsumerForPolarDBXRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateGatewayConsumerForPolarDBXResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateGdnInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateGdnInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateGdnStandbyMemberRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateGdnStandbyMemberResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateMem0Request;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateMem0Response;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateOpenSearchAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateOpenSearchAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateOpenSearchRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateOpenSearchResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateOpenSearchWhitelistGroupRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateOpenSearchWhitelistGroupResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePolardbxSupabaseInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePolardbxSupabaseInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsAccessTokenRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsAccessTokenResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsTenantRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsTenantResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsUserRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfsUserResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfuseRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreatePxfuseResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateRplInspectionTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateRplInspectionTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateServiceAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateServiceAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSQLEvaluateTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSQLEvaluateTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateStoragePoolRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateStoragePoolResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateStructureImportTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateStructureImportTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSubCNInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSubCNInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSupabaseNetTypeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSupabaseNetTypeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSuperAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateSuperAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateTransformOperationRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\CreateTransformOperationResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteContext0Request;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteContext0Response;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteContextDBRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteContextDBResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteCustomEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteCustomEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteDBInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteDBInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteDBRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteDBResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteEvaluateAndImportTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteEvaluateAndImportTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteGdnInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteGdnInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteMem0Request;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteMem0Response;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteOpenSearchAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteOpenSearchAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteOpenSearchRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteOpenSearchResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteOpenSearchWhitelistGroupRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteOpenSearchWhitelistGroupResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePolardbxSupabaseInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePolardbxSupabaseInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePxfsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePxfsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePxfsUserRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePxfsUserResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePxfuseRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeletePxfuseResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteServiceAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteServiceAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteSubCNInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteSubCNInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteSupabaseNetTypeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DeleteSupabaseNetTypeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeAccountListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeAccountListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeActiveOperationMaintainConfRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeActiveOperationMaintainConfResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeActiveOperationTaskCountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeActiveOperationTaskCountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeActiveOperationTasksRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeActiveOperationTasksResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeArchiveTableListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeArchiveTableListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeAvailableCrossRegionsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeAvailableCrossRegionsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBackupPolicyRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBackupPolicyResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBackupSetListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBackupSetListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBackupSetRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBackupSetResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBinaryLogListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeBinaryLogListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCdcClassListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCdcClassListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCdcInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCdcInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCdcVersionListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCdcVersionListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCharacterSetRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCharacterSetResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColdDataBasicInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColdDataBasicInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColumnarClassListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColumnarClassListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColumnarInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColumnarInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColumnarVersionListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeColumnarVersionListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeComponentPropetiesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeComponentPropetiesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContext0ConfigRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContext0ConfigResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContext0InfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContext0InfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContext0SecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContext0SecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContextDBConfigRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContextDBConfigResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContextDBInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContextDBInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContextDBSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeContextDBSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCustomEndpointListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeCustomEndpointListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDataImportTaskInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDataImportTaskInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceAttributeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceAttributeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceConfigRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceConfigResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceHARequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceHAResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstancesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstancesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceSSLRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceSSLResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceTDERequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceTDEResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceTopologyRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceTopologyResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceViaEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBInstanceViaEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDbListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDbListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBNodePerformanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDBNodePerformanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDistributeTableListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeDistributeTableListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEnabledCrossRegionsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEnabledCrossRegionsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEvaluateAndImportTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEvaluateAndImportTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEvaluateAndImportTasksRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEvaluateAndImportTasksResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEventsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeEventsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeGdnInstancesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeGdnInstancesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeMem0InfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeMem0InfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeMem0SecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeMem0SecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenBackupSetRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenBackupSetResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchAccountInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchAccountInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchConnectionInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchConnectionInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchInstancesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchInstancesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchNodesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchNodesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchResourceUsageRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchResourceUsageResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchTopologyRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchTopologyResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchWhitelistsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeOpenSearchWhitelistsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeParameterGroupsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeParameterGroupsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeParametersRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeParametersResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeParameterTemplatesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeParameterTemplatesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePolarxDataNodesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePolarxDataNodesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsAccessTokensRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsAccessTokensResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsTenantRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsTenantResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsUsersRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfsUsersResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfuseInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfuseInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfuseSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribePxfuseSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRdsVpcsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRdsVpcsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRdsVswitchesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRdsVswitchesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRplInspectionTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeRplInspectionTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeScaleOutMigrateTaskListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeScaleOutMigrateTaskListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeServiceAccountRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeServiceAccountResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeShowStorageInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeShowStorageInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSlowLogRecordsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSlowLogRecordsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSqlAuditInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSqlAuditInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSqlFlashbackTaskListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSqlFlashbackTaskListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeStoragePoolInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeStoragePoolInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeStructureImportTaskInfoRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeStructureImportTaskInfoResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseApiKeyRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseApiKeyResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseInstanceAttributeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseInstanceAttributeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseInstancesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseInstancesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseIpWhitelistRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeSupabaseIpWhitelistResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeTagsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeTagsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeTasksRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeTasksResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeTransformStatusRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeTransformStatusResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeUserEncryptionKeyListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DescribeUserEncryptionKeyListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DisableOpenSearchPublicEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DisableOpenSearchPublicEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DisableRightsSeparationRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DisableRightsSeparationResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DisableSqlAuditRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\DisableSqlAuditResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\EnableOpenSearchPublicEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\EnableOpenSearchPublicEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\EnableRightsSeparationRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\EnableRightsSeparationResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\EnableSqlAuditRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\EnableSqlAuditResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ExecuteMetaQueryRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ExecuteMetaQueryResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ListPxfsTenantsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ListPxfsTenantsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\MigrateDBInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\MigrateDBInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyAccountDescriptionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyAccountDescriptionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyAccountPrivilegeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyAccountPrivilegeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyActiveOperationMaintainConfRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyActiveOperationMaintainConfResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyActiveOperationTasksRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyActiveOperationTasksResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyCdcClassRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyCdcClassResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyColumnarClassRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyColumnarClassResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyContext0SecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyContext0SecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyContextDBSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyContextDBSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyCustomEndpointNetRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyCustomEndpointNetResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyCustomEndpointRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyCustomEndpointResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDatabaseDescriptionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDatabaseDescriptionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceClassRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceClassResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceConfigRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceConfigResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceConnectionStringRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceConnectionStringResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceDescriptionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceDescriptionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceMaintainTimeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceMaintainTimeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceVipRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyDBInstanceVipResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyEngineMigrationRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyEngineMigrationResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyMem0SecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyMem0SecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyOpenSearchAccessProtocolRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyOpenSearchAccessProtocolResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyOpenSearchClassRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyOpenSearchClassResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyOpenSearchWhitelistGroupRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyOpenSearchWhitelistGroupResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyParameterRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyParameterResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyPxfsSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyPxfsSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyPxfsTenantQuotaRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyPxfsTenantQuotaResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyPxfuseSecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifyPxfuseSecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifySecurityIpsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifySecurityIpsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifySupabaseDashboardPasswordRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifySupabaseDashboardPasswordResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifySupabaseSecurityIPListRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ModifySupabaseSecurityIPListResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\PreCheckSqlFlashbackTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\PreCheckSqlFlashbackTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\QueryColumnarLogRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\QueryColumnarLogResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\QueryColumnarLogSSERequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\QueryColumnarLogSSEResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\QueryShowRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\QueryShowResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RefreshImportMetaRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RefreshImportMetaResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseColdDataVolumeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseColdDataVolumeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseContext0PublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseContext0PublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseContextDBPublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseContextDBPublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseInstancePublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseInstancePublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseMem0PublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleaseMem0PublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleasePxfsPublicConnectionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ReleasePxfsPublicConnectionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetAccountPasswordRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetAccountPasswordResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetAccountPasswordRestrictRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetAccountPasswordRestrictResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetMem0AccountPasswordRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetMem0AccountPasswordResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetOpenSearchPasswordRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ResetOpenSearchPasswordResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartDataImportTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartDataImportTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartDBInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartDBInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartOpenSearchRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartOpenSearchResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartPxfsRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartPxfsResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartSupabaseInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestartSupabaseInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestoreDBInstanceRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RestoreDBInstanceResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RevokePxfsAccessTokenRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\RevokePxfsAccessTokenResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ScaleInOpenSearchRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ScaleInOpenSearchResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ScaleOutOpenSearchRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\ScaleOutOpenSearchResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SkipCurrentStepRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SkipCurrentStepResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\StartSwitchDatabaseRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\StartSwitchDatabaseResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\StopDataImportTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\StopDataImportTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SubmitSqlFlashbackTaskRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SubmitSqlFlashbackTaskResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SwitchDBInstanceHARequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SwitchDBInstanceHAResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SwitchGdnMemberRoleRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\SwitchGdnMemberRoleResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateBackupPolicyRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateBackupPolicyResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateCustinsParamRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateCustinsParamResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateDBInstanceSSLRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateDBInstanceSSLResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateDBInstanceTDERequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdateDBInstanceTDEResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdatePolarDBXInstanceNodeRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpdatePolarDBXInstanceNodeResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradeCDCVersionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradeCDCVersionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradeColumnarVersionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradeColumnarVersionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradeDBInstanceKernelVersionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradeDBInstanceKernelVersionResponse;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradePxfsVersionRequest;
use AlibabaCloud\SDK\Polardbx\V20200202\Models\UpgradePxfsVersionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Polardbx extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'polardbx';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-1' => 'polardbx.aliyuncs.com',
            'ap-northeast-2-pop' => 'polardbx.aliyuncs.com',
            'ap-south-1' => 'polardbx.aliyuncs.com',
            'ap-southeast-2' => 'polardbx.aliyuncs.com',
            'ap-southeast-3' => 'polardbx.aliyuncs.com',
            'ap-southeast-5' => 'polardbx.aliyuncs.com',
            'cn-beijing-finance-1' => 'polardbx.aliyuncs.com',
            'cn-beijing-finance-pop' => 'polardbx.aliyuncs.com',
            'cn-beijing-gov-1' => 'polardbx.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'polardbx.aliyuncs.com',
            'cn-edge-1' => 'polardbx.aliyuncs.com',
            'cn-fujian' => 'polardbx.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-finance' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'polardbx.aliyuncs.com',
            'cn-hangzhou-test-306' => 'polardbx.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'polardbx.aliyuncs.com',
            'cn-huhehaote-nebula-1' => 'polardbx.aliyuncs.com',
            'cn-north-2-gov-1' => 'polardbx.aliyuncs.com',
            'cn-qingdao-nebula' => 'polardbx.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'polardbx.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'polardbx.aliyuncs.com',
            'cn-shanghai-finance-1' => 'polardbx.aliyuncs.com',
            'cn-shanghai-inner' => 'polardbx.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'polardbx.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'polardbx.aliyuncs.com',
            'cn-shenzhen-inner' => 'polardbx.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'polardbx.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'polardbx.aliyuncs.com',
            'cn-wuhan' => 'polardbx.aliyuncs.com',
            'cn-wulanchabu' => 'polardbx.aliyuncs.com',
            'cn-yushanfang' => 'polardbx.aliyuncs.com',
            'cn-zhangbei' => 'polardbx.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'polardbx.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'polardbx.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'polardbx.aliyuncs.com',
            'eu-central-1' => 'polardbx.aliyuncs.com',
            'eu-west-1' => 'polardbx.aliyuncs.com',
            'eu-west-1-oxs' => 'polardbx.aliyuncs.com',
            'me-east-1' => 'polardbx.aliyuncs.com',
            'rus-west-1-pop' => 'polardbx.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('polardbx', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Aligns the primary zone of the storage nodes of a PolarDB-X instance.
     *
     * @param request - AlignStoragePrimaryAzoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AlignStoragePrimaryAzoneResponse
     *
     * @param AlignStoragePrimaryAzoneRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return AlignStoragePrimaryAzoneResponse
     */
    public function alignStoragePrimaryAzoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->storageInstanceName) {
            @$query['StorageInstanceName'] = $request->storageInstanceName;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        if (null !== $request->switchTimeMode) {
            @$query['SwitchTimeMode'] = $request->switchTimeMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AlignStoragePrimaryAzone',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AlignStoragePrimaryAzoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Aligns the primary zone of the storage nodes of a PolarDB-X instance.
     *
     * @param request - AlignStoragePrimaryAzoneRequest
     *
     * @returns AlignStoragePrimaryAzoneResponse
     *
     * @param AlignStoragePrimaryAzoneRequest $request
     *
     * @return AlignStoragePrimaryAzoneResponse
     */
    public function alignStoragePrimaryAzone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->alignStoragePrimaryAzoneWithOptions($request, $runtime);
    }

    /**
     * Calls the AllocateColdDataVolume operation.
     *
     * @param request - AllocateColdDataVolumeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateColdDataVolumeResponse
     *
     * @param AllocateColdDataVolumeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return AllocateColdDataVolumeResponse
     */
    public function allocateColdDataVolumeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateColdDataVolume',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateColdDataVolumeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the AllocateColdDataVolume operation.
     *
     * @param request - AllocateColdDataVolumeRequest
     *
     * @returns AllocateColdDataVolumeResponse
     *
     * @param AllocateColdDataVolumeRequest $request
     *
     * @return AllocateColdDataVolumeResponse
     */
    public function allocateColdDataVolume($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateColdDataVolumeWithOptions($request, $runtime);
    }

    /**
     * Enables public network access for a specified physical ReplicaSet of the context service.
     *
     * @remarks
     * This operation confirms that no active connections exist before rolling back a task to ensure operational security.
     *
     * @param request - AllocateContext0PublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateContext0PublicConnectionResponse
     *
     * @param AllocateContext0PublicConnectionRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return AllocateContext0PublicConnectionResponse
     */
    public function allocateContext0PublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStringPrefix) {
            @$query['ConnectionStringPrefix'] = $request->connectionStringPrefix;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateContext0PublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateContext0PublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables public network access for a specified physical ReplicaSet of the context service.
     *
     * @remarks
     * This operation confirms that no active connections exist before rolling back a task to ensure operational security.
     *
     * @param request - AllocateContext0PublicConnectionRequest
     *
     * @returns AllocateContext0PublicConnectionResponse
     *
     * @param AllocateContext0PublicConnectionRequest $request
     *
     * @return AllocateContext0PublicConnectionResponse
     */
    public function allocateContext0PublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateContext0PublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Enables a public network connection for a ContextDB-X service ReplicaSet.
     *
     * @remarks
     * This operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - AllocateContextDBPublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateContextDBPublicConnectionResponse
     *
     * @param AllocateContextDBPublicConnectionRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return AllocateContextDBPublicConnectionResponse
     */
    public function allocateContextDBPublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStringPrefix) {
            @$query['ConnectionStringPrefix'] = $request->connectionStringPrefix;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateContextDBPublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateContextDBPublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a public network connection for a ContextDB-X service ReplicaSet.
     *
     * @remarks
     * This operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - AllocateContextDBPublicConnectionRequest
     *
     * @returns AllocateContextDBPublicConnectionResponse
     *
     * @param AllocateContextDBPublicConnectionRequest $request
     *
     * @return AllocateContextDBPublicConnectionResponse
     */
    public function allocateContextDBPublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateContextDBPublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Calls the AllocateInstancePublicConnection operation to create a public IP address.
     *
     * @param request - AllocateInstancePublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateInstancePublicConnectionResponse
     *
     * @param AllocateInstancePublicConnectionRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return AllocateInstancePublicConnectionResponse
     */
    public function allocateInstancePublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStringPrefix) {
            @$query['ConnectionStringPrefix'] = $request->connectionStringPrefix;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceClusterName) {
            @$query['InstanceClusterName'] = $request->instanceClusterName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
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
            'action' => 'AllocateInstancePublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateInstancePublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the AllocateInstancePublicConnection operation to create a public IP address.
     *
     * @param request - AllocateInstancePublicConnectionRequest
     *
     * @returns AllocateInstancePublicConnectionResponse
     *
     * @param AllocateInstancePublicConnectionRequest $request
     *
     * @return AllocateInstancePublicConnectionResponse
     */
    public function allocateInstancePublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateInstancePublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Enables the public domain name for a Mem0 instance.
     *
     * @remarks
     * This operation verifies that no active connections exist before rolling back a task to ensure operational security.
     *
     * @param request - AllocateMem0PublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateMem0PublicConnectionResponse
     *
     * @param AllocateMem0PublicConnectionRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return AllocateMem0PublicConnectionResponse
     */
    public function allocateMem0PublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStringPrefix) {
            @$query['ConnectionStringPrefix'] = $request->connectionStringPrefix;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateMem0PublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateMem0PublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the public domain name for a Mem0 instance.
     *
     * @remarks
     * This operation verifies that no active connections exist before rolling back a task to ensure operational security.
     *
     * @param request - AllocateMem0PublicConnectionRequest
     *
     * @returns AllocateMem0PublicConnectionResponse
     *
     * @param AllocateMem0PublicConnectionRequest $request
     *
     * @return AllocateMem0PublicConnectionResponse
     */
    public function allocateMem0PublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateMem0PublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Enables a public network connection for PXFS.
     *
     * @remarks
     * Enables a public network connection for the Agent file service.
     *
     * @param request - AllocatePxfsPublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocatePxfsPublicConnectionResponse
     *
     * @param AllocatePxfsPublicConnectionRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return AllocatePxfsPublicConnectionResponse
     */
    public function allocatePxfsPublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocatePxfsPublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocatePxfsPublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a public network connection for PXFS.
     *
     * @remarks
     * Enables a public network connection for the Agent file service.
     *
     * @param request - AllocatePxfsPublicConnectionRequest
     *
     * @returns AllocatePxfsPublicConnectionResponse
     *
     * @param AllocatePxfsPublicConnectionRequest $request
     *
     * @return AllocatePxfsPublicConnectionResponse
     */
    public function allocatePxfsPublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocatePxfsPublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Mounts a columnar instance to a specified primary database instance.
     *
     * @param request - AttachColumnarInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachColumnarInstanceResponse
     *
     * @param AttachColumnarInstanceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return AttachColumnarInstanceResponse
     */
    public function attachColumnarInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachColumnarInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachColumnarInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Mounts a columnar instance to a specified primary database instance.
     *
     * @param request - AttachColumnarInstanceRequest
     *
     * @returns AttachColumnarInstanceResponse
     *
     * @param AttachColumnarInstanceRequest $request
     *
     * @return AttachColumnarInstanceResponse
     */
    public function attachColumnarInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachColumnarInstanceWithOptions($request, $runtime);
    }

    /**
     * Cancels active O&M event tasks.
     *
     * @param request - CancelActiveOperationTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelActiveOperationTasksResponse
     *
     * @param CancelActiveOperationTasksRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CancelActiveOperationTasksResponse
     */
    public function cancelActiveOperationTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelActiveOperationTasks',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelActiveOperationTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels active O&M event tasks.
     *
     * @param request - CancelActiveOperationTasksRequest
     *
     * @returns CancelActiveOperationTasksResponse
     *
     * @param CancelActiveOperationTasksRequest $request
     *
     * @return CancelActiveOperationTasksResponse
     */
    public function cancelActiveOperationTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelActiveOperationTasksWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource group of an instance.
     *
     * @remarks
     * Note:
     * - The **endpoint** differs from other operations. Use **polardbx.aliyuncs.com** for Chinese regions and Singapore. For other regions, use **polardbx.{region id}.aliyunc.com**.
     * - When testing this API operation, if a service unavailable error is returned, verify that the **endpoint** is correct. You can switch the **service address** to **Dubai** or **India** to change the **endpoint** to **polardbx.aliyuncs.com**.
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
        if (null !== $request->newResourceGroupId) {
            @$query['NewResourceGroupId'] = $request->newResourceGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'version' => '2020-02-02',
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
     * Modifies the resource group of an instance.
     *
     * @remarks
     * Note:
     * - The **endpoint** differs from other operations. Use **polardbx.aliyuncs.com** for Chinese regions and Singapore. For other regions, use **polardbx.{region id}.aliyunc.com**.
     * - When testing this API operation, if a service unavailable error is returned, verify that the **endpoint** is correct. You can switch the **service address** to **Dubai** or **India** to change the **endpoint** to **polardbx.aliyuncs.com**.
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
     * Queries whether a PolarDB-X instance is authorized to use Key Management Service (KMS).
     *
     * @param request - CheckCloudResourceAuthorizedRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckCloudResourceAuthorizedResponse
     *
     * @param CheckCloudResourceAuthorizedRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return CheckCloudResourceAuthorizedResponse
     */
    public function checkCloudResourceAuthorizedWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleArn) {
            @$query['RoleArn'] = $request->roleArn;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckCloudResourceAuthorized',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckCloudResourceAuthorizedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether a PolarDB-X instance is authorized to use Key Management Service (KMS).
     *
     * @param request - CheckCloudResourceAuthorizedRequest
     *
     * @returns CheckCloudResourceAuthorizedResponse
     *
     * @param CheckCloudResourceAuthorizedRequest $request
     *
     * @return CheckCloudResourceAuthorizedResponse
     */
    public function checkCloudResourceAuthorized($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkCloudResourceAuthorizedWithOptions($request, $runtime);
    }

    /**
     * Checks the health of the service.
     *
     * @param request - CheckHealthRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckHealthResponse
     *
     * @param CheckHealthRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CheckHealthResponse
     */
    public function checkHealthWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'CheckHealth',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckHealthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks the health of the service.
     *
     * @param request - CheckHealthRequest
     *
     * @returns CheckHealthResponse
     *
     * @param CheckHealthRequest $request
     *
     * @return CheckHealthResponse
     */
    public function checkHealth($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkHealthWithOptions($request, $runtime);
    }

    /**
     * Checks whether SQL audit logs of a specified database instance have been successfully connected to Simple Log Service (SLS).
     * After the call, the system returns the connection status between the SQL audit feature and SLS for the current instance, the project and Logstore configuration information, and whether synchronization is normal.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data delivery. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - CheckSqlAuditSlsStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckSqlAuditSlsStatusResponse
     *
     * @param CheckSqlAuditSlsStatusRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CheckSqlAuditSlsStatusResponse
     */
    public function checkSqlAuditSlsStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckSqlAuditSlsStatus',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckSqlAuditSlsStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether SQL audit logs of a specified database instance have been successfully connected to Simple Log Service (SLS).
     * After the call, the system returns the connection status between the SQL audit feature and SLS for the current instance, the project and Logstore configuration information, and whether synchronization is normal.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data delivery. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - CheckSqlAuditSlsStatusRequest
     *
     * @returns CheckSqlAuditSlsStatusResponse
     *
     * @param CheckSqlAuditSlsStatusRequest $request
     *
     * @return CheckSqlAuditSlsStatusResponse
     */
    public function checkSqlAuditSlsStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkSqlAuditSlsStatusWithOptions($request, $runtime);
    }

    /**
     * Closes the database engine migration process for a specified instance. After a user starts a data migration task from another database (such as a self-managed MySQL or ApsaraDB RDS instance) to PolarDB-X, this operation can be called to safely stop the migration process if the migration needs to be terminated or the migration state needs to be cleaned up.
     *
     * @param request - CloseEngineMigrationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloseEngineMigrationResponse
     *
     * @param CloseEngineMigrationRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CloseEngineMigrationResponse
     */
    public function closeEngineMigrationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->continueEnableBinlog) {
            @$query['ContinueEnableBinlog'] = $request->continueEnableBinlog;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CloseEngineMigration',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloseEngineMigrationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Closes the database engine migration process for a specified instance. After a user starts a data migration task from another database (such as a self-managed MySQL or ApsaraDB RDS instance) to PolarDB-X, this operation can be called to safely stop the migration process if the migration needs to be terminated or the migration state needs to be cleaned up.
     *
     * @param request - CloseEngineMigrationRequest
     *
     * @returns CloseEngineMigrationResponse
     *
     * @param CloseEngineMigrationRequest $request
     *
     * @return CloseEngineMigrationResponse
     */
    public function closeEngineMigration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->closeEngineMigrationWithOptions($request, $runtime);
    }

    /**
     * Confirms that no active connections exist before performing a rollback switchover.
     *
     * @remarks
     * Confirms that no active connections exist before a rollback task to ensure operation safety.
     *
     * @param request - ConfirmNoConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfirmNoConnectionResponse
     *
     * @param ConfirmNoConnectionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ConfirmNoConnectionResponse
     */
    public function confirmNoConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfirmNoConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfirmNoConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Confirms that no active connections exist before performing a rollback switchover.
     *
     * @remarks
     * Confirms that no active connections exist before a rollback task to ensure operation safety.
     *
     * @param request - ConfirmNoConnectionRequest
     *
     * @returns ConfirmNoConnectionResponse
     *
     * @param ConfirmNoConnectionRequest $request
     *
     * @return ConfirmNoConnectionResponse
     */
    public function confirmNoConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->confirmNoConnectionWithOptions($request, $runtime);
    }

    /**
     * Creates an account by calling the CreateAccount operation.
     *
     * @param request - CreateAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAccountResponse
     *
     * @param CreateAccountRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateAccountResponse
     */
    public function createAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountDescription) {
            @$query['AccountDescription'] = $request->accountDescription;
        }

        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->accountPrivilege) {
            @$query['AccountPrivilege'] = $request->accountPrivilege;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an account by calling the CreateAccount operation.
     *
     * @param request - CreateAccountRequest
     *
     * @returns CreateAccountResponse
     *
     * @param CreateAccountRequest $request
     *
     * @return CreateAccountResponse
     */
    public function createAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAccountWithOptions($request, $runtime);
    }

    /**
     * Creates a backup.
     *
     * @param request - CreateBackupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBackupResponse
     *
     * @param CreateBackupRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreateBackupResponse
     */
    public function createBackupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupType) {
            @$query['BackupType'] = $request->backupType;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateBackup',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateBackupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a backup.
     *
     * @param request - CreateBackupRequest
     *
     * @returns CreateBackupResponse
     *
     * @param CreateBackupRequest $request
     *
     * @return CreateBackupResponse
     */
    public function createBackup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createBackupWithOptions($request, $runtime);
    }

    /**
     * Creates a context service.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateContext0Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContext0Response
     *
     * @param CreateContext0Request $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateContext0Response
     */
    public function createContext0WithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->openSearchInstanceName) {
            @$query['OpenSearchInstanceName'] = $request->openSearchInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateContext0',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateContext0Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a context service.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateContext0Request
     *
     * @returns CreateContext0Response
     *
     * @param CreateContext0Request $request
     *
     * @return CreateContext0Response
     */
    public function createContext0($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createContext0WithOptions($request, $runtime);
    }

    /**
     * Creates a ContextDB-X instance.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateContextDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContextDBResponse
     *
     * @param CreateContextDBRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateContextDBResponse
     */
    public function createContextDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->openSearchInstanceName) {
            @$query['OpenSearchInstanceName'] = $request->openSearchInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateContextDB',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateContextDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a ContextDB-X instance.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateContextDBRequest
     *
     * @returns CreateContextDBResponse
     *
     * @param CreateContextDBRequest $request
     *
     * @return CreateContextDBResponse
     */
    public function createContextDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createContextDBWithOptions($request, $runtime);
    }

    /**
     * Creates a custom endpoint for a database instance.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateCustomEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomEndpointResponse
     *
     * @param CreateCustomEndpointRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateCustomEndpointResponse
     */
    public function createCustomEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nodeAutoEnter) {
            @$query['NodeAutoEnter'] = $request->nodeAutoEnter;
        }

        if (null !== $request->nodeIds) {
            @$query['NodeIds'] = $request->nodeIds;
        }

        if (null !== $request->nodeRole) {
            @$query['NodeRole'] = $request->nodeRole;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCustomEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCustomEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom endpoint for a database instance.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateCustomEndpointRequest
     *
     * @returns CreateCustomEndpointResponse
     *
     * @param CreateCustomEndpointRequest $request
     *
     * @return CreateCustomEndpointResponse
     */
    public function createCustomEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCustomEndpointWithOptions($request, $runtime);
    }

    /**
     * Creates a database.
     *
     * @param request - CreateDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDBResponse
     *
     * @param CreateDBRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return CreateDBResponse
     */
    public function createDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPrivilege) {
            @$query['AccountPrivilege'] = $request->accountPrivilege;
        }

        if (null !== $request->charset) {
            @$query['Charset'] = $request->charset;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dbDescription) {
            @$query['DbDescription'] = $request->dbDescription;
        }

        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        if (null !== $request->storagePoolName) {
            @$query['StoragePoolName'] = $request->storagePoolName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDB',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a database.
     *
     * @param request - CreateDBRequest
     *
     * @returns CreateDBResponse
     *
     * @param CreateDBRequest $request
     *
     * @return CreateDBResponse
     */
    public function createDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDBWithOptions($request, $runtime);
    }

    /**
     * Creates a PolarDB-X instance.
     *
     * @remarks
     *
     * @param tmpReq - CreateDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDBInstanceResponse
     *
     * @param CreateDBInstanceRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDBInstanceResponse
     */
    public function createDBInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDBInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extraParams) {
            $request->extraParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extraParams, 'ExtraParams', 'json');
        }

        if (null !== $tmpReq->serverlessConfiguration) {
            $request->serverlessConfigurationShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->serverlessConfiguration, 'ServerlessConfiguration', 'json');
        }

        $query = [];
        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->CNNodeCount) {
            @$query['CNNodeCount'] = $request->CNNodeCount;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cnClass) {
            @$query['CnClass'] = $request->cnClass;
        }

        if (null !== $request->cpuType) {
            @$query['CpuType'] = $request->cpuType;
        }

        if (null !== $request->DBNodeClass) {
            @$query['DBNodeClass'] = $request->DBNodeClass;
        }

        if (null !== $request->DBNodeCount) {
            @$query['DBNodeCount'] = $request->DBNodeCount;
        }

        if (null !== $request->DNNodeCount) {
            @$query['DNNodeCount'] = $request->DNNodeCount;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->dnClass) {
            @$query['DnClass'] = $request->dnClass;
        }

        if (null !== $request->dnStorageSpace) {
            @$query['DnStorageSpace'] = $request->dnStorageSpace;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->extraParamsShrink) {
            @$query['ExtraParams'] = $request->extraParamsShrink;
        }

        if (null !== $request->isColumnarReadDBInstance) {
            @$query['IsColumnarReadDBInstance'] = $request->isColumnarReadDBInstance;
        }

        if (null !== $request->isReadDBInstance) {
            @$query['IsReadDBInstance'] = $request->isReadDBInstance;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->originMinorVersion) {
            @$query['OriginMinorVersion'] = $request->originMinorVersion;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->primaryDBInstanceName) {
            @$query['PrimaryDBInstanceName'] = $request->primaryDBInstanceName;
        }

        if (null !== $request->primaryZone) {
            @$query['PrimaryZone'] = $request->primaryZone;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->secondaryZone) {
            @$query['SecondaryZone'] = $request->secondaryZone;
        }

        if (null !== $request->series) {
            @$query['Series'] = $request->series;
        }

        if (null !== $request->serverlessConfigurationShrink) {
            @$query['ServerlessConfiguration'] = $request->serverlessConfigurationShrink;
        }

        if (null !== $request->specCategory) {
            @$query['SpecCategory'] = $request->specCategory;
        }

        if (null !== $request->specificationComplete) {
            @$query['SpecificationComplete'] = $request->specificationComplete;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->tertiaryZone) {
            @$query['TertiaryZone'] = $request->tertiaryZone;
        }

        if (null !== $request->topologyType) {
            @$query['TopologyType'] = $request->topologyType;
        }

        if (null !== $request->usedTime) {
            @$query['UsedTime'] = $request->usedTime;
        }

        if (null !== $request->VPCId) {
            @$query['VPCId'] = $request->VPCId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDBInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a PolarDB-X instance.
     *
     * @remarks
     *
     * @param request - CreateDBInstanceRequest
     *
     * @returns CreateDBInstanceResponse
     *
     * @param CreateDBInstanceRequest $request
     *
     * @return CreateDBInstanceResponse
     */
    public function createDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a data import task to import external data files, such as SQL scripts and CSV files, into a destination database instance.
     *
     * @remarks
     * The CreateDataImportTask operation creates a data import task. It supports importing SQL or CSV files stored in OSS or ECS, or directly passed files, into a destination database instance. By specifying the instance ID, database name, engine type, data source such as the OSS path, and import type, the system asynchronously or synchronously performs data write operations. This operation is applicable to scenarios such as data migration, initialization, and data backfilling. It returns a task ID for subsequent status query and management.
     *
     * @param request - CreateDataImportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataImportTaskResponse
     *
     * @param CreateDataImportTaskRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateDataImportTaskResponse
     */
    public function createDataImportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dstDb) {
            @$query['DstDb'] = $request->dstDb;
        }

        if (null !== $request->dstPassword) {
            @$query['DstPassword'] = $request->dstPassword;
        }

        if (null !== $request->dstResId) {
            @$query['DstResId'] = $request->dstResId;
        }

        if (null !== $request->dstUserName) {
            @$query['DstUserName'] = $request->dstUserName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        if (null !== $request->srcDb) {
            @$query['SrcDb'] = $request->srcDb;
        }

        if (null !== $request->srcPassword) {
            @$query['SrcPassword'] = $request->srcPassword;
        }

        if (null !== $request->srcResId) {
            @$query['SrcResId'] = $request->srcResId;
        }

        if (null !== $request->srcUserName) {
            @$query['SrcUserName'] = $request->srcUserName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataImportTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataImportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data import task to import external data files, such as SQL scripts and CSV files, into a destination database instance.
     *
     * @remarks
     * The CreateDataImportTask operation creates a data import task. It supports importing SQL or CSV files stored in OSS or ECS, or directly passed files, into a destination database instance. By specifying the instance ID, database name, engine type, data source such as the OSS path, and import type, the system asynchronously or synchronously performs data write operations. This operation is applicable to scenarios such as data migration, initialization, and data backfilling. It returns a task ID for subsequent status query and management.
     *
     * @param request - CreateDataImportTaskRequest
     *
     * @returns CreateDataImportTaskResponse
     *
     * @param CreateDataImportTaskRequest $request
     *
     * @return CreateDataImportTaskResponse
     */
    public function createDataImportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataImportTaskWithOptions($request, $runtime);
    }

    /**
     * Creates an AI gateway consumer for a PolarDB-X instance.
     *
     * @remarks
     *
     * @param request - CreateGatewayConsumerForPolarDBXRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayConsumerForPolarDBXResponse
     *
     * @param CreateGatewayConsumerForPolarDBXRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return CreateGatewayConsumerForPolarDBXResponse
     */
    public function createGatewayConsumerForPolarDBXWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayConsumerForPolarDBX',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayConsumerForPolarDBXResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an AI gateway consumer for a PolarDB-X instance.
     *
     * @remarks
     *
     * @param request - CreateGatewayConsumerForPolarDBXRequest
     *
     * @returns CreateGatewayConsumerForPolarDBXResponse
     *
     * @param CreateGatewayConsumerForPolarDBXRequest $request
     *
     * @return CreateGatewayConsumerForPolarDBXResponse
     */
    public function createGatewayConsumerForPolarDBX($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayConsumerForPolarDBXWithOptions($request, $runtime);
    }

    /**
     * Creates a GDN instance.
     *
     * @param request - CreateGdnInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGdnInstanceResponse
     *
     * @param CreateGdnInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateGdnInstanceResponse
     */
    public function createGdnInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->gdnMode) {
            @$query['GdnMode'] = $request->gdnMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->rplConflictStrategy) {
            @$query['RplConflictStrategy'] = $request->rplConflictStrategy;
        }

        if (null !== $request->rplDmlStrategy) {
            @$query['RplDmlStrategy'] = $request->rplDmlStrategy;
        }

        if (null !== $request->rplSyncDdl) {
            @$query['RplSyncDdl'] = $request->rplSyncDdl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGdnInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGdnInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a GDN instance.
     *
     * @param request - CreateGdnInstanceRequest
     *
     * @returns CreateGdnInstanceResponse
     *
     * @param CreateGdnInstanceRequest $request
     *
     * @return CreateGdnInstanceResponse
     */
    public function createGdnInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGdnInstanceWithOptions($request, $runtime);
    }

    /**
     * Adds a secondary instance to a global database network (GDN).
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateGdnStandbyMemberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGdnStandbyMemberResponse
     *
     * @param CreateGdnStandbyMemberRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateGdnStandbyMemberResponse
     */
    public function createGdnStandbyMemberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->CNNodeCount) {
            @$query['CNNodeCount'] = $request->CNNodeCount;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloneInstanceName) {
            @$query['CloneInstanceName'] = $request->cloneInstanceName;
        }

        if (null !== $request->cnClass) {
            @$query['CnClass'] = $request->cnClass;
        }

        if (null !== $request->DNNodeCount) {
            @$query['DNNodeCount'] = $request->DNNodeCount;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->dnClass) {
            @$query['DnClass'] = $request->dnClass;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->primaryZone) {
            @$query['PrimaryZone'] = $request->primaryZone;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->secondaryZone) {
            @$query['SecondaryZone'] = $request->secondaryZone;
        }

        if (null !== $request->series) {
            @$query['Series'] = $request->series;
        }

        if (null !== $request->sourceInstanceRegion) {
            @$query['SourceInstanceRegion'] = $request->sourceInstanceRegion;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->tertiaryZone) {
            @$query['TertiaryZone'] = $request->tertiaryZone;
        }

        if (null !== $request->topologyType) {
            @$query['TopologyType'] = $request->topologyType;
        }

        if (null !== $request->usedTime) {
            @$query['UsedTime'] = $request->usedTime;
        }

        if (null !== $request->VPCId) {
            @$query['VPCId'] = $request->VPCId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGdnStandbyMember',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGdnStandbyMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a secondary instance to a global database network (GDN).
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateGdnStandbyMemberRequest
     *
     * @returns CreateGdnStandbyMemberResponse
     *
     * @param CreateGdnStandbyMemberRequest $request
     *
     * @return CreateGdnStandbyMemberResponse
     */
    public function createGdnStandbyMember($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGdnStandbyMemberWithOptions($request, $runtime);
    }

    /**
     * Enables the memory engine.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateMem0Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMem0Response
     *
     * @param CreateMem0Request $request
     * @param RuntimeOptions    $runtime
     *
     * @return CreateMem0Response
     */
    public function createMem0WithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMem0',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMem0Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the memory engine.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateMem0Request
     *
     * @returns CreateMem0Response
     *
     * @param CreateMem0Request $request
     *
     * @return CreateMem0Response
     */
    public function createMem0($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMem0WithOptions($request, $runtime);
    }

    /**
     * Creates a PolarDBX Search instance.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateOpenSearchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOpenSearchResponse
     *
     * @param CreateOpenSearchRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateOpenSearchResponse
     */
    public function createOpenSearchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceDescription) {
            @$query['DBInstanceDescription'] = $request->DBInstanceDescription;
        }

        if (null !== $request->DBNodeClass) {
            @$query['DBNodeClass'] = $request->DBNodeClass;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->instanceSpec) {
            @$query['InstanceSpec'] = $request->instanceSpec;
        }

        if (null !== $request->nodeCount) {
            @$query['NodeCount'] = $request->nodeCount;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->storageSpace) {
            @$query['StorageSpace'] = $request->storageSpace;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->topologyType) {
            @$query['TopologyType'] = $request->topologyType;
        }

        if (null !== $request->usedTime) {
            @$query['UsedTime'] = $request->usedTime;
        }

        if (null !== $request->VPCId) {
            @$query['VPCId'] = $request->VPCId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->zone2) {
            @$query['Zone2'] = $request->zone2;
        }

        if (null !== $request->zone3) {
            @$query['Zone3'] = $request->zone3;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOpenSearch',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOpenSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a PolarDBX Search instance.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateOpenSearchRequest
     *
     * @returns CreateOpenSearchResponse
     *
     * @param CreateOpenSearchRequest $request
     *
     * @return CreateOpenSearchResponse
     */
    public function createOpenSearch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOpenSearchWithOptions($request, $runtime);
    }

    /**
     * Creates a PolarDB-X Search instance account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateOpenSearchAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOpenSearchAccountResponse
     *
     * @param CreateOpenSearchAccountRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateOpenSearchAccountResponse
     */
    public function createOpenSearchAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOpenSearchAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOpenSearchAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a PolarDB-X Search instance account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateOpenSearchAccountRequest
     *
     * @returns CreateOpenSearchAccountResponse
     *
     * @param CreateOpenSearchAccountRequest $request
     *
     * @return CreateOpenSearchAccountResponse
     */
    public function createOpenSearchAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOpenSearchAccountWithOptions($request, $runtime);
    }

    /**
     * Creates a whitelist group for PolarDB-X Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateOpenSearchWhitelistGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOpenSearchWhitelistGroupResponse
     *
     * @param CreateOpenSearchWhitelistGroupRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateOpenSearchWhitelistGroupResponse
     */
    public function createOpenSearchWhitelistGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->IPs) {
            @$query['IPs'] = $request->IPs;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOpenSearchWhitelistGroup',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOpenSearchWhitelistGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a whitelist group for PolarDB-X Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateOpenSearchWhitelistGroupRequest
     *
     * @returns CreateOpenSearchWhitelistGroupResponse
     *
     * @param CreateOpenSearchWhitelistGroupRequest $request
     *
     * @return CreateOpenSearchWhitelistGroupResponse
     */
    public function createOpenSearchWhitelistGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOpenSearchWhitelistGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a Supabase instance.
     *
     * @remarks
     *
     * @param request - CreatePolardbxSupabaseInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePolardbxSupabaseInstanceResponse
     *
     * @param CreatePolardbxSupabaseInstanceRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreatePolardbxSupabaseInstanceResponse
     */
    public function createPolardbxSupabaseInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dashboardPassword) {
            @$query['DashboardPassword'] = $request->dashboardPassword;
        }

        if (null !== $request->dbInstanceDescription) {
            @$query['DbInstanceDescription'] = $request->dbInstanceDescription;
        }

        if (null !== $request->dbPassword) {
            @$query['DbPassword'] = $request->dbPassword;
        }

        if (null !== $request->nodeSpec) {
            @$query['NodeSpec'] = $request->nodeSpec;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tenantMode) {
            @$query['TenantMode'] = $request->tenantMode;
        }

        if (null !== $request->usedTime) {
            @$query['UsedTime'] = $request->usedTime;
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
            'action' => 'CreatePolardbxSupabaseInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePolardbxSupabaseInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Supabase instance.
     *
     * @remarks
     *
     * @param request - CreatePolardbxSupabaseInstanceRequest
     *
     * @returns CreatePolardbxSupabaseInstanceResponse
     *
     * @param CreatePolardbxSupabaseInstanceRequest $request
     *
     * @return CreatePolardbxSupabaseInstanceResponse
     */
    public function createPolardbxSupabaseInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPolardbxSupabaseInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates an Agent file service instance.
     *
     * @remarks
     * Creates an Agent file service instance.
     *
     * @param request - CreatePxfsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePxfsResponse
     *
     * @param CreatePxfsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return CreatePxfsResponse
     */
    public function createPxfsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->classCode) {
            @$query['ClassCode'] = $request->classCode;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeCount) {
            @$query['NodeCount'] = $request->nodeCount;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        if (null !== $request->storageSize) {
            @$query['StorageSize'] = $request->storageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePxfs',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePxfsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an Agent file service instance.
     *
     * @remarks
     * Creates an Agent file service instance.
     *
     * @param request - CreatePxfsRequest
     *
     * @returns CreatePxfsResponse
     *
     * @param CreatePxfsRequest $request
     *
     * @return CreatePxfsResponse
     */
    public function createPxfs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPxfsWithOptions($request, $runtime);
    }

    /**
     * Issues an access token for the Agent file service.
     *
     * @remarks
     * Issues an access token for the Agent file service.
     *
     * @param request - CreatePxfsAccessTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePxfsAccessTokenResponse
     *
     * @param CreatePxfsAccessTokenRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreatePxfsAccessTokenResponse
     */
    public function createPxfsAccessTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->identityName) {
            @$query['IdentityName'] = $request->identityName;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        if (null !== $request->ttlSeconds) {
            @$query['TtlSeconds'] = $request->ttlSeconds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePxfsAccessToken',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePxfsAccessTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues an access token for the Agent file service.
     *
     * @remarks
     * Issues an access token for the Agent file service.
     *
     * @param request - CreatePxfsAccessTokenRequest
     *
     * @returns CreatePxfsAccessTokenResponse
     *
     * @param CreatePxfsAccessTokenRequest $request
     *
     * @return CreatePxfsAccessTokenResponse
     */
    public function createPxfsAccessToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPxfsAccessTokenWithOptions($request, $runtime);
    }

    /**
     * Creates an Agent file service tenant.
     *
     * @remarks
     * Creates an Agent file service tenant.
     *
     * @param request - CreatePxfsTenantRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePxfsTenantResponse
     *
     * @param CreatePxfsTenantRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreatePxfsTenantResponse
     */
    public function createPxfsTenantWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->quotaBytes) {
            @$query['QuotaBytes'] = $request->quotaBytes;
        }

        if (null !== $request->quotaFiles) {
            @$query['QuotaFiles'] = $request->quotaFiles;
        }

        if (null !== $request->rateLimitRps) {
            @$query['RateLimitRps'] = $request->rateLimitRps;
        }

        if (null !== $request->rateLimitWbps) {
            @$query['RateLimitWbps'] = $request->rateLimitWbps;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        if (null !== $request->tenantName) {
            @$query['TenantName'] = $request->tenantName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePxfsTenant',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePxfsTenantResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an Agent file service tenant.
     *
     * @remarks
     * Creates an Agent file service tenant.
     *
     * @param request - CreatePxfsTenantRequest
     *
     * @returns CreatePxfsTenantResponse
     *
     * @param CreatePxfsTenantRequest $request
     *
     * @return CreatePxfsTenantResponse
     */
    public function createPxfsTenant($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPxfsTenantWithOptions($request, $runtime);
    }

    /**
     * Creates a tenant identity for the Agent file service.
     *
     * @remarks
     * Creates a tenant identity for the Agent file service.
     *
     * @param request - CreatePxfsUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePxfsUserResponse
     *
     * @param CreatePxfsUserRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreatePxfsUserResponse
     */
    public function createPxfsUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->identityName) {
            @$query['IdentityName'] = $request->identityName;
        }

        if (null !== $request->posixGid) {
            @$query['PosixGid'] = $request->posixGid;
        }

        if (null !== $request->posixUid) {
            @$query['PosixUid'] = $request->posixUid;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePxfsUser',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePxfsUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a tenant identity for the Agent file service.
     *
     * @remarks
     * Creates a tenant identity for the Agent file service.
     *
     * @param request - CreatePxfsUserRequest
     *
     * @returns CreatePxfsUserResponse
     *
     * @param CreatePxfsUserRequest $request
     *
     * @return CreatePxfsUserResponse
     */
    public function createPxfsUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPxfsUserWithOptions($request, $runtime);
    }

    /**
     * Creates a PXFuse node.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreatePxfuseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePxfuseResponse
     *
     * @param CreatePxfuseRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreatePxfuseResponse
     */
    public function createPxfuseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePxfuse',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePxfuseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a PXFuse node.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreatePxfuseRequest
     *
     * @returns CreatePxfuseResponse
     *
     * @param CreatePxfuseRequest $request
     *
     * @return CreatePxfuseResponse
     */
    public function createPxfuse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPxfuseWithOptions($request, $runtime);
    }

    /**
     * Performs a health check on the replication link during data migration.
     *
     * @remarks
     * Initiates a diagnostic task for the replication link during the data synchronization phase to check for anomalies such as latency, interruption, and data inconsistency.
     *
     * @param request - CreateRplInspectionTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRplInspectionTaskResponse
     *
     * @param CreateRplInspectionTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateRplInspectionTaskResponse
     */
    public function createRplInspectionTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dstDb) {
            @$query['DstDb'] = $request->dstDb;
        }

        if (null !== $request->dstPassword) {
            @$query['DstPassword'] = $request->dstPassword;
        }

        if (null !== $request->dstResId) {
            @$query['DstResId'] = $request->dstResId;
        }

        if (null !== $request->dstUserName) {
            @$query['DstUserName'] = $request->dstUserName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        if (null !== $request->srcPassword) {
            @$query['SrcPassword'] = $request->srcPassword;
        }

        if (null !== $request->srcUserName) {
            @$query['SrcUserName'] = $request->srcUserName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRplInspectionTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRplInspectionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a health check on the replication link during data migration.
     *
     * @remarks
     * Initiates a diagnostic task for the replication link during the data synchronization phase to check for anomalies such as latency, interruption, and data inconsistency.
     *
     * @param request - CreateRplInspectionTaskRequest
     *
     * @returns CreateRplInspectionTaskResponse
     *
     * @param CreateRplInspectionTaskRequest $request
     *
     * @return CreateRplInspectionTaskResponse
     */
    public function createRplInspectionTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRplInspectionTaskWithOptions($request, $runtime);
    }

    /**
     * Creates an SQL statement evaluation task. This operation submits SQL statements for static analysis and risk assessment, and outputs execution risks and compatibility issues on the target database instance.
     *
     * @param request - CreateSQLEvaluateTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSQLEvaluateTaskResponse
     *
     * @param CreateSQLEvaluateTaskRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateSQLEvaluateTaskResponse
     */
    public function createSQLEvaluateTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dstDb) {
            @$query['DstDb'] = $request->dstDb;
        }

        if (null !== $request->dstPassword) {
            @$query['DstPassword'] = $request->dstPassword;
        }

        if (null !== $request->dstResId) {
            @$query['DstResId'] = $request->dstResId;
        }

        if (null !== $request->dstUserName) {
            @$query['DstUserName'] = $request->dstUserName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskDesc) {
            @$query['SlinkTaskDesc'] = $request->slinkTaskDesc;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        if (null !== $request->srcDb) {
            @$query['SrcDb'] = $request->srcDb;
        }

        if (null !== $request->srcPassword) {
            @$query['SrcPassword'] = $request->srcPassword;
        }

        if (null !== $request->srcResId) {
            @$query['SrcResId'] = $request->srcResId;
        }

        if (null !== $request->srcResType) {
            @$query['SrcResType'] = $request->srcResType;
        }

        if (null !== $request->srcUserName) {
            @$query['SrcUserName'] = $request->srcUserName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSQLEvaluateTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSQLEvaluateTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an SQL statement evaluation task. This operation submits SQL statements for static analysis and risk assessment, and outputs execution risks and compatibility issues on the target database instance.
     *
     * @param request - CreateSQLEvaluateTaskRequest
     *
     * @returns CreateSQLEvaluateTaskResponse
     *
     * @param CreateSQLEvaluateTaskRequest $request
     *
     * @return CreateSQLEvaluateTaskResponse
     */
    public function createSQLEvaluateTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSQLEvaluateTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a service account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateServiceAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceAccountResponse
     *
     * @param CreateServiceAccountRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateServiceAccountResponse
     */
    public function createServiceAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceAccountType) {
            @$query['ServiceAccountType'] = $request->serviceAccountType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateServiceAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateServiceAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a service account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - CreateServiceAccountRequest
     *
     * @returns CreateServiceAccountResponse
     *
     * @param CreateServiceAccountRequest $request
     *
     * @return CreateServiceAccountResponse
     */
    public function createServiceAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createServiceAccountWithOptions($request, $runtime);
    }

    /**
     * Creates a resource storage pool.
     *
     * @param request - CreateStoragePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateStoragePoolResponse
     *
     * @param CreateStoragePoolRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateStoragePoolResponse
     */
    public function createStoragePoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->storagePoolDNList) {
            @$query['StoragePoolDNList'] = $request->storagePoolDNList;
        }

        if (null !== $request->storagePoolName) {
            @$query['StoragePoolName'] = $request->storagePoolName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateStoragePool',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateStoragePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a resource storage pool.
     *
     * @param request - CreateStoragePoolRequest
     *
     * @returns CreateStoragePoolResponse
     *
     * @param CreateStoragePoolRequest $request
     *
     * @return CreateStoragePoolResponse
     */
    public function createStoragePool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createStoragePoolWithOptions($request, $runtime);
    }

    /**
     * Creates a database schema import task. This operation imports SQL script files or text content that contains DDL statements into a target database instance and automatically executes structured operations such as creating tables, indexes, views, and stored procedures.
     *
     * @param request - CreateStructureImportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateStructureImportTaskResponse
     *
     * @param CreateStructureImportTaskRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateStructureImportTaskResponse
     */
    public function createStructureImportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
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
            'action' => 'CreateStructureImportTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateStructureImportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a database schema import task. This operation imports SQL script files or text content that contains DDL statements into a target database instance and automatically executes structured operations such as creating tables, indexes, views, and stored procedures.
     *
     * @param request - CreateStructureImportTaskRequest
     *
     * @returns CreateStructureImportTaskResponse
     *
     * @param CreateStructureImportTaskRequest $request
     *
     * @return CreateStructureImportTaskResponse
     */
    public function createStructureImportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createStructureImportTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a custom endpoint.
     *
     * @remarks
     *
     * @param request - CreateSubCNInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSubCNInstanceResponse
     *
     * @param CreateSubCNInstanceRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateSubCNInstanceResponse
     */
    public function createSubCNInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->isAutoCreate) {
            @$query['IsAutoCreate'] = $request->isAutoCreate;
        }

        if (null !== $request->readType) {
            @$query['ReadType'] = $request->readType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSubCNInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSubCNInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom endpoint.
     *
     * @remarks
     *
     * @param request - CreateSubCNInstanceRequest
     *
     * @returns CreateSubCNInstanceResponse
     *
     * @param CreateSubCNInstanceRequest $request
     *
     * @return CreateSubCNInstanceResponse
     */
    public function createSubCNInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSubCNInstanceWithOptions($request, $runtime);
    }

    /**
     * Enables the public endpoint for Supabase.
     *
     * @remarks
     *
     * @param request - CreateSupabaseNetTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSupabaseNetTypeResponse
     *
     * @param CreateSupabaseNetTypeRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateSupabaseNetTypeResponse
     */
    public function createSupabaseNetTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionString) {
            @$query['ConnectionString'] = $request->connectionString;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSupabaseNetType',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSupabaseNetTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the public endpoint for Supabase.
     *
     * @remarks
     *
     * @param request - CreateSupabaseNetTypeRequest
     *
     * @returns CreateSupabaseNetTypeResponse
     *
     * @param CreateSupabaseNetTypeRequest $request
     *
     * @return CreateSupabaseNetTypeResponse
     */
    public function createSupabaseNetType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSupabaseNetTypeWithOptions($request, $runtime);
    }

    /**
     * Creates a privileged user. Each instance can have only one privileged user.
     *
     * @param request - CreateSuperAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSuperAccountResponse
     *
     * @param CreateSuperAccountRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateSuperAccountResponse
     */
    public function createSuperAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountDescription) {
            @$query['AccountDescription'] = $request->accountDescription;
        }

        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSuperAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSuperAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a privileged user. Each instance can have only one privileged user.
     *
     * @param request - CreateSuperAccountRequest
     *
     * @returns CreateSuperAccountResponse
     *
     * @param CreateSuperAccountRequest $request
     *
     * @return CreateSuperAccountResponse
     */
    public function createSuperAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSuperAccountWithOptions($request, $runtime);
    }

    /**
     * Creates a conversion task to change a specific status or configuration of an instance.
     *
     * @param request - CreateTransformOperationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTransformOperationResponse
     *
     * @param CreateTransformOperationRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateTransformOperationResponse
     */
    public function createTransformOperationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->operation) {
            @$query['Operation'] = $request->operation;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTransformOperation',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateTransformOperationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a conversion task to change a specific status or configuration of an instance.
     *
     * @param request - CreateTransformOperationRequest
     *
     * @returns CreateTransformOperationResponse
     *
     * @param CreateTransformOperationRequest $request
     *
     * @return CreateTransformOperationResponse
     */
    public function createTransformOperation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createTransformOperationWithOptions($request, $runtime);
    }

    /**
     * Calls the DeleteAccount operation to delete an account.
     *
     * @param request - DeleteAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAccountResponse
     *
     * @param DeleteAccountRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteAccountResponse
     */
    public function deleteAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DeleteAccount operation to delete an account.
     *
     * @param request - DeleteAccountRequest
     *
     * @returns DeleteAccountResponse
     *
     * @param DeleteAccountRequest $request
     *
     * @return DeleteAccountResponse
     */
    public function deleteAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAccountWithOptions($request, $runtime);
    }

    /**
     * Deletes the context service.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteContext0Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContext0Response
     *
     * @param DeleteContext0Request $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteContext0Response
     */
    public function deleteContext0WithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContext0',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContext0Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the context service.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteContext0Request
     *
     * @returns DeleteContext0Response
     *
     * @param DeleteContext0Request $request
     *
     * @return DeleteContext0Response
     */
    public function deleteContext0($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContext0WithOptions($request, $runtime);
    }

    /**
     * Deletes ContextDB-X.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteContextDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextDBResponse
     *
     * @param DeleteContextDBRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteContextDBResponse
     */
    public function deleteContextDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContextDB',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContextDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes ContextDB-X.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteContextDBRequest
     *
     * @returns DeleteContextDBResponse
     *
     * @param DeleteContextDBRequest $request
     *
     * @return DeleteContextDBResponse
     */
    public function deleteContextDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContextDBWithOptions($request, $runtime);
    }

    /**
     * Deletes a custom endpoint domain name.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access through the domain name.
     *
     * @param request - DeleteCustomEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomEndpointResponse
     *
     * @param DeleteCustomEndpointRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteCustomEndpointResponse
     */
    public function deleteCustomEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customEndpointId) {
            @$query['CustomEndpointId'] = $request->customEndpointId;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom endpoint domain name.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access through the domain name.
     *
     * @param request - DeleteCustomEndpointRequest
     *
     * @returns DeleteCustomEndpointResponse
     *
     * @param DeleteCustomEndpointRequest $request
     *
     * @return DeleteCustomEndpointResponse
     */
    public function deleteCustomEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomEndpointWithOptions($request, $runtime);
    }

    /**
     * Calls the DeleteDB operation to delete a database.
     *
     * @param request - DeleteDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDBResponse
     *
     * @param DeleteDBRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return DeleteDBResponse
     */
    public function deleteDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDB',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DeleteDB operation to delete a database.
     *
     * @param request - DeleteDBRequest
     *
     * @returns DeleteDBResponse
     *
     * @param DeleteDBRequest $request
     *
     * @return DeleteDBResponse
     */
    public function deleteDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDBWithOptions($request, $runtime);
    }

    /**
     * Deletes an instance.
     *
     * @param request - DeleteDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDBInstanceResponse
     *
     * @param DeleteDBInstanceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteDBInstanceResponse
     */
    public function deleteDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDBInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an instance.
     *
     * @param request - DeleteDBInstanceRequest
     *
     * @returns DeleteDBInstanceResponse
     *
     * @param DeleteDBInstanceRequest $request
     *
     * @return DeleteDBInstanceResponse
     */
    public function deleteDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes an assessment import task.
     *
     * @remarks
     * Deletes a created assessment task and performs subsequent data import operations.
     *
     * @param request - DeleteEvaluateAndImportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEvaluateAndImportTaskResponse
     *
     * @param DeleteEvaluateAndImportTaskRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteEvaluateAndImportTaskResponse
     */
    public function deleteEvaluateAndImportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEvaluateAndImportTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEvaluateAndImportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an assessment import task.
     *
     * @remarks
     * Deletes a created assessment task and performs subsequent data import operations.
     *
     * @param request - DeleteEvaluateAndImportTaskRequest
     *
     * @returns DeleteEvaluateAndImportTaskResponse
     *
     * @param DeleteEvaluateAndImportTaskRequest $request
     *
     * @return DeleteEvaluateAndImportTaskResponse
     */
    public function deleteEvaluateAndImportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEvaluateAndImportTaskWithOptions($request, $runtime);
    }

    /**
     * Deletes a global database network (GDN) instance.
     *
     * @param request - DeleteGdnInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGdnInstanceResponse
     *
     * @param DeleteGdnInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteGdnInstanceResponse
     */
    public function deleteGdnInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gdnInstanceName) {
            @$query['GdnInstanceName'] = $request->gdnInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGdnInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGdnInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a global database network (GDN) instance.
     *
     * @param request - DeleteGdnInstanceRequest
     *
     * @returns DeleteGdnInstanceResponse
     *
     * @param DeleteGdnInstanceRequest $request
     *
     * @return DeleteGdnInstanceResponse
     */
    public function deleteGdnInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGdnInstanceWithOptions($request, $runtime);
    }

    /**
     * Disables the memory engine.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteMem0Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMem0Response
     *
     * @param DeleteMem0Request $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteMem0Response
     */
    public function deleteMem0WithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMem0',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMem0Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the memory engine.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteMem0Request
     *
     * @returns DeleteMem0Response
     *
     * @param DeleteMem0Request $request
     *
     * @return DeleteMem0Response
     */
    public function deleteMem0($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMem0WithOptions($request, $runtime);
    }

    /**
     * Releases a PolarDB-X Search instance.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteOpenSearchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOpenSearchResponse
     *
     * @param DeleteOpenSearchRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteOpenSearchResponse
     */
    public function deleteOpenSearchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOpenSearch',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOpenSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a PolarDB-X Search instance.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeleteOpenSearchRequest
     *
     * @returns DeleteOpenSearchResponse
     *
     * @param DeleteOpenSearchRequest $request
     *
     * @return DeleteOpenSearchResponse
     */
    public function deleteOpenSearch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOpenSearchWithOptions($request, $runtime);
    }

    /**
     * Deletes a PolarDB-X Search instance account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DeleteOpenSearchAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOpenSearchAccountResponse
     *
     * @param DeleteOpenSearchAccountRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteOpenSearchAccountResponse
     */
    public function deleteOpenSearchAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOpenSearchAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOpenSearchAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a PolarDB-X Search instance account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DeleteOpenSearchAccountRequest
     *
     * @returns DeleteOpenSearchAccountResponse
     *
     * @param DeleteOpenSearchAccountRequest $request
     *
     * @return DeleteOpenSearchAccountResponse
     */
    public function deleteOpenSearchAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOpenSearchAccountWithOptions($request, $runtime);
    }

    /**
     * Deletes a PolarDB-X Search whitelist group.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can use this URL to download the backup file. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DeleteOpenSearchWhitelistGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOpenSearchWhitelistGroupResponse
     *
     * @param DeleteOpenSearchWhitelistGroupRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteOpenSearchWhitelistGroupResponse
     */
    public function deleteOpenSearchWhitelistGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOpenSearchWhitelistGroup',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOpenSearchWhitelistGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a PolarDB-X Search whitelist group.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can use this URL to download the backup file. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DeleteOpenSearchWhitelistGroupRequest
     *
     * @returns DeleteOpenSearchWhitelistGroupResponse
     *
     * @param DeleteOpenSearchWhitelistGroupRequest $request
     *
     * @return DeleteOpenSearchWhitelistGroupResponse
     */
    public function deleteOpenSearchWhitelistGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOpenSearchWhitelistGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes a Supabase instance.
     *
     * @remarks
     *
     * @param request - DeletePolardbxSupabaseInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePolardbxSupabaseInstanceResponse
     *
     * @param DeletePolardbxSupabaseInstanceRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DeletePolardbxSupabaseInstanceResponse
     */
    public function deletePolardbxSupabaseInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePolardbxSupabaseInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePolardbxSupabaseInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Supabase instance.
     *
     * @remarks
     *
     * @param request - DeletePolardbxSupabaseInstanceRequest
     *
     * @returns DeletePolardbxSupabaseInstanceResponse
     *
     * @param DeletePolardbxSupabaseInstanceRequest $request
     *
     * @return DeletePolardbxSupabaseInstanceResponse
     */
    public function deletePolardbxSupabaseInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePolardbxSupabaseInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes an Agent file service instance.
     *
     * @remarks
     * Deletes an Agent file service instance.
     *
     * @param request - DeletePxfsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePxfsResponse
     *
     * @param DeletePxfsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeletePxfsResponse
     */
    public function deletePxfsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePxfs',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePxfsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an Agent file service instance.
     *
     * @remarks
     * Deletes an Agent file service instance.
     *
     * @param request - DeletePxfsRequest
     *
     * @returns DeletePxfsResponse
     *
     * @param DeletePxfsRequest $request
     *
     * @return DeletePxfsResponse
     */
    public function deletePxfs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePxfsWithOptions($request, $runtime);
    }

    /**
     * Deletes the tenant identity for the Agent file service.
     *
     * @remarks
     * Deletes the tenant identity for the Agent file service.
     *
     * @param request - DeletePxfsUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePxfsUserResponse
     *
     * @param DeletePxfsUserRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeletePxfsUserResponse
     */
    public function deletePxfsUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->identityName) {
            @$query['IdentityName'] = $request->identityName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePxfsUser',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePxfsUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the tenant identity for the Agent file service.
     *
     * @remarks
     * Deletes the tenant identity for the Agent file service.
     *
     * @param request - DeletePxfsUserRequest
     *
     * @returns DeletePxfsUserResponse
     *
     * @param DeletePxfsUserRequest $request
     *
     * @return DeletePxfsUserResponse
     */
    public function deletePxfsUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePxfsUserWithOptions($request, $runtime);
    }

    /**
     * Deletes a PXFuse node.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeletePxfuseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePxfuseResponse
     *
     * @param DeletePxfuseRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeletePxfuseResponse
     */
    public function deletePxfuseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePxfuse',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePxfuseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a PXFuse node.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - DeletePxfuseRequest
     *
     * @returns DeletePxfuseResponse
     *
     * @param DeletePxfuseRequest $request
     *
     * @return DeletePxfuseResponse
     */
    public function deletePxfuse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePxfuseWithOptions($request, $runtime);
    }

    /**
     * Deletes a service account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DeleteServiceAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceAccountResponse
     *
     * @param DeleteServiceAccountRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteServiceAccountResponse
     */
    public function deleteServiceAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceAccountType) {
            @$query['ServiceAccountType'] = $request->serviceAccountType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteServiceAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteServiceAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a service account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DeleteServiceAccountRequest
     *
     * @returns DeleteServiceAccountResponse
     *
     * @param DeleteServiceAccountRequest $request
     *
     * @return DeleteServiceAccountResponse
     */
    public function deleteServiceAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteServiceAccountWithOptions($request, $runtime);
    }

    /**
     * Deletes a custom address.
     *
     * @remarks
     *
     * @param request - DeleteSubCNInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSubCNInstanceResponse
     *
     * @param DeleteSubCNInstanceRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteSubCNInstanceResponse
     */
    public function deleteSubCNInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceClusterName) {
            @$query['InstanceClusterName'] = $request->instanceClusterName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSubCNInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSubCNInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom address.
     *
     * @remarks
     *
     * @param request - DeleteSubCNInstanceRequest
     *
     * @returns DeleteSubCNInstanceResponse
     *
     * @param DeleteSubCNInstanceRequest $request
     *
     * @return DeleteSubCNInstanceResponse
     */
    public function deleteSubCNInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSubCNInstanceWithOptions($request, $runtime);
    }

    /**
     * Releases the public endpoint of a Supabase instance.
     *
     * @remarks
     *
     * @param request - DeleteSupabaseNetTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSupabaseNetTypeResponse
     *
     * @param DeleteSupabaseNetTypeRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteSupabaseNetTypeResponse
     */
    public function deleteSupabaseNetTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSupabaseNetType',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSupabaseNetTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases the public endpoint of a Supabase instance.
     *
     * @remarks
     *
     * @param request - DeleteSupabaseNetTypeRequest
     *
     * @returns DeleteSupabaseNetTypeResponse
     *
     * @param DeleteSupabaseNetTypeRequest $request
     *
     * @return DeleteSupabaseNetTypeResponse
     */
    public function deleteSupabaseNetType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSupabaseNetTypeWithOptions($request, $runtime);
    }

    /**
     * Queries the list of accounts.
     *
     * @param request - DescribeAccountListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAccountListResponse
     *
     * @param DescribeAccountListRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeAccountListResponse
     */
    public function describeAccountListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountType) {
            @$query['AccountType'] = $request->accountType;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAccountList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAccountListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of accounts.
     *
     * @param request - DescribeAccountListRequest
     *
     * @returns DescribeAccountListResponse
     *
     * @param DescribeAccountListRequest $request
     *
     * @return DescribeAccountListResponse
     */
    public function describeAccountList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAccountListWithOptions($request, $runtime);
    }

    /**
     * Queries the O&M window configuration.
     *
     * @param request - DescribeActiveOperationMaintainConfRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationMaintainConfResponse
     *
     * @param DescribeActiveOperationMaintainConfRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return DescribeActiveOperationMaintainConfResponse
     */
    public function describeActiveOperationMaintainConfWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveOperationMaintainConf',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationMaintainConfResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the O&M window configuration.
     *
     * @param request - DescribeActiveOperationMaintainConfRequest
     *
     * @returns DescribeActiveOperationMaintainConfResponse
     *
     * @param DescribeActiveOperationMaintainConfRequest $request
     *
     * @return DescribeActiveOperationMaintainConfResponse
     */
    public function describeActiveOperationMaintainConf($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationMaintainConfWithOptions($request, $runtime);
    }

    /**
     * Retrieves the total number of O&M events.
     *
     * @param request - DescribeActiveOperationTaskCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationTaskCountResponse
     *
     * @param DescribeActiveOperationTaskCountRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeActiveOperationTaskCountResponse
     */
    public function describeActiveOperationTaskCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveOperationTaskCount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTaskCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the total number of O&M events.
     *
     * @param request - DescribeActiveOperationTaskCountRequest
     *
     * @returns DescribeActiveOperationTaskCountResponse
     *
     * @param DescribeActiveOperationTaskCountRequest $request
     *
     * @return DescribeActiveOperationTaskCountResponse
     */
    public function describeActiveOperationTaskCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationTaskCountWithOptions($request, $runtime);
    }

    /**
     * Queries O&M events.
     *
     * @param request - DescribeActiveOperationTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationTasksResponse
     *
     * @param DescribeActiveOperationTasksRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeActiveOperationTasksResponse
     */
    public function describeActiveOperationTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveOperationTasks',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries O&M events.
     *
     * @param request - DescribeActiveOperationTasksRequest
     *
     * @returns DescribeActiveOperationTasksResponse
     *
     * @param DescribeActiveOperationTasksRequest $request
     *
     * @return DescribeActiveOperationTasksResponse
     */
    public function describeActiveOperationTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationTasksWithOptions($request, $runtime);
    }

    /**
     * Lists cold storage tables.
     *
     * @param request - DescribeArchiveTableListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeArchiveTableListResponse
     *
     * @param DescribeArchiveTableListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeArchiveTableListResponse
     */
    public function describeArchiveTableListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->schemaName) {
            @$query['SchemaName'] = $request->schemaName;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeArchiveTableList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeArchiveTableListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists cold storage tables.
     *
     * @param request - DescribeArchiveTableListRequest
     *
     * @returns DescribeArchiveTableListResponse
     *
     * @param DescribeArchiveTableListRequest $request
     *
     * @return DescribeArchiveTableListResponse
     */
    public function describeArchiveTableList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeArchiveTableListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of zones that support cross-region operations, typically used for multi-region deployment or data replication scenarios.
     *
     * @param request - DescribeAvailableCrossRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAvailableCrossRegionsResponse
     *
     * @param DescribeAvailableCrossRegionsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeAvailableCrossRegionsResponse
     */
    public function describeAvailableCrossRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAvailableCrossRegions',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAvailableCrossRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of zones that support cross-region operations, typically used for multi-region deployment or data replication scenarios.
     *
     * @param request - DescribeAvailableCrossRegionsRequest
     *
     * @returns DescribeAvailableCrossRegionsResponse
     *
     * @param DescribeAvailableCrossRegionsRequest $request
     *
     * @return DescribeAvailableCrossRegionsResponse
     */
    public function describeAvailableCrossRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAvailableCrossRegionsWithOptions($request, $runtime);
    }

    /**
     * Queries the backup settings of an instance.
     *
     * @param request - DescribeBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupPolicyResponse
     *
     * @param DescribeBackupPolicyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeBackupPolicyResponse
     */
    public function describeBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupPolicy',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the backup settings of an instance.
     *
     * @param request - DescribeBackupPolicyRequest
     *
     * @returns DescribeBackupPolicyResponse
     *
     * @param DescribeBackupPolicyRequest $request
     *
     * @return DescribeBackupPolicyResponse
     */
    public function describeBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a backup set.
     *
     * @param request - DescribeBackupSetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupSetResponse
     *
     * @param DescribeBackupSetRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeBackupSetResponse
     */
    public function describeBackupSetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupSetId) {
            @$query['BackupSetId'] = $request->backupSetId;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->destCrossRegion) {
            @$query['DestCrossRegion'] = $request->destCrossRegion;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupSet',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupSetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a backup set.
     *
     * @param request - DescribeBackupSetRequest
     *
     * @returns DescribeBackupSetResponse
     *
     * @param DescribeBackupSetRequest $request
     *
     * @return DescribeBackupSetResponse
     */
    public function describeBackupSet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupSetWithOptions($request, $runtime);
    }

    /**
     * Queries the list of backup sets.
     *
     * @param request - DescribeBackupSetListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupSetListResponse
     *
     * @param DescribeBackupSetListRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeBackupSetListResponse
     */
    public function describeBackupSetListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupSetList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupSetListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of backup sets.
     *
     * @param request - DescribeBackupSetListRequest
     *
     * @returns DescribeBackupSetListResponse
     *
     * @param DescribeBackupSetListRequest $request
     *
     * @return DescribeBackupSetListResponse
     */
    public function describeBackupSetList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupSetListWithOptions($request, $runtime);
    }

    /**
     * Queries binary logs.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeBinaryLogListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBinaryLogListResponse
     *
     * @param DescribeBinaryLogListRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeBinaryLogListResponse
     */
    public function describeBinaryLogListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBinaryLogList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBinaryLogListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries binary logs.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeBinaryLogListRequest
     *
     * @returns DescribeBinaryLogListResponse
     *
     * @param DescribeBinaryLogListRequest $request
     *
     * @return DescribeBinaryLogListResponse
     */
    public function describeBinaryLogList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBinaryLogListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of instance specifications.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all logs log record end time is after the query start time and log record start time is before the query end time.
     * - When DownloadLink is not NULL, you can download the backup file from this URL. The URL is valid for 2 days after it is generated. Download the file before the expiration time.
     *
     * @param request - DescribeCdcClassListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCdcClassListResponse
     *
     * @param DescribeCdcClassListRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeCdcClassListResponse
     */
    public function describeCdcClassListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCdcClassList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCdcClassListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of instance specifications.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all logs log record end time is after the query start time and log record start time is before the query end time.
     * - When DownloadLink is not NULL, you can download the backup file from this URL. The URL is valid for 2 days after it is generated. Download the file before the expiration time.
     *
     * @param request - DescribeCdcClassListRequest
     *
     * @returns DescribeCdcClassListResponse
     *
     * @param DescribeCdcClassListRequest $request
     *
     * @return DescribeCdcClassListResponse
     */
    public function describeCdcClassList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCdcClassListWithOptions($request, $runtime);
    }

    /**
     * Queries the CDC information.
     *
     * @param request - DescribeCdcInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCdcInfoResponse
     *
     * @param DescribeCdcInfoRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeCdcInfoResponse
     */
    public function describeCdcInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCdcInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCdcInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the CDC information.
     *
     * @param request - DescribeCdcInfoRequest
     *
     * @returns DescribeCdcInfoResponse
     *
     * @param DescribeCdcInfoRequest $request
     *
     * @return DescribeCdcInfoResponse
     */
    public function describeCdcInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCdcInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the list of CDC versions.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeCdcVersionListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCdcVersionListResponse
     *
     * @param DescribeCdcVersionListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeCdcVersionListResponse
     */
    public function describeCdcVersionListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCdcVersionList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCdcVersionListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of CDC versions.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeCdcVersionListRequest
     *
     * @returns DescribeCdcVersionListResponse
     *
     * @param DescribeCdcVersionListRequest $request
     *
     * @return DescribeCdcVersionListResponse
     */
    public function describeCdcVersionList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCdcVersionListWithOptions($request, $runtime);
    }

    /**
     * Invokes the DescribeCharacterSet operation to query the character set types supported by the database on the target instance.
     *
     * @param request - DescribeCharacterSetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCharacterSetResponse
     *
     * @param DescribeCharacterSetRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeCharacterSetResponse
     */
    public function describeCharacterSetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCharacterSet',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCharacterSetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the DescribeCharacterSet operation to query the character set types supported by the database on the target instance.
     *
     * @param request - DescribeCharacterSetRequest
     *
     * @returns DescribeCharacterSetResponse
     *
     * @param DescribeCharacterSetRequest $request
     *
     * @return DescribeCharacterSetResponse
     */
    public function describeCharacterSet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCharacterSetWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of cold storage.
     *
     * @param request - DescribeColdDataBasicInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeColdDataBasicInfoResponse
     *
     * @param DescribeColdDataBasicInfoRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeColdDataBasicInfoResponse
     */
    public function describeColdDataBasicInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeColdDataBasicInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeColdDataBasicInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of cold storage.
     *
     * @param request - DescribeColdDataBasicInfoRequest
     *
     * @returns DescribeColdDataBasicInfoResponse
     *
     * @param DescribeColdDataBasicInfoRequest $request
     *
     * @return DescribeColdDataBasicInfoResponse
     */
    public function describeColdDataBasicInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeColdDataBasicInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the column store specifications of an instance.
     *
     * @param request - DescribeColumnarClassListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeColumnarClassListResponse
     *
     * @param DescribeColumnarClassListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeColumnarClassListResponse
     */
    public function describeColumnarClassListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeColumnarClassList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeColumnarClassListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the column store specifications of an instance.
     *
     * @param request - DescribeColumnarClassListRequest
     *
     * @returns DescribeColumnarClassListResponse
     *
     * @param DescribeColumnarClassListRequest $request
     *
     * @return DescribeColumnarClassListResponse
     */
    public function describeColumnarClassList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeColumnarClassListWithOptions($request, $runtime);
    }

    /**
     * Queries column store information.
     *
     * @param request - DescribeColumnarInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeColumnarInfoResponse
     *
     * @param DescribeColumnarInfoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeColumnarInfoResponse
     */
    public function describeColumnarInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeColumnarInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeColumnarInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries column store information.
     *
     * @param request - DescribeColumnarInfoRequest
     *
     * @returns DescribeColumnarInfoResponse
     *
     * @param DescribeColumnarInfoRequest $request
     *
     * @return DescribeColumnarInfoResponse
     */
    public function describeColumnarInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeColumnarInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the column store version information.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for 2 days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeColumnarVersionListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeColumnarVersionListResponse
     *
     * @param DescribeColumnarVersionListRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeColumnarVersionListResponse
     */
    public function describeColumnarVersionListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeColumnarVersionList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeColumnarVersionListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the column store version information.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for 2 days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeColumnarVersionListRequest
     *
     * @returns DescribeColumnarVersionListResponse
     *
     * @param DescribeColumnarVersionListRequest $request
     *
     * @return DescribeColumnarVersionListResponse
     */
    public function describeColumnarVersionList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeColumnarVersionListWithOptions($request, $runtime);
    }

    /**
     * Retrieves the property information of a specified component, including the property name and type.
     *
     * @param request - DescribeComponentPropetiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeComponentPropetiesResponse
     *
     * @param DescribeComponentPropetiesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeComponentPropetiesResponse
     */
    public function describeComponentPropetiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->commodityCode) {
            @$query['CommodityCode'] = $request->commodityCode;
        }

        if (null !== $request->componentName) {
            @$query['ComponentName'] = $request->componentName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeComponentPropeties',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeComponentPropetiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the property information of a specified component, including the property name and type.
     *
     * @param request - DescribeComponentPropetiesRequest
     *
     * @returns DescribeComponentPropetiesResponse
     *
     * @param DescribeComponentPropetiesRequest $request
     *
     * @return DescribeComponentPropetiesResponse
     */
    public function describeComponentPropeties($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeComponentPropetiesWithOptions($request, $runtime);
    }

    /**
     * Queries the management credentials of the context service.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContext0ConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContext0ConfigResponse
     *
     * @param DescribeContext0ConfigRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeContext0ConfigResponse
     */
    public function describeContext0ConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContext0Config',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContext0ConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the management credentials of the context service.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContext0ConfigRequest
     *
     * @returns DescribeContext0ConfigResponse
     *
     * @param DescribeContext0ConfigRequest $request
     *
     * @return DescribeContext0ConfigResponse
     */
    public function describeContext0Config($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContext0ConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the details of context service instances.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data delivery. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContext0InfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContext0InfoResponse
     *
     * @param DescribeContext0InfoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeContext0InfoResponse
     */
    public function describeContext0InfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContext0Info',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContext0InfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of context service instances.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data delivery. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContext0InfoRequest
     *
     * @returns DescribeContext0InfoResponse
     *
     * @param DescribeContext0InfoRequest $request
     *
     * @return DescribeContext0InfoResponse
     */
    public function describeContext0Info($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContext0InfoWithOptions($request, $runtime);
    }

    /**
     * Queries the context service whitelist.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data processing, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContext0SecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContext0SecurityIpsResponse
     *
     * @param DescribeContext0SecurityIpsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeContext0SecurityIpsResponse
     */
    public function describeContext0SecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContext0SecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContext0SecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the context service whitelist.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data processing, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContext0SecurityIpsRequest
     *
     * @returns DescribeContext0SecurityIpsResponse
     *
     * @param DescribeContext0SecurityIpsRequest $request
     *
     * @return DescribeContext0SecurityIpsResponse
     */
    public function describeContext0SecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContext0SecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Queries the management credentials of ContextDB-X.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContextDBConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContextDBConfigResponse
     *
     * @param DescribeContextDBConfigRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeContextDBConfigResponse
     */
    public function describeContextDBConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContextDBConfig',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContextDBConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the management credentials of ContextDB-X.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContextDBConfigRequest
     *
     * @returns DescribeContextDBConfigResponse
     *
     * @param DescribeContextDBConfigRequest $request
     *
     * @return DescribeContextDBConfigResponse
     */
    public function describeContextDBConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContextDBConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the information of ContextDB-X instances.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContextDBInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContextDBInfoResponse
     *
     * @param DescribeContextDBInfoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeContextDBInfoResponse
     */
    public function describeContextDBInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContextDBInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContextDBInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of ContextDB-X instances.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContextDBInfoRequest
     *
     * @returns DescribeContextDBInfoResponse
     *
     * @param DescribeContextDBInfoRequest $request
     *
     * @return DescribeContextDBInfoResponse
     */
    public function describeContextDBInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContextDBInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the ContextDB-X whitelist.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data delivery. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContextDBSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContextDBSecurityIpsResponse
     *
     * @param DescribeContextDBSecurityIpsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeContextDBSecurityIpsResponse
     */
    public function describeContextDBSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContextDBSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContextDBSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the ContextDB-X whitelist.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data delivery. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeContextDBSecurityIpsRequest
     *
     * @returns DescribeContextDBSecurityIpsResponse
     *
     * @param DescribeContextDBSecurityIpsRequest $request
     *
     * @return DescribeContextDBSecurityIpsResponse
     */
    public function describeContextDBSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContextDBSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of custom endpoints.
     *
     * @remarks
     * Retrieves the list of custom endpoints configured by users to facilitate the management and viewing of private connections or VPC endpoint service settings.
     *
     * @param request - DescribeCustomEndpointListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomEndpointListResponse
     *
     * @param DescribeCustomEndpointListRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeCustomEndpointListResponse
     */
    public function describeCustomEndpointListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->checkDeleteCN) {
            @$query['CheckDeleteCN'] = $request->checkDeleteCN;
        }

        if (null !== $request->customEndpointIds) {
            @$query['CustomEndpointIds'] = $request->customEndpointIds;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomEndpointList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomEndpointListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of custom endpoints.
     *
     * @remarks
     * Retrieves the list of custom endpoints configured by users to facilitate the management and viewing of private connections or VPC endpoint service settings.
     *
     * @param request - DescribeCustomEndpointListRequest
     *
     * @returns DescribeCustomEndpointListResponse
     *
     * @param DescribeCustomEndpointListRequest $request
     *
     * @return DescribeCustomEndpointListResponse
     */
    public function describeCustomEndpointList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomEndpointListWithOptions($request, $runtime);
    }

    /**
     * Queries the attributes of an instance.
     *
     * @remarks
     * This operation retrieves the list of custom endpoints configured by the user to facilitate the management and viewing of PrivateLink or VPC endpoint service settings.
     *
     * @param request - DescribeDBInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceAttributeResponse
     *
     * @param DescribeDBInstanceAttributeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDBInstanceAttributeResponse
     */
    public function describeDBInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceAttribute',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the attributes of an instance.
     *
     * @remarks
     * This operation retrieves the list of custom endpoints configured by the user to facilitate the management and viewing of PrivateLink or VPC endpoint service settings.
     *
     * @param request - DescribeDBInstanceAttributeRequest
     *
     * @returns DescribeDBInstanceAttributeResponse
     *
     * @param DescribeDBInstanceAttributeRequest $request
     *
     * @return DescribeDBInstanceAttributeResponse
     */
    public function describeDBInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the configuration parameters of an instance.
     *
     * @param request - DescribeDBInstanceConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceConfigResponse
     *
     * @param DescribeDBInstanceConfigRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeDBInstanceConfigResponse
     */
    public function describeDBInstanceConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configName) {
            @$query['ConfigName'] = $request->configName;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceConfig',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the configuration parameters of an instance.
     *
     * @param request - DescribeDBInstanceConfigRequest
     *
     * @returns DescribeDBInstanceConfigResponse
     *
     * @param DescribeDBInstanceConfigRequest $request
     *
     * @return DescribeDBInstanceConfigResponse
     */
    public function describeDBInstanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceConfigWithOptions($request, $runtime);
    }

    /**
     * Queries custom endpoints.
     *
     * @remarks
     * Retrieves a list of custom endpoints configured by the user to facilitate the management and viewing of private connections or VPC endpoint services.
     *
     * @param request - DescribeDBInstanceEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceEndpointResponse
     *
     * @param DescribeDBInstanceEndpointRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDBInstanceEndpointResponse
     */
    public function describeDBInstanceEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries custom endpoints.
     *
     * @remarks
     * Retrieves a list of custom endpoints configured by the user to facilitate the management and viewing of private connections or VPC endpoint services.
     *
     * @param request - DescribeDBInstanceEndpointRequest
     *
     * @returns DescribeDBInstanceEndpointResponse
     *
     * @param DescribeDBInstanceEndpointRequest $request
     *
     * @return DescribeDBInstanceEndpointResponse
     */
    public function describeDBInstanceEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceEndpointWithOptions($request, $runtime);
    }

    /**
     * Queries the high availability (HA) information of an instance.
     *
     * @param request - DescribeDBInstanceHARequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceHAResponse
     *
     * @param DescribeDBInstanceHARequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeDBInstanceHAResponse
     */
    public function describeDBInstanceHAWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceHA',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceHAResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the high availability (HA) information of an instance.
     *
     * @param request - DescribeDBInstanceHARequest
     *
     * @returns DescribeDBInstanceHAResponse
     *
     * @param DescribeDBInstanceHARequest $request
     *
     * @return DescribeDBInstanceHAResponse
     */
    public function describeDBInstanceHA($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceHAWithOptions($request, $runtime);
    }

    /**
     * Retrieves SSL information.
     *
     * @param request - DescribeDBInstanceSSLRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceSSLResponse
     *
     * @param DescribeDBInstanceSSLRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeDBInstanceSSLResponse
     */
    public function describeDBInstanceSSLWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceSSL',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceSSLResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves SSL information.
     *
     * @param request - DescribeDBInstanceSSLRequest
     *
     * @returns DescribeDBInstanceSSLResponse
     *
     * @param DescribeDBInstanceSSLRequest $request
     *
     * @return DescribeDBInstanceSSLResponse
     */
    public function describeDBInstanceSSL($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceSSLWithOptions($request, $runtime);
    }

    /**
     * Retrieves the TDE details of an instance.
     *
     * @param request - DescribeDBInstanceTDERequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceTDEResponse
     *
     * @param DescribeDBInstanceTDERequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeDBInstanceTDEResponse
     */
    public function describeDBInstanceTDEWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceTDE',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceTDEResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the TDE details of an instance.
     *
     * @param request - DescribeDBInstanceTDERequest
     *
     * @returns DescribeDBInstanceTDEResponse
     *
     * @param DescribeDBInstanceTDERequest $request
     *
     * @return DescribeDBInstanceTDEResponse
     */
    public function describeDBInstanceTDE($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceTDEWithOptions($request, $runtime);
    }

    /**
     * Queries the topology information of an instance.
     *
     * @param request - DescribeDBInstanceTopologyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceTopologyResponse
     *
     * @param DescribeDBInstanceTopologyRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDBInstanceTopologyResponse
     */
    public function describeDBInstanceTopologyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->minuteSimple) {
            @$query['MinuteSimple'] = $request->minuteSimple;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceTopology',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceTopologyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the topology information of an instance.
     *
     * @param request - DescribeDBInstanceTopologyRequest
     *
     * @returns DescribeDBInstanceTopologyResponse
     *
     * @param DescribeDBInstanceTopologyRequest $request
     *
     * @return DescribeDBInstanceTopologyResponse
     */
    public function describeDBInstanceTopology($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceTopologyWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of an instance based on its endpoint.
     *
     * @param request - DescribeDBInstanceViaEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceViaEndpointResponse
     *
     * @param DescribeDBInstanceViaEndpointRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeDBInstanceViaEndpointResponse
     */
    public function describeDBInstanceViaEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endpoint) {
            @$query['Endpoint'] = $request->endpoint;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceViaEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceViaEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of an instance based on its endpoint.
     *
     * @param request - DescribeDBInstanceViaEndpointRequest
     *
     * @returns DescribeDBInstanceViaEndpointResponse
     *
     * @param DescribeDBInstanceViaEndpointRequest $request
     *
     * @return DescribeDBInstanceViaEndpointResponse
     */
    public function describeDBInstanceViaEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceViaEndpointWithOptions($request, $runtime);
    }

    /**
     * Queries a list of instances.
     *
     * @param request - DescribeDBInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstancesResponse
     *
     * @param DescribeDBInstancesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeDBInstancesResponse
     */
    public function describeDBInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dbVersion) {
            @$query['DbVersion'] = $request->dbVersion;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->mustHasCdc) {
            @$query['MustHasCdc'] = $request->mustHasCdc;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->series) {
            @$query['Series'] = $request->series;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstances',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of instances.
     *
     * @param request - DescribeDBInstancesRequest
     *
     * @returns DescribeDBInstancesResponse
     *
     * @param DescribeDBInstancesRequest $request
     *
     * @return DescribeDBInstancesResponse
     */
    public function describeDBInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the performance data of an instance.
     *
     * @remarks
     * Note:
     * - The **endpoint** for this operation is different from other operations. Use **polardbx.aliyuncs.com** for the Chinese mainland and Singapore regions, and use **polardbx.{region id}.aliyunc.com** for other regions.
     * - If a "service unavailable" error occurs when debugging this API operation, check whether the **endpoint** is correct. You can switch the **service address** to **Dubai** or **India** to change the **endpoint** to **polardbx.aliyuncs.com**.
     *
     * @param request - DescribeDBNodePerformanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBNodePerformanceResponse
     *
     * @param DescribeDBNodePerformanceRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeDBNodePerformanceResponse
     */
    public function describeDBNodePerformanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->DBNodeIds) {
            @$query['DBNodeIds'] = $request->DBNodeIds;
        }

        if (null !== $request->DBNodeRole) {
            @$query['DBNodeRole'] = $request->DBNodeRole;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBNodePerformance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBNodePerformanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the performance data of an instance.
     *
     * @remarks
     * Note:
     * - The **endpoint** for this operation is different from other operations. Use **polardbx.aliyuncs.com** for the Chinese mainland and Singapore regions, and use **polardbx.{region id}.aliyunc.com** for other regions.
     * - If a "service unavailable" error occurs when debugging this API operation, check whether the **endpoint** is correct. You can switch the **service address** to **Dubai** or **India** to change the **endpoint** to **polardbx.aliyuncs.com**.
     *
     * @param request - DescribeDBNodePerformanceRequest
     *
     * @returns DescribeDBNodePerformanceResponse
     *
     * @param DescribeDBNodePerformanceRequest $request
     *
     * @return DescribeDBNodePerformanceResponse
     */
    public function describeDBNodePerformance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBNodePerformanceWithOptions($request, $runtime);
    }

    /**
     * Queries the execution details of a data import task.
     *
     * @param request - DescribeDataImportTaskInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDataImportTaskInfoResponse
     *
     * @param DescribeDataImportTaskInfoRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDataImportTaskInfoResponse
     */
    public function describeDataImportTaskInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->failPageNumber) {
            @$query['FailPageNumber'] = $request->failPageNumber;
        }

        if (null !== $request->failPageSize) {
            @$query['FailPageSize'] = $request->failPageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        if (null !== $request->successPageNumber) {
            @$query['SuccessPageNumber'] = $request->successPageNumber;
        }

        if (null !== $request->successPageSize) {
            @$query['SuccessPageSize'] = $request->successPageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDataImportTaskInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDataImportTaskInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution details of a data import task.
     *
     * @param request - DescribeDataImportTaskInfoRequest
     *
     * @returns DescribeDataImportTaskInfoResponse
     *
     * @param DescribeDataImportTaskInfoRequest $request
     *
     * @return DescribeDataImportTaskInfoResponse
     */
    public function describeDataImportTaskInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDataImportTaskInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the list of databases by calling the DescribeDbList operation.
     *
     * @param request - DescribeDbListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDbListResponse
     *
     * @param DescribeDbListRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeDbListResponse
     */
    public function describeDbListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDbList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDbListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of databases by calling the DescribeDbList operation.
     *
     * @param request - DescribeDbListRequest
     *
     * @returns DescribeDbListResponse
     *
     * @param DescribeDbListRequest $request
     *
     * @return DescribeDbListResponse
     */
    public function describeDbList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDbListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of database tables by calling the DescribeDistributeTableList operation.
     *
     * @param request - DescribeDistributeTableListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDistributeTableListResponse
     *
     * @param DescribeDistributeTableListRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDistributeTableListResponse
     */
    public function describeDistributeTableListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDistributeTableList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDistributeTableListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of database tables by calling the DescribeDistributeTableList operation.
     *
     * @param request - DescribeDistributeTableListRequest
     *
     * @returns DescribeDistributeTableListResponse
     *
     * @param DescribeDistributeTableListRequest $request
     *
     * @return DescribeDistributeTableListResponse
     */
    public function describeDistributeTableList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDistributeTableListWithOptions($request, $runtime);
    }

    /**
     * Queries the currently enabled cross-zone configurations.
     *
     * @param request - DescribeEnabledCrossRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEnabledCrossRegionsResponse
     *
     * @param DescribeEnabledCrossRegionsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeEnabledCrossRegionsResponse
     */
    public function describeEnabledCrossRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEnabledCrossRegions',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEnabledCrossRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the currently enabled cross-zone configurations.
     *
     * @param request - DescribeEnabledCrossRegionsRequest
     *
     * @returns DescribeEnabledCrossRegionsResponse
     *
     * @param DescribeEnabledCrossRegionsRequest $request
     *
     * @return DescribeEnabledCrossRegionsResponse
     */
    public function describeEnabledCrossRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEnabledCrossRegionsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of PolarDB-X assessment import tasks.
     *
     * @param request - DescribeEvaluateAndImportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEvaluateAndImportTaskResponse
     *
     * @param DescribeEvaluateAndImportTaskRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeEvaluateAndImportTaskResponse
     */
    public function describeEvaluateAndImportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEvaluateAndImportTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEvaluateAndImportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of PolarDB-X assessment import tasks.
     *
     * @param request - DescribeEvaluateAndImportTaskRequest
     *
     * @returns DescribeEvaluateAndImportTaskResponse
     *
     * @param DescribeEvaluateAndImportTaskRequest $request
     *
     * @return DescribeEvaluateAndImportTaskResponse
     */
    public function describeEvaluateAndImportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEvaluateAndImportTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the list of PolarDB-X assessment import tasks.
     *
     * @remarks
     * The CreateDataImportTask operation creates a data import task. It supports importing SQL or CSV files stored in OSS, on ECS instances, or directly passed in the request into a target database instance. By specifying the instance ID, database name, engine type, data source (such as the OSS path), and import type, the system asynchronously or synchronously writes data. This operation is suitable for scenarios such as data migration, initialization, and data backfilling. It returns a task ID for subsequent status query and management.
     *
     * @param request - DescribeEvaluateAndImportTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEvaluateAndImportTasksResponse
     *
     * @param DescribeEvaluateAndImportTasksRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeEvaluateAndImportTasksResponse
     */
    public function describeEvaluateAndImportTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEvaluateAndImportTasks',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEvaluateAndImportTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of PolarDB-X assessment import tasks.
     *
     * @remarks
     * The CreateDataImportTask operation creates a data import task. It supports importing SQL or CSV files stored in OSS, on ECS instances, or directly passed in the request into a target database instance. By specifying the instance ID, database name, engine type, data source (such as the OSS path), and import type, the system asynchronously or synchronously writes data. This operation is suitable for scenarios such as data migration, initialization, and data backfilling. It returns a task ID for subsequent status query and management.
     *
     * @param request - DescribeEvaluateAndImportTasksRequest
     *
     * @returns DescribeEvaluateAndImportTasksResponse
     *
     * @param DescribeEvaluateAndImportTasksRequest $request
     *
     * @return DescribeEvaluateAndImportTasksResponse
     */
    public function describeEvaluateAndImportTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEvaluateAndImportTasksWithOptions($request, $runtime);
    }

    /**
     * Retrieves historical events.
     *
     * @param request - DescribeEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEventsResponse
     *
     * @param DescribeEventsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeEventsResponse
     */
    public function describeEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEvents',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves historical events.
     *
     * @param request - DescribeEventsRequest
     *
     * @returns DescribeEventsResponse
     *
     * @param DescribeEventsRequest $request
     *
     * @return DescribeEventsResponse
     */
    public function describeEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEventsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of global database network (GDN) instances.
     *
     * @param request - DescribeGdnInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGdnInstancesResponse
     *
     * @param DescribeGdnInstancesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeGdnInstancesResponse
     */
    public function describeGdnInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filterType) {
            @$query['FilterType'] = $request->filterType;
        }

        if (null !== $request->filterValue) {
            @$query['FilterValue'] = $request->filterValue;
        }

        if (null !== $request->GDNId) {
            @$query['GDNId'] = $request->GDNId;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGdnInstances',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGdnInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of global database network (GDN) instances.
     *
     * @param request - DescribeGdnInstancesRequest
     *
     * @returns DescribeGdnInstancesResponse
     *
     * @param DescribeGdnInstancesRequest $request
     *
     * @return DescribeGdnInstancesResponse
     */
    public function describeGdnInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGdnInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the memory engine information.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data processing, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeMem0InfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMem0InfoResponse
     *
     * @param DescribeMem0InfoRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeMem0InfoResponse
     */
    public function describeMem0InfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMem0Info',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMem0InfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the memory engine information.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data processing, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeMem0InfoRequest
     *
     * @returns DescribeMem0InfoResponse
     *
     * @param DescribeMem0InfoRequest $request
     *
     * @return DescribeMem0InfoResponse
     */
    public function describeMem0Info($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMem0InfoWithOptions($request, $runtime);
    }

    /**
     * Queries the whitelist of a memory engine.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Log Service charges fees for storage space, read traffic, number of requests, data processing, and data shipping. For more information about the SQL audit feature, see [Enable SQL Audit and Analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeMem0SecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMem0SecurityIpsResponse
     *
     * @param DescribeMem0SecurityIpsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeMem0SecurityIpsResponse
     */
    public function describeMem0SecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMem0SecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMem0SecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the whitelist of a memory engine.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Log Service charges fees for storage space, read traffic, number of requests, data processing, and data shipping. For more information about the SQL audit feature, see [Enable SQL Audit and Analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeMem0SecurityIpsRequest
     *
     * @returns DescribeMem0SecurityIpsResponse
     *
     * @param DescribeMem0SecurityIpsRequest $request
     *
     * @return DescribeMem0SecurityIpsResponse
     */
    public function describeMem0SecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMem0SecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Exposes instance topology information and download links for commercial backup sets to support offline restoration of cloud instances.
     *
     * @param request - DescribeOpenBackupSetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenBackupSetResponse
     *
     * @param DescribeOpenBackupSetRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeOpenBackupSetResponse
     */
    public function describeOpenBackupSetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->restoreTime) {
            @$query['RestoreTime'] = $request->restoreTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenBackupSet',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenBackupSetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exposes instance topology information and download links for commercial backup sets to support offline restoration of cloud instances.
     *
     * @param request - DescribeOpenBackupSetRequest
     *
     * @returns DescribeOpenBackupSetResponse
     *
     * @param DescribeOpenBackupSetRequest $request
     *
     * @return DescribeOpenBackupSetResponse
     */
    public function describeOpenBackupSet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenBackupSetWithOptions($request, $runtime);
    }

    /**
     * Queries the account information of PolarDBX Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DescribeOpenSearchAccountInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchAccountInfoResponse
     *
     * @param DescribeOpenSearchAccountInfoRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeOpenSearchAccountInfoResponse
     */
    public function describeOpenSearchAccountInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchAccountInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchAccountInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the account information of PolarDBX Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DescribeOpenSearchAccountInfoRequest
     *
     * @returns DescribeOpenSearchAccountInfoResponse
     *
     * @param DescribeOpenSearchAccountInfoRequest $request
     *
     * @return DescribeOpenSearchAccountInfoResponse
     */
    public function describeOpenSearchAccountInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchAccountInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the connection information of PolarDB-X Search, including internal, public, and dashboard endpoints and protocols.
     *
     * @remarks
     * During the data synchronization phase, initiates a diagnostic task for the replication task to check for anomalies such as latency, interruptions, and data inconsistency.
     *
     * @param request - DescribeOpenSearchConnectionInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchConnectionInfoResponse
     *
     * @param DescribeOpenSearchConnectionInfoRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeOpenSearchConnectionInfoResponse
     */
    public function describeOpenSearchConnectionInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchConnectionInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchConnectionInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the connection information of PolarDB-X Search, including internal, public, and dashboard endpoints and protocols.
     *
     * @remarks
     * During the data synchronization phase, initiates a diagnostic task for the replication task to check for anomalies such as latency, interruptions, and data inconsistency.
     *
     * @param request - DescribeOpenSearchConnectionInfoRequest
     *
     * @returns DescribeOpenSearchConnectionInfoResponse
     *
     * @param DescribeOpenSearchConnectionInfoRequest $request
     *
     * @return DescribeOpenSearchConnectionInfoResponse
     */
    public function describeOpenSearchConnectionInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchConnectionInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the details of PolarDB-X Search instances.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeOpenSearchInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchInfoResponse
     *
     * @param DescribeOpenSearchInfoRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeOpenSearchInfoResponse
     */
    public function describeOpenSearchInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of PolarDB-X Search instances.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeOpenSearchInfoRequest
     *
     * @returns DescribeOpenSearchInfoResponse
     *
     * @param DescribeOpenSearchInfoRequest $request
     *
     * @return DescribeOpenSearchInfoResponse
     */
    public function describeOpenSearchInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchInfoWithOptions($request, $runtime);
    }

    /**
     * Queries PolarDB-X Search instances.
     *
     * @remarks
     * Retrieves a list of custom endpoints configured by the user to facilitate the management and viewing of private connection or VPC endpoint service settings.
     *
     * @param request - DescribeOpenSearchInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchInstancesResponse
     *
     * @param DescribeOpenSearchInstancesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeOpenSearchInstancesResponse
     */
    public function describeOpenSearchInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchInstances',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries PolarDB-X Search instances.
     *
     * @remarks
     * Retrieves a list of custom endpoints configured by the user to facilitate the management and viewing of private connection or VPC endpoint service settings.
     *
     * @param request - DescribeOpenSearchInstancesRequest
     *
     * @returns DescribeOpenSearchInstancesResponse
     *
     * @param DescribeOpenSearchInstancesRequest $request
     *
     * @return DescribeOpenSearchInstancesResponse
     */
    public function describeOpenSearchInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of PolarDB-X Search nodes.
     *
     * @remarks
     * This operation retrieves the list of virtual private clouds (VPCs) available under your account for instances, allowing you to select an appropriate network environment when creating or managing database instances.
     *
     * @param request - DescribeOpenSearchNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchNodesResponse
     *
     * @param DescribeOpenSearchNodesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeOpenSearchNodesResponse
     */
    public function describeOpenSearchNodesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchNodes',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of PolarDB-X Search nodes.
     *
     * @remarks
     * This operation retrieves the list of virtual private clouds (VPCs) available under your account for instances, allowing you to select an appropriate network environment when creating or managing database instances.
     *
     * @param request - DescribeOpenSearchNodesRequest
     *
     * @returns DescribeOpenSearchNodesResponse
     *
     * @param DescribeOpenSearchNodesRequest $request
     *
     * @return DescribeOpenSearchNodesResponse
     */
    public function describeOpenSearchNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchNodesWithOptions($request, $runtime);
    }

    /**
     * Queries the resource usage of a PolarDB-X Search cluster.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DescribeOpenSearchResourceUsageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchResourceUsageResponse
     *
     * @param DescribeOpenSearchResourceUsageRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeOpenSearchResourceUsageResponse
     */
    public function describeOpenSearchResourceUsageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchResourceUsage',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchResourceUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resource usage of a PolarDB-X Search cluster.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DescribeOpenSearchResourceUsageRequest
     *
     * @returns DescribeOpenSearchResourceUsageResponse
     *
     * @param DescribeOpenSearchResourceUsageRequest $request
     *
     * @return DescribeOpenSearchResourceUsageResponse
     */
    public function describeOpenSearchResourceUsage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchResourceUsageWithOptions($request, $runtime);
    }

    /**
     * Queries the node topology of a PolarDB-X Search cluster.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can use this URL to download the backup file. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeOpenSearchTopologyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchTopologyResponse
     *
     * @param DescribeOpenSearchTopologyRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeOpenSearchTopologyResponse
     */
    public function describeOpenSearchTopologyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchTopology',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchTopologyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the node topology of a PolarDB-X Search cluster.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can use this URL to download the backup file. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeOpenSearchTopologyRequest
     *
     * @returns DescribeOpenSearchTopologyResponse
     *
     * @param DescribeOpenSearchTopologyRequest $request
     *
     * @return DescribeOpenSearchTopologyResponse
     */
    public function describeOpenSearchTopology($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchTopologyWithOptions($request, $runtime);
    }

    /**
     * Queries the PolarDB-X Search whitelists. You can filter the whitelists by network type.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeOpenSearchWhitelistsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOpenSearchWhitelistsResponse
     *
     * @param DescribeOpenSearchWhitelistsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeOpenSearchWhitelistsResponse
     */
    public function describeOpenSearchWhitelistsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOpenSearchWhitelists',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOpenSearchWhitelistsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the PolarDB-X Search whitelists. You can filter the whitelists by network type.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose end time is later than the query start time and whose start time is earlier than the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for two days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeOpenSearchWhitelistsRequest
     *
     * @returns DescribeOpenSearchWhitelistsResponse
     *
     * @param DescribeOpenSearchWhitelistsRequest $request
     *
     * @return DescribeOpenSearchWhitelistsResponse
     */
    public function describeOpenSearchWhitelists($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOpenSearchWhitelistsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of database parameter groups created by users or supported by the system, including the basic information, associated engine types, and modification time of each parameter group.
     *
     * @param request - DescribeParameterGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeParameterGroupsResponse
     *
     * @param DescribeParameterGroupsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeParameterGroupsResponse
     */
    public function describeParameterGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeParameterGroups',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeParameterGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of database parameter groups created by users or supported by the system, including the basic information, associated engine types, and modification time of each parameter group.
     *
     * @param request - DescribeParameterGroupsRequest
     *
     * @returns DescribeParameterGroupsResponse
     *
     * @param DescribeParameterGroupsRequest $request
     *
     * @return DescribeParameterGroupsResponse
     */
    public function describeParameterGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeParameterGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the parameter templates of an instance.
     *
     * @param request - DescribeParameterTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeParameterTemplatesResponse
     *
     * @param DescribeParameterTemplatesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeParameterTemplatesResponse
     */
    public function describeParameterTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->paramLevel) {
            @$query['ParamLevel'] = $request->paramLevel;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeParameterTemplates',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeParameterTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the parameter templates of an instance.
     *
     * @param request - DescribeParameterTemplatesRequest
     *
     * @returns DescribeParameterTemplatesResponse
     *
     * @param DescribeParameterTemplatesRequest $request
     *
     * @return DescribeParameterTemplatesResponse
     */
    public function describeParameterTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeParameterTemplatesWithOptions($request, $runtime);
    }

    /**
     * Queries the parameters of an instance.
     *
     * @param request - DescribeParametersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeParametersResponse
     *
     * @param DescribeParametersRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeParametersResponse
     */
    public function describeParametersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->paramLevel) {
            @$query['ParamLevel'] = $request->paramLevel;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeParameters',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeParametersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the parameters of an instance.
     *
     * @param request - DescribeParametersRequest
     *
     * @returns DescribeParametersResponse
     *
     * @param DescribeParametersRequest $request
     *
     * @return DescribeParametersResponse
     */
    public function describeParameters($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeParametersWithOptions($request, $runtime);
    }

    /**
     * Queries the details of all data nodes in a PolarDB-X instance, including node status, storage usage, and network addresses, to facilitate operations management and monitoring.
     *
     * @param request - DescribePolarxDataNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePolarxDataNodesResponse
     *
     * @param DescribePolarxDataNodesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribePolarxDataNodesResponse
     */
    public function describePolarxDataNodesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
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

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePolarxDataNodes',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePolarxDataNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of all data nodes in a PolarDB-X instance, including node status, storage usage, and network addresses, to facilitate operations management and monitoring.
     *
     * @param request - DescribePolarxDataNodesRequest
     *
     * @returns DescribePolarxDataNodesResponse
     *
     * @param DescribePolarxDataNodesRequest $request
     *
     * @return DescribePolarxDataNodesResponse
     */
    public function describePolarxDataNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePolarxDataNodesWithOptions($request, $runtime);
    }

    /**
     * Queries the access token for the agent file service.
     *
     * @remarks
     * Queries the access token for the agent file service.
     *
     * @param request - DescribePxfsAccessTokensRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfsAccessTokensResponse
     *
     * @param DescribePxfsAccessTokensRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribePxfsAccessTokensResponse
     */
    public function describePxfsAccessTokensWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->identityName) {
            @$query['IdentityName'] = $request->identityName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfsAccessTokens',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfsAccessTokensResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the access token for the agent file service.
     *
     * @remarks
     * Queries the access token for the agent file service.
     *
     * @param request - DescribePxfsAccessTokensRequest
     *
     * @returns DescribePxfsAccessTokensResponse
     *
     * @param DescribePxfsAccessTokensRequest $request
     *
     * @return DescribePxfsAccessTokensResponse
     */
    public function describePxfsAccessTokens($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfsAccessTokensWithOptions($request, $runtime);
    }

    /**
     * Queries the information of an Agent file service instance.
     *
     * @remarks
     * Queries the information of an Agent file service instance.
     *
     * @param request - DescribePxfsInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfsInfoResponse
     *
     * @param DescribePxfsInfoRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribePxfsInfoResponse
     */
    public function describePxfsInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfsInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfsInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of an Agent file service instance.
     *
     * @remarks
     * Queries the information of an Agent file service instance.
     *
     * @param request - DescribePxfsInfoRequest
     *
     * @returns DescribePxfsInfoResponse
     *
     * @param DescribePxfsInfoRequest $request
     *
     * @return DescribePxfsInfoResponse
     */
    public function describePxfsInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfsInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the whitelist for the agent file service.
     *
     * @remarks
     * Queries the whitelist for the agent file service.
     *
     * @param request - DescribePxfsSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfsSecurityIpsResponse
     *
     * @param DescribePxfsSecurityIpsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribePxfsSecurityIpsResponse
     */
    public function describePxfsSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfsSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfsSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the whitelist for the agent file service.
     *
     * @remarks
     * Queries the whitelist for the agent file service.
     *
     * @param request - DescribePxfsSecurityIpsRequest
     *
     * @returns DescribePxfsSecurityIpsResponse
     *
     * @param DescribePxfsSecurityIpsRequest $request
     *
     * @return DescribePxfsSecurityIpsResponse
     */
    public function describePxfsSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfsSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Queries the Agent file service tenant.
     *
     * @remarks
     * Queries the Agent file service tenant.
     *
     * @param request - DescribePxfsTenantRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfsTenantResponse
     *
     * @param DescribePxfsTenantRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribePxfsTenantResponse
     */
    public function describePxfsTenantWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfsTenant',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfsTenantResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Agent file service tenant.
     *
     * @remarks
     * Queries the Agent file service tenant.
     *
     * @param request - DescribePxfsTenantRequest
     *
     * @returns DescribePxfsTenantResponse
     *
     * @param DescribePxfsTenantRequest $request
     *
     * @return DescribePxfsTenantResponse
     */
    public function describePxfsTenant($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfsTenantWithOptions($request, $runtime);
    }

    /**
     * Queries the tenant identity of the Agent file service.
     *
     * @remarks
     * Queries the tenant identity of the Agent file service.
     *
     * @param request - DescribePxfsUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfsUsersResponse
     *
     * @param DescribePxfsUsersRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribePxfsUsersResponse
     */
    public function describePxfsUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfsUsers',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfsUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the tenant identity of the Agent file service.
     *
     * @remarks
     * Queries the tenant identity of the Agent file service.
     *
     * @param request - DescribePxfsUsersRequest
     *
     * @returns DescribePxfsUsersResponse
     *
     * @param DescribePxfsUsersRequest $request
     *
     * @return DescribePxfsUsersResponse
     */
    public function describePxfsUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfsUsersWithOptions($request, $runtime);
    }

    /**
     * Queries PXFuse instance information.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribePxfuseInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfuseInfoResponse
     *
     * @param DescribePxfuseInfoRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribePxfuseInfoResponse
     */
    public function describePxfuseInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfuseInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfuseInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries PXFuse instance information.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribePxfuseInfoRequest
     *
     * @returns DescribePxfuseInfoResponse
     *
     * @param DescribePxfuseInfoRequest $request
     *
     * @return DescribePxfuseInfoResponse
     */
    public function describePxfuseInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfuseInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the whitelist of a PXFuse instance.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribePxfuseSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePxfuseSecurityIpsResponse
     *
     * @param DescribePxfuseSecurityIpsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribePxfuseSecurityIpsResponse
     */
    public function describePxfuseSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePxfuseSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePxfuseSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the whitelist of a PXFuse instance.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribePxfuseSecurityIpsRequest
     *
     * @returns DescribePxfuseSecurityIpsResponse
     *
     * @param DescribePxfuseSecurityIpsRequest $request
     *
     * @return DescribePxfuseSecurityIpsResponse
     */
    public function describePxfuseSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePxfuseSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of virtual private clouds (VPCs) available for PolarDB-X.
     *
     * @remarks
     * Retrieves the list of virtual private clouds (VPCs) available in your account for instances, so that you can select an appropriate network environment when creating or managing database instances.
     *
     * @param request - DescribeRdsVpcsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRdsVpcsResponse
     *
     * @param DescribeRdsVpcsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeRdsVpcsResponse
     */
    public function describeRdsVpcsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRdsVpcs',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRdsVpcsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of virtual private clouds (VPCs) available for PolarDB-X.
     *
     * @remarks
     * Retrieves the list of virtual private clouds (VPCs) available in your account for instances, so that you can select an appropriate network environment when creating or managing database instances.
     *
     * @param request - DescribeRdsVpcsRequest
     *
     * @returns DescribeRdsVpcsResponse
     *
     * @param DescribeRdsVpcsRequest $request
     *
     * @return DescribeRdsVpcsResponse
     */
    public function describeRdsVpcs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRdsVpcsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of vSwitches available for an ApsaraDB RDS instance in a virtual private cloud (VPC).
     *
     * @remarks
     * Retrieves the list of virtual private clouds (VPCs) available in your account to help you select an appropriate network environment when you create or manage database instances.
     *
     * @param request - DescribeRdsVswitchesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRdsVswitchesResponse
     *
     * @param DescribeRdsVswitchesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeRdsVswitchesResponse
     */
    public function describeRdsVswitchesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'action' => 'DescribeRdsVswitches',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRdsVswitchesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of vSwitches available for an ApsaraDB RDS instance in a virtual private cloud (VPC).
     *
     * @remarks
     * Retrieves the list of virtual private clouds (VPCs) available in your account to help you select an appropriate network environment when you create or manage database instances.
     *
     * @param request - DescribeRdsVswitchesRequest
     *
     * @returns DescribeRdsVswitchesResponse
     *
     * @param DescribeRdsVswitchesRequest $request
     *
     * @return DescribeRdsVswitchesResponse
     */
    public function describeRdsVswitches($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRdsVswitchesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of regions.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of regions.
     *
     * @returns DescribeRegionsResponse
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions()
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRegionsWithOptions($runtime);
    }

    /**
     * Queries the details of the replication latency inspection task for an instance.
     *
     * @remarks
     * During the data synchronization phase, proactively initiates a diagnostic task for the replication task to check for anomalies such as latency, interruption, and data inconsistency.
     *
     * @param request - DescribeRplInspectionTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRplInspectionTaskResponse
     *
     * @param DescribeRplInspectionTaskRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeRplInspectionTaskResponse
     */
    public function describeRplInspectionTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->failPageNumber) {
            @$query['FailPageNumber'] = $request->failPageNumber;
        }

        if (null !== $request->failPageSize) {
            @$query['FailPageSize'] = $request->failPageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        if (null !== $request->successPageNumber) {
            @$query['SuccessPageNumber'] = $request->successPageNumber;
        }

        if (null !== $request->successPageSize) {
            @$query['SuccessPageSize'] = $request->successPageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRplInspectionTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRplInspectionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of the replication latency inspection task for an instance.
     *
     * @remarks
     * During the data synchronization phase, proactively initiates a diagnostic task for the replication task to check for anomalies such as latency, interruption, and data inconsistency.
     *
     * @param request - DescribeRplInspectionTaskRequest
     *
     * @returns DescribeRplInspectionTaskResponse
     *
     * @param DescribeRplInspectionTaskRequest $request
     *
     * @return DescribeRplInspectionTaskResponse
     */
    public function describeRplInspectionTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRplInspectionTaskWithOptions($request, $runtime);
    }

    /**
     * Displays the progress of a scale-out migration task.
     *
     * @param request - DescribeScaleOutMigrateTaskListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeScaleOutMigrateTaskListResponse
     *
     * @param DescribeScaleOutMigrateTaskListRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeScaleOutMigrateTaskListResponse
     */
    public function describeScaleOutMigrateTaskListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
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
            'action' => 'DescribeScaleOutMigrateTaskList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeScaleOutMigrateTaskListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Displays the progress of a scale-out migration task.
     *
     * @param request - DescribeScaleOutMigrateTaskListRequest
     *
     * @returns DescribeScaleOutMigrateTaskListResponse
     *
     * @param DescribeScaleOutMigrateTaskListRequest $request
     *
     * @return DescribeScaleOutMigrateTaskListResponse
     */
    public function describeScaleOutMigrateTaskList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeScaleOutMigrateTaskListWithOptions($request, $runtime);
    }

    /**
     * Queries the IP address whitelists of an instance.
     *
     * @param request - DescribeSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSecurityIpsResponse
     *
     * @param DescribeSecurityIpsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeSecurityIpsResponse
     */
    public function describeSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the IP address whitelists of an instance.
     *
     * @param request - DescribeSecurityIpsRequest
     *
     * @returns DescribeSecurityIpsResponse
     *
     * @param DescribeSecurityIpsRequest $request
     *
     * @return DescribeSecurityIpsResponse
     */
    public function describeSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Queries the status of a service account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DescribeServiceAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServiceAccountResponse
     *
     * @param DescribeServiceAccountRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeServiceAccountResponse
     */
    public function describeServiceAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeServiceAccount',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeServiceAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of a service account.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DescribeServiceAccountRequest
     *
     * @returns DescribeServiceAccountResponse
     *
     * @param DescribeServiceAccountRequest $request
     *
     * @return DescribeServiceAccountResponse
     */
    public function describeServiceAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeServiceAccountWithOptions($request, $runtime);
    }

    /**
     * Queries the storage space usage details of an instance, including the total capacity, used space, and remaining space.
     *
     * @param request - DescribeShowStorageInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeShowStorageInfoResponse
     *
     * @param DescribeShowStorageInfoRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeShowStorageInfoResponse
     */
    public function describeShowStorageInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeShowStorageInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeShowStorageInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the storage space usage details of an instance, including the total capacity, used space, and remaining space.
     *
     * @param request - DescribeShowStorageInfoRequest
     *
     * @returns DescribeShowStorageInfoResponse
     *
     * @param DescribeShowStorageInfoRequest $request
     *
     * @return DescribeShowStorageInfoResponse
     */
    public function describeShowStorageInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeShowStorageInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the details of slow SQL queries on compute nodes and storage nodes of PolarDB-X.
     *
     * @param request - DescribeSlowLogRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSlowLogRecordsResponse
     *
     * @param DescribeSlowLogRecordsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeSlowLogRecordsResponse
     */
    public function describeSlowLogRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->DBNodeIds) {
            @$query['DBNodeIds'] = $request->DBNodeIds;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSlowLogRecords',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSlowLogRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of slow SQL queries on compute nodes and storage nodes of PolarDB-X.
     *
     * @param request - DescribeSlowLogRecordsRequest
     *
     * @returns DescribeSlowLogRecordsResponse
     *
     * @param DescribeSlowLogRecordsRequest $request
     *
     * @return DescribeSlowLogRecordsResponse
     */
    public function describeSlowLogRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSlowLogRecordsWithOptions($request, $runtime);
    }

    /**
     * Retrieves SQL audit information.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeSqlAuditInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSqlAuditInfoResponse
     *
     * @param DescribeSqlAuditInfoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeSqlAuditInfoResponse
     */
    public function describeSqlAuditInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->auditAccountName) {
            @$query['AuditAccountName'] = $request->auditAccountName;
        }

        if (null !== $request->auditAccountPassword) {
            @$query['AuditAccountPassword'] = $request->auditAccountPassword;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSqlAuditInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSqlAuditInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves SQL audit information.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - DescribeSqlAuditInfoRequest
     *
     * @returns DescribeSqlAuditInfoResponse
     *
     * @param DescribeSqlAuditInfoRequest $request
     *
     * @return DescribeSqlAuditInfoResponse
     */
    public function describeSqlAuditInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSqlAuditInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the list of SQL flashback tasks by calling the DescribeSqlFlashbackTaskList operation.
     *
     * @param request - DescribeSqlFlashbackTaskListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSqlFlashbackTaskListResponse
     *
     * @param DescribeSqlFlashbackTaskListRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeSqlFlashbackTaskListResponse
     */
    public function describeSqlFlashbackTaskListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->polardbxInstanceId) {
            @$query['PolardbxInstanceId'] = $request->polardbxInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSqlFlashbackTaskList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSqlFlashbackTaskListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of SQL flashback tasks by calling the DescribeSqlFlashbackTaskList operation.
     *
     * @param request - DescribeSqlFlashbackTaskListRequest
     *
     * @returns DescribeSqlFlashbackTaskListResponse
     *
     * @param DescribeSqlFlashbackTaskListRequest $request
     *
     * @return DescribeSqlFlashbackTaskListResponse
     */
    public function describeSqlFlashbackTaskList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSqlFlashbackTaskListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of storage pools, including capacity, usage, and status.
     *
     * @param request - DescribeStoragePoolInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeStoragePoolInfoResponse
     *
     * @param DescribeStoragePoolInfoRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeStoragePoolInfoResponse
     */
    public function describeStoragePoolInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeStoragePoolInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeStoragePoolInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of storage pools, including capacity, usage, and status.
     *
     * @param request - DescribeStoragePoolInfoRequest
     *
     * @returns DescribeStoragePoolInfoResponse
     *
     * @param DescribeStoragePoolInfoRequest $request
     *
     * @return DescribeStoragePoolInfoResponse
     */
    public function describeStoragePoolInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeStoragePoolInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a database structure import task.
     *
     * @remarks
     * The CreateDataImportTask operation creates a data import task. It supports importing SQL or CSV files stored in OSS, on ECS instances, or directly passed in the request into a target database instance. By specifying the instance ID, database name, engine type, data source (such as the OSS path), and import type, the system asynchronously or synchronously performs data write operations. This operation is applicable to scenarios such as data migration, initialization, and data backfilling. It returns a task ID for subsequent status query and management.
     *
     * @param request - DescribeStructureImportTaskInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeStructureImportTaskInfoResponse
     *
     * @param DescribeStructureImportTaskInfoRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeStructureImportTaskInfoResponse
     */
    public function describeStructureImportTaskInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeStructureImportTaskInfo',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeStructureImportTaskInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a database structure import task.
     *
     * @remarks
     * The CreateDataImportTask operation creates a data import task. It supports importing SQL or CSV files stored in OSS, on ECS instances, or directly passed in the request into a target database instance. By specifying the instance ID, database name, engine type, data source (such as the OSS path), and import type, the system asynchronously or synchronously performs data write operations. This operation is applicable to scenarios such as data migration, initialization, and data backfilling. It returns a task ID for subsequent status query and management.
     *
     * @param request - DescribeStructureImportTaskInfoRequest
     *
     * @returns DescribeStructureImportTaskInfoResponse
     *
     * @param DescribeStructureImportTaskInfoRequest $request
     *
     * @return DescribeStructureImportTaskInfoResponse
     */
    public function describeStructureImportTaskInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeStructureImportTaskInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the Supabase API key.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all logs whose log record end time is after the query start time and whose log record start time is before the query end time.
     * - If DownloadLink is not NULL, you can use this URL to download the backup file. The URL is valid for 2 days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeSupabaseApiKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSupabaseApiKeyResponse
     *
     * @param DescribeSupabaseApiKeyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeSupabaseApiKeyResponse
     */
    public function describeSupabaseApiKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSupabaseApiKey',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSupabaseApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Supabase API key.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all logs whose log record end time is after the query start time and whose log record start time is before the query end time.
     * - If DownloadLink is not NULL, you can use this URL to download the backup file. The URL is valid for 2 days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeSupabaseApiKeyRequest
     *
     * @returns DescribeSupabaseApiKeyResponse
     *
     * @param DescribeSupabaseApiKeyRequest $request
     *
     * @return DescribeSupabaseApiKeyResponse
     */
    public function describeSupabaseApiKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSupabaseApiKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a Supabase instance.
     *
     * @remarks
     *
     * @param request - DescribeSupabaseInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSupabaseInstanceAttributeResponse
     *
     * @param DescribeSupabaseInstanceAttributeRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeSupabaseInstanceAttributeResponse
     */
    public function describeSupabaseInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSupabaseInstanceAttribute',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSupabaseInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a Supabase instance.
     *
     * @remarks
     *
     * @param request - DescribeSupabaseInstanceAttributeRequest
     *
     * @returns DescribeSupabaseInstanceAttributeResponse
     *
     * @param DescribeSupabaseInstanceAttributeRequest $request
     *
     * @return DescribeSupabaseInstanceAttributeResponse
     */
    public function describeSupabaseInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSupabaseInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries a list of Supabase instances.
     *
     * @remarks
     * Retrieves the list of custom endpoints configured by the user to facilitate the management and viewing of private connections or VPC endpoint service settings.
     *
     * @param request - DescribeSupabaseInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSupabaseInstancesResponse
     *
     * @param DescribeSupabaseInstancesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeSupabaseInstancesResponse
     */
    public function describeSupabaseInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSupabaseInstances',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSupabaseInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of Supabase instances.
     *
     * @remarks
     * Retrieves the list of custom endpoints configured by the user to facilitate the management and viewing of private connections or VPC endpoint service settings.
     *
     * @param request - DescribeSupabaseInstancesRequest
     *
     * @returns DescribeSupabaseInstancesResponse
     *
     * @param DescribeSupabaseInstancesRequest $request
     *
     * @return DescribeSupabaseInstancesResponse
     */
    public function describeSupabaseInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSupabaseInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the Supabase IP whitelist.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose log record end time is after the query start time and whose log record start time is before the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for 2 days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeSupabaseIpWhitelistRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSupabaseIpWhitelistResponse
     *
     * @param DescribeSupabaseIpWhitelistRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeSupabaseIpWhitelistResponse
     */
    public function describeSupabaseIpWhitelistWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSupabaseIpWhitelist',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSupabaseIpWhitelistResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Supabase IP whitelist.
     *
     * @remarks
     * - Binary log files are retained for 15 days by default.
     * - The returned log list includes all log records whose log record end time is after the query start time and whose log record start time is before the query end time.
     * - If DownloadLink is not NULL, you can download the backup file by using this URL. The URL is valid for 2 days after it is generated. Download the file before it expires.
     *
     * @param request - DescribeSupabaseIpWhitelistRequest
     *
     * @returns DescribeSupabaseIpWhitelistResponse
     *
     * @param DescribeSupabaseIpWhitelistRequest $request
     *
     * @return DescribeSupabaseIpWhitelistResponse
     */
    public function describeSupabaseIpWhitelist($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSupabaseIpWhitelistWithOptions($request, $runtime);
    }

    /**
     * Retrieves tag information.
     *
     * @param request - DescribeTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTagsResponse
     *
     * @param DescribeTagsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeTagsResponse
     */
    public function describeTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTags',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves tag information.
     *
     * @param request - DescribeTagsRequest
     *
     * @returns DescribeTagsResponse
     *
     * @param DescribeTagsRequest $request
     *
     * @return DescribeTagsResponse
     */
    public function describeTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTagsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of tasks for an instance.
     *
     * @param request - DescribeTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTasksResponse
     *
     * @param DescribeTasksRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeTasksResponse
     */
    public function describeTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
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

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTasks',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of tasks for an instance.
     *
     * @param request - DescribeTasksRequest
     *
     * @returns DescribeTasksResponse
     *
     * @param DescribeTasksRequest $request
     *
     * @return DescribeTasksResponse
     */
    public function describeTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the current status of a task that upgrades or converts a standard instance to an Enterprise instance.
     *
     * @param request - DescribeTransformStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTransformStatusResponse
     *
     * @param DescribeTransformStatusRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeTransformStatusResponse
     */
    public function describeTransformStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->queryReport) {
            @$query['QueryReport'] = $request->queryReport;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTransformStatus',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTransformStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the current status of a task that upgrades or converts a standard instance to an Enterprise instance.
     *
     * @param request - DescribeTransformStatusRequest
     *
     * @returns DescribeTransformStatusResponse
     *
     * @param DescribeTransformStatusRequest $request
     *
     * @return DescribeTransformStatusResponse
     */
    public function describeTransformStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTransformStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of user TDE keys.
     *
     * @param request - DescribeUserEncryptionKeyListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserEncryptionKeyListResponse
     *
     * @param DescribeUserEncryptionKeyListRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeUserEncryptionKeyListResponse
     */
    public function describeUserEncryptionKeyListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUserEncryptionKeyList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserEncryptionKeyListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of user TDE keys.
     *
     * @param request - DescribeUserEncryptionKeyListRequest
     *
     * @returns DescribeUserEncryptionKeyListResponse
     *
     * @param DescribeUserEncryptionKeyListRequest $request
     *
     * @return DescribeUserEncryptionKeyListResponse
     */
    public function describeUserEncryptionKeyList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserEncryptionKeyListWithOptions($request, $runtime);
    }

    /**
     * Disables public network access to PolarDB-X Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DisableOpenSearchPublicEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableOpenSearchPublicEndpointResponse
     *
     * @param DisableOpenSearchPublicEndpointRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DisableOpenSearchPublicEndpointResponse
     */
    public function disableOpenSearchPublicEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableOpenSearchPublicEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableOpenSearchPublicEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables public network access to PolarDB-X Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - DisableOpenSearchPublicEndpointRequest
     *
     * @returns DisableOpenSearchPublicEndpointResponse
     *
     * @param DisableOpenSearchPublicEndpointRequest $request
     *
     * @return DisableOpenSearchPublicEndpointResponse
     */
    public function disableOpenSearchPublicEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableOpenSearchPublicEndpointWithOptions($request, $runtime);
    }

    /**
     * Disables the three-role mode.
     *
     * @param request - DisableRightsSeparationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableRightsSeparationResponse
     *
     * @param DisableRightsSeparationRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableRightsSeparationResponse
     */
    public function disableRightsSeparationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dbaAccountName) {
            @$query['DbaAccountName'] = $request->dbaAccountName;
        }

        if (null !== $request->dbaAccountPassword) {
            @$query['DbaAccountPassword'] = $request->dbaAccountPassword;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableRightsSeparation',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableRightsSeparationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the three-role mode.
     *
     * @param request - DisableRightsSeparationRequest
     *
     * @returns DisableRightsSeparationResponse
     *
     * @param DisableRightsSeparationRequest $request
     *
     * @return DisableRightsSeparationResponse
     */
    public function disableRightsSeparation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableRightsSeparationWithOptions($request, $runtime);
    }

    /**
     * Disables the SQL audit feature.
     *
     * @remarks
     * > After the SQL audit and analysis feature is disabled, data is no longer written to Simple Log Service. However, you can still view historical data, which incurs storage and indexing fees. You can delete all data to deactivate Simple Log Service. After Simple Log Service is deactivated, no further fees are incurred. For more information about deactivating Simple Log Service, see [Deactivate Simple Log Service](https://help.aliyun.com/document_detail/90650.html).
     *
     * @param request - DisableSqlAuditRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableSqlAuditResponse
     *
     * @param DisableSqlAuditRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DisableSqlAuditResponse
     */
    public function disableSqlAuditWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->auditAccountName) {
            @$query['AuditAccountName'] = $request->auditAccountName;
        }

        if (null !== $request->auditAccountPassword) {
            @$query['AuditAccountPassword'] = $request->auditAccountPassword;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableSqlAudit',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableSqlAuditResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the SQL audit feature.
     *
     * @remarks
     * > After the SQL audit and analysis feature is disabled, data is no longer written to Simple Log Service. However, you can still view historical data, which incurs storage and indexing fees. You can delete all data to deactivate Simple Log Service. After Simple Log Service is deactivated, no further fees are incurred. For more information about deactivating Simple Log Service, see [Deactivate Simple Log Service](https://help.aliyun.com/document_detail/90650.html).
     *
     * @param request - DisableSqlAuditRequest
     *
     * @returns DisableSqlAuditResponse
     *
     * @param DisableSqlAuditRequest $request
     *
     * @return DisableSqlAuditResponse
     */
    public function disableSqlAudit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableSqlAuditWithOptions($request, $runtime);
    }

    /**
     * Enables public network access for PolarDB-X Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - EnableOpenSearchPublicEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableOpenSearchPublicEndpointResponse
     *
     * @param EnableOpenSearchPublicEndpointRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return EnableOpenSearchPublicEndpointResponse
     */
    public function enableOpenSearchPublicEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableOpenSearchPublicEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableOpenSearchPublicEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables public network access for PolarDB-X Search.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - EnableOpenSearchPublicEndpointRequest
     *
     * @returns EnableOpenSearchPublicEndpointResponse
     *
     * @param EnableOpenSearchPublicEndpointRequest $request
     *
     * @return EnableOpenSearchPublicEndpointResponse
     */
    public function enableOpenSearchPublicEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableOpenSearchPublicEndpointWithOptions($request, $runtime);
    }

    /**
     * Enables the three-role mode.
     *
     * @param request - EnableRightsSeparationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableRightsSeparationResponse
     *
     * @param EnableRightsSeparationRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return EnableRightsSeparationResponse
     */
    public function enableRightsSeparationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->auditAccountDescription) {
            @$query['AuditAccountDescription'] = $request->auditAccountDescription;
        }

        if (null !== $request->auditAccountName) {
            @$query['AuditAccountName'] = $request->auditAccountName;
        }

        if (null !== $request->auditAccountPassword) {
            @$query['AuditAccountPassword'] = $request->auditAccountPassword;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountDescription) {
            @$query['SecurityAccountDescription'] = $request->securityAccountDescription;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableRightsSeparation',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableRightsSeparationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the three-role mode.
     *
     * @param request - EnableRightsSeparationRequest
     *
     * @returns EnableRightsSeparationResponse
     *
     * @param EnableRightsSeparationRequest $request
     *
     * @return EnableRightsSeparationResponse
     */
    public function enableRightsSeparation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableRightsSeparationWithOptions($request, $runtime);
    }

    /**
     * Enables the SQL audit feature.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - EnableSqlAuditRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableSqlAuditResponse
     *
     * @param EnableSqlAuditRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return EnableSqlAuditResponse
     */
    public function enableSqlAuditWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->auditAccountName) {
            @$query['AuditAccountName'] = $request->auditAccountName;
        }

        if (null !== $request->auditAccountPassword) {
            @$query['AuditAccountPassword'] = $request->auditAccountPassword;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->expireAfterDays) {
            @$query['ExpireAfterDays'] = $request->expireAfterDays;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableSqlAudit',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableSqlAuditResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the SQL audit feature.
     *
     * @remarks
     * > * The SQL audit and analysis feature of PolarDB-X 2.0 is free of charge. However, Simple Log Service charges fees for storage space, read traffic, number of requests, data transformation, and data shipping. For more information about the SQL audit feature, see [Enable SQL audit and analysis](https://help.aliyun.com/document_detail/184619.html).
     *
     * @param request - EnableSqlAuditRequest
     *
     * @returns EnableSqlAuditResponse
     *
     * @param EnableSqlAuditRequest $request
     *
     * @return EnableSqlAuditResponse
     */
    public function enableSqlAudit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableSqlAuditWithOptions($request, $runtime);
    }

    /**
     * Executes a metadata query.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - ExecuteMetaQueryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteMetaQueryResponse
     *
     * @param ExecuteMetaQueryRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ExecuteMetaQueryResponse
     */
    public function executeMetaQueryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->maxResultRows) {
            @$query['MaxResultRows'] = $request->maxResultRows;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sql) {
            @$query['Sql'] = $request->sql;
        }

        if (null !== $request->storageInstId) {
            @$query['StorageInstId'] = $request->storageInstId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExecuteMetaQuery',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteMetaQueryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes a metadata query.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access to the domain name.
     *
     * @param request - ExecuteMetaQueryRequest
     *
     * @returns ExecuteMetaQueryResponse
     *
     * @param ExecuteMetaQueryRequest $request
     *
     * @return ExecuteMetaQueryResponse
     */
    public function executeMetaQuery($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->executeMetaQueryWithOptions($request, $runtime);
    }

    /**
     * Queries the list of PXFS tenants.
     *
     * @remarks
     * Queries the list of PXFS tenants under a specified PolarDB-X instance and returns the tenant quota, throttling, and usage information.
     *
     * @param request - ListPxfsTenantsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPxfsTenantsResponse
     *
     * @param ListPxfsTenantsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListPxfsTenantsResponse
     */
    public function listPxfsTenantsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPxfsTenants',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPxfsTenantsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of PXFS tenants.
     *
     * @remarks
     * Queries the list of PXFS tenants under a specified PolarDB-X instance and returns the tenant quota, throttling, and usage information.
     *
     * @param request - ListPxfsTenantsRequest
     *
     * @returns ListPxfsTenantsResponse
     *
     * @param ListPxfsTenantsRequest $request
     *
     * @return ListPxfsTenantsResponse
     */
    public function listPxfsTenants($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPxfsTenantsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of tags.
     *
     * @param request - ListTagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of tags.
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

        return $this->listTagResourcesWithOptions($request, $runtime);
    }

    /**
     * Migrates an instance from one zone to another.
     *
     * @param request - MigrateDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigrateDBInstanceResponse
     *
     * @param MigrateDBInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return MigrateDBInstanceResponse
     */
    public function migrateDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->primaryZoneId) {
            @$query['PrimaryZoneId'] = $request->primaryZoneId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->secondaryZoneId) {
            @$query['SecondaryZoneId'] = $request->secondaryZoneId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        if (null !== $request->tertiaryZoneId) {
            @$query['TertiaryZoneId'] = $request->tertiaryZoneId;
        }

        if (null !== $request->topologyType) {
            @$query['TopologyType'] = $request->topologyType;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->vswitchId) {
            @$query['VswitchId'] = $request->vswitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MigrateDBInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MigrateDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates an instance from one zone to another.
     *
     * @param request - MigrateDBInstanceRequest
     *
     * @returns MigrateDBInstanceResponse
     *
     * @param MigrateDBInstanceRequest $request
     *
     * @return MigrateDBInstanceResponse
     */
    public function migrateDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->migrateDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of an account by calling the ModifyAccountDescription operation.
     *
     * @param request - ModifyAccountDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAccountDescriptionResponse
     *
     * @param ModifyAccountDescriptionRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyAccountDescriptionResponse
     */
    public function modifyAccountDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountDescription) {
            @$query['AccountDescription'] = $request->accountDescription;
        }

        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAccountDescription',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAccountDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description of an account by calling the ModifyAccountDescription operation.
     *
     * @param request - ModifyAccountDescriptionRequest
     *
     * @returns ModifyAccountDescriptionResponse
     *
     * @param ModifyAccountDescriptionRequest $request
     *
     * @return ModifyAccountDescriptionResponse
     */
    public function modifyAccountDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAccountDescriptionWithOptions($request, $runtime);
    }

    /**
     * Modifies the permissions of a standard account.
     *
     * @param request - ModifyAccountPrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAccountPrivilegeResponse
     *
     * @param ModifyAccountPrivilegeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyAccountPrivilegeResponse
     */
    public function modifyAccountPrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPrivilege) {
            @$query['AccountPrivilege'] = $request->accountPrivilege;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAccountPrivilege',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAccountPrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the permissions of a standard account.
     *
     * @param request - ModifyAccountPrivilegeRequest
     *
     * @returns ModifyAccountPrivilegeResponse
     *
     * @param ModifyAccountPrivilegeRequest $request
     *
     * @return ModifyAccountPrivilegeResponse
     */
    public function modifyAccountPrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAccountPrivilegeWithOptions($request, $runtime);
    }

    /**
     * Modifies the time configuration for O&M events.
     *
     * @param request - ModifyActiveOperationMaintainConfRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyActiveOperationMaintainConfResponse
     *
     * @param ModifyActiveOperationMaintainConfRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return ModifyActiveOperationMaintainConfResponse
     */
    public function modifyActiveOperationMaintainConfWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyActiveOperationMaintainConf',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyActiveOperationMaintainConfResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the time configuration for O&M events.
     *
     * @param request - ModifyActiveOperationMaintainConfRequest
     *
     * @returns ModifyActiveOperationMaintainConfResponse
     *
     * @param ModifyActiveOperationMaintainConfRequest $request
     *
     * @return ModifyActiveOperationMaintainConfResponse
     */
    public function modifyActiveOperationMaintainConf($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyActiveOperationMaintainConfWithOptions($request, $runtime);
    }

    /**
     * Modifies the execution time of O&M events.
     *
     * @param request - ModifyActiveOperationTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyActiveOperationTasksResponse
     *
     * @param ModifyActiveOperationTasksRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyActiveOperationTasksResponse
     */
    public function modifyActiveOperationTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        if (null !== $request->immediateStart) {
            @$query['ImmediateStart'] = $request->immediateStart;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyActiveOperationTasks',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyActiveOperationTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the execution time of O&M events.
     *
     * @param request - ModifyActiveOperationTasksRequest
     *
     * @returns ModifyActiveOperationTasksResponse
     *
     * @param ModifyActiveOperationTasksRequest $request
     *
     * @return ModifyActiveOperationTasksResponse
     */
    public function modifyActiveOperationTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyActiveOperationTasksWithOptions($request, $runtime);
    }

    /**
     * Modifies the CDC configuration.
     *
     * @remarks
     *
     * @param request - ModifyCdcClassRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCdcClassResponse
     *
     * @param ModifyCdcClassRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyCdcClassResponse
     */
    public function modifyCdcClassWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->CDCNodeCount) {
            @$query['CDCNodeCount'] = $request->CDCNodeCount;
        }

        if (null !== $request->cdcClass) {
            @$query['CdcClass'] = $request->cdcClass;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCdcClass',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCdcClassResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the CDC configuration.
     *
     * @remarks
     *
     * @param request - ModifyCdcClassRequest
     *
     * @returns ModifyCdcClassResponse
     *
     * @param ModifyCdcClassRequest $request
     *
     * @return ModifyCdcClassResponse
     */
    public function modifyCdcClass($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCdcClassWithOptions($request, $runtime);
    }

    /**
     * Modifies the column store specifications.
     *
     * @remarks
     *
     * @param request - ModifyColumnarClassRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyColumnarClassResponse
     *
     * @param ModifyColumnarClassRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyColumnarClassResponse
     */
    public function modifyColumnarClassWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->columnarClass) {
            @$query['ColumnarClass'] = $request->columnarClass;
        }

        if (null !== $request->columnarNodeCount) {
            @$query['ColumnarNodeCount'] = $request->columnarNodeCount;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyColumnarClass',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyColumnarClassResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the column store specifications.
     *
     * @remarks
     *
     * @param request - ModifyColumnarClassRequest
     *
     * @returns ModifyColumnarClassResponse
     *
     * @param ModifyColumnarClassRequest $request
     *
     * @return ModifyColumnarClassResponse
     */
    public function modifyColumnarClass($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyColumnarClassWithOptions($request, $runtime);
    }

    /**
     * Synchronously modifies the whitelists for the context service and dashboard.
     *
     * @remarks
     *
     * @param request - ModifyContext0SecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyContext0SecurityIpsResponse
     *
     * @param ModifyContext0SecurityIpsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyContext0SecurityIpsResponse
     */
    public function modifyContext0SecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyContext0SecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyContext0SecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronously modifies the whitelists for the context service and dashboard.
     *
     * @remarks
     *
     * @param request - ModifyContext0SecurityIpsRequest
     *
     * @returns ModifyContext0SecurityIpsResponse
     *
     * @param ModifyContext0SecurityIpsRequest $request
     *
     * @return ModifyContext0SecurityIpsResponse
     */
    public function modifyContext0SecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyContext0SecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Modifies the whitelist for a ContextDB-X service ReplicaSet.
     *
     * @remarks
     *
     * @param request - ModifyContextDBSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyContextDBSecurityIpsResponse
     *
     * @param ModifyContextDBSecurityIpsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyContextDBSecurityIpsResponse
     */
    public function modifyContextDBSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyContextDBSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyContextDBSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the whitelist for a ContextDB-X service ReplicaSet.
     *
     * @remarks
     *
     * @param request - ModifyContextDBSecurityIpsRequest
     *
     * @returns ModifyContextDBSecurityIpsResponse
     *
     * @param ModifyContextDBSecurityIpsRequest $request
     *
     * @return ModifyContextDBSecurityIpsResponse
     */
    public function modifyContextDBSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyContextDBSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration of a custom endpoint.
     *
     * @remarks
     * In PolarDB-X, in addition to the default primary endpoint and read-only endpoint, you can create custom endpoints to implement more flexible read/write splitting, load balancing, or business isolation strategies. The ModifyCustomEndpoint operation allows you to dynamically adjust the attributes of these custom endpoints without restarting the instance.
     *
     * @param request - ModifyCustomEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCustomEndpointResponse
     *
     * @param ModifyCustomEndpointRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifyCustomEndpointResponse
     */
    public function modifyCustomEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customEndpointId) {
            @$query['CustomEndpointId'] = $request->customEndpointId;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nodeAutoEnter) {
            @$query['NodeAutoEnter'] = $request->nodeAutoEnter;
        }

        if (null !== $request->nodeIds) {
            @$query['NodeIds'] = $request->nodeIds;
        }

        if (null !== $request->nodeRole) {
            @$query['NodeRole'] = $request->nodeRole;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCustomEndpoint',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCustomEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration of a custom endpoint.
     *
     * @remarks
     * In PolarDB-X, in addition to the default primary endpoint and read-only endpoint, you can create custom endpoints to implement more flexible read/write splitting, load balancing, or business isolation strategies. The ModifyCustomEndpoint operation allows you to dynamically adjust the attributes of these custom endpoints without restarting the instance.
     *
     * @param request - ModifyCustomEndpointRequest
     *
     * @returns ModifyCustomEndpointResponse
     *
     * @param ModifyCustomEndpointRequest $request
     *
     * @return ModifyCustomEndpointResponse
     */
    public function modifyCustomEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCustomEndpointWithOptions($request, $runtime);
    }

    /**
     * Modifies the network configurations of a custom network endpoint, such as the subnet, security group, and public network access settings.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access through the domain name.
     *
     * @param request - ModifyCustomEndpointNetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCustomEndpointNetResponse
     *
     * @param ModifyCustomEndpointNetRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyCustomEndpointNetResponse
     */
    public function modifyCustomEndpointNetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connPrefix) {
            @$query['ConnPrefix'] = $request->connPrefix;
        }

        if (null !== $request->customEndpointId) {
            @$query['CustomEndpointId'] = $request->customEndpointId;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCustomEndpointNet',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCustomEndpointNetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the network configurations of a custom network endpoint, such as the subnet, security group, and public network access settings.
     *
     * @remarks
     * Deletes the custom endpoint of a specified database instance and disables access through the domain name.
     *
     * @param request - ModifyCustomEndpointNetRequest
     *
     * @returns ModifyCustomEndpointNetResponse
     *
     * @param ModifyCustomEndpointNetRequest $request
     *
     * @return ModifyCustomEndpointNetResponse
     */
    public function modifyCustomEndpointNet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCustomEndpointNetWithOptions($request, $runtime);
    }

    /**
     * Modifies the specifications of an instance.
     *
     * @param request - ModifyDBInstanceClassRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceClassResponse
     *
     * @param ModifyDBInstanceClassRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyDBInstanceClassResponse
     */
    public function modifyDBInstanceClassWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alignStoragePrimaryAzone) {
            @$query['AlignStoragePrimaryAzone'] = $request->alignStoragePrimaryAzone;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cnClass) {
            @$query['CnClass'] = $request->cnClass;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dnClass) {
            @$query['DnClass'] = $request->dnClass;
        }

        if (null !== $request->dnStorageSpace) {
            @$query['DnStorageSpace'] = $request->dnStorageSpace;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->specifiedDNScale) {
            @$query['SpecifiedDNScale'] = $request->specifiedDNScale;
        }

        if (null !== $request->specifiedDNSpecMapJson) {
            @$query['SpecifiedDNSpecMapJson'] = $request->specifiedDNSpecMapJson;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        if (null !== $request->switchTimeMode) {
            @$query['SwitchTimeMode'] = $request->switchTimeMode;
        }

        if (null !== $request->targetDBInstanceClass) {
            @$query['TargetDBInstanceClass'] = $request->targetDBInstanceClass;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceClass',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceClassResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the specifications of an instance.
     *
     * @param request - ModifyDBInstanceClassRequest
     *
     * @returns ModifyDBInstanceClassResponse
     *
     * @param ModifyDBInstanceClassRequest $request
     *
     * @return ModifyDBInstanceClassResponse
     */
    public function modifyDBInstanceClass($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceClassWithOptions($request, $runtime);
    }

    /**
     * Calls the ModifyDBInstanceConfig operation to modify an instance configuration item.
     *
     * @param request - ModifyDBInstanceConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceConfigResponse
     *
     * @param ModifyDBInstanceConfigRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyDBInstanceConfigResponse
     */
    public function modifyDBInstanceConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configName) {
            @$query['ConfigName'] = $request->configName;
        }

        if (null !== $request->configValue) {
            @$query['ConfigValue'] = $request->configValue;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceConfig',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ModifyDBInstanceConfig operation to modify an instance configuration item.
     *
     * @param request - ModifyDBInstanceConfigRequest
     *
     * @returns ModifyDBInstanceConfigResponse
     *
     * @param ModifyDBInstanceConfigRequest $request
     *
     * @return ModifyDBInstanceConfigResponse
     */
    public function modifyDBInstanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceConfigWithOptions($request, $runtime);
    }

    /**
     * Modifies the connection string of an instance endpoint.
     *
     * @param request - ModifyDBInstanceConnectionStringRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceConnectionStringResponse
     *
     * @param ModifyDBInstanceConnectionStringRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ModifyDBInstanceConnectionStringResponse
     */
    public function modifyDBInstanceConnectionStringWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionString) {
            @$query['ConnectionString'] = $request->connectionString;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->newPort) {
            @$query['NewPort'] = $request->newPort;
        }

        if (null !== $request->newPrefix) {
            @$query['NewPrefix'] = $request->newPrefix;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceConnectionString',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceConnectionStringResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the connection string of an instance endpoint.
     *
     * @param request - ModifyDBInstanceConnectionStringRequest
     *
     * @returns ModifyDBInstanceConnectionStringResponse
     *
     * @param ModifyDBInstanceConnectionStringRequest $request
     *
     * @return ModifyDBInstanceConnectionStringResponse
     */
    public function modifyDBInstanceConnectionString($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceConnectionStringWithOptions($request, $runtime);
    }

    /**
     * Calls the ModifyDBInstanceDescription operation to modify the description of an instance.
     *
     * @param request - ModifyDBInstanceDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceDescriptionResponse
     *
     * @param ModifyDBInstanceDescriptionRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyDBInstanceDescriptionResponse
     */
    public function modifyDBInstanceDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceDescription) {
            @$query['DBInstanceDescription'] = $request->DBInstanceDescription;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceDescription',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ModifyDBInstanceDescription operation to modify the description of an instance.
     *
     * @param request - ModifyDBInstanceDescriptionRequest
     *
     * @returns ModifyDBInstanceDescriptionResponse
     *
     * @param ModifyDBInstanceDescriptionRequest $request
     *
     * @return ModifyDBInstanceDescriptionResponse
     */
    public function modifyDBInstanceDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceDescriptionWithOptions($request, $runtime);
    }

    /**
     * Modifies the maintenance window of an instance.
     *
     * @remarks
     *
     * @param request - ModifyDBInstanceMaintainTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceMaintainTimeResponse
     *
     * @param ModifyDBInstanceMaintainTimeRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ModifyDBInstanceMaintainTimeResponse
     */
    public function modifyDBInstanceMaintainTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->maintainTime) {
            @$query['MaintainTime'] = $request->maintainTime;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceMaintainTime',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceMaintainTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the maintenance window of an instance.
     *
     * @remarks
     *
     * @param request - ModifyDBInstanceMaintainTimeRequest
     *
     * @returns ModifyDBInstanceMaintainTimeResponse
     *
     * @param ModifyDBInstanceMaintainTimeRequest $request
     *
     * @return ModifyDBInstanceMaintainTimeResponse
     */
    public function modifyDBInstanceMaintainTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceMaintainTimeWithOptions($request, $runtime);
    }

    /**
     * Modifies the virtual IP address or network properties of a database instance. This operation supports changing the internal IP address, adjusting the subnet, and migrating across zones.
     *
     * @remarks
     *
     * @param request - ModifyDBInstanceVipRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceVipResponse
     *
     * @param ModifyDBInstanceVipRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyDBInstanceVipResponse
     */
    public function modifyDBInstanceVipWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceClusterName) {
            @$query['InstanceClusterName'] = $request->instanceClusterName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceVip',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceVipResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the virtual IP address or network properties of a database instance. This operation supports changing the internal IP address, adjusting the subnet, and migrating across zones.
     *
     * @remarks
     *
     * @param request - ModifyDBInstanceVipRequest
     *
     * @returns ModifyDBInstanceVipResponse
     *
     * @param ModifyDBInstanceVipRequest $request
     *
     * @return ModifyDBInstanceVipResponse
     */
    public function modifyDBInstanceVip($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceVipWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of a database.
     *
     * @param request - ModifyDatabaseDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDatabaseDescriptionResponse
     *
     * @param ModifyDatabaseDescriptionRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyDatabaseDescriptionResponse
     */
    public function modifyDatabaseDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dbDescription) {
            @$query['DbDescription'] = $request->dbDescription;
        }

        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDatabaseDescription',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDatabaseDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description of a database.
     *
     * @param request - ModifyDatabaseDescriptionRequest
     *
     * @returns ModifyDatabaseDescriptionResponse
     *
     * @param ModifyDatabaseDescriptionRequest $request
     *
     * @return ModifyDatabaseDescriptionResponse
     */
    public function modifyDatabaseDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDatabaseDescriptionWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration or migration parameters of a database engine migration task, such as the source database, destination database, migration objects, or migration mode.
     *
     * @remarks
     *
     * @param request - ModifyEngineMigrationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyEngineMigrationResponse
     *
     * @param ModifyEngineMigrationRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyEngineMigrationResponse
     */
    public function modifyEngineMigrationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStrings) {
            @$query['ConnectionStrings'] = $request->connectionStrings;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->newMasterDBInstanceName) {
            @$query['NewMasterDBInstanceName'] = $request->newMasterDBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sourceDBInstanceName) {
            @$query['SourceDBInstanceName'] = $request->sourceDBInstanceName;
        }

        if (null !== $request->swapConnectionString) {
            @$query['SwapConnectionString'] = $request->swapConnectionString;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyEngineMigration',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyEngineMigrationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration or migration parameters of a database engine migration task, such as the source database, destination database, migration objects, or migration mode.
     *
     * @remarks
     *
     * @param request - ModifyEngineMigrationRequest
     *
     * @returns ModifyEngineMigrationResponse
     *
     * @param ModifyEngineMigrationRequest $request
     *
     * @return ModifyEngineMigrationResponse
     */
    public function modifyEngineMigration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyEngineMigrationWithOptions($request, $runtime);
    }

    /**
     * Modifies the memory engine whitelist.
     *
     * @remarks
     *
     * @param request - ModifyMem0SecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMem0SecurityIpsResponse
     *
     * @param ModifyMem0SecurityIpsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyMem0SecurityIpsResponse
     */
    public function modifyMem0SecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMem0SecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMem0SecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the memory engine whitelist.
     *
     * @remarks
     *
     * @param request - ModifyMem0SecurityIpsRequest
     *
     * @returns ModifyMem0SecurityIpsResponse
     *
     * @param ModifyMem0SecurityIpsRequest $request
     *
     * @return ModifyMem0SecurityIpsResponse
     */
    public function modifyMem0SecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMem0SecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Switches the access protocol (HTTP/HTTPS) for PolarDB-X Search.
     *
     * @remarks
     *
     * @param request - ModifyOpenSearchAccessProtocolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOpenSearchAccessProtocolResponse
     *
     * @param ModifyOpenSearchAccessProtocolRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ModifyOpenSearchAccessProtocolResponse
     */
    public function modifyOpenSearchAccessProtocolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->protocol) {
            @$query['Protocol'] = $request->protocol;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOpenSearchAccessProtocol',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOpenSearchAccessProtocolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches the access protocol (HTTP/HTTPS) for PolarDB-X Search.
     *
     * @remarks
     *
     * @param request - ModifyOpenSearchAccessProtocolRequest
     *
     * @returns ModifyOpenSearchAccessProtocolResponse
     *
     * @param ModifyOpenSearchAccessProtocolRequest $request
     *
     * @return ModifyOpenSearchAccessProtocolResponse
     */
    public function modifyOpenSearchAccessProtocol($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOpenSearchAccessProtocolWithOptions($request, $runtime);
    }

    /**
     * Modifies the specifications of a PolarDB-X Search instance.
     *
     * @remarks
     *
     * @param request - ModifyOpenSearchClassRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOpenSearchClassResponse
     *
     * @param ModifyOpenSearchClassRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyOpenSearchClassResponse
     */
    public function modifyOpenSearchClassWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceDiskSize) {
            @$query['DBInstanceDiskSize'] = $request->DBInstanceDiskSize;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchClassCode) {
            @$query['SearchClassCode'] = $request->searchClassCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOpenSearchClass',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOpenSearchClassResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the specifications of a PolarDB-X Search instance.
     *
     * @remarks
     *
     * @param request - ModifyOpenSearchClassRequest
     *
     * @returns ModifyOpenSearchClassResponse
     *
     * @param ModifyOpenSearchClassRequest $request
     *
     * @return ModifyOpenSearchClassResponse
     */
    public function modifyOpenSearchClass($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOpenSearchClassWithOptions($request, $runtime);
    }

    /**
     * Modifies a PolarDB-X Search whitelist group.
     *
     * @remarks
     *
     * @param request - ModifyOpenSearchWhitelistGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOpenSearchWhitelistGroupResponse
     *
     * @param ModifyOpenSearchWhitelistGroupRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ModifyOpenSearchWhitelistGroupResponse
     */
    public function modifyOpenSearchWhitelistGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->IPs) {
            @$query['IPs'] = $request->IPs;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOpenSearchWhitelistGroup',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOpenSearchWhitelistGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a PolarDB-X Search whitelist group.
     *
     * @remarks
     *
     * @param request - ModifyOpenSearchWhitelistGroupRequest
     *
     * @returns ModifyOpenSearchWhitelistGroupResponse
     *
     * @param ModifyOpenSearchWhitelistGroupRequest $request
     *
     * @return ModifyOpenSearchWhitelistGroupResponse
     */
    public function modifyOpenSearchWhitelistGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOpenSearchWhitelistGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the parameters of an instance, including the compute and storage layer parameters.
     *
     * @param request - ModifyParameterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyParameterResponse
     *
     * @param ModifyParameterRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ModifyParameterResponse
     */
    public function modifyParameterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->paramLevel) {
            @$query['ParamLevel'] = $request->paramLevel;
        }

        if (null !== $request->parameterGroupId) {
            @$query['ParameterGroupId'] = $request->parameterGroupId;
        }

        if (null !== $request->parameters) {
            @$query['Parameters'] = $request->parameters;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyParameter',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyParameterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the parameters of an instance, including the compute and storage layer parameters.
     *
     * @param request - ModifyParameterRequest
     *
     * @returns ModifyParameterResponse
     *
     * @param ModifyParameterRequest $request
     *
     * @return ModifyParameterResponse
     */
    public function modifyParameter($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyParameterWithOptions($request, $runtime);
    }

    /**
     * Modifies the whitelist for the Agent file service.
     *
     * @remarks
     * Modifies the whitelist for the Agent file service.
     *
     * @param request - ModifyPxfsSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPxfsSecurityIpsResponse
     *
     * @param ModifyPxfsSecurityIpsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyPxfsSecurityIpsResponse
     */
    public function modifyPxfsSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyPxfsSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPxfsSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the whitelist for the Agent file service.
     *
     * @remarks
     * Modifies the whitelist for the Agent file service.
     *
     * @param request - ModifyPxfsSecurityIpsRequest
     *
     * @returns ModifyPxfsSecurityIpsResponse
     *
     * @param ModifyPxfsSecurityIpsRequest $request
     *
     * @return ModifyPxfsSecurityIpsResponse
     */
    public function modifyPxfsSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPxfsSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Adjusts the quotas of a PXFS tenant.
     *
     * @remarks
     * Adjusts the storage capacity quota, file count quota, maximum request rate, and maximum write bandwidth of a specified PXFS tenant. Parameters that are not passed remain unchanged.
     *
     * @param request - ModifyPxfsTenantQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPxfsTenantQuotaResponse
     *
     * @param ModifyPxfsTenantQuotaRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyPxfsTenantQuotaResponse
     */
    public function modifyPxfsTenantQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->quotaBytes) {
            @$query['QuotaBytes'] = $request->quotaBytes;
        }

        if (null !== $request->quotaFiles) {
            @$query['QuotaFiles'] = $request->quotaFiles;
        }

        if (null !== $request->rateLimitRps) {
            @$query['RateLimitRps'] = $request->rateLimitRps;
        }

        if (null !== $request->rateLimitWbps) {
            @$query['RateLimitWbps'] = $request->rateLimitWbps;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyPxfsTenantQuota',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPxfsTenantQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adjusts the quotas of a PXFS tenant.
     *
     * @remarks
     * Adjusts the storage capacity quota, file count quota, maximum request rate, and maximum write bandwidth of a specified PXFS tenant. Parameters that are not passed remain unchanged.
     *
     * @param request - ModifyPxfsTenantQuotaRequest
     *
     * @returns ModifyPxfsTenantQuotaResponse
     *
     * @param ModifyPxfsTenantQuotaRequest $request
     *
     * @return ModifyPxfsTenantQuotaResponse
     */
    public function modifyPxfsTenantQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPxfsTenantQuotaWithOptions($request, $runtime);
    }

    /**
     * Modifies the whitelist of a PXFuse node.
     *
     * @remarks
     *
     * @param request - ModifyPxfuseSecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPxfuseSecurityIpsResponse
     *
     * @param ModifyPxfuseSecurityIpsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyPxfuseSecurityIpsResponse
     */
    public function modifyPxfuseSecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyPxfuseSecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPxfuseSecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the whitelist of a PXFuse node.
     *
     * @remarks
     *
     * @param request - ModifyPxfuseSecurityIpsRequest
     *
     * @returns ModifyPxfuseSecurityIpsResponse
     *
     * @param ModifyPxfuseSecurityIpsRequest $request
     *
     * @return ModifyPxfuseSecurityIpsResponse
     */
    public function modifyPxfuseSecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPxfuseSecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Calls the ModifySecurityIps operation to modify the whitelist of an instance.
     *
     * @param request - ModifySecurityIpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySecurityIpsResponse
     *
     * @param ModifySecurityIpsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifySecurityIpsResponse
     */
    public function modifySecurityIpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySecurityIps',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySecurityIpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ModifySecurityIps operation to modify the whitelist of an instance.
     *
     * @param request - ModifySecurityIpsRequest
     *
     * @returns ModifySecurityIpsResponse
     *
     * @param ModifySecurityIpsRequest $request
     *
     * @return ModifySecurityIpsResponse
     */
    public function modifySecurityIps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySecurityIpsWithOptions($request, $runtime);
    }

    /**
     * Modifies the password for the Supabase dashboard.
     *
     * @remarks
     *
     * @param request - ModifySupabaseDashboardPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySupabaseDashboardPasswordResponse
     *
     * @param ModifySupabaseDashboardPasswordRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ModifySupabaseDashboardPasswordResponse
     */
    public function modifySupabaseDashboardPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->newPassword) {
            @$query['NewPassword'] = $request->newPassword;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySupabaseDashboardPassword',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySupabaseDashboardPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the password for the Supabase dashboard.
     *
     * @remarks
     *
     * @param request - ModifySupabaseDashboardPasswordRequest
     *
     * @returns ModifySupabaseDashboardPasswordResponse
     *
     * @param ModifySupabaseDashboardPasswordRequest $request
     *
     * @return ModifySupabaseDashboardPasswordResponse
     */
    public function modifySupabaseDashboardPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySupabaseDashboardPasswordWithOptions($request, $runtime);
    }

    /**
     * Modifies the Supabase IP whitelist.
     *
     * @remarks
     *
     * @param request - ModifySupabaseSecurityIPListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySupabaseSecurityIPListResponse
     *
     * @param ModifySupabaseSecurityIPListRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ModifySupabaseSecurityIPListResponse
     */
    public function modifySupabaseSecurityIPListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySupabaseSecurityIPList',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySupabaseSecurityIPListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the Supabase IP whitelist.
     *
     * @remarks
     *
     * @param request - ModifySupabaseSecurityIPListRequest
     *
     * @returns ModifySupabaseSecurityIPListResponse
     *
     * @param ModifySupabaseSecurityIPListRequest $request
     *
     * @return ModifySupabaseSecurityIPListResponse
     */
    public function modifySupabaseSecurityIPList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySupabaseSecurityIPListWithOptions($request, $runtime);
    }

    /**
     * Performs a pre-check and feasibility assessment on a recovery task before executing SQL flashback recovery.
     *
     * @param request - PreCheckSqlFlashbackTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PreCheckSqlFlashbackTaskResponse
     *
     * @param PreCheckSqlFlashbackTaskRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return PreCheckSqlFlashbackTaskResponse
     */
    public function preCheckSqlFlashbackTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->polardbxInstanceId) {
            @$query['PolardbxInstanceId'] = $request->polardbxInstanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PreCheckSqlFlashbackTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PreCheckSqlFlashbackTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a pre-check and feasibility assessment on a recovery task before executing SQL flashback recovery.
     *
     * @param request - PreCheckSqlFlashbackTaskRequest
     *
     * @returns PreCheckSqlFlashbackTaskResponse
     *
     * @param PreCheckSqlFlashbackTaskRequest $request
     *
     * @return PreCheckSqlFlashbackTaskResponse
     */
    public function preCheckSqlFlashbackTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->preCheckSqlFlashbackTaskWithOptions($request, $runtime);
    }

    /**
     * Queries column store audit logs.
     *
     * @remarks
     *
     * @param request - QueryColumnarLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryColumnarLogResponse
     *
     * @param QueryColumnarLogRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QueryColumnarLogResponse
     */
    public function queryColumnarLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->maxResultRows) {
            @$query['MaxResultRows'] = $request->maxResultRows;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->SQL) {
            @$query['SQL'] = $request->SQL;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryColumnarLog',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryColumnarLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries column store audit logs.
     *
     * @remarks
     *
     * @param request - QueryColumnarLogRequest
     *
     * @returns QueryColumnarLogResponse
     *
     * @param QueryColumnarLogRequest $request
     *
     * @return QueryColumnarLogResponse
     */
    public function queryColumnarLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryColumnarLogWithOptions($request, $runtime);
    }

    /**
     * Streams the complete column store audit logs.
     *
     * @remarks
     *
     * @param request - QueryColumnarLogSSERequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryColumnarLogSSEResponse
     *
     * @param QueryColumnarLogSSERequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return QueryColumnarLogSSEResponse
     */
    public function queryColumnarLogSSEWithSSE($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->maxResultRows) {
            @$query['MaxResultRows'] = $request->maxResultRows;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->SQL) {
            @$query['SQL'] = $request->SQL;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryColumnarLogSSE',
            'version' => '2020-02-02',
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

                yield QueryColumnarLogSSEResponse::fromMap([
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
     * Streams the complete column store audit logs.
     *
     * @remarks
     *
     * @param request - QueryColumnarLogSSERequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryColumnarLogSSEResponse
     *
     * @param QueryColumnarLogSSERequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return QueryColumnarLogSSEResponse
     */
    public function queryColumnarLogSSEWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->maxResultRows) {
            @$query['MaxResultRows'] = $request->maxResultRows;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->SQL) {
            @$query['SQL'] = $request->SQL;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryColumnarLogSSE',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryColumnarLogSSEResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Streams the complete column store audit logs.
     *
     * @remarks
     *
     * @param request - QueryColumnarLogSSERequest
     *
     * @returns QueryColumnarLogSSEResponse
     *
     * @param QueryColumnarLogSSERequest $request
     *
     * @return QueryColumnarLogSSEResponse
     */
    public function queryColumnarLogSSE($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryColumnarLogSSEWithOptions($request, $runtime);
    }

    /**
     * Retrieves the database and table definitions, sessions, transactions, locks, and running status of a PolarDB-X instance based on the query type, and returns the results for the specified page.
     *
     * @remarks
     * Specify the target instance and `Key`. The API operation executes the corresponding read-only SHOW query based on the `Key`. To specify a database or table, pass the original name, and the API operation constructs the query. If you call this operation as a RAM user, you must have the `polardbx:QueryShow` permission on the target instance.
     * For Enterprise Edition, compute nodes are queried. For Standard Edition, the primary storage node is queried. Available query types, `Full` parameter support, and returned columns vary based on the version and kernel capabilities. If the target instance cannot execute the selected query, the API operation may return `UnsupportedCapability`.
     * Each pagination request triggers a new query. Real-time data such as sessions, locks, and transactions may change between calls. If a single query returns more than 5,000 rows or a single page exceeds 60 KiB, `MetaQueryResultExceeded` is returned. If a single page is too large, reduce `PageSize`.
     * The following table lists the default SQL statements executed. `{db}` and `{table}` are derived from `DatabaseName` and `TableName`, respectively. Queries that require a database name but do not specify it in the SQL statement are executed in the specified database. If `Full=true` is specified, the API operation uses `SHOW FULL`, and support is determined by the target kernel. `?` represents the bound variable name.
     * | Key | Query content | Name parameters | Corresponding SQL |
     * | --- | --- | --- | --- |
     * | `DATABASES` | Database list | None | `SHOW DATABASES` |
     * | `CREATE_DATABASE` | Database definition | Database name | `` SHOW CREATE DATABASE `{db}` `` |
     * | `CREATE_TABLE` | Table definition | Database name, table name | `` SHOW CREATE TABLE `{db}`.`{table}` `` |
     * | `TABLES` | List of tables and views in the database | Database name | `` SHOW TABLES FROM `{db}` `` |
     * | `BROADCASTS` | Broadcast table list | Database name | `SHOW BROADCASTS` |
     * | `TABLEGROUP` | Table group information | Database name | `SHOW TABLEGROUP` |
     * | `TOPOLOGY` | Physical topology of the table | Database name, table name | `` SHOW TOPOLOGY FROM `{db}`.`{table}` `` |
     * | `TABLE_INFO` | Detailed information of the table | Database name, table name | `` SHOW TABLE INFO `{db}`.`{table}` `` |
     * | `STORAGE` | Storage node information | None | `SHOW STORAGE` |
     * | `DS` | Data source information | None | `SHOW DS` |
     * | `PROCESSLIST` | Sessions and executing statements | None | `SHOW PROCESSLIST` |
     * | `PHYSICAL_PROCESSLIST` | Sessions on physical storage nodes | None | `SHOW PHYSICAL_PROCESSLIST` |
     * | `TRANS` | Active transactions | Database name | `SHOW TRANS` |
     * | `COLUMNAR_TRANS` | Column store transactions | Database name | `SHOW COLUMNAR TRANS` |
     * | `LOCAL_DEADLOCKS` | Local deadlocks | None | `SHOW LOCAL DEADLOCKS` |
     * | `GLOBAL_DEADLOCKS` | Global deadlocks | None | `SHOW GLOBAL DEADLOCKS` |
     * | `METADATA_LOCK` | Metadata locks of the table | Database name, table name | `` SHOW METADATA LOCK `{db}`.`{table}` `` |
     * | `VARIABLES` | Global variables | Variable name | `SHOW GLOBAL VARIABLES`. If `VariableName` is specified, `SHOW GLOBAL VARIABLES WHERE Variable_name = ?` is executed. |
     * | `STATS` | Instance running statistics | None | `SHOW STATS` |
     * | `DDL` | DDL job list | Database name | `SHOW DDL` |
     * | `DDL_RESULT` | DDL job execution results | Database name | `SHOW DDL RESULT` |
     * | `DDL_STATUS` | DDL job execution status | Database name | `SHOW DDL STATUS` |
     * | `CCL_RULES` | Concurrency control rules | None | `SHOW CCL_RULES` |
     * | `SEQUENCES` | Sequence list | Database name | `SHOW SEQUENCES` |
     *
     * @param request - QueryShowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryShowResponse
     *
     * @param QueryShowRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return QueryShowResponse
     */
    public function queryShowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->databaseName) {
            @$query['DatabaseName'] = $request->databaseName;
        }

        if (null !== $request->full) {
            @$query['Full'] = $request->full;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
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

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        if (null !== $request->variableName) {
            @$query['VariableName'] = $request->variableName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryShow',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryShowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the database and table definitions, sessions, transactions, locks, and running status of a PolarDB-X instance based on the query type, and returns the results for the specified page.
     *
     * @remarks
     * Specify the target instance and `Key`. The API operation executes the corresponding read-only SHOW query based on the `Key`. To specify a database or table, pass the original name, and the API operation constructs the query. If you call this operation as a RAM user, you must have the `polardbx:QueryShow` permission on the target instance.
     * For Enterprise Edition, compute nodes are queried. For Standard Edition, the primary storage node is queried. Available query types, `Full` parameter support, and returned columns vary based on the version and kernel capabilities. If the target instance cannot execute the selected query, the API operation may return `UnsupportedCapability`.
     * Each pagination request triggers a new query. Real-time data such as sessions, locks, and transactions may change between calls. If a single query returns more than 5,000 rows or a single page exceeds 60 KiB, `MetaQueryResultExceeded` is returned. If a single page is too large, reduce `PageSize`.
     * The following table lists the default SQL statements executed. `{db}` and `{table}` are derived from `DatabaseName` and `TableName`, respectively. Queries that require a database name but do not specify it in the SQL statement are executed in the specified database. If `Full=true` is specified, the API operation uses `SHOW FULL`, and support is determined by the target kernel. `?` represents the bound variable name.
     * | Key | Query content | Name parameters | Corresponding SQL |
     * | --- | --- | --- | --- |
     * | `DATABASES` | Database list | None | `SHOW DATABASES` |
     * | `CREATE_DATABASE` | Database definition | Database name | `` SHOW CREATE DATABASE `{db}` `` |
     * | `CREATE_TABLE` | Table definition | Database name, table name | `` SHOW CREATE TABLE `{db}`.`{table}` `` |
     * | `TABLES` | List of tables and views in the database | Database name | `` SHOW TABLES FROM `{db}` `` |
     * | `BROADCASTS` | Broadcast table list | Database name | `SHOW BROADCASTS` |
     * | `TABLEGROUP` | Table group information | Database name | `SHOW TABLEGROUP` |
     * | `TOPOLOGY` | Physical topology of the table | Database name, table name | `` SHOW TOPOLOGY FROM `{db}`.`{table}` `` |
     * | `TABLE_INFO` | Detailed information of the table | Database name, table name | `` SHOW TABLE INFO `{db}`.`{table}` `` |
     * | `STORAGE` | Storage node information | None | `SHOW STORAGE` |
     * | `DS` | Data source information | None | `SHOW DS` |
     * | `PROCESSLIST` | Sessions and executing statements | None | `SHOW PROCESSLIST` |
     * | `PHYSICAL_PROCESSLIST` | Sessions on physical storage nodes | None | `SHOW PHYSICAL_PROCESSLIST` |
     * | `TRANS` | Active transactions | Database name | `SHOW TRANS` |
     * | `COLUMNAR_TRANS` | Column store transactions | Database name | `SHOW COLUMNAR TRANS` |
     * | `LOCAL_DEADLOCKS` | Local deadlocks | None | `SHOW LOCAL DEADLOCKS` |
     * | `GLOBAL_DEADLOCKS` | Global deadlocks | None | `SHOW GLOBAL DEADLOCKS` |
     * | `METADATA_LOCK` | Metadata locks of the table | Database name, table name | `` SHOW METADATA LOCK `{db}`.`{table}` `` |
     * | `VARIABLES` | Global variables | Variable name | `SHOW GLOBAL VARIABLES`. If `VariableName` is specified, `SHOW GLOBAL VARIABLES WHERE Variable_name = ?` is executed. |
     * | `STATS` | Instance running statistics | None | `SHOW STATS` |
     * | `DDL` | DDL job list | Database name | `SHOW DDL` |
     * | `DDL_RESULT` | DDL job execution results | Database name | `SHOW DDL RESULT` |
     * | `DDL_STATUS` | DDL job execution status | Database name | `SHOW DDL STATUS` |
     * | `CCL_RULES` | Concurrency control rules | None | `SHOW CCL_RULES` |
     * | `SEQUENCES` | Sequence list | Database name | `SHOW SEQUENCES` |
     *
     * @param request - QueryShowRequest
     *
     * @returns QueryShowResponse
     *
     * @param QueryShowRequest $request
     *
     * @return QueryShowResponse
     */
    public function queryShow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryShowWithOptions($request, $runtime);
    }

    /**
     * Refreshes the metadata of an import task.
     *
     * @param request - RefreshImportMetaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshImportMetaResponse
     *
     * @param RefreshImportMetaRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RefreshImportMetaResponse
     */
    public function refreshImportMetaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefreshImportMeta',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefreshImportMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refreshes the metadata of an import task.
     *
     * @param request - RefreshImportMetaRequest
     *
     * @returns RefreshImportMetaResponse
     *
     * @param RefreshImportMetaRequest $request
     *
     * @return RefreshImportMetaResponse
     */
    public function refreshImportMeta($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->refreshImportMetaWithOptions($request, $runtime);
    }

    /**
     * Calls the ReleaseColdDataVolume operation.
     *
     * @param request - ReleaseColdDataVolumeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseColdDataVolumeResponse
     *
     * @param ReleaseColdDataVolumeRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ReleaseColdDataVolumeResponse
     */
    public function releaseColdDataVolumeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleaseColdDataVolume',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseColdDataVolumeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ReleaseColdDataVolume operation.
     *
     * @param request - ReleaseColdDataVolumeRequest
     *
     * @returns ReleaseColdDataVolumeResponse
     *
     * @param ReleaseColdDataVolumeRequest $request
     *
     * @return ReleaseColdDataVolumeResponse
     */
    public function releaseColdDataVolume($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseColdDataVolumeWithOptions($request, $runtime);
    }

    /**
     * Closes the public network connection of a specified physical ReplicaSet for the context service.
     *
     * @remarks
     * This operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - ReleaseContext0PublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseContext0PublicConnectionResponse
     *
     * @param ReleaseContext0PublicConnectionRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ReleaseContext0PublicConnectionResponse
     */
    public function releaseContext0PublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentConnectionString) {
            @$query['CurrentConnectionString'] = $request->currentConnectionString;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleaseContext0PublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseContext0PublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Closes the public network connection of a specified physical ReplicaSet for the context service.
     *
     * @remarks
     * This operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - ReleaseContext0PublicConnectionRequest
     *
     * @returns ReleaseContext0PublicConnectionResponse
     *
     * @param ReleaseContext0PublicConnectionRequest $request
     *
     * @return ReleaseContext0PublicConnectionResponse
     */
    public function releaseContext0PublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseContext0PublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Closes the public network connection for the ContextDB-X service ReplicaSet.
     *
     * @remarks
     * This API operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - ReleaseContextDBPublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseContextDBPublicConnectionResponse
     *
     * @param ReleaseContextDBPublicConnectionRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ReleaseContextDBPublicConnectionResponse
     */
    public function releaseContextDBPublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentConnectionString) {
            @$query['CurrentConnectionString'] = $request->currentConnectionString;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleaseContextDBPublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseContextDBPublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Closes the public network connection for the ContextDB-X service ReplicaSet.
     *
     * @remarks
     * This API operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - ReleaseContextDBPublicConnectionRequest
     *
     * @returns ReleaseContextDBPublicConnectionResponse
     *
     * @param ReleaseContextDBPublicConnectionRequest $request
     *
     * @return ReleaseContextDBPublicConnectionResponse
     */
    public function releaseContextDBPublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseContextDBPublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Releases the public network connection of an instance.
     *
     * @param request - ReleaseInstancePublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseInstancePublicConnectionResponse
     *
     * @param ReleaseInstancePublicConnectionRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ReleaseInstancePublicConnectionResponse
     */
    public function releaseInstancePublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentConnectionString) {
            @$query['CurrentConnectionString'] = $request->currentConnectionString;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleaseInstancePublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseInstancePublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases the public network connection of an instance.
     *
     * @param request - ReleaseInstancePublicConnectionRequest
     *
     * @returns ReleaseInstancePublicConnectionResponse
     *
     * @param ReleaseInstancePublicConnectionRequest $request
     *
     * @return ReleaseInstancePublicConnectionResponse
     */
    public function releaseInstancePublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseInstancePublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Releases the public domain name for a Mem0 instance.
     *
     * @remarks
     * This operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - ReleaseMem0PublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseMem0PublicConnectionResponse
     *
     * @param ReleaseMem0PublicConnectionRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ReleaseMem0PublicConnectionResponse
     */
    public function releaseMem0PublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentConnectionString) {
            @$query['CurrentConnectionString'] = $request->currentConnectionString;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleaseMem0PublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseMem0PublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases the public domain name for a Mem0 instance.
     *
     * @remarks
     * This operation verifies that no active connections exist before a rollback task to ensure operational security.
     *
     * @param request - ReleaseMem0PublicConnectionRequest
     *
     * @returns ReleaseMem0PublicConnectionResponse
     *
     * @param ReleaseMem0PublicConnectionRequest $request
     *
     * @return ReleaseMem0PublicConnectionResponse
     */
    public function releaseMem0PublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseMem0PublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Disables the public network connection for the Agent file service.
     *
     * @remarks
     * Disables the public network connection for the Agent file service.
     *
     * @param request - ReleasePxfsPublicConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleasePxfsPublicConnectionResponse
     *
     * @param ReleasePxfsPublicConnectionRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ReleasePxfsPublicConnectionResponse
     */
    public function releasePxfsPublicConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleasePxfsPublicConnection',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleasePxfsPublicConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the public network connection for the Agent file service.
     *
     * @remarks
     * Disables the public network connection for the Agent file service.
     *
     * @param request - ReleasePxfsPublicConnectionRequest
     *
     * @returns ReleasePxfsPublicConnectionResponse
     *
     * @param ReleasePxfsPublicConnectionRequest $request
     *
     * @return ReleasePxfsPublicConnectionResponse
     */
    public function releasePxfsPublicConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releasePxfsPublicConnectionWithOptions($request, $runtime);
    }

    /**
     * Resets the password of an account.
     *
     * @param request - ResetAccountPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetAccountPasswordResponse
     *
     * @param ResetAccountPasswordRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ResetAccountPasswordResponse
     */
    public function resetAccountPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetAccountPassword',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetAccountPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the password of an account.
     *
     * @param request - ResetAccountPasswordRequest
     *
     * @returns ResetAccountPasswordResponse
     *
     * @param ResetAccountPasswordRequest $request
     *
     * @return ResetAccountPasswordResponse
     */
    public function resetAccountPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetAccountPasswordWithOptions($request, $runtime);
    }

    /**
     * Resets the password of an account.
     *
     * @remarks
     *
     * @param request - ResetAccountPasswordRestrictRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetAccountPasswordRestrictResponse
     *
     * @param ResetAccountPasswordRestrictRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ResetAccountPasswordRestrictResponse
     */
    public function resetAccountPasswordRestrictWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityAccountName) {
            @$query['SecurityAccountName'] = $request->securityAccountName;
        }

        if (null !== $request->securityAccountPassword) {
            @$query['SecurityAccountPassword'] = $request->securityAccountPassword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetAccountPasswordRestrict',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetAccountPasswordRestrictResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the password of an account.
     *
     * @remarks
     *
     * @param request - ResetAccountPasswordRestrictRequest
     *
     * @returns ResetAccountPasswordRestrictResponse
     *
     * @param ResetAccountPasswordRestrictRequest $request
     *
     * @return ResetAccountPasswordRestrictResponse
     */
    public function resetAccountPasswordRestrict($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetAccountPasswordRestrictWithOptions($request, $runtime);
    }

    /**
     * Resets the API key of the memory engine.
     *
     * @remarks
     *
     * @param request - ResetMem0AccountPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetMem0AccountPasswordResponse
     *
     * @param ResetMem0AccountPasswordRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ResetMem0AccountPasswordResponse
     */
    public function resetMem0AccountPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->mem0ApiKey) {
            @$query['Mem0ApiKey'] = $request->mem0ApiKey;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetMem0AccountPassword',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetMem0AccountPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the API key of the memory engine.
     *
     * @remarks
     *
     * @param request - ResetMem0AccountPasswordRequest
     *
     * @returns ResetMem0AccountPasswordResponse
     *
     * @param ResetMem0AccountPasswordRequest $request
     *
     * @return ResetMem0AccountPasswordResponse
     */
    public function resetMem0AccountPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetMem0AccountPasswordWithOptions($request, $runtime);
    }

    /**
     * Resets the password of a PolarDB-X Search instance without requiring the old password. RAM permission verification is required.
     *
     * @remarks
     *
     * @param request - ResetOpenSearchPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetOpenSearchPasswordResponse
     *
     * @param ResetOpenSearchPasswordRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ResetOpenSearchPasswordResponse
     */
    public function resetOpenSearchPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetOpenSearchPassword',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetOpenSearchPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the password of a PolarDB-X Search instance without requiring the old password. RAM permission verification is required.
     *
     * @remarks
     *
     * @param request - ResetOpenSearchPasswordRequest
     *
     * @returns ResetOpenSearchPasswordResponse
     *
     * @param ResetOpenSearchPasswordRequest $request
     *
     * @return ResetOpenSearchPasswordResponse
     */
    public function resetOpenSearchPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetOpenSearchPasswordWithOptions($request, $runtime);
    }

    /**
     * Restarts an instance by calling the RestartDBInstance operation.
     *
     * @param request - RestartDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartDBInstanceResponse
     *
     * @param RestartDBInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RestartDBInstanceResponse
     */
    public function restartDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartDBInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts an instance by calling the RestartDBInstance operation.
     *
     * @param request - RestartDBInstanceRequest
     *
     * @returns RestartDBInstanceResponse
     *
     * @param RestartDBInstanceRequest $request
     *
     * @return RestartDBInstanceResponse
     */
    public function restartDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Restarts a data import task.
     *
     * @param request - RestartDataImportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartDataImportTaskResponse
     *
     * @param RestartDataImportTaskRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return RestartDataImportTaskResponse
     */
    public function restartDataImportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartDataImportTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartDataImportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts a data import task.
     *
     * @param request - RestartDataImportTaskRequest
     *
     * @returns RestartDataImportTaskResponse
     *
     * @param RestartDataImportTaskRequest $request
     *
     * @return RestartDataImportTaskResponse
     */
    public function restartDataImportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartDataImportTaskWithOptions($request, $runtime);
    }

    /**
     * Restarts a PolarDB-X Search instance.
     *
     * @remarks
     *
     * @param request - RestartOpenSearchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartOpenSearchResponse
     *
     * @param RestartOpenSearchRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RestartOpenSearchResponse
     */
    public function restartOpenSearchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartOpenSearch',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartOpenSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts a PolarDB-X Search instance.
     *
     * @remarks
     *
     * @param request - RestartOpenSearchRequest
     *
     * @returns RestartOpenSearchResponse
     *
     * @param RestartOpenSearchRequest $request
     *
     * @return RestartOpenSearchResponse
     */
    public function restartOpenSearch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartOpenSearchWithOptions($request, $runtime);
    }

    /**
     * Restarts an Agent file service instance.
     *
     * @remarks
     * Restarts an Agent file service instance.
     *
     * @param request - RestartPxfsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartPxfsResponse
     *
     * @param RestartPxfsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return RestartPxfsResponse
     */
    public function restartPxfsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartPxfs',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartPxfsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts an Agent file service instance.
     *
     * @remarks
     * Restarts an Agent file service instance.
     *
     * @param request - RestartPxfsRequest
     *
     * @returns RestartPxfsResponse
     *
     * @param RestartPxfsRequest $request
     *
     * @return RestartPxfsResponse
     */
    public function restartPxfs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartPxfsWithOptions($request, $runtime);
    }

    /**
     * Restarts a Supabase instance.
     *
     * @remarks
     *
     * @param request - RestartSupabaseInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartSupabaseInstanceResponse
     *
     * @param RestartSupabaseInstanceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return RestartSupabaseInstanceResponse
     */
    public function restartSupabaseInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartSupabaseInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartSupabaseInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts a Supabase instance.
     *
     * @remarks
     *
     * @param request - RestartSupabaseInstanceRequest
     *
     * @returns RestartSupabaseInstanceResponse
     *
     * @param RestartSupabaseInstanceRequest $request
     *
     * @return RestartSupabaseInstanceResponse
     */
    public function restartSupabaseInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartSupabaseInstanceWithOptions($request, $runtime);
    }

    /**
     * Clones a PolarDB-X instance.
     *
     * @remarks
     *
     * @param request - RestoreDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestoreDBInstanceResponse
     *
     * @param RestoreDBInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RestoreDBInstanceResponse
     */
    public function restoreDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->backupSetId) {
            @$query['BackupSetId'] = $request->backupSetId;
        }

        if (null !== $request->backupSetRegion) {
            @$query['BackupSetRegion'] = $request->backupSetRegion;
        }

        if (null !== $request->CNNodeCount) {
            @$query['CNNodeCount'] = $request->CNNodeCount;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloneInstanceName) {
            @$query['CloneInstanceName'] = $request->cloneInstanceName;
        }

        if (null !== $request->cnClass) {
            @$query['CnClass'] = $request->cnClass;
        }

        if (null !== $request->DBNodeClass) {
            @$query['DBNodeClass'] = $request->DBNodeClass;
        }

        if (null !== $request->DBNodeCount) {
            @$query['DBNodeCount'] = $request->DBNodeCount;
        }

        if (null !== $request->DNNodeCount) {
            @$query['DNNodeCount'] = $request->DNNodeCount;
        }

        if (null !== $request->dnClass) {
            @$query['DnClass'] = $request->dnClass;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->gdnRole) {
            @$query['GdnRole'] = $request->gdnRole;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->primaryZone) {
            @$query['PrimaryZone'] = $request->primaryZone;
        }

        if (null !== $request->recoveryTypeCode) {
            @$query['RecoveryTypeCode'] = $request->recoveryTypeCode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->restoreTime) {
            @$query['RestoreTime'] = $request->restoreTime;
        }

        if (null !== $request->secondaryZone) {
            @$query['SecondaryZone'] = $request->secondaryZone;
        }

        if (null !== $request->series) {
            @$query['Series'] = $request->series;
        }

        if (null !== $request->serverlessConfiguration) {
            @$query['ServerlessConfiguration'] = $request->serverlessConfiguration;
        }

        if (null !== $request->sourceInstanceRegion) {
            @$query['SourceInstanceRegion'] = $request->sourceInstanceRegion;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->targetMode) {
            @$query['TargetMode'] = $request->targetMode;
        }

        if (null !== $request->tertiaryZone) {
            @$query['TertiaryZone'] = $request->tertiaryZone;
        }

        if (null !== $request->topologyType) {
            @$query['TopologyType'] = $request->topologyType;
        }

        if (null !== $request->usedTime) {
            @$query['UsedTime'] = $request->usedTime;
        }

        if (null !== $request->VPCId) {
            @$query['VPCId'] = $request->VPCId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestoreDBInstance',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestoreDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Clones a PolarDB-X instance.
     *
     * @remarks
     *
     * @param request - RestoreDBInstanceRequest
     *
     * @returns RestoreDBInstanceResponse
     *
     * @param RestoreDBInstanceRequest $request
     *
     * @return RestoreDBInstanceResponse
     */
    public function restoreDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restoreDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Revokes an access token for the Agent file service.
     *
     * @remarks
     * Revokes an access token for the Agent file service.
     *
     * @param request - RevokePxfsAccessTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokePxfsAccessTokenResponse
     *
     * @param RevokePxfsAccessTokenRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return RevokePxfsAccessTokenResponse
     */
    public function revokePxfsAccessTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        if (null !== $request->tokenId) {
            @$query['TokenId'] = $request->tokenId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokePxfsAccessToken',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokePxfsAccessTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes an access token for the Agent file service.
     *
     * @remarks
     * Revokes an access token for the Agent file service.
     *
     * @param request - RevokePxfsAccessTokenRequest
     *
     * @returns RevokePxfsAccessTokenResponse
     *
     * @param RevokePxfsAccessTokenRequest $request
     *
     * @return RevokePxfsAccessTokenResponse
     */
    public function revokePxfsAccessToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokePxfsAccessTokenWithOptions($request, $runtime);
    }

    /**
     * Scales down nodes in a PolarDB-X Search cluster.
     *
     * @remarks
     *
     * @param request - ScaleInOpenSearchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ScaleInOpenSearchResponse
     *
     * @param ScaleInOpenSearchRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ScaleInOpenSearchResponse
     */
    public function scaleInOpenSearchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchNodeCount) {
            @$query['SearchNodeCount'] = $request->searchNodeCount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ScaleInOpenSearch',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ScaleInOpenSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Scales down nodes in a PolarDB-X Search cluster.
     *
     * @remarks
     *
     * @param request - ScaleInOpenSearchRequest
     *
     * @returns ScaleInOpenSearchResponse
     *
     * @param ScaleInOpenSearchRequest $request
     *
     * @return ScaleInOpenSearchResponse
     */
    public function scaleInOpenSearch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->scaleInOpenSearchWithOptions($request, $runtime);
    }

    /**
     * Scales out nodes in a PolarDB-X Search cluster.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - ScaleOutOpenSearchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ScaleOutOpenSearchResponse
     *
     * @param ScaleOutOpenSearchRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ScaleOutOpenSearchResponse
     */
    public function scaleOutOpenSearchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchNodeCount) {
            @$query['SearchNodeCount'] = $request->searchNodeCount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ScaleOutOpenSearch',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ScaleOutOpenSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Scales out nodes in a PolarDB-X Search cluster.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - ScaleOutOpenSearchRequest
     *
     * @returns ScaleOutOpenSearchResponse
     *
     * @param ScaleOutOpenSearchRequest $request
     *
     * @return ScaleOutOpenSearchResponse
     */
    public function scaleOutOpenSearch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->scaleOutOpenSearchWithOptions($request, $runtime);
    }

    /**
     * Skips the current step.
     *
     * @param request - SkipCurrentStepRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SkipCurrentStepResponse
     *
     * @param SkipCurrentStepRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return SkipCurrentStepResponse
     */
    public function skipCurrentStepWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentStep) {
            @$query['CurrentStep'] = $request->currentStep;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SkipCurrentStep',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SkipCurrentStepResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Skips the current step.
     *
     * @param request - SkipCurrentStepRequest
     *
     * @returns SkipCurrentStepResponse
     *
     * @param SkipCurrentStepRequest $request
     *
     * @return SkipCurrentStepResponse
     */
    public function skipCurrentStep($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->skipCurrentStepWithOptions($request, $runtime);
    }

    /**
     * Starts a database cutover for a database migration or synchronization task.
     *
     * @param request - StartSwitchDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartSwitchDatabaseResponse
     *
     * @param StartSwitchDatabaseRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return StartSwitchDatabaseResponse
     */
    public function startSwitchDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dstMainConnectString) {
            @$query['DstMainConnectString'] = $request->dstMainConnectString;
        }

        if (null !== $request->dstMainPort) {
            @$query['DstMainPort'] = $request->dstMainPort;
        }

        if (null !== $request->isModifyEndpoint) {
            @$query['IsModifyEndpoint'] = $request->isModifyEndpoint;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        if (null !== $request->srcMainConnectString) {
            @$query['SrcMainConnectString'] = $request->srcMainConnectString;
        }

        if (null !== $request->srcMainPort) {
            @$query['SrcMainPort'] = $request->srcMainPort;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartSwitchDatabase',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartSwitchDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a database cutover for a database migration or synchronization task.
     *
     * @param request - StartSwitchDatabaseRequest
     *
     * @returns StartSwitchDatabaseResponse
     *
     * @param StartSwitchDatabaseRequest $request
     *
     * @return StartSwitchDatabaseResponse
     */
    public function startSwitchDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startSwitchDatabaseWithOptions($request, $runtime);
    }

    /**
     * Stops a data import task.
     *
     * @param request - StopDataImportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDataImportTaskResponse
     *
     * @param StopDataImportTaskRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return StopDataImportTaskResponse
     */
    public function stopDataImportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slinkTaskId) {
            @$query['SlinkTaskId'] = $request->slinkTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDataImportTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDataImportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a data import task.
     *
     * @param request - StopDataImportTaskRequest
     *
     * @returns StopDataImportTaskResponse
     *
     * @param StopDataImportTaskRequest $request
     *
     * @return StopDataImportTaskResponse
     */
    public function stopDataImportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDataImportTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a SQL flashback task by calling the SubmitSqlFlashbackTask operation.
     *
     * @param request - SubmitSqlFlashbackTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitSqlFlashbackTaskResponse
     *
     * @param SubmitSqlFlashbackTaskRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SubmitSqlFlashbackTaskResponse
     */
    public function submitSqlFlashbackTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dbName) {
            @$query['DbName'] = $request->dbName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->polardbxInstanceId) {
            @$query['PolardbxInstanceId'] = $request->polardbxInstanceId;
        }

        if (null !== $request->recallRestoreType) {
            @$query['RecallRestoreType'] = $request->recallRestoreType;
        }

        if (null !== $request->recallType) {
            @$query['RecallType'] = $request->recallType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sqlPk) {
            @$query['SqlPk'] = $request->sqlPk;
        }

        if (null !== $request->sqlType) {
            @$query['SqlType'] = $request->sqlType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        if (null !== $request->traceId) {
            @$query['TraceId'] = $request->traceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitSqlFlashbackTask',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitSqlFlashbackTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a SQL flashback task by calling the SubmitSqlFlashbackTask operation.
     *
     * @param request - SubmitSqlFlashbackTaskRequest
     *
     * @returns SubmitSqlFlashbackTaskResponse
     *
     * @param SubmitSqlFlashbackTaskRequest $request
     *
     * @return SubmitSqlFlashbackTaskResponse
     */
    public function submitSqlFlashbackTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitSqlFlashbackTaskWithOptions($request, $runtime);
    }

    /**
     * Switches the zone of the primary node for a PolarDB-X instance.
     *
     * @param request - SwitchDBInstanceHARequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SwitchDBInstanceHAResponse
     *
     * @param SwitchDBInstanceHARequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return SwitchDBInstanceHAResponse
     */
    public function switchDBInstanceHAWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        if (null !== $request->switchTimeMode) {
            @$query['SwitchTimeMode'] = $request->switchTimeMode;
        }

        if (null !== $request->targetPrimaryAzoneId) {
            @$query['TargetPrimaryAzoneId'] = $request->targetPrimaryAzoneId;
        }

        if (null !== $request->targetPrimaryRegionId) {
            @$query['TargetPrimaryRegionId'] = $request->targetPrimaryRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SwitchDBInstanceHA',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SwitchDBInstanceHAResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches the zone of the primary node for a PolarDB-X instance.
     *
     * @param request - SwitchDBInstanceHARequest
     *
     * @returns SwitchDBInstanceHAResponse
     *
     * @param SwitchDBInstanceHARequest $request
     *
     * @return SwitchDBInstanceHAResponse
     */
    public function switchDBInstanceHA($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->switchDBInstanceHAWithOptions($request, $runtime);
    }

    /**
     * Performs a primary/secondary switchover for a global database network (GDN).
     *
     * @param request - SwitchGdnMemberRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SwitchGdnMemberRoleResponse
     *
     * @param SwitchGdnMemberRoleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return SwitchGdnMemberRoleResponse
     */
    public function switchGdnMemberRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->dstMainConnectString) {
            @$query['DstMainConnectString'] = $request->dstMainConnectString;
        }

        if (null !== $request->dstMainPort) {
            @$query['DstMainPort'] = $request->dstMainPort;
        }

        if (null !== $request->isModifyEndpoint) {
            @$query['IsModifyEndpoint'] = $request->isModifyEndpoint;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->srcMainConnectString) {
            @$query['SrcMainConnectString'] = $request->srcMainConnectString;
        }

        if (null !== $request->srcMainPort) {
            @$query['SrcMainPort'] = $request->srcMainPort;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        if (null !== $request->taskTimeout) {
            @$query['TaskTimeout'] = $request->taskTimeout;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SwitchGdnMemberRole',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SwitchGdnMemberRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a primary/secondary switchover for a global database network (GDN).
     *
     * @param request - SwitchGdnMemberRoleRequest
     *
     * @returns SwitchGdnMemberRoleResponse
     *
     * @param SwitchGdnMemberRoleRequest $request
     *
     * @return SwitchGdnMemberRoleResponse
     */
    public function switchGdnMemberRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->switchGdnMemberRoleWithOptions($request, $runtime);
    }

    /**
     * Calls the TagResources operation to add tags to resources.
     *
     * @param request - TagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return TagResourcesResponse
     */
    public function tagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the TagResources operation to add tags to resources.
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

        return $this->tagResourcesWithOptions($request, $runtime);
    }

    /**
     * Removes tags from resources.
     *
     * @param request - UntagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes tags from resources.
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

        return $this->untagResourcesWithOptions($request, $runtime);
    }

    /**
     * Modifies the backup policy of an instance.
     *
     * @param request - UpdateBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateBackupPolicyResponse
     *
     * @param UpdateBackupPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateBackupPolicyResponse
     */
    public function updateBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupPeriod) {
            @$query['BackupPeriod'] = $request->backupPeriod;
        }

        if (null !== $request->backupPlanBegin) {
            @$query['BackupPlanBegin'] = $request->backupPlanBegin;
        }

        if (null !== $request->backupSetRetention) {
            @$query['BackupSetRetention'] = $request->backupSetRetention;
        }

        if (null !== $request->backupType) {
            @$query['BackupType'] = $request->backupType;
        }

        if (null !== $request->backupWay) {
            @$query['BackupWay'] = $request->backupWay;
        }

        if (null !== $request->coldDataBackupInterval) {
            @$query['ColdDataBackupInterval'] = $request->coldDataBackupInterval;
        }

        if (null !== $request->coldDataBackupRetention) {
            @$query['ColdDataBackupRetention'] = $request->coldDataBackupRetention;
        }

        if (null !== $request->crossRegionDataBackupRetention) {
            @$query['CrossRegionDataBackupRetention'] = $request->crossRegionDataBackupRetention;
        }

        if (null !== $request->crossRegionFilterValue) {
            @$query['CrossRegionFilterValue'] = $request->crossRegionFilterValue;
        }

        if (null !== $request->crossRegionLogBackupRetention) {
            @$query['CrossRegionLogBackupRetention'] = $request->crossRegionLogBackupRetention;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->destCrossRegion) {
            @$query['DestCrossRegion'] = $request->destCrossRegion;
        }

        if (null !== $request->enableImmutableBackup) {
            @$query['EnableImmutableBackup'] = $request->enableImmutableBackup;
        }

        if (null !== $request->forceCleanOnHighSpaceUsage) {
            @$query['ForceCleanOnHighSpaceUsage'] = $request->forceCleanOnHighSpaceUsage;
        }

        if (null !== $request->isCrossRegionDataBackupEnabled) {
            @$query['IsCrossRegionDataBackupEnabled'] = $request->isCrossRegionDataBackupEnabled;
        }

        if (null !== $request->isCrossRegionLogBackupEnabled) {
            @$query['IsCrossRegionLogBackupEnabled'] = $request->isCrossRegionLogBackupEnabled;
        }

        if (null !== $request->isEnabled) {
            @$query['IsEnabled'] = $request->isEnabled;
        }

        if (null !== $request->localLogRetention) {
            @$query['LocalLogRetention'] = $request->localLogRetention;
        }

        if (null !== $request->localLogRetentionNumber) {
            @$query['LocalLogRetentionNumber'] = $request->localLogRetentionNumber;
        }

        if (null !== $request->logLocalRetentionSpace) {
            @$query['LogLocalRetentionSpace'] = $request->logLocalRetentionSpace;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->removeLogRetention) {
            @$query['RemoveLogRetention'] = $request->removeLogRetention;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateBackupPolicy',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the backup policy of an instance.
     *
     * @param request - UpdateBackupPolicyRequest
     *
     * @returns UpdateBackupPolicyResponse
     *
     * @param UpdateBackupPolicyRequest $request
     *
     * @return UpdateBackupPolicyResponse
     */
    public function updateBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Modifies instance labels.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - UpdateCustinsParamRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCustinsParamResponse
     *
     * @param UpdateCustinsParamRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateCustinsParamResponse
     */
    public function updateCustinsParamWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->value) {
            @$query['Value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCustinsParam',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCustinsParamResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies instance labels.
     *
     * @remarks
     * <props="china">For more information about instance accounts, see [Account management](https://help.aliyun.com/document_detail/172163.html).
     *
     * @param request - UpdateCustinsParamRequest
     *
     * @returns UpdateCustinsParamResponse
     *
     * @param UpdateCustinsParamRequest $request
     *
     * @return UpdateCustinsParamResponse
     */
    public function updateCustinsParam($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCustinsParamWithOptions($request, $runtime);
    }

    /**
     * Updates the SSL configuration of an instance.
     *
     * @param request - UpdateDBInstanceSSLRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDBInstanceSSLResponse
     *
     * @param UpdateDBInstanceSSLRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDBInstanceSSLResponse
     */
    public function updateDBInstanceSSLWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certCommonName) {
            @$query['CertCommonName'] = $request->certCommonName;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->enableSSL) {
            @$query['EnableSSL'] = $request->enableSSL;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDBInstanceSSL',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDBInstanceSSLResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the SSL configuration of an instance.
     *
     * @param request - UpdateDBInstanceSSLRequest
     *
     * @returns UpdateDBInstanceSSLResponse
     *
     * @param UpdateDBInstanceSSLRequest $request
     *
     * @return UpdateDBInstanceSSLResponse
     */
    public function updateDBInstanceSSL($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDBInstanceSSLWithOptions($request, $runtime);
    }

    /**
     * Enables Transparent Data Encryption (TDE) for an instance.
     *
     * @param request - UpdateDBInstanceTDERequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDBInstanceTDEResponse
     *
     * @param UpdateDBInstanceTDERequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateDBInstanceTDEResponse
     */
    public function updateDBInstanceTDEWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->encryptionKey) {
            @$query['EncryptionKey'] = $request->encryptionKey;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->roleArn) {
            @$query['RoleArn'] = $request->roleArn;
        }

        if (null !== $request->TDEStatus) {
            @$query['TDEStatus'] = $request->TDEStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDBInstanceTDE',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDBInstanceTDEResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables Transparent Data Encryption (TDE) for an instance.
     *
     * @param request - UpdateDBInstanceTDERequest
     *
     * @returns UpdateDBInstanceTDEResponse
     *
     * @param UpdateDBInstanceTDERequest $request
     *
     * @return UpdateDBInstanceTDEResponse
     */
    public function updateDBInstanceTDE($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDBInstanceTDEWithOptions($request, $runtime);
    }

    /**
     * Changes the number of nodes for a PolarDB-X instance, including scaling out and scaling in. This request generates an order.
     *
     * @param request - UpdatePolarDBXInstanceNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePolarDBXInstanceNodeResponse
     *
     * @param UpdatePolarDBXInstanceNodeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdatePolarDBXInstanceNodeResponse
     */
    public function updatePolarDBXInstanceNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addDNSpec) {
            @$query['AddDNSpec'] = $request->addDNSpec;
        }

        if (null !== $request->CNNodeCount) {
            @$query['CNNodeCount'] = $request->CNNodeCount;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->DNNodeCount) {
            @$query['DNNodeCount'] = $request->DNNodeCount;
        }

        if (null !== $request->dbInstanceNodeCount) {
            @$query['DbInstanceNodeCount'] = $request->dbInstanceNodeCount;
        }

        if (null !== $request->deleteDNIds) {
            @$query['DeleteDNIds'] = $request->deleteDNIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->storagePoolName) {
            @$query['StoragePoolName'] = $request->storagePoolName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePolarDBXInstanceNode',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePolarDBXInstanceNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the number of nodes for a PolarDB-X instance, including scaling out and scaling in. This request generates an order.
     *
     * @param request - UpdatePolarDBXInstanceNodeRequest
     *
     * @returns UpdatePolarDBXInstanceNodeResponse
     *
     * @param UpdatePolarDBXInstanceNodeRequest $request
     *
     * @return UpdatePolarDBXInstanceNodeResponse
     */
    public function updatePolarDBXInstanceNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePolarDBXInstanceNodeWithOptions($request, $runtime);
    }

    /**
     * Upgrades the version of a PolarDB-X CDC node.
     *
     * @param request - UpgradeCDCVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeCDCVersionResponse
     *
     * @param UpgradeCDCVersionRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpgradeCDCVersionResponse
     */
    public function upgradeCDCVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdcDbVersion) {
            @$query['CdcDbVersion'] = $request->cdcDbVersion;
        }

        if (null !== $request->cdcMinorVersion) {
            @$query['CdcMinorVersion'] = $request->cdcMinorVersion;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeCDCVersion',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeCDCVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the version of a PolarDB-X CDC node.
     *
     * @param request - UpgradeCDCVersionRequest
     *
     * @returns UpgradeCDCVersionResponse
     *
     * @param UpgradeCDCVersionRequest $request
     *
     * @return UpgradeCDCVersionResponse
     */
    public function upgradeCDCVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeCDCVersionWithOptions($request, $runtime);
    }

    /**
     * Updates the column store version.
     *
     * @param request - UpgradeColumnarVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeColumnarVersionResponse
     *
     * @param UpgradeColumnarVersionRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpgradeColumnarVersionResponse
     */
    public function upgradeColumnarVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->columnarVersion) {
            @$query['ColumnarVersion'] = $request->columnarVersion;
        }

        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeColumnarVersion',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeColumnarVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the column store version.
     *
     * @param request - UpgradeColumnarVersionRequest
     *
     * @returns UpgradeColumnarVersionResponse
     *
     * @param UpgradeColumnarVersionRequest $request
     *
     * @return UpgradeColumnarVersionResponse
     */
    public function upgradeColumnarVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeColumnarVersionWithOptions($request, $runtime);
    }

    /**
     * Invokes the UpgradeDBInstanceKernelVersion operation to update the kernel version of an instance.
     *
     * @param request - UpgradeDBInstanceKernelVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeDBInstanceKernelVersionResponse
     *
     * @param UpgradeDBInstanceKernelVersionRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return UpgradeDBInstanceKernelVersionResponse
     */
    public function upgradeDBInstanceKernelVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->minorVersion) {
            @$query['MinorVersion'] = $request->minorVersion;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeDBInstanceKernelVersion',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeDBInstanceKernelVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the UpgradeDBInstanceKernelVersion operation to update the kernel version of an instance.
     *
     * @param request - UpgradeDBInstanceKernelVersionRequest
     *
     * @returns UpgradeDBInstanceKernelVersionResponse
     *
     * @param UpgradeDBInstanceKernelVersionRequest $request
     *
     * @return UpgradeDBInstanceKernelVersionResponse
     */
    public function upgradeDBInstanceKernelVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeDBInstanceKernelVersionWithOptions($request, $runtime);
    }

    /**
     * Upgrades the minor version of the Agent file service.
     *
     * @remarks
     * Upgrades the minor version of the Agent file service.
     *
     * @param request - UpgradePxfsVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradePxfsVersionResponse
     *
     * @param UpgradePxfsVersionRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpgradePxfsVersionResponse
     */
    public function upgradePxfsVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceName) {
            @$query['DBInstanceName'] = $request->DBInstanceName;
        }

        if (null !== $request->minorVersion) {
            @$query['MinorVersion'] = $request->minorVersion;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradePxfsVersion',
            'version' => '2020-02-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradePxfsVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the minor version of the Agent file service.
     *
     * @remarks
     * Upgrades the minor version of the Agent file service.
     *
     * @param request - UpgradePxfsVersionRequest
     *
     * @returns UpgradePxfsVersionResponse
     *
     * @param UpgradePxfsVersionRequest $request
     *
     * @return UpgradePxfsVersionResponse
     */
    public function upgradePxfsVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradePxfsVersionWithOptions($request, $runtime);
    }
}
