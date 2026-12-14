<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dds\V20151201;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dds\V20151201\Models\AllocateDBInstanceSrvNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\AllocateDBInstanceSrvNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\AllocateNodePrivateNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\AllocateNodePrivateNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\AllocatePublicNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\AllocatePublicNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CancelActiveOperationTasksRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CancelActiveOperationTasksResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CheckCloudResourceAuthorizedRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CheckCloudResourceAuthorizedResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CheckRecoveryConditionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CheckRecoveryConditionResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CheckServiceLinkedRoleRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CheckServiceLinkedRoleResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateAccountRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateAccountResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateBackupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateBackupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateDBInstanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateDBInstanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateGlobalSecurityIPGroupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateGlobalSecurityIPGroupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateNodeBatchRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateNodeBatchResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateNodeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateNodeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateNodeRoleTagRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateNodeRoleTagResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateShardingDBInstanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\CreateShardingDBInstanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteBackupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteBackupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteDBInstanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteDBInstanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteGlobalSecurityIPGroupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteGlobalSecurityIPGroupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteNodeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DeleteNodeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAccountRolesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAccountRolesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAccountsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAccountsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationMaintenanceConfigRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationMaintenanceConfigResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskCountRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskCountResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskRegionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskRegionResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTasksRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTasksResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskTypeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeActiveOperationTaskTypeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAdvancedBackupPolicyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAdvancedBackupPolicyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAdvancedBackupStatusRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAdvancedBackupStatusResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAuditLogFilterRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAuditLogFilterResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAuditPolicyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAuditPolicyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAuditRecordsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAuditRecordsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAvailabilityZonesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAvailabilityZonesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAvailableEngineVersionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAvailableEngineVersionResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAvailableResourceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeAvailableResourceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupDBsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupDBsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupPolicyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupPolicyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupStorageRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupStorageResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupTasksRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBackupTasksResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBinlogFilesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeBinlogFilesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeClusterBackupsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeClusterBackupsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeClusterRecoverTimeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeClusterRecoverTimeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDatabasesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDatabasesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceAttributeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceAttributeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceEncryptionKeyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceEncryptionKeyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceMonitorRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceMonitorResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstancePerformanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstancePerformanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstancesOverviewRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstancesOverviewResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceSpecInfoRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceSpecInfoResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstancesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstancesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceSSLRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceSSLResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceSwitchLogRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceSwitchLogResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceTDEInfoRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeDBInstanceTDEInfoResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeErrorLogRecordsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeErrorLogRecordsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeGlobalSecurityIPGroupRelationRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeGlobalSecurityIPGroupRelationResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeGlobalSecurityIPGroupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeGlobalSecurityIPGroupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeHistoryTasksRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeHistoryTasksResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeHistoryTasksStatRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeHistoryTasksStatResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeInstanceAutoRenewalAttributeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeInstanceAutoRenewalAttributeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeInstanceRecoverTimeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeInstanceRecoverTimeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeKernelReleaseNotesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeKernelReleaseNotesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeKmsKeysRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeKmsKeysResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeMongoDBLogConfigRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeMongoDBLogConfigResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeParameterModificationHistoryRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeParameterModificationHistoryResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeParametersRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeParametersResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeParameterTemplatesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeParameterTemplatesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribePriceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribePriceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRdsVpcsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRdsVpcsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRdsVSwitchsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRdsVSwitchsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRenewalPriceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRenewalPriceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeReplicaSetRoleRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeReplicaSetRoleResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRestoreDBInstanceListRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRestoreDBInstanceListResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRoleTagStatusRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRoleTagStatusResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRoleZoneInfoRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRoleZoneInfoResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRunningLogRecordsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeRunningLogRecordsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeSecurityGroupConfigurationRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeSecurityGroupConfigurationResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeSecurityIpsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeSecurityIpsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeShardingNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeShardingNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeSlowLogRecordsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeSlowLogRecordsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeTagsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeTagsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeUserEncryptionKeyListRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeUserEncryptionKeyListResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeVpcsForMongoDBRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DescribeVpcsForMongoDBResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\DestroyInstanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\DestroyInstanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\EvaluateResourceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\EvaluateResourceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\MigrateAvailableZoneRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\MigrateAvailableZoneResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\MigrateToOtherZoneRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\MigrateToOtherZoneResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAccountDescriptionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAccountDescriptionResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyActiveOperationMaintenanceConfigRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyActiveOperationMaintenanceConfigResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyActiveOperationTasksRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyActiveOperationTasksResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAdvancedBackupPolicyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAdvancedBackupPolicyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAdvancedBackupPolicyShrinkRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAdvancedBackupStatusRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAdvancedBackupStatusResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAuditLogFilterRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAuditLogFilterResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAuditPolicyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyAuditPolicyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyBackupExpireTimeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyBackupExpireTimeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyBackupPolicyRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyBackupPolicyResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceAttributeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceAttributeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceConfigRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceConfigResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceConnectionStringRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceConnectionStringResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceDescriptionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceDescriptionResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceDiskTypeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceDiskTypeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceMaintainTimeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceMaintainTimeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceMonitorRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceMonitorResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceNetExpireTimeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceNetExpireTimeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceNetworkTypeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceNetworkTypeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceSpecRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceSpecResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceSSLRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceSSLResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceTDERequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyDBInstanceTDEResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyGlobalSecurityIPGroupNameRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyGlobalSecurityIPGroupNameResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyGlobalSecurityIPGroupRelationRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyGlobalSecurityIPGroupRelationResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyGlobalSecurityIPGroupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyGlobalSecurityIPGroupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyInstanceAutoRenewalAttributeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyInstanceAutoRenewalAttributeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyInstanceVpcAuthModeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyInstanceVpcAuthModeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyNodeSpecBatchRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyNodeSpecBatchResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyNodeSpecRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyNodeSpecResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyParametersRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyParametersResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyResourceGroupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyResourceGroupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifySecurityGroupConfigurationRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifySecurityGroupConfigurationResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifySecurityIpsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifySecurityIpsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifySrvNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifySrvNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyTaskInfoRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ModifyTaskInfoResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ReleaseNodePrivateNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ReleaseNodePrivateNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ReleasePublicNetworkAddressRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ReleasePublicNetworkAddressResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\RenewDBInstanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\RenewDBInstanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\ResetAccountPasswordRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\ResetAccountPasswordResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\RestartDBInstanceRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\RestartDBInstanceResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\RestartNodeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\RestartNodeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\SwitchDBInstanceHARequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\SwitchDBInstanceHAResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransferClusterBackupRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransferClusterBackupResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransformDBInstanceToEcsRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransformDBInstanceToEcsResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransformInstanceChargeTypeRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransformInstanceChargeTypeResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransformToPrePaidRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\TransformToPrePaidResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\UpgradeDBInstanceEngineVersionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\UpgradeDBInstanceEngineVersionResponse;
use AlibabaCloud\SDK\Dds\V20151201\Models\UpgradeDBInstanceKernelVersionRequest;
use AlibabaCloud\SDK\Dds\V20151201\Models\UpgradeDBInstanceKernelVersionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Dds extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Dds';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-qingdao' => 'mongodb.cn-qingdao.aliyuncs.com',
            'cn-beijing' => 'mongodb.aliyuncs.com',
            'cn-zhangjiakou' => 'mongodb.cn-zhangjiakou.aliyuncs.com',
            'cn-huhehaote' => 'mongodb.cn-huhehaote.aliyuncs.com',
            'cn-wulanchabu' => 'mongodb.aliyuncs.com',
            'cn-hangzhou' => 'mongodb.aliyuncs.com',
            'cn-shanghai' => 'mongodb.aliyuncs.com',
            'cn-shenzhen' => 'mongodb.cn-shenzhen.aliyuncs.com',
            'cn-heyuan' => 'mongodb.aliyuncs.com',
            'cn-guangzhou' => 'mongodb.cn-guangzhou.aliyuncs.com',
            'cn-chengdu' => 'mongodb.cn-chengdu.aliyuncs.com',
            'cn-hongkong' => 'mongodb.cn-hongkong.aliyuncs.com',
            'ap-northeast-1' => 'mongodb.ap-northeast-1.aliyuncs.com',
            'ap-southeast-1' => 'mongodb.ap-southeast-1.aliyuncs.com',
            'ap-southeast-2' => 'mongodb.ap-southeast-2.aliyuncs.com',
            'ap-southeast-3' => 'mongodb.ap-southeast-3.aliyuncs.com',
            'ap-southeast-5' => 'mongodb.ap-southeast-5.aliyuncs.com',
            'us-east-1' => 'mongodb.us-east-1.aliyuncs.com',
            'us-west-1' => 'mongodb.us-west-1.aliyuncs.com',
            'eu-west-1' => 'mongodb.eu-west-1.aliyuncs.com',
            'eu-central-1' => 'mongodb.eu-central-1.aliyuncs.com',
            'ap-south-1' => 'mongodb.ap-south-1.aliyuncs.com',
            'me-east-1' => 'mongodb.me-east-1.aliyuncs.com',
            'cn-hangzhou-finance' => 'mongodb.aliyuncs.com',
            'cn-shanghai-finance-1' => 'mongodb.cn-shanghai-finance-1.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'mongodb.cn-shenzhen-finance-1.aliyuncs.com',
            'cn-north-2-gov-1' => 'mongodb.cn-north-2-gov-1.aliyuncs.com',
            'ap-northeast-2-pop' => 'mongodb.aliyuncs.com',
            'cn-beijing-finance-1' => 'mongodb.cn-beijing-finance-1.aliyuncs.com',
            'cn-beijing-finance-pop' => 'mongodb.aliyuncs.com',
            'cn-beijing-gov-1' => 'mongodb.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'mongodb.aliyuncs.com',
            'cn-edge-1' => 'mongodb.aliyuncs.com',
            'cn-fujian' => 'mongodb.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'mongodb.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'mongodb.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'mongodb.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'mongodb.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'mongodb.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'mongodb.aliyuncs.com',
            'cn-hangzhou-test-306' => 'mongodb.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'mongodb.aliyuncs.com',
            'cn-huhehaote-nebula-1' => 'mongodb.aliyuncs.com',
            'cn-qingdao-nebula' => 'mongodb.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'mongodb.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'mongodb.aliyuncs.com',
            'cn-shanghai-inner' => 'mongodb.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'mongodb.aliyuncs.com',
            'cn-shenzhen-inner' => 'mongodb.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'mongodb.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'mongodb.aliyuncs.com',
            'cn-wuhan' => 'mongodb.aliyuncs.com',
            'cn-yushanfang' => 'mongodb.aliyuncs.com',
            'cn-zhangbei' => 'mongodb.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'mongodb.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'mongodb.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'mongodb.aliyuncs.com',
            'eu-west-1-oxs' => 'mongodb.aliyuncs.com',
            'rus-west-1-pop' => 'mongodb.aliyuncs.com',
            'cn-zhengzhou-jva' => 'mongodb.cn-zhengzhou-jva.aliyuncs.com',
            'cn-wuhan-lr' => 'mongodb.cn-wuhan-lr.aliyuncs.com',
            'cn-nanjing' => 'mongodb.cn-nanjing.aliyuncs.com',
            'ap-northeast-2' => 'mongodb.ap-northeast-2.aliyuncs.com',
            'cn-fuzhou' => 'mongodb.cn-fuzhou.aliyuncs.com',
            'ap-southeast-6' => 'mongodb.ap-southeast-6.aliyuncs.com',
            'ap-southeast-7' => 'mongodb.ap-southeast-7.aliyuncs.com',
            'us-southeast-1' => 'mongodb.us-southeast-1.aliyuncs.com',
            'sa-east-1' => 'mongodb.sa-east-1.aliyuncs.com',
            'na-south-1' => 'mongodb.na-south-1.aliyuncs.com',
            'me-central-1' => 'mongodb.me-central-1.aliyuncs.com',
            'cn-heyuan-acdr-1' => 'mongodb.cn-heyuan-acdr-1.aliyuncs.com',
            'cn-wulanchabu-gic-1' => 'mongodb.cn-wulanchabu-gic-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dds', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Applies for an SRV address for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * This operation applies only to replica set instances and sharded cluster instances that use cloud disks.
     *
     * @param request - AllocateDBInstanceSrvNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateDBInstanceSrvNetworkAddressResponse
     *
     * @param AllocateDBInstanceSrvNetworkAddressRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return AllocateDBInstanceSrvNetworkAddressResponse
     */
    public function allocateDBInstanceSrvNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->srvConnectionType) {
            @$query['SrvConnectionType'] = $request->srvConnectionType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateDBInstanceSrvNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateDBInstanceSrvNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for an SRV address for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * This operation applies only to replica set instances and sharded cluster instances that use cloud disks.
     *
     * @param request - AllocateDBInstanceSrvNetworkAddressRequest
     *
     * @returns AllocateDBInstanceSrvNetworkAddressResponse
     *
     * @param AllocateDBInstanceSrvNetworkAddressRequest $request
     *
     * @return AllocateDBInstanceSrvNetworkAddressResponse
     */
    public function allocateDBInstanceSrvNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateDBInstanceSrvNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Applies for an internal network endpoint for a shard or ConfigServer node of an ApsaraDB for MongoDB database sharded cluster instance.
     *
     * @remarks
     * This operation applies only to sharded cluster instances. For more details, see [Apply for an endpoint for a shard or ConfigServer node](https://help.aliyun.com/document_detail/134037.html).
     * > The allocated endpoint supports only internal network access. If you require public network access, invoke the [AllocatePublicNetworkAddress](https://help.aliyun.com/document_detail/67602.html) operation to apply for a public endpoint.
     *
     * @param request - AllocateNodePrivateNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateNodePrivateNetworkAddressResponse
     *
     * @param AllocateNodePrivateNetworkAddressRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return AllocateNodePrivateNetworkAddressResponse
     */
    public function allocateNodePrivateNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateNodePrivateNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateNodePrivateNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for an internal network endpoint for a shard or ConfigServer node of an ApsaraDB for MongoDB database sharded cluster instance.
     *
     * @remarks
     * This operation applies only to sharded cluster instances. For more details, see [Apply for an endpoint for a shard or ConfigServer node](https://help.aliyun.com/document_detail/134037.html).
     * > The allocated endpoint supports only internal network access. If you require public network access, invoke the [AllocatePublicNetworkAddress](https://help.aliyun.com/document_detail/67602.html) operation to apply for a public endpoint.
     *
     * @param request - AllocateNodePrivateNetworkAddressRequest
     *
     * @returns AllocateNodePrivateNetworkAddressResponse
     *
     * @param AllocateNodePrivateNetworkAddressRequest $request
     *
     * @return AllocateNodePrivateNetworkAddressResponse
     */
    public function allocateNodePrivateNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateNodePrivateNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Allocates a public endpoint.
     *
     * @param request - AllocatePublicNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocatePublicNetworkAddressResponse
     *
     * @param AllocatePublicNetworkAddressRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return AllocatePublicNetworkAddressResponse
     */
    public function allocatePublicNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'AllocatePublicNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocatePublicNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Allocates a public endpoint.
     *
     * @param request - AllocatePublicNetworkAddressRequest
     *
     * @returns AllocatePublicNetworkAddressResponse
     *
     * @param AllocatePublicNetworkAddressRequest $request
     *
     * @return AllocatePublicNetworkAddressResponse
     */
    public function allocatePublicNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocatePublicNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Cancels multiple O&M events in batches.
     *
     * @remarks
     * Scenarios where O&M events cannot be canceled:
     * - The event cannot be canceled (AllowCancel is 0).
     * - The current time is later than the start time of the O&M event.
     * - The status of the O&M event is not Pending Execution (Status is not 3).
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
        $query = [];
        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'CancelActiveOperationTasks',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelActiveOperationTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels multiple O&M events in batches.
     *
     * @remarks
     * Scenarios where O&M events cannot be canceled:
     * - The event cannot be canceled (AllowCancel is 0).
     * - The current time is later than the start time of the O&M event.
     * - The status of the O&M event is not Pending Execution (Status is not 3).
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
     * Queries whether a Key Management Service (KMS) key is authorized for a MongoDB instance.
     *
     * @remarks
     * Before you invoke the [ModifyDBInstanceTDE](https://help.aliyun.com/document_detail/131267.html) operation to enable transparent data encryption (TDE), invoke this operation to query the authorization of the KMS key for the MongoDB instance.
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->targetRegionId) {
            @$query['TargetRegionId'] = $request->targetRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckCloudResourceAuthorized',
            'version' => '2015-12-01',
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
     * Queries whether a Key Management Service (KMS) key is authorized for a MongoDB instance.
     *
     * @remarks
     * Before you invoke the [ModifyDBInstanceTDE](https://help.aliyun.com/document_detail/131267.html) operation to enable transparent data encryption (TDE), invoke this operation to query the authorization of the KMS key for the MongoDB instance.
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
     * Checks whether a MongoDB instance meets the conditions for data restoration.
     *
     * @remarks
     * This operation is applicable to replica set instances or sharded cluster instances.
     * > After you call this operation to confirm that the conditions for data restoration are met, you can call the [CreateDBInstance](https://help.aliyun.com/document_detail/61763.html) operation to restore data to a new instance.
     *
     * @param request - CheckRecoveryConditionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckRecoveryConditionResponse
     *
     * @param CheckRecoveryConditionRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CheckRecoveryConditionResponse
     */
    public function checkRecoveryConditionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->databaseNames) {
            @$query['DatabaseNames'] = $request->databaseNames;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->restoreTime) {
            @$query['RestoreTime'] = $request->restoreTime;
        }

        if (null !== $request->restoreType) {
            @$query['RestoreType'] = $request->restoreType;
        }

        if (null !== $request->sourceDBInstance) {
            @$query['SourceDBInstance'] = $request->sourceDBInstance;
        }

        if (null !== $request->sourceDBInstance) {
            @$query['SourceDBInstance'] = $request->sourceDBInstance;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckRecoveryCondition',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckRecoveryConditionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether a MongoDB instance meets the conditions for data restoration.
     *
     * @remarks
     * This operation is applicable to replica set instances or sharded cluster instances.
     * > After you call this operation to confirm that the conditions for data restoration are met, you can call the [CreateDBInstance](https://help.aliyun.com/document_detail/61763.html) operation to restore data to a new instance.
     *
     * @param request - CheckRecoveryConditionRequest
     *
     * @returns CheckRecoveryConditionResponse
     *
     * @param CheckRecoveryConditionRequest $request
     *
     * @return CheckRecoveryConditionResponse
     */
    public function checkRecoveryCondition($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkRecoveryConditionWithOptions($request, $runtime);
    }

    /**
     * Queries whether a service-linked role (SLR) has been created.
     *
     * @param request - CheckServiceLinkedRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckServiceLinkedRoleResponse
     *
     * @param CheckServiceLinkedRoleRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CheckServiceLinkedRoleResponse
     */
    public function checkServiceLinkedRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckServiceLinkedRole',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckServiceLinkedRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether a service-linked role (SLR) has been created.
     *
     * @param request - CheckServiceLinkedRoleRequest
     *
     * @returns CheckServiceLinkedRoleResponse
     *
     * @param CheckServiceLinkedRoleRequest $request
     *
     * @return CheckServiceLinkedRoleResponse
     */
    public function checkServiceLinkedRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkServiceLinkedRoleWithOptions($request, $runtime);
    }

    /**
     * Creates a database account for a specified ApsaraDB for MongoDB instance and grants one or more database role permissions to the account.
     *
     * @remarks
     * - Supports **cloud disk** and **local disk** instances, and supports **replica set** and **sharded cluster** architectures.
     * - Accounts use a non-persistent architecture, and account information is read from the instance in real time. During the transition period before an account is created, the account does not appear in the DescribeAccounts list. After the account is created, it directly appears in the Available state.
     * - The combination of account name and database name (DBName) must be unique within the same instance. Creating a duplicate account is rejected.
     * - The account name cannot use the system reserved name root (case-insensitive) or the reserved prefix __cloud.
     * - The requirement for Roles depends on the instance architecture: it is **required** for replica set and sharded cluster ConfigServer (cs) accounts. It is **prohibited** for sharded cluster Shard direct connection (db) accounts (passing it returns InvalidRoles.NotSupported).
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

        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roles) {
            @$query['Roles'] = $request->roles;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAccount',
            'version' => '2015-12-01',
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
     * Creates a database account for a specified ApsaraDB for MongoDB instance and grants one or more database role permissions to the account.
     *
     * @remarks
     * - Supports **cloud disk** and **local disk** instances, and supports **replica set** and **sharded cluster** architectures.
     * - Accounts use a non-persistent architecture, and account information is read from the instance in real time. During the transition period before an account is created, the account does not appear in the DescribeAccounts list. After the account is created, it directly appears in the Available state.
     * - The combination of account name and database name (DBName) must be unique within the same instance. Creating a duplicate account is rejected.
     * - The account name cannot use the system reserved name root (case-insensitive) or the reserved prefix __cloud.
     * - The requirement for Roles depends on the instance architecture: it is **required** for replica set and sharded cluster ConfigServer (cs) accounts. It is **prohibited** for sharded cluster Shard direct connection (db) accounts (passing it returns InvalidRoles.NotSupported).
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
     * Creates a backup for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * The instance status must be Running when you invoke the CreateBackup operation.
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
        if (null !== $request->backupMethod) {
            @$query['BackupMethod'] = $request->backupMethod;
        }

        if (null !== $request->backupRetentionPeriod) {
            @$query['BackupRetentionPeriod'] = $request->backupRetentionPeriod;
        }

        if (null !== $request->comment) {
            @$query['Comment'] = $request->comment;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'CreateBackup',
            'version' => '2015-12-01',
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
     * Creates a backup for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * The instance status must be Running when you invoke the CreateBackup operation.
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
     * Creates or clones an ApsaraDB for MongoDB replica set instance.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * For the specifications of ApsaraDB for MongoDB instances, see [Instance specifications](https://help.aliyun.com/document_detail/57141.html).
     * To create a sharded cluster instance, call the [CreateShardingDBInstance](https://help.aliyun.com/document_detail/61884.html) operation.
     *
     * @param request - CreateDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDBInstanceResponse
     *
     * @param CreateDBInstanceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDBInstanceResponse
     */
    public function createDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->clusterId) {
            @$query['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceClass) {
            @$query['DBInstanceClass'] = $request->DBInstanceClass;
        }

        if (null !== $request->DBInstanceDescription) {
            @$query['DBInstanceDescription'] = $request->DBInstanceDescription;
        }

        if (null !== $request->DBInstanceStorage) {
            @$query['DBInstanceStorage'] = $request->DBInstanceStorage;
        }

        if (null !== $request->databaseNames) {
            @$query['DatabaseNames'] = $request->databaseNames;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->encrypted) {
            @$query['Encrypted'] = $request->encrypted;
        }

        if (null !== $request->encryptionKey) {
            @$query['EncryptionKey'] = $request->encryptionKey;
        }

        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->globalSecurityGroupIds) {
            @$query['GlobalSecurityGroupIds'] = $request->globalSecurityGroupIds;
        }

        if (null !== $request->hiddenZoneId) {
            @$query['HiddenZoneId'] = $request->hiddenZoneId;
        }

        if (null !== $request->maintainEndTime) {
            @$query['MaintainEndTime'] = $request->maintainEndTime;
        }

        if (null !== $request->maintainStartTime) {
            @$query['MaintainStartTime'] = $request->maintainStartTime;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->openSearch) {
            @$query['OpenSearch'] = $request->openSearch;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->provisionedIops) {
            @$query['ProvisionedIops'] = $request->provisionedIops;
        }

        if (null !== $request->readonlyReplicas) {
            @$query['ReadonlyReplicas'] = $request->readonlyReplicas;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicationFactor) {
            @$query['ReplicationFactor'] = $request->replicationFactor;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->restoreTime) {
            @$query['RestoreTime'] = $request->restoreTime;
        }

        if (null !== $request->restoreType) {
            @$query['RestoreType'] = $request->restoreType;
        }

        if (null !== $request->searchClass) {
            @$query['SearchClass'] = $request->searchClass;
        }

        if (null !== $request->searchCount) {
            @$query['SearchCount'] = $request->searchCount;
        }

        if (null !== $request->searchStorage) {
            @$query['SearchStorage'] = $request->searchStorage;
        }

        if (null !== $request->secondaryZoneId) {
            @$query['SecondaryZoneId'] = $request->secondaryZoneId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        if (null !== $request->srcDBInstanceId) {
            @$query['SrcDBInstanceId'] = $request->srcDBInstanceId;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        if (null !== $request->storageEngine) {
            @$query['StorageEngine'] = $request->storageEngine;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->TTLEnabled) {
            @$query['TTLEnabled'] = $request->TTLEnabled;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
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
            'action' => 'CreateDBInstance',
            'version' => '2015-12-01',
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
     * Creates or clones an ApsaraDB for MongoDB replica set instance.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * For the specifications of ApsaraDB for MongoDB instances, see [Instance specifications](https://help.aliyun.com/document_detail/57141.html).
     * To create a sharded cluster instance, call the [CreateShardingDBInstance](https://help.aliyun.com/document_detail/61884.html) operation.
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
     * Creates a global IP whitelist template.
     *
     * @param request - CreateGlobalSecurityIPGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGlobalSecurityIPGroupResponse
     *
     * @param CreateGlobalSecurityIPGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateGlobalSecurityIPGroupResponse
     */
    public function createGlobalSecurityIPGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->GIpList) {
            @$query['GIpList'] = $request->GIpList;
        }

        if (null !== $request->globalIgName) {
            @$query['GlobalIgName'] = $request->globalIgName;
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

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGlobalSecurityIPGroup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGlobalSecurityIPGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a global IP whitelist template.
     *
     * @param request - CreateGlobalSecurityIPGroupRequest
     *
     * @returns CreateGlobalSecurityIPGroupResponse
     *
     * @param CreateGlobalSecurityIPGroupRequest $request
     *
     * @return CreateGlobalSecurityIPGroupResponse
     */
    public function createGlobalSecurityIPGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGlobalSecurityIPGroupWithOptions($request, $runtime);
    }

    /**
     * Adds a shard node or a mongos node to an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to sharded cluster instances.
     *
     * @param request - CreateNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNodeResponse
     *
     * @param CreateNodeRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return CreateNodeResponse
     */
    public function createNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->nodeClass) {
            @$query['NodeClass'] = $request->nodeClass;
        }

        if (null !== $request->nodeStorage) {
            @$query['NodeStorage'] = $request->nodeStorage;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->readonlyReplicas) {
            @$query['ReadonlyReplicas'] = $request->readonlyReplicas;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->searchDBInstanceClass) {
            @$query['SearchDBInstanceClass'] = $request->searchDBInstanceClass;
        }

        if (null !== $request->searchNodeCount) {
            @$query['SearchNodeCount'] = $request->searchNodeCount;
        }

        if (null !== $request->searchStorage) {
            @$query['SearchStorage'] = $request->searchStorage;
        }

        if (null !== $request->shardDirect) {
            @$query['ShardDirect'] = $request->shardDirect;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNode',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a shard node or a mongos node to an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to sharded cluster instances.
     *
     * @param request - CreateNodeRequest
     *
     * @returns CreateNodeResponse
     *
     * @param CreateNodeRequest $request
     *
     * @return CreateNodeResponse
     */
    public function createNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNodeWithOptions($request, $runtime);
    }

    /**
     * Adds multiple Mongos and shard nodes to an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to ApsaraDB for MongoDB sharded cluster instances.
     *
     * @param request - CreateNodeBatchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNodeBatchResponse
     *
     * @param CreateNodeBatchRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateNodeBatchResponse
     */
    public function createNodeBatchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->fromApp) {
            @$query['FromApp'] = $request->fromApp;
        }

        if (null !== $request->nodesInfo) {
            @$query['NodesInfo'] = $request->nodesInfo;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->shardDirect) {
            @$query['ShardDirect'] = $request->shardDirect;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNodeBatch',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNodeBatchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds multiple Mongos and shard nodes to an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to ApsaraDB for MongoDB sharded cluster instances.
     *
     * @param request - CreateNodeBatchRequest
     *
     * @returns CreateNodeBatchResponse
     *
     * @param CreateNodeBatchRequest $request
     *
     * @return CreateNodeBatchResponse
     */
    public function createNodeBatch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNodeBatchWithOptions($request, $runtime);
    }

    /**
     * Creates a role tag for an instance node.
     *
     * @param request - CreateNodeRoleTagRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNodeRoleTagResponse
     *
     * @param CreateNodeRoleTagRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateNodeRoleTagResponse
     */
    public function createNodeRoleTagWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->shardList) {
            @$query['ShardList'] = $request->shardList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNodeRoleTag',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNodeRoleTagResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a role tag for an instance node.
     *
     * @param request - CreateNodeRoleTagRequest
     *
     * @returns CreateNodeRoleTagResponse
     *
     * @param CreateNodeRoleTagRequest $request
     *
     * @return CreateNodeRoleTagResponse
     */
    public function createNodeRoleTag($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNodeRoleTagWithOptions($request, $runtime);
    }

    /**
     * Creates or clones an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * - Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * - For more information about the specifications of ApsaraDB for MongoDB instances, see [Instance specifications](https://help.aliyun.com/document_detail/57141.html).
     * - To create a standalone instance or a replica set instance, call the [CreateDBInstance](https://help.aliyun.com/document_detail/61763.html) operation.
     *
     * @param request - CreateShardingDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateShardingDBInstanceResponse
     *
     * @param CreateShardingDBInstanceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateShardingDBInstanceResponse
     */
    public function createShardingDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountPassword) {
            @$query['AccountPassword'] = $request->accountPassword;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->configServer) {
            @$query['ConfigServer'] = $request->configServer;
        }

        if (null !== $request->DBInstanceDescription) {
            @$query['DBInstanceDescription'] = $request->DBInstanceDescription;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->encrypted) {
            @$query['Encrypted'] = $request->encrypted;
        }

        if (null !== $request->encryptionKey) {
            @$query['EncryptionKey'] = $request->encryptionKey;
        }

        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->globalSecurityGroupIds) {
            @$query['GlobalSecurityGroupIds'] = $request->globalSecurityGroupIds;
        }

        if (null !== $request->hiddenZoneId) {
            @$query['HiddenZoneId'] = $request->hiddenZoneId;
        }

        if (null !== $request->maintainEndTime) {
            @$query['MaintainEndTime'] = $request->maintainEndTime;
        }

        if (null !== $request->maintainStartTime) {
            @$query['MaintainStartTime'] = $request->maintainStartTime;
        }

        if (null !== $request->mongos) {
            @$query['Mongos'] = $request->mongos;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->openSearch) {
            @$query['OpenSearch'] = $request->openSearch;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->provisionedIops) {
            @$query['ProvisionedIops'] = $request->provisionedIops;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaSet) {
            @$query['ReplicaSet'] = $request->replicaSet;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->restoreTime) {
            @$query['RestoreTime'] = $request->restoreTime;
        }

        if (null !== $request->restoreType) {
            @$query['RestoreType'] = $request->restoreType;
        }

        if (null !== $request->searchClass) {
            @$query['SearchClass'] = $request->searchClass;
        }

        if (null !== $request->searchCount) {
            @$query['SearchCount'] = $request->searchCount;
        }

        if (null !== $request->searchStorage) {
            @$query['SearchStorage'] = $request->searchStorage;
        }

        if (null !== $request->secondaryZoneId) {
            @$query['SecondaryZoneId'] = $request->secondaryZoneId;
        }

        if (null !== $request->securityIPList) {
            @$query['SecurityIPList'] = $request->securityIPList;
        }

        if (null !== $request->srcDBInstanceId) {
            @$query['SrcDBInstanceId'] = $request->srcDBInstanceId;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        if (null !== $request->storageEngine) {
            @$query['StorageEngine'] = $request->storageEngine;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->TTLEnabled) {
            @$query['TTLEnabled'] = $request->TTLEnabled;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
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
            'action' => 'CreateShardingDBInstance',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateShardingDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or clones an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * - Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * - For more information about the specifications of ApsaraDB for MongoDB instances, see [Instance specifications](https://help.aliyun.com/document_detail/57141.html).
     * - To create a standalone instance or a replica set instance, call the [CreateDBInstance](https://help.aliyun.com/document_detail/61763.html) operation.
     *
     * @param request - CreateShardingDBInstanceRequest
     *
     * @returns CreateShardingDBInstanceResponse
     *
     * @param CreateShardingDBInstanceRequest $request
     *
     * @return CreateShardingDBInstanceResponse
     */
    public function createShardingDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createShardingDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes a MongoDB backup set.
     *
     * @remarks
     * Only manual backups can be deleted.
     * Only MongoDB instances with cloud disks are supported.
     * Before calling this operation, you must call the DescribeBackups operation to obtain the list of backup sets and use the returned BackupId (backup set ID) as the input parameter for this operation. The BackupId returned by the CreateBackup operation is a backup task ID and cannot be used in this operation.
     *
     * @param request - DeleteBackupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteBackupResponse
     *
     * @param DeleteBackupRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteBackupResponse
     */
    public function deleteBackupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DeleteBackup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteBackupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a MongoDB backup set.
     *
     * @remarks
     * Only manual backups can be deleted.
     * Only MongoDB instances with cloud disks are supported.
     * Before calling this operation, you must call the DescribeBackups operation to obtain the list of backup sets and use the returned BackupId (backup set ID) as the input parameter for this operation. The BackupId returned by the CreateBackup operation is a backup task ID and cannot be used in this operation.
     *
     * @param request - DeleteBackupRequest
     *
     * @returns DeleteBackupResponse
     *
     * @param DeleteBackupRequest $request
     *
     * @return DeleteBackupResponse
     */
    public function deleteBackup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteBackupWithOptions($request, $runtime);
    }

    /**
     * Releases a MongoDB instance.
     *
     * @remarks
     * When you invoke this operation, the instance must meet the following conditions:
     * - The instance status is Running.
     * - The billing method of the instance is pay-as-you-go.
     * > After the instance is released, its data cannot be recovered. Proceed with caution.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DeleteDBInstance',
            'version' => '2015-12-01',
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
     * Releases a MongoDB instance.
     *
     * @remarks
     * When you invoke this operation, the instance must meet the following conditions:
     * - The instance status is Running.
     * - The billing method of the instance is pay-as-you-go.
     * > After the instance is released, its data cannot be recovered. Proceed with caution.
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
     * Deletes a global IP address whitelist template.
     *
     * @param request - DeleteGlobalSecurityIPGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGlobalSecurityIPGroupResponse
     *
     * @param DeleteGlobalSecurityIPGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteGlobalSecurityIPGroupResponse
     */
    public function deleteGlobalSecurityIPGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->globalIgName) {
            @$query['GlobalIgName'] = $request->globalIgName;
        }

        if (null !== $request->globalSecurityGroupId) {
            @$query['GlobalSecurityGroupId'] = $request->globalSecurityGroupId;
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

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGlobalSecurityIPGroup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGlobalSecurityIPGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a global IP address whitelist template.
     *
     * @param request - DeleteGlobalSecurityIPGroupRequest
     *
     * @returns DeleteGlobalSecurityIPGroupResponse
     *
     * @param DeleteGlobalSecurityIPGroupRequest $request
     *
     * @return DeleteGlobalSecurityIPGroupResponse
     */
    public function deleteGlobalSecurityIPGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGlobalSecurityIPGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes a shard or Mongos node from a MongoDB sharded cluster instance.
     *
     * @remarks
     * When you invoke this operation, the instance must meet the following conditions:
     * - The instance status is Running.
     * - The instance is a sharded cluster instance.
     * - The billing method of the instance is pay-as-you-go.
     * - The number of shard or Mongos nodes in the instance must be greater than 2.
     *
     * @param request - DeleteNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNodeResponse
     *
     * @param DeleteNodeRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteNodeResponse
     */
    public function deleteNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DeleteNode',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a shard or Mongos node from a MongoDB sharded cluster instance.
     *
     * @remarks
     * When you invoke this operation, the instance must meet the following conditions:
     * - The instance status is Running.
     * - The instance is a sharded cluster instance.
     * - The billing method of the instance is pay-as-you-go.
     * - The number of shard or Mongos nodes in the instance must be greater than 2.
     *
     * @param request - DeleteNodeRequest
     *
     * @returns DeleteNodeResponse
     *
     * @param DeleteNodeRequest $request
     *
     * @return DeleteNodeResponse
     */
    public function deleteNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNodeWithOptions($request, $runtime);
    }

    /**
     * Queries the defined roles, including role names and definition databases, on a specified ApsaraDB for MongoDB instance. This serves as a data source for role selection when creating accounts or modifying account permissions.
     *
     * @param request - DescribeAccountRolesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAccountRolesResponse
     *
     * @param DescribeAccountRolesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeAccountRolesResponse
     */
    public function describeAccountRolesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAccountRoles',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAccountRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the defined roles, including role names and definition databases, on a specified ApsaraDB for MongoDB instance. This serves as a data source for role selection when creating accounts or modifying account permissions.
     *
     * @param request - DescribeAccountRolesRequest
     *
     * @returns DescribeAccountRolesResponse
     *
     * @param DescribeAccountRolesRequest $request
     *
     * @return DescribeAccountRolesResponse
     */
    public function describeAccountRoles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAccountRolesWithOptions($request, $runtime);
    }

    /**
     * Queries the accounts of a specified ApsaraDB for MongoDB instance, including the account name, account status, description, account type, associated database, and assigned role permissions.
     *
     * @remarks
     * - Accounts use an architecture where information is not stored in a central database, and account information is read from the instance in real time. External accounts (not stored in the central database) are returned through direct connection queries to the instance and displayed in the same way as internal accounts. The response includes the system account `root`.
     * - If `DBName` is specified, only the accounts under this database are returned (filtered by the database to which the account belongs).
     *
     * @param request - DescribeAccountsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAccountsResponse
     *
     * @param DescribeAccountsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeAccountsResponse
     */
    public function describeAccountsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeAccounts',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAccountsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the accounts of a specified ApsaraDB for MongoDB instance, including the account name, account status, description, account type, associated database, and assigned role permissions.
     *
     * @remarks
     * - Accounts use an architecture where information is not stored in a central database, and account information is read from the instance in real time. External accounts (not stored in the central database) are returned through direct connection queries to the instance and displayed in the same way as internal accounts. The response includes the system account `root`.
     * - If `DBName` is specified, only the accounts under this database are returned (filtered by the database to which the account belongs).
     *
     * @param request - DescribeAccountsRequest
     *
     * @returns DescribeAccountsResponse
     *
     * @param DescribeAccountsRequest $request
     *
     * @return DescribeAccountsResponse
     */
    public function describeAccounts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAccountsWithOptions($request, $runtime);
    }

    /**
     * Queries the O&M task configuration of a MongoDB instance.
     *
     * @param request - DescribeActiveOperationMaintenanceConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationMaintenanceConfigResponse
     *
     * @param DescribeActiveOperationMaintenanceConfigRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return DescribeActiveOperationMaintenanceConfigResponse
     */
    public function describeActiveOperationMaintenanceConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeActiveOperationMaintenanceConfig',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationMaintenanceConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the O&M task configuration of a MongoDB instance.
     *
     * @param request - DescribeActiveOperationMaintenanceConfigRequest
     *
     * @returns DescribeActiveOperationMaintenanceConfigResponse
     *
     * @param DescribeActiveOperationMaintenanceConfigRequest $request
     *
     * @return DescribeActiveOperationMaintenanceConfigResponse
     */
    public function describeActiveOperationMaintenanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationMaintenanceConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the details of O&M tasks.
     *
     * @param request - DescribeActiveOperationTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationTaskResponse
     *
     * @param DescribeActiveOperationTaskRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeActiveOperationTaskResponse
     */
    public function describeActiveOperationTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isHistory) {
            @$query['IsHistory'] = $request->isHistory;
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

        if (null !== $request->productId) {
            @$query['ProductId'] = $request->productId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveOperationTask',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of O&M tasks.
     *
     * @param request - DescribeActiveOperationTaskRequest
     *
     * @returns DescribeActiveOperationTaskResponse
     *
     * @param DescribeActiveOperationTaskRequest $request
     *
     * @return DescribeActiveOperationTaskResponse
     */
    public function describeActiveOperationTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the number of operation and maintenance tasks on an ApsaraDB for MongoDB instance.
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
        $query = [];
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'DescribeActiveOperationTaskCount',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTaskCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of operation and maintenance tasks on an ApsaraDB for MongoDB instance.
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
     * Queries the types and number of O&M tasks for a MongoDB instance.
     *
     * @param request - DescribeActiveOperationTaskRegionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationTaskRegionResponse
     *
     * @param DescribeActiveOperationTaskRegionRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeActiveOperationTaskRegionResponse
     */
    public function describeActiveOperationTaskRegionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isHistory) {
            @$query['IsHistory'] = $request->isHistory;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveOperationTaskRegion',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTaskRegionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the types and number of O&M tasks for a MongoDB instance.
     *
     * @param request - DescribeActiveOperationTaskRegionRequest
     *
     * @returns DescribeActiveOperationTaskRegionResponse
     *
     * @param DescribeActiveOperationTaskRegionRequest $request
     *
     * @return DescribeActiveOperationTaskRegionResponse
     */
    public function describeActiveOperationTaskRegion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationTaskRegionWithOptions($request, $runtime);
    }

    /**
     * Queries the types of Operation and Maintenance tasks and the number of tasks of each type for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * This operation is no longer updated and will be unavailable.
     *
     * @param request - DescribeActiveOperationTaskTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveOperationTaskTypeResponse
     *
     * @param DescribeActiveOperationTaskTypeRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeActiveOperationTaskTypeResponse
     */
    public function describeActiveOperationTaskTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isHistory) {
            @$query['IsHistory'] = $request->isHistory;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'DescribeActiveOperationTaskType',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTaskTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the types of Operation and Maintenance tasks and the number of tasks of each type for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * This operation is no longer updated and will be unavailable.
     *
     * @param request - DescribeActiveOperationTaskTypeRequest
     *
     * @returns DescribeActiveOperationTaskTypeResponse
     *
     * @param DescribeActiveOperationTaskTypeRequest $request
     *
     * @return DescribeActiveOperationTaskTypeResponse
     */
    public function describeActiveOperationTaskType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveOperationTaskTypeWithOptions($request, $runtime);
    }

    /**
     * Queries the details of scheduled O&M tasks for MongoDB instances.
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
        $query = [];
        if (null !== $request->allowCancel) {
            @$query['AllowCancel'] = $request->allowCancel;
        }

        if (null !== $request->allowChange) {
            @$query['AllowChange'] = $request->allowChange;
        }

        if (null !== $request->changeLevel) {
            @$query['ChangeLevel'] = $request->changeLevel;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->insName) {
            @$query['InsName'] = $request->insName;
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

        if (null !== $request->productId) {
            @$query['ProductId'] = $request->productId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveOperationTasks',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveOperationTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of scheduled O&M tasks for MongoDB instances.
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
     * Queries advanced backup policies.
     *
     * @remarks
     * Queries advanced backup policies. This operation is supported only for cloud disk replica set and cloud disk sharded cluster instances.
     *
     * @param request - DescribeAdvancedBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAdvancedBackupPolicyResponse
     *
     * @param DescribeAdvancedBackupPolicyRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeAdvancedBackupPolicyResponse
     */
    public function describeAdvancedBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAdvancedBackupPolicy',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAdvancedBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries advanced backup policies.
     *
     * @remarks
     * Queries advanced backup policies. This operation is supported only for cloud disk replica set and cloud disk sharded cluster instances.
     *
     * @param request - DescribeAdvancedBackupPolicyRequest
     *
     * @returns DescribeAdvancedBackupPolicyResponse
     *
     * @param DescribeAdvancedBackupPolicyRequest $request
     *
     * @return DescribeAdvancedBackupPolicyResponse
     */
    public function describeAdvancedBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAdvancedBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries whether advanced backup is enabled.
     *
     * @remarks
     * Queries whether advanced backup is enabled. This operation supports only cloud disk replica set instances and cloud disk sharded cluster instances.
     *
     * @param request - DescribeAdvancedBackupStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAdvancedBackupStatusResponse
     *
     * @param DescribeAdvancedBackupStatusRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeAdvancedBackupStatusResponse
     */
    public function describeAdvancedBackupStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAdvancedBackupStatus',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAdvancedBackupStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether advanced backup is enabled.
     *
     * @remarks
     * Queries whether advanced backup is enabled. This operation supports only cloud disk replica set instances and cloud disk sharded cluster instances.
     *
     * @param request - DescribeAdvancedBackupStatusRequest
     *
     * @returns DescribeAdvancedBackupStatusResponse
     *
     * @param DescribeAdvancedBackupStatusRequest $request
     *
     * @return DescribeAdvancedBackupStatusResponse
     */
    public function describeAdvancedBackupStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAdvancedBackupStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the audit log types collected for a MongoDB instance.
     *
     * @remarks
     * - The instance must be in the running state when you call this operation.
     * - This operation is applicable only to **general-purpose local-disk** and **dedicated local-disk** instances.
     * - You can call this operation up to 30 times per minute. To call this operation at a higher frequency, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeAuditLogFilterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAuditLogFilterResponse
     *
     * @param DescribeAuditLogFilterRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeAuditLogFilterResponse
     */
    public function describeAuditLogFilterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roleType) {
            @$query['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAuditLogFilter',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAuditLogFilterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the audit log types collected for a MongoDB instance.
     *
     * @remarks
     * - The instance must be in the running state when you call this operation.
     * - This operation is applicable only to **general-purpose local-disk** and **dedicated local-disk** instances.
     * - You can call this operation up to 30 times per minute. To call this operation at a higher frequency, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeAuditLogFilterRequest
     *
     * @returns DescribeAuditLogFilterResponse
     *
     * @param DescribeAuditLogFilterRequest $request
     *
     * @return DescribeAuditLogFilterResponse
     */
    public function describeAuditLogFilter($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAuditLogFilterWithOptions($request, $runtime);
    }

    /**
     * Checks whether audit logging is enabled for a MongoDB instance.
     *
     * @remarks
     * - The instance must be in the running state.
     * - This operation is available only for **General-purpose Local Disk Edition** and **Dedicated Local Disk Edition** instances.
     * - You can call this operation up to 30 times per minute. Calls that exceed this limit are throttled. To make frequent calls, use Log Service. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeAuditPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAuditPolicyResponse
     *
     * @param DescribeAuditPolicyRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeAuditPolicyResponse
     */
    public function describeAuditPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeAuditPolicy',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAuditPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether audit logging is enabled for a MongoDB instance.
     *
     * @remarks
     * - The instance must be in the running state.
     * - This operation is available only for **General-purpose Local Disk Edition** and **Dedicated Local Disk Edition** instances.
     * - You can call this operation up to 30 times per minute. Calls that exceed this limit are throttled. To make frequent calls, use Log Service. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeAuditPolicyRequest
     *
     * @returns DescribeAuditPolicyResponse
     *
     * @param DescribeAuditPolicyRequest $request
     *
     * @return DescribeAuditPolicyResponse
     */
    public function describeAuditPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAuditPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the audit logs of a MongoDB instance.
     *
     * @remarks
     * - The audit log feature must be enabled for the instance before you call this operation. Otherwise, the returned audit log content is empty.
     * - This operation applies to instances of the **General-purpose local disk** and **Dedicated local disk** specification types.
     * - This operation can be called up to 30 times per minute. Calls that exceed this limit are throttled. Do not call this operation at a high frequency. If high-frequency calls are required, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeAuditRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAuditRecordsResponse
     *
     * @param DescribeAuditRecordsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeAuditRecordsResponse
     */
    public function describeAuditRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->database) {
            @$query['Database'] = $request->database;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->form) {
            @$query['Form'] = $request->form;
        }

        if (null !== $request->logicalOperator) {
            @$query['LogicalOperator'] = $request->logicalOperator;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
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

        if (null !== $request->queryKeywords) {
            @$query['QueryKeywords'] = $request->queryKeywords;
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

        if (null !== $request->user) {
            @$query['User'] = $request->user;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAuditRecords',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAuditRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the audit logs of a MongoDB instance.
     *
     * @remarks
     * - The audit log feature must be enabled for the instance before you call this operation. Otherwise, the returned audit log content is empty.
     * - This operation applies to instances of the **General-purpose local disk** and **Dedicated local disk** specification types.
     * - This operation can be called up to 30 times per minute. Calls that exceed this limit are throttled. Do not call this operation at a high frequency. If high-frequency calls are required, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeAuditRecordsRequest
     *
     * @returns DescribeAuditRecordsResponse
     *
     * @param DescribeAuditRecordsRequest $request
     *
     * @return DescribeAuditRecordsResponse
     */
    public function describeAuditRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAuditRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the zones supported by MongoDB instances.
     *
     * @remarks
     * Queries the list of supported MongoDB zones based on the specified purchasing conditions. The region ID is required in the purchasing conditions.
     *
     * @param request - DescribeAvailabilityZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAvailabilityZonesResponse
     *
     * @param DescribeAvailabilityZonesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeAvailabilityZonesResponse
     */
    public function describeAvailabilityZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->acceptLanguage) {
            @$query['AcceptLanguage'] = $request->acceptLanguage;
        }

        if (null !== $request->DBInstanceClass) {
            @$query['DBInstanceClass'] = $request->DBInstanceClass;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->excludeSecondaryZoneId) {
            @$query['ExcludeSecondaryZoneId'] = $request->excludeSecondaryZoneId;
        }

        if (null !== $request->excludeZoneId) {
            @$query['ExcludeZoneId'] = $request->excludeZoneId;
        }

        if (null !== $request->instanceChargeType) {
            @$query['InstanceChargeType'] = $request->instanceChargeType;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->mongoType) {
            @$query['MongoType'] = $request->mongoType;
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

        if (null !== $request->replicationFactor) {
            @$query['ReplicationFactor'] = $request->replicationFactor;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->storageSupport) {
            @$query['StorageSupport'] = $request->storageSupport;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAvailabilityZones',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAvailabilityZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zones supported by MongoDB instances.
     *
     * @remarks
     * Queries the list of supported MongoDB zones based on the specified purchasing conditions. The region ID is required in the purchasing conditions.
     *
     * @param request - DescribeAvailabilityZonesRequest
     *
     * @returns DescribeAvailabilityZonesResponse
     *
     * @param DescribeAvailabilityZonesRequest $request
     *
     * @return DescribeAvailabilityZonesResponse
     */
    public function describeAvailabilityZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAvailabilityZonesWithOptions($request, $runtime);
    }

    /**
     * Queries the engine versions to which an ApsaraDB for MongoDB instance can be upgraded.
     *
     * @param request - DescribeAvailableEngineVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAvailableEngineVersionResponse
     *
     * @param DescribeAvailableEngineVersionRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeAvailableEngineVersionResponse
     */
    public function describeAvailableEngineVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeAvailableEngineVersion',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAvailableEngineVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the engine versions to which an ApsaraDB for MongoDB instance can be upgraded.
     *
     * @param request - DescribeAvailableEngineVersionRequest
     *
     * @returns DescribeAvailableEngineVersionResponse
     *
     * @param DescribeAvailableEngineVersionRequest $request
     *
     * @return DescribeAvailableEngineVersionResponse
     */
    public function describeAvailableEngineVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAvailableEngineVersionWithOptions($request, $runtime);
    }

    /**
     * Queries the list of instance types available for sale in a specified zone, which reflects product sales constraints rather than real-time inventory.
     *
     * @remarks
     * This operation returns product sales constraint information, which includes the allowed values for engines, instance types, and storage types in a specified region or zone. This information does not reflect real-time inventory availability and should not be used to determine whether resources are available. To evaluate whether a specific instance type has available inventory in a zone and whether an instance can be created, call the [EvaluateResource](https://www.alibabacloud.com/help/en/mongodb/developer-reference/api-dds-2015-12-01-evaluateresource) operation.
     *
     * @param request - DescribeAvailableResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAvailableResourceResponse
     *
     * @param DescribeAvailableResourceRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeAvailableResourceResponse
     */
    public function describeAvailableResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceClass) {
            @$query['DBInstanceClass'] = $request->DBInstanceClass;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->instanceChargeType) {
            @$query['InstanceChargeType'] = $request->instanceChargeType;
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

        if (null !== $request->replicationFactor) {
            @$query['ReplicationFactor'] = $request->replicationFactor;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAvailableResource',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAvailableResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of instance types available for sale in a specified zone, which reflects product sales constraints rather than real-time inventory.
     *
     * @remarks
     * This operation returns product sales constraint information, which includes the allowed values for engines, instance types, and storage types in a specified region or zone. This information does not reflect real-time inventory availability and should not be used to determine whether resources are available. To evaluate whether a specific instance type has available inventory in a zone and whether an instance can be created, call the [EvaluateResource](https://www.alibabacloud.com/help/en/mongodb/developer-reference/api-dds-2015-12-01-evaluateresource) operation.
     *
     * @param request - DescribeAvailableResourceRequest
     *
     * @returns DescribeAvailableResourceResponse
     *
     * @param DescribeAvailableResourceRequest $request
     *
     * @return DescribeAvailableResourceResponse
     */
    public function describeAvailableResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAvailableResourceWithOptions($request, $runtime);
    }

    /**
     * Queries the databases at a specified time or the databases in a specified backup set before you restore a database for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * You can call the [CreateDBInstance](https://help.aliyun.com/document_detail/61763.html) operation to restore a database for an ApsaraDB for MongoDB instance. For more information, see [Restore one database of an ApsaraDB for MongoDB instance](https://help.aliyun.com/document_detail/112274.html).
     * Before you call this operation, make sure that the instance meets the following requirements:
     * - The instance was created after March 26, 2019.
     * - The instance is located in the China (Qingdao), China (Beijing), China (Zhangjiakou), China (Hohhot), China (Hangzhou), China (Shanghai), China (Shenzhen), or Singapore region. Other regions are not supported.
     * - The instance is a replica set instance.
     * - The instance runs MongoDB 3.4, MongoDB 4.0, or MongoDB 4.2. In addition, the instance uses local disks to store data.
     * - The storage engine of the instance is WiredTiger.
     *
     * @param request - DescribeBackupDBsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupDBsResponse
     *
     * @param DescribeBackupDBsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeBackupDBsResponse
     */
    public function describeBackupDBsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->restoreTime) {
            @$query['RestoreTime'] = $request->restoreTime;
        }

        if (null !== $request->sourceDBInstance) {
            @$query['SourceDBInstance'] = $request->sourceDBInstance;
        }

        if (null !== $request->sourceDBInstance) {
            @$query['SourceDBInstance'] = $request->sourceDBInstance;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupDBs',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupDBsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the databases at a specified time or the databases in a specified backup set before you restore a database for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * You can call the [CreateDBInstance](https://help.aliyun.com/document_detail/61763.html) operation to restore a database for an ApsaraDB for MongoDB instance. For more information, see [Restore one database of an ApsaraDB for MongoDB instance](https://help.aliyun.com/document_detail/112274.html).
     * Before you call this operation, make sure that the instance meets the following requirements:
     * - The instance was created after March 26, 2019.
     * - The instance is located in the China (Qingdao), China (Beijing), China (Zhangjiakou), China (Hohhot), China (Hangzhou), China (Shanghai), China (Shenzhen), or Singapore region. Other regions are not supported.
     * - The instance is a replica set instance.
     * - The instance runs MongoDB 3.4, MongoDB 4.0, or MongoDB 4.2. In addition, the instance uses local disks to store data.
     * - The storage engine of the instance is WiredTiger.
     *
     * @param request - DescribeBackupDBsRequest
     *
     * @returns DescribeBackupDBsResponse
     *
     * @param DescribeBackupDBsRequest $request
     *
     * @return DescribeBackupDBsResponse
     */
    public function describeBackupDBs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupDBsWithOptions($request, $runtime);
    }

    /**
     * Queries the backup policy of a MongoDB instance.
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupPolicy',
            'version' => '2015-12-01',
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
     * Queries the backup policy of a MongoDB instance.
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
     * Queries the backup usage for a MongoDB replica set or sharded cluster instance that uses cloud disks.
     *
     * @remarks
     * Backup usage for a sharded cluster is billed on a per-shard basis. You can use this operation to query the backup usage for a single shard.
     *
     * @param request - DescribeBackupStorageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupStorageResponse
     *
     * @param DescribeBackupStorageRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeBackupStorageResponse
     */
    public function describeBackupStorageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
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
            'action' => 'DescribeBackupStorage',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupStorageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the backup usage for a MongoDB replica set or sharded cluster instance that uses cloud disks.
     *
     * @remarks
     * Backup usage for a sharded cluster is billed on a per-shard basis. You can use this operation to query the backup usage for a single shard.
     *
     * @param request - DescribeBackupStorageRequest
     *
     * @returns DescribeBackupStorageResponse
     *
     * @param DescribeBackupStorageRequest $request
     *
     * @return DescribeBackupStorageResponse
     */
    public function describeBackupStorage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupStorageWithOptions($request, $runtime);
    }

    /**
     * Queries the ongoing backup tasks of ApsaraDB for MongoDB replica set or sharded cluster instances with cloud disks.
     *
     * @param request - DescribeBackupTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupTasksResponse
     *
     * @param DescribeBackupTasksRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeBackupTasksResponse
     */
    public function describeBackupTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupJobId) {
            @$query['BackupJobId'] = $request->backupJobId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackupTasks',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the ongoing backup tasks of ApsaraDB for MongoDB replica set or sharded cluster instances with cloud disks.
     *
     * @param request - DescribeBackupTasksRequest
     *
     * @returns DescribeBackupTasksResponse
     *
     * @param DescribeBackupTasksRequest $request
     *
     * @return DescribeBackupTasksResponse
     */
    public function describeBackupTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the backup list of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeBackupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBackupsResponse
     *
     * @param DescribeBackupsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeBackupsResponse
     */
    public function describeBackupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->backupJobId) {
            @$query['BackupJobId'] = $request->backupJobId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBackups',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBackupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the backup list of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeBackupsRequest
     *
     * @returns DescribeBackupsResponse
     *
     * @param DescribeBackupsRequest $request
     *
     * @return DescribeBackupsResponse
     */
    public function describeBackups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBackupsWithOptions($request, $runtime);
    }

    /**
     * Queries the log backup files of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeBinlogFilesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBinlogFilesResponse
     *
     * @param DescribeBinlogFilesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeBinlogFilesResponse
     */
    public function describeBinlogFilesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->binlogId) {
            @$query['BinlogId'] = $request->binlogId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBinlogFiles',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBinlogFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the log backup files of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeBinlogFilesRequest
     *
     * @returns DescribeBinlogFilesResponse
     *
     * @param DescribeBinlogFilesRequest $request
     *
     * @return DescribeBinlogFilesResponse
     */
    public function describeBinlogFiles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBinlogFilesWithOptions($request, $runtime);
    }

    /**
     * Queries the cluster backup sets of an ApsaraDB for MongoDB sharded cluster instance that uses cloud disks.
     *
     * @remarks
     * For sharded cluster instances with cloud disks created before October 19, 2023, you must call the [TransferClusterBackup](https://help.aliyun.com/document_detail/2587931.html) operation to convert shard backups to cluster backups before calling this operation.
     * For sharded cluster instances with cloud disks created on or after October 19, 2023, cluster backups are used by default.
     *
     * @param request - DescribeClusterBackupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClusterBackupsResponse
     *
     * @param DescribeClusterBackupsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeClusterBackupsResponse
     */
    public function describeClusterBackupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->backupJobId) {
            @$query['BackupJobId'] = $request->backupJobId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->isOnlyGetClusterBackUp) {
            @$query['IsOnlyGetClusterBackUp'] = $request->isOnlyGetClusterBackUp;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeClusterBackups',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClusterBackupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cluster backup sets of an ApsaraDB for MongoDB sharded cluster instance that uses cloud disks.
     *
     * @remarks
     * For sharded cluster instances with cloud disks created before October 19, 2023, you must call the [TransferClusterBackup](https://help.aliyun.com/document_detail/2587931.html) operation to convert shard backups to cluster backups before calling this operation.
     * For sharded cluster instances with cloud disks created on or after October 19, 2023, cluster backups are used by default.
     *
     * @param request - DescribeClusterBackupsRequest
     *
     * @returns DescribeClusterBackupsResponse
     *
     * @param DescribeClusterBackupsRequest $request
     *
     * @return DescribeClusterBackupsResponse
     */
    public function describeClusterBackups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClusterBackupsWithOptions($request, $runtime);
    }

    /**
     * Queries the restorable time ranges for ApsaraDB for MongoDB sharded cluster instances that use cloud disks.
     *
     * @remarks
     * - The MongoDB instance must be a sharded cluster instance running major engine version 4.4 or later and using ESSD cloud disks.
     * - Only instances created before October 19, 2023, need to call the TransferClusterBackup operation to switch to cluster backup mode. Instances that have already switched to cluster backup mode, or MongoDB sharded cluster instances with cloud disks created on or after October 19, 2023, can directly call this operation.
     *
     * @param request - DescribeClusterRecoverTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClusterRecoverTimeResponse
     *
     * @param DescribeClusterRecoverTimeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeClusterRecoverTimeResponse
     */
    public function describeClusterRecoverTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->onlyDbTableRecovery) {
            @$query['OnlyDbTableRecovery'] = $request->onlyDbTableRecovery;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeClusterRecoverTime',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClusterRecoverTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the restorable time ranges for ApsaraDB for MongoDB sharded cluster instances that use cloud disks.
     *
     * @remarks
     * - The MongoDB instance must be a sharded cluster instance running major engine version 4.4 or later and using ESSD cloud disks.
     * - Only instances created before October 19, 2023, need to call the TransferClusterBackup operation to switch to cluster backup mode. Instances that have already switched to cluster backup mode, or MongoDB sharded cluster instances with cloud disks created on or after October 19, 2023, can directly call this operation.
     *
     * @param request - DescribeClusterRecoverTimeRequest
     *
     * @returns DescribeClusterRecoverTimeResponse
     *
     * @param DescribeClusterRecoverTimeRequest $request
     *
     * @return DescribeClusterRecoverTimeResponse
     */
    public function describeClusterRecoverTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClusterRecoverTimeWithOptions($request, $runtime);
    }

    /**
     * Queries the information of ApsaraDB for MongoDB instances.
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->isDelete) {
            @$query['IsDelete'] = $request->isDelete;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceAttribute',
            'version' => '2015-12-01',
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
     * Queries the information of ApsaraDB for MongoDB instances.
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
     * Queries the details of a specific key for a MongoDB instance.
     *
     * @remarks
     * When you invoke the DescribeDBInstanceEncryptionKey operation, transparent data encryption (TDE) must be enabled for the instance by using Bring Your Own Key (BYOK). You can invoke [ModifyDBInstanceTDE](https://help.aliyun.com/document_detail/131267.html) to enable TDE.
     *
     * @param request - DescribeDBInstanceEncryptionKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceEncryptionKeyResponse
     *
     * @param DescribeDBInstanceEncryptionKeyRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeDBInstanceEncryptionKeyResponse
     */
    public function describeDBInstanceEncryptionKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->encryptionKey) {
            @$query['EncryptionKey'] = $request->encryptionKey;
        }

        if (null !== $request->encryptionType) {
            @$query['EncryptionType'] = $request->encryptionType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeDBInstanceEncryptionKey',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceEncryptionKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specific key for a MongoDB instance.
     *
     * @remarks
     * When you invoke the DescribeDBInstanceEncryptionKey operation, transparent data encryption (TDE) must be enabled for the instance by using Bring Your Own Key (BYOK). You can invoke [ModifyDBInstanceTDE](https://help.aliyun.com/document_detail/131267.html) to enable TDE.
     *
     * @param request - DescribeDBInstanceEncryptionKeyRequest
     *
     * @returns DescribeDBInstanceEncryptionKeyResponse
     *
     * @param DescribeDBInstanceEncryptionKeyRequest $request
     *
     * @return DescribeDBInstanceEncryptionKeyResponse
     */
    public function describeDBInstanceEncryptionKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceEncryptionKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the collection frequency of monitoring data for an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeDBInstanceMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceMonitorResponse
     *
     * @param DescribeDBInstanceMonitorRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeDBInstanceMonitorResponse
     */
    public function describeDBInstanceMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeDBInstanceMonitor',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the collection frequency of monitoring data for an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeDBInstanceMonitorRequest
     *
     * @returns DescribeDBInstanceMonitorResponse
     *
     * @param DescribeDBInstanceMonitorRequest $request
     *
     * @return DescribeDBInstanceMonitorResponse
     */
    public function describeDBInstanceMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceMonitorWithOptions($request, $runtime);
    }

    /**
     * Queries the performance data of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeDBInstancePerformanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstancePerformanceResponse
     *
     * @param DescribeDBInstancePerformanceRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeDBInstancePerformanceResponse
     */
    public function describeDBInstancePerformanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->replicaSetRole) {
            @$query['ReplicaSetRole'] = $request->replicaSetRole;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        if (null !== $request->searchId) {
            @$query['SearchId'] = $request->searchId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstancePerformance',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstancePerformanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the performance data of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeDBInstancePerformanceRequest
     *
     * @returns DescribeDBInstancePerformanceResponse
     *
     * @param DescribeDBInstancePerformanceRequest $request
     *
     * @return DescribeDBInstancePerformanceResponse
     */
    public function describeDBInstancePerformance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstancePerformanceWithOptions($request, $runtime);
    }

    /**
     * Query SSL configuration details for a MongoDB instance.
     *
     * @remarks
     * To use this operation, the instance must meet the following requirements:
     * - The instance status is Running.
     * - The instance is a replica set instance or a sharded cluster instance.
     *   - The replica set instance must be version 3.4 or later.
     *   - The sharded cluster instance must use Enhanced SSDs (ESSDs).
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeDBInstanceSSL',
            'version' => '2015-12-01',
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
     * Query SSL configuration details for a MongoDB instance.
     *
     * @remarks
     * To use this operation, the instance must meet the following requirements:
     * - The instance status is Running.
     * - The instance is a replica set instance or a sharded cluster instance.
     *   - The replica set instance must be version 3.4 or later.
     *   - The sharded cluster instance must use Enhanced SSDs (ESSDs).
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
     * Gets instance type details.
     *
     * @param request - DescribeDBInstanceSpecInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceSpecInfoResponse
     *
     * @param DescribeDBInstanceSpecInfoRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDBInstanceSpecInfoResponse
     */
    public function describeDBInstanceSpecInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceClass) {
            @$query['InstanceClass'] = $request->instanceClass;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDBInstanceSpecInfo',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceSpecInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Gets instance type details.
     *
     * @param request - DescribeDBInstanceSpecInfoRequest
     *
     * @returns DescribeDBInstanceSpecInfoResponse
     *
     * @param DescribeDBInstanceSpecInfoRequest $request
     *
     * @return DescribeDBInstanceSpecInfoResponse
     */
    public function describeDBInstanceSpecInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceSpecInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the primary/secondary switchover logs of an instance.
     *
     * @remarks
     * When you call this operation, the instance must meet the following conditions:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The instance uses local physical disks.
     *
     * @param request - DescribeDBInstanceSwitchLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceSwitchLogResponse
     *
     * @param DescribeDBInstanceSwitchLogRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDBInstanceSwitchLogResponse
     */
    public function describeDBInstanceSwitchLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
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
            'action' => 'DescribeDBInstanceSwitchLog',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceSwitchLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the primary/secondary switchover logs of an instance.
     *
     * @remarks
     * When you call this operation, the instance must meet the following conditions:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The instance uses local physical disks.
     *
     * @param request - DescribeDBInstanceSwitchLogRequest
     *
     * @returns DescribeDBInstanceSwitchLogResponse
     *
     * @param DescribeDBInstanceSwitchLogRequest $request
     *
     * @return DescribeDBInstanceSwitchLogResponse
     */
    public function describeDBInstanceSwitchLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceSwitchLogWithOptions($request, $runtime);
    }

    /**
     * Queries whether Transparent Data Encryption (TDE) is enabled for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * > For more information about this feature, see [Settings for transparent data encryption TDE](https://help.aliyun.com/document_detail/131048.html).
     * When you invoke this operation, the instance must meet the following conditions:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The storage DPI engine of the instance is WiredTiger.
     * - The database DPI engine version of the instance is 4.0 or 4.2. If the database DPI engine version is earlier than the required version, you can invoke the [UpgradeDBInstanceEngineVersion](https://help.aliyun.com/document_detail/67608.html) operation to upgrade the database DPI engine version.
     *
     * @param request - DescribeDBInstanceTDEInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstanceTDEInfoResponse
     *
     * @param DescribeDBInstanceTDEInfoRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeDBInstanceTDEInfoResponse
     */
    public function describeDBInstanceTDEInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeDBInstanceTDEInfo',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstanceTDEInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether Transparent Data Encryption (TDE) is enabled for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * > For more information about this feature, see [Settings for transparent data encryption TDE](https://help.aliyun.com/document_detail/131048.html).
     * When you invoke this operation, the instance must meet the following conditions:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The storage DPI engine of the instance is WiredTiger.
     * - The database DPI engine version of the instance is 4.0 or 4.2. If the database DPI engine version is earlier than the required version, you can invoke the [UpgradeDBInstanceEngineVersion](https://help.aliyun.com/document_detail/67608.html) operation to upgrade the database DPI engine version.
     *
     * @param request - DescribeDBInstanceTDEInfoRequest
     *
     * @returns DescribeDBInstanceTDEInfoResponse
     *
     * @param DescribeDBInstanceTDEInfoRequest $request
     *
     * @return DescribeDBInstanceTDEInfoResponse
     */
    public function describeDBInstanceTDEInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstanceTDEInfoWithOptions($request, $runtime);
    }

    /**
     * Queries a list of ApsaraDB for MongoDB instances.
     *
     * @remarks
     * <props="china">By default, this operation queries a list of replica set instances (including standalone instances). If the **DBInstanceType** request parameter is not specified, the default value is **replicate**. To query a list of sharded cluster instances, set **DBInstanceType** to **sharding**. To query a list of serverless instances, set **DBInstanceType** to **serverless**.
     * <props="intl">By default, this operation queries a list of replica set instances (including standalone instances). If the **DBInstanceType** request parameter is not specified, the default value is **replicate**. To query a list of sharded cluster instances, set **DBInstanceType** to **sharding**.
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
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->connectionDomain) {
            @$query['ConnectionDomain'] = $request->connectionDomain;
        }

        if (null !== $request->DBInstanceClass) {
            @$query['DBInstanceClass'] = $request->DBInstanceClass;
        }

        if (null !== $request->DBInstanceDescription) {
            @$query['DBInstanceDescription'] = $request->DBInstanceDescription;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceStatus) {
            @$query['DBInstanceStatus'] = $request->DBInstanceStatus;
        }

        if (null !== $request->DBInstanceType) {
            @$query['DBInstanceType'] = $request->DBInstanceType;
        }

        if (null !== $request->DBNodeType) {
            @$query['DBNodeType'] = $request->DBNodeType;
        }

        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->expireTime) {
            @$query['ExpireTime'] = $request->expireTime;
        }

        if (null !== $request->expired) {
            @$query['Expired'] = $request->expired;
        }

        if (null !== $request->keyId) {
            @$query['KeyId'] = $request->keyId;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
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

        if (null !== $request->replicationFactor) {
            @$query['ReplicationFactor'] = $request->replicationFactor;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'DescribeDBInstances',
            'version' => '2015-12-01',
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
     * Queries a list of ApsaraDB for MongoDB instances.
     *
     * @remarks
     * <props="china">By default, this operation queries a list of replica set instances (including standalone instances). If the **DBInstanceType** request parameter is not specified, the default value is **replicate**. To query a list of sharded cluster instances, set **DBInstanceType** to **sharding**. To query a list of serverless instances, set **DBInstanceType** to **serverless**.
     * <props="intl">By default, this operation queries a list of replica set instances (including standalone instances). If the **DBInstanceType** request parameter is not specified, the default value is **replicate**. To query a list of sharded cluster instances, set **DBInstanceType** to **sharding**.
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
     * Queries the overview information of one or more ApsaraDB for MongoDB instances.
     *
     * @remarks
     * - If you do not specify the details of an instance, the overview information of all instances in the specified region within the current account is returned.
     * - The response of this operation is not paginated.
     *
     * @param request - DescribeDBInstancesOverviewRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDBInstancesOverviewResponse
     *
     * @param DescribeDBInstancesOverviewRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDBInstancesOverviewResponse
     */
    public function describeDBInstancesOverviewWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->instanceClass) {
            @$query['InstanceClass'] = $request->instanceClass;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->instanceStatus) {
            @$query['InstanceStatus'] = $request->instanceStatus;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->showTags) {
            @$query['ShowTags'] = $request->showTags;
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
            'action' => 'DescribeDBInstancesOverview',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDBInstancesOverviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the overview information of one or more ApsaraDB for MongoDB instances.
     *
     * @remarks
     * - If you do not specify the details of an instance, the overview information of all instances in the specified region within the current account is returned.
     * - The response of this operation is not paginated.
     *
     * @param request - DescribeDBInstancesOverviewRequest
     *
     * @returns DescribeDBInstancesOverviewResponse
     *
     * @param DescribeDBInstancesOverviewRequest $request
     *
     * @return DescribeDBInstancesOverviewResponse
     */
    public function describeDBInstancesOverview($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDBInstancesOverviewWithOptions($request, $runtime);
    }

    /**
     * Queries the names of all existing databases on a specified ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - **Read-only API operation with synchronous responses** (not processed asynchronously).
     * - The data source is a direct connection to the instance (`listDatabases`), and no metadata is persisted. The response includes the system databases `admin`, `local`, and `config`, which are returned as-is without filtering. The control plane uses a short-term cache, so repeated calls within a short period may not return real-time results.
     * - Supports cloud disk and local disk instances.
     * - If the `DBName` (the database to which the account belongs) field in the account creation form is implemented as a drop-down list, this API operation serves as the data source. The `local` database must be filtered out from the drop-down list because the backend prohibits creating accounts in the `local` database, whereas the `admin` database can be retained.
     *
     * @param request - DescribeDatabasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDatabasesResponse
     *
     * @param DescribeDatabasesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeDatabasesResponse
     */
    public function describeDatabasesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDatabases',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDatabasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the names of all existing databases on a specified ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - **Read-only API operation with synchronous responses** (not processed asynchronously).
     * - The data source is a direct connection to the instance (`listDatabases`), and no metadata is persisted. The response includes the system databases `admin`, `local`, and `config`, which are returned as-is without filtering. The control plane uses a short-term cache, so repeated calls within a short period may not return real-time results.
     * - Supports cloud disk and local disk instances.
     * - If the `DBName` (the database to which the account belongs) field in the account creation form is implemented as a drop-down list, this API operation serves as the data source. The `local` database must be filtered out from the drop-down list because the backend prohibits creating accounts in the `local` database, whereas the `admin` database can be retained.
     *
     * @param request - DescribeDatabasesRequest
     *
     * @returns DescribeDatabasesResponse
     *
     * @param DescribeDatabasesRequest $request
     *
     * @return DescribeDatabasesResponse
     */
    public function describeDatabases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDatabasesWithOptions($request, $runtime);
    }

    /**
     * Queries the error logs of a MongoDB instance.
     *
     * @remarks
     * - This operation applies to instances of the **General-purpose Local Disk** and **Dedicated Local Disk** specification types.
     * - This operation is limited to 30 calls per minute. Exceeding this limit triggers throttling. Do not call this operation at a high frequency. For high-frequency access, use Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeErrorLogRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeErrorLogRecordsResponse
     *
     * @param DescribeErrorLogRecordsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeErrorLogRecordsResponse
     */
    public function describeErrorLogRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->logicalOperator) {
            @$query['LogicalOperator'] = $request->logicalOperator;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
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

        if (null !== $request->queryKeywords) {
            @$query['QueryKeywords'] = $request->queryKeywords;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->roleType) {
            @$query['RoleType'] = $request->roleType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeErrorLogRecords',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeErrorLogRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the error logs of a MongoDB instance.
     *
     * @remarks
     * - This operation applies to instances of the **General-purpose Local Disk** and **Dedicated Local Disk** specification types.
     * - This operation is limited to 30 calls per minute. Exceeding this limit triggers throttling. Do not call this operation at a high frequency. For high-frequency access, use Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeErrorLogRecordsRequest
     *
     * @returns DescribeErrorLogRecordsResponse
     *
     * @param DescribeErrorLogRecordsRequest $request
     *
     * @return DescribeErrorLogRecordsResponse
     */
    public function describeErrorLogRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeErrorLogRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the global IP whitelist templates.
     *
     * @param request - DescribeGlobalSecurityIPGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGlobalSecurityIPGroupResponse
     *
     * @param DescribeGlobalSecurityIPGroupRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeGlobalSecurityIPGroupResponse
     */
    public function describeGlobalSecurityIPGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGlobalSecurityIPGroup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGlobalSecurityIPGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the global IP whitelist templates.
     *
     * @param request - DescribeGlobalSecurityIPGroupRequest
     *
     * @returns DescribeGlobalSecurityIPGroupResponse
     *
     * @param DescribeGlobalSecurityIPGroupRequest $request
     *
     * @return DescribeGlobalSecurityIPGroupResponse
     */
    public function describeGlobalSecurityIPGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGlobalSecurityIPGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the mapping between an instance and a global IP address whitelist template.
     *
     * @param request - DescribeGlobalSecurityIPGroupRelationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGlobalSecurityIPGroupRelationResponse
     *
     * @param DescribeGlobalSecurityIPGroupRelationRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeGlobalSecurityIPGroupRelationResponse
     */
    public function describeGlobalSecurityIPGroupRelationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBClusterId) {
            @$query['DBClusterId'] = $request->DBClusterId;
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
            'action' => 'DescribeGlobalSecurityIPGroupRelation',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGlobalSecurityIPGroupRelationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the mapping between an instance and a global IP address whitelist template.
     *
     * @param request - DescribeGlobalSecurityIPGroupRelationRequest
     *
     * @returns DescribeGlobalSecurityIPGroupRelationResponse
     *
     * @param DescribeGlobalSecurityIPGroupRelationRequest $request
     *
     * @return DescribeGlobalSecurityIPGroupRelationResponse
     */
    public function describeGlobalSecurityIPGroupRelation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGlobalSecurityIPGroupRelationWithOptions($request, $runtime);
    }

    /**
     * Queries a list of tasks in the task center.
     *
     * @param request - DescribeHistoryTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHistoryTasksResponse
     *
     * @param DescribeHistoryTasksRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeHistoryTasksResponse
     */
    public function describeHistoryTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fromExecTime) {
            @$query['FromExecTime'] = $request->fromExecTime;
        }

        if (null !== $request->fromStartTime) {
            @$query['FromStartTime'] = $request->fromStartTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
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

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        if (null !== $request->toExecTime) {
            @$query['ToExecTime'] = $request->toExecTime;
        }

        if (null !== $request->toStartTime) {
            @$query['ToStartTime'] = $request->toStartTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHistoryTasks',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHistoryTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of tasks in the task center.
     *
     * @param request - DescribeHistoryTasksRequest
     *
     * @returns DescribeHistoryTasksResponse
     *
     * @param DescribeHistoryTasksRequest $request
     *
     * @return DescribeHistoryTasksResponse
     */
    public function describeHistoryTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHistoryTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the overview of a task in the task center.
     *
     * @param request - DescribeHistoryTasksStatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHistoryTasksStatResponse
     *
     * @param DescribeHistoryTasksStatRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeHistoryTasksStatResponse
     */
    public function describeHistoryTasksStatWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fromExecTime) {
            @$query['FromExecTime'] = $request->fromExecTime;
        }

        if (null !== $request->fromStartTime) {
            @$query['FromStartTime'] = $request->fromStartTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        if (null !== $request->toExecTime) {
            @$query['ToExecTime'] = $request->toExecTime;
        }

        if (null !== $request->toStartTime) {
            @$query['ToStartTime'] = $request->toStartTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHistoryTasksStat',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHistoryTasksStatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the overview of a task in the task center.
     *
     * @param request - DescribeHistoryTasksStatRequest
     *
     * @returns DescribeHistoryTasksStatResponse
     *
     * @param DescribeHistoryTasksStatRequest $request
     *
     * @return DescribeHistoryTasksStatResponse
     */
    public function describeHistoryTasksStat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHistoryTasksStatWithOptions($request, $runtime);
    }

    /**
     * Queries the auto-renewal status of MongoDB instances.
     *
     * @remarks
     * This operation is applicable to subscription instances.
     *
     * @param request - DescribeInstanceAutoRenewalAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInstanceAutoRenewalAttributeResponse
     *
     * @param DescribeInstanceAutoRenewalAttributeRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DescribeInstanceAutoRenewalAttributeResponse
     */
    public function describeInstanceAutoRenewalAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceType) {
            @$query['DBInstanceType'] = $request->DBInstanceType;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeInstanceAutoRenewalAttribute',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInstanceAutoRenewalAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the auto-renewal status of MongoDB instances.
     *
     * @remarks
     * This operation is applicable to subscription instances.
     *
     * @param request - DescribeInstanceAutoRenewalAttributeRequest
     *
     * @returns DescribeInstanceAutoRenewalAttributeResponse
     *
     * @param DescribeInstanceAutoRenewalAttributeRequest $request
     *
     * @return DescribeInstanceAutoRenewalAttributeResponse
     */
    public function describeInstanceAutoRenewalAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInstanceAutoRenewalAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the restorable time of an ApsaraDB for MongoDB replica set instance with cloud disks.
     *
     * @param request - DescribeInstanceRecoverTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInstanceRecoverTimeResponse
     *
     * @param DescribeInstanceRecoverTimeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeInstanceRecoverTimeResponse
     */
    public function describeInstanceRecoverTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->onlyDbTableRecovery) {
            @$query['OnlyDbTableRecovery'] = $request->onlyDbTableRecovery;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeInstanceRecoverTime',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInstanceRecoverTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the restorable time of an ApsaraDB for MongoDB replica set instance with cloud disks.
     *
     * @param request - DescribeInstanceRecoverTimeRequest
     *
     * @returns DescribeInstanceRecoverTimeResponse
     *
     * @param DescribeInstanceRecoverTimeRequest $request
     *
     * @return DescribeInstanceRecoverTimeResponse
     */
    public function describeInstanceRecoverTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInstanceRecoverTimeWithOptions($request, $runtime);
    }

    /**
     * Queries the release notes of minor versions for a MongoDB instance.
     *
     * @param request - DescribeKernelReleaseNotesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeKernelReleaseNotesResponse
     *
     * @param DescribeKernelReleaseNotesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeKernelReleaseNotesResponse
     */
    public function describeKernelReleaseNotesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->kernelVersion) {
            @$query['KernelVersion'] = $request->kernelVersion;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeKernelReleaseNotes',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeKernelReleaseNotesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the release notes of minor versions for a MongoDB instance.
     *
     * @param request - DescribeKernelReleaseNotesRequest
     *
     * @returns DescribeKernelReleaseNotesResponse
     *
     * @param DescribeKernelReleaseNotesRequest $request
     *
     * @return DescribeKernelReleaseNotesResponse
     */
    public function describeKernelReleaseNotes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeKernelReleaseNotesWithOptions($request, $runtime);
    }

    /**
     * Queries Key Management Service (KMS) keys that are available for disk encryption.
     *
     * @remarks
     * Queried keys are available only for disk encryption.
     *
     * @param request - DescribeKmsKeysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeKmsKeysResponse
     *
     * @param DescribeKmsKeysRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeKmsKeysResponse
     */
    public function describeKmsKeysWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeKmsKeys',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeKmsKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries Key Management Service (KMS) keys that are available for disk encryption.
     *
     * @remarks
     * Queried keys are available only for disk encryption.
     *
     * @param request - DescribeKmsKeysRequest
     *
     * @returns DescribeKmsKeysResponse
     *
     * @param DescribeKmsKeysRequest $request
     *
     * @return DescribeKmsKeysResponse
     */
    public function describeKmsKeys($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeKmsKeysWithOptions($request, $runtime);
    }

    /**
     * You can view the configuration of MongoDB Log Service.
     *
     * @remarks
     * This API applies to General-purpose and Dedicated instances that use local disks.
     * You can enable the audit log feature for ApsaraDB for MongoDB as needed. For more information, see [Enable audit logs](https://help.aliyun.com/document_detail/59903.html).
     * - As of January 6, 2022, the official version of the audit log feature is being rolled out to all regions. New requests for the free trial version are no longer accepted. For more information, see [[Notice\\] ApsaraDB for MongoDB launches pay-as-you-go audit logs and discontinues the free trial](~~377480~~).
     * - The official version of the audit log feature is pay-as-you-go. Charges are based on storage usage and retention period. For pricing details, see <props="china">[ApsaraDB for MongoDB pricing](https://www.aliyun.com/price/product?#/mongodb/detail/badds)<props="intl">[ApsaraDB for MongoDB pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing).
     *
     * @param request - DescribeMongoDBLogConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMongoDBLogConfigResponse
     *
     * @param DescribeMongoDBLogConfigRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeMongoDBLogConfigResponse
     */
    public function describeMongoDBLogConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeMongoDBLogConfig',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMongoDBLogConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can view the configuration of MongoDB Log Service.
     *
     * @remarks
     * This API applies to General-purpose and Dedicated instances that use local disks.
     * You can enable the audit log feature for ApsaraDB for MongoDB as needed. For more information, see [Enable audit logs](https://help.aliyun.com/document_detail/59903.html).
     * - As of January 6, 2022, the official version of the audit log feature is being rolled out to all regions. New requests for the free trial version are no longer accepted. For more information, see [[Notice\\] ApsaraDB for MongoDB launches pay-as-you-go audit logs and discontinues the free trial](~~377480~~).
     * - The official version of the audit log feature is pay-as-you-go. Charges are based on storage usage and retention period. For pricing details, see <props="china">[ApsaraDB for MongoDB pricing](https://www.aliyun.com/price/product?#/mongodb/detail/badds)<props="intl">[ApsaraDB for MongoDB pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing).
     *
     * @param request - DescribeMongoDBLogConfigRequest
     *
     * @returns DescribeMongoDBLogConfigResponse
     *
     * @param DescribeMongoDBLogConfigRequest $request
     *
     * @return DescribeMongoDBLogConfigResponse
     */
    public function describeMongoDBLogConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMongoDBLogConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the parameter modification records of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeParameterModificationHistoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeParameterModificationHistoryResponse
     *
     * @param DescribeParameterModificationHistoryRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DescribeParameterModificationHistoryResponse
     */
    public function describeParameterModificationHistoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeParameterModificationHistory',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeParameterModificationHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the parameter modification records of an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeParameterModificationHistoryRequest
     *
     * @returns DescribeParameterModificationHistoryResponse
     *
     * @param DescribeParameterModificationHistoryRequest $request
     *
     * @return DescribeParameterModificationHistoryResponse
     */
    public function describeParameterModificationHistory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeParameterModificationHistoryWithOptions($request, $runtime);
    }

    /**
     * Queries the default parameter templates for MongoDB instances.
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
        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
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

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeParameterTemplates',
            'version' => '2015-12-01',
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
     * Queries the default parameter templates for MongoDB instances.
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
     * Queries the parameter settings of a MongoDB instance.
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
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->extraParam) {
            @$query['ExtraParam'] = $request->extraParam;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeParameters',
            'version' => '2015-12-01',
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
     * Queries the parameter settings of a MongoDB instance.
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
     * Queries pricing information.
     *
     * @param request - DescribePriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePriceResponse
     *
     * @param DescribePriceRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DescribePriceResponse
     */
    public function describePriceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->commodityCode) {
            @$query['CommodityCode'] = $request->commodityCode;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstances) {
            @$query['DBInstances'] = $request->DBInstances;
        }

        if (null !== $request->ignoreExistingNodes) {
            @$query['IgnoreExistingNodes'] = $request->ignoreExistingNodes;
        }

        if (null !== $request->orderParamOut) {
            @$query['OrderParamOut'] = $request->orderParamOut;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'DescribePrice',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries pricing information.
     *
     * @param request - DescribePriceRequest
     *
     * @returns DescribePriceResponse
     *
     * @param DescribePriceRequest $request
     *
     * @return DescribePriceResponse
     */
    public function describePrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePriceWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of vSwitches.
     *
     * @remarks
     * Queries the vSwitches that are available in a specified region and zone. Use this before creating an ApsaraDB for MongoDB instance to select a vSwitch.
     *
     * @param request - DescribeRdsVSwitchsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRdsVSwitchsResponse
     *
     * @param DescribeRdsVSwitchsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeRdsVSwitchsResponse
     */
    public function describeRdsVSwitchsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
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
            'action' => 'DescribeRdsVSwitchs',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRdsVSwitchsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of vSwitches.
     *
     * @remarks
     * Queries the vSwitches that are available in a specified region and zone. Use this before creating an ApsaraDB for MongoDB instance to select a vSwitch.
     *
     * @param request - DescribeRdsVSwitchsRequest
     *
     * @returns DescribeRdsVSwitchsResponse
     *
     * @param DescribeRdsVSwitchsRequest $request
     *
     * @return DescribeRdsVSwitchsResponse
     */
    public function describeRdsVSwitchs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRdsVSwitchsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of VPCs.
     *
     * @remarks
     * Queries available VPCs in a specified region and zone. Use this before creating an ApsaraDB for MongoDB instance to select a VPC.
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
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRdsVpcs',
            'version' => '2015-12-01',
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
     * Retrieves a list of VPCs.
     *
     * @remarks
     * Queries available VPCs in a specified region and zone. Use this before creating an ApsaraDB for MongoDB instance to select a VPC.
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
     * Queries all regions and zones supported for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * > To query available regions and zones in which an ApsaraDB for MongoDB instance can be created, call the [DescribeAvailableResource](https://help.aliyun.com/document_detail/149719.html) operation.
     *
     * @param request - DescribeRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->acceptLanguage) {
            @$query['AcceptLanguage'] = $request->acceptLanguage;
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
            'action' => 'DescribeRegions',
            'version' => '2015-12-01',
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
     * Queries all regions and zones supported for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * > To query available regions and zones in which an ApsaraDB for MongoDB instance can be created, call the [DescribeAvailableResource](https://help.aliyun.com/document_detail/149719.html) operation.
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

        return $this->describeRegionsWithOptions($request, $runtime);
    }

    /**
     * Queries the price of renewing a specified MongoDB instance for one month.
     *
     * @remarks
     * This operation applies to subscription MongoDB instances.
     *
     * @param request - DescribeRenewalPriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRenewalPriceResponse
     *
     * @param DescribeRenewalPriceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeRenewalPriceResponse
     */
    public function describeRenewalPriceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeRenewalPrice',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRenewalPriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the price of renewing a specified MongoDB instance for one month.
     *
     * @remarks
     * This operation applies to subscription MongoDB instances.
     *
     * @param request - DescribeRenewalPriceRequest
     *
     * @returns DescribeRenewalPriceResponse
     *
     * @param DescribeRenewalPriceRequest $request
     *
     * @return DescribeRenewalPriceResponse
     */
    public function describeRenewalPrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRenewalPriceWithOptions($request, $runtime);
    }

    /**
     * Queries the role and connection information of a MongoDB instance.
     *
     * @remarks
     * This operation is applicable to replica set instances and standalone instances, but not to sharded cluster instances.
     *
     * @param request - DescribeReplicaSetRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeReplicaSetRoleResponse
     *
     * @param DescribeReplicaSetRoleRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeReplicaSetRoleResponse
     */
    public function describeReplicaSetRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeReplicaSetRole',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeReplicaSetRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the role and connection information of a MongoDB instance.
     *
     * @remarks
     * This operation is applicable to replica set instances and standalone instances, but not to sharded cluster instances.
     *
     * @param request - DescribeReplicaSetRoleRequest
     *
     * @returns DescribeReplicaSetRoleResponse
     *
     * @param DescribeReplicaSetRoleRequest $request
     *
     * @return DescribeReplicaSetRoleResponse
     */
    public function describeReplicaSetRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeReplicaSetRoleWithOptions($request, $runtime);
    }

    /**
     * Queries the backup and restoration instances of a MongoDB instance within the last 7 days.
     *
     * @param request - DescribeRestoreDBInstanceListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRestoreDBInstanceListResponse
     *
     * @param DescribeRestoreDBInstanceListRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeRestoreDBInstanceListResponse
     */
    public function describeRestoreDBInstanceListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creationTimeAfter) {
            @$query['CreationTimeAfter'] = $request->creationTimeAfter;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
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
            'action' => 'DescribeRestoreDBInstanceList',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRestoreDBInstanceListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the backup and restoration instances of a MongoDB instance within the last 7 days.
     *
     * @param request - DescribeRestoreDBInstanceListRequest
     *
     * @returns DescribeRestoreDBInstanceListResponse
     *
     * @param DescribeRestoreDBInstanceListRequest $request
     *
     * @return DescribeRestoreDBInstanceListResponse
     */
    public function describeRestoreDBInstanceList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRestoreDBInstanceListWithOptions($request, $runtime);
    }

    /**
     * Describes the status of a tag for a node.
     *
     * @param request - DescribeRoleTagStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRoleTagStatusResponse
     *
     * @param DescribeRoleTagStatusRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeRoleTagStatusResponse
     */
    public function describeRoleTagStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeRoleTagStatus',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRoleTagStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Describes the status of a tag for a node.
     *
     * @param request - DescribeRoleTagStatusRequest
     *
     * @returns DescribeRoleTagStatusResponse
     *
     * @param DescribeRoleTagStatusRequest $request
     *
     * @return DescribeRoleTagStatusResponse
     */
    public function describeRoleTagStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRoleTagStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the roles and zones of each node in a MongoDB instance.
     *
     * @remarks
     * > For more information, see [View the zone of a node](https://help.aliyun.com/document_detail/123825.html).
     * This operation is applicable to replica set instances and sharded cluster instances. Standalone instances are not supported.
     *
     * @param request - DescribeRoleZoneInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRoleZoneInfoResponse
     *
     * @param DescribeRoleZoneInfoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeRoleZoneInfoResponse
     */
    public function describeRoleZoneInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeRoleZoneInfo',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRoleZoneInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the roles and zones of each node in a MongoDB instance.
     *
     * @remarks
     * > For more information, see [View the zone of a node](https://help.aliyun.com/document_detail/123825.html).
     * This operation is applicable to replica set instances and sharded cluster instances. Standalone instances are not supported.
     *
     * @param request - DescribeRoleZoneInfoRequest
     *
     * @returns DescribeRoleZoneInfoResponse
     *
     * @param DescribeRoleZoneInfoRequest $request
     *
     * @return DescribeRoleZoneInfoResponse
     */
    public function describeRoleZoneInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRoleZoneInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the running logs of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - This operation is applicable to instances of the **shared local disk**, **dedicated local disk**, and **cloud disk** specification types.
     * - This operation is limited to 30 calls per minute. If this limit is exceeded, the calls are throttled. Do not call this operation at a high frequency. If you need to call this operation at a high frequency, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeRunningLogRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRunningLogRecordsResponse
     *
     * @param DescribeRunningLogRecordsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeRunningLogRecordsResponse
     */
    public function describeRunningLogRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->logicalOperator) {
            @$query['LogicalOperator'] = $request->logicalOperator;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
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

        if (null !== $request->queryKeywords) {
            @$query['QueryKeywords'] = $request->queryKeywords;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        if (null !== $request->roleType) {
            @$query['RoleType'] = $request->roleType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRunningLogRecords',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRunningLogRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the running logs of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - This operation is applicable to instances of the **shared local disk**, **dedicated local disk**, and **cloud disk** specification types.
     * - This operation is limited to 30 calls per minute. If this limit is exceeded, the calls are throttled. Do not call this operation at a high frequency. If you need to call this operation at a high frequency, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - DescribeRunningLogRecordsRequest
     *
     * @returns DescribeRunningLogRecordsResponse
     *
     * @param DescribeRunningLogRecordsRequest $request
     *
     * @return DescribeRunningLogRecordsResponse
     */
    public function describeRunningLogRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRunningLogRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the Elastic Compute Service (ECS) security groups that are associated with an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeSecurityGroupConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSecurityGroupConfigurationResponse
     *
     * @param DescribeSecurityGroupConfigurationRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeSecurityGroupConfigurationResponse
     */
    public function describeSecurityGroupConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeSecurityGroupConfiguration',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSecurityGroupConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Elastic Compute Service (ECS) security groups that are associated with an ApsaraDB for MongoDB instance.
     *
     * @param request - DescribeSecurityGroupConfigurationRequest
     *
     * @returns DescribeSecurityGroupConfigurationResponse
     *
     * @param DescribeSecurityGroupConfigurationRequest $request
     *
     * @return DescribeSecurityGroupConfigurationResponse
     */
    public function describeSecurityGroupConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSecurityGroupConfigurationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the IP whitelists of an ApsaraDB for MongoDB instance.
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->showHDMIps) {
            @$query['ShowHDMIps'] = $request->showHDMIps;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSecurityIps',
            'version' => '2015-12-01',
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
     * Retrieves the IP whitelists of an ApsaraDB for MongoDB instance.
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
     * Retrieves the connection information for a MongoDB sharded cluster instance.
     *
     * @remarks
     * This API is for sharded cluster instances only.
     *
     * @param request - DescribeShardingNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeShardingNetworkAddressResponse
     *
     * @param DescribeShardingNetworkAddressRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeShardingNetworkAddressResponse
     */
    public function describeShardingNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'DescribeShardingNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeShardingNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the connection information for a MongoDB sharded cluster instance.
     *
     * @remarks
     * This API is for sharded cluster instances only.
     *
     * @param request - DescribeShardingNetworkAddressRequest
     *
     * @returns DescribeShardingNetworkAddressResponse
     *
     * @param DescribeShardingNetworkAddressRequest $request
     *
     * @return DescribeShardingNetworkAddressResponse
     */
    public function describeShardingNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeShardingNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Queries slow query log entries for a MongoDB instance.
     *
     * @remarks
     * - This operation is applicable only to **general-purpose local-disk** and **dedicated local-disk** instances.
     * - You can call this operation up to 30 times per minute. To call this operation at a higher frequency, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->logicalOperator) {
            @$query['LogicalOperator'] = $request->logicalOperator;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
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

        if (null !== $request->queryKeywords) {
            @$query['QueryKeywords'] = $request->queryKeywords;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'DescribeSlowLogRecords',
            'version' => '2015-12-01',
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
     * Queries slow query log entries for a MongoDB instance.
     *
     * @remarks
     * - This operation is applicable only to **general-purpose local-disk** and **dedicated local-disk** instances.
     * - You can call this operation up to 30 times per minute. To call this operation at a higher frequency, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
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
     * Queries all tags in a specified region for ApsaraDB for MongoDB.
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
        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTags',
            'version' => '2015-12-01',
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
     * Queries all tags in a specified region for ApsaraDB for MongoDB.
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
     * Queries the custom key list of an instance.
     *
     * @remarks
     * You can use the custom keys obtained by calling DescribeUserEncryptionKeyList to enable transparent data encryption (TDE). For more information, see [ModifyDBInstanceTDE](https://help.aliyun.com/document_detail/131267.html).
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
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roleARN) {
            @$query['RoleARN'] = $request->roleARN;
        }

        if (null !== $request->targetRegionId) {
            @$query['TargetRegionId'] = $request->targetRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUserEncryptionKeyList',
            'version' => '2015-12-01',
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
     * Queries the custom key list of an instance.
     *
     * @remarks
     * You can use the custom keys obtained by calling DescribeUserEncryptionKeyList to enable transparent data encryption (TDE). For more information, see [ModifyDBInstanceTDE](https://help.aliyun.com/document_detail/131267.html).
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
     * Retrieves a paginated list of VPCs.
     *
     * @param request - DescribeVpcsForMongoDBRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVpcsForMongoDBResponse
     *
     * @param DescribeVpcsForMongoDBRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeVpcsForMongoDBResponse
     */
    public function describeVpcsForMongoDBWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVpcsForMongoDB',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVpcsForMongoDBResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a paginated list of VPCs.
     *
     * @param request - DescribeVpcsForMongoDBRequest
     *
     * @returns DescribeVpcsForMongoDBResponse
     *
     * @param DescribeVpcsForMongoDBRequest $request
     *
     * @return DescribeVpcsForMongoDBResponse
     */
    public function describeVpcsForMongoDB($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVpcsForMongoDBWithOptions($request, $runtime);
    }

    /**
     * Destroys a MongoDB instance.
     *
     * @remarks
     * When you call this operation, the instance must meet the following conditions:
     * - The billing method cloud disk instance is subscription.
     * - The instance is in the **Locked due to expiration** state and has not been released.
     * > If you call this operation on an instance with local disks, the instance is directly destroyed.
     * If you call this operation on an instance with cloud disks, the instance is deleted, and the backup policy is changed to "Delete all backup sets cloud disk instance immediately upon instance release".
     * >Danger:  Data cannot be recovered after an instance is destroyed. Proceed with caution.
     *
     * @param request - DestroyInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DestroyInstanceResponse
     *
     * @param DestroyInstanceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DestroyInstanceResponse
     */
    public function destroyInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'DestroyInstance',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DestroyInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Destroys a MongoDB instance.
     *
     * @remarks
     * When you call this operation, the instance must meet the following conditions:
     * - The billing method cloud disk instance is subscription.
     * - The instance is in the **Locked due to expiration** state and has not been released.
     * > If you call this operation on an instance with local disks, the instance is directly destroyed.
     * If you call this operation on an instance with cloud disks, the instance is deleted, and the backup policy is changed to "Delete all backup sets cloud disk instance immediately upon instance release".
     * >Danger:  Data cannot be recovered after an instance is destroyed. Proceed with caution.
     *
     * @param request - DestroyInstanceRequest
     *
     * @returns DestroyInstanceResponse
     *
     * @param DestroyInstanceRequest $request
     *
     * @return DestroyInstanceResponse
     */
    public function destroyInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->destroyInstanceWithOptions($request, $runtime);
    }

    /**
     * Evaluates whether sufficient resources are available before purchasing a new instance or changing the specifications of an instance.
     *
     * @remarks
     * This operation is applicable to evaluating resources for ApsaraDB for MongoDB replica set and sharded cluster instances. It supports resource evaluation for purchasing new replica set and sharded cluster instances, changing instance specifications, and adding nodes to sharded clusters.
     * > You can call this operation up to 200 times per minute. If the limit is exceeded, traffic is throttled.
     * To query the list of available instance types in a specified zone (based on sales constraints rather than real-time inventory), use the [DescribeAvailableResource](https://www.alibabacloud.com/help/en/mongodb/developer-reference/api-dds-2015-12-01-describeavailableresource) operation.
     *
     * @param request - EvaluateResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EvaluateResourceResponse
     *
     * @param EvaluateResourceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return EvaluateResourceResponse
     */
    public function evaluateResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceClass) {
            @$query['DBInstanceClass'] = $request->DBInstanceClass;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->engine) {
            @$query['Engine'] = $request->engine;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->readonlyReplicas) {
            @$query['ReadonlyReplicas'] = $request->readonlyReplicas;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicationFactor) {
            @$query['ReplicationFactor'] = $request->replicationFactor;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->shardsInfo) {
            @$query['ShardsInfo'] = $request->shardsInfo;
        }

        if (null !== $request->storage) {
            @$query['Storage'] = $request->storage;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EvaluateResource',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EvaluateResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Evaluates whether sufficient resources are available before purchasing a new instance or changing the specifications of an instance.
     *
     * @remarks
     * This operation is applicable to evaluating resources for ApsaraDB for MongoDB replica set and sharded cluster instances. It supports resource evaluation for purchasing new replica set and sharded cluster instances, changing instance specifications, and adding nodes to sharded clusters.
     * > You can call this operation up to 200 times per minute. If the limit is exceeded, traffic is throttled.
     * To query the list of available instance types in a specified zone (based on sales constraints rather than real-time inventory), use the [DescribeAvailableResource](https://www.alibabacloud.com/help/en/mongodb/developer-reference/api-dds-2015-12-01-describeavailableresource) operation.
     *
     * @param request - EvaluateResourceRequest
     *
     * @returns EvaluateResourceResponse
     *
     * @param EvaluateResourceRequest $request
     *
     * @return EvaluateResourceResponse
     */
    public function evaluateResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->evaluateResourceWithOptions($request, $runtime);
    }

    /**
     * Queries the relationship between ApsaraDB for MongoDB instances and tags.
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

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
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
            'version' => '2015-12-01',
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
     * Queries the relationship between ApsaraDB for MongoDB instances and tags.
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
     * Migrates the zone of a MongoDB instance.
     *
     * @remarks
     * - The MigrateAvailableZone operation does not support standalone instances. It is applicable to active cloud disk instances and local disk instances.
     * - The transparent data encryption (TDE) feature is not enabled for the instance.
     * - The destination zone and the current zone of the instance are in the same region.
     * - If the instance is deployed in a VPC, make sure that a vSwitch is created in the destination zone before you migrate the zone. For more information, see [Create a vSwitch](https://help.aliyun.com/document_detail/65387.html).
     *
     * @param request - MigrateAvailableZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigrateAvailableZoneResponse
     *
     * @param MigrateAvailableZoneRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return MigrateAvailableZoneResponse
     */
    public function migrateAvailableZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->hiddenZoneId) {
            @$query['HiddenZoneId'] = $request->hiddenZoneId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->secondaryZoneId) {
            @$query['SecondaryZoneId'] = $request->secondaryZoneId;
        }

        if (null !== $request->vswitch) {
            @$query['Vswitch'] = $request->vswitch;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MigrateAvailableZone',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MigrateAvailableZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates the zone of a MongoDB instance.
     *
     * @remarks
     * - The MigrateAvailableZone operation does not support standalone instances. It is applicable to active cloud disk instances and local disk instances.
     * - The transparent data encryption (TDE) feature is not enabled for the instance.
     * - The destination zone and the current zone of the instance are in the same region.
     * - If the instance is deployed in a VPC, make sure that a vSwitch is created in the destination zone before you migrate the zone. For more information, see [Create a vSwitch](https://help.aliyun.com/document_detail/65387.html).
     *
     * @param request - MigrateAvailableZoneRequest
     *
     * @returns MigrateAvailableZoneResponse
     *
     * @param MigrateAvailableZoneRequest $request
     *
     * @return MigrateAvailableZoneResponse
     */
    public function migrateAvailableZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->migrateAvailableZoneWithOptions($request, $runtime);
    }

    /**
     * Migrates a MongoDB instance to another zone.
     *
     * @remarks
     * - This operation is applicable to replica set instances. Standalone instances and sharded cluster instances are not supported.
     * - Transparent Data Encryption (TDE) is not enabled for the instance.
     * - The destination zone and the current zone of the instance must be in the same region.
     * - If the instance is deployed in a virtual private cloud (VPC), make sure that a vSwitch is created in the destination zone before you migrate the instance. For more information, see [Create a vSwitch](https://help.aliyun.com/document_detail/65387.html).
     *
     * @param request - MigrateToOtherZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigrateToOtherZoneResponse
     *
     * @param MigrateToOtherZoneRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return MigrateToOtherZoneResponse
     */
    public function migrateToOtherZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'MigrateToOtherZone',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MigrateToOtherZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates a MongoDB instance to another zone.
     *
     * @remarks
     * - This operation is applicable to replica set instances. Standalone instances and sharded cluster instances are not supported.
     * - Transparent Data Encryption (TDE) is not enabled for the instance.
     * - The destination zone and the current zone of the instance must be in the same region.
     * - If the instance is deployed in a virtual private cloud (VPC), make sure that a vSwitch is created in the destination zone before you migrate the instance. For more information, see [Create a vSwitch](https://help.aliyun.com/document_detail/65387.html).
     *
     * @param request - MigrateToOtherZoneRequest
     *
     * @returns MigrateToOtherZoneResponse
     *
     * @param MigrateToOtherZoneRequest $request
     *
     * @return MigrateToOtherZoneResponse
     */
    public function migrateToOtherZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->migrateToOtherZoneWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of an account in a specified ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - **Asynchronous operation**: Returns `RequestId` to indicate that the request is accepted.
     * - System account handling: The description of the `root` account can be modified (it is a database account, and the accounts table is updated, which is a standard online capability). The descriptions of system accounts with prefixes such as `__cloud` cannot be modified, and the `InvalidAccountName.Malformed` error is returned.
     * - If the account does not exist or the `DBName` does not match, the `InvalidAccountName.NotFound` error is returned.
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

        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyAccountDescription',
            'version' => '2015-12-01',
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
     * Modifies the description of an account in a specified ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - **Asynchronous operation**: Returns `RequestId` to indicate that the request is accepted.
     * - System account handling: The description of the `root` account can be modified (it is a database account, and the accounts table is updated, which is a standard online capability). The descriptions of system accounts with prefixes such as `__cloud` cannot be modified, and the `InvalidAccountName.Malformed` error is returned.
     * - If the account does not exist or the `DBName` does not match, the `InvalidAccountName.NotFound` error is returned.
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
     * Modifies the O&M task configuration of a MongoDB instance.
     *
     * @param request - ModifyActiveOperationMaintenanceConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyActiveOperationMaintenanceConfigResponse
     *
     * @param ModifyActiveOperationMaintenanceConfigRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return ModifyActiveOperationMaintenanceConfigResponse
     */
    public function modifyActiveOperationMaintenanceConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cycleTime) {
            @$query['CycleTime'] = $request->cycleTime;
        }

        if (null !== $request->cycleType) {
            @$query['CycleType'] = $request->cycleType;
        }

        if (null !== $request->maintainEndTime) {
            @$query['MaintainEndTime'] = $request->maintainEndTime;
        }

        if (null !== $request->maintainStartTime) {
            @$query['MaintainStartTime'] = $request->maintainStartTime;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyActiveOperationMaintenanceConfig',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyActiveOperationMaintenanceConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the O&M task configuration of a MongoDB instance.
     *
     * @param request - ModifyActiveOperationMaintenanceConfigRequest
     *
     * @returns ModifyActiveOperationMaintenanceConfigResponse
     *
     * @param ModifyActiveOperationMaintenanceConfigRequest $request
     *
     * @return ModifyActiveOperationMaintenanceConfigResponse
     */
    public function modifyActiveOperationMaintenanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyActiveOperationMaintenanceConfigWithOptions($request, $runtime);
    }

    /**
     * Modifies the switchover time of scheduled O&M tasks for an ApsaraDB for MongoDB instance.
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

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyActiveOperationTasks',
            'version' => '2015-12-01',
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
     * Modifies the switchover time of scheduled O&M tasks for an ApsaraDB for MongoDB instance.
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
     * Modifies the advanced backup policy.
     *
     * @remarks
     * Geo-redundancy applies only to cloud disk replica set and cloud disk sharded instances.
     *
     * @param tmpReq - ModifyAdvancedBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAdvancedBackupPolicyResponse
     *
     * @param ModifyAdvancedBackupPolicyRequest $tmpReq
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyAdvancedBackupPolicyResponse
     */
    public function modifyAdvancedBackupPolicyWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyAdvancedBackupPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->advancedBackupDataPolicies) {
            $request->advancedBackupDataPoliciesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->advancedBackupDataPolicies, 'AdvancedBackupDataPolicies', 'json');
        }

        if (null !== $tmpReq->advancedBackupLogPolicies) {
            $request->advancedBackupLogPoliciesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->advancedBackupLogPolicies, 'AdvancedBackupLogPolicies', 'json');
        }

        $query = [];
        if (null !== $request->advancedBackupDataPoliciesShrink) {
            @$query['AdvancedBackupDataPolicies'] = $request->advancedBackupDataPoliciesShrink;
        }

        if (null !== $request->advancedBackupLogPoliciesShrink) {
            @$query['AdvancedBackupLogPolicies'] = $request->advancedBackupLogPoliciesShrink;
        }

        if (null !== $request->backupRetentionPolicyOnClusterDeletion) {
            @$query['BackupRetentionPolicyOnClusterDeletion'] = $request->backupRetentionPolicyOnClusterDeletion;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->preferredBackupTime) {
            @$query['PreferredBackupTime'] = $request->preferredBackupTime;
        }

        if (null !== $request->snapshotBackupType) {
            @$query['SnapshotBackupType'] = $request->snapshotBackupType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAdvancedBackupPolicy',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAdvancedBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the advanced backup policy.
     *
     * @remarks
     * Geo-redundancy applies only to cloud disk replica set and cloud disk sharded instances.
     *
     * @param request - ModifyAdvancedBackupPolicyRequest
     *
     * @returns ModifyAdvancedBackupPolicyResponse
     *
     * @param ModifyAdvancedBackupPolicyRequest $request
     *
     * @return ModifyAdvancedBackupPolicyResponse
     */
    public function modifyAdvancedBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAdvancedBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Enables advanced backup.
     *
     * @remarks
     * Enables advanced backup. This feature is supported only for cloud disk replica set and sharded cluster instances.
     *
     * @param request - ModifyAdvancedBackupStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAdvancedBackupStatusResponse
     *
     * @param ModifyAdvancedBackupStatusRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyAdvancedBackupStatusResponse
     */
    public function modifyAdvancedBackupStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAdvancedBackupStatus',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAdvancedBackupStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables advanced backup.
     *
     * @remarks
     * Enables advanced backup. This feature is supported only for cloud disk replica set and sharded cluster instances.
     *
     * @param request - ModifyAdvancedBackupStatusRequest
     *
     * @returns ModifyAdvancedBackupStatusResponse
     *
     * @param ModifyAdvancedBackupStatusRequest $request
     *
     * @return ModifyAdvancedBackupStatusResponse
     */
    public function modifyAdvancedBackupStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAdvancedBackupStatusWithOptions($request, $runtime);
    }

    /**
     * Modifies the collection types of audit logs for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - The instance must be in the Running instance status when you invoke this operation.
     * - This operation is limited to 30 calls per minute. If this limit is exceeded, the calls are throttled. Do not invoke this operation at a high frequency. If you require high-frequency calls, use a Logstore. For details, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - ModifyAuditLogFilterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAuditLogFilterResponse
     *
     * @param ModifyAuditLogFilterRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifyAuditLogFilterResponse
     */
    public function modifyAuditLogFilterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roleType) {
            @$query['RoleType'] = $request->roleType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAuditLogFilter',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAuditLogFilterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the collection types of audit logs for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - The instance must be in the Running instance status when you invoke this operation.
     * - This operation is limited to 30 calls per minute. If this limit is exceeded, the calls are throttled. Do not invoke this operation at a high frequency. If you require high-frequency calls, use a Logstore. For details, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - ModifyAuditLogFilterRequest
     *
     * @returns ModifyAuditLogFilterResponse
     *
     * @param ModifyAuditLogFilterRequest $request
     *
     * @return ModifyAuditLogFilterResponse
     */
    public function modifyAuditLogFilter($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAuditLogFilterWithOptions($request, $runtime);
    }

    /**
     * Settings the audit log switch or log storage duration for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - This operation is limited to 30 calls per minute. If this limit is exceeded, the request is throttled. Do not call this operation at a high frequency. For high-frequency calls, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - ModifyAuditPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAuditPolicyResponse
     *
     * @param ModifyAuditPolicyRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyAuditPolicyResponse
     */
    public function modifyAuditPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->auditLogSwitchSource) {
            @$query['AuditLogSwitchSource'] = $request->auditLogSwitchSource;
        }

        if (null !== $request->auditStatus) {
            @$query['AuditStatus'] = $request->auditStatus;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->hotStoragePeriod) {
            @$query['HotStoragePeriod'] = $request->hotStoragePeriod;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->serviceType) {
            @$query['ServiceType'] = $request->serviceType;
        }

        if (null !== $request->storagePeriod) {
            @$query['StoragePeriod'] = $request->storagePeriod;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAuditPolicy',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAuditPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Settings the audit log switch or log storage duration for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - This operation is limited to 30 calls per minute. If this limit is exceeded, the request is throttled. Do not call this operation at a high frequency. For high-frequency calls, use a Logstore. For more information, see [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - ModifyAuditPolicyRequest
     *
     * @returns ModifyAuditPolicyResponse
     *
     * @param ModifyAuditPolicyRequest $request
     *
     * @return ModifyAuditPolicyResponse
     */
    public function modifyAuditPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAuditPolicyWithOptions($request, $runtime);
    }

    /**
     * Modifies the time-to-live (TTL) of a MongoDB backup set.
     *
     * @remarks
     * You can modify the TTL only for manual backups.
     * This operation is applicable only to MongoDB instances that use cloud disks.
     *
     * @param request - ModifyBackupExpireTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyBackupExpireTimeResponse
     *
     * @param ModifyBackupExpireTimeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyBackupExpireTimeResponse
     */
    public function modifyBackupExpireTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupExpireTime) {
            @$query['BackupExpireTime'] = $request->backupExpireTime;
        }

        if (null !== $request->backupId) {
            @$query['BackupId'] = $request->backupId;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyBackupExpireTime',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyBackupExpireTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the time-to-live (TTL) of a MongoDB backup set.
     *
     * @remarks
     * You can modify the TTL only for manual backups.
     * This operation is applicable only to MongoDB instances that use cloud disks.
     *
     * @param request - ModifyBackupExpireTimeRequest
     *
     * @returns ModifyBackupExpireTimeResponse
     *
     * @param ModifyBackupExpireTimeRequest $request
     *
     * @return ModifyBackupExpireTimeResponse
     */
    public function modifyBackupExpireTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyBackupExpireTimeWithOptions($request, $runtime);
    }

    /**
     * Modifies the backup policy of a MongoDB instance.
     *
     * @remarks
     * Cross-region backup is applicable only to replica set and sharded cluster instances that use cloud disks.
     *
     * @param request - ModifyBackupPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyBackupPolicyResponse
     *
     * @param ModifyBackupPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyBackupPolicyResponse
     */
    public function modifyBackupPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupInterval) {
            @$query['BackupInterval'] = $request->backupInterval;
        }

        if (null !== $request->backupRetentionPeriod) {
            @$query['BackupRetentionPeriod'] = $request->backupRetentionPeriod;
        }

        if (null !== $request->backupRetentionPolicyOnClusterDeletion) {
            @$query['BackupRetentionPolicyOnClusterDeletion'] = $request->backupRetentionPolicyOnClusterDeletion;
        }

        if (null !== $request->crossBackupPeriod) {
            @$query['CrossBackupPeriod'] = $request->crossBackupPeriod;
        }

        if (null !== $request->crossBackupType) {
            @$query['CrossBackupType'] = $request->crossBackupType;
        }

        if (null !== $request->crossLogRetentionType) {
            @$query['CrossLogRetentionType'] = $request->crossLogRetentionType;
        }

        if (null !== $request->crossLogRetentionValue) {
            @$query['CrossLogRetentionValue'] = $request->crossLogRetentionValue;
        }

        if (null !== $request->crossRetentionType) {
            @$query['CrossRetentionType'] = $request->crossRetentionType;
        }

        if (null !== $request->crossRetentionValue) {
            @$query['CrossRetentionValue'] = $request->crossRetentionValue;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->destRegion) {
            @$query['DestRegion'] = $request->destRegion;
        }

        if (null !== $request->enableBackupLog) {
            @$query['EnableBackupLog'] = $request->enableBackupLog;
        }

        if (null !== $request->enableCrossLogBackup) {
            @$query['EnableCrossLogBackup'] = $request->enableCrossLogBackup;
        }

        if (null !== $request->highFrequencyBackupRetention) {
            @$query['HighFrequencyBackupRetention'] = $request->highFrequencyBackupRetention;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->logBackupRetentionPeriod) {
            @$query['LogBackupRetentionPeriod'] = $request->logBackupRetentionPeriod;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->preferredBackupPeriod) {
            @$query['PreferredBackupPeriod'] = $request->preferredBackupPeriod;
        }

        if (null !== $request->preferredBackupTime) {
            @$query['PreferredBackupTime'] = $request->preferredBackupTime;
        }

        if (null !== $request->preserveOneEachHour) {
            @$query['PreserveOneEachHour'] = $request->preserveOneEachHour;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->snapshotBackupType) {
            @$query['SnapshotBackupType'] = $request->snapshotBackupType;
        }

        if (null !== $request->srcRegion) {
            @$query['SrcRegion'] = $request->srcRegion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyBackupPolicy',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyBackupPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the backup policy of a MongoDB instance.
     *
     * @remarks
     * Cross-region backup is applicable only to replica set and sharded cluster instances that use cloud disks.
     *
     * @param request - ModifyBackupPolicyRequest
     *
     * @returns ModifyBackupPolicyResponse
     *
     * @param ModifyBackupPolicyRequest $request
     *
     * @return ModifyBackupPolicyResponse
     */
    public function modifyBackupPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyBackupPolicyWithOptions($request, $runtime);
    }

    /**
     * Configures release protection for an instance.
     *
     * @remarks
     * Applies only to pay-as-you-go instances.
     *
     * @param request - ModifyDBInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceAttributeResponse
     *
     * @param ModifyDBInstanceAttributeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyDBInstanceAttributeResponse
     */
    public function modifyDBInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceReleaseProtection) {
            @$query['DBInstanceReleaseProtection'] = $request->DBInstanceReleaseProtection;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyDBInstanceAttribute',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures release protection for an instance.
     *
     * @remarks
     * Applies only to pay-as-you-go instances.
     *
     * @param request - ModifyDBInstanceAttributeRequest
     *
     * @returns ModifyDBInstanceAttributeResponse
     *
     * @param ModifyDBInstanceAttributeRequest $request
     *
     * @return ModifyDBInstanceAttributeResponse
     */
    public function modifyDBInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration of an instance.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->configName) {
            @$query['ConfigName'] = $request->configName;
        }

        if (null !== $request->configValue) {
            @$query['ConfigValue'] = $request->configValue;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyDBInstanceConfig',
            'version' => '2015-12-01',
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
     * Modifies the configuration of an instance.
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
     * Modifies the endpoint and port of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * The following instance types support endpoint and port modifications:
     * - You can modify the endpoints of instances that use local disks or cloud disks.
     * - For sharded cluster instances, you can modify only the endpoints of Mongos nodes.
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
        if (null !== $request->currentConnectionString) {
            @$query['CurrentConnectionString'] = $request->currentConnectionString;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->forceModifySuffix) {
            @$query['ForceModifySuffix'] = $request->forceModifySuffix;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->newConnectionString) {
            @$query['NewConnectionString'] = $request->newConnectionString;
        }

        if (null !== $request->newPort) {
            @$query['NewPort'] = $request->newPort;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->portModifyOnly) {
            @$query['PortModifyOnly'] = $request->portModifyOnly;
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
            'action' => 'ModifyDBInstanceConnectionString',
            'version' => '2015-12-01',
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
     * Modifies the endpoint and port of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * The following instance types support endpoint and port modifications:
     * - You can modify the endpoints of instances that use local disks or cloud disks.
     * - For sharded cluster instances, you can modify only the endpoints of Mongos nodes.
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
     * Modifies the name of an ApsaraDB for MongoDB instance.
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

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyDBInstanceDescription',
            'version' => '2015-12-01',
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
     * Modifies the name of an ApsaraDB for MongoDB instance.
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
     * Modifies the disk type of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - This feature is not supported if the disk space is less than 40 GB.
     * - Only Upgrade/Downgrade to the cloud_auto cloud disk type is supported.
     * - The interval between two modifications of the IOPS provisioned performance for a single instance must be more than one hour. For more information, see [Modify the performance configuration of an ESSD AutoPL cloud disk](https://help.aliyun.com/document_detail/413275.html).
     *
     * @param request - ModifyDBInstanceDiskTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceDiskTypeResponse
     *
     * @param ModifyDBInstanceDiskTypeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyDBInstanceDiskTypeResponse
     */
    public function modifyDBInstanceDiskTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dbInstanceStorageType) {
            @$query['DbInstanceStorageType'] = $request->dbInstanceStorageType;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->extraParam) {
            @$query['ExtraParam'] = $request->extraParam;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->provisionedIops) {
            @$query['ProvisionedIops'] = $request->provisionedIops;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceDiskType',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceDiskTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the disk type of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - This feature is not supported if the disk space is less than 40 GB.
     * - Only Upgrade/Downgrade to the cloud_auto cloud disk type is supported.
     * - The interval between two modifications of the IOPS provisioned performance for a single instance must be more than one hour. For more information, see [Modify the performance configuration of an ESSD AutoPL cloud disk](https://help.aliyun.com/document_detail/413275.html).
     *
     * @param request - ModifyDBInstanceDiskTypeRequest
     *
     * @returns ModifyDBInstanceDiskTypeResponse
     *
     * @param ModifyDBInstanceDiskTypeRequest $request
     *
     * @return ModifyDBInstanceDiskTypeResponse
     */
    public function modifyDBInstanceDiskType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceDiskTypeWithOptions($request, $runtime);
    }

    /**
     * Modifies the maintenance window of a MongoDB instance.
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

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->maintainEndTime) {
            @$query['MaintainEndTime'] = $request->maintainEndTime;
        }

        if (null !== $request->maintainStartTime) {
            @$query['MaintainStartTime'] = $request->maintainStartTime;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyDBInstanceMaintainTime',
            'version' => '2015-12-01',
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
     * Modifies the maintenance window of a MongoDB instance.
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
     * Sets the monitoring collection granularity for a MongoDB instance.
     *
     * @remarks
     * >Due to changes in the monitoring collection granularity adjustment feature, this operation is only applicable to the legacy MongoDB console.
     * When you call this operation, the instance must meet the following requirements:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The instance runs MongoDB 3.4 (latest minor version) or 4.0.
     *
     * @param request - ModifyDBInstanceMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceMonitorResponse
     *
     * @param ModifyDBInstanceMonitorRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyDBInstanceMonitorResponse
     */
    public function modifyDBInstanceMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->granularity) {
            @$query['Granularity'] = $request->granularity;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyDBInstanceMonitor',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the monitoring collection granularity for a MongoDB instance.
     *
     * @remarks
     * >Due to changes in the monitoring collection granularity adjustment feature, this operation is only applicable to the legacy MongoDB console.
     * When you call this operation, the instance must meet the following requirements:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The instance runs MongoDB 3.4 (latest minor version) or 4.0.
     *
     * @param request - ModifyDBInstanceMonitorRequest
     *
     * @returns ModifyDBInstanceMonitorResponse
     *
     * @param ModifyDBInstanceMonitorRequest $request
     *
     * @return ModifyDBInstanceMonitorResponse
     */
    public function modifyDBInstanceMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceMonitorWithOptions($request, $runtime);
    }

    /**
     * Extends the classic network retention period for a MongoDB instance.
     *
     * @remarks
     * When you call this operation, the instance must meet the following conditions:
     * * The instance is in the Running state.
     * * The network type of the instance is hybrid access mode.
     * > This operation is applicable to replica set instances and sharded cluster instances. Standalone instances are not supported.
     *
     * @param request - ModifyDBInstanceNetExpireTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceNetExpireTimeResponse
     *
     * @param ModifyDBInstanceNetExpireTimeRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ModifyDBInstanceNetExpireTimeResponse
     */
    public function modifyDBInstanceNetExpireTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->classicExpendExpiredDays) {
            @$query['ClassicExpendExpiredDays'] = $request->classicExpendExpiredDays;
        }

        if (null !== $request->connectionString) {
            @$query['ConnectionString'] = $request->connectionString;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifyDBInstanceNetExpireTime',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceNetExpireTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Extends the classic network retention period for a MongoDB instance.
     *
     * @remarks
     * When you call this operation, the instance must meet the following conditions:
     * * The instance is in the Running state.
     * * The network type of the instance is hybrid access mode.
     * > This operation is applicable to replica set instances and sharded cluster instances. Standalone instances are not supported.
     *
     * @param request - ModifyDBInstanceNetExpireTimeRequest
     *
     * @returns ModifyDBInstanceNetExpireTimeResponse
     *
     * @param ModifyDBInstanceNetExpireTimeRequest $request
     *
     * @return ModifyDBInstanceNetExpireTimeResponse
     */
    public function modifyDBInstanceNetExpireTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceNetExpireTimeWithOptions($request, $runtime);
    }

    /**
     * Switches the network type of a MongoDB instance.
     *
     * @remarks
     * - This operation applies to replica set instances and sharded cluster instances. Single-node instances are not supported. Only the transform from the classic network type to the VPC network type is supported.
     * - This operation supports only instances that run MongoDB 4.2 or earlier and use local disks.
     *
     * @param request - ModifyDBInstanceNetworkTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceNetworkTypeResponse
     *
     * @param ModifyDBInstanceNetworkTypeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyDBInstanceNetworkTypeResponse
     */
    public function modifyDBInstanceNetworkTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->classicExpiredDays) {
            @$query['ClassicExpiredDays'] = $request->classicExpiredDays;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->retainClassic) {
            @$query['RetainClassic'] = $request->retainClassic;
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
            'action' => 'ModifyDBInstanceNetworkType',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceNetworkTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches the network type of a MongoDB instance.
     *
     * @remarks
     * - This operation applies to replica set instances and sharded cluster instances. Single-node instances are not supported. Only the transform from the classic network type to the VPC network type is supported.
     * - This operation supports only instances that run MongoDB 4.2 or earlier and use local disks.
     *
     * @param request - ModifyDBInstanceNetworkTypeRequest
     *
     * @returns ModifyDBInstanceNetworkTypeResponse
     *
     * @param ModifyDBInstanceNetworkTypeRequest $request
     *
     * @return ModifyDBInstanceNetworkTypeResponse
     */
    public function modifyDBInstanceNetworkType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceNetworkTypeWithOptions($request, $runtime);
    }

    /**
     * Modifies the SSL configuration of a MongoDB instance.
     *
     * @remarks
     * When you call the ModifyDBInstanceSSL operation, the instance must meet the following conditions:
     * - The instance is in the Running state.
     * - The instance is a replica set or sharded cluster instance.
     *   - The version of a replica set instance must be 3.4 or later.
     *   - The storage mode of a sharded cluster instance must be the ESSD cloud disk edition.
     * > The instance restarts once when you enable, update, or disable SSL. Perform this operation during off-peak hours.
     *
     * @param request - ModifyDBInstanceSSLRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceSSLResponse
     *
     * @param ModifyDBInstanceSSLRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyDBInstanceSSLResponse
     */
    public function modifyDBInstanceSSLWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->forceEncryption) {
            @$query['ForceEncryption'] = $request->forceEncryption;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->SSLAction) {
            @$query['SSLAction'] = $request->SSLAction;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceSSL',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceSSLResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the SSL configuration of a MongoDB instance.
     *
     * @remarks
     * When you call the ModifyDBInstanceSSL operation, the instance must meet the following conditions:
     * - The instance is in the Running state.
     * - The instance is a replica set or sharded cluster instance.
     *   - The version of a replica set instance must be 3.4 or later.
     *   - The storage mode of a sharded cluster instance must be the ESSD cloud disk edition.
     * > The instance restarts once when you enable, update, or disable SSL. Perform this operation during off-peak hours.
     *
     * @param request - ModifyDBInstanceSSLRequest
     *
     * @returns ModifyDBInstanceSSLResponse
     *
     * @param ModifyDBInstanceSSLRequest $request
     *
     * @return ModifyDBInstanceSSLResponse
     */
    public function modifyDBInstanceSSL($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceSSLWithOptions($request, $runtime);
    }

    /**
     * Modifies the specifications or storage capacity of an ApsaraDB for MongoDB standalone instance, replica set instance, or serverless instance. Serverless instances are supported only on the China site.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to ApsaraDB for MongoDB <props="china"><ph>standalone instances, replica set instances, and serverless instances</ph><props="intl"><ph>standalone instances and replica set instances</ph>. To modify the configurations of a sharded cluster instance, call the [ModifyNodeSpec](https://help.aliyun.com/document_detail/61923.html), [CreateNode](https://help.aliyun.com/document_detail/61911.html), [DeleteNode](https://help.aliyun.com/document_detail/61922.html), or [ModifyNodeSpecBatch](https://help.aliyun.com/document_detail/61816.html) operation based on your business requirements.
     *
     * @param request - ModifyDBInstanceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceSpecResponse
     *
     * @param ModifyDBInstanceSpecRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifyDBInstanceSpecResponse
     */
    public function modifyDBInstanceSpecWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alignPrimaryZone) {
            @$query['AlignPrimaryZone'] = $request->alignPrimaryZone;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceClass) {
            @$query['DBInstanceClass'] = $request->DBInstanceClass;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceStorage) {
            @$query['DBInstanceStorage'] = $request->DBInstanceStorage;
        }

        if (null !== $request->deleteRoleIds) {
            @$query['DeleteRoleIds'] = $request->deleteRoleIds;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->extraParam) {
            @$query['ExtraParam'] = $request->extraParam;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->readonlyReplicas) {
            @$query['ReadonlyReplicas'] = $request->readonlyReplicas;
        }

        if (null !== $request->replicationFactor) {
            @$query['ReplicationFactor'] = $request->replicationFactor;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->searchNodeClass) {
            @$query['SearchNodeClass'] = $request->searchNodeClass;
        }

        if (null !== $request->searchNodeCount) {
            @$query['SearchNodeCount'] = $request->searchNodeCount;
        }

        if (null !== $request->searchNodeStorage) {
            @$query['SearchNodeStorage'] = $request->searchNodeStorage;
        }

        if (null !== $request->targetHiddenZoneId) {
            @$query['TargetHiddenZoneId'] = $request->targetHiddenZoneId;
        }

        if (null !== $request->targetSecondaryZoneId) {
            @$query['TargetSecondaryZoneId'] = $request->targetSecondaryZoneId;
        }

        if (null !== $request->targetVswitchId) {
            @$query['TargetVswitchId'] = $request->targetVswitchId;
        }

        if (null !== $request->targetZoneId) {
            @$query['TargetZoneId'] = $request->targetZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceSpec',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the specifications or storage capacity of an ApsaraDB for MongoDB standalone instance, replica set instance, or serverless instance. Serverless instances are supported only on the China site.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to ApsaraDB for MongoDB <props="china"><ph>standalone instances, replica set instances, and serverless instances</ph><props="intl"><ph>standalone instances and replica set instances</ph>. To modify the configurations of a sharded cluster instance, call the [ModifyNodeSpec](https://help.aliyun.com/document_detail/61923.html), [CreateNode](https://help.aliyun.com/document_detail/61911.html), [DeleteNode](https://help.aliyun.com/document_detail/61922.html), or [ModifyNodeSpecBatch](https://help.aliyun.com/document_detail/61816.html) operation based on your business requirements.
     *
     * @param request - ModifyDBInstanceSpecRequest
     *
     * @returns ModifyDBInstanceSpecResponse
     *
     * @param ModifyDBInstanceSpecRequest $request
     *
     * @return ModifyDBInstanceSpecResponse
     */
    public function modifyDBInstanceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceSpecWithOptions($request, $runtime);
    }

    /**
     * Modifies the Transparent Data Encryption (TDE) status of a MongoDB instance.
     *
     * @remarks
     * Transparent Data Encryption (TDE) performs real-time I/O encryption and decryption on data files. Data is encrypted before it is written to the disk and decrypted when it is read from the disk into the memory. For more information, see [Configure TDE](https://help.aliyun.com/document_detail/131048.html).
     * > You cannot disable TDE after it is enabled.
     * When you call this operation, the instance must meet the following requirements:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The storage engine of the instance is WiredTiger.
     * - The storage type of the instance is local disk.
     * - The database version of the instance is 4.0 or 4.2. If the database version is earlier than 4.0, you can call the [UpgradeDBInstanceEngineVersion](https://help.aliyun.com/document_detail/67608.html) operation to upgrade the database version.
     *
     * @param request - ModifyDBInstanceTDERequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDBInstanceTDEResponse
     *
     * @param ModifyDBInstanceTDERequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyDBInstanceTDEResponse
     */
    public function modifyDBInstanceTDEWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->encryptionKey) {
            @$query['EncryptionKey'] = $request->encryptionKey;
        }

        if (null !== $request->encryptorName) {
            @$query['EncryptorName'] = $request->encryptorName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roleARN) {
            @$query['RoleARN'] = $request->roleARN;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        if (null !== $request->TDEStatus) {
            @$query['TDEStatus'] = $request->TDEStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDBInstanceTDE',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDBInstanceTDEResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the Transparent Data Encryption (TDE) status of a MongoDB instance.
     *
     * @remarks
     * Transparent Data Encryption (TDE) performs real-time I/O encryption and decryption on data files. Data is encrypted before it is written to the disk and decrypted when it is read from the disk into the memory. For more information, see [Configure TDE](https://help.aliyun.com/document_detail/131048.html).
     * > You cannot disable TDE after it is enabled.
     * When you call this operation, the instance must meet the following requirements:
     * - The instance is a replica set instance or a sharded cluster instance.
     * - The storage engine of the instance is WiredTiger.
     * - The storage type of the instance is local disk.
     * - The database version of the instance is 4.0 or 4.2. If the database version is earlier than 4.0, you can call the [UpgradeDBInstanceEngineVersion](https://help.aliyun.com/document_detail/67608.html) operation to upgrade the database version.
     *
     * @param request - ModifyDBInstanceTDERequest
     *
     * @returns ModifyDBInstanceTDEResponse
     *
     * @param ModifyDBInstanceTDERequest $request
     *
     * @return ModifyDBInstanceTDEResponse
     */
    public function modifyDBInstanceTDE($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDBInstanceTDEWithOptions($request, $runtime);
    }

    /**
     * Modifies the global IP whitelist template associated with an ApsaraDB for MongoDB instance.
     *
     * @param request - ModifyGlobalSecurityIPGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGlobalSecurityIPGroupResponse
     *
     * @param ModifyGlobalSecurityIPGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyGlobalSecurityIPGroupResponse
     */
    public function modifyGlobalSecurityIPGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->GIpList) {
            @$query['GIpList'] = $request->GIpList;
        }

        if (null !== $request->globalIgName) {
            @$query['GlobalIgName'] = $request->globalIgName;
        }

        if (null !== $request->globalSecurityGroupId) {
            @$query['GlobalSecurityGroupId'] = $request->globalSecurityGroupId;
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
            'action' => 'ModifyGlobalSecurityIPGroup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGlobalSecurityIPGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the global IP whitelist template associated with an ApsaraDB for MongoDB instance.
     *
     * @param request - ModifyGlobalSecurityIPGroupRequest
     *
     * @returns ModifyGlobalSecurityIPGroupResponse
     *
     * @param ModifyGlobalSecurityIPGroupRequest $request
     *
     * @return ModifyGlobalSecurityIPGroupResponse
     */
    public function modifyGlobalSecurityIPGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGlobalSecurityIPGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the name of a global IP whitelist template associated with an ApsaraDB for MongoDB instance.
     *
     * @param request - ModifyGlobalSecurityIPGroupNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGlobalSecurityIPGroupNameResponse
     *
     * @param ModifyGlobalSecurityIPGroupNameRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ModifyGlobalSecurityIPGroupNameResponse
     */
    public function modifyGlobalSecurityIPGroupNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->globalIgName) {
            @$query['GlobalIgName'] = $request->globalIgName;
        }

        if (null !== $request->globalSecurityGroupId) {
            @$query['GlobalSecurityGroupId'] = $request->globalSecurityGroupId;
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
            'action' => 'ModifyGlobalSecurityIPGroupName',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGlobalSecurityIPGroupNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the name of a global IP whitelist template associated with an ApsaraDB for MongoDB instance.
     *
     * @param request - ModifyGlobalSecurityIPGroupNameRequest
     *
     * @returns ModifyGlobalSecurityIPGroupNameResponse
     *
     * @param ModifyGlobalSecurityIPGroupNameRequest $request
     *
     * @return ModifyGlobalSecurityIPGroupNameResponse
     */
    public function modifyGlobalSecurityIPGroupName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGlobalSecurityIPGroupNameWithOptions($request, $runtime);
    }

    /**
     * Modifies the mapping between a global whitelist template and an ApsaraDB for MongoDB instance.
     *
     * @param request - ModifyGlobalSecurityIPGroupRelationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGlobalSecurityIPGroupRelationResponse
     *
     * @param ModifyGlobalSecurityIPGroupRelationRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return ModifyGlobalSecurityIPGroupRelationResponse
     */
    public function modifyGlobalSecurityIPGroupRelationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBClusterId) {
            @$query['DBClusterId'] = $request->DBClusterId;
        }

        if (null !== $request->globalSecurityGroupId) {
            @$query['GlobalSecurityGroupId'] = $request->globalSecurityGroupId;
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
            'action' => 'ModifyGlobalSecurityIPGroupRelation',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGlobalSecurityIPGroupRelationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the mapping between a global whitelist template and an ApsaraDB for MongoDB instance.
     *
     * @param request - ModifyGlobalSecurityIPGroupRelationRequest
     *
     * @returns ModifyGlobalSecurityIPGroupRelationResponse
     *
     * @param ModifyGlobalSecurityIPGroupRelationRequest $request
     *
     * @return ModifyGlobalSecurityIPGroupRelationResponse
     */
    public function modifyGlobalSecurityIPGroupRelation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGlobalSecurityIPGroupRelationWithOptions($request, $runtime);
    }

    /**
     * Configures auto-renewal for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation applies only to subscription instances.
     * > Auto-renewal payments are deducted 9 days before the service expires. Make sure that your account balance is sufficient.
     *
     * @param request - ModifyInstanceAutoRenewalAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstanceAutoRenewalAttributeResponse
     *
     * @param ModifyInstanceAutoRenewalAttributeRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ModifyInstanceAutoRenewalAttributeResponse
     */
    public function modifyInstanceAutoRenewalAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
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
            'action' => 'ModifyInstanceAutoRenewalAttribute',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstanceAutoRenewalAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures auto-renewal for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation applies only to subscription instances.
     * > Auto-renewal payments are deducted 9 days before the service expires. Make sure that your account balance is sufficient.
     *
     * @param request - ModifyInstanceAutoRenewalAttributeRequest
     *
     * @returns ModifyInstanceAutoRenewalAttributeResponse
     *
     * @param ModifyInstanceAutoRenewalAttributeRequest $request
     *
     * @return ModifyInstanceAutoRenewalAttributeResponse
     */
    public function modifyInstanceAutoRenewalAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstanceAutoRenewalAttributeWithOptions($request, $runtime);
    }

    /**
     * Disables password-free access over Virtual Private Cloud (VPC) for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * Before you call this operation, make sure that the ApsaraDB for MongoDB instance meets the following requirements:
     * - The instance is a replica set or sharded cluster instance.
     * - The database engine version of the instance is 4.0 (with the minor version of mongodb_20190408_3.0.11 or later) or 4.2. You can call the [DescribeDBInstanceAttribute](https://help.aliyun.com/document_detail/62010.html) operation to view the database engine version of the instance. If necessary, you can call the [UpgradeDBInstanceEngineVersion](https://help.aliyun.com/document_detail/67608.html) operation to upgrade the database engine version of the instance.
     * - The network type of the instance must be VPC. If the network type of the instance is classic network, you must call the [ModifyDBInstanceNetworkType](https://help.aliyun.com/document_detail/62138.html) operation to change the network type to VPC.
     * - You can only disable but not enable password-free access over VPC.
     *
     * @param request - ModifyInstanceVpcAuthModeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstanceVpcAuthModeResponse
     *
     * @param ModifyInstanceVpcAuthModeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyInstanceVpcAuthModeResponse
     */
    public function modifyInstanceVpcAuthModeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->vpcAuthMode) {
            @$query['VpcAuthMode'] = $request->vpcAuthMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyInstanceVpcAuthMode',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstanceVpcAuthModeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables password-free access over Virtual Private Cloud (VPC) for an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * Before you call this operation, make sure that the ApsaraDB for MongoDB instance meets the following requirements:
     * - The instance is a replica set or sharded cluster instance.
     * - The database engine version of the instance is 4.0 (with the minor version of mongodb_20190408_3.0.11 or later) or 4.2. You can call the [DescribeDBInstanceAttribute](https://help.aliyun.com/document_detail/62010.html) operation to view the database engine version of the instance. If necessary, you can call the [UpgradeDBInstanceEngineVersion](https://help.aliyun.com/document_detail/67608.html) operation to upgrade the database engine version of the instance.
     * - The network type of the instance must be VPC. If the network type of the instance is classic network, you must call the [ModifyDBInstanceNetworkType](https://help.aliyun.com/document_detail/62138.html) operation to change the network type to VPC.
     * - You can only disable but not enable password-free access over VPC.
     *
     * @param request - ModifyInstanceVpcAuthModeRequest
     *
     * @returns ModifyInstanceVpcAuthModeResponse
     *
     * @param ModifyInstanceVpcAuthModeRequest $request
     *
     * @return ModifyInstanceVpcAuthModeResponse
     */
    public function modifyInstanceVpcAuthMode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstanceVpcAuthModeWithOptions($request, $runtime);
    }

    /**
     * Modifies the specifications and storage space of nodes in an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * > This operation is applicable only to sharded cluster instances.
     *
     * @param request - ModifyNodeSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNodeSpecResponse
     *
     * @param ModifyNodeSpecRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyNodeSpecResponse
     */
    public function modifyNodeSpecWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alignPrimaryZone) {
            @$query['AlignPrimaryZone'] = $request->alignPrimaryZone;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->fromApp) {
            @$query['FromApp'] = $request->fromApp;
        }

        if (null !== $request->nodeClass) {
            @$query['NodeClass'] = $request->nodeClass;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->nodeStorage) {
            @$query['NodeStorage'] = $request->nodeStorage;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->readonlyReplicas) {
            @$query['ReadonlyReplicas'] = $request->readonlyReplicas;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->switchTime) {
            @$query['SwitchTime'] = $request->switchTime;
        }

        if (null !== $request->targetHiddenZoneId) {
            @$query['TargetHiddenZoneId'] = $request->targetHiddenZoneId;
        }

        if (null !== $request->targetSecondaryZoneId) {
            @$query['TargetSecondaryZoneId'] = $request->targetSecondaryZoneId;
        }

        if (null !== $request->targetVswitchId) {
            @$query['TargetVswitchId'] = $request->targetVswitchId;
        }

        if (null !== $request->targetZoneId) {
            @$query['TargetZoneId'] = $request->targetZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNodeSpec',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNodeSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the specifications and storage space of nodes in an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * > This operation is applicable only to sharded cluster instances.
     *
     * @param request - ModifyNodeSpecRequest
     *
     * @returns ModifyNodeSpecResponse
     *
     * @param ModifyNodeSpecRequest $request
     *
     * @return ModifyNodeSpecResponse
     */
    public function modifyNodeSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNodeSpecWithOptions($request, $runtime);
    }

    /**
     * Modifies the configurations of one or more Mongos or shard nodes in an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to ApsaraDB for MongoDB sharded cluster instances.
     * When you perform batch operations to upgrade or decrease the quota for multiple sharded cluster instances, the target specifications are subject to certain constraints. For example, during storage capacity expansion, the target capacity must be greater than or equal to the current capacity. If the specifications of multiple sharded cluster instances are inconsistent, the system randomly selects the specifications of one sharded cluster instance to construct the constraint conditions, which may result in the failure to upgrade or decrease the quota. If the batch upgrade or decrease the quota cannot be performed normally, we recommend that you use the ModifyNodeSpec operation to Upgrade/Downgrade a single sharded cluster instance.
     *
     * @param request - ModifyNodeSpecBatchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNodeSpecBatchResponse
     *
     * @param ModifyNodeSpecBatchRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyNodeSpecBatchResponse
     */
    public function modifyNodeSpecBatchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alignPrimaryZone) {
            @$query['AlignPrimaryZone'] = $request->alignPrimaryZone;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->nodesInfo) {
            @$query['NodesInfo'] = $request->nodesInfo;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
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

        if (null !== $request->targetHiddenZoneId) {
            @$query['TargetHiddenZoneId'] = $request->targetHiddenZoneId;
        }

        if (null !== $request->targetSecondaryZoneId) {
            @$query['TargetSecondaryZoneId'] = $request->targetSecondaryZoneId;
        }

        if (null !== $request->targetVswitchId) {
            @$query['TargetVswitchId'] = $request->targetVswitchId;
        }

        if (null !== $request->targetZoneId) {
            @$query['TargetZoneId'] = $request->targetZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNodeSpecBatch',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNodeSpecBatchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configurations of one or more Mongos or shard nodes in an ApsaraDB for MongoDB sharded cluster instance.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to ApsaraDB for MongoDB sharded cluster instances.
     * When you perform batch operations to upgrade or decrease the quota for multiple sharded cluster instances, the target specifications are subject to certain constraints. For example, during storage capacity expansion, the target capacity must be greater than or equal to the current capacity. If the specifications of multiple sharded cluster instances are inconsistent, the system randomly selects the specifications of one sharded cluster instance to construct the constraint conditions, which may result in the failure to upgrade or decrease the quota. If the batch upgrade or decrease the quota cannot be performed normally, we recommend that you use the ModifyNodeSpec operation to Upgrade/Downgrade a single sharded cluster instance.
     *
     * @param request - ModifyNodeSpecBatchRequest
     *
     * @returns ModifyNodeSpecBatchResponse
     *
     * @param ModifyNodeSpecBatchRequest $request
     *
     * @return ModifyNodeSpecBatchResponse
     */
    public function modifyNodeSpecBatch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNodeSpecBatchWithOptions($request, $runtime);
    }

    /**
     * Modifies the parameters of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - When you call this operation, the instance status must be running.
     * - If you call this operation to modify specific instance parameters that require a restart to take effect, the instance is automatically restarted after the operation is called. You can call the [DescribeParameterTemplates](https://help.aliyun.com/document_detail/67618.html) operation to identify which parameters require an instance restart to take effect after modification.
     *
     * @param request - ModifyParametersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyParametersResponse
     *
     * @param ModifyParametersRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ModifyParametersResponse
     */
    public function modifyParametersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->parameters) {
            @$query['Parameters'] = $request->parameters;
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

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyParameters',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyParametersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the parameters of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - When you call this operation, the instance status must be running.
     * - If you call this operation to modify specific instance parameters that require a restart to take effect, the instance is automatically restarted after the operation is called. You can call the [DescribeParameterTemplates](https://help.aliyun.com/document_detail/67618.html) operation to identify which parameters require an instance restart to take effect after modification.
     *
     * @param request - ModifyParametersRequest
     *
     * @returns ModifyParametersResponse
     *
     * @param ModifyParametersRequest $request
     *
     * @return ModifyParametersResponse
     */
    public function modifyParameters($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyParametersWithOptions($request, $runtime);
    }

    /**
     * Moves an ApsaraDB for MongoDB instance to a specified resource group.
     *
     * @remarks
     * Resource Management allows you to build an organizational structure for resources based on your business requirements. You can use resource directories, folders, accounts, and resource groups to hierarchically organize and manage resources. For more information, see [What is Resource Management?](https://help.aliyun.com/document_detail/94475.html)
     *
     * @param request - ModifyResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyResourceGroupResponse
     *
     * @param ModifyResourceGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyResourceGroupResponse
     */
    public function modifyResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'ModifyResourceGroup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves an ApsaraDB for MongoDB instance to a specified resource group.
     *
     * @remarks
     * Resource Management allows you to build an organizational structure for resources based on your business requirements. You can use resource directories, folders, accounts, and resource groups to hierarchically organize and manage resources. For more information, see [What is Resource Management?](https://help.aliyun.com/document_detail/94475.html)
     *
     * @param request - ModifyResourceGroupRequest
     *
     * @returns ModifyResourceGroupResponse
     *
     * @param ModifyResourceGroupRequest $request
     *
     * @return ModifyResourceGroupResponse
     */
    public function modifyResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the ECS security group bound to an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * > For a sharded cluster instance, the bound ECS security group takes effect only for mongos nodes.
     *
     * @param request - ModifySecurityGroupConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySecurityGroupConfigurationResponse
     *
     * @param ModifySecurityGroupConfigurationRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ModifySecurityGroupConfigurationResponse
     */
    public function modifySecurityGroupConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->securityGroupId) {
            @$query['SecurityGroupId'] = $request->securityGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySecurityGroupConfiguration',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySecurityGroupConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the ECS security group bound to an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * > For a sharded cluster instance, the bound ECS security group takes effect only for mongos nodes.
     *
     * @param request - ModifySecurityGroupConfigurationRequest
     *
     * @returns ModifySecurityGroupConfigurationResponse
     *
     * @param ModifySecurityGroupConfigurationRequest $request
     *
     * @return ModifySecurityGroupConfigurationResponse
     */
    public function modifySecurityGroupConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySecurityGroupConfigurationWithOptions($request, $runtime);
    }

    /**
     * Modifies the IP whitelist of a MongoDB instance.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->modifyMode) {
            @$query['ModifyMode'] = $request->modifyMode;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->securityIpGroupAttribute) {
            @$query['SecurityIpGroupAttribute'] = $request->securityIpGroupAttribute;
        }

        if (null !== $request->securityIpGroupName) {
            @$query['SecurityIpGroupName'] = $request->securityIpGroupName;
        }

        if (null !== $request->securityIps) {
            @$query['SecurityIps'] = $request->securityIps;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySecurityIps',
            'version' => '2015-12-01',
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
     * Modifies the IP whitelist of a MongoDB instance.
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
     * Modifies the SRV endpoint of a MongoDB instance.
     *
     * @remarks
     * Applicable only to cloud disk replica set instances and cloud disk sharded cluster instances. Before calling this operation, ensure that an SRV address is assigned to the target instance. For newly created instances, call AllocateDBInstanceSrvNetworkAddress first to assign an SRV address. Also, ensure that the instance is in the Running state. You can verify this by checking the DBInstanceStatus field returned by DescribeDBInstanceAttribute.
     *
     * @param request - ModifySrvNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySrvNetworkAddressResponse
     *
     * @param ModifySrvNetworkAddressRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifySrvNetworkAddressResponse
     */
    public function modifySrvNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionType) {
            @$query['ConnectionType'] = $request->connectionType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->newConnectionString) {
            @$query['NewConnectionString'] = $request->newConnectionString;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ModifySrvNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySrvNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the SRV endpoint of a MongoDB instance.
     *
     * @remarks
     * Applicable only to cloud disk replica set instances and cloud disk sharded cluster instances. Before calling this operation, ensure that an SRV address is assigned to the target instance. For newly created instances, call AllocateDBInstanceSrvNetworkAddress first to assign an SRV address. Also, ensure that the instance is in the Running state. You can verify this by checking the DBInstanceStatus field returned by DescribeDBInstanceAttribute.
     *
     * @param request - ModifySrvNetworkAddressRequest
     *
     * @returns ModifySrvNetworkAddressResponse
     *
     * @param ModifySrvNetworkAddressRequest $request
     *
     * @return ModifySrvNetworkAddressResponse
     */
    public function modifySrvNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySrvNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Modifies the task information in the task center.
     *
     * @remarks
     * Performs Related operations based on the current status of the node. Supported operations are identified based on the actionInfo of the node obtained from the API.
     *
     * @param request - ModifyTaskInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyTaskInfoResponse
     *
     * @param ModifyTaskInfoRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyTaskInfoResponse
     */
    public function modifyTaskInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionParams) {
            @$query['ActionParams'] = $request->actionParams;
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

        if (null !== $request->stepName) {
            @$query['StepName'] = $request->stepName;
        }

        if (null !== $request->taskAction) {
            @$query['TaskAction'] = $request->taskAction;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyTaskInfo',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyTaskInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the task information in the task center.
     *
     * @remarks
     * Performs Related operations based on the current status of the node. Supported operations are identified based on the actionInfo of the node obtained from the API.
     *
     * @param request - ModifyTaskInfoRequest
     *
     * @returns ModifyTaskInfoResponse
     *
     * @param ModifyTaskInfoRequest $request
     *
     * @return ModifyTaskInfoResponse
     */
    public function modifyTaskInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyTaskInfoWithOptions($request, $runtime);
    }

    /**
     * Releases the internal endpoint of a shard or ConfigServer node in a sharded cluster instance.
     *
     * @remarks
     * - Releases the internal endpoint of a shard or ConfigServer node in a sharded cluster instance. For more information, see [Release the endpoint of a shard or ConfigServer node](https://help.aliyun.com/document_detail/134067.html).
     * - To release the public endpoint of a shard or ConfigServer node in a sharded cluster instance, call the [ReleasePublicNetworkAddress](https://help.aliyun.com/document_detail/67604.html) operation.
     * - Prerequisites: The instance must be in the Running state. You can call the DescribeDBInstanceAttribute operation and check the DBInstanceStatus field to confirm the state. After you call an operation that changes the instance state, such as AllocateNodePrivateNetworkAddress, wait until the instance returns to the Running state before you call this operation.
     *
     * @param request - ReleaseNodePrivateNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseNodePrivateNetworkAddressResponse
     *
     * @param ReleaseNodePrivateNetworkAddressRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ReleaseNodePrivateNetworkAddressResponse
     */
    public function releaseNodePrivateNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionType) {
            @$query['ConnectionType'] = $request->connectionType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->networkType) {
            @$query['NetworkType'] = $request->networkType;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ReleaseNodePrivateNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseNodePrivateNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases the internal endpoint of a shard or ConfigServer node in a sharded cluster instance.
     *
     * @remarks
     * - Releases the internal endpoint of a shard or ConfigServer node in a sharded cluster instance. For more information, see [Release the endpoint of a shard or ConfigServer node](https://help.aliyun.com/document_detail/134067.html).
     * - To release the public endpoint of a shard or ConfigServer node in a sharded cluster instance, call the [ReleasePublicNetworkAddress](https://help.aliyun.com/document_detail/67604.html) operation.
     * - Prerequisites: The instance must be in the Running state. You can call the DescribeDBInstanceAttribute operation and check the DBInstanceStatus field to confirm the state. After you call an operation that changes the instance state, such as AllocateNodePrivateNetworkAddress, wait until the instance returns to the Running state before you call this operation.
     *
     * @param request - ReleaseNodePrivateNetworkAddressRequest
     *
     * @returns ReleaseNodePrivateNetworkAddressResponse
     *
     * @param ReleaseNodePrivateNetworkAddressRequest $request
     *
     * @return ReleaseNodePrivateNetworkAddressResponse
     */
    public function releaseNodePrivateNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseNodePrivateNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Releases the public endpoint of an ApsaraDB for MongoDB instance.
     *
     * @param request - ReleasePublicNetworkAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleasePublicNetworkAddressResponse
     *
     * @param ReleasePublicNetworkAddressRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ReleasePublicNetworkAddressResponse
     */
    public function releasePublicNetworkAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionType) {
            @$query['ConnectionType'] = $request->connectionType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ReleasePublicNetworkAddress',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleasePublicNetworkAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases the public endpoint of an ApsaraDB for MongoDB instance.
     *
     * @param request - ReleasePublicNetworkAddressRequest
     *
     * @returns ReleasePublicNetworkAddressResponse
     *
     * @param ReleasePublicNetworkAddressRequest $request
     *
     * @return ReleasePublicNetworkAddressResponse
     */
    public function releasePublicNetworkAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releasePublicNetworkAddressWithOptions($request, $runtime);
    }

    /**
     * Renews a subscription ApsaraDB for MongoDB instance.
     *
     * @remarks
     * <props="china">Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product#/mongodb/detail) of ApsaraDB for MongoDB.
     * <props="intl">Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to subscription instances.
     *
     * @param request - RenewDBInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewDBInstanceResponse
     *
     * @param RenewDBInstanceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RenewDBInstanceResponse
     */
    public function renewDBInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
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
            'action' => 'RenewDBInstance',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewDBInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews a subscription ApsaraDB for MongoDB instance.
     *
     * @remarks
     * <props="china">Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product#/mongodb/detail) of ApsaraDB for MongoDB.
     * <props="intl">Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * This operation is applicable only to subscription instances.
     *
     * @param request - RenewDBInstanceRequest
     *
     * @returns RenewDBInstanceResponse
     *
     * @param RenewDBInstanceRequest $request
     *
     * @return RenewDBInstanceResponse
     */
    public function renewDBInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewDBInstanceWithOptions($request, $runtime);
    }

    /**
     * Resets the password of a database account in an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - **Asynchronous operation**: Returns a `RequestId` to indicate that the request is accepted.
     * - The backend verifies whether the account exists. For accounts in the database, the system queries the accounts table. For accounts outside the database, the system queries the instance directly by using a fail-closed mechanism. If the account does not exist or the `DBName` does not match the actual database where the account resides, `InvalidAccountName.NotFound` is returned.
     * - System account handling: The password of the `root` account can be reset. This is a standard feature, and accounts in the database follow the original path. In scenarios outside the database, requests to reset the password of the `root` account or accounts with the `__cloud` prefix are rejected, and `IncorrectDBInstanceAccountMode` is returned.
     * - For sharded cluster instances, `CharacterType` is **required** and must be set to `db` or `cs`. If you set this parameter to `normal` or leave it empty, `InvalidCharacterType` is returned.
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

        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBName) {
            @$query['DBName'] = $request->DBName;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'ResetAccountPassword',
            'version' => '2015-12-01',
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
     * Resets the password of a database account in an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * - **Asynchronous operation**: Returns a `RequestId` to indicate that the request is accepted.
     * - The backend verifies whether the account exists. For accounts in the database, the system queries the accounts table. For accounts outside the database, the system queries the instance directly by using a fail-closed mechanism. If the account does not exist or the `DBName` does not match the actual database where the account resides, `InvalidAccountName.NotFound` is returned.
     * - System account handling: The password of the `root` account can be reset. This is a standard feature, and accounts in the database follow the original path. In scenarios outside the database, requests to reset the password of the `root` account or accounts with the `__cloud` prefix are rejected, and `IncorrectDBInstanceAccountMode` is returned.
     * - For sharded cluster instances, `CharacterType` is **required** and must be set to `db` or `cs`. If you set this parameter to `normal` or leave it empty, `InvalidCharacterType` is returned.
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
     * Restarts a MongoDB instance.
     *
     * @remarks
     * You can call this operation to restart an instance or a specific shard or mongos node in a sharded cluster instance.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->parallelRestartMongos) {
            @$query['ParallelRestartMongos'] = $request->parallelRestartMongos;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartDBInstance',
            'version' => '2015-12-01',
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
     * Restarts a MongoDB instance.
     *
     * @remarks
     * You can call this operation to restart an instance or a specific shard or mongos node in a sharded cluster instance.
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
     * Restarts a single node of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * Limits:
     * * The instance is in the running state.
     * * The instance is a standard replica set or sharded cluster instance.
     *
     * @param request - RestartNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartNodeResponse
     *
     * @param RestartNodeRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return RestartNodeResponse
     */
    public function restartNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartNode',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts a single node of an ApsaraDB for MongoDB instance.
     *
     * @remarks
     * Limits:
     * * The instance is in the running state.
     * * The instance is a standard replica set or sharded cluster instance.
     *
     * @param request - RestartNodeRequest
     *
     * @returns RestartNodeResponse
     *
     * @param RestartNodeRequest $request
     *
     * @return RestartNodeResponse
     */
    public function restartNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartNodeWithOptions($request, $runtime);
    }

    /**
     * Switches the primary and secondary nodes of a MongoDB instance.
     *
     * @remarks
     * When you invoke this operation, the required instance status is Running.
     * > - This operation is applicable to replica set instances and sharded cluster instances. Standalone instances are not supported.
     * > - For a replica set instance, the switchover is performed at the instance level. For a sharded cluster instance, the switchover is performed at the shard level.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->nodeId) {
            @$query['NodeId'] = $request->nodeId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->roleIds) {
            @$query['RoleIds'] = $request->roleIds;
        }

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SwitchDBInstanceHA',
            'version' => '2015-12-01',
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
     * Switches the primary and secondary nodes of a MongoDB instance.
     *
     * @remarks
     * When you invoke this operation, the required instance status is Running.
     * > - This operation is applicable to replica set instances and sharded cluster instances. Standalone instances are not supported.
     * > - For a replica set instance, the switchover is performed at the instance level. For a sharded cluster instance, the switchover is performed at the shard level.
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
     * Binds tags to ApsaraDB for MongoDB instances.
     *
     * @remarks
     * If you have a large number of instances, you can create multiple tags, bind the tags to the instances, and filter the instances by tag.
     * - A tag consists of a key and a value. Each key must be unique in a region for an Alibaba Cloud account. Different keys can be mapped to the same value.
     * - If the tag that you specify does not exist, this tag is automatically created and bound to the specified instance.
     * - If a tag that has the same key is already bound to the instance, the new tag overwrites the existing tag.
     * - You can bind up to 20 tags to each instance.
     * - You can bind tags to up to 50 instances each time you call the operation.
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
        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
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
            'version' => '2015-12-01',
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
     * Binds tags to ApsaraDB for MongoDB instances.
     *
     * @remarks
     * If you have a large number of instances, you can create multiple tags, bind the tags to the instances, and filter the instances by tag.
     * - A tag consists of a key and a value. Each key must be unique in a region for an Alibaba Cloud account. Different keys can be mapped to the same value.
     * - If the tag that you specify does not exist, this tag is automatically created and bound to the specified instance.
     * - If a tag that has the same key is already bound to the instance, the new tag overwrites the existing tag.
     * - You can bind up to 20 tags to each instance.
     * - You can bind tags to up to 50 instances each time you call the operation.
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
     * Switches the backup mode of an ApsaraDB for MongoDB sharded cluster instance to cluster backup mode. After the switch to cluster backup mode, the instance supports high-frequency backups.
     *
     * @remarks
     * - The ApsaraDB for MongoDB database instance must be a sharded cluster instance, run major version 4.4 or later, and use the ESSD standard SSD storage pattern.
     * - Only instances created before October 19, 2023 need to execute this operation to switch to the cluster backup mode. Sharded cluster instances with cloud disks created on or after October 19, 2023 use the cluster backup mode by default.
     *
     * @param request - TransferClusterBackupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransferClusterBackupResponse
     *
     * @param TransferClusterBackupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return TransferClusterBackupResponse
     */
    public function transferClusterBackupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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
            'action' => 'TransferClusterBackup',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransferClusterBackupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches the backup mode of an ApsaraDB for MongoDB sharded cluster instance to cluster backup mode. After the switch to cluster backup mode, the instance supports high-frequency backups.
     *
     * @remarks
     * - The ApsaraDB for MongoDB database instance must be a sharded cluster instance, run major version 4.4 or later, and use the ESSD standard SSD storage pattern.
     * - Only instances created before October 19, 2023 need to execute this operation to switch to the cluster backup mode. Sharded cluster instances with cloud disks created on or after October 19, 2023 use the cluster backup mode by default.
     *
     * @param request - TransferClusterBackupRequest
     *
     * @returns TransferClusterBackupResponse
     *
     * @param TransferClusterBackupRequest $request
     *
     * @return TransferClusterBackupResponse
     */
    public function transferClusterBackup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transferClusterBackupWithOptions($request, $runtime);
    }

    /**
     * Migrates an instance from the local disk architecture to the cloud disk architecture.
     *
     * @remarks
     * Invokes the TransformDBInstanceToEcs operation to perform the instance migration of an ApsaraDB for MongoDB database instance from the local disk architecture to the cloud disk (ECS) architecture. Returns the order ID upon successful migration.
     * > - Only pay-as-you-go instances are supported.
     *
     * @param request - TransformDBInstanceToEcsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransformDBInstanceToEcsResponse
     *
     * @param TransformDBInstanceToEcsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return TransformDBInstanceToEcsResponse
     */
    public function transformDBInstanceToEcsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->DBInstanceStorageType) {
            @$query['DBInstanceStorageType'] = $request->DBInstanceStorageType;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->storage) {
            @$query['Storage'] = $request->storage;
        }

        if (null !== $request->targetClass) {
            @$query['TargetClass'] = $request->targetClass;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TransformDBInstanceToEcs',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransformDBInstanceToEcsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates an instance from the local disk architecture to the cloud disk architecture.
     *
     * @remarks
     * Invokes the TransformDBInstanceToEcs operation to perform the instance migration of an ApsaraDB for MongoDB database instance from the local disk architecture to the cloud disk (ECS) architecture. Returns the order ID upon successful migration.
     * > - Only pay-as-you-go instances are supported.
     *
     * @param request - TransformDBInstanceToEcsRequest
     *
     * @returns TransformDBInstanceToEcsResponse
     *
     * @param TransformDBInstanceToEcsRequest $request
     *
     * @return TransformDBInstanceToEcsResponse
     */
    public function transformDBInstanceToEcs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transformDBInstanceToEcsWithOptions($request, $runtime);
    }

    /**
     * Converts the billing method of an ApsaraDB for MongoDB instance from pay-as-you-go to subscription, or from subscription to pay-as-you-go.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB before you call this operation.
     * When you call this operation, the instance must meet the following requirements:
     * - The instance is in the Running state.
     * - The instance does not have unpaid orders for changing the billing method.
     * - The instance type is not a legacy instance type (no longer available for sale). For more information about legacy instance types, see [Instance types](https://help.aliyun.com/document_detail/57141.html).
     * > To change the billing method of an instance of a legacy instance type, call the [ModifyDBInstanceSpec](https://help.aliyun.com/document_detail/61816.html) or [ModifyNodeSpec](https://help.aliyun.com/document_detail/61923.html) operation to change the instance type first.
     *
     * @param request - TransformInstanceChargeTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransformInstanceChargeTypeResponse
     *
     * @param TransformInstanceChargeTypeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return TransformInstanceChargeTypeResponse
     */
    public function transformInstanceChargeTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->pricingCycle) {
            @$query['PricingCycle'] = $request->pricingCycle;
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
            'action' => 'TransformInstanceChargeType',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransformInstanceChargeTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts the billing method of an ApsaraDB for MongoDB instance from pay-as-you-go to subscription, or from subscription to pay-as-you-go.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB before you call this operation.
     * When you call this operation, the instance must meet the following requirements:
     * - The instance is in the Running state.
     * - The instance does not have unpaid orders for changing the billing method.
     * - The instance type is not a legacy instance type (no longer available for sale). For more information about legacy instance types, see [Instance types](https://help.aliyun.com/document_detail/57141.html).
     * > To change the billing method of an instance of a legacy instance type, call the [ModifyDBInstanceSpec](https://help.aliyun.com/document_detail/61816.html) or [ModifyNodeSpec](https://help.aliyun.com/document_detail/61923.html) operation to change the instance type first.
     *
     * @param request - TransformInstanceChargeTypeRequest
     *
     * @returns TransformInstanceChargeTypeResponse
     *
     * @param TransformInstanceChargeTypeRequest $request
     *
     * @return TransformInstanceChargeTypeResponse
     */
    public function transformInstanceChargeType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transformInstanceChargeTypeWithOptions($request, $runtime);
    }

    /**
     * Converts a pay-as-you-go ApsaraDB for MongoDB instance to a subscription instance.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * Subscription instances cannot be converted to pay-as-you-go instances. Proceed with caution to avoid wasting resources.
     * When you call this operation, the instance must meet the following conditions:
     * - The instance status is Running.
     * - The billing method of the instance is pay-as-you-go.
     * - The instance does not have unpaid orders for converting to a subscription instance.
     * - The instance type is not a legacy instance type (no longer available for sale). For a list of legacy instance types, see [Instance types](https://help.aliyun.com/document_detail/57141.html).
     * > To convert an instance of a legacy instance type to a subscription instance, call the [ModifyDBInstanceSpec](https://help.aliyun.com/document_detail/61816.html) or [ModifyNodeSpec](https://help.aliyun.com/document_detail/61923.html) operation to change the instance type first.
     *
     * @param request - TransformToPrePaidRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransformToPrePaidResponse
     *
     * @param TransformToPrePaidRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return TransformToPrePaidResponse
     */
    public function transformToPrePaidWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->businessInfo) {
            @$query['BusinessInfo'] = $request->businessInfo;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->couponNo) {
            @$query['CouponNo'] = $request->couponNo;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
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
            'action' => 'TransformToPrePaid',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransformToPrePaidResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts a pay-as-you-go ApsaraDB for MongoDB instance to a subscription instance.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and <props="china">[pricing](https://www.aliyun.com/price/product#/mongodb/detail)<props="intl">[pricing](https://www.alibabacloud.com/zh/product/apsaradb-for-mongodb/pricing) of ApsaraDB for MongoDB.
     * Subscription instances cannot be converted to pay-as-you-go instances. Proceed with caution to avoid wasting resources.
     * When you call this operation, the instance must meet the following conditions:
     * - The instance status is Running.
     * - The billing method of the instance is pay-as-you-go.
     * - The instance does not have unpaid orders for converting to a subscription instance.
     * - The instance type is not a legacy instance type (no longer available for sale). For a list of legacy instance types, see [Instance types](https://help.aliyun.com/document_detail/57141.html).
     * > To convert an instance of a legacy instance type to a subscription instance, call the [ModifyDBInstanceSpec](https://help.aliyun.com/document_detail/61816.html) or [ModifyNodeSpec](https://help.aliyun.com/document_detail/61923.html) operation to change the instance type first.
     *
     * @param request - TransformToPrePaidRequest
     *
     * @returns TransformToPrePaidResponse
     *
     * @param TransformToPrePaidRequest $request
     *
     * @return TransformToPrePaidResponse
     */
    public function transformToPrePaid($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transformToPrePaidWithOptions($request, $runtime);
    }

    /**
     * Removes a tag if the tag is not added to another instance.
     *
     * @remarks
     * >
     * - You can remove up to 20 tags at a time.
     * - If you remove a tag from all instances, the tag is automatically deleted.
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

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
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
            'version' => '2015-12-01',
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
     * Removes a tag if the tag is not added to another instance.
     *
     * @remarks
     * >
     * - You can remove up to 20 tags at a time.
     * - If you remove a tag from all instances, the tag is automatically deleted.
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
     * Upgrades the database version of a MongoDB instance.
     *
     * @remarks
     * When you invoke this operation, the instance status must be Running.
     * > - The storage DPI engine of the instance imposes constraints on the selection of database versions. For details, see [MongoDB database version upgrade instructions](https://help.aliyun.com/document_detail/398673.html). You can also invoke the [DescribeAvailableEngineVersion](https://help.aliyun.com/document_detail/141355.html) operation to query the versions to which the instance can be upgraded.
     * > - After you upgrade the database version, you cannot downgrade it.
     * > - During the upgrade procedure, the instance is automatically restarted two or three times. Make sure that you execute the upgrade during off-peak hours.
     *
     * @param request - UpgradeDBInstanceEngineVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeDBInstanceEngineVersionResponse
     *
     * @param UpgradeDBInstanceEngineVersionRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return UpgradeDBInstanceEngineVersionResponse
     */
    public function upgradeDBInstanceEngineVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->engineVersion) {
            @$query['EngineVersion'] = $request->engineVersion;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeDBInstanceEngineVersion',
            'version' => '2015-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeDBInstanceEngineVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the database version of a MongoDB instance.
     *
     * @remarks
     * When you invoke this operation, the instance status must be Running.
     * > - The storage DPI engine of the instance imposes constraints on the selection of database versions. For details, see [MongoDB database version upgrade instructions](https://help.aliyun.com/document_detail/398673.html). You can also invoke the [DescribeAvailableEngineVersion](https://help.aliyun.com/document_detail/141355.html) operation to query the versions to which the instance can be upgraded.
     * > - After you upgrade the database version, you cannot downgrade it.
     * > - During the upgrade procedure, the instance is automatically restarted two or three times. Make sure that you execute the upgrade during off-peak hours.
     *
     * @param request - UpgradeDBInstanceEngineVersionRequest
     *
     * @returns UpgradeDBInstanceEngineVersionResponse
     *
     * @param UpgradeDBInstanceEngineVersionRequest $request
     *
     * @return UpgradeDBInstanceEngineVersionResponse
     */
    public function upgradeDBInstanceEngineVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeDBInstanceEngineVersionWithOptions($request, $runtime);
    }

    /**
     * Upgrades the minor database version of a MongoDB instance.
     *
     * @remarks
     * When you invoke the UpgradeDBInstanceKernelVersion operation, the instance status must be Running.
     * > - The UpgradeDBInstanceKernelVersion operation applies to replica set instances and sharded cluster instances. Standalone instances are not supported.
     * > - During the upgrade procedure, the instance is restarted once. Execute this operation during off-peak hours.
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
        if (null !== $request->characterType) {
            @$query['CharacterType'] = $request->characterType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->DBInstanceId) {
            @$query['DBInstanceId'] = $request->DBInstanceId;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ownerAccount) {
            @$query['OwnerAccount'] = $request->ownerAccount;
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

        if (null !== $request->switchMode) {
            @$query['SwitchMode'] = $request->switchMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeDBInstanceKernelVersion',
            'version' => '2015-12-01',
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
     * Upgrades the minor database version of a MongoDB instance.
     *
     * @remarks
     * When you invoke the UpgradeDBInstanceKernelVersion operation, the instance status must be Running.
     * > - The UpgradeDBInstanceKernelVersion operation applies to replica set instances and sharded cluster instances. Standalone instances are not supported.
     * > - During the upgrade procedure, the instance is restarted once. Execute this operation during off-peak hours.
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
}
