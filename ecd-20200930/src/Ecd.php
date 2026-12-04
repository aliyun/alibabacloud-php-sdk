<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ActivateOfficeSiteRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ActivateOfficeSiteResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddDesktopOversoldUserGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddDesktopOversoldUserGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddDevicesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddDevicesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddFilePermissionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddFilePermissionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddFilePermissionShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddUserToDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddUserToDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddUserToDesktopOversoldUserGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AddUserToDesktopOversoldUserGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AllocateIpAddressRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AllocateIpAddressResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApplyAutoSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApplyAutoSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApplyCoordinatePrivilegeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApplyCoordinatePrivilegeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApplyCoordinationForMonitoringRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApplyCoordinationForMonitoringResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApproveFotaImageUpdateRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApproveFotaImageUpdateResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApproveFotaUpdateRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApproveFotaUpdateResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApproveOsMigrationRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ApproveOsMigrationResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AssociateIpAddressRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AssociateIpAddressResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AssociateNetworkPackageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AssociateNetworkPackageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AssociateRouteTableRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AssociateRouteTableResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AttachCenRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AttachCenResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AttachEndUserRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\AttachEndUserResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\BatchModifyEntitlementRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\BatchModifyEntitlementResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\BindConfigGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\BindConfigGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelAutoSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelAutoSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCdsFileShareLinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCdsFileShareLinkResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCoordinationForMonitoringRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCoordinationForMonitoringResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCopyImageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCopyImageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCreateImageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CancelCreateImageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CheckDcdSupportRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CheckDcdSupportResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CheckUserTagsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CheckUserTagsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CloneCenterPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CloneCenterPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ClonePolicyGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ClonePolicyGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CompleteCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CompleteCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ConfigADConnectorTrustRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ConfigADConnectorTrustResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ConfigADConnectorUserRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ConfigADConnectorUserResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CopyCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CopyCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CopyImageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CopyImageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateADConnectorDirectoryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateADConnectorDirectoryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateADConnectorOfficeSiteRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateADConnectorOfficeSiteResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateAndBindNasFileSystemRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateAndBindNasFileSystemResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateAutoSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateAutoSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateBandwidthResourcePackagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateBandwidthResourcePackagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateBlindWatermarkBucketRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateBlindWatermarkBucketResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateBundleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateBundleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCdsFileShareLinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCdsFileShareLinkResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCenterPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCenterPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCloudDriveGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCloudDriveGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCloudDriveServiceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCloudDriveServiceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCloudDriveUsersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateCloudDriveUsersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateConfigGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateConfigGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopOversoldGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopOversoldGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDesktopsShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDiskEncryptionServiceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDiskEncryptionServiceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDriveRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateDriveResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateEcdReportTaskRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateEcdReportTaskResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateForwardEntryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateForwardEntryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateImageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateImageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateNASFileSystemRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateNASFileSystemResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateNatGatewayRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateNatGatewayResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateNetworkPackageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateNetworkPackageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateOfficeSiteAcceleratorRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateOfficeSiteAcceleratorResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreatePolicyGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreatePolicyGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreatePostTransferLogToSlsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreatePostTransferLogToSlsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateQosRuleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateQosRuleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateRAMDirectoryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateRAMDirectoryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateRouteEntryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateRouteEntryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateRouteTableRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateRouteTableResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateServiceLinkedRoleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateServiceLinkedRoleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSimpleOfficeSiteRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSimpleOfficeSiteResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSnapshotRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSnapshotResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSnatEntryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSnatEntryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSubnetRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateSubnetResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateTemplateRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateTemplateResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateUserTagsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateUserTagsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateVirtualBridgeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\CreateVirtualBridgeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteAutoSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteAutoSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteBundlesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteBundlesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCenterPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCenterPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCloudDriveGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCloudDriveGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCloudDriveServicesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCloudDriveServicesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCloudDriveUsersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteCloudDriveUsersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteConfigGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteConfigGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDevicesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDevicesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDirectoriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDirectoriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDriveRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteDriveResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteEduRoomRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteEduRoomResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteForwardEntryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteForwardEntryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteImagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteImagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteNASFileSystemsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteNASFileSystemsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteNatGatewayRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteNatGatewayResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteNetworkPackagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteNetworkPackagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteOfficeSiteAcceleratorRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteOfficeSiteAcceleratorResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteOfficeSitesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteOfficeSitesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeletePolicyGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeletePolicyGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteQosRulesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteQosRulesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteRecordFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteRecordFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteRouteEntryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteRouteEntryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteRouteTableRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteRouteTableResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteSnapshotRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteSnapshotResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteSnatEntryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteSnatEntryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteSubnetRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteSubnetResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteTemplatesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteTemplatesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteUserTagsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteUserTagsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteVirtualBridgeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteVirtualBridgeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteVirtualMFADeviceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DeleteVirtualMFADeviceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeAclEntriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeAclEntriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeAutoSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeAutoSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeBundlesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeBundlesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCdsFileShareLinksRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCdsFileShareLinksResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCensRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCensResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCenterPolicyListRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCenterPolicyListResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeClientEventsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeClientEventsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDiskGroupDrivesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDiskGroupDrivesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDiskGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDiskGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDriveGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDriveGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDrivePermissionsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDrivePermissionsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDriveUsersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCloudDriveUsersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeConfigGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeConfigGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeConsoleMessagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeConsoleMessagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCustomizedListHeadersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeCustomizedListHeadersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopGroupSessionsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopGroupSessionsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopIdsByVulNamesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopIdsByVulNamesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopMetadataRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopMetadataResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopOversoldGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopOversoldGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopOversoldUserGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopOversoldUserGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopOversoldUserRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopOversoldUserResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopSessionsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopSessionsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopsInGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopsInGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopTypesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDesktopTypesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDevicesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDevicesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDirectoriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDirectoriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDrivesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeDrivesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEcdReportTasksRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEcdReportTasksResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEndUserApplyCoordinateRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeEndUserApplyCoordinateResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeFlowMetricRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeFlowMetricResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeForwardTableEntriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeForwardTableEntriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeFotaPendingDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeFotaPendingDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeFotaTasksRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeFotaTasksResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGlobalDesktopRecordsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGlobalDesktopRecordsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGlobalTimerBatchesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGlobalTimerBatchesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGlobalTimerRecordsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGlobalTimerRecordsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGuestApplicationsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeGuestApplicationsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeImageModifiedRecordsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeImageModifiedRecordsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeImagePermissionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeImagePermissionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeImagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeImagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeInvocationsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeInvocationsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeIpAddressesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeIpAddressesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeKmsKeysRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeKmsKeysResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeModificationPriceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeModificationPriceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeNASFileSystemsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeNASFileSystemsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeNatGatewaysRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeNatGatewaysResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeNetworkPackagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeNetworkPackagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSiteBridgeInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSiteBridgeInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSiteIpv6InfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSiteIpv6InfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSitesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSitesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOnlineUserCountRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOnlineUserCountResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePeripheralDriversRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePeripheralDriversResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePolicyGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePolicyGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceForCreateDesktopOversoldGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceForCreateDesktopOversoldGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceForModifyDesktopOversoldGroupSaleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceForModifyDesktopOversoldGroupSaleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceForRenewDesktopOversoldGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceForRenewDesktopOversoldGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePriceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePrinterEventsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribePrinterEventsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeQosRulesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeQosRulesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRecordFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRecordFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRecordingsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRecordingsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRefundPriceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRefundPriceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRenewalPriceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRenewalPriceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeResourceByCenterPolicyIdRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeResourceByCenterPolicyIdResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeResourcePackageQuotaRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeResourcePackageQuotaResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeResourceStatisticByRegionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeResourceStatisticByRegionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRouteEntryListRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRouteEntryListResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRouteTableListRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeRouteTableListResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSecurityGroupAttributeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSecurityGroupAttributeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSessionStatisticRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSessionStatisticResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSnapshotsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSnapshotsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSnatTableEntriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSnatTableEntriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSubnetsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeSubnetsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeTemplatesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeTemplatesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeTimerGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeTimerGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUnusualDesktopUserRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUnusualDesktopUserResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserConnectionRecordsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserConnectionRecordsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserConnectTimeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserConnectTimeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserProfilePathRulesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserProfilePathRulesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUsersInGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUsersInGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserSlsProjectRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUserSlsProjectResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUsersPasswordRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUsersPasswordResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVirtualMFADevicesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVirtualMFADevicesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVulDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVulDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVulDetailsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVulDetailsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVulnerabilityRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeVulnerabilityResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeZonesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeZonesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DetachCenRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DetachCenResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DetachEndUserRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DetachEndUserResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DisableDesktopsInGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DisableDesktopsInGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DisconnectDesktopSessionsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DisconnectDesktopSessionsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DissociateIpAddressRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DissociateIpAddressResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DissociateNetworkPackageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DissociateNetworkPackageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DownloadCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DownloadCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\EnableDeliveryUserLogRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\EnableDeliveryUserLogResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ExportClientEventsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ExportClientEventsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ExportDesktopGroupInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ExportDesktopGroupInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ExportDesktopListInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ExportDesktopListInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GenerateSceneKeyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GenerateSceneKeyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetAggregatedDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetAggregatedDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetAsyncTaskRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetAsyncTaskResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetConnectionTicketRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetConnectionTicketResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetCoordinateTicketRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetCoordinateTicketResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetDesktopGroupDetailRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetDesktopGroupDetailResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetOfficeSiteSsoStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetOfficeSiteSsoStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetPeripheralDriverSwitchStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetPeripheralDriverSwitchStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetSpMetadataRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetSpMetadataResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetUploadBlindWatermarkLinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\GetUploadBlindWatermarkLinkResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\HibernateDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\HibernateDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ImportDriveRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ImportDriveResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListCdsFilesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListCdsFilesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListCdsFilesShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListDirectoryUsersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListDirectoryUsersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListFilePermissionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListFilePermissionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListInstalledAppsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListInstalledAppsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListOfficeSiteOverviewRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListOfficeSiteOverviewResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListOfficeSiteUsersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListOfficeSiteUsersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListTransferFileDownloadUrlRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListTransferFileDownloadUrlResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListTransferFilesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListTransferFilesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListUserAdOrganizationUnitsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListUserAdOrganizationUnitsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListVirtualBridgesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ListVirtualBridgesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\LockVirtualMFADeviceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\LockVirtualMFADeviceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MigrateDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MigrateDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MigrateImageProtocolRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MigrateImageProtocolResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MigratePolicyGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MigratePolicyGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyAclEntriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyAclEntriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyADConnectorDirectoryRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyADConnectorDirectoryResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyADConnectorOfficeSiteRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyADConnectorOfficeSiteResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyAutoSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyAutoSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyBundleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyBundleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCdsFileShareLinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCdsFileShareLinkResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCenterPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCenterPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDriveGroupsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDriveGroupsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDrivePermissionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDrivePermissionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDriveServiceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDriveServiceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDriveUsersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCloudDriveUsersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyConfigGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyConfigGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCustomizedListHeadersRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyCustomizedListHeadersResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopChargeTypeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopChargeTypeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopHostNameRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopHostNameResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopNameRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopNameResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopOversoldGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopOversoldGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopOversoldGroupSaleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopOversoldGroupSaleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopOversoldUserGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopOversoldUserGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopSpecRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopSpecResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopsPolicyGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopsPolicyGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopTimerRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDesktopTimerResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDiskSpecRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyDiskSpecResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyEntitlementRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyEntitlementResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyImageAttributeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyImageAttributeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyImagePermissionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyImagePermissionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNASDefaultMountTargetRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNASDefaultMountTargetResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNetworkPackageBandwidthRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNetworkPackageBandwidthResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNetworkPackageEnabledRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNetworkPackageEnabledResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNetworkPackageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyNetworkPackageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteAcceleratorRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteAcceleratorResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteAttributeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteAttributeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteBridgeInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteBridgeInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteCrossDesktopAccessRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteCrossDesktopAccessResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteDnsInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteDnsInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteMfaEnabledRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteMfaEnabledResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteSecurityProtectionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyOfficeSiteSecurityProtectionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyPolicyGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyPolicyGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyQosEntriesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyQosEntriesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyQosRuleRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyQosRuleResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyResourceCenterPolicyRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyResourceCenterPolicyResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifySecurityGroupAttributeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifySecurityGroupAttributeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyTemplateBaseInfoRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyTemplateBaseInfoResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyTemplateRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyTemplateResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyTimerGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyTimerGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyUserEntitlementRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyUserEntitlementResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyUserToDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyUserToDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyVirtualBridgeLevelRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyVirtualBridgeLevelResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyVirtualBridgeStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ModifyVirtualBridgeStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MoveCdsFileRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\MoveCdsFileResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryActiveUserStatisticRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryActiveUserStatisticResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryAuthUserConnectDurationListRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryAuthUserConnectDurationListResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryEndUserHistoryUsageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryEndUserHistoryUsageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryActiveUserCountRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryActiveUserCountResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryActiveUserStatisticRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryActiveUserStatisticResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryAvgMetricListRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryAvgMetricListResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryAvgMetricListShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryMetricDistributionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryMetricDistributionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryUsageDurationRankRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\QueryHistoryUsageDurationRankResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RebootDesktopsInGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RebootDesktopsInGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RebootDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RebootDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RebuildDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RebuildDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ReleaseIpAddressRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ReleaseIpAddressResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveDesktopGroupConfigRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveDesktopGroupConfigResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveFilePermissionRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveFilePermissionResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveFilePermissionShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveUserFromDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveUserFromDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveUserFromDesktopOversoldUserGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RemoveUserFromDesktopOversoldUserGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewDesktopGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewDesktopGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewDesktopOversoldGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewDesktopOversoldGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewNetworkPackagesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewNetworkPackagesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewVirtualBridgeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RenewVirtualBridgeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ResetDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ResetDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ResetNASDefaultMountTargetRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ResetNASDefaultMountTargetResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ResetSnapshotRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\ResetSnapshotResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RevokeCoordinatePrivilegeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RevokeCoordinatePrivilegeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RunCommandRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\RunCommandResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SendConsoleMessageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SendConsoleMessageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SendVerifyCodeRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SendVerifyCodeResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopGroupScaleTimerRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopGroupScaleTimerResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopGroupTimerRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopGroupTimerResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopGroupTimerStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopGroupTimerStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopMaintenanceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDesktopMaintenanceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDirectorySsoStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetDirectorySsoStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetIdpMetadataRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetIdpMetadataResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetOfficeSiteSsoStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetOfficeSiteSsoStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetUserProfilePathRulesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetUserProfilePathRulesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\SetUserProfilePathRulesShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StartDesktopsInGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StartDesktopsInGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StartDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StartDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopDesktopsInGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopDesktopsInGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopDesktopsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopInvocationRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopInvocationResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopPostTransferLogToSlsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopPostTransferLogToSlsResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopPostUserAuditLogRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\StopPostUserAuditLogResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\TransferTaskApprovalCallbackRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\TransferTaskApprovalCallbackResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UnbindConfigGroupRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UnbindConfigGroupResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UnbindUserDesktopRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UnbindUserDesktopResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UnlockVirtualMFADeviceRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UnlockVirtualMFADeviceResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UpdateFotaTaskRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UpdateFotaTaskResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UpdatePeripheralDriverSwitchStatusRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UpdatePeripheralDriverSwitchStatusResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UploadImageRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\UploadImageResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\VerifyCenRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\VerifyCenResponse;
use AlibabaCloud\SDK\Ecd\V20200930\Models\WakeupDesktopsRequest;
use AlibabaCloud\SDK\Ecd\V20200930\Models\WakeupDesktopsResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Ecd extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'ecd';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ecd', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Unlocks an office network based on a convenience account that has been automatically locked after being idle for a certain period.
     *
     * @remarks
     * For office networks based on convenience accounts, if no cloud computers are created within 15 consecutive calendar days, the office network is automatically locked and VPC-related resources are released. To use the office network again, call this operation to unlock it.
     *
     * @param request - ActivateOfficeSiteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ActivateOfficeSiteResponse
     *
     * @param ActivateOfficeSiteRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ActivateOfficeSiteResponse
     */
    public function activateOfficeSiteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ActivateOfficeSite',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ActivateOfficeSiteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unlocks an office network based on a convenience account that has been automatically locked after being idle for a certain period.
     *
     * @remarks
     * For office networks based on convenience accounts, if no cloud computers are created within 15 consecutive calendar days, the office network is automatically locked and VPC-related resources are released. To use the office network again, call this operation to unlock it.
     *
     * @param request - ActivateOfficeSiteRequest
     *
     * @returns ActivateOfficeSiteResponse
     *
     * @param ActivateOfficeSiteRequest $request
     *
     * @return ActivateOfficeSiteResponse
     */
    public function activateOfficeSite($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->activateOfficeSiteWithOptions($request, $runtime);
    }

    /**
     * 添加桌面超卖用户组.
     *
     * @param request - AddDesktopOversoldUserGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDesktopOversoldUserGroupResponse
     *
     * @param AddDesktopOversoldUserGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return AddDesktopOversoldUserGroupResponse
     */
    public function addDesktopOversoldUserGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddDesktopOversoldUserGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddDesktopOversoldUserGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加桌面超卖用户组.
     *
     * @param request - AddDesktopOversoldUserGroupRequest
     *
     * @returns AddDesktopOversoldUserGroupResponse
     *
     * @param AddDesktopOversoldUserGroupRequest $request
     *
     * @return AddDesktopOversoldUserGroupResponse
     */
    public function addDesktopOversoldUserGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addDesktopOversoldUserGroupWithOptions($request, $runtime);
    }

    /**
     * Adds trusted devices.
     *
     * @remarks
     * Each device can only be registered under one Alibaba Cloud account. If the device you attempt to register is already registered under another Alibaba Cloud account, an error is returned.
     *
     * @param request - AddDevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDevicesResponse
     *
     * @param AddDevicesRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return AddDevicesResponse
     */
    public function addDevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->deviceIds) {
            @$query['DeviceIds'] = $request->deviceIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddDevices',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddDevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds trusted devices.
     *
     * @remarks
     * Each device can only be registered under one Alibaba Cloud account. If the device you attempt to register is already registered under another Alibaba Cloud account, an error is returned.
     *
     * @param request - AddDevicesRequest
     *
     * @returns AddDevicesResponse
     *
     * @param AddDevicesRequest $request
     *
     * @return AddDevicesResponse
     */
    public function addDevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addDevicesWithOptions($request, $runtime);
    }

    /**
     * Creates a shared folder in a cloud disk.
     *
     * @remarks
     * You can share a specified folder with other users and set access permissions for the folder.
     *
     * @param tmpReq - AddFilePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddFilePermissionResponse
     *
     * @param AddFilePermissionRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return AddFilePermissionResponse
     */
    public function addFilePermissionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddFilePermissionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->memberList) {
            $request->memberListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->memberList, 'MemberList', 'json');
        }

        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->memberListShrink) {
            @$query['MemberList'] = $request->memberListShrink;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddFilePermission',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddFilePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a shared folder in a cloud disk.
     *
     * @remarks
     * You can share a specified folder with other users and set access permissions for the folder.
     *
     * @param request - AddFilePermissionRequest
     *
     * @returns AddFilePermissionResponse
     *
     * @param AddFilePermissionRequest $request
     *
     * @return AddFilePermissionResponse
     */
    public function addFilePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addFilePermissionWithOptions($request, $runtime);
    }

    /**
     * Adds authorized users to a shared cloud computer. Cloud computers within the shared cloud computer are automatically assigned to authorized users based on rules set by the administrator.
     *
     * @param request - AddUserToDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToDesktopGroupResponse
     *
     * @param AddUserToDesktopGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return AddUserToDesktopGroupResponse
     */
    public function addUserToDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopGroupIds) {
            @$query['DesktopGroupIds'] = $request->desktopGroupIds;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->orgId) {
            @$query['OrgId'] = $request->orgId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->simpleUserGroupId) {
            @$query['SimpleUserGroupId'] = $request->simpleUserGroupId;
        }

        if (null !== $request->userGroupName) {
            @$query['UserGroupName'] = $request->userGroupName;
        }

        if (null !== $request->userOuPath) {
            @$query['UserOuPath'] = $request->userOuPath;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddUserToDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUserToDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds authorized users to a shared cloud computer. Cloud computers within the shared cloud computer are automatically assigned to authorized users based on rules set by the administrator.
     *
     * @param request - AddUserToDesktopGroupRequest
     *
     * @returns AddUserToDesktopGroupResponse
     *
     * @param AddUserToDesktopGroupRequest $request
     *
     * @return AddUserToDesktopGroupResponse
     */
    public function addUserToDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUserToDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * 添加用户到超卖用户组.
     *
     * @param request - AddUserToDesktopOversoldUserGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToDesktopOversoldUserGroupResponse
     *
     * @param AddUserToDesktopOversoldUserGroupRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return AddUserToDesktopOversoldUserGroupResponse
     */
    public function addUserToDesktopOversoldUserGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addUserAmount) {
            @$query['AddUserAmount'] = $request->addUserAmount;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->userGroupId) {
            @$query['UserGroupId'] = $request->userGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddUserToDesktopOversoldUserGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUserToDesktopOversoldUserGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加用户到超卖用户组.
     *
     * @param request - AddUserToDesktopOversoldUserGroupRequest
     *
     * @returns AddUserToDesktopOversoldUserGroupResponse
     *
     * @param AddUserToDesktopOversoldUserGroupRequest $request
     *
     * @return AddUserToDesktopOversoldUserGroupResponse
     */
    public function addUserToDesktopOversoldUserGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUserToDesktopOversoldUserGroupWithOptions($request, $runtime);
    }

    /**
     * 实例开通公网IP.
     *
     * @param request - AllocateIpAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateIpAddressResponse
     *
     * @param AllocateIpAddressRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return AllocateIpAddressResponse
     */
    public function allocateIpAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->internetChargeType) {
            @$query['InternetChargeType'] = $request->internetChargeType;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->networkInterfaceId) {
            @$query['NetworkInterfaceId'] = $request->networkInterfaceId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateIpAddress',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateIpAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 实例开通公网IP.
     *
     * @param request - AllocateIpAddressRequest
     *
     * @returns AllocateIpAddressResponse
     *
     * @param AllocateIpAddressRequest $request
     *
     * @return AllocateIpAddressResponse
     */
    public function allocateIpAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateIpAddressWithOptions($request, $runtime);
    }

    /**
     * Attaches an automatic snapshot policy to cloud computers. After the policy is attached, cloud computers perform automatic creation of snapshots at the times specified in the automatic snapshot policy.
     *
     * @param request - ApplyAutoSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyAutoSnapshotPolicyResponse
     *
     * @param ApplyAutoSnapshotPolicyRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ApplyAutoSnapshotPolicyResponse
     */
    public function applyAutoSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyAutoSnapshotPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyAutoSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Attaches an automatic snapshot policy to cloud computers. After the policy is attached, cloud computers perform automatic creation of snapshots at the times specified in the automatic snapshot policy.
     *
     * @param request - ApplyAutoSnapshotPolicyRequest
     *
     * @returns ApplyAutoSnapshotPolicyResponse
     *
     * @param ApplyAutoSnapshotPolicyRequest $request
     *
     * @return ApplyAutoSnapshotPolicyResponse
     */
    public function applyAutoSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyAutoSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Requests permissions for stream coordination operations.
     *
     * @param request - ApplyCoordinatePrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyCoordinatePrivilegeResponse
     *
     * @param ApplyCoordinatePrivilegeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ApplyCoordinatePrivilegeResponse
     */
    public function applyCoordinatePrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->coId) {
            @$query['CoId'] = $request->coId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userType) {
            @$query['UserType'] = $request->userType;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyCoordinatePrivilege',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyCoordinatePrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Requests permissions for stream coordination operations.
     *
     * @param request - ApplyCoordinatePrivilegeRequest
     *
     * @returns ApplyCoordinatePrivilegeResponse
     *
     * @param ApplyCoordinatePrivilegeRequest $request
     *
     * @return ApplyCoordinatePrivilegeResponse
     */
    public function applyCoordinatePrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyCoordinatePrivilegeWithOptions($request, $runtime);
    }

    /**
     * Sends a remote assistance request from an administrator to an end user. This operation is mainly used in administrator assistance scenarios and education scenarios.
     *
     * @param request - ApplyCoordinationForMonitoringRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyCoordinationForMonitoringResponse
     *
     * @param ApplyCoordinationForMonitoringRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ApplyCoordinationForMonitoringResponse
     */
    public function applyCoordinationForMonitoringWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->coordinatePolicyType) {
            @$query['CoordinatePolicyType'] = $request->coordinatePolicyType;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->initiatorType) {
            @$query['InitiatorType'] = $request->initiatorType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceCandidates) {
            @$query['ResourceCandidates'] = $request->resourceCandidates;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyCoordinationForMonitoring',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyCoordinationForMonitoringResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a remote assistance request from an administrator to an end user. This operation is mainly used in administrator assistance scenarios and education scenarios.
     *
     * @param request - ApplyCoordinationForMonitoringRequest
     *
     * @returns ApplyCoordinationForMonitoringResponse
     *
     * @param ApplyCoordinationForMonitoringRequest $request
     *
     * @return ApplyCoordinationForMonitoringResponse
     */
    public function applyCoordinationForMonitoring($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyCoordinationForMonitoringWithOptions($request, $runtime);
    }

    /**
     * Confirms the FOTA upgrade of an image based on the region, image ID, and upgrade task ID.
     *
     * @param request - ApproveFotaImageUpdateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApproveFotaImageUpdateResponse
     *
     * @param ApproveFotaImageUpdateRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ApproveFotaImageUpdateResponse
     */
    public function approveFotaImageUpdateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->taskUid) {
            @$query['TaskUid'] = $request->taskUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApproveFotaImageUpdate',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApproveFotaImageUpdateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Confirms the FOTA upgrade of an image based on the region, image ID, and upgrade task ID.
     *
     * @param request - ApproveFotaImageUpdateRequest
     *
     * @returns ApproveFotaImageUpdateResponse
     *
     * @param ApproveFotaImageUpdateRequest $request
     *
     * @return ApproveFotaImageUpdateResponse
     */
    public function approveFotaImageUpdate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->approveFotaImageUpdateWithOptions($request, $runtime);
    }

    /**
     * Allows an image upgrade.
     *
     * @remarks
     * The cloud computer must be in the Running state.
     *
     * @param request - ApproveFotaUpdateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApproveFotaUpdateResponse
     *
     * @param ApproveFotaUpdateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ApproveFotaUpdateResponse
     */
    public function approveFotaUpdateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appVersion) {
            @$query['AppVersion'] = $request->appVersion;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApproveFotaUpdate',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApproveFotaUpdateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Allows an image upgrade.
     *
     * @remarks
     * The cloud computer must be in the Running state.
     *
     * @param request - ApproveFotaUpdateRequest
     *
     * @returns ApproveFotaUpdateResponse
     *
     * @param ApproveFotaUpdateRequest $request
     *
     * @return ApproveFotaUpdateResponse
     */
    public function approveFotaUpdate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->approveFotaUpdateWithOptions($request, $runtime);
    }

    /**
     * 操作系统迁移.
     *
     * @param request - ApproveOsMigrationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApproveOsMigrationResponse
     *
     * @param ApproveOsMigrationRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ApproveOsMigrationResponse
     */
    public function approveOsMigrationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApproveOsMigration',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApproveOsMigrationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 操作系统迁移.
     *
     * @param request - ApproveOsMigrationRequest
     *
     * @returns ApproveOsMigrationResponse
     *
     * @param ApproveOsMigrationRequest $request
     *
     * @return ApproveOsMigrationResponse
     */
    public function approveOsMigration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->approveOsMigrationWithOptions($request, $runtime);
    }

    /**
     * 实例绑定公网IP.
     *
     * @param request - AssociateIpAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AssociateIpAddressResponse
     *
     * @param AssociateIpAddressRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return AssociateIpAddressResponse
     */
    public function associateIpAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipId) {
            @$query['EipId'] = $request->eipId;
        }

        if (null !== $request->natGatewayId) {
            @$query['NatGatewayId'] = $request->natGatewayId;
        }

        if (null !== $request->networkInterfaceId) {
            @$query['NetworkInterfaceId'] = $request->networkInterfaceId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AssociateIpAddress',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AssociateIpAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 实例绑定公网IP.
     *
     * @param request - AssociateIpAddressRequest
     *
     * @returns AssociateIpAddressResponse
     *
     * @param AssociateIpAddressRequest $request
     *
     * @return AssociateIpAddressResponse
     */
    public function associateIpAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->associateIpAddressWithOptions($request, $runtime);
    }

    /**
     * Associates a premium Internet bandwidth plan with an office network. A premium Internet bandwidth plan has a one-to-one relationship with an office network.
     *
     * @param request - AssociateNetworkPackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AssociateNetworkPackageResponse
     *
     * @param AssociateNetworkPackageRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return AssociateNetworkPackageResponse
     */
    public function associateNetworkPackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AssociateNetworkPackage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AssociateNetworkPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates a premium Internet bandwidth plan with an office network. A premium Internet bandwidth plan has a one-to-one relationship with an office network.
     *
     * @param request - AssociateNetworkPackageRequest
     *
     * @returns AssociateNetworkPackageResponse
     *
     * @param AssociateNetworkPackageRequest $request
     *
     * @return AssociateNetworkPackageResponse
     */
    public function associateNetworkPackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->associateNetworkPackageWithOptions($request, $runtime);
    }

    /**
     * 将创建的自定义路由表和同一VPC内的交换机绑定.
     *
     * @param request - AssociateRouteTableRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AssociateRouteTableResponse
     *
     * @param AssociateRouteTableRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return AssociateRouteTableResponse
     */
    public function associateRouteTableWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeTableId) {
            @$query['RouteTableId'] = $request->routeTableId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AssociateRouteTable',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AssociateRouteTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 将创建的自定义路由表和同一VPC内的交换机绑定.
     *
     * @param request - AssociateRouteTableRequest
     *
     * @returns AssociateRouteTableResponse
     *
     * @param AssociateRouteTableRequest $request
     *
     * @return AssociateRouteTableResponse
     */
    public function associateRouteTable($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->associateRouteTableWithOptions($request, $runtime);
    }

    /**
     * Associates an advanced office network with a Cloud Enterprise Network (CEN) instance.
     *
     * @remarks
     * Before you begin:
     * - A CEN instance is available.
     * - The office network is an advanced office network, and the account system type is convenience account.
     * > An AD office network is already added to a CEN instance during creation. An office network can be added to only one CEN instance.
     *
     * @param request - AttachCenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachCenResponse
     *
     * @param AttachCenRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return AttachCenResponse
     */
    public function attachCenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->cenOwnerId) {
            @$query['CenOwnerId'] = $request->cenOwnerId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachCen',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachCenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates an advanced office network with a Cloud Enterprise Network (CEN) instance.
     *
     * @remarks
     * Before you begin:
     * - A CEN instance is available.
     * - The office network is an advanced office network, and the account system type is convenience account.
     * > An AD office network is already added to a CEN instance during creation. An office network can be added to only one CEN instance.
     *
     * @param request - AttachCenRequest
     *
     * @returns AttachCenResponse
     *
     * @param AttachCenRequest $request
     *
     * @return AttachCenResponse
     */
    public function attachCen($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachCenWithOptions($request, $runtime);
    }

    /**
     * If you want a hardware terminal to be accessible only to specified end users, you need to enable the trusted device authentication feature and add bound users to the hardware terminal.
     *
     * @param request - AttachEndUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachEndUserResponse
     *
     * @param AttachEndUserRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return AttachEndUserResponse
     */
    public function attachEndUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->deviceId) {
            @$query['DeviceId'] = $request->deviceId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userType) {
            @$query['UserType'] = $request->userType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachEndUser',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachEndUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * If you want a hardware terminal to be accessible only to specified end users, you need to enable the trusted device authentication feature and add bound users to the hardware terminal.
     *
     * @param request - AttachEndUserRequest
     *
     * @returns AttachEndUserResponse
     *
     * @param AttachEndUserRequest $request
     *
     * @return AttachEndUserResponse
     */
    public function attachEndUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachEndUserWithOptions($request, $runtime);
    }

    /**
     * Assigns users to multiple cloud desktops in batches.
     *
     * @remarks
     * - The cloud desktop must be in the Running state.
     * - This operation returns a result immediately. To check whether the assignment is successful, call [DescribeDesktops](https://help.aliyun.com/document_detail/436815.html) and check the ManagementFlags response parameter to determine whether the assignment is complete. A value of ASSIGNING indicates that the assignment is in progress. Any other value indicates that the assignment is complete.
     * - Check the assignment status every 2 to 5 seconds, up to a maximum of 50 seconds. In most cases, the assignment is completed within 1 to 5 seconds.
     *
     * @param request - BatchModifyEntitlementRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchModifyEntitlementResponse
     *
     * @param BatchModifyEntitlementRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return BatchModifyEntitlementResponse
     */
    public function batchModifyEntitlementWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->maxDesktopPerUser) {
            @$query['MaxDesktopPerUser'] = $request->maxDesktopPerUser;
        }

        if (null !== $request->maxUserPerDesktop) {
            @$query['MaxUserPerDesktop'] = $request->maxUserPerDesktop;
        }

        if (null !== $request->preview) {
            @$query['Preview'] = $request->preview;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->strategy) {
            @$query['Strategy'] = $request->strategy;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchModifyEntitlement',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchModifyEntitlementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Assigns users to multiple cloud desktops in batches.
     *
     * @remarks
     * - The cloud desktop must be in the Running state.
     * - This operation returns a result immediately. To check whether the assignment is successful, call [DescribeDesktops](https://help.aliyun.com/document_detail/436815.html) and check the ManagementFlags response parameter to determine whether the assignment is complete. A value of ASSIGNING indicates that the assignment is in progress. Any other value indicates that the assignment is complete.
     * - Check the assignment status every 2 to 5 seconds, up to a maximum of 50 seconds. In most cases, the assignment is completed within 1 to 5 seconds.
     *
     * @param request - BatchModifyEntitlementRequest
     *
     * @returns BatchModifyEntitlementResponse
     *
     * @param BatchModifyEntitlementRequest $request
     *
     * @return BatchModifyEntitlementResponse
     */
    public function batchModifyEntitlement($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchModifyEntitlementWithOptions($request, $runtime);
    }

    /**
     * Associates a configuration group with a cloud desktop or a resource group.
     *
     * @param request - BindConfigGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindConfigGroupResponse
     *
     * @param BindConfigGroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return BindConfigGroupResponse
     */
    public function bindConfigGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceInfos) {
            @$query['ResourceInfos'] = $request->resourceInfos;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindConfigGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindConfigGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates a configuration group with a cloud desktop or a resource group.
     *
     * @param request - BindConfigGroupRequest
     *
     * @returns BindConfigGroupResponse
     *
     * @param BindConfigGroupRequest $request
     *
     * @return BindConfigGroupResponse
     */
    public function bindConfigGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindConfigGroupWithOptions($request, $runtime);
    }

    /**
     * Cancels the automatic snapshot policy for a cloud desktop.
     *
     * @param request - CancelAutoSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelAutoSnapshotPolicyResponse
     *
     * @param CancelAutoSnapshotPolicyRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CancelAutoSnapshotPolicyResponse
     */
    public function cancelAutoSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelAutoSnapshotPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelAutoSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels the automatic snapshot policy for a cloud desktop.
     *
     * @param request - CancelAutoSnapshotPolicyRequest
     *
     * @returns CancelAutoSnapshotPolicyResponse
     *
     * @param CancelAutoSnapshotPolicyRequest $request
     *
     * @return CancelAutoSnapshotPolicyResponse
     */
    public function cancelAutoSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelAutoSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Cancels file sharing.
     *
     * @param request - CancelCdsFileShareLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCdsFileShareLinkResponse
     *
     * @param CancelCdsFileShareLinkRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CancelCdsFileShareLinkResponse
     */
    public function cancelCdsFileShareLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->shareId) {
            @$query['ShareId'] = $request->shareId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelCdsFileShareLink',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCdsFileShareLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels file sharing.
     *
     * @param request - CancelCdsFileShareLinkRequest
     *
     * @returns CancelCdsFileShareLinkResponse
     *
     * @param CancelCdsFileShareLinkRequest $request
     *
     * @return CancelCdsFileShareLinkResponse
     */
    public function cancelCdsFileShareLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCdsFileShareLinkWithOptions($request, $runtime);
    }

    /**
     * Cancels a remote assistance request initiated to an end user.
     *
     * @param request - CancelCoordinationForMonitoringRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCoordinationForMonitoringResponse
     *
     * @param CancelCoordinationForMonitoringRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return CancelCoordinationForMonitoringResponse
     */
    public function cancelCoordinationForMonitoringWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->coIds) {
            @$query['CoIds'] = $request->coIds;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userType) {
            @$query['UserType'] = $request->userType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelCoordinationForMonitoring',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCoordinationForMonitoringResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a remote assistance request initiated to an end user.
     *
     * @param request - CancelCoordinationForMonitoringRequest
     *
     * @returns CancelCoordinationForMonitoringResponse
     *
     * @param CancelCoordinationForMonitoringRequest $request
     *
     * @return CancelCoordinationForMonitoringResponse
     */
    public function cancelCoordinationForMonitoring($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCoordinationForMonitoringWithOptions($request, $runtime);
    }

    /**
     * Cancels an ongoing image copy operation to another region.
     *
     * @param request - CancelCopyImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCopyImageResponse
     *
     * @param CancelCopyImageRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CancelCopyImageResponse
     */
    public function cancelCopyImageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelCopyImage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCopyImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels an ongoing image copy operation to another region.
     *
     * @param request - CancelCopyImageRequest
     *
     * @returns CancelCopyImageResponse
     *
     * @param CancelCopyImageRequest $request
     *
     * @return CancelCopyImageResponse
     */
    public function cancelCopyImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCopyImageWithOptions($request, $runtime);
    }

    /**
     * Cancels the creation of a specified image based on the region ID and image ID.
     *
     * @param request - CancelCreateImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCreateImageResponse
     *
     * @param CancelCreateImageRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CancelCreateImageResponse
     */
    public function cancelCreateImageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelCreateImage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCreateImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels the creation of a specified image based on the region ID and image ID.
     *
     * @param request - CancelCreateImageRequest
     *
     * @returns CancelCreateImageResponse
     *
     * @param CancelCreateImageRequest $request
     *
     * @return CancelCreateImageResponse
     */
    public function cancelCreateImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCreateImageWithOptions($request, $runtime);
    }

    /**
     * Checks whether Wuying Workspace in a specified region supports component disks.
     *
     * @param request - CheckDcdSupportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckDcdSupportResponse
     *
     * @param CheckDcdSupportRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CheckDcdSupportResponse
     */
    public function checkDcdSupportWithOptions($request, $runtime)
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
            'action' => 'CheckDcdSupport',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckDcdSupportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether Wuying Workspace in a specified region supports component disks.
     *
     * @param request - CheckDcdSupportRequest
     *
     * @returns CheckDcdSupportResponse
     *
     * @param CheckDcdSupportRequest $request
     *
     * @return CheckDcdSupportResponse
     */
    public function checkDcdSupport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkDcdSupportWithOptions($request, $runtime);
    }

    /**
     * Checks whether user instances have the specified tags.
     *
     * @param request - CheckUserTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckUserTagsResponse
     *
     * @param CheckUserTagsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CheckUserTagsResponse
     */
    public function checkUserTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckUserTags',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckUserTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether user instances have the specified tags.
     *
     * @param request - CheckUserTagsRequest
     *
     * @returns CheckUserTagsResponse
     *
     * @param CheckUserTagsRequest $request
     *
     * @return CheckUserTagsResponse
     */
    public function checkUserTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkUserTagsWithOptions($request, $runtime);
    }

    /**
     * Clones a policy based on an existing region-independent policy.
     *
     * @param request - CloneCenterPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloneCenterPolicyResponse
     *
     * @param CloneCenterPolicyRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CloneCenterPolicyResponse
     */
    public function cloneCenterPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessType) {
            @$query['BusinessType'] = $request->businessType;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CloneCenterPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloneCenterPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Clones a policy based on an existing region-independent policy.
     *
     * @param request - CloneCenterPolicyRequest
     *
     * @returns CloneCenterPolicyResponse
     *
     * @param CloneCenterPolicyRequest $request
     *
     * @return CloneCenterPolicyResponse
     */
    public function cloneCenterPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cloneCenterPolicyWithOptions($request, $runtime);
    }

    /**
     * Clones a cloud computer policy to quickly create a custom cloud computer policy.
     *
     * @param request - ClonePolicyGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ClonePolicyGroupResponse
     *
     * @param ClonePolicyGroupRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ClonePolicyGroupResponse
     */
    public function clonePolicyGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ClonePolicyGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ClonePolicyGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Clones a cloud computer policy to quickly create a custom cloud computer policy.
     *
     * @param request - ClonePolicyGroupRequest
     *
     * @returns ClonePolicyGroupResponse
     *
     * @param ClonePolicyGroupRequest $request
     *
     * @return ClonePolicyGroupResponse
     */
    public function clonePolicyGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->clonePolicyGroupWithOptions($request, $runtime);
    }

    /**
     * Completes the file upload action after a file upload task is created.
     *
     * @param request - CompleteCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CompleteCdsFileResponse
     *
     * @param CompleteCdsFileRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CompleteCdsFileResponse
     */
    public function completeCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->uploadId) {
            @$query['UploadId'] = $request->uploadId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CompleteCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CompleteCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Completes the file upload action after a file upload task is created.
     *
     * @param request - CompleteCdsFileRequest
     *
     * @returns CompleteCdsFileResponse
     *
     * @param CompleteCdsFileRequest $request
     *
     * @return CompleteCdsFileResponse
     */
    public function completeCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->completeCdsFileWithOptions($request, $runtime);
    }

    /**
     * Configures a trust relationship for an AD office network. For office networks (formerly workspaces) that use the HDX protocol, you must configure conditional forwarders and trust relationships before the networks can function properly.
     *
     * @param request - ConfigADConnectorTrustRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfigADConnectorTrustResponse
     *
     * @param ConfigADConnectorTrustRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ConfigADConnectorTrustResponse
     */
    public function configADConnectorTrustWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->rdsLicenseDomain) {
            @$query['RdsLicenseDomain'] = $request->rdsLicenseDomain;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->trustKey) {
            @$query['TrustKey'] = $request->trustKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfigADConnectorTrust',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfigADConnectorTrustResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures a trust relationship for an AD office network. For office networks (formerly workspaces) that use the HDX protocol, you must configure conditional forwarders and trust relationships before the networks can function properly.
     *
     * @param request - ConfigADConnectorTrustRequest
     *
     * @returns ConfigADConnectorTrustResponse
     *
     * @param ConfigADConnectorTrustRequest $request
     *
     * @return ConfigADConnectorTrustResponse
     */
    public function configADConnectorTrust($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->configADConnectorTrustWithOptions($request, $runtime);
    }

    /**
     * Specifies the organizational unit (OU) and administrator for an AD office network (formerly workspace).
     *
     * @param request - ConfigADConnectorUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfigADConnectorUserResponse
     *
     * @param ConfigADConnectorUserRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ConfigADConnectorUserResponse
     */
    public function configADConnectorUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainPassword) {
            @$query['DomainPassword'] = $request->domainPassword;
        }

        if (null !== $request->domainUserName) {
            @$query['DomainUserName'] = $request->domainUserName;
        }

        if (null !== $request->OUName) {
            @$query['OUName'] = $request->OUName;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfigADConnectorUser',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfigADConnectorUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Specifies the organizational unit (OU) and administrator for an AD office network (formerly workspace).
     *
     * @param request - ConfigADConnectorUserRequest
     *
     * @returns ConfigADConnectorUserResponse
     *
     * @param ConfigADConnectorUserRequest $request
     *
     * @return ConfigADConnectorUserResponse
     */
    public function configADConnectorUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->configADConnectorUserWithOptions($request, $runtime);
    }

    /**
     * Creates a copy of a file or folder in a cloud drive.
     *
     * @param request - CopyCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CopyCdsFileResponse
     *
     * @param CopyCdsFileRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CopyCdsFileResponse
     */
    public function copyCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRename) {
            @$query['AutoRename'] = $request->autoRename;
        }

        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->fileReceiverId) {
            @$query['FileReceiverId'] = $request->fileReceiverId;
        }

        if (null !== $request->fileReceiverType) {
            @$query['FileReceiverType'] = $request->fileReceiverType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->parentFolderId) {
            @$query['ParentFolderId'] = $request->parentFolderId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CopyCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CopyCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a copy of a file or folder in a cloud drive.
     *
     * @param request - CopyCdsFileRequest
     *
     * @returns CopyCdsFileResponse
     *
     * @param CopyCdsFileRequest $request
     *
     * @return CopyCdsFileResponse
     */
    public function copyCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->copyCdsFileWithOptions($request, $runtime);
    }

    /**
     * Copies an image to another region. To share an image across regions, you can call this operation to copy the image to the destination region before sharing it.
     *
     * @param request - CopyImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CopyImageResponse
     *
     * @param CopyImageRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return CopyImageResponse
     */
    public function copyImageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->destinationDescription) {
            @$query['DestinationDescription'] = $request->destinationDescription;
        }

        if (null !== $request->destinationImageName) {
            @$query['DestinationImageName'] = $request->destinationImageName;
        }

        if (null !== $request->destinationRegionId) {
            @$query['DestinationRegionId'] = $request->destinationRegionId;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CopyImage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CopyImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Copies an image to another region. To share an image across regions, you can call this operation to copy the image to the destination region before sharing it.
     *
     * @param request - CopyImageRequest
     *
     * @returns CopyImageResponse
     *
     * @param CopyImageRequest $request
     *
     * @return CopyImageResponse
     */
    public function copyImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->copyImageWithOptions($request, $runtime);
    }

    /**
     * Creates an AD directory.
     *
     * @remarks
     * AD directories are used to connect to your enterprise Active Directory (AD) and are suitable for large-scale cloud computer deployments. Connecting to an enterprise AD incurs directory fees. For more information, see [Billing overview](https://help.aliyun.com/document_detail/188395.html).
     *
     * @param request - CreateADConnectorDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateADConnectorDirectoryResponse
     *
     * @param CreateADConnectorDirectoryRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateADConnectorDirectoryResponse
     */
    public function createADConnectorDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopAccessType) {
            @$query['DesktopAccessType'] = $request->desktopAccessType;
        }

        if (null !== $request->directoryName) {
            @$query['DirectoryName'] = $request->directoryName;
        }

        if (null !== $request->dnsAddress) {
            @$query['DnsAddress'] = $request->dnsAddress;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->domainPassword) {
            @$query['DomainPassword'] = $request->domainPassword;
        }

        if (null !== $request->domainUserName) {
            @$query['DomainUserName'] = $request->domainUserName;
        }

        if (null !== $request->enableAdminAccess) {
            @$query['EnableAdminAccess'] = $request->enableAdminAccess;
        }

        if (null !== $request->mfaEnabled) {
            @$query['MfaEnabled'] = $request->mfaEnabled;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->specification) {
            @$query['Specification'] = $request->specification;
        }

        if (null !== $request->subDomainDnsAddress) {
            @$query['SubDomainDnsAddress'] = $request->subDomainDnsAddress;
        }

        if (null !== $request->subDomainName) {
            @$query['SubDomainName'] = $request->subDomainName;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateADConnectorDirectory',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateADConnectorDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an AD directory.
     *
     * @remarks
     * AD directories are used to connect to your enterprise Active Directory (AD) and are suitable for large-scale cloud computer deployments. Connecting to an enterprise AD incurs directory fees. For more information, see [Billing overview](https://help.aliyun.com/document_detail/188395.html).
     *
     * @param request - CreateADConnectorDirectoryRequest
     *
     * @returns CreateADConnectorDirectoryResponse
     *
     * @param CreateADConnectorDirectoryRequest $request
     *
     * @return CreateADConnectorDirectoryResponse
     */
    public function createADConnectorDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createADConnectorDirectoryWithOptions($request, $runtime);
    }

    /**
     * Creates an office network (formerly workspace) based on an enterprise Active Directory (AD) account system. Elastic Desktop Service supports convenient accounts and enterprise AD accounts.
     *
     * @remarks
     * When you create an AD office network, the system performs automatic creation of an AD Connector to connect to your enterprise AD. You are charged for the AD Connector. For more information, see [Billing overview](https://help.aliyun.com/document_detail/188395.html).
     * After you call this operation to create an AD office network, you must complete the AD domain configurations. The procedure is as follows:
     * 1. Configure a conditional forwarder on the DNS server.
     * 1. Configure a trust relationship on the AD domain server, and then call [ConfigADConnectorTrust](https://help.aliyun.com/document_detail/311258.html) to configure the trust relationship for the AD office network.
     * 1. Call [ListUserAdOrganizationUnits](https://help.aliyun.com/document_detail/311259.html) to obtain the organizational unit (OU) information of the AD domain, and then call [ConfigADConnectorUser](https://help.aliyun.com/document_detail/311262.html) to specify the OU and administrator for the AD office network.
     *
     *     > When you create an AD office network, if you specify the domain administrator and password (DomainUserName and DomainPassword), you only need to configure the conditional forwarder afterward. If you do not specify the domain administrator and password, you must complete the configurations of the conditional forwarder, trust relationship, and OU as described above.
     * For more information, see [Create and manage an AD-based office network](https://help.aliyun.com/document_detail/214469.html).
     *
     * @param request - CreateADConnectorOfficeSiteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateADConnectorOfficeSiteResponse
     *
     * @param CreateADConnectorOfficeSiteRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateADConnectorOfficeSiteResponse
     */
    public function createADConnectorOfficeSiteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessAttribute) {
            @$query['AccessAttribute'] = $request->accessAttribute;
        }

        if (null !== $request->adHostname) {
            @$query['AdHostname'] = $request->adHostname;
        }

        if (null !== $request->backupDCHostname) {
            @$query['BackupDCHostname'] = $request->backupDCHostname;
        }

        if (null !== $request->backupDns) {
            @$query['BackupDns'] = $request->backupDns;
        }

        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->cenOwnerId) {
            @$query['CenOwnerId'] = $request->cenOwnerId;
        }

        if (null !== $request->cidrBlock) {
            @$query['CidrBlock'] = $request->cidrBlock;
        }

        if (null !== $request->desktopAccessType) {
            @$query['DesktopAccessType'] = $request->desktopAccessType;
        }

        if (null !== $request->dnsAddress) {
            @$query['DnsAddress'] = $request->dnsAddress;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->domainPassword) {
            @$query['DomainPassword'] = $request->domainPassword;
        }

        if (null !== $request->domainUserName) {
            @$query['DomainUserName'] = $request->domainUserName;
        }

        if (null !== $request->enableAdminAccess) {
            @$query['EnableAdminAccess'] = $request->enableAdminAccess;
        }

        if (null !== $request->enableInternetAccess) {
            @$query['EnableInternetAccess'] = $request->enableInternetAccess;
        }

        if (null !== $request->mfaEnabled) {
            @$query['MfaEnabled'] = $request->mfaEnabled;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->specification) {
            @$query['Specification'] = $request->specification;
        }

        if (null !== $request->subDomainDnsAddress) {
            @$query['SubDomainDnsAddress'] = $request->subDomainDnsAddress;
        }

        if (null !== $request->subDomainName) {
            @$query['SubDomainName'] = $request->subDomainName;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateADConnectorOfficeSite',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateADConnectorOfficeSiteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an office network (formerly workspace) based on an enterprise Active Directory (AD) account system. Elastic Desktop Service supports convenient accounts and enterprise AD accounts.
     *
     * @remarks
     * When you create an AD office network, the system performs automatic creation of an AD Connector to connect to your enterprise AD. You are charged for the AD Connector. For more information, see [Billing overview](https://help.aliyun.com/document_detail/188395.html).
     * After you call this operation to create an AD office network, you must complete the AD domain configurations. The procedure is as follows:
     * 1. Configure a conditional forwarder on the DNS server.
     * 1. Configure a trust relationship on the AD domain server, and then call [ConfigADConnectorTrust](https://help.aliyun.com/document_detail/311258.html) to configure the trust relationship for the AD office network.
     * 1. Call [ListUserAdOrganizationUnits](https://help.aliyun.com/document_detail/311259.html) to obtain the organizational unit (OU) information of the AD domain, and then call [ConfigADConnectorUser](https://help.aliyun.com/document_detail/311262.html) to specify the OU and administrator for the AD office network.
     *
     *     > When you create an AD office network, if you specify the domain administrator and password (DomainUserName and DomainPassword), you only need to configure the conditional forwarder afterward. If you do not specify the domain administrator and password, you must complete the configurations of the conditional forwarder, trust relationship, and OU as described above.
     * For more information, see [Create and manage an AD-based office network](https://help.aliyun.com/document_detail/214469.html).
     *
     * @param request - CreateADConnectorOfficeSiteRequest
     *
     * @returns CreateADConnectorOfficeSiteResponse
     *
     * @param CreateADConnectorOfficeSiteRequest $request
     *
     * @return CreateADConnectorOfficeSiteResponse
     */
    public function createADConnectorOfficeSite($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createADConnectorOfficeSiteWithOptions($request, $runtime);
    }

    /**
     * Creates a NAS file system and associates it with the office network of a shared cloud desktop.
     *
     * @param request - CreateAndBindNasFileSystemRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAndBindNasFileSystemResponse
     *
     * @param CreateAndBindNasFileSystemRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateAndBindNasFileSystemResponse
     */
    public function createAndBindNasFileSystemWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->encryptType) {
            @$query['EncryptType'] = $request->encryptType;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->fileSystemName) {
            @$query['FileSystemName'] = $request->fileSystemName;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sizeQuota) {
            @$query['SizeQuota'] = $request->sizeQuota;
        }

        if (null !== $request->storageType) {
            @$query['StorageType'] = $request->storageType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAndBindNasFileSystem',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAndBindNasFileSystemResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a NAS file system and associates it with the office network of a shared cloud desktop.
     *
     * @param request - CreateAndBindNasFileSystemRequest
     *
     * @returns CreateAndBindNasFileSystemResponse
     *
     * @param CreateAndBindNasFileSystemRequest $request
     *
     * @return CreateAndBindNasFileSystemResponse
     */
    public function createAndBindNasFileSystem($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAndBindNasFileSystemWithOptions($request, $runtime);
    }

    /**
     * Creates an automatic snapshot policy that enables cloud computers to perform automatic creation of snapshots based on the schedule specified by a Cron expression.
     *
     * @param request - CreateAutoSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAutoSnapshotPolicyResponse
     *
     * @param CreateAutoSnapshotPolicyRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateAutoSnapshotPolicyResponse
     */
    public function createAutoSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cronExpression) {
            @$query['CronExpression'] = $request->cronExpression;
        }

        if (null !== $request->diskType) {
            @$query['DiskType'] = $request->diskType;
        }

        if (null !== $request->policyName) {
            @$query['PolicyName'] = $request->policyName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->retentionDays) {
            @$query['RetentionDays'] = $request->retentionDays;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAutoSnapshotPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAutoSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an automatic snapshot policy that enables cloud computers to perform automatic creation of snapshots based on the schedule specified by a Cron expression.
     *
     * @param request - CreateAutoSnapshotPolicyRequest
     *
     * @returns CreateAutoSnapshotPolicyResponse
     *
     * @param CreateAutoSnapshotPolicyRequest $request
     *
     * @return CreateAutoSnapshotPolicyResponse
     */
    public function createAutoSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAutoSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates data transfer plans.
     *
     * @param request - CreateBandwidthResourcePackagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBandwidthResourcePackagesResponse
     *
     * @param CreateBandwidthResourcePackagesRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return CreateBandwidthResourcePackagesResponse
     */
    public function createBandwidthResourcePackagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->amount) {
            @$query['Amount'] = $request->amount;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->packageSize) {
            @$query['PackageSize'] = $request->packageSize;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateBandwidthResourcePackages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateBandwidthResourcePackagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates data transfer plans.
     *
     * @param request - CreateBandwidthResourcePackagesRequest
     *
     * @returns CreateBandwidthResourcePackagesResponse
     *
     * @param CreateBandwidthResourcePackagesRequest $request
     *
     * @return CreateBandwidthResourcePackagesResponse
     */
    public function createBandwidthResourcePackages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createBandwidthResourcePackagesWithOptions($request, $runtime);
    }

    /**
     * Creates an Object Storage Service (OSS) bucket for the blind watermarking feature.
     *
     * @param request - CreateBlindWatermarkBucketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBlindWatermarkBucketResponse
     *
     * @param CreateBlindWatermarkBucketRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateBlindWatermarkBucketResponse
     */
    public function createBlindWatermarkBucketWithOptions($request, $runtime)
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
            'action' => 'CreateBlindWatermarkBucket',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateBlindWatermarkBucketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an Object Storage Service (OSS) bucket for the blind watermarking feature.
     *
     * @param request - CreateBlindWatermarkBucketRequest
     *
     * @returns CreateBlindWatermarkBucketResponse
     *
     * @param CreateBlindWatermarkBucketRequest $request
     *
     * @return CreateBlindWatermarkBucketResponse
     */
    public function createBlindWatermarkBucket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createBlindWatermarkBucketWithOptions($request, $runtime);
    }

    /**
     * Creates a custom cloud computer template.
     *
     * @remarks
     * Cloud computer templates are classified into system templates and custom templates. System templates are default templates provided by Alibaba Cloud. You can call this operation to create a custom template.
     *
     * @param request - CreateBundleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBundleResponse
     *
     * @param CreateBundleRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreateBundleResponse
     */
    public function createBundleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleName) {
            @$query['BundleName'] = $request->bundleName;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->rootDiskPerformanceLevel) {
            @$query['RootDiskPerformanceLevel'] = $request->rootDiskPerformanceLevel;
        }

        if (null !== $request->rootDiskSizeGib) {
            @$query['RootDiskSizeGib'] = $request->rootDiskSizeGib;
        }

        if (null !== $request->userDiskPerformanceLevel) {
            @$query['UserDiskPerformanceLevel'] = $request->userDiskPerformanceLevel;
        }

        if (null !== $request->userDiskSizeGib) {
            @$query['UserDiskSizeGib'] = $request->userDiskSizeGib;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateBundle',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateBundleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom cloud computer template.
     *
     * @remarks
     * Cloud computer templates are classified into system templates and custom templates. System templates are default templates provided by Alibaba Cloud. You can call this operation to create a custom template.
     *
     * @param request - CreateBundleRequest
     *
     * @returns CreateBundleResponse
     *
     * @param CreateBundleRequest $request
     *
     * @return CreateBundleResponse
     */
    public function createBundle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createBundleWithOptions($request, $runtime);
    }

    /**
     * Create a folder or initiate a file upload task in the cloud disk.
     *
     * @remarks
     * Call this API to create a folder directly in the enterprise cloud disk. To upload a file, call this API to obtain an upload URL. Then use that URL with the [CompleteCdsFile](https://help.aliyun.com/document_detail/2247620.html) API to complete the upload.
     *
     * @param request - CreateCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCdsFileResponse
     *
     * @param CreateCdsFileRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateCdsFileResponse
     */
    public function createCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->conflictPolicy) {
            @$query['ConflictPolicy'] = $request->conflictPolicy;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileHash) {
            @$query['FileHash'] = $request->fileHash;
        }

        if (null !== $request->fileLength) {
            @$query['FileLength'] = $request->fileLength;
        }

        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->parentFileId) {
            @$query['ParentFileId'] = $request->parentFileId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Create a folder or initiate a file upload task in the cloud disk.
     *
     * @remarks
     * Call this API to create a folder directly in the enterprise cloud disk. To upload a file, call this API to obtain an upload URL. Then use that URL with the [CompleteCdsFile](https://help.aliyun.com/document_detail/2247620.html) API to complete the upload.
     *
     * @param request - CreateCdsFileRequest
     *
     * @returns CreateCdsFileResponse
     *
     * @param CreateCdsFileRequest $request
     *
     * @return CreateCdsFileResponse
     */
    public function createCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCdsFileWithOptions($request, $runtime);
    }

    /**
     * Creates a file share.
     *
     * @param request - CreateCdsFileShareLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCdsFileShareLinkResponse
     *
     * @param CreateCdsFileShareLinkRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateCdsFileShareLinkResponse
     */
    public function createCdsFileShareLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->disableDownload) {
            @$query['DisableDownload'] = $request->disableDownload;
        }

        if (null !== $request->disablePreview) {
            @$query['DisablePreview'] = $request->disablePreview;
        }

        if (null !== $request->disableSave) {
            @$query['DisableSave'] = $request->disableSave;
        }

        if (null !== $request->downloadLimit) {
            @$query['DownloadLimit'] = $request->downloadLimit;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->expiration) {
            @$query['Expiration'] = $request->expiration;
        }

        if (null !== $request->fileIds) {
            @$query['FileIds'] = $request->fileIds;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->previewLimit) {
            @$query['PreviewLimit'] = $request->previewLimit;
        }

        if (null !== $request->saveLimit) {
            @$query['SaveLimit'] = $request->saveLimit;
        }

        if (null !== $request->shareName) {
            @$query['ShareName'] = $request->shareName;
        }

        if (null !== $request->sharePwd) {
            @$query['SharePwd'] = $request->sharePwd;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCdsFileShareLink',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCdsFileShareLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a file share.
     *
     * @param request - CreateCdsFileShareLinkRequest
     *
     * @returns CreateCdsFileShareLinkResponse
     *
     * @param CreateCdsFileShareLinkRequest $request
     *
     * @return CreateCdsFileShareLinkResponse
     */
    public function createCdsFileShareLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCdsFileShareLinkWithOptions($request, $runtime);
    }

    /**
     * Creates a region-independent cloud desktop policy.
     *
     * @param request - CreateCenterPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCenterPolicyResponse
     *
     * @param CreateCenterPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateCenterPolicyResponse
     */
    public function createCenterPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->academicProxy) {
            @$query['AcademicProxy'] = $request->academicProxy;
        }

        if (null !== $request->adminAccess) {
            @$query['AdminAccess'] = $request->adminAccess;
        }

        if (null !== $request->adminKeyboardOnFullScreen) {
            @$query['AdminKeyboardOnFullScreen'] = $request->adminKeyboardOnFullScreen;
        }

        if (null !== $request->adminKeyboardOnWindows) {
            @$query['AdminKeyboardOnWindows'] = $request->adminKeyboardOnWindows;
        }

        if (null !== $request->appContentProtection) {
            @$query['AppContentProtection'] = $request->appContentProtection;
        }

        if (null !== $request->appScreenshotBuckets) {
            @$query['AppScreenshotBuckets'] = $request->appScreenshotBuckets;
        }

        if (null !== $request->authorizeAccessPolicyRule) {
            @$query['AuthorizeAccessPolicyRule'] = $request->authorizeAccessPolicyRule;
        }

        if (null !== $request->authorizeSecurityPolicyRule) {
            @$query['AuthorizeSecurityPolicyRule'] = $request->authorizeSecurityPolicyRule;
        }

        if (null !== $request->autoReconnect) {
            @$query['AutoReconnect'] = $request->autoReconnect;
        }

        if (null !== $request->autoSaveAppScreenshot) {
            @$query['AutoSaveAppScreenshot'] = $request->autoSaveAppScreenshot;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->businessType) {
            @$query['BusinessType'] = $request->businessType;
        }

        if (null !== $request->cameraRedirect) {
            @$query['CameraRedirect'] = $request->cameraRedirect;
        }

        if (null !== $request->clientControlMenu) {
            @$query['ClientControlMenu'] = $request->clientControlMenu;
        }

        if (null !== $request->clientCreateSnapshot) {
            @$query['ClientCreateSnapshot'] = $request->clientCreateSnapshot;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->clipboard) {
            @$query['Clipboard'] = $request->clipboard;
        }

        if (null !== $request->clipboardGraineds) {
            @$query['ClipboardGraineds'] = $request->clipboardGraineds;
        }

        if (null !== $request->clipboardScope) {
            @$query['ClipboardScope'] = $request->clipboardScope;
        }

        if (null !== $request->colorEnhancement) {
            @$query['ColorEnhancement'] = $request->colorEnhancement;
        }

        if (null !== $request->cpdDriveClipboard) {
            @$query['CpdDriveClipboard'] = $request->cpdDriveClipboard;
        }

        if (null !== $request->cpuDownGradeDuration) {
            @$query['CpuDownGradeDuration'] = $request->cpuDownGradeDuration;
        }

        if (null !== $request->cpuOverload) {
            @$query['CpuOverload'] = $request->cpuOverload;
        }

        if (null !== $request->cpuProcessors) {
            @$query['CpuProcessors'] = $request->cpuProcessors;
        }

        if (null !== $request->cpuProtectedMode) {
            @$query['CpuProtectedMode'] = $request->cpuProtectedMode;
        }

        if (null !== $request->cpuRateLimit) {
            @$query['CpuRateLimit'] = $request->cpuRateLimit;
        }

        if (null !== $request->cpuSampleDuration) {
            @$query['CpuSampleDuration'] = $request->cpuSampleDuration;
        }

        if (null !== $request->cpuSingleRateLimit) {
            @$query['CpuSingleRateLimit'] = $request->cpuSingleRateLimit;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->deviceConnectHint) {
            @$query['DeviceConnectHint'] = $request->deviceConnectHint;
        }

        if (null !== $request->deviceRedirects) {
            @$query['DeviceRedirects'] = $request->deviceRedirects;
        }

        if (null !== $request->deviceRules) {
            @$query['DeviceRules'] = $request->deviceRules;
        }

        if (null !== $request->disconnectKeepSession) {
            @$query['DisconnectKeepSession'] = $request->disconnectKeepSession;
        }

        if (null !== $request->disconnectKeepSessionTime) {
            @$query['DisconnectKeepSessionTime'] = $request->disconnectKeepSessionTime;
        }

        if (null !== $request->diskOverload) {
            @$query['DiskOverload'] = $request->diskOverload;
        }

        if (null !== $request->displayMode) {
            @$query['DisplayMode'] = $request->displayMode;
        }

        if (null !== $request->domainResolveRule) {
            @$query['DomainResolveRule'] = $request->domainResolveRule;
        }

        if (null !== $request->domainResolveRuleType) {
            @$query['DomainResolveRuleType'] = $request->domainResolveRuleType;
        }

        if (null !== $request->enableSessionRateLimiting) {
            @$query['EnableSessionRateLimiting'] = $request->enableSessionRateLimiting;
        }

        if (null !== $request->endUserApplyAdminCoordinate) {
            @$query['EndUserApplyAdminCoordinate'] = $request->endUserApplyAdminCoordinate;
        }

        if (null !== $request->endUserGroupCoordinate) {
            @$query['EndUserGroupCoordinate'] = $request->endUserGroupCoordinate;
        }

        if (null !== $request->externalDrive) {
            @$query['ExternalDrive'] = $request->externalDrive;
        }

        if (null !== $request->fileMigrate) {
            @$query['FileMigrate'] = $request->fileMigrate;
        }

        if (null !== $request->fileTransferAddress) {
            @$query['FileTransferAddress'] = $request->fileTransferAddress;
        }

        if (null !== $request->fileTransferInSize) {
            @$query['FileTransferInSize'] = $request->fileTransferInSize;
        }

        if (null !== $request->fileTransferInUnit) {
            @$query['FileTransferInUnit'] = $request->fileTransferInUnit;
        }

        if (null !== $request->fileTransferOutSize) {
            @$query['FileTransferOutSize'] = $request->fileTransferOutSize;
        }

        if (null !== $request->fileTransferOutUnit) {
            @$query['FileTransferOutUnit'] = $request->fileTransferOutUnit;
        }

        if (null !== $request->fileTransferSizeLimit) {
            @$query['FileTransferSizeLimit'] = $request->fileTransferSizeLimit;
        }

        if (null !== $request->fileTransferSpeed) {
            @$query['FileTransferSpeed'] = $request->fileTransferSpeed;
        }

        if (null !== $request->fileTransferSpeedLocation) {
            @$query['FileTransferSpeedLocation'] = $request->fileTransferSpeedLocation;
        }

        if (null !== $request->folderSync) {
            @$query['FolderSync'] = $request->folderSync;
        }

        if (null !== $request->gpuAcceleration) {
            @$query['GpuAcceleration'] = $request->gpuAcceleration;
        }

        if (null !== $request->hoverConfigMsg) {
            @$query['HoverConfigMsg'] = $request->hoverConfigMsg;
        }

        if (null !== $request->html5FileTransfer) {
            @$query['Html5FileTransfer'] = $request->html5FileTransfer;
        }

        if (null !== $request->internetCommunicationProtocol) {
            @$query['InternetCommunicationProtocol'] = $request->internetCommunicationProtocol;
        }

        if (null !== $request->internetPrinter) {
            @$query['InternetPrinter'] = $request->internetPrinter;
        }

        if (null !== $request->keyboardControl) {
            @$query['KeyboardControl'] = $request->keyboardControl;
        }

        if (null !== $request->localDrive) {
            @$query['LocalDrive'] = $request->localDrive;
        }

        if (null !== $request->maxReconnectTime) {
            @$query['MaxReconnectTime'] = $request->maxReconnectTime;
        }

        if (null !== $request->mcpService) {
            @$query['McpService'] = $request->mcpService;
        }

        if (null !== $request->memoryDownGradeDuration) {
            @$query['MemoryDownGradeDuration'] = $request->memoryDownGradeDuration;
        }

        if (null !== $request->memoryOverload) {
            @$query['MemoryOverload'] = $request->memoryOverload;
        }

        if (null !== $request->memoryProcessors) {
            @$query['MemoryProcessors'] = $request->memoryProcessors;
        }

        if (null !== $request->memoryProtectedMode) {
            @$query['MemoryProtectedMode'] = $request->memoryProtectedMode;
        }

        if (null !== $request->memoryRateLimit) {
            @$query['MemoryRateLimit'] = $request->memoryRateLimit;
        }

        if (null !== $request->memorySampleDuration) {
            @$query['MemorySampleDuration'] = $request->memorySampleDuration;
        }

        if (null !== $request->memorySingleRateLimit) {
            @$query['MemorySingleRateLimit'] = $request->memorySingleRateLimit;
        }

        if (null !== $request->mobileRestart) {
            @$query['MobileRestart'] = $request->mobileRestart;
        }

        if (null !== $request->mobileSafeMenu) {
            @$query['MobileSafeMenu'] = $request->mobileSafeMenu;
        }

        if (null !== $request->mobileShutdown) {
            @$query['MobileShutdown'] = $request->mobileShutdown;
        }

        if (null !== $request->mobileWuyingKeeper) {
            @$query['MobileWuyingKeeper'] = $request->mobileWuyingKeeper;
        }

        if (null !== $request->mobileWyAssistant) {
            @$query['MobileWyAssistant'] = $request->mobileWyAssistant;
        }

        if (null !== $request->modelLibrary) {
            @$query['ModelLibrary'] = $request->modelLibrary;
        }

        if (null !== $request->multiScreen) {
            @$query['MultiScreen'] = $request->multiScreen;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->netRedirect) {
            @$query['NetRedirect'] = $request->netRedirect;
        }

        if (null !== $request->netRedirectRule) {
            @$query['NetRedirectRule'] = $request->netRedirectRule;
        }

        if (null !== $request->noOperationDisconnect) {
            @$query['NoOperationDisconnect'] = $request->noOperationDisconnect;
        }

        if (null !== $request->noOperationDisconnectTime) {
            @$query['NoOperationDisconnectTime'] = $request->noOperationDisconnectTime;
        }

        if (null !== $request->portProxy) {
            @$query['PortProxy'] = $request->portProxy;
        }

        if (null !== $request->printerAlert) {
            @$query['PrinterAlert'] = $request->printerAlert;
        }

        if (null !== $request->printerAlertContent) {
            @$query['PrinterAlertContent'] = $request->printerAlertContent;
        }

        if (null !== $request->printerAlertTitle) {
            @$query['PrinterAlertTitle'] = $request->printerAlertTitle;
        }

        if (null !== $request->printerRedirect) {
            @$query['PrinterRedirect'] = $request->printerRedirect;
        }

        if (null !== $request->qualityEnhancement) {
            @$query['QualityEnhancement'] = $request->qualityEnhancement;
        }

        if (null !== $request->recordEventDuration) {
            @$query['RecordEventDuration'] = $request->recordEventDuration;
        }

        if (null !== $request->recordEventFileExts) {
            @$query['RecordEventFileExts'] = $request->recordEventFileExts;
        }

        if (null !== $request->recordEventFilePaths) {
            @$query['RecordEventFilePaths'] = $request->recordEventFilePaths;
        }

        if (null !== $request->recordEventLevels) {
            @$query['RecordEventLevels'] = $request->recordEventLevels;
        }

        if (null !== $request->recordEventRegisters) {
            @$query['RecordEventRegisters'] = $request->recordEventRegisters;
        }

        if (null !== $request->recordEvents) {
            @$query['RecordEvents'] = $request->recordEvents;
        }

        if (null !== $request->recording) {
            @$query['Recording'] = $request->recording;
        }

        if (null !== $request->recordingAudio) {
            @$query['RecordingAudio'] = $request->recordingAudio;
        }

        if (null !== $request->recordingDuration) {
            @$query['RecordingDuration'] = $request->recordingDuration;
        }

        if (null !== $request->recordingEndTime) {
            @$query['RecordingEndTime'] = $request->recordingEndTime;
        }

        if (null !== $request->recordingExpires) {
            @$query['RecordingExpires'] = $request->recordingExpires;
        }

        if (null !== $request->recordingFps) {
            @$query['RecordingFps'] = $request->recordingFps;
        }

        if (null !== $request->recordingStartTime) {
            @$query['RecordingStartTime'] = $request->recordingStartTime;
        }

        if (null !== $request->recordingUserNotify) {
            @$query['RecordingUserNotify'] = $request->recordingUserNotify;
        }

        if (null !== $request->recordingUserNotifyMessage) {
            @$query['RecordingUserNotifyMessage'] = $request->recordingUserNotifyMessage;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->remoteCoordinate) {
            @$query['RemoteCoordinate'] = $request->remoteCoordinate;
        }

        if (null !== $request->resetDesktop) {
            @$query['ResetDesktop'] = $request->resetDesktop;
        }

        if (null !== $request->resolutionDpi) {
            @$query['ResolutionDpi'] = $request->resolutionDpi;
        }

        if (null !== $request->resolutionHeight) {
            @$query['ResolutionHeight'] = $request->resolutionHeight;
        }

        if (null !== $request->resolutionModel) {
            @$query['ResolutionModel'] = $request->resolutionModel;
        }

        if (null !== $request->resolutionWidth) {
            @$query['ResolutionWidth'] = $request->resolutionWidth;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->safeMenu) {
            @$query['SafeMenu'] = $request->safeMenu;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->scopeValue) {
            @$query['ScopeValue'] = $request->scopeValue;
        }

        if (null !== $request->screenDisplayMode) {
            @$query['ScreenDisplayMode'] = $request->screenDisplayMode;
        }

        if (null !== $request->sessionMaxRateKbps) {
            @$query['SessionMaxRateKbps'] = $request->sessionMaxRateKbps;
        }

        if (null !== $request->smoothEnhancement) {
            @$query['SmoothEnhancement'] = $request->smoothEnhancement;
        }

        if (null !== $request->statusMonitor) {
            @$query['StatusMonitor'] = $request->statusMonitor;
        }

        if (null !== $request->streamingMode) {
            @$query['StreamingMode'] = $request->streamingMode;
        }

        if (null !== $request->targetFps) {
            @$query['TargetFps'] = $request->targetFps;
        }

        if (null !== $request->taskbar) {
            @$query['Taskbar'] = $request->taskbar;
        }

        if (null !== $request->threeScreen) {
            @$query['ThreeScreen'] = $request->threeScreen;
        }

        if (null !== $request->usbRedirect) {
            @$query['UsbRedirect'] = $request->usbRedirect;
        }

        if (null !== $request->usbSupplyRedirectRule) {
            @$query['UsbSupplyRedirectRule'] = $request->usbSupplyRedirectRule;
        }

        if (null !== $request->useTime) {
            @$query['UseTime'] = $request->useTime;
        }

        if (null !== $request->videoEncAvgKbps) {
            @$query['VideoEncAvgKbps'] = $request->videoEncAvgKbps;
        }

        if (null !== $request->videoEncMaxQP) {
            @$query['VideoEncMaxQP'] = $request->videoEncMaxQP;
        }

        if (null !== $request->videoEncMinQP) {
            @$query['VideoEncMinQP'] = $request->videoEncMinQP;
        }

        if (null !== $request->videoEncPeakKbps) {
            @$query['VideoEncPeakKbps'] = $request->videoEncPeakKbps;
        }

        if (null !== $request->videoEncPolicy) {
            @$query['VideoEncPolicy'] = $request->videoEncPolicy;
        }

        if (null !== $request->videoRedirect) {
            @$query['VideoRedirect'] = $request->videoRedirect;
        }

        if (null !== $request->visualQuality) {
            @$query['VisualQuality'] = $request->visualQuality;
        }

        if (null !== $request->watermark) {
            @$query['Watermark'] = $request->watermark;
        }

        if (null !== $request->watermarkAntiCam) {
            @$query['WatermarkAntiCam'] = $request->watermarkAntiCam;
        }

        if (null !== $request->watermarkColor) {
            @$query['WatermarkColor'] = $request->watermarkColor;
        }

        if (null !== $request->watermarkColumnAmount) {
            @$query['WatermarkColumnAmount'] = $request->watermarkColumnAmount;
        }

        if (null !== $request->watermarkCustomText) {
            @$query['WatermarkCustomText'] = $request->watermarkCustomText;
        }

        if (null !== $request->watermarkDegree) {
            @$query['WatermarkDegree'] = $request->watermarkDegree;
        }

        if (null !== $request->watermarkFontSize) {
            @$query['WatermarkFontSize'] = $request->watermarkFontSize;
        }

        if (null !== $request->watermarkFontStyle) {
            @$query['WatermarkFontStyle'] = $request->watermarkFontStyle;
        }

        if (null !== $request->watermarkPower) {
            @$query['WatermarkPower'] = $request->watermarkPower;
        }

        if (null !== $request->watermarkRowAmount) {
            @$query['WatermarkRowAmount'] = $request->watermarkRowAmount;
        }

        if (null !== $request->watermarkSecurity) {
            @$query['WatermarkSecurity'] = $request->watermarkSecurity;
        }

        if (null !== $request->watermarkShadow) {
            @$query['WatermarkShadow'] = $request->watermarkShadow;
        }

        if (null !== $request->watermarkTransparencyValue) {
            @$query['WatermarkTransparencyValue'] = $request->watermarkTransparencyValue;
        }

        if (null !== $request->watermarkType) {
            @$query['WatermarkType'] = $request->watermarkType;
        }

        if (null !== $request->wuyingKeeper) {
            @$query['WuyingKeeper'] = $request->wuyingKeeper;
        }

        if (null !== $request->wyAssistant) {
            @$query['WyAssistant'] = $request->wyAssistant;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCenterPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCenterPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a region-independent cloud desktop policy.
     *
     * @param request - CreateCenterPolicyRequest
     *
     * @returns CreateCenterPolicyResponse
     *
     * @param CreateCenterPolicyRequest $request
     *
     * @return CreateCenterPolicyResponse
     */
    public function createCenterPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCenterPolicyWithOptions($request, $runtime);
    }

    /**
     * Grants organization authorization for a cloud disk.
     *
     * @remarks
     * The cloud disk team list is synchronized from the Wuying client by navigating to User Management > Organizational structure. To use a team space, you must move users to a specified organization in the user management interface. Then, the users can view the team space menu bar in the cloud disk client.
     *
     * @param request - CreateCloudDriveGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudDriveGroupResponse
     *
     * @param CreateCloudDriveGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateCloudDriveGroupResponse
     */
    public function createCloudDriveGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adminUserIds) {
            @$query['AdminUserIds'] = $request->adminUserIds;
        }

        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->totalSize) {
            @$query['TotalSize'] = $request->totalSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCloudDriveGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCloudDriveGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants organization authorization for a cloud disk.
     *
     * @remarks
     * The cloud disk team list is synchronized from the Wuying client by navigating to User Management > Organizational structure. To use a team space, you must move users to a specified organization in the user management interface. Then, the users can view the team space menu bar in the cloud disk client.
     *
     * @param request - CreateCloudDriveGroupRequest
     *
     * @returns CreateCloudDriveGroupResponse
     *
     * @param CreateCloudDriveGroupRequest $request
     *
     * @return CreateCloudDriveGroupResponse
     */
    public function createCloudDriveGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCloudDriveGroupWithOptions($request, $runtime);
    }

    /**
     * Creates an enterprise network-attached storage (NAS) drive (formerly Wuying CloudDisk).
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and pricing of enterprise NAS drives. For more information, see [Enterprise NAS drive overview](https://help.aliyun.com/document_detail/386301.html).
     *
     * @param request - CreateCloudDriveServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudDriveServiceResponse
     *
     * @param CreateCloudDriveServiceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateCloudDriveServiceResponse
     */
    public function createCloudDriveServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->cdsChargeType) {
            @$query['CdsChargeType'] = $request->cdsChargeType;
        }

        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->maxSize) {
            @$query['MaxSize'] = $request->maxSize;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteType) {
            @$query['OfficeSiteType'] = $request->officeSiteType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->solutionId) {
            @$query['SolutionId'] = $request->solutionId;
        }

        if (null !== $request->userCount) {
            @$query['UserCount'] = $request->userCount;
        }

        if (null !== $request->userMaxSize) {
            @$query['UserMaxSize'] = $request->userMaxSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCloudDriveService',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCloudDriveServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an enterprise network-attached storage (NAS) drive (formerly Wuying CloudDisk).
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and pricing of enterprise NAS drives. For more information, see [Enterprise NAS drive overview](https://help.aliyun.com/document_detail/386301.html).
     *
     * @param request - CreateCloudDriveServiceRequest
     *
     * @returns CreateCloudDriveServiceResponse
     *
     * @param CreateCloudDriveServiceRequest $request
     *
     * @return CreateCloudDriveServiceResponse
     */
    public function createCloudDriveService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCloudDriveServiceWithOptions($request, $runtime);
    }

    /**
     * Adds a personal drive for a user in an enterprise network drive.
     *
     * @param request - CreateCloudDriveUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudDriveUsersResponse
     *
     * @param CreateCloudDriveUsersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateCloudDriveUsersResponse
     */
    public function createCloudDriveUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userMaxSize) {
            @$query['UserMaxSize'] = $request->userMaxSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCloudDriveUsers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCloudDriveUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a personal drive for a user in an enterprise network drive.
     *
     * @param request - CreateCloudDriveUsersRequest
     *
     * @returns CreateCloudDriveUsersResponse
     *
     * @param CreateCloudDriveUsersRequest $request
     *
     * @return CreateCloudDriveUsersResponse
     */
    public function createCloudDriveUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCloudDriveUsersWithOptions($request, $runtime);
    }

    /**
     * Creates a configuration group. The configuration group contains the configuration information of scheduled tasks for cloud desktops.
     *
     * @param request - CreateConfigGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateConfigGroupResponse
     *
     * @param CreateConfigGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateConfigGroupResponse
     */
    public function createConfigGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configTimers) {
            @$query['ConfigTimers'] = $request->configTimers;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->productType) {
            @$query['ProductType'] = $request->productType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateConfigGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateConfigGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a configuration group. The configuration group contains the configuration information of scheduled tasks for cloud desktops.
     *
     * @param request - CreateConfigGroupRequest
     *
     * @returns CreateConfigGroupResponse
     *
     * @param CreateConfigGroupRequest $request
     *
     * @return CreateConfigGroupResponse
     */
    public function createConfigGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createConfigGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a shared cloud desktop.
     *
     * @remarks
     * - For information about the features, Common scenarios, limits, and scaling policy of shared cloud desktops, see [Overview of shared cloud desktops (formerly cloud desktop pools)](https://help.aliyun.com/document_detail/290959.html).
     * - Before you invoke this operation, make sure that required prerequisite resources such as office networks, cloud desktop templates, and policy are created.
     *
     * @param request - CreateDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDesktopGroupResponse
     *
     * @param CreateDesktopGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateDesktopGroupResponse
     */
    public function createDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allClassifyUsers) {
            @$query['AllClassifyUsers'] = $request->allClassifyUsers;
        }

        if (null !== $request->allowAutoSetup) {
            @$query['AllowAutoSetup'] = $request->allowAutoSetup;
        }

        if (null !== $request->allowBufferCount) {
            @$query['AllowBufferCount'] = $request->allowBufferCount;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bindAmount) {
            @$query['BindAmount'] = $request->bindAmount;
        }

        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->buyDesktopsCount) {
            @$query['BuyDesktopsCount'] = $request->buyDesktopsCount;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->classify) {
            @$query['Classify'] = $request->classify;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->comments) {
            @$query['Comments'] = $request->comments;
        }

        if (null !== $request->connectDuration) {
            @$query['ConnectDuration'] = $request->connectDuration;
        }

        if (null !== $request->dataDiskCategory) {
            @$query['DataDiskCategory'] = $request->dataDiskCategory;
        }

        if (null !== $request->dataDiskPerLevel) {
            @$query['DataDiskPerLevel'] = $request->dataDiskPerLevel;
        }

        if (null !== $request->dataDiskSize) {
            @$query['DataDiskSize'] = $request->dataDiskSize;
        }

        if (null !== $request->defaultInitDesktopCount) {
            @$query['DefaultInitDesktopCount'] = $request->defaultInitDesktopCount;
        }

        if (null !== $request->defaultLanguage) {
            @$query['DefaultLanguage'] = $request->defaultLanguage;
        }

        if (null !== $request->deleteDuration) {
            @$query['DeleteDuration'] = $request->deleteDuration;
        }

        if (null !== $request->desktopGroupName) {
            @$query['DesktopGroupName'] = $request->desktopGroupName;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->exclusiveType) {
            @$query['ExclusiveType'] = $request->exclusiveType;
        }

        if (null !== $request->fileSystemId) {
            @$query['FileSystemId'] = $request->fileSystemId;
        }

        if (null !== $request->groupAmount) {
            @$query['GroupAmount'] = $request->groupAmount;
        }

        if (null !== $request->groupVersion) {
            @$query['GroupVersion'] = $request->groupVersion;
        }

        if (null !== $request->hostname) {
            @$query['Hostname'] = $request->hostname;
        }

        if (null !== $request->idleDisconnectDuration) {
            @$query['IdleDisconnectDuration'] = $request->idleDisconnectDuration;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->keepDuration) {
            @$query['KeepDuration'] = $request->keepDuration;
        }

        if (null !== $request->loadPolicy) {
            @$query['LoadPolicy'] = $request->loadPolicy;
        }

        if (null !== $request->maxDesktopsCount) {
            @$query['MaxDesktopsCount'] = $request->maxDesktopsCount;
        }

        if (null !== $request->minDesktopsCount) {
            @$query['MinDesktopsCount'] = $request->minDesktopsCount;
        }

        if (null !== $request->multiResource) {
            @$query['MultiResource'] = $request->multiResource;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->ownType) {
            @$query['OwnType'] = $request->ownType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->profileFollowSwitch) {
            @$query['ProfileFollowSwitch'] = $request->profileFollowSwitch;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->ratioThreshold) {
            @$query['RatioThreshold'] = $request->ratioThreshold;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->resetType) {
            @$query['ResetType'] = $request->resetType;
        }

        if (null !== $request->scaleStrategyId) {
            @$query['ScaleStrategyId'] = $request->scaleStrategyId;
        }

        if (null !== $request->sessionType) {
            @$query['SessionType'] = $request->sessionType;
        }

        if (null !== $request->simpleUserGroupId) {
            @$query['SimpleUserGroupId'] = $request->simpleUserGroupId;
        }

        if (null !== $request->snapshotPolicyId) {
            @$query['SnapshotPolicyId'] = $request->snapshotPolicyId;
        }

        if (null !== $request->stopDuration) {
            @$query['StopDuration'] = $request->stopDuration;
        }

        if (null !== $request->systemDiskCategory) {
            @$query['SystemDiskCategory'] = $request->systemDiskCategory;
        }

        if (null !== $request->systemDiskPerLevel) {
            @$query['SystemDiskPerLevel'] = $request->systemDiskPerLevel;
        }

        if (null !== $request->systemDiskSize) {
            @$query['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->timerGroupId) {
            @$query['TimerGroupId'] = $request->timerGroupId;
        }

        if (null !== $request->userGroupName) {
            @$query['UserGroupName'] = $request->userGroupName;
        }

        if (null !== $request->userOuPath) {
            @$query['UserOuPath'] = $request->userOuPath;
        }

        if (null !== $request->volumeEncryptionEnabled) {
            @$query['VolumeEncryptionEnabled'] = $request->volumeEncryptionEnabled;
        }

        if (null !== $request->volumeEncryptionKey) {
            @$query['VolumeEncryptionKey'] = $request->volumeEncryptionKey;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a shared cloud desktop.
     *
     * @remarks
     * - For information about the features, Common scenarios, limits, and scaling policy of shared cloud desktops, see [Overview of shared cloud desktops (formerly cloud desktop pools)](https://help.aliyun.com/document_detail/290959.html).
     * - Before you invoke this operation, make sure that required prerequisite resources such as office networks, cloud desktop templates, and policy are created.
     *
     * @param request - CreateDesktopGroupRequest
     *
     * @returns CreateDesktopGroupResponse
     *
     * @param CreateDesktopGroupRequest $request
     *
     * @return CreateDesktopGroupResponse
     */
    public function createDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * 创建桌面超卖组.
     *
     * @param request - CreateDesktopOversoldGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDesktopOversoldGroupResponse
     *
     * @param CreateDesktopOversoldGroupRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateDesktopOversoldGroupResponse
     */
    public function createDesktopOversoldGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->concurrenceCount) {
            @$query['ConcurrenceCount'] = $request->concurrenceCount;
        }

        if (null !== $request->dataDiskSize) {
            @$query['DataDiskSize'] = $request->dataDiskSize;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->idleDisconnectDuration) {
            @$query['IdleDisconnectDuration'] = $request->idleDisconnectDuration;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->keepDuration) {
            @$query['KeepDuration'] = $request->keepDuration;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->oversoldUserCount) {
            @$query['OversoldUserCount'] = $request->oversoldUserCount;
        }

        if (null !== $request->oversoldWarn) {
            @$query['OversoldWarn'] = $request->oversoldWarn;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->stopDuration) {
            @$query['StopDuration'] = $request->stopDuration;
        }

        if (null !== $request->systemDiskSize) {
            @$query['SystemDiskSize'] = $request->systemDiskSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDesktopOversoldGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDesktopOversoldGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 创建桌面超卖组.
     *
     * @param request - CreateDesktopOversoldGroupRequest
     *
     * @returns CreateDesktopOversoldGroupResponse
     *
     * @param CreateDesktopOversoldGroupRequest $request
     *
     * @return CreateDesktopOversoldGroupResponse
     */
    public function createDesktopOversoldGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDesktopOversoldGroupWithOptions($request, $runtime);
    }

    /**
     * Creates one or more cloud desktops. If user information is provided during creation, the cloud desktops are directly assigned.
     *
     * @remarks
     * Before creating a cloud desktop, complete the following preparations:
     * - An office network (formerly workspace) and users are created. For related API operations or documentation, refer to:
     *     - Simple office network: [CreateSimpleOfficeSite](https://help.aliyun.com/document_detail/215416.html) and [CreateUsers](https://help.aliyun.com/document_detail/437832.html).
     *     - AD office network: [CreateADConnectorOfficeSite](https://help.aliyun.com/document_detail/215417.html) and [Create AD users](https://help.aliyun.com/document_detail/188619.html).
     * - [CreatePolicyGroup](https://help.aliyun.com/document_detail/188889.html) is called to create a policy, or an existing policy is used.
     * **Call examples:**
     * <details>
     * <summary>Sample request parameters for creating a cloud desktop by using a template</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "PolicyGroupId": "system-all-enabled-policy",
     *   "ChargeType": "PostPaid",
     *   "BundleId": "b-enterprise_office_8c16g_windows2022"
     * }
     * ```
     * </details>
     * <details>
     * <summary>Sample request parameters for creating a cloud desktop without a template</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "PolicyGroupId": "system-all-enabled-policy",
     *   "ChargeType": "PostPaid",
     *   "DesktopAttachment": {
     *     "ImageId": "desktopimage-windows-server-2022-64-asp",
     *     "SystemDiskSize": "40",
     *     "DataDiskSize": "0",
     *     "DefaultLanguage": "zh-CN",
     *     "DesktopType": "eds.enterprise_office.4c8g"
     *   }
     * }
     * ```
     * </details>
     * <details>
     * <summary>Sample request parameters for creating a cloud desktop with a monthly hourly plan</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "PolicyGroupId": "system-all-enabled-policy",
     *   "ChargeType": "PostPaid",
     *   "DesktopAttachment": {
     *     "ImageId": "desktopimage-windows-server-2022-64-asp",
     *     "SystemDiskSize": "40",
     *     "DataDiskSize": "0",
     *     "DefaultLanguage": "zh-CN",
     *     "DesktopType": "eds.enterprise_office.4c8g"
     *   },
     *   "MonthDesktopSetting": {
     *     "UseDuration": "120"
     *   },
     *   "Period": "1",
     *   "PeriodUnit": "Month"
     * }
     * ```
     * </details>
     * <details>
     * <summary>Sample request parameters for creating agent resources</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "BundleId": "b-openclaw-linux",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "ChargeType": "PostPaid",
     *   "DesktopAttachment": {
     *     "DesktopType": "cloud.space.4c.8g"
     *   },
     *   "PurchaseOptions": {
     *     "MonthlyCredits": "120"
     *   },
     *   "Period": "1",
     *   "PeriodUnit": "Month"
     * }
     * ```
     * </details>
     * To allow cloud desktops to automatically execute custom command scripts, use the `UserCommands` field to configure custom commands.
     *
     * @param tmpReq - CreateDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDesktopsResponse
     *
     * @param CreateDesktopsRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return CreateDesktopsResponse
     */
    public function createDesktopsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDesktopsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->desktopAttachment) {
            $request->desktopAttachmentShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->desktopAttachment, 'DesktopAttachment', 'json');
        }

        if (null !== $tmpReq->desktopNameModel) {
            $request->desktopNameModelShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->desktopNameModel, 'DesktopNameModel', 'json');
        }

        if (null !== $tmpReq->purchaseOptions) {
            $request->purchaseOptionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->purchaseOptions, 'PurchaseOptions', 'json');
        }

        $query = [];
        if (null !== $request->amount) {
            @$query['Amount'] = $request->amount;
        }

        if (null !== $request->appRuleId) {
            @$query['AppRuleId'] = $request->appRuleId;
        }

        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->bundleModels) {
            @$query['BundleModels'] = $request->bundleModels;
        }

        if (null !== $request->channelCookie) {
            @$query['ChannelCookie'] = $request->channelCookie;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->desktopAttachmentShrink) {
            @$query['DesktopAttachment'] = $request->desktopAttachmentShrink;
        }

        if (null !== $request->desktopMemberIp) {
            @$query['DesktopMemberIp'] = $request->desktopMemberIp;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->desktopNameModelShrink) {
            @$query['DesktopNameModel'] = $request->desktopNameModelShrink;
        }

        if (null !== $request->desktopNameSuffix) {
            @$query['DesktopNameSuffix'] = $request->desktopNameSuffix;
        }

        if (null !== $request->desktopTimers) {
            @$query['DesktopTimers'] = $request->desktopTimers;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->extendInfo) {
            @$query['ExtendInfo'] = $request->extendInfo;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->hostGpuDriverVersion) {
            @$query['HostGpuDriverVersion'] = $request->hostGpuDriverVersion;
        }

        if (null !== $request->hostname) {
            @$query['Hostname'] = $request->hostname;
        }

        if (null !== $request->monthDesktopSetting) {
            @$query['MonthDesktopSetting'] = $request->monthDesktopSetting;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->ouPath) {
            @$query['OuPath'] = $request->ouPath;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->purchaseOptionsShrink) {
            @$query['PurchaseOptions'] = $request->purchaseOptionsShrink;
        }

        if (null !== $request->qosRuleId) {
            @$query['QosRuleId'] = $request->qosRuleId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->reservePoolId) {
            @$query['ReservePoolId'] = $request->reservePoolId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->savingPlanId) {
            @$query['SavingPlanId'] = $request->savingPlanId;
        }

        if (null !== $request->snapshotPolicyId) {
            @$query['SnapshotPolicyId'] = $request->snapshotPolicyId;
        }

        if (null !== $request->subPayType) {
            @$query['SubPayType'] = $request->subPayType;
        }

        if (null !== $request->subnetId) {
            @$query['SubnetId'] = $request->subnetId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->timerGroupId) {
            @$query['TimerGroupId'] = $request->timerGroupId;
        }

        if (null !== $request->userAssignMode) {
            @$query['UserAssignMode'] = $request->userAssignMode;
        }

        if (null !== $request->userCommands) {
            @$query['UserCommands'] = $request->userCommands;
        }

        if (null !== $request->userName) {
            @$query['UserName'] = $request->userName;
        }

        if (null !== $request->volumeEncryptionEnabled) {
            @$query['VolumeEncryptionEnabled'] = $request->volumeEncryptionEnabled;
        }

        if (null !== $request->volumeEncryptionKey) {
            @$query['VolumeEncryptionKey'] = $request->volumeEncryptionKey;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates one or more cloud desktops. If user information is provided during creation, the cloud desktops are directly assigned.
     *
     * @remarks
     * Before creating a cloud desktop, complete the following preparations:
     * - An office network (formerly workspace) and users are created. For related API operations or documentation, refer to:
     *     - Simple office network: [CreateSimpleOfficeSite](https://help.aliyun.com/document_detail/215416.html) and [CreateUsers](https://help.aliyun.com/document_detail/437832.html).
     *     - AD office network: [CreateADConnectorOfficeSite](https://help.aliyun.com/document_detail/215417.html) and [Create AD users](https://help.aliyun.com/document_detail/188619.html).
     * - [CreatePolicyGroup](https://help.aliyun.com/document_detail/188889.html) is called to create a policy, or an existing policy is used.
     * **Call examples:**
     * <details>
     * <summary>Sample request parameters for creating a cloud desktop by using a template</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "PolicyGroupId": "system-all-enabled-policy",
     *   "ChargeType": "PostPaid",
     *   "BundleId": "b-enterprise_office_8c16g_windows2022"
     * }
     * ```
     * </details>
     * <details>
     * <summary>Sample request parameters for creating a cloud desktop without a template</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "PolicyGroupId": "system-all-enabled-policy",
     *   "ChargeType": "PostPaid",
     *   "DesktopAttachment": {
     *     "ImageId": "desktopimage-windows-server-2022-64-asp",
     *     "SystemDiskSize": "40",
     *     "DataDiskSize": "0",
     *     "DefaultLanguage": "zh-CN",
     *     "DesktopType": "eds.enterprise_office.4c8g"
     *   }
     * }
     * ```
     * </details>
     * <details>
     * <summary>Sample request parameters for creating a cloud desktop with a monthly hourly plan</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "PolicyGroupId": "system-all-enabled-policy",
     *   "ChargeType": "PostPaid",
     *   "DesktopAttachment": {
     *     "ImageId": "desktopimage-windows-server-2022-64-asp",
     *     "SystemDiskSize": "40",
     *     "DataDiskSize": "0",
     *     "DefaultLanguage": "zh-CN",
     *     "DesktopType": "eds.enterprise_office.4c8g"
     *   },
     *   "MonthDesktopSetting": {
     *     "UseDuration": "120"
     *   },
     *   "Period": "1",
     *   "PeriodUnit": "Month"
     * }
     * ```
     * </details>
     * <details>
     * <summary>Sample request parameters for creating agent resources</summary>
     * ```
     * {
     *   "RegionId": "cn-hangzhou",
     *   "BundleId": "b-openclaw-linux",
     *   "DesktopName": "test-desktop-name",
     *   "Amount": "1",
     *   "OfficeSiteId": "cn-hangzhou+dir-xxx",// An office network must be created in advance.
     *   "ChargeType": "PostPaid",
     *   "DesktopAttachment": {
     *     "DesktopType": "cloud.space.4c.8g"
     *   },
     *   "PurchaseOptions": {
     *     "MonthlyCredits": "120"
     *   },
     *   "Period": "1",
     *   "PeriodUnit": "Month"
     * }
     * ```
     * </details>
     * To allow cloud desktops to automatically execute custom command scripts, use the `UserCommands` field to configure custom commands.
     *
     * @param request - CreateDesktopsRequest
     *
     * @returns CreateDesktopsResponse
     *
     * @param CreateDesktopsRequest $request
     *
     * @return CreateDesktopsResponse
     */
    public function createDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDesktopsWithOptions($request, $runtime);
    }

    /**
     * Enables the disk encryption feature and adds the service-linked role (SLR) for enterprise cloud disk encryption under the RAM user.
     *
     * @param request - CreateDiskEncryptionServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDiskEncryptionServiceResponse
     *
     * @param CreateDiskEncryptionServiceRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateDiskEncryptionServiceResponse
     */
    public function createDiskEncryptionServiceWithOptions($request, $runtime)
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
            'action' => 'CreateDiskEncryptionService',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDiskEncryptionServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the disk encryption feature and adds the service-linked role (SLR) for enterprise cloud disk encryption under the RAM user.
     *
     * @param request - CreateDiskEncryptionServiceRequest
     *
     * @returns CreateDiskEncryptionServiceResponse
     *
     * @param CreateDiskEncryptionServiceRequest $request
     *
     * @return CreateDiskEncryptionServiceResponse
     */
    public function createDiskEncryptionService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDiskEncryptionServiceWithOptions($request, $runtime);
    }

    /**
     * Creates a user-level storage resource.
     *
     * @param request - CreateDriveRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDriveResponse
     *
     * @param CreateDriveRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateDriveResponse
     */
    public function createDriveWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliUid) {
            @$query['AliUid'] = $request->aliUid;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->driveName) {
            @$query['DriveName'] = $request->driveName;
        }

        if (null !== $request->externalDomainId) {
            @$query['ExternalDomainId'] = $request->externalDomainId;
        }

        if (null !== $request->platforms) {
            @$query['Platforms'] = $request->platforms;
        }

        if (null !== $request->profileRoaming) {
            @$query['ProfileRoaming'] = $request->profileRoaming;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDrive',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDriveResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a user-level storage resource.
     *
     * @param request - CreateDriveRequest
     *
     * @returns CreateDriveResponse
     *
     * @param CreateDriveRequest $request
     *
     * @return CreateDriveResponse
     */
    public function createDrive($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDriveWithOptions($request, $runtime);
    }

    /**
     * Creates a data report export task.
     *
     * @param request - CreateEcdReportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEcdReportTaskResponse
     *
     * @param CreateEcdReportTaskRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateEcdReportTaskResponse
     */
    public function createEcdReportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->filterList) {
            @$query['FilterList'] = $request->filterList;
        }

        if (null !== $request->langType) {
            @$query['LangType'] = $request->langType;
        }

        if (null !== $request->reportFileName) {
            @$query['ReportFileName'] = $request->reportFileName;
        }

        if (null !== $request->subType) {
            @$query['SubType'] = $request->subType;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateEcdReportTask',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEcdReportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data report export task.
     *
     * @param request - CreateEcdReportTaskRequest
     *
     * @returns CreateEcdReportTaskResponse
     *
     * @param CreateEcdReportTaskRequest $request
     *
     * @return CreateEcdReportTaskResponse
     */
    public function createEcdReportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEcdReportTaskWithOptions($request, $runtime);
    }

    /**
     * 添加DNAT条目.
     *
     * @param request - CreateForwardEntryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateForwardEntryResponse
     *
     * @param CreateForwardEntryRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateForwardEntryResponse
     */
    public function createForwardEntryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->externalIp) {
            @$query['ExternalIp'] = $request->externalIp;
        }

        if (null !== $request->externalPort) {
            @$query['ExternalPort'] = $request->externalPort;
        }

        if (null !== $request->forwardEntryName) {
            @$query['ForwardEntryName'] = $request->forwardEntryName;
        }

        if (null !== $request->forwardTableId) {
            @$query['ForwardTableId'] = $request->forwardTableId;
        }

        if (null !== $request->internalIp) {
            @$query['InternalIp'] = $request->internalIp;
        }

        if (null !== $request->internalPort) {
            @$query['InternalPort'] = $request->internalPort;
        }

        if (null !== $request->ipProtocol) {
            @$query['IpProtocol'] = $request->ipProtocol;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateForwardEntry',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateForwardEntryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加DNAT条目.
     *
     * @param request - CreateForwardEntryRequest
     *
     * @returns CreateForwardEntryResponse
     *
     * @param CreateForwardEntryRequest $request
     *
     * @return CreateForwardEntryResponse
     */
    public function createForwardEntry($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createForwardEntryWithOptions($request, $runtime);
    }

    /**
     * Creates a custom image from a deployed cloud computer to quickly create more cloud computers with the same configuration, avoiding repeated configuration each time.
     *
     * @param request - CreateImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateImageResponse
     *
     * @param CreateImageRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateImageResponse
     */
    public function createImageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoCleanUserdata) {
            @$query['AutoCleanUserdata'] = $request->autoCleanUserdata;
        }

        if (null !== $request->dataSnapshotIds) {
            @$query['DataSnapshotIds'] = $request->dataSnapshotIds;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->diskType) {
            @$query['DiskType'] = $request->diskType;
        }

        if (null !== $request->imageName) {
            @$query['ImageName'] = $request->imageName;
        }

        if (null !== $request->imageResourceType) {
            @$query['ImageResourceType'] = $request->imageResourceType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snapshotId) {
            @$query['SnapshotId'] = $request->snapshotId;
        }

        if (null !== $request->snapshotIds) {
            @$query['SnapshotIds'] = $request->snapshotIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateImage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom image from a deployed cloud computer to quickly create more cloud computers with the same configuration, avoiding repeated configuration each time.
     *
     * @param request - CreateImageRequest
     *
     * @returns CreateImageResponse
     *
     * @param CreateImageRequest $request
     *
     * @return CreateImageResponse
     */
    public function createImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createImageWithOptions($request, $runtime);
    }

    /**
     * Creates a NAS file system.
     *
     * @remarks
     * - You can create one NAS file system for each standard office network to share files among cloud computers within the office network.
     * - The system performs automatic creation of a general-purpose NAS file system (with storage-optimized and compute-optimized instance storage types, offering capacities of 10 PiB and 1 PiB respectively) and generates a default mount target.
     * - The NAS file system uses the pay-as-you-go billing method by default. You are charged for the actual storage usage. You can also purchase resource plans to offset the storage usage.
     * For more information, see [Create shared storage NAS](https://help.aliyun.com/document_detail/214481.html).
     *
     * @param request - CreateNASFileSystemRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNASFileSystemResponse
     *
     * @param CreateNASFileSystemRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateNASFileSystemResponse
     */
    public function createNASFileSystemWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->capacity) {
            @$query['Capacity'] = $request->capacity;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->encryptType) {
            @$query['EncryptType'] = $request->encryptType;
        }

        if (null !== $request->fileSystemType) {
            @$query['FileSystemType'] = $request->fileSystemType;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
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
            'action' => 'CreateNASFileSystem',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNASFileSystemResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a NAS file system.
     *
     * @remarks
     * - You can create one NAS file system for each standard office network to share files among cloud computers within the office network.
     * - The system performs automatic creation of a general-purpose NAS file system (with storage-optimized and compute-optimized instance storage types, offering capacities of 10 PiB and 1 PiB respectively) and generates a default mount target.
     * - The NAS file system uses the pay-as-you-go billing method by default. You are charged for the actual storage usage. You can also purchase resource plans to offset the storage usage.
     * For more information, see [Create shared storage NAS](https://help.aliyun.com/document_detail/214481.html).
     *
     * @param request - CreateNASFileSystemRequest
     *
     * @returns CreateNASFileSystemResponse
     *
     * @param CreateNASFileSystemRequest $request
     *
     * @return CreateNASFileSystemResponse
     */
    public function createNASFileSystem($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNASFileSystemWithOptions($request, $runtime);
    }

    /**
     * 新建NAT网关.
     *
     * @param request - CreateNatGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNatGatewayResponse
     *
     * @param CreateNatGatewayRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateNatGatewayResponse
     */
    public function createNatGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'CreateNatGateway',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNatGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 新建NAT网关.
     *
     * @param request - CreateNatGatewayRequest
     *
     * @returns CreateNatGatewayResponse
     *
     * @param CreateNatGatewayRequest $request
     *
     * @return CreateNatGatewayResponse
     */
    public function createNatGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNatGatewayWithOptions($request, $runtime);
    }

    /**
     * Creates a premium bandwidth plan for an office network.
     *
     * @param request - CreateNetworkPackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkPackageResponse
     *
     * @param CreateNetworkPackageRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateNetworkPackageResponse
     */
    public function createNetworkPackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->channelCookie) {
            @$query['ChannelCookie'] = $request->channelCookie;
        }

        if (null !== $request->internetChargeType) {
            @$query['InternetChargeType'] = $request->internetChargeType;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkPackage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetworkPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a premium bandwidth plan for an office network.
     *
     * @param request - CreateNetworkPackageRequest
     *
     * @returns CreateNetworkPackageResponse
     *
     * @param CreateNetworkPackageRequest $request
     *
     * @return CreateNetworkPackageResponse
     */
    public function createNetworkPackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetworkPackageWithOptions($request, $runtime);
    }

    /**
     * Enables Global Accelerator (GA) for an office network.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/425831.html) of Global Accelerator (GA).
     *
     * @param request - CreateOfficeSiteAcceleratorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOfficeSiteAcceleratorResponse
     *
     * @param CreateOfficeSiteAcceleratorRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateOfficeSiteAcceleratorResponse
     */
    public function createOfficeSiteAcceleratorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accelerateRegion) {
            @$query['AccelerateRegion'] = $request->accelerateRegion;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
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
            'action' => 'CreateOfficeSiteAccelerator',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOfficeSiteAcceleratorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables Global Accelerator (GA) for an office network.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/425831.html) of Global Accelerator (GA).
     *
     * @param request - CreateOfficeSiteAcceleratorRequest
     *
     * @returns CreateOfficeSiteAcceleratorResponse
     *
     * @param CreateOfficeSiteAcceleratorRequest $request
     *
     * @return CreateOfficeSiteAcceleratorResponse
     */
    public function createOfficeSiteAccelerator($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOfficeSiteAcceleratorWithOptions($request, $runtime);
    }

    /**
     * Creates a cloud desktop policy.
     *
     * @remarks
     * A cloud desktop policy is a collection of rules that mainly includes performance and security configurations for cloud desktops, such as basic policies for disk mapping, USB redirection, and watermarks, as well as rules for DNS control. For more information, see [Policy overview](https://help.aliyun.com/document_detail/189345.html).
     *
     * @param request - CreatePolicyGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePolicyGroupResponse
     *
     * @param CreatePolicyGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreatePolicyGroupResponse
     */
    public function createPolicyGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adminAccess) {
            @$query['AdminAccess'] = $request->adminAccess;
        }

        if (null !== $request->appContentProtection) {
            @$query['AppContentProtection'] = $request->appContentProtection;
        }

        if (null !== $request->authorizeAccessPolicyRule) {
            @$query['AuthorizeAccessPolicyRule'] = $request->authorizeAccessPolicyRule;
        }

        if (null !== $request->authorizeSecurityPolicyRule) {
            @$query['AuthorizeSecurityPolicyRule'] = $request->authorizeSecurityPolicyRule;
        }

        if (null !== $request->cameraRedirect) {
            @$query['CameraRedirect'] = $request->cameraRedirect;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->clipboard) {
            @$query['Clipboard'] = $request->clipboard;
        }

        if (null !== $request->deviceRedirects) {
            @$query['DeviceRedirects'] = $request->deviceRedirects;
        }

        if (null !== $request->deviceRules) {
            @$query['DeviceRules'] = $request->deviceRules;
        }

        if (null !== $request->domainList) {
            @$query['DomainList'] = $request->domainList;
        }

        if (null !== $request->domainResolveRule) {
            @$query['DomainResolveRule'] = $request->domainResolveRule;
        }

        if (null !== $request->domainResolveRuleType) {
            @$query['DomainResolveRuleType'] = $request->domainResolveRuleType;
        }

        if (null !== $request->endUserApplyAdminCoordinate) {
            @$query['EndUserApplyAdminCoordinate'] = $request->endUserApplyAdminCoordinate;
        }

        if (null !== $request->endUserGroupCoordinate) {
            @$query['EndUserGroupCoordinate'] = $request->endUserGroupCoordinate;
        }

        if (null !== $request->gpuAcceleration) {
            @$query['GpuAcceleration'] = $request->gpuAcceleration;
        }

        if (null !== $request->html5Access) {
            @$query['Html5Access'] = $request->html5Access;
        }

        if (null !== $request->html5FileTransfer) {
            @$query['Html5FileTransfer'] = $request->html5FileTransfer;
        }

        if (null !== $request->internetCommunicationProtocol) {
            @$query['InternetCommunicationProtocol'] = $request->internetCommunicationProtocol;
        }

        if (null !== $request->localDrive) {
            @$query['LocalDrive'] = $request->localDrive;
        }

        if (null !== $request->maxReconnectTime) {
            @$query['MaxReconnectTime'] = $request->maxReconnectTime;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->netRedirect) {
            @$query['NetRedirect'] = $request->netRedirect;
        }

        if (null !== $request->preemptLogin) {
            @$query['PreemptLogin'] = $request->preemptLogin;
        }

        if (null !== $request->preemptLoginUser) {
            @$query['PreemptLoginUser'] = $request->preemptLoginUser;
        }

        if (null !== $request->printerRedirection) {
            @$query['PrinterRedirection'] = $request->printerRedirection;
        }

        if (null !== $request->recordContent) {
            @$query['RecordContent'] = $request->recordContent;
        }

        if (null !== $request->recordContentExpires) {
            @$query['RecordContentExpires'] = $request->recordContentExpires;
        }

        if (null !== $request->recording) {
            @$query['Recording'] = $request->recording;
        }

        if (null !== $request->recordingAudio) {
            @$query['RecordingAudio'] = $request->recordingAudio;
        }

        if (null !== $request->recordingDuration) {
            @$query['RecordingDuration'] = $request->recordingDuration;
        }

        if (null !== $request->recordingEndTime) {
            @$query['RecordingEndTime'] = $request->recordingEndTime;
        }

        if (null !== $request->recordingExpires) {
            @$query['RecordingExpires'] = $request->recordingExpires;
        }

        if (null !== $request->recordingFps) {
            @$query['RecordingFps'] = $request->recordingFps;
        }

        if (null !== $request->recordingStartTime) {
            @$query['RecordingStartTime'] = $request->recordingStartTime;
        }

        if (null !== $request->recordingUserNotify) {
            @$query['RecordingUserNotify'] = $request->recordingUserNotify;
        }

        if (null !== $request->recordingUserNotifyMessage) {
            @$query['RecordingUserNotifyMessage'] = $request->recordingUserNotifyMessage;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->remoteCoordinate) {
            @$query['RemoteCoordinate'] = $request->remoteCoordinate;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->scopeValue) {
            @$query['ScopeValue'] = $request->scopeValue;
        }

        if (null !== $request->usbRedirect) {
            @$query['UsbRedirect'] = $request->usbRedirect;
        }

        if (null !== $request->usbSupplyRedirectRule) {
            @$query['UsbSupplyRedirectRule'] = $request->usbSupplyRedirectRule;
        }

        if (null !== $request->videoRedirect) {
            @$query['VideoRedirect'] = $request->videoRedirect;
        }

        if (null !== $request->visualQuality) {
            @$query['VisualQuality'] = $request->visualQuality;
        }

        if (null !== $request->watermark) {
            @$query['Watermark'] = $request->watermark;
        }

        if (null !== $request->watermarkAntiCam) {
            @$query['WatermarkAntiCam'] = $request->watermarkAntiCam;
        }

        if (null !== $request->watermarkColor) {
            @$query['WatermarkColor'] = $request->watermarkColor;
        }

        if (null !== $request->watermarkDegree) {
            @$query['WatermarkDegree'] = $request->watermarkDegree;
        }

        if (null !== $request->watermarkFontSize) {
            @$query['WatermarkFontSize'] = $request->watermarkFontSize;
        }

        if (null !== $request->watermarkFontStyle) {
            @$query['WatermarkFontStyle'] = $request->watermarkFontStyle;
        }

        if (null !== $request->watermarkPower) {
            @$query['WatermarkPower'] = $request->watermarkPower;
        }

        if (null !== $request->watermarkRowAmount) {
            @$query['WatermarkRowAmount'] = $request->watermarkRowAmount;
        }

        if (null !== $request->watermarkSecurity) {
            @$query['WatermarkSecurity'] = $request->watermarkSecurity;
        }

        if (null !== $request->watermarkTransparency) {
            @$query['WatermarkTransparency'] = $request->watermarkTransparency;
        }

        if (null !== $request->watermarkTransparencyValue) {
            @$query['WatermarkTransparencyValue'] = $request->watermarkTransparencyValue;
        }

        if (null !== $request->watermarkType) {
            @$query['WatermarkType'] = $request->watermarkType;
        }

        if (null !== $request->wyAssistant) {
            @$query['WyAssistant'] = $request->wyAssistant;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePolicyGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePolicyGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cloud desktop policy.
     *
     * @remarks
     * A cloud desktop policy is a collection of rules that mainly includes performance and security configurations for cloud desktops, such as basic policies for disk mapping, USB redirection, and watermarks, as well as rules for DNS control. For more information, see [Policy overview](https://help.aliyun.com/document_detail/189345.html).
     *
     * @param request - CreatePolicyGroupRequest
     *
     * @returns CreatePolicyGroupResponse
     *
     * @param CreatePolicyGroupRequest $request
     *
     * @return CreatePolicyGroupResponse
     */
    public function createPolicyGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPolicyGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a Simple Log Service configuration for exporting file transfer logs.
     *
     * @param request - CreatePostTransferLogToSlsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePostTransferLogToSlsResponse
     *
     * @param CreatePostTransferLogToSlsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreatePostTransferLogToSlsResponse
     */
    public function createPostTransferLogToSlsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->existedProjectName) {
            @$query['ExistedProjectName'] = $request->existedProjectName;
        }

        if (null !== $request->projectName) {
            @$query['ProjectName'] = $request->projectName;
        }

        if (null !== $request->slsRegionId) {
            @$query['SlsRegionId'] = $request->slsRegionId;
        }

        if (null !== $request->ttl) {
            @$query['Ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePostTransferLogToSls',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePostTransferLogToSlsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Simple Log Service configuration for exporting file transfer logs.
     *
     * @param request - CreatePostTransferLogToSlsRequest
     *
     * @returns CreatePostTransferLogToSlsResponse
     *
     * @param CreatePostTransferLogToSlsRequest $request
     *
     * @return CreatePostTransferLogToSlsResponse
     */
    public function createPostTransferLogToSls($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPostTransferLogToSlsWithOptions($request, $runtime);
    }

    /**
     * Creates a bandwidth throttling rule.
     *
     * @remarks
     * Cloud computer templates are divided into system templates and custom templates. System templates are default templates provided by Alibaba Cloud. You can call this operation to create a custom template.
     *
     * @param request - CreateQosRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateQosRuleResponse
     *
     * @param CreateQosRuleRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateQosRuleResponse
     */
    public function createQosRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authAndroidId) {
            @$query['AuthAndroidId'] = $request->authAndroidId;
        }

        if (null !== $request->authDesktopGroupId) {
            @$query['AuthDesktopGroupId'] = $request->authDesktopGroupId;
        }

        if (null !== $request->authDesktopId) {
            @$query['AuthDesktopId'] = $request->authDesktopId;
        }

        if (null !== $request->download) {
            @$query['Download'] = $request->download;
        }

        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->qosRuleName) {
            @$query['QosRuleName'] = $request->qosRuleName;
        }

        if (null !== $request->upload) {
            @$query['Upload'] = $request->upload;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateQosRule',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateQosRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a bandwidth throttling rule.
     *
     * @remarks
     * Cloud computer templates are divided into system templates and custom templates. System templates are default templates provided by Alibaba Cloud. You can call this operation to create a custom template.
     *
     * @param request - CreateQosRuleRequest
     *
     * @returns CreateQosRuleResponse
     *
     * @param CreateQosRuleRequest $request
     *
     * @return CreateQosRuleResponse
     */
    public function createQosRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createQosRuleWithOptions($request, $runtime);
    }

    /**
     * Creates a RAM-type directory.
     *
     * @remarks
     * Before creating a RAM-type directory, complete the following preparations:
     * - Call `CreateVpc` to create a virtual private cloud (VPC) in a region supported by cloud computers.
     * - Call `CreateVSwitch` to create a vSwitch in the same VPC. The zone of the vSwitch must be a zone supported by cloud computers in that region. Call [DescribeZones](https://help.aliyun.com/document_detail/196648.html) to query the zones supported by Elastic Desktop Service in a specific region.
     *
     * @param request - CreateRAMDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRAMDirectoryResponse
     *
     * @param CreateRAMDirectoryRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateRAMDirectoryResponse
     */
    public function createRAMDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopAccessType) {
            @$query['DesktopAccessType'] = $request->desktopAccessType;
        }

        if (null !== $request->directoryName) {
            @$query['DirectoryName'] = $request->directoryName;
        }

        if (null !== $request->enableAdminAccess) {
            @$query['EnableAdminAccess'] = $request->enableAdminAccess;
        }

        if (null !== $request->enableInternetAccess) {
            @$query['EnableInternetAccess'] = $request->enableInternetAccess;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRAMDirectory',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRAMDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a RAM-type directory.
     *
     * @remarks
     * Before creating a RAM-type directory, complete the following preparations:
     * - Call `CreateVpc` to create a virtual private cloud (VPC) in a region supported by cloud computers.
     * - Call `CreateVSwitch` to create a vSwitch in the same VPC. The zone of the vSwitch must be a zone supported by cloud computers in that region. Call [DescribeZones](https://help.aliyun.com/document_detail/196648.html) to query the zones supported by Elastic Desktop Service in a specific region.
     *
     * @param request - CreateRAMDirectoryRequest
     *
     * @returns CreateRAMDirectoryResponse
     *
     * @param CreateRAMDirectoryRequest $request
     *
     * @return CreateRAMDirectoryResponse
     */
    public function createRAMDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRAMDirectoryWithOptions($request, $runtime);
    }

    /**
     * 新建路由条目.
     *
     * @param request - CreateRouteEntryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRouteEntryResponse
     *
     * @param CreateRouteEntryRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateRouteEntryResponse
     */
    public function createRouteEntryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->destinationCidrBlock) {
            @$query['DestinationCidrBlock'] = $request->destinationCidrBlock;
        }

        if (null !== $request->nextHopId) {
            @$query['NextHopId'] = $request->nextHopId;
        }

        if (null !== $request->nextHopType) {
            @$query['NextHopType'] = $request->nextHopType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeEntryName) {
            @$query['RouteEntryName'] = $request->routeEntryName;
        }

        if (null !== $request->routeTableId) {
            @$query['RouteTableId'] = $request->routeTableId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRouteEntry',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRouteEntryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 新建路由条目.
     *
     * @param request - CreateRouteEntryRequest
     *
     * @returns CreateRouteEntryResponse
     *
     * @param CreateRouteEntryRequest $request
     *
     * @return CreateRouteEntryResponse
     */
    public function createRouteEntry($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRouteEntryWithOptions($request, $runtime);
    }

    /**
     * 新建自定义路由表.
     *
     * @param request - CreateRouteTableRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRouteTableResponse
     *
     * @param CreateRouteTableRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateRouteTableResponse
     */
    public function createRouteTableWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeTableName) {
            @$query['RouteTableName'] = $request->routeTableName;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRouteTable',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRouteTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 新建自定义路由表.
     *
     * @param request - CreateRouteTableRequest
     *
     * @returns CreateRouteTableResponse
     *
     * @param CreateRouteTableRequest $request
     *
     * @return CreateRouteTableResponse
     */
    public function createRouteTable($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRouteTableWithOptions($request, $runtime);
    }

    /**
     * Creates the service-linked role (SLR) authorization for WUYING Workspace.
     *
     * @param request - CreateServiceLinkedRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceLinkedRoleResponse
     *
     * @param CreateServiceLinkedRoleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateServiceLinkedRoleResponse
     */
    public function createServiceLinkedRoleWithOptions($request, $runtime)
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
            'action' => 'CreateServiceLinkedRole',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateServiceLinkedRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates the service-linked role (SLR) authorization for WUYING Workspace.
     *
     * @param request - CreateServiceLinkedRoleRequest
     *
     * @returns CreateServiceLinkedRoleResponse
     *
     * @param CreateServiceLinkedRoleRequest $request
     *
     * @return CreateServiceLinkedRoleResponse
     */
    public function createServiceLinkedRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createServiceLinkedRoleWithOptions($request, $runtime);
    }

    /**
     * Elastic Desktop Service supports two account systems: convenience accounts and enterprise AD accounts. Creates an office network (formerly workspace) based on convenience accounts.
     *
     * @param request - CreateSimpleOfficeSiteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSimpleOfficeSiteResponse
     *
     * @param CreateSimpleOfficeSiteRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateSimpleOfficeSiteResponse
     */
    public function createSimpleOfficeSiteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessAttribute) {
            @$query['AccessAttribute'] = $request->accessAttribute;
        }

        if (null !== $request->accountType) {
            @$query['AccountType'] = $request->accountType;
        }

        if (null !== $request->authorityHost) {
            @$query['AuthorityHost'] = $request->authorityHost;
        }

        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->cenOwnerId) {
            @$query['CenOwnerId'] = $request->cenOwnerId;
        }

        if (null !== $request->cidrBlock) {
            @$query['CidrBlock'] = $request->cidrBlock;
        }

        if (null !== $request->clientId) {
            @$query['ClientId'] = $request->clientId;
        }

        if (null !== $request->clientSecret) {
            @$query['ClientSecret'] = $request->clientSecret;
        }

        if (null !== $request->cloudBoxOfficeSite) {
            @$query['CloudBoxOfficeSite'] = $request->cloudBoxOfficeSite;
        }

        if (null !== $request->desktopAccessType) {
            @$query['DesktopAccessType'] = $request->desktopAccessType;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->eid) {
            @$query['Eid'] = $request->eid;
        }

        if (null !== $request->enableAdminAccess) {
            @$query['EnableAdminAccess'] = $request->enableAdminAccess;
        }

        if (null !== $request->enableInternetAccess) {
            @$query['EnableInternetAccess'] = $request->enableInternetAccess;
        }

        if (null !== $request->needVerifyZeroDevice) {
            @$query['NeedVerifyZeroDevice'] = $request->needVerifyZeroDevice;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        if (null !== $request->vpcType) {
            @$query['VpcType'] = $request->vpcType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSimpleOfficeSite',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSimpleOfficeSiteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Elastic Desktop Service supports two account systems: convenience accounts and enterprise AD accounts. Creates an office network (formerly workspace) based on convenience accounts.
     *
     * @param request - CreateSimpleOfficeSiteRequest
     *
     * @returns CreateSimpleOfficeSiteResponse
     *
     * @param CreateSimpleOfficeSiteRequest $request
     *
     * @return CreateSimpleOfficeSiteResponse
     */
    public function createSimpleOfficeSite($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSimpleOfficeSiteWithOptions($request, $runtime);
    }

    /**
     * Create a snapshot for a disk of a cloud computer to back up or restore the data on the disk.
     *
     * @remarks
     * The cloud computer must be in the **Running** or **Stopped** state.
     *
     * @param request - CreateSnapshotRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSnapshotResponse
     *
     * @param CreateSnapshotRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateSnapshotResponse
     */
    public function createSnapshotWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snapshotName) {
            @$query['SnapshotName'] = $request->snapshotName;
        }

        if (null !== $request->sourceDiskType) {
            @$query['SourceDiskType'] = $request->sourceDiskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSnapshot',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSnapshotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Create a snapshot for a disk of a cloud computer to back up or restore the data on the disk.
     *
     * @remarks
     * The cloud computer must be in the **Running** or **Stopped** state.
     *
     * @param request - CreateSnapshotRequest
     *
     * @returns CreateSnapshotResponse
     *
     * @param CreateSnapshotRequest $request
     *
     * @return CreateSnapshotResponse
     */
    public function createSnapshot($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSnapshotWithOptions($request, $runtime);
    }

    /**
     * 添加SNAT条目.
     *
     * @param request - CreateSnatEntryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSnatEntryResponse
     *
     * @param CreateSnatEntryRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateSnatEntryResponse
     */
    public function createSnatEntryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipAffinity) {
            @$query['EipAffinity'] = $request->eipAffinity;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snatEntryName) {
            @$query['SnatEntryName'] = $request->snatEntryName;
        }

        if (null !== $request->snatIp) {
            @$query['SnatIp'] = $request->snatIp;
        }

        if (null !== $request->snatTableId) {
            @$query['SnatTableId'] = $request->snatTableId;
        }

        if (null !== $request->sourceCIDR) {
            @$query['SourceCIDR'] = $request->sourceCIDR;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSnatEntry',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSnatEntryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加SNAT条目.
     *
     * @param request - CreateSnatEntryRequest
     *
     * @returns CreateSnatEntryResponse
     *
     * @param CreateSnatEntryRequest $request
     *
     * @return CreateSnatEntryResponse
     */
    public function createSnatEntry($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSnatEntryWithOptions($request, $runtime);
    }

    /**
     * 新建子网.
     *
     * @param request - CreateSubnetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSubnetResponse
     *
     * @param CreateSubnetRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreateSubnetResponse
     */
    public function createSubnetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cidrBlock) {
            @$query['CidrBlock'] = $request->cidrBlock;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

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
            'action' => 'CreateSubnet',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSubnetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 新建子网.
     *
     * @param request - CreateSubnetRequest
     *
     * @returns CreateSubnetResponse
     *
     * @param CreateSubnetRequest $request
     *
     * @return CreateSubnetResponse
     */
    public function createSubnet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSubnetWithOptions($request, $runtime);
    }

    /**
     * Creates a custom cloud desktop template. A cloud desktop template (template for short) is a collection of cloud desktop configurations used to reduce configuration steps and accelerate the creation of cloud desktops.
     *
     * @remarks
     * When you call this operation, take note of the following items:
     * - Most parameters in an instance launch template are optional. When you create a template, Alibaba Cloud does not strictly verify the existence and validity of the parameter values in the template. The validity of the parameter values is verified only when an instance is actually created.
     * - For parameters with region attributes in the template, if the region does not match when you use the template to create a cloud desktop, these parameters do not take effect.
     *
     * @param request - CreateTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTemplateResponse
     *
     * @param CreateTemplateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateTemplateResponse
     */
    public function createTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoPay) {
            @$body['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$body['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bizType) {
            @$body['BizType'] = $request->bizType;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        $bodyFlat = [];
        if (null !== $request->dataDiskList) {
            @$bodyFlat['DataDiskList'] = $request->dataDiskList;
        }

        if (null !== $request->defaultLanguage) {
            @$body['DefaultLanguage'] = $request->defaultLanguage;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->imageId) {
            @$body['ImageId'] = $request->imageId;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->period) {
            @$body['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$body['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->policyGroupId) {
            @$body['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->postPaidAfterUsedUp) {
            @$body['PostPaidAfterUsedUp'] = $request->postPaidAfterUsedUp;
        }

        if (null !== $request->productType) {
            @$body['ProductType'] = $request->productType;
        }

        if (null !== $request->regionConfigList) {
            @$bodyFlat['RegionConfigList'] = $request->regionConfigList;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceTagList) {
            @$bodyFlat['ResourceTagList'] = $request->resourceTagList;
        }

        if (null !== $request->siteConfigList) {
            @$bodyFlat['SiteConfigList'] = $request->siteConfigList;
        }

        if (null !== $request->systemDiskPerformanceLevel) {
            @$body['SystemDiskPerformanceLevel'] = $request->systemDiskPerformanceLevel;
        }

        if (null !== $request->systemDiskSize) {
            @$body['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->templateName) {
            @$body['TemplateName'] = $request->templateName;
        }

        if (null !== $request->timerGroupId) {
            @$body['TimerGroupId'] = $request->timerGroupId;
        }

        if (null !== $request->userDuration) {
            @$body['UserDuration'] = $request->userDuration;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateTemplate',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom cloud desktop template. A cloud desktop template (template for short) is a collection of cloud desktop configurations used to reduce configuration steps and accelerate the creation of cloud desktops.
     *
     * @remarks
     * When you call this operation, take note of the following items:
     * - Most parameters in an instance launch template are optional. When you create a template, Alibaba Cloud does not strictly verify the existence and validity of the parameter values in the template. The validity of the parameter values is verified only when an instance is actually created.
     * - For parameters with region attributes in the template, if the region does not match when you use the template to create a cloud desktop, these parameters do not take effect.
     *
     * @param request - CreateTemplateRequest
     *
     * @returns CreateTemplateResponse
     *
     * @param CreateTemplateRequest $request
     *
     * @return CreateTemplateResponse
     */
    public function createTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates user tags based on the region ID and a list of tags.
     *
     * @param request - CreateUserTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserTagsResponse
     *
     * @param CreateUserTagsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateUserTagsResponse
     */
    public function createUserTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateUserTags',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUserTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates user tags based on the region ID and a list of tags.
     *
     * @param request - CreateUserTagsRequest
     *
     * @returns CreateUserTagsResponse
     *
     * @param CreateUserTagsRequest $request
     *
     * @return CreateUserTagsResponse
     */
    public function createUserTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUserTagsWithOptions($request, $runtime);
    }

    /**
     * Creates a virtual bridge.
     *
     * @remarks
     * Deleting an MFA device dissociates the MFA device, which is equivalent to resetting or disabling the MFA device. The corresponding AD user must bind a new MFA device when logging on to a Cloud Desktop.
     *
     * @param request - CreateVirtualBridgeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVirtualBridgeResponse
     *
     * @param CreateVirtualBridgeRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateVirtualBridgeResponse
     */
    public function createVirtualBridgeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bridgeLevel) {
            @$query['BridgeLevel'] = $request->bridgeLevel;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->paidCallBackUrl) {
            @$query['PaidCallBackUrl'] = $request->paidCallBackUrl;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateVirtualBridge',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVirtualBridgeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a virtual bridge.
     *
     * @remarks
     * Deleting an MFA device dissociates the MFA device, which is equivalent to resetting or disabling the MFA device. The corresponding AD user must bind a new MFA device when logging on to a Cloud Desktop.
     *
     * @param request - CreateVirtualBridgeRequest
     *
     * @returns CreateVirtualBridgeResponse
     *
     * @param CreateVirtualBridgeRequest $request
     *
     * @return CreateVirtualBridgeResponse
     */
    public function createVirtualBridge($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVirtualBridgeWithOptions($request, $runtime);
    }

    /**
     * Deletes automatic snapshot policies.
     *
     * @param request - DeleteAutoSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAutoSnapshotPolicyResponse
     *
     * @param DeleteAutoSnapshotPolicyRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteAutoSnapshotPolicyResponse
     */
    public function deleteAutoSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAutoSnapshotPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAutoSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes automatic snapshot policies.
     *
     * @param request - DeleteAutoSnapshotPolicyRequest
     *
     * @returns DeleteAutoSnapshotPolicyResponse
     *
     * @param DeleteAutoSnapshotPolicyRequest $request
     *
     * @return DeleteAutoSnapshotPolicyResponse
     */
    public function deleteAutoSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAutoSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes custom cloud computer templates.
     *
     * @param request - DeleteBundlesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteBundlesResponse
     *
     * @param DeleteBundlesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteBundlesResponse
     */
    public function deleteBundlesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteBundles',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteBundlesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes custom cloud computer templates.
     *
     * @param request - DeleteBundlesRequest
     *
     * @returns DeleteBundlesResponse
     *
     * @param DeleteBundlesRequest $request
     *
     * @return DeleteBundlesResponse
     */
    public function deleteBundles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteBundlesWithOptions($request, $runtime);
    }

    /**
     * Deletes a file or folder from a cloud drive.
     *
     * @param request - DeleteCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCdsFileResponse
     *
     * @param DeleteCdsFileRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteCdsFileResponse
     */
    public function deleteCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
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
            'action' => 'DeleteCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a file or folder from a cloud drive.
     *
     * @param request - DeleteCdsFileRequest
     *
     * @returns DeleteCdsFileResponse
     *
     * @param DeleteCdsFileRequest $request
     *
     * @return DeleteCdsFileResponse
     */
    public function deleteCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCdsFileWithOptions($request, $runtime);
    }

    /**
     * Deletes a regionless policy.
     *
     * @param request - DeleteCenterPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCenterPolicyResponse
     *
     * @param DeleteCenterPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteCenterPolicyResponse
     */
    public function deleteCenterPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessType) {
            @$query['BusinessType'] = $request->businessType;
        }

        if (null !== $request->policyGroupIds) {
            @$query['PolicyGroupIds'] = $request->policyGroupIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCenterPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCenterPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a regionless policy.
     *
     * @param request - DeleteCenterPolicyRequest
     *
     * @returns DeleteCenterPolicyResponse
     *
     * @param DeleteCenterPolicyRequest $request
     *
     * @return DeleteCenterPolicyResponse
     */
    public function deleteCenterPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCenterPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes a team shared drive.
     *
     * @param request - DeleteCloudDriveGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudDriveGroupsResponse
     *
     * @param DeleteCloudDriveGroupsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteCloudDriveGroupsResponse
     */
    public function deleteCloudDriveGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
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
            'action' => 'DeleteCloudDriveGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudDriveGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a team shared drive.
     *
     * @param request - DeleteCloudDriveGroupsRequest
     *
     * @returns DeleteCloudDriveGroupsResponse
     *
     * @param DeleteCloudDriveGroupsRequest $request
     *
     * @return DeleteCloudDriveGroupsResponse
     */
    public function deleteCloudDriveGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudDriveGroupsWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more Wuying cloud disks.
     *
     * @param request - DeleteCloudDriveServicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudDriveServicesResponse
     *
     * @param DeleteCloudDriveServicesRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteCloudDriveServicesResponse
     */
    public function deleteCloudDriveServicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCloudDriveServices',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudDriveServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more Wuying cloud disks.
     *
     * @param request - DeleteCloudDriveServicesRequest
     *
     * @returns DeleteCloudDriveServicesResponse
     *
     * @param DeleteCloudDriveServicesRequest $request
     *
     * @return DeleteCloudDriveServicesResponse
     */
    public function deleteCloudDriveServices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudDriveServicesWithOptions($request, $runtime);
    }

    /**
     * Delete the personal drive of a user in WUYING Workspace.
     *
     * @param request - DeleteCloudDriveUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudDriveUsersResponse
     *
     * @param DeleteCloudDriveUsersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteCloudDriveUsersResponse
     */
    public function deleteCloudDriveUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCloudDriveUsers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudDriveUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete the personal drive of a user in WUYING Workspace.
     *
     * @param request - DeleteCloudDriveUsersRequest
     *
     * @returns DeleteCloudDriveUsersResponse
     *
     * @param DeleteCloudDriveUsersRequest $request
     *
     * @return DeleteCloudDriveUsersResponse
     */
    public function deleteCloudDriveUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudDriveUsersWithOptions($request, $runtime);
    }

    /**
     * Deletes configuration groups.
     *
     * @param request - DeleteConfigGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConfigGroupResponse
     *
     * @param DeleteConfigGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteConfigGroupResponse
     */
    public function deleteConfigGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteConfigGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteConfigGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes configuration groups.
     *
     * @param request - DeleteConfigGroupRequest
     *
     * @returns DeleteConfigGroupResponse
     *
     * @param DeleteConfigGroupRequest $request
     *
     * @return DeleteConfigGroupResponse
     */
    public function deleteConfigGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteConfigGroupWithOptions($request, $runtime);
    }

    /**
     * Releases a shared Cloud Desktop.
     *
     * @remarks
     * - Before calling this operation, make sure that the shared Cloud Desktop does not contain any connected Cloud Desktops or authorized users.
     * - For subscription shared Cloud Desktops, if the subscription Cloud Desktops within the pool have not expired, the shared Cloud Desktop cannot be deleted.
     * - For pay-as-you-go shared Cloud Desktops, deleting the shared Cloud Desktop also releases the pay-as-you-go Cloud Desktops within it.
     *
     * @param request - DeleteDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDesktopGroupResponse
     *
     * @param DeleteDesktopGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteDesktopGroupResponse
     */
    public function deleteDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a shared Cloud Desktop.
     *
     * @remarks
     * - Before calling this operation, make sure that the shared Cloud Desktop does not contain any connected Cloud Desktops or authorized users.
     * - For subscription shared Cloud Desktops, if the subscription Cloud Desktops within the pool have not expired, the shared Cloud Desktop cannot be deleted.
     * - For pay-as-you-go shared Cloud Desktops, deleting the shared Cloud Desktop also releases the pay-as-you-go Cloud Desktops within it.
     *
     * @param request - DeleteDesktopGroupRequest
     *
     * @returns DeleteDesktopGroupResponse
     *
     * @param DeleteDesktopGroupRequest $request
     *
     * @return DeleteDesktopGroupResponse
     */
    public function deleteDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * Releases one or more pay-as-you-go cloud computers or expired subscription cloud computers.
     *
     * @param request - DeleteDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDesktopsResponse
     *
     * @param DeleteDesktopsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteDesktopsResponse
     */
    public function deleteDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases one or more pay-as-you-go cloud computers or expired subscription cloud computers.
     *
     * @param request - DeleteDesktopsRequest
     *
     * @returns DeleteDesktopsResponse
     *
     * @param DeleteDesktopsRequest $request
     *
     * @return DeleteDesktopsResponse
     */
    public function deleteDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDesktopsWithOptions($request, $runtime);
    }

    /**
     * Deletes a trusted device.
     *
     * @param request - DeleteDevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDevicesResponse
     *
     * @param DeleteDevicesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteDevicesResponse
     */
    public function deleteDevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->deviceIds) {
            @$query['DeviceIds'] = $request->deviceIds;
        }

        if (null !== $request->force) {
            @$query['Force'] = $request->force;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDevices',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a trusted device.
     *
     * @param request - DeleteDevicesRequest
     *
     * @returns DeleteDevicesResponse
     *
     * @param DeleteDevicesRequest $request
     *
     * @return DeleteDevicesResponse
     */
    public function deleteDevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDevicesWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more directories.
     *
     * @remarks
     * You cannot delete a directory that has a cloud computer or is used by a cloud computer.
     *
     * @param request - DeleteDirectoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDirectoriesResponse
     *
     * @param DeleteDirectoriesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteDirectoriesResponse
     */
    public function deleteDirectoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDirectories',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDirectoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more directories.
     *
     * @remarks
     * You cannot delete a directory that has a cloud computer or is used by a cloud computer.
     *
     * @param request - DeleteDirectoriesRequest
     *
     * @returns DeleteDirectoriesResponse
     *
     * @param DeleteDirectoriesRequest $request
     *
     * @return DeleteDirectoriesResponse
     */
    public function deleteDirectories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDirectoriesWithOptions($request, $runtime);
    }

    /**
     * Deletes a cloud drive.
     *
     * @param request - DeleteDriveRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDriveResponse
     *
     * @param DeleteDriveRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteDriveResponse
     */
    public function deleteDriveWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->driveId) {
            @$query['DriveId'] = $request->driveId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDrive',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDriveResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a cloud drive.
     *
     * @param request - DeleteDriveRequest
     *
     * @returns DeleteDriveResponse
     *
     * @param DeleteDriveRequest $request
     *
     * @return DeleteDriveResponse
     */
    public function deleteDrive($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDriveWithOptions($request, $runtime);
    }

    /**
     * @param request - DeleteEduRoomRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEduRoomResponse
     *
     * @param DeleteEduRoomRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteEduRoomResponse
     */
    public function deleteEduRoomWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eduRoomId) {
            @$query['EduRoomId'] = $request->eduRoomId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEduRoom',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEduRoomResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - DeleteEduRoomRequest
     *
     * @returns DeleteEduRoomResponse
     *
     * @param DeleteEduRoomRequest $request
     *
     * @return DeleteEduRoomResponse
     */
    public function deleteEduRoom($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEduRoomWithOptions($request, $runtime);
    }

    /**
     * 删除DNAT条目.
     *
     * @param request - DeleteForwardEntryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteForwardEntryResponse
     *
     * @param DeleteForwardEntryRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteForwardEntryResponse
     */
    public function deleteForwardEntryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->forwardEntryId) {
            @$query['ForwardEntryId'] = $request->forwardEntryId;
        }

        if (null !== $request->forwardTableId) {
            @$query['ForwardTableId'] = $request->forwardTableId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteForwardEntry',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteForwardEntryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除DNAT条目.
     *
     * @param request - DeleteForwardEntryRequest
     *
     * @returns DeleteForwardEntryResponse
     *
     * @param DeleteForwardEntryRequest $request
     *
     * @return DeleteForwardEntryResponse
     */
    public function deleteForwardEntry($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteForwardEntryWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more custom images.
     *
     * @remarks
     * - Images include system images and custom images. System images cannot be deleted.
     * - If an image that you want to delete is referenced by a cloud computer template, call the [DeleteBundles](https://help.aliyun.com/document_detail/436972.html) operation to delete the cloud computer template before you delete the image.
     *
     * @param request - DeleteImagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteImagesResponse
     *
     * @param DeleteImagesRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteImagesResponse
     */
    public function deleteImagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deleteCascadedBundle) {
            @$query['DeleteCascadedBundle'] = $request->deleteCascadedBundle;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteImages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteImagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more custom images.
     *
     * @remarks
     * - Images include system images and custom images. System images cannot be deleted.
     * - If an image that you want to delete is referenced by a cloud computer template, call the [DeleteBundles](https://help.aliyun.com/document_detail/436972.html) operation to delete the cloud computer template before you delete the image.
     *
     * @param request - DeleteImagesRequest
     *
     * @returns DeleteImagesResponse
     *
     * @param DeleteImagesRequest $request
     *
     * @return DeleteImagesResponse
     */
    public function deleteImages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteImagesWithOptions($request, $runtime);
    }

    /**
     * Deletes NAS file systems.
     *
     * @remarks
     * Before you delete a File Storage NAS (NAS) file system, make sure that the data you want to retain is backed up.
     * >Warning:
     * If a NAS file system is deleted, data stored in the NAS file system cannot be restored. Proceed with caution when you delete NAS file systems.
     *
     * @param request - DeleteNASFileSystemsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNASFileSystemsResponse
     *
     * @param DeleteNASFileSystemsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteNASFileSystemsResponse
     */
    public function deleteNASFileSystemsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileSystemId) {
            @$query['FileSystemId'] = $request->fileSystemId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNASFileSystems',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNASFileSystemsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes NAS file systems.
     *
     * @remarks
     * Before you delete a File Storage NAS (NAS) file system, make sure that the data you want to retain is backed up.
     * >Warning:
     * If a NAS file system is deleted, data stored in the NAS file system cannot be restored. Proceed with caution when you delete NAS file systems.
     *
     * @param request - DeleteNASFileSystemsRequest
     *
     * @returns DeleteNASFileSystemsResponse
     *
     * @param DeleteNASFileSystemsRequest $request
     *
     * @return DeleteNASFileSystemsResponse
     */
    public function deleteNASFileSystems($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNASFileSystemsWithOptions($request, $runtime);
    }

    /**
     * 删除NAT网关.
     *
     * @param request - DeleteNatGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNatGatewayResponse
     *
     * @param DeleteNatGatewayRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteNatGatewayResponse
     */
    public function deleteNatGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->natGatewayId) {
            @$query['NatGatewayId'] = $request->natGatewayId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNatGateway',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNatGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除NAT网关.
     *
     * @param request - DeleteNatGatewayRequest
     *
     * @returns DeleteNatGatewayResponse
     *
     * @param DeleteNatGatewayRequest $request
     *
     * @return DeleteNatGatewayResponse
     */
    public function deleteNatGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNatGatewayWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more premium Internet bandwidth plans.
     *
     * @param request - DeleteNetworkPackagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNetworkPackagesResponse
     *
     * @param DeleteNetworkPackagesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteNetworkPackagesResponse
     */
    public function deleteNetworkPackagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNetworkPackages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNetworkPackagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more premium Internet bandwidth plans.
     *
     * @param request - DeleteNetworkPackagesRequest
     *
     * @returns DeleteNetworkPackagesResponse
     *
     * @param DeleteNetworkPackagesRequest $request
     *
     * @return DeleteNetworkPackagesResponse
     */
    public function deleteNetworkPackages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNetworkPackagesWithOptions($request, $runtime);
    }

    /**
     * Deletes the Global Accelerator configuration.
     *
     * @param request - DeleteOfficeSiteAcceleratorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOfficeSiteAcceleratorResponse
     *
     * @param DeleteOfficeSiteAcceleratorRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteOfficeSiteAcceleratorResponse
     */
    public function deleteOfficeSiteAcceleratorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOfficeSiteAccelerator',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOfficeSiteAcceleratorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the Global Accelerator configuration.
     *
     * @param request - DeleteOfficeSiteAcceleratorRequest
     *
     * @returns DeleteOfficeSiteAcceleratorResponse
     *
     * @param DeleteOfficeSiteAcceleratorRequest $request
     *
     * @return DeleteOfficeSiteAcceleratorResponse
     */
    public function deleteOfficeSiteAccelerator($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOfficeSiteAcceleratorWithOptions($request, $runtime);
    }

    /**
     * Deletes office networks (formerly workspaces).
     *
     * @remarks
     * Before you delete an office network, make sure that the following operations are complete:
     * - All cloud computers in the office network are released.
     * - The data that you want to retain is backed up.
     * > Resources and data on cloud computers in an office network cannot be restored after you delete it. Proceed with caution.
     *
     * @param request - DeleteOfficeSitesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOfficeSitesResponse
     *
     * @param DeleteOfficeSitesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteOfficeSitesResponse
     */
    public function deleteOfficeSitesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOfficeSites',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOfficeSitesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes office networks (formerly workspaces).
     *
     * @remarks
     * Before you delete an office network, make sure that the following operations are complete:
     * - All cloud computers in the office network are released.
     * - The data that you want to retain is backed up.
     * > Resources and data on cloud computers in an office network cannot be restored after you delete it. Proceed with caution.
     *
     * @param request - DeleteOfficeSitesRequest
     *
     * @returns DeleteOfficeSitesResponse
     *
     * @param DeleteOfficeSitesRequest $request
     *
     * @return DeleteOfficeSitesResponse
     */
    public function deleteOfficeSites($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOfficeSitesWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more custom cloud computer policies.
     *
     * @remarks
     * - You cannot delete the cloud computer policy created by the Elastic Desktop Service (EDS) system.
     * - You cannot delete the cloud computer policies that are associated with cloud computers.
     *
     * @param request - DeletePolicyGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePolicyGroupsResponse
     *
     * @param DeletePolicyGroupsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeletePolicyGroupsResponse
     */
    public function deletePolicyGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePolicyGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePolicyGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more custom cloud computer policies.
     *
     * @remarks
     * - You cannot delete the cloud computer policy created by the Elastic Desktop Service (EDS) system.
     * - You cannot delete the cloud computer policies that are associated with cloud computers.
     *
     * @param request - DeletePolicyGroupsRequest
     *
     * @returns DeletePolicyGroupsResponse
     *
     * @param DeletePolicyGroupsRequest $request
     *
     * @return DeletePolicyGroupsResponse
     */
    public function deletePolicyGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePolicyGroupsWithOptions($request, $runtime);
    }

    /**
     * Deletes a QoS rule.
     *
     * @param request - DeleteQosRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteQosRulesResponse
     *
     * @param DeleteQosRulesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteQosRulesResponse
     */
    public function deleteQosRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->qosRuleId) {
            @$query['QosRuleId'] = $request->qosRuleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteQosRules',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteQosRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a QoS rule.
     *
     * @param request - DeleteQosRulesRequest
     *
     * @returns DeleteQosRulesResponse
     *
     * @param DeleteQosRulesRequest $request
     *
     * @return DeleteQosRulesResponse
     */
    public function deleteQosRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteQosRulesWithOptions($request, $runtime);
    }

    /**
     * Deletes the specified screen recording files based on the region ID and a list of screen recording file names.
     *
     * @param request - DeleteRecordFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRecordFileResponse
     *
     * @param DeleteRecordFileRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteRecordFileResponse
     */
    public function deleteRecordFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileNames) {
            @$query['FileNames'] = $request->fileNames;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRecordFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRecordFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the specified screen recording files based on the region ID and a list of screen recording file names.
     *
     * @param request - DeleteRecordFileRequest
     *
     * @returns DeleteRecordFileResponse
     *
     * @param DeleteRecordFileRequest $request
     *
     * @return DeleteRecordFileResponse
     */
    public function deleteRecordFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRecordFileWithOptions($request, $runtime);
    }

    /**
     * 删除路由条目.
     *
     * @param request - DeleteRouteEntryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRouteEntryResponse
     *
     * @param DeleteRouteEntryRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteRouteEntryResponse
     */
    public function deleteRouteEntryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->destinationCidrBlock) {
            @$query['DestinationCidrBlock'] = $request->destinationCidrBlock;
        }

        if (null !== $request->nextHopId) {
            @$query['NextHopId'] = $request->nextHopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeEntryId) {
            @$query['RouteEntryId'] = $request->routeEntryId;
        }

        if (null !== $request->routeTableId) {
            @$query['RouteTableId'] = $request->routeTableId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRouteEntry',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRouteEntryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除路由条目.
     *
     * @param request - DeleteRouteEntryRequest
     *
     * @returns DeleteRouteEntryResponse
     *
     * @param DeleteRouteEntryRequest $request
     *
     * @return DeleteRouteEntryResponse
     */
    public function deleteRouteEntry($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRouteEntryWithOptions($request, $runtime);
    }

    /**
     * 删除自定义路由表.
     *
     * @param request - DeleteRouteTableRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRouteTableResponse
     *
     * @param DeleteRouteTableRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteRouteTableResponse
     */
    public function deleteRouteTableWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeTableId) {
            @$query['RouteTableId'] = $request->routeTableId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRouteTable',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRouteTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除自定义路由表.
     *
     * @param request - DeleteRouteTableRequest
     *
     * @returns DeleteRouteTableResponse
     *
     * @param DeleteRouteTableRequest $request
     *
     * @return DeleteRouteTableResponse
     */
    public function deleteRouteTable($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRouteTableWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more snapshots.
     *
     * @remarks
     * If the IDs of the snapshots that you specify do not exist, requests are ignored.
     *
     * @param request - DeleteSnapshotRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSnapshotResponse
     *
     * @param DeleteSnapshotRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteSnapshotResponse
     */
    public function deleteSnapshotWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snapshotId) {
            @$query['SnapshotId'] = $request->snapshotId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSnapshot',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSnapshotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more snapshots.
     *
     * @remarks
     * If the IDs of the snapshots that you specify do not exist, requests are ignored.
     *
     * @param request - DeleteSnapshotRequest
     *
     * @returns DeleteSnapshotResponse
     *
     * @param DeleteSnapshotRequest $request
     *
     * @return DeleteSnapshotResponse
     */
    public function deleteSnapshot($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSnapshotWithOptions($request, $runtime);
    }

    /**
     * 删除SNAT条目.
     *
     * @param request - DeleteSnatEntryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSnatEntryResponse
     *
     * @param DeleteSnatEntryRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteSnatEntryResponse
     */
    public function deleteSnatEntryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snatEntryId) {
            @$query['SnatEntryId'] = $request->snatEntryId;
        }

        if (null !== $request->snatTableId) {
            @$query['SnatTableId'] = $request->snatTableId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSnatEntry',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSnatEntryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除SNAT条目.
     *
     * @param request - DeleteSnatEntryRequest
     *
     * @returns DeleteSnatEntryResponse
     *
     * @param DeleteSnatEntryRequest $request
     *
     * @return DeleteSnatEntryResponse
     */
    public function deleteSnatEntry($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSnatEntryWithOptions($request, $runtime);
    }

    /**
     * 删除子网.
     *
     * @param request - DeleteSubnetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSubnetResponse
     *
     * @param DeleteSubnetRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteSubnetResponse
     */
    public function deleteSubnetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->subnetId) {
            @$query['SubnetId'] = $request->subnetId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSubnet',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSubnetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除子网.
     *
     * @param request - DeleteSubnetRequest
     *
     * @returns DeleteSubnetResponse
     *
     * @param DeleteSubnetRequest $request
     *
     * @return DeleteSubnetResponse
     */
    public function deleteSubnet($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSubnetWithOptions($request, $runtime);
    }

    /**
     * Deletes a custom cloud desktop template.
     *
     * @remarks
     * After a template is deleted, cloud desktops created based on the template and resources associated with the template are not affected.
     *
     * @param request - DeleteTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTemplatesResponse
     *
     * @param DeleteTemplatesRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteTemplatesResponse
     */
    public function deleteTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizType) {
            @$body['BizType'] = $request->bizType;
        }

        if (null !== $request->templateIds) {
            @$body['TemplateIds'] = $request->templateIds;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteTemplates',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom cloud desktop template.
     *
     * @remarks
     * After a template is deleted, cloud desktops created based on the template and resources associated with the template are not affected.
     *
     * @param request - DeleteTemplatesRequest
     *
     * @returns DeleteTemplatesResponse
     *
     * @param DeleteTemplatesRequest $request
     *
     * @return DeleteTemplatesResponse
     */
    public function deleteTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTemplatesWithOptions($request, $runtime);
    }

    /**
     * Deletes the specified user tags based on the region ID and tag list.
     *
     * @param request - DeleteUserTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserTagsResponse
     *
     * @param DeleteUserTagsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteUserTagsResponse
     */
    public function deleteUserTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUserTags',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteUserTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the specified user tags based on the region ID and tag list.
     *
     * @param request - DeleteUserTagsRequest
     *
     * @returns DeleteUserTagsResponse
     *
     * @param DeleteUserTagsRequest $request
     *
     * @return DeleteUserTagsResponse
     */
    public function deleteUserTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteUserTagsWithOptions($request, $runtime);
    }

    /**
     * Modifies the status of a virtual bridge.
     *
     * @remarks
     * Deleting an MFA device unbinds the device, which is equivalent to resetting and disabling it. The corresponding Active Directory (AD) user must bind a new MFA device when logging on to a Cloud Desktop.
     *
     * @param request - DeleteVirtualBridgeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVirtualBridgeResponse
     *
     * @param DeleteVirtualBridgeRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteVirtualBridgeResponse
     */
    public function deleteVirtualBridgeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteVirtualBridge',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVirtualBridgeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the status of a virtual bridge.
     *
     * @remarks
     * Deleting an MFA device unbinds the device, which is equivalent to resetting and disabling it. The corresponding Active Directory (AD) user must bind a new MFA device when logging on to a Cloud Desktop.
     *
     * @param request - DeleteVirtualBridgeRequest
     *
     * @returns DeleteVirtualBridgeResponse
     *
     * @param DeleteVirtualBridgeRequest $request
     *
     * @return DeleteVirtualBridgeResponse
     */
    public function deleteVirtualBridge($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVirtualBridgeWithOptions($request, $runtime);
    }

    /**
     * Removes a virtual multi-factor authentication (MFA) device that is associated with an Active Directory (AD) account.
     *
     * @remarks
     * If an MFA device is deleted, the device is unbound, reset, and disabled. When an Active Directory (AD) user wants to connect to the cloud desktop that is bound to the MFA device, the AD user must bind a new MFA device.
     *
     * @param request - DeleteVirtualMFADeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVirtualMFADeviceResponse
     *
     * @param DeleteVirtualMFADeviceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteVirtualMFADeviceResponse
     */
    public function deleteVirtualMFADeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteVirtualMFADevice',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVirtualMFADeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a virtual multi-factor authentication (MFA) device that is associated with an Active Directory (AD) account.
     *
     * @remarks
     * If an MFA device is deleted, the device is unbound, reset, and disabled. When an Active Directory (AD) user wants to connect to the cloud desktop that is bound to the MFA device, the AD user must bind a new MFA device.
     *
     * @param request - DeleteVirtualMFADeviceRequest
     *
     * @returns DeleteVirtualMFADeviceResponse
     *
     * @param DeleteVirtualMFADeviceRequest $request
     *
     * @return DeleteVirtualMFADeviceResponse
     */
    public function deleteVirtualMFADevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVirtualMFADeviceWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an access control list (ACL) of an office network or a cloud computer.
     *
     * @param request - DescribeAclEntriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAclEntriesResponse
     *
     * @param DescribeAclEntriesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeAclEntriesResponse
     */
    public function describeAclEntriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAclEntries',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAclEntriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an access control list (ACL) of an office network or a cloud computer.
     *
     * @param request - DescribeAclEntriesRequest
     *
     * @returns DescribeAclEntriesResponse
     *
     * @param DescribeAclEntriesRequest $request
     *
     * @return DescribeAclEntriesResponse
     */
    public function describeAclEntries($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAclEntriesWithOptions($request, $runtime);
    }

    /**
     * Queries automatic snapshot policies.
     *
     * @param request - DescribeAutoSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAutoSnapshotPolicyResponse
     *
     * @param DescribeAutoSnapshotPolicyRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeAutoSnapshotPolicyResponse
     */
    public function describeAutoSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->policyName) {
            @$query['PolicyName'] = $request->policyName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAutoSnapshotPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAutoSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries automatic snapshot policies.
     *
     * @param request - DescribeAutoSnapshotPolicyRequest
     *
     * @returns DescribeAutoSnapshotPolicyResponse
     *
     * @param DescribeAutoSnapshotPolicyRequest $request
     *
     * @return DescribeAutoSnapshotPolicyResponse
     */
    public function describeAutoSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAutoSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of cloud desktop templates.
     *
     * @param request - DescribeBundlesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBundlesResponse
     *
     * @param DescribeBundlesRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeBundlesResponse
     */
    public function describeBundlesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->bundleType) {
            @$query['BundleType'] = $request->bundleType;
        }

        if (null !== $request->checkStock) {
            @$query['CheckStock'] = $request->checkStock;
        }

        if (null !== $request->cpuCount) {
            @$query['CpuCount'] = $request->cpuCount;
        }

        if (null !== $request->desktopTypeFamily) {
            @$query['DesktopTypeFamily'] = $request->desktopTypeFamily;
        }

        if (null !== $request->fotaChannel) {
            @$query['FotaChannel'] = $request->fotaChannel;
        }

        if (null !== $request->fromDesktopGroup) {
            @$query['FromDesktopGroup'] = $request->fromDesktopGroup;
        }

        if (null !== $request->gpuCount) {
            @$query['GpuCount'] = $request->gpuCount;
        }

        if (null !== $request->gpuDriverType) {
            @$query['GpuDriverType'] = $request->gpuDriverType;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->memorySize) {
            @$query['MemorySize'] = $request->memorySize;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->selectedBundle) {
            @$query['SelectedBundle'] = $request->selectedBundle;
        }

        if (null !== $request->sessionType) {
            @$query['SessionType'] = $request->sessionType;
        }

        if (null !== $request->supportMultiSession) {
            @$query['SupportMultiSession'] = $request->supportMultiSession;
        }

        if (null !== $request->volumeEncryptionEnabled) {
            @$query['VolumeEncryptionEnabled'] = $request->volumeEncryptionEnabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBundles',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBundlesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of cloud desktop templates.
     *
     * @param request - DescribeBundlesRequest
     *
     * @returns DescribeBundlesResponse
     *
     * @param DescribeBundlesRequest $request
     *
     * @return DescribeBundlesResponse
     */
    public function describeBundles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBundlesWithOptions($request, $runtime);
    }

    /**
     * Queries file sharing links of a cloud disk in Cloud Drive Service.
     *
     * @param request - DescribeCdsFileShareLinksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCdsFileShareLinksResponse
     *
     * @param DescribeCdsFileShareLinksRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeCdsFileShareLinksResponse
     */
    public function describeCdsFileShareLinksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->creators) {
            @$query['Creators'] = $request->creators;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->shareId) {
            @$query['ShareId'] = $request->shareId;
        }

        if (null !== $request->shareName) {
            @$query['ShareName'] = $request->shareName;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCdsFileShareLinks',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCdsFileShareLinksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries file sharing links of a cloud disk in Cloud Drive Service.
     *
     * @param request - DescribeCdsFileShareLinksRequest
     *
     * @returns DescribeCdsFileShareLinksResponse
     *
     * @param DescribeCdsFileShareLinksRequest $request
     *
     * @return DescribeCdsFileShareLinksResponse
     */
    public function describeCdsFileShareLinks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCdsFileShareLinksWithOptions($request, $runtime);
    }

    /**
     * Queries information about all Cloud Enterprise Network (CEN) instances under the current account.
     *
     * @param request - DescribeCensRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCensResponse
     *
     * @param DescribeCensRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeCensResponse
     */
    public function describeCensWithOptions($request, $runtime)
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
            'action' => 'DescribeCens',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCensResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about all Cloud Enterprise Network (CEN) instances under the current account.
     *
     * @param request - DescribeCensRequest
     *
     * @returns DescribeCensResponse
     *
     * @param DescribeCensRequest $request
     *
     * @return DescribeCensResponse
     */
    public function describeCens($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCensWithOptions($request, $runtime);
    }

    /**
     * Queries the details of regionless policies.
     *
     * @param request - DescribeCenterPolicyListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCenterPolicyListResponse
     *
     * @param DescribeCenterPolicyListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeCenterPolicyListResponse
     */
    public function describeCenterPolicyListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->academicProxy) {
            @$query['AcademicProxy'] = $request->academicProxy;
        }

        if (null !== $request->businessType) {
            @$query['BusinessType'] = $request->businessType;
        }

        if (null !== $request->modelLibrary) {
            @$query['ModelLibrary'] = $request->modelLibrary;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->portProxy) {
            @$query['PortProxy'] = $request->portProxy;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCenterPolicyList',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCenterPolicyListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of regionless policies.
     *
     * @param request - DescribeCenterPolicyListRequest
     *
     * @returns DescribeCenterPolicyListResponse
     *
     * @param DescribeCenterPolicyListRequest $request
     *
     * @return DescribeCenterPolicyListResponse
     */
    public function describeCenterPolicyList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCenterPolicyListWithOptions($request, $runtime);
    }

    /**
     * Queries the operation logs of end users, including events such as cloud computer startup, shutdown, and session disconnection.
     *
     * @param request - DescribeClientEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientEventsResponse
     *
     * @param DescribeClientEventsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeClientEventsResponse
     */
    public function describeClientEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopIp) {
            @$query['DesktopIp'] = $request->desktopIp;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->eventTypes) {
            @$query['EventTypes'] = $request->eventTypes;
        }

        if (null !== $request->fillHardwareInfo) {
            @$query['FillHardwareInfo'] = $request->fillHardwareInfo;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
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
            'action' => 'DescribeClientEvents',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the operation logs of end users, including events such as cloud computer startup, shutdown, and session disconnection.
     *
     * @param request - DescribeClientEventsRequest
     *
     * @returns DescribeClientEventsResponse
     *
     * @param DescribeClientEventsRequest $request
     *
     * @return DescribeClientEventsResponse
     */
    public function describeClientEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientEventsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of cloud disk team spaces.
     *
     * @remarks
     * The cloud disk team list is obtained through synchronization from the Wuying client > User Management > organization structure. To use team spaces, shift users to a specified organization in the User Management interface. Users can then see the team space menu bar in the cloud disk client.
     *
     * @param request - DescribeCloudDiskGroupDrivesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloudDiskGroupDrivesResponse
     *
     * @param DescribeCloudDiskGroupDrivesRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeCloudDiskGroupDrivesResponse
     */
    public function describeCloudDiskGroupDrivesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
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
            'action' => 'DescribeCloudDiskGroupDrives',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloudDiskGroupDrivesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of cloud disk team spaces.
     *
     * @remarks
     * The cloud disk team list is obtained through synchronization from the Wuying client > User Management > organization structure. To use team spaces, shift users to a specified organization in the User Management interface. Users can then see the team space menu bar in the cloud disk client.
     *
     * @param request - DescribeCloudDiskGroupDrivesRequest
     *
     * @returns DescribeCloudDiskGroupDrivesResponse
     *
     * @param DescribeCloudDiskGroupDrivesRequest $request
     *
     * @return DescribeCloudDiskGroupDrivesResponse
     */
    public function describeCloudDiskGroupDrives($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloudDiskGroupDrivesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of cloud disk teams.
     *
     * @remarks
     * After security protection is enabled, the system automatically scans Cloud Desktop instances for system vulnerabilities on a periodic basis (once a day).
     *
     * @param request - DescribeCloudDiskGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloudDiskGroupsResponse
     *
     * @param DescribeCloudDiskGroupsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeCloudDiskGroupsResponse
     */
    public function describeCloudDiskGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->parentOrgId) {
            @$query['ParentOrgId'] = $request->parentOrgId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCloudDiskGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloudDiskGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of cloud disk teams.
     *
     * @remarks
     * After security protection is enabled, the system automatically scans Cloud Desktop instances for system vulnerabilities on a periodic basis (once a day).
     *
     * @param request - DescribeCloudDiskGroupsRequest
     *
     * @returns DescribeCloudDiskGroupsResponse
     *
     * @param DescribeCloudDiskGroupsRequest $request
     *
     * @return DescribeCloudDiskGroupsResponse
     */
    public function describeCloudDiskGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloudDiskGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the list and basic information of all team shared drives in an enterprise cloud drive.
     *
     * @param request - DescribeCloudDriveGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloudDriveGroupsResponse
     *
     * @param DescribeCloudDriveGroupsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeCloudDriveGroupsResponse
     */
    public function describeCloudDriveGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->directoryName) {
            @$query['DirectoryName'] = $request->directoryName;
        }

        if (null !== $request->driveStatus) {
            @$query['DriveStatus'] = $request->driveStatus;
        }

        if (null !== $request->driveType) {
            @$query['DriveType'] = $request->driveType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->groupType) {
            @$query['GroupType'] = $request->groupType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->parentGroupId) {
            @$query['ParentGroupId'] = $request->parentGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCloudDriveGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloudDriveGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list and basic information of all team shared drives in an enterprise cloud drive.
     *
     * @param request - DescribeCloudDriveGroupsRequest
     *
     * @returns DescribeCloudDriveGroupsResponse
     *
     * @param DescribeCloudDriveGroupsRequest $request
     *
     * @return DescribeCloudDriveGroupsResponse
     */
    public function describeCloudDriveGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloudDriveGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the permission settings of an enterprise cloud drive.
     *
     * @param request - DescribeCloudDrivePermissionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloudDrivePermissionsResponse
     *
     * @param DescribeCloudDrivePermissionsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeCloudDrivePermissionsResponse
     */
    public function describeCloudDrivePermissionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCloudDrivePermissions',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloudDrivePermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the permission settings of an enterprise cloud drive.
     *
     * @param request - DescribeCloudDrivePermissionsRequest
     *
     * @returns DescribeCloudDrivePermissionsResponse
     *
     * @param DescribeCloudDrivePermissionsRequest $request
     *
     * @return DescribeCloudDrivePermissionsResponse
     */
    public function describeCloudDrivePermissions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloudDrivePermissionsWithOptions($request, $runtime);
    }

    /**
     * Queries the list and basic information of all user personal drives in an enterprise drive.
     *
     * @param request - DescribeCloudDriveUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloudDriveUsersResponse
     *
     * @param DescribeCloudDriveUsersRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeCloudDriveUsersResponse
     */
    public function describeCloudDriveUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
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
            'action' => 'DescribeCloudDriveUsers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloudDriveUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list and basic information of all user personal drives in an enterprise drive.
     *
     * @param request - DescribeCloudDriveUsersRequest
     *
     * @returns DescribeCloudDriveUsersResponse
     *
     * @param DescribeCloudDriveUsersRequest $request
     *
     * @return DescribeCloudDriveUsersResponse
     */
    public function describeCloudDriveUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloudDriveUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the list of configuration groups.
     *
     * @param request - DescribeConfigGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeConfigGroupResponse
     *
     * @param DescribeConfigGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeConfigGroupResponse
     */
    public function describeConfigGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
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

        if (null !== $request->productType) {
            @$query['ProductType'] = $request->productType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->statuses) {
            @$query['Statuses'] = $request->statuses;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeConfigGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeConfigGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of configuration groups.
     *
     * @param request - DescribeConfigGroupRequest
     *
     * @returns DescribeConfigGroupResponse
     *
     * @param DescribeConfigGroupRequest $request
     *
     * @return DescribeConfigGroupResponse
     */
    public function describeConfigGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeConfigGroupWithOptions($request, $runtime);
    }

    /**
     * Queries WUYING Workspace management messages.
     *
     * @remarks
     * Queries console messages and their configurations under the current Alibaba Cloud account. Supports filtering by message ID, business channel, message type, client type, message level, title or body keywords, and message target. Returns the message list for the current page and the total number of messages that match the query conditions.
     * - When multiple filter conditions are provided, all conditions jointly restrict the query results.
     * - Uses PageNum and PageSize for pagination. The default value of PageNum is 1. The default and maximum values of PageSize are both 200.
     * - When querying by a specified convenience user, the query matches messages targeted at all convenience users, the user themselves, and the organization to which the user belongs. When querying by a specified AD user, the query also matches messages targeted at all AD users, the user themselves, and the AD organization to which the user belongs.
     * - Query results may include messages in the initializing, pushing, published, expired, deleting, and failed states. The Published state does not indicate that all target terminals have successfully received the message.
     * - Image download URLs are temporary links. If a link expires, you can query again to obtain a new one.
     *
     * @param request - DescribeConsoleMessagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeConsoleMessagesResponse
     *
     * @param DescribeConsoleMessagesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeConsoleMessagesResponse
     */
    public function describeConsoleMessagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->clientTypes) {
            @$query['ClientTypes'] = $request->clientTypes;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->messageIds) {
            @$query['MessageIds'] = $request->messageIds;
        }

        if (null !== $request->messageLevel) {
            @$query['MessageLevel'] = $request->messageLevel;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->targetIds) {
            @$query['TargetIds'] = $request->targetIds;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeConsoleMessages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeConsoleMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries WUYING Workspace management messages.
     *
     * @remarks
     * Queries console messages and their configurations under the current Alibaba Cloud account. Supports filtering by message ID, business channel, message type, client type, message level, title or body keywords, and message target. Returns the message list for the current page and the total number of messages that match the query conditions.
     * - When multiple filter conditions are provided, all conditions jointly restrict the query results.
     * - Uses PageNum and PageSize for pagination. The default value of PageNum is 1. The default and maximum values of PageSize are both 200.
     * - When querying by a specified convenience user, the query matches messages targeted at all convenience users, the user themselves, and the organization to which the user belongs. When querying by a specified AD user, the query also matches messages targeted at all AD users, the user themselves, and the AD organization to which the user belongs.
     * - Query results may include messages in the initializing, pushing, published, expired, deleting, and failed states. The Published state does not indicate that all target terminals have successfully received the message.
     * - Image download URLs are temporary links. If a link expires, you can query again to obtain a new one.
     *
     * @param request - DescribeConsoleMessagesRequest
     *
     * @returns DescribeConsoleMessagesResponse
     *
     * @param DescribeConsoleMessagesRequest $request
     *
     * @return DescribeConsoleMessagesResponse
     */
    public function describeConsoleMessages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeConsoleMessagesWithOptions($request, $runtime);
    }

    /**
     * Obtain the table header information of the WUYING Workspace list page.
     *
     * @param request - DescribeCustomizedListHeadersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomizedListHeadersResponse
     *
     * @param DescribeCustomizedListHeadersRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeCustomizedListHeadersResponse
     */
    public function describeCustomizedListHeadersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->langType) {
            @$query['LangType'] = $request->langType;
        }

        if (null !== $request->listType) {
            @$query['ListType'] = $request->listType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomizedListHeaders',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomizedListHeadersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtain the table header information of the WUYING Workspace list page.
     *
     * @param request - DescribeCustomizedListHeadersRequest
     *
     * @returns DescribeCustomizedListHeadersResponse
     *
     * @param DescribeCustomizedListHeadersRequest $request
     *
     * @return DescribeCustomizedListHeadersResponse
     */
    public function describeCustomizedListHeaders($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomizedListHeadersWithOptions($request, $runtime);
    }

    /**
     * Queries the session monitoring details of shared cloud computers.
     *
     * @param request - DescribeDesktopGroupSessionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopGroupSessionsResponse
     *
     * @param DescribeDesktopGroupSessionsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeDesktopGroupSessionsResponse
     */
    public function describeDesktopGroupSessionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupIds) {
            @$query['DesktopGroupIds'] = $request->desktopGroupIds;
        }

        if (null !== $request->desktopGroupName) {
            @$query['DesktopGroupName'] = $request->desktopGroupName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fillTerminalInfo) {
            @$query['FillTerminalInfo'] = $request->fillTerminalInfo;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->ownType) {
            @$query['OwnType'] = $request->ownType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sessionStatus) {
            @$query['SessionStatus'] = $request->sessionStatus;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopGroupSessions',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopGroupSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the session monitoring details of shared cloud computers.
     *
     * @param request - DescribeDesktopGroupSessionsRequest
     *
     * @returns DescribeDesktopGroupSessionsResponse
     *
     * @param DescribeDesktopGroupSessionsRequest $request
     *
     * @return DescribeDesktopGroupSessionsResponse
     */
    public function describeDesktopGroupSessions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopGroupSessionsWithOptions($request, $runtime);
    }

    /**
     * Queries the list and details of shared cloud computers.
     *
     * @param request - DescribeDesktopGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopGroupsResponse
     *
     * @param DescribeDesktopGroupsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeDesktopGroupsResponse
     */
    public function describeDesktopGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopGroupIds) {
            @$query['DesktopGroupIds'] = $request->desktopGroupIds;
        }

        if (null !== $request->desktopGroupName) {
            @$query['DesktopGroupName'] = $request->desktopGroupName;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->excludedEndUserIds) {
            @$query['ExcludedEndUserIds'] = $request->excludedEndUserIds;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->multiResource) {
            @$query['MultiResource'] = $request->multiResource;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->ownType) {
            @$query['OwnType'] = $request->ownType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->qosRuleId) {
            @$query['QosRuleId'] = $request->qosRuleId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list and details of shared cloud computers.
     *
     * @param request - DescribeDesktopGroupsRequest
     *
     * @returns DescribeDesktopGroupsResponse
     *
     * @param DescribeDesktopGroupsRequest $request
     *
     * @return DescribeDesktopGroupsResponse
     */
    public function describeDesktopGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of cloud desktops with detected vulnerabilities.
     *
     * @param request - DescribeDesktopIdsByVulNamesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopIdsByVulNamesResponse
     *
     * @param DescribeDesktopIdsByVulNamesRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeDesktopIdsByVulNamesResponse
     */
    public function describeDesktopIdsByVulNamesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->necessity) {
            @$query['Necessity'] = $request->necessity;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->vulName) {
            @$query['VulName'] = $request->vulName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopIdsByVulNames',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopIdsByVulNamesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of cloud desktops with detected vulnerabilities.
     *
     * @param request - DescribeDesktopIdsByVulNamesRequest
     *
     * @returns DescribeDesktopIdsByVulNamesResponse
     *
     * @param DescribeDesktopIdsByVulNamesRequest $request
     *
     * @return DescribeDesktopIdsByVulNamesResponse
     */
    public function describeDesktopIdsByVulNames($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopIdsByVulNamesWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of cloud computers.
     *
     * @param request - DescribeDesktopInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopInfoResponse
     *
     * @param DescribeDesktopInfoRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeDesktopInfoResponse
     */
    public function describeDesktopInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->needExtraInfo) {
            @$query['NeedExtraInfo'] = $request->needExtraInfo;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of cloud computers.
     *
     * @param request - DescribeDesktopInfoRequest
     *
     * @returns DescribeDesktopInfoResponse
     *
     * @param DescribeDesktopInfoRequest $request
     *
     * @return DescribeDesktopInfoResponse
     */
    public function describeDesktopInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopInfoWithOptions($request, $runtime);
    }

    /**
     * Queries a list of cloud desktops and their metadata across all regions.
     *
     * @remarks
     * This operation is centralized and supports queries only in the Shanghai and Singapore sites.
     *
     * @param request - DescribeDesktopMetadataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopMetadataResponse
     *
     * @param DescribeDesktopMetadataRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeDesktopMetadataResponse
     */
    public function describeDesktopMetadataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creationTimeStart) {
            @$query['CreationTimeStart'] = $request->creationTimeStart;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->hostName) {
            @$query['HostName'] = $request->hostName;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->includeDesktopGroup) {
            @$query['IncludeDesktopGroup'] = $request->includeDesktopGroup;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkInterfaceIp) {
            @$query['NetworkInterfaceIp'] = $request->networkInterfaceIp;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->operationTimeStart) {
            @$query['OperationTimeStart'] = $request->operationTimeStart;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopMetadata',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopMetadataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of cloud desktops and their metadata across all regions.
     *
     * @remarks
     * This operation is centralized and supports queries only in the Shanghai and Singapore sites.
     *
     * @param request - DescribeDesktopMetadataRequest
     *
     * @returns DescribeDesktopMetadataResponse
     *
     * @param DescribeDesktopMetadataRequest $request
     *
     * @return DescribeDesktopMetadataResponse
     */
    public function describeDesktopMetadata($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopMetadataWithOptions($request, $runtime);
    }

    /**
     * 查询超卖组.
     *
     * @param request - DescribeDesktopOversoldGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopOversoldGroupResponse
     *
     * @param DescribeDesktopOversoldGroupRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeDesktopOversoldGroupResponse
     */
    public function describeDesktopOversoldGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->oversoldGroupIds) {
            @$query['OversoldGroupIds'] = $request->oversoldGroupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopOversoldGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopOversoldGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询超卖组.
     *
     * @param request - DescribeDesktopOversoldGroupRequest
     *
     * @returns DescribeDesktopOversoldGroupResponse
     *
     * @param DescribeDesktopOversoldGroupRequest $request
     *
     * @return DescribeDesktopOversoldGroupResponse
     */
    public function describeDesktopOversoldGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopOversoldGroupWithOptions($request, $runtime);
    }

    /**
     * 查询超卖组用户.
     *
     * @param request - DescribeDesktopOversoldUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopOversoldUserResponse
     *
     * @param DescribeDesktopOversoldUserRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeDesktopOversoldUserResponse
     */
    public function describeDesktopOversoldUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->userDesktopIds) {
            @$query['UserDesktopIds'] = $request->userDesktopIds;
        }

        if (null !== $request->userGroupId) {
            @$query['UserGroupId'] = $request->userGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopOversoldUser',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopOversoldUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询超卖组用户.
     *
     * @param request - DescribeDesktopOversoldUserRequest
     *
     * @returns DescribeDesktopOversoldUserResponse
     *
     * @param DescribeDesktopOversoldUserRequest $request
     *
     * @return DescribeDesktopOversoldUserResponse
     */
    public function describeDesktopOversoldUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopOversoldUserWithOptions($request, $runtime);
    }

    /**
     * 查询超卖用户组.
     *
     * @param request - DescribeDesktopOversoldUserGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopOversoldUserGroupResponse
     *
     * @param DescribeDesktopOversoldUserGroupRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeDesktopOversoldUserGroupResponse
     */
    public function describeDesktopOversoldUserGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->userGroupIds) {
            @$query['UserGroupIds'] = $request->userGroupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopOversoldUserGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopOversoldUserGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询超卖用户组.
     *
     * @param request - DescribeDesktopOversoldUserGroupRequest
     *
     * @returns DescribeDesktopOversoldUserGroupResponse
     *
     * @param DescribeDesktopOversoldUserGroupRequest $request
     *
     * @return DescribeDesktopOversoldUserGroupResponse
     */
    public function describeDesktopOversoldUserGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopOversoldUserGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the detailed session information of cloud computers.
     *
     * @remarks
     * Currently, only data within the last 30 days is supported.
     *
     * @param request - DescribeDesktopSessionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopSessionsResponse
     *
     * @param DescribeDesktopSessionsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeDesktopSessionsResponse
     */
    public function describeDesktopSessionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->checkOsSession) {
            @$query['CheckOsSession'] = $request->checkOsSession;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserIdFilter) {
            @$query['EndUserIdFilter'] = $request->endUserIdFilter;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->fillHardwareInfo) {
            @$query['FillHardwareInfo'] = $request->fillHardwareInfo;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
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

        if (null !== $request->sessionStatus) {
            @$query['SessionStatus'] = $request->sessionStatus;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->subPayType) {
            @$query['SubPayType'] = $request->subPayType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopSessions',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the detailed session information of cloud computers.
     *
     * @remarks
     * Currently, only data within the last 30 days is supported.
     *
     * @param request - DescribeDesktopSessionsRequest
     *
     * @returns DescribeDesktopSessionsResponse
     *
     * @param DescribeDesktopSessionsRequest $request
     *
     * @return DescribeDesktopSessionsResponse
     */
    public function describeDesktopSessions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopSessionsWithOptions($request, $runtime);
    }

    /**
     * Queries the status of a cloud desktop.
     *
     * @param request - DescribeDesktopStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopStatusResponse
     *
     * @param DescribeDesktopStatusRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeDesktopStatusResponse
     */
    public function describeDesktopStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of a cloud desktop.
     *
     * @param request - DescribeDesktopStatusRequest
     *
     * @returns DescribeDesktopStatusResponse
     *
     * @param DescribeDesktopStatusRequest $request
     *
     * @return DescribeDesktopStatusResponse
     */
    public function describeDesktopStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the details of cloud computer specifications.
     *
     * @param request - DescribeDesktopTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopTypesResponse
     *
     * @param DescribeDesktopTypesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeDesktopTypesResponse
     */
    public function describeDesktopTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appliedScope) {
            @$query['AppliedScope'] = $request->appliedScope;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->cpuCount) {
            @$query['CpuCount'] = $request->cpuCount;
        }

        if (null !== $request->desktopGroupIdForModify) {
            @$query['DesktopGroupIdForModify'] = $request->desktopGroupIdForModify;
        }

        if (null !== $request->desktopIdForModify) {
            @$query['DesktopIdForModify'] = $request->desktopIdForModify;
        }

        if (null !== $request->desktopScenario) {
            @$query['DesktopScenario'] = $request->desktopScenario;
        }

        if (null !== $request->desktopTypeId) {
            @$query['DesktopTypeId'] = $request->desktopTypeId;
        }

        if (null !== $request->desktopTypeIdList) {
            @$query['DesktopTypeIdList'] = $request->desktopTypeIdList;
        }

        if (null !== $request->gpuCount) {
            @$query['GpuCount'] = $request->gpuCount;
        }

        if (null !== $request->gpuDriverType) {
            @$query['GpuDriverType'] = $request->gpuDriverType;
        }

        if (null !== $request->gpuMemory) {
            @$query['GpuMemory'] = $request->gpuMemory;
        }

        if (null !== $request->instanceTypeFamily) {
            @$query['InstanceTypeFamily'] = $request->instanceTypeFamily;
        }

        if (null !== $request->memorySize) {
            @$query['MemorySize'] = $request->memorySize;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->scopeSet) {
            @$query['ScopeSet'] = $request->scopeSet;
        }

        if (null !== $request->sortType) {
            @$query['SortType'] = $request->sortType;
        }

        if (null !== $request->supportMinSessionCount) {
            @$query['SupportMinSessionCount'] = $request->supportMinSessionCount;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopTypes',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of cloud computer specifications.
     *
     * @param request - DescribeDesktopTypesRequest
     *
     * @returns DescribeDesktopTypesResponse
     *
     * @param DescribeDesktopTypesRequest $request
     *
     * @return DescribeDesktopTypesResponse
     */
    public function describeDesktopTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopTypesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more cloud desktops.
     *
     * @param request - DescribeDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopsResponse
     *
     * @param DescribeDesktopsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeDesktopsResponse
     */
    public function describeDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->desktopStatus) {
            @$query['DesktopStatus'] = $request->desktopStatus;
        }

        if (null !== $request->desktopStatusList) {
            @$query['DesktopStatusList'] = $request->desktopStatusList;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->excludedEndUserId) {
            @$query['ExcludedEndUserId'] = $request->excludedEndUserId;
        }

        if (null !== $request->expiredTime) {
            @$query['ExpiredTime'] = $request->expiredTime;
        }

        if (null !== $request->fillResourceGroup) {
            @$query['FillResourceGroup'] = $request->fillResourceGroup;
        }

        if (null !== $request->filterDesktopGroup) {
            @$query['FilterDesktopGroup'] = $request->filterDesktopGroup;
        }

        if (null !== $request->gpuInstanceGroupId) {
            @$query['GpuInstanceGroupId'] = $request->gpuInstanceGroupId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->includeAutoSnapshotPolicy) {
            @$query['IncludeAutoSnapshotPolicy'] = $request->includeAutoSnapshotPolicy;
        }

        if (null !== $request->managementFlag) {
            @$query['ManagementFlag'] = $request->managementFlag;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->multiResource) {
            @$query['MultiResource'] = $request->multiResource;
        }

        if (null !== $request->networkInterfaceIp) {
            @$query['NetworkInterfaceIp'] = $request->networkInterfaceIp;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
        }

        if (null !== $request->onlyDesktopGroup) {
            @$query['OnlyDesktopGroup'] = $request->onlyDesktopGroup;
        }

        if (null !== $request->osTypes) {
            @$query['OsTypes'] = $request->osTypes;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->publicIp) {
            @$query['PublicIp'] = $request->publicIp;
        }

        if (null !== $request->qosRuleId) {
            @$query['QosRuleId'] = $request->qosRuleId;
        }

        if (null !== $request->queryFotaUpdate) {
            @$query['QueryFotaUpdate'] = $request->queryFotaUpdate;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reservePoolId) {
            @$query['ReservePoolId'] = $request->reservePoolId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->snapshotPolicyId) {
            @$query['SnapshotPolicyId'] = $request->snapshotPolicyId;
        }

        if (null !== $request->subPayType) {
            @$query['SubPayType'] = $request->subPayType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->userName) {
            @$query['UserName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of one or more cloud desktops.
     *
     * @param request - DescribeDesktopsRequest
     *
     * @returns DescribeDesktopsResponse
     *
     * @param DescribeDesktopsRequest $request
     *
     * @return DescribeDesktopsResponse
     */
    public function describeDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopsWithOptions($request, $runtime);
    }

    /**
     * Queries the cloud desktops in a shared cloud desktop by billing method.
     *
     * @param request - DescribeDesktopsInGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDesktopsInGroupResponse
     *
     * @param DescribeDesktopsInGroupRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeDesktopsInGroupResponse
     */
    public function describeDesktopsInGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customEndTimePeriod) {
            @$query['CustomEndTimePeriod'] = $request->customEndTimePeriod;
        }

        if (null !== $request->customStartTimePeriod) {
            @$query['CustomStartTimePeriod'] = $request->customStartTimePeriod;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->ignoreDeleted) {
            @$query['IgnoreDeleted'] = $request->ignoreDeleted;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDesktopsInGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDesktopsInGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud desktops in a shared cloud desktop by billing method.
     *
     * @param request - DescribeDesktopsInGroupRequest
     *
     * @returns DescribeDesktopsInGroupResponse
     *
     * @param DescribeDesktopsInGroupRequest $request
     *
     * @return DescribeDesktopsInGroupResponse
     */
    public function describeDesktopsInGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDesktopsInGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the list of trusted devices.
     *
     * @param request - DescribeDevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDevicesResponse
     *
     * @param DescribeDevicesRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeDevicesResponse
     */
    public function describeDevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->deviceId) {
            @$query['DeviceId'] = $request->deviceId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->userType) {
            @$query['UserType'] = $request->userType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDevices',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of trusted devices.
     *
     * @param request - DescribeDevicesRequest
     *
     * @returns DescribeDevicesResponse
     *
     * @param DescribeDevicesRequest $request
     *
     * @return DescribeDevicesResponse
     */
    public function describeDevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDevicesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a directory.
     *
     * @param request - DescribeDirectoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDirectoriesResponse
     *
     * @param DescribeDirectoriesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeDirectoriesResponse
     */
    public function describeDirectoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->directoryStatus) {
            @$query['DirectoryStatus'] = $request->directoryStatus;
        }

        if (null !== $request->directoryType) {
            @$query['DirectoryType'] = $request->directoryType;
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

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDirectories',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDirectoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a directory.
     *
     * @param request - DescribeDirectoriesRequest
     *
     * @returns DescribeDirectoriesResponse
     *
     * @param DescribeDirectoriesRequest $request
     *
     * @return DescribeDirectoriesResponse
     */
    public function describeDirectories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDirectoriesWithOptions($request, $runtime);
    }

    /**
     * Queries user-level storage resources.
     *
     * @param request - DescribeDrivesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDrivesResponse
     *
     * @param DescribeDrivesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeDrivesResponse
     */
    public function describeDrivesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainIds) {
            @$query['DomainIds'] = $request->domainIds;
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

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDrives',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDrivesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries user-level storage resources.
     *
     * @param request - DescribeDrivesRequest
     *
     * @returns DescribeDrivesResponse
     *
     * @param DescribeDrivesRequest $request
     *
     * @return DescribeDrivesResponse
     */
    public function describeDrives($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDrivesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of data report export tasks.
     *
     * @param request - DescribeEcdReportTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEcdReportTasksResponse
     *
     * @param DescribeEcdReportTasksRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeEcdReportTasksResponse
     */
    public function describeEcdReportTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->subType) {
            @$query['SubType'] = $request->subType;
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
            'action' => 'DescribeEcdReportTasks',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEcdReportTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of data report export tasks.
     *
     * @param request - DescribeEcdReportTasksRequest
     *
     * @returns DescribeEcdReportTasksResponse
     *
     * @param DescribeEcdReportTasksRequest $request
     *
     * @return DescribeEcdReportTasksResponse
     */
    public function describeEcdReportTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEcdReportTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the remote assistance requests initiated by end users in a specified region and returns the request records for cloud desktops and cloud desktop pools separately.
     *
     * @param request - DescribeEndUserApplyCoordinateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEndUserApplyCoordinateResponse
     *
     * @param DescribeEndUserApplyCoordinateRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeEndUserApplyCoordinateResponse
     */
    public function describeEndUserApplyCoordinateWithOptions($request, $runtime)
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
            'action' => 'DescribeEndUserApplyCoordinate',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEndUserApplyCoordinateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the remote assistance requests initiated by end users in a specified region and returns the request records for cloud desktops and cloud desktop pools separately.
     *
     * @param request - DescribeEndUserApplyCoordinateRequest
     *
     * @returns DescribeEndUserApplyCoordinateResponse
     *
     * @param DescribeEndUserApplyCoordinateRequest $request
     *
     * @return DescribeEndUserApplyCoordinateResponse
     */
    public function describeEndUserApplyCoordinate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEndUserApplyCoordinateWithOptions($request, $runtime);
    }

    /**
     * Queries the inbound and outbound bandwidth monitoring data of a cloud computer, or the public inbound and outbound bandwidth monitoring data of a premium public bandwidth instance.
     *
     * @param request - DescribeFlowMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFlowMetricResponse
     *
     * @param DescribeFlowMetricRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeFlowMetricResponse
     */
    public function describeFlowMetricWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->metricType) {
            @$query['MetricType'] = $request->metricType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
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
            'action' => 'DescribeFlowMetric',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFlowMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the inbound and outbound bandwidth monitoring data of a cloud computer, or the public inbound and outbound bandwidth monitoring data of a premium public bandwidth instance.
     *
     * @param request - DescribeFlowMetricRequest
     *
     * @returns DescribeFlowMetricResponse
     *
     * @param DescribeFlowMetricRequest $request
     *
     * @return DescribeFlowMetricResponse
     */
    public function describeFlowMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFlowMetricWithOptions($request, $runtime);
    }

    /**
     * 查询DNAT条目.
     *
     * @param request - DescribeForwardTableEntriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeForwardTableEntriesResponse
     *
     * @param DescribeForwardTableEntriesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeForwardTableEntriesResponse
     */
    public function describeForwardTableEntriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->forwardEntryId) {
            @$query['ForwardEntryId'] = $request->forwardEntryId;
        }

        if (null !== $request->forwardTableId) {
            @$query['ForwardTableId'] = $request->forwardTableId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->natGatewayId) {
            @$query['NatGatewayId'] = $request->natGatewayId;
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
            'action' => 'DescribeForwardTableEntries',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeForwardTableEntriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询DNAT条目.
     *
     * @param request - DescribeForwardTableEntriesRequest
     *
     * @returns DescribeForwardTableEntriesResponse
     *
     * @param DescribeForwardTableEntriesRequest $request
     *
     * @return DescribeForwardTableEntriesResponse
     */
    public function describeForwardTableEntries($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeForwardTableEntriesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the information about cloud desktops that can be upgraded to the image of a specified version but have not been upgraded.
     *
     * @param request - DescribeFotaPendingDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFotaPendingDesktopsResponse
     *
     * @param DescribeFotaPendingDesktopsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeFotaPendingDesktopsResponse
     */
    public function describeFotaPendingDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->taskUid) {
            @$query['TaskUid'] = $request->taskUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeFotaPendingDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFotaPendingDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information about cloud desktops that can be upgraded to the image of a specified version but have not been upgraded.
     *
     * @param request - DescribeFotaPendingDesktopsRequest
     *
     * @returns DescribeFotaPendingDesktopsResponse
     *
     * @param DescribeFotaPendingDesktopsRequest $request
     *
     * @return DescribeFotaPendingDesktopsResponse
     */
    public function describeFotaPendingDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFotaPendingDesktopsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of image upgrade tasks.
     *
     * @param request - DescribeFotaTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFotaTasksResponse
     *
     * @param DescribeFotaTasksRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeFotaTasksResponse
     */
    public function describeFotaTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fotaStatus) {
            @$query['FotaStatus'] = $request->fotaStatus;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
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

        if (null !== $request->taskUid) {
            @$query['TaskUid'] = $request->taskUid;
        }

        if (null !== $request->userStatus) {
            @$query['UserStatus'] = $request->userStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeFotaTasks',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFotaTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of image upgrade tasks.
     *
     * @param request - DescribeFotaTasksRequest
     *
     * @returns DescribeFotaTasksResponse
     *
     * @param DescribeFotaTasksRequest $request
     *
     * @return DescribeFotaTasksResponse
     */
    public function describeFotaTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFotaTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of all recent cloud computers and their corresponding usage duration records.
     *
     * @remarks
     * - Users on the Chinese site select Shanghai, and users on the international site select Singapore.
     * - By default, you can query all cloud computers, including both deleted and undeleted ones.
     * - For deleted cloud computers, you can only query those that were deleted within the last three months.
     * - Sorting conditions cannot be used together with other conditions.
     *
     * @param request - DescribeGlobalDesktopRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGlobalDesktopRecordsResponse
     *
     * @param DescribeGlobalDesktopRecordsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeGlobalDesktopRecordsResponse
     */
    public function describeGlobalDesktopRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->desktopStatusList) {
            @$query['DesktopStatusList'] = $request->desktopStatusList;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->excludeDesktopStatusList) {
            @$query['ExcludeDesktopStatusList'] = $request->excludeDesktopStatusList;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->orgIdList) {
            @$query['OrgIdList'] = $request->orgIdList;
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

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->sortType) {
            @$query['SortType'] = $request->sortType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->subPayType) {
            @$query['SubPayType'] = $request->subPayType;
        }

        if (null !== $request->userNames) {
            @$query['UserNames'] = $request->userNames;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGlobalDesktopRecords',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGlobalDesktopRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of all recent cloud computers and their corresponding usage duration records.
     *
     * @remarks
     * - Users on the Chinese site select Shanghai, and users on the international site select Singapore.
     * - By default, you can query all cloud computers, including both deleted and undeleted ones.
     * - For deleted cloud computers, you can only query those that were deleted within the last three months.
     * - Sorting conditions cannot be used together with other conditions.
     *
     * @param request - DescribeGlobalDesktopRecordsRequest
     *
     * @returns DescribeGlobalDesktopRecordsResponse
     *
     * @param DescribeGlobalDesktopRecordsRequest $request
     *
     * @return DescribeGlobalDesktopRecordsResponse
     */
    public function describeGlobalDesktopRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGlobalDesktopRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the batch information of scheduled task execution history and returns aggregated execution results.
     *
     * @remarks
     * - This operation uses a centralized endpoint. The access point is Shanghai or Singapore. Other regions are not supported.
     *
     * @param request - DescribeGlobalTimerBatchesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGlobalTimerBatchesResponse
     *
     * @param DescribeGlobalTimerBatchesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeGlobalTimerBatchesResponse
     */
    public function describeGlobalTimerBatchesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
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

        if (null !== $request->resourceTypes) {
            @$query['ResourceTypes'] = $request->resourceTypes;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        if (null !== $request->timerType) {
            @$query['TimerType'] = $request->timerType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGlobalTimerBatches',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGlobalTimerBatchesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the batch information of scheduled task execution history and returns aggregated execution results.
     *
     * @remarks
     * - This operation uses a centralized endpoint. The access point is Shanghai or Singapore. Other regions are not supported.
     *
     * @param request - DescribeGlobalTimerBatchesRequest
     *
     * @returns DescribeGlobalTimerBatchesResponse
     *
     * @param DescribeGlobalTimerBatchesRequest $request
     *
     * @return DescribeGlobalTimerBatchesResponse
     */
    public function describeGlobalTimerBatches($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGlobalTimerBatchesWithOptions($request, $runtime);
    }

    /**
     * Queries the execution records of scheduled tasks for cloud desktops across regions.
     *
     * @param request - DescribeGlobalTimerRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGlobalTimerRecordsResponse
     *
     * @param DescribeGlobalTimerRecordsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeGlobalTimerRecordsResponse
     */
    public function describeGlobalTimerRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->batchId) {
            @$query['BatchId'] = $request->batchId;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->displayResultName) {
            @$query['DisplayResultName'] = $request->displayResultName;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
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

        if (null !== $request->resourceTypes) {
            @$query['ResourceTypes'] = $request->resourceTypes;
        }

        if (null !== $request->resultCategory) {
            @$query['ResultCategory'] = $request->resultCategory;
        }

        if (null !== $request->retryable) {
            @$query['Retryable'] = $request->retryable;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        if (null !== $request->timerResult) {
            @$query['TimerResult'] = $request->timerResult;
        }

        if (null !== $request->timerTypes) {
            @$query['TimerTypes'] = $request->timerTypes;
        }

        if (null !== $request->wuyingServerIds) {
            @$query['WuyingServerIds'] = $request->wuyingServerIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGlobalTimerRecords',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGlobalTimerRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution records of scheduled tasks for cloud desktops across regions.
     *
     * @param request - DescribeGlobalTimerRecordsRequest
     *
     * @returns DescribeGlobalTimerRecordsResponse
     *
     * @param DescribeGlobalTimerRecordsRequest $request
     *
     * @return DescribeGlobalTimerRecordsResponse
     */
    public function describeGlobalTimerRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGlobalTimerRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the applications and their processes of an end user.
     *
     * @param request - DescribeGuestApplicationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGuestApplicationsResponse
     *
     * @param DescribeGuestApplicationsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeGuestApplicationsResponse
     */
    public function describeGuestApplicationsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGuestApplications',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGuestApplicationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the applications and their processes of an end user.
     *
     * @param request - DescribeGuestApplicationsRequest
     *
     * @returns DescribeGuestApplicationsResponse
     *
     * @param DescribeGuestApplicationsRequest $request
     *
     * @return DescribeGuestApplicationsResponse
     */
    public function describeGuestApplications($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGuestApplicationsWithOptions($request, $runtime);
    }

    /**
     * Queries the image change records of a cloud computer.
     *
     * @param request - DescribeImageModifiedRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeImageModifiedRecordsResponse
     *
     * @param DescribeImageModifiedRecordsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeImageModifiedRecordsResponse
     */
    public function describeImageModifiedRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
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
            'action' => 'DescribeImageModifiedRecords',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeImageModifiedRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the image change records of a cloud computer.
     *
     * @param request - DescribeImageModifiedRecordsRequest
     *
     * @returns DescribeImageModifiedRecordsResponse
     *
     * @param DescribeImageModifiedRecordsRequest $request
     *
     * @return DescribeImageModifiedRecordsResponse
     */
    public function describeImageModifiedRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeImageModifiedRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the recipient Alibaba Cloud accounts with which an image is shared.
     *
     * @remarks
     * You can call the [ModifyImagePermission](https://help.aliyun.com/document_detail/436982.html) operation to share an image with another cloud computer user or unshare an image. You can call the DescribeImagePermission operation to obtain the Alibaba Cloud accounts with which the current image is shared.
     *
     * @param request - DescribeImagePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeImagePermissionResponse
     *
     * @param DescribeImagePermissionRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeImagePermissionResponse
     */
    public function describeImagePermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeImagePermission',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeImagePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the recipient Alibaba Cloud accounts with which an image is shared.
     *
     * @remarks
     * You can call the [ModifyImagePermission](https://help.aliyun.com/document_detail/436982.html) operation to share an image with another cloud computer user or unshare an image. You can call the DescribeImagePermission operation to obtain the Alibaba Cloud accounts with which the current image is shared.
     *
     * @param request - DescribeImagePermissionRequest
     *
     * @returns DescribeImagePermissionResponse
     *
     * @param DescribeImagePermissionRequest $request
     *
     * @return DescribeImagePermissionResponse
     */
    public function describeImagePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeImagePermissionWithOptions($request, $runtime);
    }

    /**
     * Queries the details of images.
     *
     * @param request - DescribeImagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeImagesResponse
     *
     * @param DescribeImagesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeImagesResponse
     */
    public function describeImagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopInstanceType) {
            @$query['DesktopInstanceType'] = $request->desktopInstanceType;
        }

        if (null !== $request->fotaVersion) {
            @$query['FotaVersion'] = $request->fotaVersion;
        }

        if (null !== $request->gpuCategory) {
            @$query['GpuCategory'] = $request->gpuCategory;
        }

        if (null !== $request->gpuDriverVersion) {
            @$query['GpuDriverVersion'] = $request->gpuDriverVersion;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->imageName) {
            @$query['ImageName'] = $request->imageName;
        }

        if (null !== $request->imageStatus) {
            @$query['ImageStatus'] = $request->imageStatus;
        }

        if (null !== $request->imageType) {
            @$query['ImageType'] = $request->imageType;
        }

        if (null !== $request->languageType) {
            @$query['LanguageType'] = $request->languageType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sessionType) {
            @$query['SessionType'] = $request->sessionType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeImages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeImagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of images.
     *
     * @param request - DescribeImagesRequest
     *
     * @returns DescribeImagesResponse
     *
     * @param DescribeImagesRequest $request
     *
     * @return DescribeImagesResponse
     */
    public function describeImages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeImagesWithOptions($request, $runtime);
    }

    /**
     * Queries the execution list and status of Cloud Assistant scripts.
     *
     * @remarks
     * - After you run a command, the command is not guaranteed to succeed or produce the expected results. Check the actual execution results based on the response of this operation.
     * - You can query execution information from the last two weeks. A maximum of 100,000 execution records are retained.
     *
     * @param request - DescribeInvocationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInvocationsResponse
     *
     * @param DescribeInvocationsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeInvocationsResponse
     */
    public function describeInvocationsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->commandType) {
            @$query['CommandType'] = $request->commandType;
        }

        if (null !== $request->contentEncoding) {
            @$query['ContentEncoding'] = $request->contentEncoding;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->includeInvokeDesktops) {
            @$query['IncludeInvokeDesktops'] = $request->includeInvokeDesktops;
        }

        if (null !== $request->includeOutput) {
            @$query['IncludeOutput'] = $request->includeOutput;
        }

        if (null !== $request->invokeId) {
            @$query['InvokeId'] = $request->invokeId;
        }

        if (null !== $request->invokeStatus) {
            @$query['InvokeStatus'] = $request->invokeStatus;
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
            'action' => 'DescribeInvocations',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInvocationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution list and status of Cloud Assistant scripts.
     *
     * @remarks
     * - After you run a command, the command is not guaranteed to succeed or produce the expected results. Check the actual execution results based on the response of this operation.
     * - You can query execution information from the last two weeks. A maximum of 100,000 execution records are retained.
     *
     * @param request - DescribeInvocationsRequest
     *
     * @returns DescribeInvocationsResponse
     *
     * @param DescribeInvocationsRequest $request
     *
     * @return DescribeInvocationsResponse
     */
    public function describeInvocations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInvocationsWithOptions($request, $runtime);
    }

    /**
     * 查询公网IP.
     *
     * @param request - DescribeIpAddressesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeIpAddressesResponse
     *
     * @param DescribeIpAddressesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeIpAddressesResponse
     */
    public function describeIpAddressesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipId) {
            @$query['EipId'] = $request->eipId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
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
            'action' => 'DescribeIpAddresses',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeIpAddressesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询公网IP.
     *
     * @param request - DescribeIpAddressesRequest
     *
     * @returns DescribeIpAddressesResponse
     *
     * @param DescribeIpAddressesRequest $request
     *
     * @return DescribeIpAddressesResponse
     */
    public function describeIpAddresses($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeIpAddressesWithOptions($request, $runtime);
    }

    /**
     * Queries Key Management Service (KMS) keys of users. The first time you call this operation, you can try to create a service key for Elastic Desktop Service (EDS) and call the operation to return results.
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
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeKmsKeys',
            'version' => '2020-09-30',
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
     * Queries Key Management Service (KMS) keys of users. The first time you call this operation, you can try to create a service key for Elastic Desktop Service (EDS) and call the operation to return results.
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
     * Queries the price for upgrading or downgrading a monthly subscription (unlimited duration) cloud computer or premium Internet bandwidth.
     *
     * @param request - DescribeModificationPriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeModificationPriceResponse
     *
     * @param DescribeModificationPriceRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeModificationPriceResponse
     */
    public function describeModificationPriceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->resourceSpecs) {
            @$query['ResourceSpecs'] = $request->resourceSpecs;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->rootDiskPerformanceLevel) {
            @$query['RootDiskPerformanceLevel'] = $request->rootDiskPerformanceLevel;
        }

        if (null !== $request->rootDiskSizeGib) {
            @$query['RootDiskSizeGib'] = $request->rootDiskSizeGib;
        }

        if (null !== $request->userDiskPerformanceLevel) {
            @$query['UserDiskPerformanceLevel'] = $request->userDiskPerformanceLevel;
        }

        if (null !== $request->userDiskSizeGib) {
            @$query['UserDiskSizeGib'] = $request->userDiskSizeGib;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeModificationPrice',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeModificationPriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the price for upgrading or downgrading a monthly subscription (unlimited duration) cloud computer or premium Internet bandwidth.
     *
     * @param request - DescribeModificationPriceRequest
     *
     * @returns DescribeModificationPriceResponse
     *
     * @param DescribeModificationPriceRequest $request
     *
     * @return DescribeModificationPriceResponse
     */
    public function describeModificationPrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeModificationPriceWithOptions($request, $runtime);
    }

    /**
     * Queries NAS file system information.
     *
     * @param request - DescribeNASFileSystemsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNASFileSystemsResponse
     *
     * @param DescribeNASFileSystemsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeNASFileSystemsResponse
     */
    public function describeNASFileSystemsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileSystemId) {
            @$query['FileSystemId'] = $request->fileSystemId;
        }

        if (null !== $request->matchCompatibleProfile) {
            @$query['MatchCompatibleProfile'] = $request->matchCompatibleProfile;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNASFileSystems',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNASFileSystemsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries NAS file system information.
     *
     * @param request - DescribeNASFileSystemsRequest
     *
     * @returns DescribeNASFileSystemsResponse
     *
     * @param DescribeNASFileSystemsRequest $request
     *
     * @return DescribeNASFileSystemsResponse
     */
    public function describeNASFileSystems($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNASFileSystemsWithOptions($request, $runtime);
    }

    /**
     * 查询NAT详细列表.
     *
     * @param request - DescribeNatGatewaysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNatGatewaysResponse
     *
     * @param DescribeNatGatewaysRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeNatGatewaysResponse
     */
    public function describeNatGatewaysWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->natGatewayId) {
            @$query['NatGatewayId'] = $request->natGatewayId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNatGateways',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNatGatewaysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询NAT详细列表.
     *
     * @param request - DescribeNatGatewaysRequest
     *
     * @returns DescribeNatGatewaysResponse
     *
     * @param DescribeNatGatewaysRequest $request
     *
     * @return DescribeNatGatewaysResponse
     */
    public function describeNatGateways($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNatGatewaysWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more premium Internet bandwidth plans.
     *
     * @param request - DescribeNetworkPackagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNetworkPackagesResponse
     *
     * @param DescribeNetworkPackagesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeNetworkPackagesResponse
     */
    public function describeNetworkPackagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->internetChargeType) {
            @$query['InternetChargeType'] = $request->internetChargeType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNetworkPackages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNetworkPackagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of one or more premium Internet bandwidth plans.
     *
     * @param request - DescribeNetworkPackagesRequest
     *
     * @returns DescribeNetworkPackagesResponse
     *
     * @param DescribeNetworkPackagesRequest $request
     *
     * @return DescribeNetworkPackagesResponse
     */
    public function describeNetworkPackages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNetworkPackagesWithOptions($request, $runtime);
    }

    /**
     * Queries virtual bridge information.
     *
     * @remarks
     * Before deleting an office network, ensure that the following operations are completed:
     * - All cloud computers in the office network are released.
     * - Related data that needs to be retained is backed up.
     * >Warning: Related resources and data cannot be recovered after deletion. Proceed with caution.
     *
     * @param request - DescribeOfficeSiteBridgeInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOfficeSiteBridgeInfoResponse
     *
     * @param DescribeOfficeSiteBridgeInfoRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeOfficeSiteBridgeInfoResponse
     */
    public function describeOfficeSiteBridgeInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOfficeSiteBridgeInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOfficeSiteBridgeInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries virtual bridge information.
     *
     * @remarks
     * Before deleting an office network, ensure that the following operations are completed:
     * - All cloud computers in the office network are released.
     * - Related data that needs to be retained is backed up.
     * >Warning: Related resources and data cannot be recovered after deletion. Proceed with caution.
     *
     * @param request - DescribeOfficeSiteBridgeInfoRequest
     *
     * @returns DescribeOfficeSiteBridgeInfoResponse
     *
     * @param DescribeOfficeSiteBridgeInfoRequest $request
     *
     * @return DescribeOfficeSiteBridgeInfoResponse
     */
    public function describeOfficeSiteBridgeInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOfficeSiteBridgeInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the IPv6 information of a specified office network based on the region ID and office network ID.
     *
     * @param request - DescribeOfficeSiteIpv6InfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOfficeSiteIpv6InfoResponse
     *
     * @param DescribeOfficeSiteIpv6InfoRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeOfficeSiteIpv6InfoResponse
     */
    public function describeOfficeSiteIpv6InfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOfficeSiteIpv6Info',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOfficeSiteIpv6InfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the IPv6 information of a specified office network based on the region ID and office network ID.
     *
     * @param request - DescribeOfficeSiteIpv6InfoRequest
     *
     * @returns DescribeOfficeSiteIpv6InfoResponse
     *
     * @param DescribeOfficeSiteIpv6InfoRequest $request
     *
     * @return DescribeOfficeSiteIpv6InfoResponse
     */
    public function describeOfficeSiteIpv6Info($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOfficeSiteIpv6InfoWithOptions($request, $runtime);
    }

    /**
     * Queries all properties of an office network, including the ID, name, status, and creation time.
     *
     * @param request - DescribeOfficeSitesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOfficeSitesResponse
     *
     * @param DescribeOfficeSitesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeOfficeSitesResponse
     */
    public function describeOfficeSitesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountType) {
            @$query['AccountType'] = $request->accountType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteType) {
            @$query['OfficeSiteType'] = $request->officeSiteType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityProtection) {
            @$query['SecurityProtection'] = $request->securityProtection;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOfficeSites',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOfficeSitesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all properties of an office network, including the ID, name, status, and creation time.
     *
     * @param request - DescribeOfficeSitesRequest
     *
     * @returns DescribeOfficeSitesResponse
     *
     * @param DescribeOfficeSitesRequest $request
     *
     * @return DescribeOfficeSitesResponse
     */
    public function describeOfficeSites($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOfficeSitesWithOptions($request, $runtime);
    }

    /**
     * Queries metrics such as the number of online users and the number of users with assigned desktops.
     *
     * @remarks
     * Make sure that you are familiar with the resource types and product types of WUYING Workspace before you call this operation.
     *
     * @param request - DescribeOnlineUserCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOnlineUserCountResponse
     *
     * @param DescribeOnlineUserCountRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeOnlineUserCountResponse
     */
    public function describeOnlineUserCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOnlineUserCount',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOnlineUserCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries metrics such as the number of online users and the number of users with assigned desktops.
     *
     * @remarks
     * Make sure that you are familiar with the resource types and product types of WUYING Workspace before you call this operation.
     *
     * @param request - DescribeOnlineUserCountRequest
     *
     * @returns DescribeOnlineUserCountResponse
     *
     * @param DescribeOnlineUserCountRequest $request
     *
     * @return DescribeOnlineUserCountResponse
     */
    public function describeOnlineUserCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOnlineUserCountWithOptions($request, $runtime);
    }

    /**
     * Queries the peripheral drivers visible to the current account. Supports filtering by ownership, brand, device type, driver ID, and keyword, and returns paginated results.
     *
     * @remarks
     * When multiple filter conditions are specified, the drivers that meet all the conditions are returned. If no filter condition is specified, both Wuying official drivers and custom drivers of the current account are queried. Use PageSize and PageNumber for pagination. Keep the filter conditions and PageSize unchanged, and increment PageNumber page by page. Stop when an empty list is returned. The sample values are used to illustrate the format. Replace them with actual values.
     * ## Request examples
     * The following JSON shows the logical request parameters. Common signature parameters are generated by the SDK or signature component.
     * ### Query official printer drivers
     * Queries the official printer drivers of a specified brand that contain a specific keyword. Returns the first page with a maximum of 20 entries per page.
     * ```json
     * {
     *   "Action": "DescribePeripheralDrivers",
     *   "Version": "2020-09-30",
     *   "OwnerType": "WUYING",
     *   "Brand": "hp",
     *   "DeviceType": "printer",
     *   "Filter": "LaserJet",
     *   "PageSize": 20,
     *   "PageNumber": 1
     * }
     * ```
     * ### Batch query by driver ID
     * ```json
     * {
     *   "Action": "DescribePeripheralDrivers",
     *   "Version": "2020-09-30",
     *   "DriverIds": [
     *     "11111111-2222-4333-8444-555555555555",
     *     "66666666-7777-4888-8999-000000000000"
     *   ],
     *   "PageSize": 20,
     *   "PageNumber": 1
     * }
     * ```
     * When constructing request parameters directly, DriverIds are expanded by serial number:
     * ```text
     * DriverIds.1=11111111-2222-4333-8444-555555555555
     * DriverIds.2=66666666-7777-4888-8999-000000000000
     * ```
     * When using an SDK, pass a string array and the SDK completes the encoding.
     * ## Response examples
     * The following responses are format examples. The icon URLs are placeholder addresses. The reserved fields MaxResults and NextToken do not provide valid values and are omitted in the examples.
     * ### Query succeeded
     * ```json
     * {
     *   "RequestId": "00000000-1111-4222-8333-444444444444",
     *   "Count": 1,
     *   "DriverInfos": [
     *     {
     *       "Id": "11111111-2222-4333-8444-555555555555",
     *       "Icon": "https://example.com/icons/printer.png",
     *       "Name": "HP Universal Printing PCL 6",
     *       "Brand": "hp",
     *       "DeviceType": "printer",
     *       "OsType": "Windows",
     *       "CreateTime": "2026-09-01T10:30:00+08:00",
     *       "Source": "Wuying",
     *       "OwnerType": "WUYING"
     *     }
     *   ]
     * }
     * ```
     * ### No matching results
     * ```json
     * {
     *   "RequestId": "00000000-1111-4222-8333-444444444444",
     *   "Count": 0,
     *   "DriverInfos": []
     * }
     * ```
     *
     * @param request - DescribePeripheralDriversRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePeripheralDriversResponse
     *
     * @param DescribePeripheralDriversRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribePeripheralDriversResponse
     */
    public function describePeripheralDriversWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brand) {
            @$query['Brand'] = $request->brand;
        }

        if (null !== $request->deviceType) {
            @$query['DeviceType'] = $request->deviceType;
        }

        if (null !== $request->driverIds) {
            @$query['DriverIds'] = $request->driverIds;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->ownerType) {
            @$query['OwnerType'] = $request->ownerType;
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
            'action' => 'DescribePeripheralDrivers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePeripheralDriversResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the peripheral drivers visible to the current account. Supports filtering by ownership, brand, device type, driver ID, and keyword, and returns paginated results.
     *
     * @remarks
     * When multiple filter conditions are specified, the drivers that meet all the conditions are returned. If no filter condition is specified, both Wuying official drivers and custom drivers of the current account are queried. Use PageSize and PageNumber for pagination. Keep the filter conditions and PageSize unchanged, and increment PageNumber page by page. Stop when an empty list is returned. The sample values are used to illustrate the format. Replace them with actual values.
     * ## Request examples
     * The following JSON shows the logical request parameters. Common signature parameters are generated by the SDK or signature component.
     * ### Query official printer drivers
     * Queries the official printer drivers of a specified brand that contain a specific keyword. Returns the first page with a maximum of 20 entries per page.
     * ```json
     * {
     *   "Action": "DescribePeripheralDrivers",
     *   "Version": "2020-09-30",
     *   "OwnerType": "WUYING",
     *   "Brand": "hp",
     *   "DeviceType": "printer",
     *   "Filter": "LaserJet",
     *   "PageSize": 20,
     *   "PageNumber": 1
     * }
     * ```
     * ### Batch query by driver ID
     * ```json
     * {
     *   "Action": "DescribePeripheralDrivers",
     *   "Version": "2020-09-30",
     *   "DriverIds": [
     *     "11111111-2222-4333-8444-555555555555",
     *     "66666666-7777-4888-8999-000000000000"
     *   ],
     *   "PageSize": 20,
     *   "PageNumber": 1
     * }
     * ```
     * When constructing request parameters directly, DriverIds are expanded by serial number:
     * ```text
     * DriverIds.1=11111111-2222-4333-8444-555555555555
     * DriverIds.2=66666666-7777-4888-8999-000000000000
     * ```
     * When using an SDK, pass a string array and the SDK completes the encoding.
     * ## Response examples
     * The following responses are format examples. The icon URLs are placeholder addresses. The reserved fields MaxResults and NextToken do not provide valid values and are omitted in the examples.
     * ### Query succeeded
     * ```json
     * {
     *   "RequestId": "00000000-1111-4222-8333-444444444444",
     *   "Count": 1,
     *   "DriverInfos": [
     *     {
     *       "Id": "11111111-2222-4333-8444-555555555555",
     *       "Icon": "https://example.com/icons/printer.png",
     *       "Name": "HP Universal Printing PCL 6",
     *       "Brand": "hp",
     *       "DeviceType": "printer",
     *       "OsType": "Windows",
     *       "CreateTime": "2026-09-01T10:30:00+08:00",
     *       "Source": "Wuying",
     *       "OwnerType": "WUYING"
     *     }
     *   ]
     * }
     * ```
     * ### No matching results
     * ```json
     * {
     *   "RequestId": "00000000-1111-4222-8333-444444444444",
     *   "Count": 0,
     *   "DriverInfos": []
     * }
     * ```
     *
     * @param request - DescribePeripheralDriversRequest
     *
     * @returns DescribePeripheralDriversResponse
     *
     * @param DescribePeripheralDriversRequest $request
     *
     * @return DescribePeripheralDriversResponse
     */
    public function describePeripheralDrivers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePeripheralDriversWithOptions($request, $runtime);
    }

    /**
     * Queries the details of cloud desktop policies.
     *
     * @param request - DescribePolicyGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePolicyGroupsResponse
     *
     * @param DescribePolicyGroupsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribePolicyGroupsResponse
     */
    public function describePolicyGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->externalPolicyGroupIds) {
            @$query['ExternalPolicyGroupIds'] = $request->externalPolicyGroupIds;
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

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePolicyGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePolicyGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of cloud desktop policies.
     *
     * @param request - DescribePolicyGroupsRequest
     *
     * @returns DescribePolicyGroupsResponse
     *
     * @param DescribePolicyGroupsRequest $request
     *
     * @return DescribePolicyGroupsResponse
     */
    public function describePolicyGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePolicyGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the purchase price of Elastic Desktop Service products.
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
        if (null !== $request->amount) {
            @$query['Amount'] = $request->amount;
        }

        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
        }

        if (null !== $request->groupDesktopCount) {
            @$query['GroupDesktopCount'] = $request->groupDesktopCount;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->internetChargeType) {
            @$query['InternetChargeType'] = $request->internetChargeType;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->rootDiskCategory) {
            @$query['RootDiskCategory'] = $request->rootDiskCategory;
        }

        if (null !== $request->rootDiskPerformanceLevel) {
            @$query['RootDiskPerformanceLevel'] = $request->rootDiskPerformanceLevel;
        }

        if (null !== $request->rootDiskSizeGib) {
            @$query['RootDiskSizeGib'] = $request->rootDiskSizeGib;
        }

        if (null !== $request->userDiskCategory) {
            @$query['UserDiskCategory'] = $request->userDiskCategory;
        }

        if (null !== $request->userDiskPerformanceLevel) {
            @$query['UserDiskPerformanceLevel'] = $request->userDiskPerformanceLevel;
        }

        if (null !== $request->userDiskSizeGib) {
            @$query['UserDiskSizeGib'] = $request->userDiskSizeGib;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePrice',
            'version' => '2020-09-30',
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
     * Queries the purchase price of Elastic Desktop Service products.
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
     * 查询价格用于创建超卖组.
     *
     * @param request - DescribePriceForCreateDesktopOversoldGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePriceForCreateDesktopOversoldGroupResponse
     *
     * @param DescribePriceForCreateDesktopOversoldGroupRequest $request
     * @param RuntimeOptions                                    $runtime
     *
     * @return DescribePriceForCreateDesktopOversoldGroupResponse
     */
    public function describePriceForCreateDesktopOversoldGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->concurrenceCount) {
            @$query['ConcurrenceCount'] = $request->concurrenceCount;
        }

        if (null !== $request->dataDiskSize) {
            @$query['DataDiskSize'] = $request->dataDiskSize;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->oversoldUserCount) {
            @$query['OversoldUserCount'] = $request->oversoldUserCount;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->systemDiskSize) {
            @$query['SystemDiskSize'] = $request->systemDiskSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePriceForCreateDesktopOversoldGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePriceForCreateDesktopOversoldGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询价格用于创建超卖组.
     *
     * @param request - DescribePriceForCreateDesktopOversoldGroupRequest
     *
     * @returns DescribePriceForCreateDesktopOversoldGroupResponse
     *
     * @param DescribePriceForCreateDesktopOversoldGroupRequest $request
     *
     * @return DescribePriceForCreateDesktopOversoldGroupResponse
     */
    public function describePriceForCreateDesktopOversoldGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePriceForCreateDesktopOversoldGroupWithOptions($request, $runtime);
    }

    /**
     * 查询价格用于变配超卖组.
     *
     * @param request - DescribePriceForModifyDesktopOversoldGroupSaleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePriceForModifyDesktopOversoldGroupSaleResponse
     *
     * @param DescribePriceForModifyDesktopOversoldGroupSaleRequest $request
     * @param RuntimeOptions                                        $runtime
     *
     * @return DescribePriceForModifyDesktopOversoldGroupSaleResponse
     */
    public function describePriceForModifyDesktopOversoldGroupSaleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->concurrenceCount) {
            @$query['ConcurrenceCount'] = $request->concurrenceCount;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->oversoldUserCount) {
            @$query['OversoldUserCount'] = $request->oversoldUserCount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePriceForModifyDesktopOversoldGroupSale',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePriceForModifyDesktopOversoldGroupSaleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询价格用于变配超卖组.
     *
     * @param request - DescribePriceForModifyDesktopOversoldGroupSaleRequest
     *
     * @returns DescribePriceForModifyDesktopOversoldGroupSaleResponse
     *
     * @param DescribePriceForModifyDesktopOversoldGroupSaleRequest $request
     *
     * @return DescribePriceForModifyDesktopOversoldGroupSaleResponse
     */
    public function describePriceForModifyDesktopOversoldGroupSale($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePriceForModifyDesktopOversoldGroupSaleWithOptions($request, $runtime);
    }

    /**
     * 查询价格用于续费超卖组.
     *
     * @param request - DescribePriceForRenewDesktopOversoldGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePriceForRenewDesktopOversoldGroupResponse
     *
     * @param DescribePriceForRenewDesktopOversoldGroupRequest $request
     * @param RuntimeOptions                                   $runtime
     *
     * @return DescribePriceForRenewDesktopOversoldGroupResponse
     */
    public function describePriceForRenewDesktopOversoldGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePriceForRenewDesktopOversoldGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePriceForRenewDesktopOversoldGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询价格用于续费超卖组.
     *
     * @param request - DescribePriceForRenewDesktopOversoldGroupRequest
     *
     * @returns DescribePriceForRenewDesktopOversoldGroupResponse
     *
     * @param DescribePriceForRenewDesktopOversoldGroupRequest $request
     *
     * @return DescribePriceForRenewDesktopOversoldGroupResponse
     */
    public function describePriceForRenewDesktopOversoldGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePriceForRenewDesktopOversoldGroupWithOptions($request, $runtime);
    }

    /**
     * Queries printer event information.
     *
     * @remarks
     * Security alerts are divided into two dimensions: alerts and exceptions. A single security alert contains multiple exception events.
     *
     * @param request - DescribePrinterEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePrinterEventsResponse
     *
     * @param DescribePrinterEventsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribePrinterEventsResponse
     */
    public function describePrinterEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->printerDriver) {
            @$query['PrinterDriver'] = $request->printerDriver;
        }

        if (null !== $request->printerName) {
            @$query['PrinterName'] = $request->printerName;
        }

        if (null !== $request->printerRedirType) {
            @$query['PrinterRedirType'] = $request->printerRedirType;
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
            'action' => 'DescribePrinterEvents',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePrinterEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries printer event information.
     *
     * @remarks
     * Security alerts are divided into two dimensions: alerts and exceptions. A single security alert contains multiple exception events.
     *
     * @param request - DescribePrinterEventsRequest
     *
     * @returns DescribePrinterEventsResponse
     *
     * @param DescribePrinterEventsRequest $request
     *
     * @return DescribePrinterEventsResponse
     */
    public function describePrinterEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePrinterEventsWithOptions($request, $runtime);
    }

    /**
     * Queries QoS rules.
     *
     * @param request - DescribeQosRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeQosRulesResponse
     *
     * @param DescribeQosRulesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeQosRulesResponse
     */
    public function describeQosRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->qosRuleName) {
            @$query['QosRuleName'] = $request->qosRuleName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeQosRules',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeQosRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries QoS rules.
     *
     * @param request - DescribeQosRulesRequest
     *
     * @returns DescribeQosRulesResponse
     *
     * @param DescribeQosRulesRequest $request
     *
     * @return DescribeQosRulesResponse
     */
    public function describeQosRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeQosRulesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of screen recording files across all regions.
     *
     * @param request - DescribeRecordFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRecordFileResponse
     *
     * @param DescribeRecordFileRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeRecordFileResponse
     */
    public function describeRecordFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->auditStatus) {
            @$query['AuditStatus'] = $request->auditStatus;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->orderSort) {
            @$query['OrderSort'] = $request->orderSort;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->recordType) {
            @$query['RecordType'] = $request->recordType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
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
            'action' => 'DescribeRecordFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRecordFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of screen recording files across all regions.
     *
     * @param request - DescribeRecordFileRequest
     *
     * @returns DescribeRecordFileResponse
     *
     * @param DescribeRecordFileRequest $request
     *
     * @return DescribeRecordFileResponse
     */
    public function describeRecordFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRecordFileWithOptions($request, $runtime);
    }

    /**
     * Queries the details of screen recording files.
     *
     * @param request - DescribeRecordingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRecordingsResponse
     *
     * @param DescribeRecordingsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeRecordingsResponse
     */
    public function describeRecordingsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->needSignedUrl) {
            @$query['NeedSignedUrl'] = $request->needSignedUrl;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->signedUrlExpireMinutes) {
            @$query['SignedUrlExpireMinutes'] = $request->signedUrlExpireMinutes;
        }

        if (null !== $request->standardEndTime) {
            @$query['StandardEndTime'] = $request->standardEndTime;
        }

        if (null !== $request->standardStartTime) {
            @$query['StandardStartTime'] = $request->standardStartTime;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRecordings',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRecordingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of screen recording files.
     *
     * @param request - DescribeRecordingsRequest
     *
     * @returns DescribeRecordingsResponse
     *
     * @param DescribeRecordingsRequest $request
     *
     * @return DescribeRecordingsResponse
     */
    public function describeRecordings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRecordingsWithOptions($request, $runtime);
    }

    /**
     * Queries the unsubscription price of cloud computers purchased on a monthly basis.
     *
     * @param request - DescribeRefundPriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRefundPriceResponse
     *
     * @param DescribeRefundPriceRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeRefundPriceResponse
     */
    public function describeRefundPriceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->refundType) {
            @$query['RefundType'] = $request->refundType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRefundPrice',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRefundPriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the unsubscription price of cloud computers purchased on a monthly basis.
     *
     * @param request - DescribeRefundPriceRequest
     *
     * @returns DescribeRefundPriceResponse
     *
     * @param DescribeRefundPriceRequest $request
     *
     * @return DescribeRefundPriceResponse
     */
    public function describeRefundPrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRefundPriceWithOptions($request, $runtime);
    }

    /**
     * Queries the Alibaba Cloud regions supported by WUYING Workspace.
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2020-09-30',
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
     * Queries the Alibaba Cloud regions supported by WUYING Workspace.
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
     * Queries the renewal price of an Elastic Desktop Service product.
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
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRenewalPrice',
            'version' => '2020-09-30',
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
     * Queries the renewal price of an Elastic Desktop Service product.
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
     * Queries cloud resources that are not associated with a region policy.
     *
     * @param request - DescribeResourceByCenterPolicyIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourceByCenterPolicyIdResponse
     *
     * @param DescribeResourceByCenterPolicyIdRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeResourceByCenterPolicyIdResponse
     */
    public function describeResourceByCenterPolicyIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->productType) {
            @$query['ProductType'] = $request->productType;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceName) {
            @$query['ResourceName'] = $request->resourceName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeResourceByCenterPolicyId',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeResourceByCenterPolicyIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries cloud resources that are not associated with a region policy.
     *
     * @param request - DescribeResourceByCenterPolicyIdRequest
     *
     * @returns DescribeResourceByCenterPolicyIdResponse
     *
     * @param DescribeResourceByCenterPolicyIdRequest $request
     *
     * @return DescribeResourceByCenterPolicyIdResponse
     */
    public function describeResourceByCenterPolicyId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeResourceByCenterPolicyIdWithOptions($request, $runtime);
    }

    /**
     * Queries the total and used quotas of Wuying Workspace resource plans by region ID.
     *
     * @param request - DescribeResourcePackageQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourcePackageQuotaResponse
     *
     * @param DescribeResourcePackageQuotaRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeResourcePackageQuotaResponse
     */
    public function describeResourcePackageQuotaWithOptions($request, $runtime)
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
            'action' => 'DescribeResourcePackageQuota',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeResourcePackageQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the total and used quotas of Wuying Workspace resource plans by region ID.
     *
     * @param request - DescribeResourcePackageQuotaRequest
     *
     * @returns DescribeResourcePackageQuotaResponse
     *
     * @param DescribeResourcePackageQuotaRequest $request
     *
     * @return DescribeResourcePackageQuotaResponse
     */
    public function describeResourcePackageQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeResourcePackageQuotaWithOptions($request, $runtime);
    }

    /**
     * Retrieves resource count statistics by region.
     *
     * @remarks
     * - This is a centralized API operation and can only be called in the China (Shanghai) or Singapore region.
     *
     * @param request - DescribeResourceStatisticByRegionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourceStatisticByRegionResponse
     *
     * @param DescribeResourceStatisticByRegionRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeResourceStatisticByRegionResponse
     */
    public function describeResourceStatisticByRegionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includeGroupDesktops) {
            @$query['IncludeGroupDesktops'] = $request->includeGroupDesktops;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeResourceStatisticByRegion',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeResourceStatisticByRegionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves resource count statistics by region.
     *
     * @remarks
     * - This is a centralized API operation and can only be called in the China (Shanghai) or Singapore region.
     *
     * @param request - DescribeResourceStatisticByRegionRequest
     *
     * @returns DescribeResourceStatisticByRegionResponse
     *
     * @param DescribeResourceStatisticByRegionRequest $request
     *
     * @return DescribeResourceStatisticByRegionResponse
     */
    public function describeResourceStatisticByRegion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeResourceStatisticByRegionWithOptions($request, $runtime);
    }

    /**
     * 查询路由条目列表.
     *
     * @param request - DescribeRouteEntryListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRouteEntryListResponse
     *
     * @param DescribeRouteEntryListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeRouteEntryListResponse
     */
    public function describeRouteEntryListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeTableId) {
            @$query['RouteTableId'] = $request->routeTableId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRouteEntryList',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRouteEntryListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询路由条目列表.
     *
     * @param request - DescribeRouteEntryListRequest
     *
     * @returns DescribeRouteEntryListResponse
     *
     * @param DescribeRouteEntryListRequest $request
     *
     * @return DescribeRouteEntryListResponse
     */
    public function describeRouteEntryList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRouteEntryListWithOptions($request, $runtime);
    }

    /**
     * 查询路由表列表.
     *
     * @param request - DescribeRouteTableListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRouteTableListResponse
     *
     * @param DescribeRouteTableListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeRouteTableListResponse
     */
    public function describeRouteTableListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->routeTableId) {
            @$query['RouteTableId'] = $request->routeTableId;
        }

        if (null !== $request->routeTableName) {
            @$query['RouteTableName'] = $request->routeTableName;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRouteTableList',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRouteTableListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询路由表列表.
     *
     * @param request - DescribeRouteTableListRequest
     *
     * @returns DescribeRouteTableListResponse
     *
     * @param DescribeRouteTableListRequest $request
     *
     * @return DescribeRouteTableListResponse
     */
    public function describeRouteTableList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRouteTableListWithOptions($request, $runtime);
    }

    /**
     * 查询办公网络维度安全组策略.
     *
     * @param request - DescribeSecurityGroupAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSecurityGroupAttributeResponse
     *
     * @param DescribeSecurityGroupAttributeRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeSecurityGroupAttributeResponse
     */
    public function describeSecurityGroupAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSecurityGroupAttribute',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSecurityGroupAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询办公网络维度安全组策略.
     *
     * @param request - DescribeSecurityGroupAttributeRequest
     *
     * @returns DescribeSecurityGroupAttributeResponse
     *
     * @param DescribeSecurityGroupAttributeRequest $request
     *
     * @return DescribeSecurityGroupAttributeResponse
     */
    public function describeSecurityGroupAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSecurityGroupAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries session statistics information across all regions.
     *
     * @remarks
     * - This is a centralized operation that can be called only through the service in the China (Shanghai) region.
     * - You can query real-time statistics for up to 1 hour.
     *
     * @param request - DescribeSessionStatisticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSessionStatisticResponse
     *
     * @param DescribeSessionStatisticRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeSessionStatisticResponse
     */
    public function describeSessionStatisticWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSessionStatistic',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSessionStatisticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries session statistics information across all regions.
     *
     * @remarks
     * - This is a centralized operation that can be called only through the service in the China (Shanghai) region.
     * - You can query real-time statistics for up to 1 hour.
     *
     * @param request - DescribeSessionStatisticRequest
     *
     * @returns DescribeSessionStatisticResponse
     *
     * @param DescribeSessionStatisticRequest $request
     *
     * @return DescribeSessionStatisticResponse
     */
    public function describeSessionStatistic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSessionStatisticWithOptions($request, $runtime);
    }

    /**
     * Queries the snapshot list and details of a cloud desktop.
     *
     * @param request - DescribeSnapshotsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSnapshotsResponse
     *
     * @param DescribeSnapshotsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeSnapshotsResponse
     */
    public function describeSnapshotsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creator) {
            @$query['Creator'] = $request->creator;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->desktopScenario) {
            @$query['DesktopScenario'] = $request->desktopScenario;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snapshotId) {
            @$query['SnapshotId'] = $request->snapshotId;
        }

        if (null !== $request->snapshotName) {
            @$query['SnapshotName'] = $request->snapshotName;
        }

        if (null !== $request->snapshotType) {
            @$query['SnapshotType'] = $request->snapshotType;
        }

        if (null !== $request->sourceDiskType) {
            @$query['SourceDiskType'] = $request->sourceDiskType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSnapshots',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSnapshotsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the snapshot list and details of a cloud desktop.
     *
     * @param request - DescribeSnapshotsRequest
     *
     * @returns DescribeSnapshotsResponse
     *
     * @param DescribeSnapshotsRequest $request
     *
     * @return DescribeSnapshotsResponse
     */
    public function describeSnapshots($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSnapshotsWithOptions($request, $runtime);
    }

    /**
     * 查询SNAT条目.
     *
     * @param request - DescribeSnatTableEntriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSnatTableEntriesResponse
     *
     * @param DescribeSnatTableEntriesRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeSnatTableEntriesResponse
     */
    public function describeSnatTableEntriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->natGatewayId) {
            @$query['NatGatewayId'] = $request->natGatewayId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snatEntryId) {
            @$query['SnatEntryId'] = $request->snatEntryId;
        }

        if (null !== $request->snatTableId) {
            @$query['SnatTableId'] = $request->snatTableId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSnatTableEntries',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSnatTableEntriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询SNAT条目.
     *
     * @param request - DescribeSnatTableEntriesRequest
     *
     * @returns DescribeSnatTableEntriesResponse
     *
     * @param DescribeSnatTableEntriesRequest $request
     *
     * @return DescribeSnatTableEntriesResponse
     */
    public function describeSnatTableEntries($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSnatTableEntriesWithOptions($request, $runtime);
    }

    /**
     * 查询子网.
     *
     * @param request - DescribeSubnetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSubnetsResponse
     *
     * @param DescribeSubnetsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeSubnetsResponse
     */
    public function describeSubnetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eid) {
            @$query['Eid'] = $request->eid;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->subnetId) {
            @$query['SubnetId'] = $request->subnetId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSubnets',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSubnetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询子网.
     *
     * @param request - DescribeSubnetsRequest
     *
     * @returns DescribeSubnetsResponse
     *
     * @param DescribeSubnetsRequest $request
     *
     * @return DescribeSubnetsResponse
     */
    public function describeSubnets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSubnetsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of cloud computer templates.
     *
     * @param request - DescribeTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTemplatesResponse
     *
     * @param DescribeTemplatesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeTemplatesResponse
     */
    public function describeTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizRegionId) {
            @$body['BizRegionId'] = $request->bizRegionId;
        }

        if (null !== $request->bizType) {
            @$body['BizType'] = $request->bizType;
        }

        if (null !== $request->imageId) {
            @$body['ImageId'] = $request->imageId;
        }

        if (null !== $request->keyword) {
            @$body['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productType) {
            @$body['ProductType'] = $request->productType;
        }

        if (null !== $request->templateIds) {
            @$body['TemplateIds'] = $request->templateIds;
        }

        if (null !== $request->templateName) {
            @$body['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateType) {
            @$body['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeTemplates',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of cloud computer templates.
     *
     * @param request - DescribeTemplatesRequest
     *
     * @returns DescribeTemplatesResponse
     *
     * @param DescribeTemplatesRequest $request
     *
     * @return DescribeTemplatesResponse
     */
    public function describeTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTemplatesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a specified configuration group.
     *
     * @param request - DescribeTimerGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTimerGroupResponse
     *
     * @param DescribeTimerGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeTimerGroupResponse
     */
    public function describeTimerGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'DescribeTimerGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTimerGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified configuration group.
     *
     * @param request - DescribeTimerGroupRequest
     *
     * @returns DescribeTimerGroupResponse
     *
     * @param DescribeTimerGroupRequest $request
     *
     * @return DescribeTimerGroupResponse
     */
    public function describeTimerGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTimerGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the information about Cloud Desktops or Cloud Desktop pools associated with unavailable Active Directory (AD) domain accounts in a specified region.
     *
     * @param request - DescribeUnusualDesktopUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUnusualDesktopUserResponse
     *
     * @param DescribeUnusualDesktopUserRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeUnusualDesktopUserResponse
     */
    public function describeUnusualDesktopUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUnusualDesktopUser',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUnusualDesktopUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about Cloud Desktops or Cloud Desktop pools associated with unavailable Active Directory (AD) domain accounts in a specified region.
     *
     * @param request - DescribeUnusualDesktopUserRequest
     *
     * @returns DescribeUnusualDesktopUserResponse
     *
     * @param DescribeUnusualDesktopUserRequest $request
     *
     * @return DescribeUnusualDesktopUserResponse
     */
    public function describeUnusualDesktopUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUnusualDesktopUserWithOptions($request, $runtime);
    }

    /**
     * 查询超卖组中用户连接数据.
     *
     * @param request - DescribeUserConnectTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserConnectTimeResponse
     *
     * @param DescribeUserConnectTimeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeUserConnectTimeResponse
     */
    public function describeUserConnectTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->userDesktopId) {
            @$query['UserDesktopId'] = $request->userDesktopId;
        }

        if (null !== $request->userGroupId) {
            @$query['UserGroupId'] = $request->userGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUserConnectTime',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserConnectTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询超卖组中用户连接数据.
     *
     * @param request - DescribeUserConnectTimeRequest
     *
     * @returns DescribeUserConnectTimeResponse
     *
     * @param DescribeUserConnectTimeRequest $request
     *
     * @return DescribeUserConnectTimeResponse
     */
    public function describeUserConnectTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserConnectTimeWithOptions($request, $runtime);
    }

    /**
     * Queries the connection records of authorized users to pooled cloud computers in a cloud computer pool.
     *
     * @param request - DescribeUserConnectionRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserConnectionRecordsResponse
     *
     * @param DescribeUserConnectionRecordsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeUserConnectionRecordsResponse
     */
    public function describeUserConnectionRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectDurationFrom) {
            @$query['ConnectDurationFrom'] = $request->connectDurationFrom;
        }

        if (null !== $request->connectDurationTo) {
            @$query['ConnectDurationTo'] = $request->connectDurationTo;
        }

        if (null !== $request->connectEndTimeFrom) {
            @$query['ConnectEndTimeFrom'] = $request->connectEndTimeFrom;
        }

        if (null !== $request->connectEndTimeTo) {
            @$query['ConnectEndTimeTo'] = $request->connectEndTimeTo;
        }

        if (null !== $request->connectStartTimeFrom) {
            @$query['ConnectStartTimeFrom'] = $request->connectStartTimeFrom;
        }

        if (null !== $request->connectStartTimeTo) {
            @$query['ConnectStartTimeTo'] = $request->connectStartTimeTo;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserType) {
            @$query['EndUserType'] = $request->endUserType;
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
            'action' => 'DescribeUserConnectionRecords',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserConnectionRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the connection records of authorized users to pooled cloud computers in a cloud computer pool.
     *
     * @param request - DescribeUserConnectionRecordsRequest
     *
     * @returns DescribeUserConnectionRecordsResponse
     *
     * @param DescribeUserConnectionRecordsRequest $request
     *
     * @return DescribeUserConnectionRecordsResponse
     */
    public function describeUserConnectionRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserConnectionRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the blacklists and whitelists settings for UPM folders.
     *
     * @param request - DescribeUserProfilePathRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserProfilePathRulesResponse
     *
     * @param DescribeUserProfilePathRulesRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeUserProfilePathRulesResponse
     */
    public function describeUserProfilePathRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->ruleType) {
            @$query['RuleType'] = $request->ruleType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUserProfilePathRules',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserProfilePathRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the blacklists and whitelists settings for UPM folders.
     *
     * @param request - DescribeUserProfilePathRulesRequest
     *
     * @returns DescribeUserProfilePathRulesResponse
     *
     * @param DescribeUserProfilePathRulesRequest $request
     *
     * @return DescribeUserProfilePathRulesResponse
     */
    public function describeUserProfilePathRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserProfilePathRulesWithOptions($request, $runtime);
    }

    /**
     * Queries the Simple Log Service (SLS) project names based on the Elastic Desktop Service region and the SLS region.
     *
     * @param request - DescribeUserSlsProjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserSlsProjectResponse
     *
     * @param DescribeUserSlsProjectRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeUserSlsProjectResponse
     */
    public function describeUserSlsProjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->slsRegionId) {
            @$query['SlsRegionId'] = $request->slsRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUserSlsProject',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserSlsProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Simple Log Service (SLS) project names based on the Elastic Desktop Service region and the SLS region.
     *
     * @param request - DescribeUserSlsProjectRequest
     *
     * @returns DescribeUserSlsProjectResponse
     *
     * @param DescribeUserSlsProjectRequest $request
     *
     * @return DescribeUserSlsProjectResponse
     */
    public function describeUserSlsProject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserSlsProjectWithOptions($request, $runtime);
    }

    /**
     * Queries the details of all authorized users of a shared cloud computer, including the username, email address, phone number, and authorized cloud computer ID.
     *
     * @param request - DescribeUsersInGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUsersInGroupResponse
     *
     * @param DescribeUsersInGroupRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeUsersInGroupResponse
     */
    public function describeUsersInGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectState) {
            @$query['ConnectState'] = $request->connectState;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orgId) {
            @$query['OrgId'] = $request->orgId;
        }

        if (null !== $request->queryUserDetail) {
            @$query['QueryUserDetail'] = $request->queryUserDetail;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUsersInGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUsersInGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of all authorized users of a shared cloud computer, including the username, email address, phone number, and authorized cloud computer ID.
     *
     * @param request - DescribeUsersInGroupRequest
     *
     * @returns DescribeUsersInGroupResponse
     *
     * @param DescribeUsersInGroupRequest $request
     *
     * @return DescribeUsersInGroupResponse
     */
    public function describeUsersInGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUsersInGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the password of an account in a cloud computer image. For example, when querying the query cache of passwords in the Chrome browser on a cloud computer, the end user is required to enter this password to authenticate.
     *
     * @param request - DescribeUsersPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUsersPasswordResponse
     *
     * @param DescribeUsersPasswordRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeUsersPasswordResponse
     */
    public function describeUsersPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUsersPassword',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUsersPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the password of an account in a cloud computer image. For example, when querying the query cache of passwords in the Chrome browser on a cloud computer, the end user is required to enter this password to authenticate.
     *
     * @param request - DescribeUsersPasswordRequest
     *
     * @returns DescribeUsersPasswordResponse
     *
     * @param DescribeUsersPasswordRequest $request
     *
     * @return DescribeUsersPasswordResponse
     */
    public function describeUsersPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUsersPasswordWithOptions($request, $runtime);
    }

    /**
     * Queries the virtual MFA devices bound to AD accounts.
     *
     * @param request - DescribeVirtualMFADevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVirtualMFADevicesResponse
     *
     * @param DescribeVirtualMFADevicesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeVirtualMFADevicesResponse
     */
    public function describeVirtualMFADevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVirtualMFADevices',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVirtualMFADevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the virtual MFA devices bound to AD accounts.
     *
     * @param request - DescribeVirtualMFADevicesRequest
     *
     * @returns DescribeVirtualMFADevicesResponse
     *
     * @param DescribeVirtualMFADevicesRequest $request
     *
     * @return DescribeVirtualMFADevicesResponse
     */
    public function describeVirtualMFADevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVirtualMFADevicesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the cloud desktop information for vulnerabilities.
     *
     * @remarks
     * - This API operation uses a centralized domain name. The endpoint is in the China (Shanghai) region. Calls from other regions are not supported.
     * - The cloud desktop status information returned by this API operation has a delay of 1 to 3 seconds compared to the actual values.
     *
     * @param request - DescribeVulDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVulDesktopsResponse
     *
     * @param DescribeVulDesktopsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeVulDesktopsResponse
     */
    public function describeVulDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStatus) {
            @$query['ConnectionStatus'] = $request->connectionStatus;
        }

        if (null !== $request->cveId) {
            @$query['CveId'] = $request->cveId;
        }

        if (null !== $request->desktopIdList) {
            @$query['DesktopIdList'] = $request->desktopIdList;
        }

        if (null !== $request->desktopStatus) {
            @$query['DesktopStatus'] = $request->desktopStatus;
        }

        if (null !== $request->includeFixResult) {
            @$query['IncludeFixResult'] = $request->includeFixResult;
        }

        if (null !== $request->includePatchTask) {
            @$query['IncludePatchTask'] = $request->includePatchTask;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->onlyCurrentMonthFixAttempted) {
            @$query['OnlyCurrentMonthFixAttempted'] = $request->onlyCurrentMonthFixAttempted;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->patchId) {
            @$query['PatchId'] = $request->patchId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        if (null !== $request->statusList) {
            @$query['StatusList'] = $request->statusList;
        }

        if (null !== $request->vulLevel) {
            @$query['VulLevel'] = $request->vulLevel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVulDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVulDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the cloud desktop information for vulnerabilities.
     *
     * @remarks
     * - This API operation uses a centralized domain name. The endpoint is in the China (Shanghai) region. Calls from other regions are not supported.
     * - The cloud desktop status information returned by this API operation has a delay of 1 to 3 seconds compared to the actual values.
     *
     * @param request - DescribeVulDesktopsRequest
     *
     * @returns DescribeVulDesktopsResponse
     *
     * @param DescribeVulDesktopsRequest $request
     *
     * @return DescribeVulDesktopsResponse
     */
    public function describeVulDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVulDesktopsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a vulnerability.
     *
     * @param request - DescribeVulDetailsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVulDetailsResponse
     *
     * @param DescribeVulDetailsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeVulDetailsResponse
     */
    public function describeVulDetailsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliasName) {
            @$query['AliasName'] = $request->aliasName;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVulDetails',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVulDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a vulnerability.
     *
     * @param request - DescribeVulDetailsRequest
     *
     * @returns DescribeVulDetailsResponse
     *
     * @param DescribeVulDetailsRequest $request
     *
     * @return DescribeVulDetailsResponse
     */
    public function describeVulDetails($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVulDetailsWithOptions($request, $runtime);
    }

    /**
     * Retrieves vulnerability information.
     *
     * @remarks
     * After security protection is enabled, the system automatically scans cloud desktops for system vulnerability at each epoch (once a day).
     *
     * @param request - DescribeVulnerabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVulnerabilityResponse
     *
     * @param DescribeVulnerabilityRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeVulnerabilityResponse
     */
    public function describeVulnerabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cveId) {
            @$query['CveId'] = $request->cveId;
        }

        if (null !== $request->includeDesktop) {
            @$query['IncludeDesktop'] = $request->includeDesktop;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->patchId) {
            @$query['PatchId'] = $request->patchId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVulnerability',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVulnerabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves vulnerability information.
     *
     * @remarks
     * After security protection is enabled, the system automatically scans cloud desktops for system vulnerability at each epoch (once a day).
     *
     * @param request - DescribeVulnerabilityRequest
     *
     * @returns DescribeVulnerabilityResponse
     *
     * @param DescribeVulnerabilityRequest $request
     *
     * @return DescribeVulnerabilityResponse
     */
    public function describeVulnerability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVulnerabilityWithOptions($request, $runtime);
    }

    /**
     * Queries the zones supported by Alibaba Cloud Workspace in a specified Alibaba Cloud region.
     *
     * @param request - DescribeZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeZonesResponse
     *
     * @param DescribeZonesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeZonesResponse
     */
    public function describeZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vpcAccessZone) {
            @$query['VpcAccessZone'] = $request->vpcAccessZone;
        }

        if (null !== $request->zoneType) {
            @$query['ZoneType'] = $request->zoneType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeZones',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zones supported by Alibaba Cloud Workspace in a specified Alibaba Cloud region.
     *
     * @param request - DescribeZonesRequest
     *
     * @returns DescribeZonesResponse
     *
     * @param DescribeZonesRequest $request
     *
     * @return DescribeZonesResponse
     */
    public function describeZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeZonesWithOptions($request, $runtime);
    }

    /**
     * Unbinds an advanced office network from a CEN instance.
     *
     * @param request - DetachCenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachCenResponse
     *
     * @param DetachCenRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return DetachCenResponse
     */
    public function detachCenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachCen',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachCenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds an advanced office network from a CEN instance.
     *
     * @param request - DetachCenRequest
     *
     * @returns DetachCenResponse
     *
     * @param DetachCenRequest $request
     *
     * @return DetachCenResponse
     */
    public function detachCen($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachCenWithOptions($request, $runtime);
    }

    /**
     * Unbinds a hardware client from a user.
     *
     * @param request - DetachEndUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachEndUserResponse
     *
     * @param DetachEndUserRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DetachEndUserResponse
     */
    public function detachEndUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->deviceId) {
            @$query['DeviceId'] = $request->deviceId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachEndUser',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachEndUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds a hardware client from a user.
     *
     * @param request - DetachEndUserRequest
     *
     * @returns DetachEndUserResponse
     *
     * @param DetachEndUserRequest $request
     *
     * @return DetachEndUserResponse
     */
    public function detachEndUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachEndUserWithOptions($request, $runtime);
    }

    /**
     * Disables cloud computers in a shared cloud computer group. After a cloud computer is disabled, its status changes to unavailable.
     *
     * @param request - DisableDesktopsInGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableDesktopsInGroupResponse
     *
     * @param DisableDesktopsInGroupRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DisableDesktopsInGroupResponse
     */
    public function disableDesktopsInGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableDesktopsInGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableDesktopsInGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables cloud computers in a shared cloud computer group. After a cloud computer is disabled, its status changes to unavailable.
     *
     * @param request - DisableDesktopsInGroupRequest
     *
     * @returns DisableDesktopsInGroupResponse
     *
     * @param DisableDesktopsInGroupRequest $request
     *
     * @return DisableDesktopsInGroupResponse
     */
    public function disableDesktopsInGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableDesktopsInGroupWithOptions($request, $runtime);
    }

    /**
     * Disconnects cloud computer sessions.
     *
     * @param request - DisconnectDesktopSessionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisconnectDesktopSessionsResponse
     *
     * @param DisconnectDesktopSessionsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DisconnectDesktopSessionsResponse
     */
    public function disconnectDesktopSessionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->preCheck) {
            @$query['PreCheck'] = $request->preCheck;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sessions) {
            @$query['Sessions'] = $request->sessions;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisconnectDesktopSessions',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisconnectDesktopSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disconnects cloud computer sessions.
     *
     * @param request - DisconnectDesktopSessionsRequest
     *
     * @returns DisconnectDesktopSessionsResponse
     *
     * @param DisconnectDesktopSessionsRequest $request
     *
     * @return DisconnectDesktopSessionsResponse
     */
    public function disconnectDesktopSessions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disconnectDesktopSessionsWithOptions($request, $runtime);
    }

    /**
     * 实例解绑/删除公网IP.
     *
     * @param request - DissociateIpAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DissociateIpAddressResponse
     *
     * @param DissociateIpAddressRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DissociateIpAddressResponse
     */
    public function dissociateIpAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipId) {
            @$query['EipId'] = $request->eipId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DissociateIpAddress',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DissociateIpAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 实例解绑/删除公网IP.
     *
     * @param request - DissociateIpAddressRequest
     *
     * @returns DissociateIpAddressResponse
     *
     * @param DissociateIpAddressRequest $request
     *
     * @return DissociateIpAddressResponse
     */
    public function dissociateIpAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->dissociateIpAddressWithOptions($request, $runtime);
    }

    /**
     * Disassociates a premium Internet bandwidth plan from the office network to which it was previously bound.
     *
     * @param request - DissociateNetworkPackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DissociateNetworkPackageResponse
     *
     * @param DissociateNetworkPackageRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DissociateNetworkPackageResponse
     */
    public function dissociateNetworkPackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DissociateNetworkPackage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DissociateNetworkPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates a premium Internet bandwidth plan from the office network to which it was previously bound.
     *
     * @param request - DissociateNetworkPackageRequest
     *
     * @returns DissociateNetworkPackageResponse
     *
     * @param DissociateNetworkPackageRequest $request
     *
     * @return DissociateNetworkPackageResponse
     */
    public function dissociateNetworkPackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->dissociateNetworkPackageWithOptions($request, $runtime);
    }

    /**
     * Retrieves the download URL of a specified file.
     *
     * @param request - DownloadCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DownloadCdsFileResponse
     *
     * @param DownloadCdsFileRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DownloadCdsFileResponse
     */
    public function downloadCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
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
            'action' => 'DownloadCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DownloadCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download URL of a specified file.
     *
     * @param request - DownloadCdsFileRequest
     *
     * @returns DownloadCdsFileResponse
     *
     * @param DownloadCdsFileRequest $request
     *
     * @return DownloadCdsFileResponse
     */
    public function downloadCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->downloadCdsFileWithOptions($request, $runtime);
    }

    /**
     * Enables the delivery configuration for user logs of Elastic Desktop Service.
     *
     * @param request - EnableDeliveryUserLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableDeliveryUserLogResponse
     *
     * @param EnableDeliveryUserLogRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return EnableDeliveryUserLogResponse
     */
    public function enableDeliveryUserLogWithOptions($request, $runtime)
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
            'action' => 'EnableDeliveryUserLog',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableDeliveryUserLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the delivery configuration for user logs of Elastic Desktop Service.
     *
     * @param request - EnableDeliveryUserLogRequest
     *
     * @returns EnableDeliveryUserLogResponse
     *
     * @param EnableDeliveryUserLogRequest $request
     *
     * @return EnableDeliveryUserLogResponse
     */
    public function enableDeliveryUserLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableDeliveryUserLogWithOptions($request, $runtime);
    }

    /**
     * Exports events that occur on a cloud desktop from an Alibaba Cloud Workspace client.
     *
     * @param request - ExportClientEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExportClientEventsResponse
     *
     * @param ExportClientEventsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ExportClientEventsResponse
     */
    public function exportClientEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->eventTypes) {
            @$query['EventTypes'] = $request->eventTypes;
        }

        if (null !== $request->langType) {
            @$query['LangType'] = $request->langType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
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
            'action' => 'ExportClientEvents',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExportClientEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports events that occur on a cloud desktop from an Alibaba Cloud Workspace client.
     *
     * @param request - ExportClientEventsRequest
     *
     * @returns ExportClientEventsResponse
     *
     * @param ExportClientEventsRequest $request
     *
     * @return ExportClientEventsResponse
     */
    public function exportClientEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->exportClientEventsWithOptions($request, $runtime);
    }

    /**
     * Exports the list of shared cloud computers to an XLSX file. Each record includes the shared cloud computer ID and name, office network ID and name, shared cloud computer template, security policy name, and other details.
     *
     * @param request - ExportDesktopGroupInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExportDesktopGroupInfoResponse
     *
     * @param ExportDesktopGroupInfoRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ExportDesktopGroupInfoResponse
     */
    public function exportDesktopGroupInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopGroupName) {
            @$query['DesktopGroupName'] = $request->desktopGroupName;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->expiredTime) {
            @$query['ExpiredTime'] = $request->expiredTime;
        }

        if (null !== $request->langType) {
            @$query['LangType'] = $request->langType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExportDesktopGroupInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExportDesktopGroupInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports the list of shared cloud computers to an XLSX file. Each record includes the shared cloud computer ID and name, office network ID and name, shared cloud computer template, security policy name, and other details.
     *
     * @param request - ExportDesktopGroupInfoRequest
     *
     * @returns ExportDesktopGroupInfoResponse
     *
     * @param ExportDesktopGroupInfoRequest $request
     *
     * @return ExportDesktopGroupInfoResponse
     */
    public function exportDesktopGroupInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->exportDesktopGroupInfoWithOptions($request, $runtime);
    }

    /**
     * Exports the cloud desktop list as a CSV file.
     *
     * @remarks
     * The cloud desktop list exported by calling this operation is saved as a CSV file. Each cloud desktop record includes the following fields:
     * - Cloud desktop ID/Cloud desktop name
     * - Office network ID/Office network name
     * - Specifications/System/Protocol
     * - System cloud disk/Data cloud disk
     * - Status
     * - Billing method
     * - Expiration time
     * - Remaining duration/Total duration
     * - Number of assigned users/Current user
     * - Office network type
     * - Creation time
     * - Tags
     * - Encrypted or not
     * - IP
     * - Hostname
     *
     * @param request - ExportDesktopListInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExportDesktopListInfoResponse
     *
     * @param ExportDesktopListInfoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ExportDesktopListInfoResponse
     */
    public function exportDesktopListInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$query['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->desktopStatus) {
            @$query['DesktopStatus'] = $request->desktopStatus;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->expiredTime) {
            @$query['ExpiredTime'] = $request->expiredTime;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->langType) {
            @$query['LangType'] = $request->langType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->userName) {
            @$query['UserName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExportDesktopListInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExportDesktopListInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports the cloud desktop list as a CSV file.
     *
     * @remarks
     * The cloud desktop list exported by calling this operation is saved as a CSV file. Each cloud desktop record includes the following fields:
     * - Cloud desktop ID/Cloud desktop name
     * - Office network ID/Office network name
     * - Specifications/System/Protocol
     * - System cloud disk/Data cloud disk
     * - Status
     * - Billing method
     * - Expiration time
     * - Remaining duration/Total duration
     * - Number of assigned users/Current user
     * - Office network type
     * - Creation time
     * - Tags
     * - Encrypted or not
     * - IP
     * - Hostname
     *
     * @param request - ExportDesktopListInfoRequest
     *
     * @returns ExportDesktopListInfoResponse
     *
     * @param ExportDesktopListInfoRequest $request
     *
     * @return ExportDesktopListInfoResponse
     */
    public function exportDesktopListInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->exportDesktopListInfoWithOptions($request, $runtime);
    }

    /**
     * Generates a scenario access key.
     *
     * @param request - GenerateSceneKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateSceneKeyResponse
     *
     * @param GenerateSceneKeyRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GenerateSceneKeyResponse
     */
    public function generateSceneKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->expireTime) {
            @$query['ExpireTime'] = $request->expireTime;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->scene) {
            @$query['Scene'] = $request->scene;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateSceneKey',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateSceneKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates a scenario access key.
     *
     * @param request - GenerateSceneKeyRequest
     *
     * @returns GenerateSceneKeyResponse
     *
     * @param GenerateSceneKeyRequest $request
     *
     * @return GenerateSceneKeyResponse
     */
    public function generateSceneKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateSceneKeyWithOptions($request, $runtime);
    }

    /**
     * Queries desktop statistics by different dimensions.
     *
     * @param request - GetAggregatedDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAggregatedDesktopsResponse
     *
     * @param GetAggregatedDesktopsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetAggregatedDesktopsResponse
     */
    public function getAggregatedDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aggregationFactor) {
            @$query['AggregationFactor'] = $request->aggregationFactor;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAggregatedDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAggregatedDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries desktop statistics by different dimensions.
     *
     * @param request - GetAggregatedDesktopsRequest
     *
     * @returns GetAggregatedDesktopsResponse
     *
     * @param GetAggregatedDesktopsRequest $request
     *
     * @return GetAggregatedDesktopsResponse
     */
    public function getAggregatedDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAggregatedDesktopsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a folder copy asynchronous node based on the AsyncTaskId parameter returned by the CopyCdsFile operation.
     *
     * @param request - GetAsyncTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAsyncTaskResponse
     *
     * @param GetAsyncTaskRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetAsyncTaskResponse
     */
    public function getAsyncTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->asyncTaskId) {
            @$query['AsyncTaskId'] = $request->asyncTaskId;
        }

        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAsyncTask',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAsyncTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a folder copy asynchronous node based on the AsyncTaskId parameter returned by the CopyCdsFile operation.
     *
     * @param request - GetAsyncTaskRequest
     *
     * @returns GetAsyncTaskResponse
     *
     * @param GetAsyncTaskRequest $request
     *
     * @return GetAsyncTaskResponse
     */
    public function getAsyncTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAsyncTaskWithOptions($request, $runtime);
    }

    /**
     * Retrieves the connection credential for a cloud computer.
     *
     * @remarks
     * The cloud computer must be in the Running state. The ticket obtained by calling this operation expires after 10 minutes.
     *
     * @param request - GetConnectionTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConnectionTicketResponse
     *
     * @param GetConnectionTicketRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetConnectionTicketResponse
     */
    public function getConnectionTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->commandContent) {
            @$query['CommandContent'] = $request->commandContent;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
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

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConnectionTicket',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetConnectionTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the connection credential for a cloud computer.
     *
     * @remarks
     * The cloud computer must be in the Running state. The ticket obtained by calling this operation expires after 10 minutes.
     *
     * @param request - GetConnectionTicketRequest
     *
     * @returns GetConnectionTicketResponse
     *
     * @param GetConnectionTicketRequest $request
     *
     * @return GetConnectionTicketResponse
     */
    public function getConnectionTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getConnectionTicketWithOptions($request, $runtime);
    }

    /**
     * Retrieves the coordination flow ticket used for remote assistance or shared coordination.
     *
     * @param request - GetCoordinateTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCoordinateTicketResponse
     *
     * @param GetCoordinateTicketRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetCoordinateTicketResponse
     */
    public function getCoordinateTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->coId) {
            @$query['CoId'] = $request->coId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->userType) {
            @$query['UserType'] = $request->userType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCoordinateTicket',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCoordinateTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the coordination flow ticket used for remote assistance or shared coordination.
     *
     * @param request - GetCoordinateTicketRequest
     *
     * @returns GetCoordinateTicketResponse
     *
     * @param GetCoordinateTicketRequest $request
     *
     * @return GetCoordinateTicketResponse
     */
    public function getCoordinateTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCoordinateTicketWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a shared cloud desktop.
     *
     * @param request - GetDesktopGroupDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDesktopGroupDetailResponse
     *
     * @param GetDesktopGroupDetailRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetDesktopGroupDetailResponse
     */
    public function getDesktopGroupDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDesktopGroupDetail',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDesktopGroupDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a shared cloud desktop.
     *
     * @param request - GetDesktopGroupDetailRequest
     *
     * @returns GetDesktopGroupDetailResponse
     *
     * @param GetDesktopGroupDetailRequest $request
     *
     * @return GetDesktopGroupDetailResponse
     */
    public function getDesktopGroupDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDesktopGroupDetailWithOptions($request, $runtime);
    }

    /**
     * Queries whether single sign-on (SSO) is enabled for an office network.
     *
     * @param request - GetOfficeSiteSsoStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOfficeSiteSsoStatusResponse
     *
     * @param GetOfficeSiteSsoStatusRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetOfficeSiteSsoStatusResponse
     */
    public function getOfficeSiteSsoStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetOfficeSiteSsoStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOfficeSiteSsoStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether single sign-on (SSO) is enabled for an office network.
     *
     * @param request - GetOfficeSiteSsoStatusRequest
     *
     * @returns GetOfficeSiteSsoStatusResponse
     *
     * @param GetOfficeSiteSsoStatusRequest $request
     *
     * @return GetOfficeSiteSsoStatusResponse
     */
    public function getOfficeSiteSsoStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOfficeSiteSsoStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the peripheral driver switch status based on the driver owner type.
     *
     * @param request - GetPeripheralDriverSwitchStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPeripheralDriverSwitchStatusResponse
     *
     * @param GetPeripheralDriverSwitchStatusRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return GetPeripheralDriverSwitchStatusResponse
     */
    public function getPeripheralDriverSwitchStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->driverOwnerType) {
            @$query['DriverOwnerType'] = $request->driverOwnerType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPeripheralDriverSwitchStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPeripheralDriverSwitchStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the peripheral driver switch status based on the driver owner type.
     *
     * @param request - GetPeripheralDriverSwitchStatusRequest
     *
     * @returns GetPeripheralDriverSwitchStatusResponse
     *
     * @param GetPeripheralDriverSwitchStatusRequest $request
     *
     * @return GetPeripheralDriverSwitchStatusResponse
     */
    public function getPeripheralDriverSwitchStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPeripheralDriverSwitchStatusWithOptions($request, $runtime);
    }

    /**
     * Obtains the metadata of a Security Assertion Markup Language (SAML) 2.0-based service provider (SP).
     *
     * @param request - GetSpMetadataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSpMetadataResponse
     *
     * @param GetSpMetadataRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetSpMetadataResponse
     */
    public function getSpMetadataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSpMetadata',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSpMetadataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the metadata of a Security Assertion Markup Language (SAML) 2.0-based service provider (SP).
     *
     * @param request - GetSpMetadataRequest
     *
     * @returns GetSpMetadataResponse
     *
     * @param GetSpMetadataRequest $request
     *
     * @return GetSpMetadataResponse
     */
    public function getSpMetadata($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSpMetadataWithOptions($request, $runtime);
    }

    /**
     * Retrieves the URL for uploading blind watermark files.
     *
     * @param request - GetUploadBlindWatermarkLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUploadBlindWatermarkLinkResponse
     *
     * @param GetUploadBlindWatermarkLinkRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetUploadBlindWatermarkLinkResponse
     */
    public function getUploadBlindWatermarkLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUploadBlindWatermarkLink',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUploadBlindWatermarkLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the URL for uploading blind watermark files.
     *
     * @param request - GetUploadBlindWatermarkLinkRequest
     *
     * @returns GetUploadBlindWatermarkLinkResponse
     *
     * @param GetUploadBlindWatermarkLinkRequest $request
     *
     * @return GetUploadBlindWatermarkLinkResponse
     */
    public function getUploadBlindWatermarkLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUploadBlindWatermarkLinkWithOptions($request, $runtime);
    }

    /**
     * Hibernates cloud computers.
     *
     * @param request - HibernateDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns HibernateDesktopsResponse
     *
     * @param HibernateDesktopsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return HibernateDesktopsResponse
     */
    public function hibernateDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'HibernateDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return HibernateDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Hibernates cloud computers.
     *
     * @param request - HibernateDesktopsRequest
     *
     * @returns HibernateDesktopsResponse
     *
     * @param HibernateDesktopsRequest $request
     *
     * @return HibernateDesktopsResponse
     */
    public function hibernateDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->hibernateDesktopsWithOptions($request, $runtime);
    }

    /**
     * Imports a UPM user VHD.
     *
     * @param request - ImportDriveRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ImportDriveResponse
     *
     * @param ImportDriveRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ImportDriveResponse
     */
    public function importDriveWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->forceUpdate) {
            @$query['ForceUpdate'] = $request->forceUpdate;
        }

        if (null !== $request->mountUrl) {
            @$query['MountUrl'] = $request->mountUrl;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ImportDrive',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ImportDriveResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Imports a UPM user VHD.
     *
     * @param request - ImportDriveRequest
     *
     * @returns ImportDriveResponse
     *
     * @param ImportDriveRequest $request
     *
     * @return ImportDriveResponse
     */
    public function importDrive($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->importDriveWithOptions($request, $runtime);
    }

    /**
     * Queries the file list in a cloud drive and retrieves download URLs for files.
     *
     * @param tmpReq - ListCdsFilesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCdsFilesResponse
     *
     * @param ListCdsFilesRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return ListCdsFilesResponse
     */
    public function listCdsFilesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListCdsFilesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->fileIds) {
            $request->fileIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fileIds, 'FileIds', 'json');
        }

        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileIdsShrink) {
            @$query['FileIds'] = $request->fileIdsShrink;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->parentFileId) {
            @$query['ParentFileId'] = $request->parentFileId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCdsFiles',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCdsFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the file list in a cloud drive and retrieves download URLs for files.
     *
     * @param request - ListCdsFilesRequest
     *
     * @returns ListCdsFilesResponse
     *
     * @param ListCdsFilesRequest $request
     *
     * @return ListCdsFilesResponse
     */
    public function listCdsFiles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCdsFilesWithOptions($request, $runtime);
    }

    /**
     * Retrieves user information from an enterprise Active Directory (AD) if you use an AD directory to connect to your enterprise AD.
     *
     * @param request - ListDirectoryUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDirectoryUsersResponse
     *
     * @param ListDirectoryUsersRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListDirectoryUsersResponse
     */
    public function listDirectoryUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->assignedInfo) {
            @$query['AssignedInfo'] = $request->assignedInfo;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->includeAssignedUser) {
            @$query['IncludeAssignedUser'] = $request->includeAssignedUser;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->OUPath) {
            @$query['OUPath'] = $request->OUPath;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sortType) {
            @$query['SortType'] = $request->sortType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDirectoryUsers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDirectoryUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves user information from an enterprise Active Directory (AD) if you use an AD directory to connect to your enterprise AD.
     *
     * @param request - ListDirectoryUsersRequest
     *
     * @returns ListDirectoryUsersResponse
     *
     * @param ListDirectoryUsersRequest $request
     *
     * @return ListDirectoryUsersResponse
     */
    public function listDirectoryUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDirectoryUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the permissions on a shared file on a drive.
     *
     * @param request - ListFilePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFilePermissionResponse
     *
     * @param ListFilePermissionRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListFilePermissionResponse
     */
    public function listFilePermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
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
            'action' => 'ListFilePermission',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFilePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the permissions on a shared file on a drive.
     *
     * @param request - ListFilePermissionRequest
     *
     * @returns ListFilePermissionResponse
     *
     * @param ListFilePermissionRequest $request
     *
     * @return ListFilePermissionResponse
     */
    public function listFilePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFilePermissionWithOptions($request, $runtime);
    }

    /**
     * Queries applications installed on a cloud computer.
     *
     * @param request - ListInstalledAppsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstalledAppsResponse
     *
     * @param ListInstalledAppsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListInstalledAppsResponse
     */
    public function listInstalledAppsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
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
            'action' => 'ListInstalledApps',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstalledAppsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries applications installed on a cloud computer.
     *
     * @param request - ListInstalledAppsRequest
     *
     * @returns ListInstalledAppsResponse
     *
     * @param ListInstalledAppsRequest $request
     *
     * @return ListInstalledAppsResponse
     */
    public function listInstalledApps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstalledAppsWithOptions($request, $runtime);
    }

    /**
     * Queries information about an office network, including its status, cloud computer quantity, virtual private cloud (VPC) type, and more.
     *
     * @param request - ListOfficeSiteOverviewRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOfficeSiteOverviewResponse
     *
     * @param ListOfficeSiteOverviewRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListOfficeSiteOverviewResponse
     */
    public function listOfficeSiteOverviewWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->forceRefresh) {
            @$query['ForceRefresh'] = $request->forceRefresh;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->queryRange) {
            @$query['QueryRange'] = $request->queryRange;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOfficeSiteOverview',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOfficeSiteOverviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about an office network, including its status, cloud computer quantity, virtual private cloud (VPC) type, and more.
     *
     * @param request - ListOfficeSiteOverviewRequest
     *
     * @returns ListOfficeSiteOverviewResponse
     *
     * @param ListOfficeSiteOverviewRequest $request
     *
     * @return ListOfficeSiteOverviewResponse
     */
    public function listOfficeSiteOverview($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOfficeSiteOverviewWithOptions($request, $runtime);
    }

    /**
     * Queries the AD account information obtained after an AD office network (formerly workspace) is connected to an AD domain.
     *
     * @param request - ListOfficeSiteUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOfficeSiteUsersResponse
     *
     * @param ListOfficeSiteUsersRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListOfficeSiteUsersResponse
     */
    public function listOfficeSiteUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->assignedInfo) {
            @$query['AssignedInfo'] = $request->assignedInfo;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->includeAssignedUser) {
            @$query['IncludeAssignedUser'] = $request->includeAssignedUser;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->OUPath) {
            @$query['OUPath'] = $request->OUPath;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sortType) {
            @$query['SortType'] = $request->sortType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOfficeSiteUsers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOfficeSiteUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the AD account information obtained after an AD office network (formerly workspace) is connected to an AD domain.
     *
     * @param request - ListOfficeSiteUsersRequest
     *
     * @returns ListOfficeSiteUsersResponse
     *
     * @param ListOfficeSiteUsersRequest $request
     *
     * @return ListOfficeSiteUsersResponse
     */
    public function listOfficeSiteUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOfficeSiteUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the list of tags that are added to cloud computers.
     *
     * @remarks
     * You must specify at least one of the following parameters in the request to specify the query object: `ResourceId.N`, `Tag.N.Key`, or `Tag.N.Value`.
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
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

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
            'version' => '2020-09-30',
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
     * Queries the list of tags that are added to cloud computers.
     *
     * @remarks
     * You must specify at least one of the following parameters in the request to specify the query object: `ResourceId.N`, `Tag.N.Key`, or `Tag.N.Value`.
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
     * Retrieves the download URLs of transfer files.
     *
     * @param request - ListTransferFileDownloadUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTransferFileDownloadUrlResponse
     *
     * @param ListTransferFileDownloadUrlRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListTransferFileDownloadUrlResponse
     */
    public function listTransferFileDownloadUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileIds) {
            @$query['FileIds'] = $request->fileIds;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTransferFileDownloadUrl',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTransferFileDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download URLs of transfer files.
     *
     * @param request - ListTransferFileDownloadUrlRequest
     *
     * @returns ListTransferFileDownloadUrlResponse
     *
     * @param ListTransferFileDownloadUrlRequest $request
     *
     * @return ListTransferFileDownloadUrlResponse
     */
    public function listTransferFileDownloadUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTransferFileDownloadUrlWithOptions($request, $runtime);
    }

    /**
     * Queries the file information of a file transmission task.
     *
     * @param request - ListTransferFilesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTransferFilesResponse
     *
     * @param ListTransferFilesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListTransferFilesResponse
     */
    public function listTransferFilesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTransferFiles',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTransferFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the file information of a file transmission task.
     *
     * @param request - ListTransferFilesRequest
     *
     * @returns ListTransferFilesResponse
     *
     * @param ListTransferFilesRequest $request
     *
     * @return ListTransferFilesResponse
     */
    public function listTransferFiles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTransferFilesWithOptions($request, $runtime);
    }

    /**
     * Obtains the organizational units (OUs) of an Active Directory (AD) domain that is connected to an enterprise AD office network (formerly workspace).
     *
     * @param request - ListUserAdOrganizationUnitsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserAdOrganizationUnitsResponse
     *
     * @param ListUserAdOrganizationUnitsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListUserAdOrganizationUnitsResponse
     */
    public function listUserAdOrganizationUnitsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserAdOrganizationUnits',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUserAdOrganizationUnitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the organizational units (OUs) of an Active Directory (AD) domain that is connected to an enterprise AD office network (formerly workspace).
     *
     * @param request - ListUserAdOrganizationUnitsRequest
     *
     * @returns ListUserAdOrganizationUnitsResponse
     *
     * @param ListUserAdOrganizationUnitsRequest $request
     *
     * @return ListUserAdOrganizationUnitsResponse
     */
    public function listUserAdOrganizationUnits($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUserAdOrganizationUnitsWithOptions($request, $runtime);
    }

    /**
     * Queries virtual bridges.
     *
     * @remarks
     * After an MFA device is locked, its status changes to LOCKED. The corresponding Active Directory (AD) account cannot log on to the Wuying terminal because it cannot authenticate the MFA device. You can call [UnlockVirtualMFADevice](~~UnlockVirtualMFADevice~~) to unlock the device.
     *
     * @param request - ListVirtualBridgesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVirtualBridgesResponse
     *
     * @param ListVirtualBridgesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListVirtualBridgesResponse
     */
    public function listVirtualBridgesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVirtualBridges',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVirtualBridgesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries virtual bridges.
     *
     * @remarks
     * After an MFA device is locked, its status changes to LOCKED. The corresponding Active Directory (AD) account cannot log on to the Wuying terminal because it cannot authenticate the MFA device. You can call [UnlockVirtualMFADevice](~~UnlockVirtualMFADevice~~) to unlock the device.
     *
     * @param request - ListVirtualBridgesRequest
     *
     * @returns ListVirtualBridgesResponse
     *
     * @param ListVirtualBridgesRequest $request
     *
     * @return ListVirtualBridgesResponse
     */
    public function listVirtualBridges($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVirtualBridgesWithOptions($request, $runtime);
    }

    /**
     * Locks a virtual MFA device that is in Normal state.
     *
     * @remarks
     * After the device is locked, its status changes to Locked. The corresponding AD account cannot log on to the WUYING terminal because MFA authentication fails. You can call [UnlockVirtualMFADevice](~~UnlockVirtualMFADevice~~) to unlock the device.
     *
     * @param request - LockVirtualMFADeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LockVirtualMFADeviceResponse
     *
     * @param LockVirtualMFADeviceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return LockVirtualMFADeviceResponse
     */
    public function lockVirtualMFADeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'LockVirtualMFADevice',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LockVirtualMFADeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Locks a virtual MFA device that is in Normal state.
     *
     * @remarks
     * After the device is locked, its status changes to Locked. The corresponding AD account cannot log on to the WUYING terminal because MFA authentication fails. You can call [UnlockVirtualMFADevice](~~UnlockVirtualMFADevice~~) to unlock the device.
     *
     * @param request - LockVirtualMFADeviceRequest
     *
     * @returns LockVirtualMFADeviceResponse
     *
     * @param LockVirtualMFADeviceRequest $request
     *
     * @return LockVirtualMFADeviceResponse
     */
    public function lockVirtualMFADevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->lockVirtualMFADeviceWithOptions($request, $runtime);
    }

    /**
     * Migrates cloud computers from the current office network to a new office network.
     *
     * @param request - MigrateDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigrateDesktopsResponse
     *
     * @param MigrateDesktopsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return MigrateDesktopsResponse
     */
    public function migrateDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->targetMemberIp) {
            @$query['TargetMemberIp'] = $request->targetMemberIp;
        }

        if (null !== $request->targetOfficeSiteId) {
            @$query['TargetOfficeSiteId'] = $request->targetOfficeSiteId;
        }

        if (null !== $request->targetSubnetId) {
            @$query['TargetSubnetId'] = $request->targetSubnetId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MigrateDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MigrateDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates cloud computers from the current office network to a new office network.
     *
     * @param request - MigrateDesktopsRequest
     *
     * @returns MigrateDesktopsResponse
     *
     * @param MigrateDesktopsRequest $request
     *
     * @return MigrateDesktopsResponse
     */
    public function migrateDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->migrateDesktopsWithOptions($request, $runtime);
    }

    /**
     * Update the protocols of images to Adaptive Streaming Protocol (ASP).
     *
     * @param request - MigrateImageProtocolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigrateImageProtocolResponse
     *
     * @param MigrateImageProtocolRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return MigrateImageProtocolResponse
     */
    public function migrateImageProtocolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->targetProtocolType) {
            @$query['TargetProtocolType'] = $request->targetProtocolType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MigrateImageProtocol',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MigrateImageProtocolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Update the protocols of images to Adaptive Streaming Protocol (ASP).
     *
     * @param request - MigrateImageProtocolRequest
     *
     * @returns MigrateImageProtocolResponse
     *
     * @param MigrateImageProtocolRequest $request
     *
     * @return MigrateImageProtocolResponse
     */
    public function migrateImageProtocol($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->migrateImageProtocolWithOptions($request, $runtime);
    }

    /**
     * Migrates Wuying Cloud Computer policies based on the specified objects and target configurations.
     *
     * @param request - MigratePolicyGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MigratePolicyGroupResponse
     *
     * @param MigratePolicyGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return MigratePolicyGroupResponse
     */
    public function migratePolicyGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MigratePolicyGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MigratePolicyGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates Wuying Cloud Computer policies based on the specified objects and target configurations.
     *
     * @param request - MigratePolicyGroupRequest
     *
     * @returns MigratePolicyGroupResponse
     *
     * @param MigratePolicyGroupRequest $request
     *
     * @return MigratePolicyGroupResponse
     */
    public function migratePolicyGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->migratePolicyGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies an Active Directory (AD) directory.
     *
     * @remarks
     * You can modify the following domain name- and Domain Name System (DNS)-related parameters only for Active Directory (AD) directories that are in the ERROR or REGISTERING state: `DomainName`, `SubDomainName`, `DnsAddress.N`, and `SubDomainDnsAddress`.
     *
     * @param request - ModifyADConnectorDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyADConnectorDirectoryResponse
     *
     * @param ModifyADConnectorDirectoryRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyADConnectorDirectoryResponse
     */
    public function modifyADConnectorDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adHostname) {
            @$query['AdHostname'] = $request->adHostname;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->directoryName) {
            @$query['DirectoryName'] = $request->directoryName;
        }

        if (null !== $request->dnsAddress) {
            @$query['DnsAddress'] = $request->dnsAddress;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->domainPassword) {
            @$query['DomainPassword'] = $request->domainPassword;
        }

        if (null !== $request->domainUserName) {
            @$query['DomainUserName'] = $request->domainUserName;
        }

        if (null !== $request->mfaEnabled) {
            @$query['MfaEnabled'] = $request->mfaEnabled;
        }

        if (null !== $request->OUName) {
            @$query['OUName'] = $request->OUName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->subDomainDnsAddress) {
            @$query['SubDomainDnsAddress'] = $request->subDomainDnsAddress;
        }

        if (null !== $request->subDomainName) {
            @$query['SubDomainName'] = $request->subDomainName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyADConnectorDirectory',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyADConnectorDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an Active Directory (AD) directory.
     *
     * @remarks
     * You can modify the following domain name- and Domain Name System (DNS)-related parameters only for Active Directory (AD) directories that are in the ERROR or REGISTERING state: `DomainName`, `SubDomainName`, `DnsAddress.N`, and `SubDomainDnsAddress`.
     *
     * @param request - ModifyADConnectorDirectoryRequest
     *
     * @returns ModifyADConnectorDirectoryResponse
     *
     * @param ModifyADConnectorDirectoryRequest $request
     *
     * @return ModifyADConnectorDirectoryResponse
     */
    public function modifyADConnectorDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyADConnectorDirectoryWithOptions($request, $runtime);
    }

    /**
     * Modifies the basic properties of an AD office network (formerly workspace), such as the office network name and the domain name of the enterprise AD subdomain.
     *
     * @remarks
     * Only AD office networks in the `ERROR` or `REGISTERING` state support modifications to domain name and DNS-related parameters, including `DomainName`, `SubDomainName`, `DnsAddress.N`, and `SubDomainDnsAddress.N`.
     *
     * @param request - ModifyADConnectorOfficeSiteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyADConnectorOfficeSiteResponse
     *
     * @param ModifyADConnectorOfficeSiteRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyADConnectorOfficeSiteResponse
     */
    public function modifyADConnectorOfficeSiteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adHostname) {
            @$query['AdHostname'] = $request->adHostname;
        }

        if (null !== $request->backupDCHostname) {
            @$query['BackupDCHostname'] = $request->backupDCHostname;
        }

        if (null !== $request->backupDns) {
            @$query['BackupDns'] = $request->backupDns;
        }

        if (null !== $request->dnsAddress) {
            @$query['DnsAddress'] = $request->dnsAddress;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->domainPassword) {
            @$query['DomainPassword'] = $request->domainPassword;
        }

        if (null !== $request->domainUserName) {
            @$query['DomainUserName'] = $request->domainUserName;
        }

        if (null !== $request->mfaEnabled) {
            @$query['MfaEnabled'] = $request->mfaEnabled;
        }

        if (null !== $request->OUName) {
            @$query['OUName'] = $request->OUName;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->subDomainDnsAddress) {
            @$query['SubDomainDnsAddress'] = $request->subDomainDnsAddress;
        }

        if (null !== $request->subDomainName) {
            @$query['SubDomainName'] = $request->subDomainName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyADConnectorOfficeSite',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyADConnectorOfficeSiteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic properties of an AD office network (formerly workspace), such as the office network name and the domain name of the enterprise AD subdomain.
     *
     * @remarks
     * Only AD office networks in the `ERROR` or `REGISTERING` state support modifications to domain name and DNS-related parameters, including `DomainName`, `SubDomainName`, `DnsAddress.N`, and `SubDomainDnsAddress.N`.
     *
     * @param request - ModifyADConnectorOfficeSiteRequest
     *
     * @returns ModifyADConnectorOfficeSiteResponse
     *
     * @param ModifyADConnectorOfficeSiteRequest $request
     *
     * @return ModifyADConnectorOfficeSiteResponse
     */
    public function modifyADConnectorOfficeSite($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyADConnectorOfficeSiteWithOptions($request, $runtime);
    }

    /**
     * Modifies the public network access control policy at the office network or cloud computer granularity.
     *
     * @remarks
     * You can set different public network access control policies at different granularities to achieve a composite policy effect. For example, you can access control policy at the office network granularity to deny public network access, and access control policy at the specified cloud computer granularity to allow public network access. The result is that all cloud computers in the office network are denied public network access except for the specified cloud computers.
     *
     * @param request - ModifyAclEntriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAclEntriesResponse
     *
     * @param ModifyAclEntriesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ModifyAclEntriesResponse
     */
    public function modifyAclEntriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->policy) {
            @$query['Policy'] = $request->policy;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAclEntries',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAclEntriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the public network access control policy at the office network or cloud computer granularity.
     *
     * @remarks
     * You can set different public network access control policies at different granularities to achieve a composite policy effect. For example, you can access control policy at the office network granularity to deny public network access, and access control policy at the specified cloud computer granularity to allow public network access. The result is that all cloud computers in the office network are denied public network access except for the specified cloud computers.
     *
     * @param request - ModifyAclEntriesRequest
     *
     * @returns ModifyAclEntriesResponse
     *
     * @param ModifyAclEntriesRequest $request
     *
     * @return ModifyAclEntriesResponse
     */
    public function modifyAclEntries($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAclEntriesWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration items of an automatic snapshot policy, including the policy name and snapshot retention period.
     *
     * @param request - ModifyAutoSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAutoSnapshotPolicyResponse
     *
     * @param ModifyAutoSnapshotPolicyRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyAutoSnapshotPolicyResponse
     */
    public function modifyAutoSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cronExpression) {
            @$query['CronExpression'] = $request->cronExpression;
        }

        if (null !== $request->diskType) {
            @$query['DiskType'] = $request->diskType;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->policyName) {
            @$query['PolicyName'] = $request->policyName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->retentionDays) {
            @$query['RetentionDays'] = $request->retentionDays;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAutoSnapshotPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAutoSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration items of an automatic snapshot policy, including the policy name and snapshot retention period.
     *
     * @param request - ModifyAutoSnapshotPolicyRequest
     *
     * @returns ModifyAutoSnapshotPolicyResponse
     *
     * @param ModifyAutoSnapshotPolicyRequest $request
     *
     * @return ModifyAutoSnapshotPolicyResponse
     */
    public function modifyAutoSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAutoSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Modifies a custom cloud computer template.
     *
     * @param request - ModifyBundleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyBundleResponse
     *
     * @param ModifyBundleRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ModifyBundleResponse
     */
    public function modifyBundleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->bundleName) {
            @$query['BundleName'] = $request->bundleName;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyBundle',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyBundleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a custom cloud computer template.
     *
     * @param request - ModifyBundleRequest
     *
     * @returns ModifyBundleResponse
     *
     * @param ModifyBundleRequest $request
     *
     * @return ModifyBundleResponse
     */
    public function modifyBundle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyBundleWithOptions($request, $runtime);
    }

    /**
     * Modifies the attributes of a cloud disk file or folder, such as the file name.
     *
     * @param request - ModifyCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCdsFileResponse
     *
     * @param ModifyCdsFileRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ModifyCdsFileResponse
     */
    public function modifyCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->conflictPolicy) {
            @$query['ConflictPolicy'] = $request->conflictPolicy;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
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
            'action' => 'ModifyCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of a cloud disk file or folder, such as the file name.
     *
     * @param request - ModifyCdsFileRequest
     *
     * @returns ModifyCdsFileResponse
     *
     * @param ModifyCdsFileRequest $request
     *
     * @return ModifyCdsFileResponse
     */
    public function modifyCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCdsFileWithOptions($request, $runtime);
    }

    /**
     * Modifies the link for file sharing.
     *
     * @param request - ModifyCdsFileShareLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCdsFileShareLinkResponse
     *
     * @param ModifyCdsFileShareLinkRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyCdsFileShareLinkResponse
     */
    public function modifyCdsFileShareLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->disableDownload) {
            @$query['DisableDownload'] = $request->disableDownload;
        }

        if (null !== $request->disablePreview) {
            @$query['DisablePreview'] = $request->disablePreview;
        }

        if (null !== $request->disableSave) {
            @$query['DisableSave'] = $request->disableSave;
        }

        if (null !== $request->downloadCount) {
            @$query['DownloadCount'] = $request->downloadCount;
        }

        if (null !== $request->downloadLimit) {
            @$query['DownloadLimit'] = $request->downloadLimit;
        }

        if (null !== $request->expiration) {
            @$query['Expiration'] = $request->expiration;
        }

        if (null !== $request->previewCount) {
            @$query['PreviewCount'] = $request->previewCount;
        }

        if (null !== $request->previewLimit) {
            @$query['PreviewLimit'] = $request->previewLimit;
        }

        if (null !== $request->reportCount) {
            @$query['ReportCount'] = $request->reportCount;
        }

        if (null !== $request->saveCount) {
            @$query['SaveCount'] = $request->saveCount;
        }

        if (null !== $request->saveLimit) {
            @$query['SaveLimit'] = $request->saveLimit;
        }

        if (null !== $request->shareId) {
            @$query['ShareId'] = $request->shareId;
        }

        if (null !== $request->shareName) {
            @$query['ShareName'] = $request->shareName;
        }

        if (null !== $request->sharePwd) {
            @$query['SharePwd'] = $request->sharePwd;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->videoPreviewCount) {
            @$query['VideoPreviewCount'] = $request->videoPreviewCount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCdsFileShareLink',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCdsFileShareLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the link for file sharing.
     *
     * @param request - ModifyCdsFileShareLinkRequest
     *
     * @returns ModifyCdsFileShareLinkResponse
     *
     * @param ModifyCdsFileShareLinkRequest $request
     *
     * @return ModifyCdsFileShareLinkResponse
     */
    public function modifyCdsFileShareLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCdsFileShareLinkWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration of a regionless policy.
     *
     * @param request - ModifyCenterPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCenterPolicyResponse
     *
     * @param ModifyCenterPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyCenterPolicyResponse
     */
    public function modifyCenterPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->academicProxy) {
            @$query['AcademicProxy'] = $request->academicProxy;
        }

        if (null !== $request->adminAccess) {
            @$query['AdminAccess'] = $request->adminAccess;
        }

        if (null !== $request->adminKeyboardOnFullScreen) {
            @$query['AdminKeyboardOnFullScreen'] = $request->adminKeyboardOnFullScreen;
        }

        if (null !== $request->adminKeyboardOnWindows) {
            @$query['AdminKeyboardOnWindows'] = $request->adminKeyboardOnWindows;
        }

        if (null !== $request->appContentProtection) {
            @$query['AppContentProtection'] = $request->appContentProtection;
        }

        if (null !== $request->appScreenshotBuckets) {
            @$query['AppScreenshotBuckets'] = $request->appScreenshotBuckets;
        }

        if (null !== $request->authorizeAccessPolicyRule) {
            @$query['AuthorizeAccessPolicyRule'] = $request->authorizeAccessPolicyRule;
        }

        if (null !== $request->authorizeSecurityPolicyRule) {
            @$query['AuthorizeSecurityPolicyRule'] = $request->authorizeSecurityPolicyRule;
        }

        if (null !== $request->autoReconnect) {
            @$query['AutoReconnect'] = $request->autoReconnect;
        }

        if (null !== $request->autoSaveAppScreenshot) {
            @$query['AutoSaveAppScreenshot'] = $request->autoSaveAppScreenshot;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->businessType) {
            @$query['BusinessType'] = $request->businessType;
        }

        if (null !== $request->cameraRedirect) {
            @$query['CameraRedirect'] = $request->cameraRedirect;
        }

        if (null !== $request->clientControlMenu) {
            @$query['ClientControlMenu'] = $request->clientControlMenu;
        }

        if (null !== $request->clientCreateSnapshot) {
            @$query['ClientCreateSnapshot'] = $request->clientCreateSnapshot;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->clipboard) {
            @$query['Clipboard'] = $request->clipboard;
        }

        if (null !== $request->clipboardGraineds) {
            @$query['ClipboardGraineds'] = $request->clipboardGraineds;
        }

        if (null !== $request->clipboardScope) {
            @$query['ClipboardScope'] = $request->clipboardScope;
        }

        if (null !== $request->colorEnhancement) {
            @$query['ColorEnhancement'] = $request->colorEnhancement;
        }

        if (null !== $request->cpdDriveClipboard) {
            @$query['CpdDriveClipboard'] = $request->cpdDriveClipboard;
        }

        if (null !== $request->cpuDownGradeDuration) {
            @$query['CpuDownGradeDuration'] = $request->cpuDownGradeDuration;
        }

        if (null !== $request->cpuOverload) {
            @$query['CpuOverload'] = $request->cpuOverload;
        }

        if (null !== $request->cpuProcessors) {
            @$query['CpuProcessors'] = $request->cpuProcessors;
        }

        if (null !== $request->cpuProtectedMode) {
            @$query['CpuProtectedMode'] = $request->cpuProtectedMode;
        }

        if (null !== $request->cpuRateLimit) {
            @$query['CpuRateLimit'] = $request->cpuRateLimit;
        }

        if (null !== $request->cpuSampleDuration) {
            @$query['CpuSampleDuration'] = $request->cpuSampleDuration;
        }

        if (null !== $request->cpuSingleRateLimit) {
            @$query['CpuSingleRateLimit'] = $request->cpuSingleRateLimit;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->deviceConnectHint) {
            @$query['DeviceConnectHint'] = $request->deviceConnectHint;
        }

        if (null !== $request->deviceRedirects) {
            @$query['DeviceRedirects'] = $request->deviceRedirects;
        }

        if (null !== $request->deviceRules) {
            @$query['DeviceRules'] = $request->deviceRules;
        }

        if (null !== $request->disconnectKeepSession) {
            @$query['DisconnectKeepSession'] = $request->disconnectKeepSession;
        }

        if (null !== $request->disconnectKeepSessionTime) {
            @$query['DisconnectKeepSessionTime'] = $request->disconnectKeepSessionTime;
        }

        if (null !== $request->diskOverload) {
            @$query['DiskOverload'] = $request->diskOverload;
        }

        if (null !== $request->displayMode) {
            @$query['DisplayMode'] = $request->displayMode;
        }

        if (null !== $request->domainResolveRule) {
            @$query['DomainResolveRule'] = $request->domainResolveRule;
        }

        if (null !== $request->domainResolveRuleType) {
            @$query['DomainResolveRuleType'] = $request->domainResolveRuleType;
        }

        if (null !== $request->enableSessionRateLimiting) {
            @$query['EnableSessionRateLimiting'] = $request->enableSessionRateLimiting;
        }

        if (null !== $request->endUserApplyAdminCoordinate) {
            @$query['EndUserApplyAdminCoordinate'] = $request->endUserApplyAdminCoordinate;
        }

        if (null !== $request->endUserGroupCoordinate) {
            @$query['EndUserGroupCoordinate'] = $request->endUserGroupCoordinate;
        }

        if (null !== $request->externalDrive) {
            @$query['ExternalDrive'] = $request->externalDrive;
        }

        if (null !== $request->fileMigrate) {
            @$query['FileMigrate'] = $request->fileMigrate;
        }

        if (null !== $request->fileTransferAddress) {
            @$query['FileTransferAddress'] = $request->fileTransferAddress;
        }

        if (null !== $request->fileTransferInSize) {
            @$query['FileTransferInSize'] = $request->fileTransferInSize;
        }

        if (null !== $request->fileTransferInUnit) {
            @$query['FileTransferInUnit'] = $request->fileTransferInUnit;
        }

        if (null !== $request->fileTransferOutSize) {
            @$query['FileTransferOutSize'] = $request->fileTransferOutSize;
        }

        if (null !== $request->fileTransferOutUnit) {
            @$query['FileTransferOutUnit'] = $request->fileTransferOutUnit;
        }

        if (null !== $request->fileTransferSizeLimit) {
            @$query['FileTransferSizeLimit'] = $request->fileTransferSizeLimit;
        }

        if (null !== $request->fileTransferSpeed) {
            @$query['FileTransferSpeed'] = $request->fileTransferSpeed;
        }

        if (null !== $request->fileTransferSpeedLocation) {
            @$query['FileTransferSpeedLocation'] = $request->fileTransferSpeedLocation;
        }

        if (null !== $request->folderSync) {
            @$query['FolderSync'] = $request->folderSync;
        }

        if (null !== $request->gpuAcceleration) {
            @$query['GpuAcceleration'] = $request->gpuAcceleration;
        }

        if (null !== $request->hoverConfigMsg) {
            @$query['HoverConfigMsg'] = $request->hoverConfigMsg;
        }

        if (null !== $request->html5FileTransfer) {
            @$query['Html5FileTransfer'] = $request->html5FileTransfer;
        }

        if (null !== $request->internetCommunicationProtocol) {
            @$query['InternetCommunicationProtocol'] = $request->internetCommunicationProtocol;
        }

        if (null !== $request->internetPrinter) {
            @$query['InternetPrinter'] = $request->internetPrinter;
        }

        if (null !== $request->localDrive) {
            @$query['LocalDrive'] = $request->localDrive;
        }

        if (null !== $request->maxReconnectTime) {
            @$query['MaxReconnectTime'] = $request->maxReconnectTime;
        }

        if (null !== $request->mcpService) {
            @$query['McpService'] = $request->mcpService;
        }

        if (null !== $request->memoryDownGradeDuration) {
            @$query['MemoryDownGradeDuration'] = $request->memoryDownGradeDuration;
        }

        if (null !== $request->memoryOverload) {
            @$query['MemoryOverload'] = $request->memoryOverload;
        }

        if (null !== $request->memoryProcessors) {
            @$query['MemoryProcessors'] = $request->memoryProcessors;
        }

        if (null !== $request->memoryProtectedMode) {
            @$query['MemoryProtectedMode'] = $request->memoryProtectedMode;
        }

        if (null !== $request->memoryRateLimit) {
            @$query['MemoryRateLimit'] = $request->memoryRateLimit;
        }

        if (null !== $request->memorySampleDuration) {
            @$query['MemorySampleDuration'] = $request->memorySampleDuration;
        }

        if (null !== $request->memorySingleRateLimit) {
            @$query['MemorySingleRateLimit'] = $request->memorySingleRateLimit;
        }

        if (null !== $request->mobileRestart) {
            @$query['MobileRestart'] = $request->mobileRestart;
        }

        if (null !== $request->mobileSafeMenu) {
            @$query['MobileSafeMenu'] = $request->mobileSafeMenu;
        }

        if (null !== $request->mobileShutdown) {
            @$query['MobileShutdown'] = $request->mobileShutdown;
        }

        if (null !== $request->mobileWuyingKeeper) {
            @$query['MobileWuyingKeeper'] = $request->mobileWuyingKeeper;
        }

        if (null !== $request->mobileWyAssistant) {
            @$query['MobileWyAssistant'] = $request->mobileWyAssistant;
        }

        if (null !== $request->modelLibrary) {
            @$query['ModelLibrary'] = $request->modelLibrary;
        }

        if (null !== $request->multiScreen) {
            @$query['MultiScreen'] = $request->multiScreen;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->netRedirect) {
            @$query['NetRedirect'] = $request->netRedirect;
        }

        if (null !== $request->netRedirectRule) {
            @$query['NetRedirectRule'] = $request->netRedirectRule;
        }

        if (null !== $request->noOperationDisconnect) {
            @$query['NoOperationDisconnect'] = $request->noOperationDisconnect;
        }

        if (null !== $request->noOperationDisconnectTime) {
            @$query['NoOperationDisconnectTime'] = $request->noOperationDisconnectTime;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->portProxy) {
            @$query['PortProxy'] = $request->portProxy;
        }

        if (null !== $request->printerAlert) {
            @$query['PrinterAlert'] = $request->printerAlert;
        }

        if (null !== $request->printerAlertContent) {
            @$query['PrinterAlertContent'] = $request->printerAlertContent;
        }

        if (null !== $request->printerAlertTitle) {
            @$query['PrinterAlertTitle'] = $request->printerAlertTitle;
        }

        if (null !== $request->printerRedirect) {
            @$query['PrinterRedirect'] = $request->printerRedirect;
        }

        if (null !== $request->qualityEnhancement) {
            @$query['QualityEnhancement'] = $request->qualityEnhancement;
        }

        if (null !== $request->recordEventDuration) {
            @$query['RecordEventDuration'] = $request->recordEventDuration;
        }

        if (null !== $request->recordEventFileExts) {
            @$query['RecordEventFileExts'] = $request->recordEventFileExts;
        }

        if (null !== $request->recordEventFilePaths) {
            @$query['RecordEventFilePaths'] = $request->recordEventFilePaths;
        }

        if (null !== $request->recordEventLevels) {
            @$query['RecordEventLevels'] = $request->recordEventLevels;
        }

        if (null !== $request->recordEventRegisters) {
            @$query['RecordEventRegisters'] = $request->recordEventRegisters;
        }

        if (null !== $request->recordEvents) {
            @$query['RecordEvents'] = $request->recordEvents;
        }

        if (null !== $request->recording) {
            @$query['Recording'] = $request->recording;
        }

        if (null !== $request->recordingAudio) {
            @$query['RecordingAudio'] = $request->recordingAudio;
        }

        if (null !== $request->recordingDuration) {
            @$query['RecordingDuration'] = $request->recordingDuration;
        }

        if (null !== $request->recordingEndTime) {
            @$query['RecordingEndTime'] = $request->recordingEndTime;
        }

        if (null !== $request->recordingExpires) {
            @$query['RecordingExpires'] = $request->recordingExpires;
        }

        if (null !== $request->recordingFps) {
            @$query['RecordingFps'] = $request->recordingFps;
        }

        if (null !== $request->recordingStartTime) {
            @$query['RecordingStartTime'] = $request->recordingStartTime;
        }

        if (null !== $request->recordingUserNotify) {
            @$query['RecordingUserNotify'] = $request->recordingUserNotify;
        }

        if (null !== $request->recordingUserNotifyMessage) {
            @$query['RecordingUserNotifyMessage'] = $request->recordingUserNotifyMessage;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->remoteCoordinate) {
            @$query['RemoteCoordinate'] = $request->remoteCoordinate;
        }

        if (null !== $request->resetDesktop) {
            @$query['ResetDesktop'] = $request->resetDesktop;
        }

        if (null !== $request->resolutionDpi) {
            @$query['ResolutionDpi'] = $request->resolutionDpi;
        }

        if (null !== $request->resolutionHeight) {
            @$query['ResolutionHeight'] = $request->resolutionHeight;
        }

        if (null !== $request->resolutionModel) {
            @$query['ResolutionModel'] = $request->resolutionModel;
        }

        if (null !== $request->resolutionWidth) {
            @$query['ResolutionWidth'] = $request->resolutionWidth;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->revokeAccessPolicyRule) {
            @$query['RevokeAccessPolicyRule'] = $request->revokeAccessPolicyRule;
        }

        if (null !== $request->revokeSecurityPolicyRule) {
            @$query['RevokeSecurityPolicyRule'] = $request->revokeSecurityPolicyRule;
        }

        if (null !== $request->safeMenu) {
            @$query['SafeMenu'] = $request->safeMenu;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->scopeValue) {
            @$query['ScopeValue'] = $request->scopeValue;
        }

        if (null !== $request->screenDisplayMode) {
            @$query['ScreenDisplayMode'] = $request->screenDisplayMode;
        }

        if (null !== $request->sessionMaxRateKbps) {
            @$query['SessionMaxRateKbps'] = $request->sessionMaxRateKbps;
        }

        if (null !== $request->smoothEnhancement) {
            @$query['SmoothEnhancement'] = $request->smoothEnhancement;
        }

        if (null !== $request->statusMonitor) {
            @$query['StatusMonitor'] = $request->statusMonitor;
        }

        if (null !== $request->streamingMode) {
            @$query['StreamingMode'] = $request->streamingMode;
        }

        if (null !== $request->targetFps) {
            @$query['TargetFps'] = $request->targetFps;
        }

        if (null !== $request->taskbar) {
            @$query['Taskbar'] = $request->taskbar;
        }

        if (null !== $request->threeScreen) {
            @$query['ThreeScreen'] = $request->threeScreen;
        }

        if (null !== $request->usbRedirect) {
            @$query['UsbRedirect'] = $request->usbRedirect;
        }

        if (null !== $request->usbSupplyRedirectRule) {
            @$query['UsbSupplyRedirectRule'] = $request->usbSupplyRedirectRule;
        }

        if (null !== $request->useTime) {
            @$query['UseTime'] = $request->useTime;
        }

        if (null !== $request->videoEncAvgKbps) {
            @$query['VideoEncAvgKbps'] = $request->videoEncAvgKbps;
        }

        if (null !== $request->videoEncMaxQP) {
            @$query['VideoEncMaxQP'] = $request->videoEncMaxQP;
        }

        if (null !== $request->videoEncMinQP) {
            @$query['VideoEncMinQP'] = $request->videoEncMinQP;
        }

        if (null !== $request->videoEncPeakKbps) {
            @$query['VideoEncPeakKbps'] = $request->videoEncPeakKbps;
        }

        if (null !== $request->videoEncPolicy) {
            @$query['VideoEncPolicy'] = $request->videoEncPolicy;
        }

        if (null !== $request->videoRedirect) {
            @$query['VideoRedirect'] = $request->videoRedirect;
        }

        if (null !== $request->visualQuality) {
            @$query['VisualQuality'] = $request->visualQuality;
        }

        if (null !== $request->watermark) {
            @$query['Watermark'] = $request->watermark;
        }

        if (null !== $request->watermarkAntiCam) {
            @$query['WatermarkAntiCam'] = $request->watermarkAntiCam;
        }

        if (null !== $request->watermarkColor) {
            @$query['WatermarkColor'] = $request->watermarkColor;
        }

        if (null !== $request->watermarkColumnAmount) {
            @$query['WatermarkColumnAmount'] = $request->watermarkColumnAmount;
        }

        if (null !== $request->watermarkCustomText) {
            @$query['WatermarkCustomText'] = $request->watermarkCustomText;
        }

        if (null !== $request->watermarkDegree) {
            @$query['WatermarkDegree'] = $request->watermarkDegree;
        }

        if (null !== $request->watermarkFontSize) {
            @$query['WatermarkFontSize'] = $request->watermarkFontSize;
        }

        if (null !== $request->watermarkFontStyle) {
            @$query['WatermarkFontStyle'] = $request->watermarkFontStyle;
        }

        if (null !== $request->watermarkPower) {
            @$query['WatermarkPower'] = $request->watermarkPower;
        }

        if (null !== $request->watermarkRowAmount) {
            @$query['WatermarkRowAmount'] = $request->watermarkRowAmount;
        }

        if (null !== $request->watermarkSecurity) {
            @$query['WatermarkSecurity'] = $request->watermarkSecurity;
        }

        if (null !== $request->watermarkShadow) {
            @$query['WatermarkShadow'] = $request->watermarkShadow;
        }

        if (null !== $request->watermarkTransparencyValue) {
            @$query['WatermarkTransparencyValue'] = $request->watermarkTransparencyValue;
        }

        if (null !== $request->watermarkType) {
            @$query['WatermarkType'] = $request->watermarkType;
        }

        if (null !== $request->wuyingKeeper) {
            @$query['WuyingKeeper'] = $request->wuyingKeeper;
        }

        if (null !== $request->wyAssistant) {
            @$query['WyAssistant'] = $request->wyAssistant;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCenterPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCenterPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration of a regionless policy.
     *
     * @param request - ModifyCenterPolicyRequest
     *
     * @returns ModifyCenterPolicyResponse
     *
     * @param ModifyCenterPolicyRequest $request
     *
     * @return ModifyCenterPolicyResponse
     */
    public function modifyCenterPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCenterPolicyWithOptions($request, $runtime);
    }

    /**
     * Modifies team spaces.
     *
     * @param request - ModifyCloudDriveGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCloudDriveGroupsResponse
     *
     * @param ModifyCloudDriveGroupsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyCloudDriveGroupsResponse
     */
    public function modifyCloudDriveGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->totalSize) {
            @$query['TotalSize'] = $request->totalSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCloudDriveGroups',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCloudDriveGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies team spaces.
     *
     * @param request - ModifyCloudDriveGroupsRequest
     *
     * @returns ModifyCloudDriveGroupsResponse
     *
     * @param ModifyCloudDriveGroupsRequest $request
     *
     * @return ModifyCloudDriveGroupsResponse
     */
    public function modifyCloudDriveGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCloudDriveGroupsWithOptions($request, $runtime);
    }

    /**
     * Modifies the file transfer permissions between the enterprise cloud disk and on-premises devices for specific users. By default, all users can upload files from on-premises devices to the enterprise cloud disk but cannot download files from the enterprise cloud disk to on-premises devices. You can call this operation to add users who are exempt from the default policy.
     *
     * @remarks
     * When you access the cloud disk from a cloud computer, file uploads and downloads between them are always allowed because both are in a secure environment. However, if the visibility of the cloud disk on the Wuying terminal is enabled, terminal users can directly access the cloud disk through the Wuying terminal interface.
     * To prevent terminal users from transferring sensitive data from the cloud computer to on-premises devices through the cloud disk, the default policy allows users to upload files from on-premises devices to the enterprise cloud disk and prohibits downloading files from the enterprise cloud disk to on-premises devices. This default policy applies to all users of the cloud disk, and you do not need to configure its effective scope.
     * If necessary, you can call this operation to control the file transfer permissions between the cloud disk and on-premises devices for specific users. The users added by using this operation are exempt from the default policy.
     *
     * @param request - ModifyCloudDrivePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCloudDrivePermissionResponse
     *
     * @param ModifyCloudDrivePermissionRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyCloudDrivePermissionResponse
     */
    public function modifyCloudDrivePermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->downloadEndUserIds) {
            @$query['DownloadEndUserIds'] = $request->downloadEndUserIds;
        }

        if (null !== $request->downloadUploadEndUserIds) {
            @$query['DownloadUploadEndUserIds'] = $request->downloadUploadEndUserIds;
        }

        if (null !== $request->noDownloadNoUploadEndUserIds) {
            @$query['NoDownloadNoUploadEndUserIds'] = $request->noDownloadNoUploadEndUserIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCloudDrivePermission',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCloudDrivePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the file transfer permissions between the enterprise cloud disk and on-premises devices for specific users. By default, all users can upload files from on-premises devices to the enterprise cloud disk but cannot download files from the enterprise cloud disk to on-premises devices. You can call this operation to add users who are exempt from the default policy.
     *
     * @remarks
     * When you access the cloud disk from a cloud computer, file uploads and downloads between them are always allowed because both are in a secure environment. However, if the visibility of the cloud disk on the Wuying terminal is enabled, terminal users can directly access the cloud disk through the Wuying terminal interface.
     * To prevent terminal users from transferring sensitive data from the cloud computer to on-premises devices through the cloud disk, the default policy allows users to upload files from on-premises devices to the enterprise cloud disk and prohibits downloading files from the enterprise cloud disk to on-premises devices. This default policy applies to all users of the cloud disk, and you do not need to configure its effective scope.
     * If necessary, you can call this operation to control the file transfer permissions between the cloud disk and on-premises devices for specific users. The users added by using this operation are exempt from the default policy.
     *
     * @param request - ModifyCloudDrivePermissionRequest
     *
     * @returns ModifyCloudDrivePermissionResponse
     *
     * @param ModifyCloudDrivePermissionRequest $request
     *
     * @return ModifyCloudDrivePermissionResponse
     */
    public function modifyCloudDrivePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCloudDrivePermissionWithOptions($request, $runtime);
    }

    /**
     * Modifies the editable properties of a Wuying cloud disk.
     *
     * @param request - ModifyCloudDriveServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCloudDriveServiceResponse
     *
     * @param ModifyCloudDriveServiceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyCloudDriveServiceResponse
     */
    public function modifyCloudDriveServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowClientDisplay) {
            @$query['AllowClientDisplay'] = $request->allowClientDisplay;
        }

        if (null !== $request->autoCreateUserEnable) {
            @$query['AutoCreateUserEnable'] = $request->autoCreateUserEnable;
        }

        if (null !== $request->autoCreateUserMaxSize) {
            @$query['AutoCreateUserMaxSize'] = $request->autoCreateUserMaxSize;
        }

        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->cdsName) {
            @$query['CdsName'] = $request->cdsName;
        }

        if (null !== $request->maxSize) {
            @$query['MaxSize'] = $request->maxSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCloudDriveService',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCloudDriveServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the editable properties of a Wuying cloud disk.
     *
     * @param request - ModifyCloudDriveServiceRequest
     *
     * @returns ModifyCloudDriveServiceResponse
     *
     * @param ModifyCloudDriveServiceRequest $request
     *
     * @return ModifyCloudDriveServiceResponse
     */
    public function modifyCloudDriveService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCloudDriveServiceWithOptions($request, $runtime);
    }

    /**
     * Modify basic properties of a user\\"s personal disk, such as the status and storage capacity limit.
     *
     * @param request - ModifyCloudDriveUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCloudDriveUsersResponse
     *
     * @param ModifyCloudDriveUsersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyCloudDriveUsersResponse
     */
    public function modifyCloudDriveUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->userMaxSize) {
            @$query['UserMaxSize'] = $request->userMaxSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCloudDriveUsers',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCloudDriveUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modify basic properties of a user\\"s personal disk, such as the status and storage capacity limit.
     *
     * @param request - ModifyCloudDriveUsersRequest
     *
     * @returns ModifyCloudDriveUsersResponse
     *
     * @param ModifyCloudDriveUsersRequest $request
     *
     * @return ModifyCloudDriveUsersResponse
     */
    public function modifyCloudDriveUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCloudDriveUsersWithOptions($request, $runtime);
    }

    /**
     * Modifies the basic information of a configuration group, including the name and description.
     *
     * @param request - ModifyConfigGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyConfigGroupResponse
     *
     * @param ModifyConfigGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyConfigGroupResponse
     */
    public function modifyConfigGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyConfigGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyConfigGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic information of a configuration group, including the name and description.
     *
     * @param request - ModifyConfigGroupRequest
     *
     * @returns ModifyConfigGroupResponse
     *
     * @param ModifyConfigGroupRequest $request
     *
     * @return ModifyConfigGroupResponse
     */
    public function modifyConfigGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyConfigGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the layouts of cloud computer list headers, such as the required fields and the display and hide settings.
     *
     * @param request - ModifyCustomizedListHeadersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCustomizedListHeadersResponse
     *
     * @param ModifyCustomizedListHeadersRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyCustomizedListHeadersResponse
     */
    public function modifyCustomizedListHeadersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->headers) {
            @$query['Headers'] = $request->headers;
        }

        if (null !== $request->listType) {
            @$query['ListType'] = $request->listType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCustomizedListHeaders',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCustomizedListHeadersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the layouts of cloud computer list headers, such as the required fields and the display and hide settings.
     *
     * @param request - ModifyCustomizedListHeadersRequest
     *
     * @returns ModifyCustomizedListHeadersResponse
     *
     * @param ModifyCustomizedListHeadersRequest $request
     *
     * @return ModifyCustomizedListHeadersResponse
     */
    public function modifyCustomizedListHeaders($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCustomizedListHeadersWithOptions($request, $runtime);
    }

    /**
     * Changes the billing method of a cloud desktop to subscription or pay-as-you-go.
     *
     * @remarks
     * - Before you call this operation, make sure that you fully understand the billing methods of cloud desktops. For more information, see [Billing overview](https://help.aliyun.com/document_detail/188395.html).
     * - When you call this operation, make sure that the target cloud desktop is in the Running or Stopped state and has no overdue payments.
     * - After the order is paid, the system starts to change the billing method of the cloud desktop. During the change, the cloud desktop is in the Upgrade/Downgrade state and does not support other operations, such as starting, stopping, or changing configurations.
     * <props="china">When you change the billing method from subscription to pay-as-you-go, a refund quota limit applies. For more information, see [Change the billing method from subscription to pay-as-you-go](https://help.aliyun.com/document_detail/439964.html).
     *
     * @param request - ModifyDesktopChargeTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopChargeTypeResponse
     *
     * @param ModifyDesktopChargeTypeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyDesktopChargeTypeResponse
     */
    public function modifyDesktopChargeTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->useDuration) {
            @$query['UseDuration'] = $request->useDuration;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopChargeType',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopChargeTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the billing method of a cloud desktop to subscription or pay-as-you-go.
     *
     * @remarks
     * - Before you call this operation, make sure that you fully understand the billing methods of cloud desktops. For more information, see [Billing overview](https://help.aliyun.com/document_detail/188395.html).
     * - When you call this operation, make sure that the target cloud desktop is in the Running or Stopped state and has no overdue payments.
     * - After the order is paid, the system starts to change the billing method of the cloud desktop. During the change, the cloud desktop is in the Upgrade/Downgrade state and does not support other operations, such as starting, stopping, or changing configurations.
     * <props="china">When you change the billing method from subscription to pay-as-you-go, a refund quota limit applies. For more information, see [Change the billing method from subscription to pay-as-you-go](https://help.aliyun.com/document_detail/439964.html).
     *
     * @param request - ModifyDesktopChargeTypeRequest
     *
     * @returns ModifyDesktopChargeTypeResponse
     *
     * @param ModifyDesktopChargeTypeRequest $request
     *
     * @return ModifyDesktopChargeTypeResponse
     */
    public function modifyDesktopChargeType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopChargeTypeWithOptions($request, $runtime);
    }

    /**
     * Modifies a shared cloud desktop.
     *
     * @remarks
     * After a shared cloud desktop is created, the system performs automatic creation of a corresponding number of cloud desktops within the shared cloud desktop based on the shared cloud desktop scaling policy Settings and the end-user connection status. These cloud desktops share the same cloud desktop template and security policy. You can modify the configurations of the shared cloud desktop as needed in different scenarios, such as the name, cloud desktop template, and associated policies.
     *
     * @param request - ModifyDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopGroupResponse
     *
     * @param ModifyDesktopGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyDesktopGroupResponse
     */
    public function modifyDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowAutoSetup) {
            @$query['AllowAutoSetup'] = $request->allowAutoSetup;
        }

        if (null !== $request->allowBufferCount) {
            @$query['AllowBufferCount'] = $request->allowBufferCount;
        }

        if (null !== $request->bindAmount) {
            @$query['BindAmount'] = $request->bindAmount;
        }

        if (null !== $request->buyDesktopsCount) {
            @$query['BuyDesktopsCount'] = $request->buyDesktopsCount;
        }

        if (null !== $request->classify) {
            @$query['Classify'] = $request->classify;
        }

        if (null !== $request->comments) {
            @$query['Comments'] = $request->comments;
        }

        if (null !== $request->connectDuration) {
            @$query['ConnectDuration'] = $request->connectDuration;
        }

        if (null !== $request->deleteDuration) {
            @$query['DeleteDuration'] = $request->deleteDuration;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopGroupName) {
            @$query['DesktopGroupName'] = $request->desktopGroupName;
        }

        if (null !== $request->disableSessionConfig) {
            @$query['DisableSessionConfig'] = $request->disableSessionConfig;
        }

        if (null !== $request->fileSystemId) {
            @$query['FileSystemId'] = $request->fileSystemId;
        }

        if (null !== $request->idleDisconnectDuration) {
            @$query['IdleDisconnectDuration'] = $request->idleDisconnectDuration;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->keepDuration) {
            @$query['KeepDuration'] = $request->keepDuration;
        }

        if (null !== $request->loadPolicy) {
            @$query['LoadPolicy'] = $request->loadPolicy;
        }

        if (null !== $request->maxDesktopsCount) {
            @$query['MaxDesktopsCount'] = $request->maxDesktopsCount;
        }

        if (null !== $request->minDesktopsCount) {
            @$query['MinDesktopsCount'] = $request->minDesktopsCount;
        }

        if (null !== $request->ownBundleId) {
            @$query['OwnBundleId'] = $request->ownBundleId;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->policyGroupIds) {
            @$query['PolicyGroupIds'] = $request->policyGroupIds;
        }

        if (null !== $request->profileFollowSwitch) {
            @$query['ProfileFollowSwitch'] = $request->profileFollowSwitch;
        }

        if (null !== $request->ratioThreshold) {
            @$query['RatioThreshold'] = $request->ratioThreshold;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resetType) {
            @$query['ResetType'] = $request->resetType;
        }

        if (null !== $request->scaleStrategyId) {
            @$query['ScaleStrategyId'] = $request->scaleStrategyId;
        }

        if (null !== $request->stopDuration) {
            @$query['StopDuration'] = $request->stopDuration;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a shared cloud desktop.
     *
     * @remarks
     * After a shared cloud desktop is created, the system performs automatic creation of a corresponding number of cloud desktops within the shared cloud desktop based on the shared cloud desktop scaling policy Settings and the end-user connection status. These cloud desktops share the same cloud desktop template and security policy. You can modify the configurations of the shared cloud desktop as needed in different scenarios, such as the name, cloud desktop template, and associated policies.
     *
     * @param request - ModifyDesktopGroupRequest
     *
     * @returns ModifyDesktopGroupResponse
     *
     * @param ModifyDesktopGroupRequest $request
     *
     * @return ModifyDesktopGroupResponse
     */
    public function modifyDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the hostname of a Windows cloud desktop in an AD office network.
     *
     * @remarks
     * Only the hostname of a Windows cloud desktop in an AD office network can be modified. After the hostname is modified, the cloud desktop is rebuilt.
     *
     * @param request - ModifyDesktopHostNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopHostNameResponse
     *
     * @param ModifyDesktopHostNameRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyDesktopHostNameResponse
     */
    public function modifyDesktopHostNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->newHostName) {
            @$query['NewHostName'] = $request->newHostName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopHostName',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopHostNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the hostname of a Windows cloud desktop in an AD office network.
     *
     * @remarks
     * Only the hostname of a Windows cloud desktop in an AD office network can be modified. After the hostname is modified, the cloud desktop is rebuilt.
     *
     * @param request - ModifyDesktopHostNameRequest
     *
     * @returns ModifyDesktopHostNameResponse
     *
     * @param ModifyDesktopHostNameRequest $request
     *
     * @return ModifyDesktopHostNameResponse
     */
    public function modifyDesktopHostName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopHostNameWithOptions($request, $runtime);
    }

    /**
     * Renames a specified cloud computer to a new name.
     *
     * @param request - ModifyDesktopNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopNameResponse
     *
     * @param ModifyDesktopNameRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyDesktopNameResponse
     */
    public function modifyDesktopNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->newDesktopName) {
            @$query['NewDesktopName'] = $request->newDesktopName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userAssignMode) {
            @$query['UserAssignMode'] = $request->userAssignMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopName',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renames a specified cloud computer to a new name.
     *
     * @param request - ModifyDesktopNameRequest
     *
     * @returns ModifyDesktopNameResponse
     *
     * @param ModifyDesktopNameRequest $request
     *
     * @return ModifyDesktopNameResponse
     */
    public function modifyDesktopName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopNameWithOptions($request, $runtime);
    }

    /**
     * 修改桌面超卖组.
     *
     * @param request - ModifyDesktopOversoldGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopOversoldGroupResponse
     *
     * @param ModifyDesktopOversoldGroupRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyDesktopOversoldGroupResponse
     */
    public function modifyDesktopOversoldGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->concurrenceCount) {
            @$query['ConcurrenceCount'] = $request->concurrenceCount;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->idleDisconnectDuration) {
            @$query['IdleDisconnectDuration'] = $request->idleDisconnectDuration;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->keepDuration) {
            @$query['KeepDuration'] = $request->keepDuration;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->oversoldUserCount) {
            @$query['OversoldUserCount'] = $request->oversoldUserCount;
        }

        if (null !== $request->oversoldWarn) {
            @$query['OversoldWarn'] = $request->oversoldWarn;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->stopDuration) {
            @$query['StopDuration'] = $request->stopDuration;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopOversoldGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopOversoldGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 修改桌面超卖组.
     *
     * @param request - ModifyDesktopOversoldGroupRequest
     *
     * @returns ModifyDesktopOversoldGroupResponse
     *
     * @param ModifyDesktopOversoldGroupRequest $request
     *
     * @return ModifyDesktopOversoldGroupResponse
     */
    public function modifyDesktopOversoldGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopOversoldGroupWithOptions($request, $runtime);
    }

    /**
     * 修改桌面超卖组售卖数据.
     *
     * @param request - ModifyDesktopOversoldGroupSaleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopOversoldGroupSaleResponse
     *
     * @param ModifyDesktopOversoldGroupSaleRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ModifyDesktopOversoldGroupSaleResponse
     */
    public function modifyDesktopOversoldGroupSaleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->concurrenceCount) {
            @$query['ConcurrenceCount'] = $request->concurrenceCount;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->oversoldUserCount) {
            @$query['OversoldUserCount'] = $request->oversoldUserCount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopOversoldGroupSale',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopOversoldGroupSaleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 修改桌面超卖组售卖数据.
     *
     * @param request - ModifyDesktopOversoldGroupSaleRequest
     *
     * @returns ModifyDesktopOversoldGroupSaleResponse
     *
     * @param ModifyDesktopOversoldGroupSaleRequest $request
     *
     * @return ModifyDesktopOversoldGroupSaleResponse
     */
    public function modifyDesktopOversoldGroupSale($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopOversoldGroupSaleWithOptions($request, $runtime);
    }

    /**
     * 修改桌面超卖用户组.
     *
     * @param request - ModifyDesktopOversoldUserGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopOversoldUserGroupResponse
     *
     * @param ModifyDesktopOversoldUserGroupRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ModifyDesktopOversoldUserGroupResponse
     */
    public function modifyDesktopOversoldUserGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->userGroupId) {
            @$query['UserGroupId'] = $request->userGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopOversoldUserGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopOversoldUserGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 修改桌面超卖用户组.
     *
     * @param request - ModifyDesktopOversoldUserGroupRequest
     *
     * @returns ModifyDesktopOversoldUserGroupResponse
     *
     * @param ModifyDesktopOversoldUserGroupRequest $request
     *
     * @return ModifyDesktopOversoldUserGroupResponse
     */
    public function modifyDesktopOversoldUserGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopOversoldUserGroupWithOptions($request, $runtime);
    }

    /**
     * Changes the instance type of a cloud computer and expands the system cloud disk and data cloud disk of the cloud computer.
     *
     * @remarks
     * Changing the configurations of a cloud computer includes changing the instance type of the cloud computer and scaling up the disks of the cloud computer.
     * *   Before you change the configurations of a cloud computer, you must understand the instance types and disk sizes supported by cloud computers. For more information, see [Cloud computer types](https://help.aliyun.com/document_detail/188609.html). You can call the [DescribeDesktopTypes](https://help.aliyun.com/document_detail/188882.html) operation to query the instance types supported by cloud computers.
     * *   You must change at least one of the following configurations: instance type, system disk size, and data disk size of the cloud computer. You must specify at least one of the following parameters: `DesktopType`, `RootDiskSizeGib`, and `UserDiskSizeGib`. Take note of the following items:
     *     *   The instance type of a cloud computer includes the configurations of vCPUs, memory, and GPUs. You can only change an instance type to another. You cannot change only one of the configurations.
     *     *   You cannot change a cloud computer between the General Office type and the non-General Office type. You cannot yet change a cloud computer between the Graphics type and the non-Graphics type.
     *     *   The system disk and data disks of a cloud computer can only be scaled up and cannot be scaled down.
     *     *   If the billing method of the cloud computer is subscription, the system calculates the price difference based on the configuration difference between the original cloud computer and the new cloud computer. You must make up for the price difference or receive a refund for the price difference.
     *     *   We recommend that you do not change the configurations of a cloud computer twice within 5 minutes.
     *     *   When you change the configurations of a cloud computer, the cloud computer must be in the Stopped state.
     * *   After you change the configurations of a cloud computer, the personal data on the cloud computer is not affected.
     *
     * @param request - ModifyDesktopSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopSpecResponse
     *
     * @param ModifyDesktopSpecRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyDesktopSpecResponse
     */
    public function modifyDesktopSpecWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopType) {
            @$query['DesktopType'] = $request->desktopType;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->resourceSpecs) {
            @$query['ResourceSpecs'] = $request->resourceSpecs;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->rootDiskSizeGib) {
            @$query['RootDiskSizeGib'] = $request->rootDiskSizeGib;
        }

        if (null !== $request->userDiskPerformanceLevel) {
            @$query['UserDiskPerformanceLevel'] = $request->userDiskPerformanceLevel;
        }

        if (null !== $request->userDiskSizeGib) {
            @$query['UserDiskSizeGib'] = $request->userDiskSizeGib;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopSpec',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the instance type of a cloud computer and expands the system cloud disk and data cloud disk of the cloud computer.
     *
     * @remarks
     * Changing the configurations of a cloud computer includes changing the instance type of the cloud computer and scaling up the disks of the cloud computer.
     * *   Before you change the configurations of a cloud computer, you must understand the instance types and disk sizes supported by cloud computers. For more information, see [Cloud computer types](https://help.aliyun.com/document_detail/188609.html). You can call the [DescribeDesktopTypes](https://help.aliyun.com/document_detail/188882.html) operation to query the instance types supported by cloud computers.
     * *   You must change at least one of the following configurations: instance type, system disk size, and data disk size of the cloud computer. You must specify at least one of the following parameters: `DesktopType`, `RootDiskSizeGib`, and `UserDiskSizeGib`. Take note of the following items:
     *     *   The instance type of a cloud computer includes the configurations of vCPUs, memory, and GPUs. You can only change an instance type to another. You cannot change only one of the configurations.
     *     *   You cannot change a cloud computer between the General Office type and the non-General Office type. You cannot yet change a cloud computer between the Graphics type and the non-Graphics type.
     *     *   The system disk and data disks of a cloud computer can only be scaled up and cannot be scaled down.
     *     *   If the billing method of the cloud computer is subscription, the system calculates the price difference based on the configuration difference between the original cloud computer and the new cloud computer. You must make up for the price difference or receive a refund for the price difference.
     *     *   We recommend that you do not change the configurations of a cloud computer twice within 5 minutes.
     *     *   When you change the configurations of a cloud computer, the cloud computer must be in the Stopped state.
     * *   After you change the configurations of a cloud computer, the personal data on the cloud computer is not affected.
     *
     * @param request - ModifyDesktopSpecRequest
     *
     * @returns ModifyDesktopSpecResponse
     *
     * @param ModifyDesktopSpecRequest $request
     *
     * @return ModifyDesktopSpecResponse
     */
    public function modifyDesktopSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopSpecWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies scheduled tasks on cloud computers, such as starting, stopping, restarting, and resetting cloud computers on schedule.
     *
     * @param request - ModifyDesktopTimerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopTimerResponse
     *
     * @param ModifyDesktopTimerRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyDesktopTimerResponse
     */
    public function modifyDesktopTimerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopTimers) {
            @$query['DesktopTimers'] = $request->desktopTimers;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->useDesktopTimers) {
            @$query['UseDesktopTimers'] = $request->useDesktopTimers;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopTimer',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies scheduled tasks on cloud computers, such as starting, stopping, restarting, and resetting cloud computers on schedule.
     *
     * @param request - ModifyDesktopTimerRequest
     *
     * @returns ModifyDesktopTimerResponse
     *
     * @param ModifyDesktopTimerRequest $request
     *
     * @return ModifyDesktopTimerResponse
     */
    public function modifyDesktopTimer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopTimerWithOptions($request, $runtime);
    }

    /**
     * Changes an existing cloud computer policy for cloud computers.
     *
     * @remarks
     * The cloud computers for which you want to change their policies must be in the Running state.
     *
     * @param request - ModifyDesktopsPolicyGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDesktopsPolicyGroupResponse
     *
     * @param ModifyDesktopsPolicyGroupRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyDesktopsPolicyGroupResponse
     */
    public function modifyDesktopsPolicyGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->policyGroupIds) {
            @$query['PolicyGroupIds'] = $request->policyGroupIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDesktopsPolicyGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDesktopsPolicyGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes an existing cloud computer policy for cloud computers.
     *
     * @remarks
     * The cloud computers for which you want to change their policies must be in the Running state.
     *
     * @param request - ModifyDesktopsPolicyGroupRequest
     *
     * @returns ModifyDesktopsPolicyGroupResponse
     *
     * @param ModifyDesktopsPolicyGroupRequest $request
     *
     * @return ModifyDesktopsPolicyGroupResponse
     */
    public function modifyDesktopsPolicyGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDesktopsPolicyGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the performance level of the system cloud disk or data cloud disk for a cloud desktop.
     *
     * @remarks
     * When you create a cloud desktop, you can select specifications by creating a custom template. Enterprise Graphics or High-frequency Office cloud desktops use standard SSDs by default and support settings for disk capacity and performance level (PL). You can change the performance level of the system cloud disk or data cloud disk as needed.
     * > Only Enterprise Graphics and High-frequency Office cloud desktops support changing the disk performance level.
     *
     * @param request - ModifyDiskSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDiskSpecResponse
     *
     * @param ModifyDiskSpecRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyDiskSpecResponse
     */
    public function modifyDiskSpecWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->rootDiskPerformanceLevel) {
            @$query['RootDiskPerformanceLevel'] = $request->rootDiskPerformanceLevel;
        }

        if (null !== $request->userDiskPerformanceLevel) {
            @$query['UserDiskPerformanceLevel'] = $request->userDiskPerformanceLevel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDiskSpec',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDiskSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the performance level of the system cloud disk or data cloud disk for a cloud desktop.
     *
     * @remarks
     * When you create a cloud desktop, you can select specifications by creating a custom template. Enterprise Graphics or High-frequency Office cloud desktops use standard SSDs by default and support settings for disk capacity and performance level (PL). You can change the performance level of the system cloud disk or data cloud disk as needed.
     * > Only Enterprise Graphics and High-frequency Office cloud desktops support changing the disk performance level.
     *
     * @param request - ModifyDiskSpecRequest
     *
     * @returns ModifyDiskSpecResponse
     *
     * @param ModifyDiskSpecRequest $request
     *
     * @return ModifyDiskSpecResponse
     */
    public function modifyDiskSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDiskSpecWithOptions($request, $runtime);
    }

    /**
     * Assigns a cloud computer to end users and removes all original end users of the cloud computer.
     *
     * @remarks
     *   The cloud computer must be in the Running state.
     * *   After you call this operation, the assignment result is immediately returned. You can call the [DescribeDesktops](https://help.aliyun.com/document_detail/436815.html) operation to query the assignment of the cloud computer. The value of the `ManagementFlags` response parameter indicates the assignment of the cloud computer. A value of `ASSIGNING` indicates that the cloud computer is being assigned, and other values indicate that the cloud computer is assigned.
     * *   We recommend that you check the assignment every 2 to 5 seconds and perform the checks within 50 seconds. Typically, 1 to 5 seconds are required to complete the assignment.
     *
     * @param request - ModifyEntitlementRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyEntitlementResponse
     *
     * @param ModifyEntitlementRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyEntitlementResponse
     */
    public function modifyEntitlementWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyEntitlement',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyEntitlementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Assigns a cloud computer to end users and removes all original end users of the cloud computer.
     *
     * @remarks
     *   The cloud computer must be in the Running state.
     * *   After you call this operation, the assignment result is immediately returned. You can call the [DescribeDesktops](https://help.aliyun.com/document_detail/436815.html) operation to query the assignment of the cloud computer. The value of the `ManagementFlags` response parameter indicates the assignment of the cloud computer. A value of `ASSIGNING` indicates that the cloud computer is being assigned, and other values indicate that the cloud computer is assigned.
     * *   We recommend that you check the assignment every 2 to 5 seconds and perform the checks within 50 seconds. Typically, 1 to 5 seconds are required to complete the assignment.
     *
     * @param request - ModifyEntitlementRequest
     *
     * @returns ModifyEntitlementResponse
     *
     * @param ModifyEntitlementRequest $request
     *
     * @return ModifyEntitlementResponse
     */
    public function modifyEntitlement($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyEntitlementWithOptions($request, $runtime);
    }

    /**
     * Modifies the attributes of an image, including the name and description of the image.
     *
     * @remarks
     * You can call this operation to modify the attributes of only custom images that are in the Available state.
     *
     * @param request - ModifyImageAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyImageAttributeResponse
     *
     * @param ModifyImageAttributeRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifyImageAttributeResponse
     */
    public function modifyImageAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyImageAttribute',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyImageAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of an image, including the name and description of the image.
     *
     * @remarks
     * You can call this operation to modify the attributes of only custom images that are in the Available state.
     *
     * @param request - ModifyImageAttributeRequest
     *
     * @returns ModifyImageAttributeResponse
     *
     * @param ModifyImageAttributeRequest $request
     *
     * @return ModifyImageAttributeResponse
     */
    public function modifyImageAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyImageAttributeWithOptions($request, $runtime);
    }

    /**
     * Shares an image with other Alibaba Cloud accounts, or unshares an image from the recipient Alibaba Cloud accounts.
     *
     * @remarks
     * ### [](#)Security of shared images
     * Elastic Desktop Service cannot guarantee the integrity and security of shared images. When you use a shared image, you must make sure that the image comes from a trusted sharer or account, and you are legally responsible for using the shared image.
     * ### [](#)Quota and billing
     * *   A shared image does not count against the image quotas of principals to which the image is shared.
     * *   After a principal uses a shared image to create a cloud computer, the sharer is not charged for the shared image.
     * *   You are not charged for shared images.
     * ### [](#)Supported sharing behaviors
     * *   You can share custom images with other Alibaba Cloud accounts.
     * *   You can share custom images between accounts in the China site (aliyun.com) and the international site (alibabacloud.com).
     * ### [](#)Unsupported sharing behaviors
     * *   You cannot share images that are shared by other Alibaba Cloud accounts.
     * *   You cannot share encrypted images.
     * *   You cannot share images across regions. If you want to share an image across regions, you must copy the image to the destination region and then share the image. For more information, see [CopyImage](https://help.aliyun.com/document_detail/436978.html).
     *
     * @param request - ModifyImagePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyImagePermissionResponse
     *
     * @param ModifyImagePermissionRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyImagePermissionResponse
     */
    public function modifyImagePermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addAccount) {
            @$query['AddAccount'] = $request->addAccount;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->removeAccount) {
            @$query['RemoveAccount'] = $request->removeAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyImagePermission',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyImagePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Shares an image with other Alibaba Cloud accounts, or unshares an image from the recipient Alibaba Cloud accounts.
     *
     * @remarks
     * ### [](#)Security of shared images
     * Elastic Desktop Service cannot guarantee the integrity and security of shared images. When you use a shared image, you must make sure that the image comes from a trusted sharer or account, and you are legally responsible for using the shared image.
     * ### [](#)Quota and billing
     * *   A shared image does not count against the image quotas of principals to which the image is shared.
     * *   After a principal uses a shared image to create a cloud computer, the sharer is not charged for the shared image.
     * *   You are not charged for shared images.
     * ### [](#)Supported sharing behaviors
     * *   You can share custom images with other Alibaba Cloud accounts.
     * *   You can share custom images between accounts in the China site (aliyun.com) and the international site (alibabacloud.com).
     * ### [](#)Unsupported sharing behaviors
     * *   You cannot share images that are shared by other Alibaba Cloud accounts.
     * *   You cannot share encrypted images.
     * *   You cannot share images across regions. If you want to share an image across regions, you must copy the image to the destination region and then share the image. For more information, see [CopyImage](https://help.aliyun.com/document_detail/436978.html).
     *
     * @param request - ModifyImagePermissionRequest
     *
     * @returns ModifyImagePermissionResponse
     *
     * @param ModifyImagePermissionRequest $request
     *
     * @return ModifyImagePermissionResponse
     */
    public function modifyImagePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyImagePermissionWithOptions($request, $runtime);
    }

    /**
     * Modifies the mount target of a NAS file system.
     *
     * @remarks
     * When a NAS file system is created, the system automatically generates a mount target. By default, the mount target does not need to be modified. If the mount target is accidentally deleted, you need to specify a new mount target for the NAS file system of the workspace. You can call [CreateMountTarget](https://help.aliyun.com/document_detail/62621.html) to create a mount target.
     *
     * @param request - ModifyNASDefaultMountTargetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNASDefaultMountTargetResponse
     *
     * @param ModifyNASDefaultMountTargetRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyNASDefaultMountTargetResponse
     */
    public function modifyNASDefaultMountTargetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileSystemId) {
            @$query['FileSystemId'] = $request->fileSystemId;
        }

        if (null !== $request->mountTargetDomain) {
            @$query['MountTargetDomain'] = $request->mountTargetDomain;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNASDefaultMountTarget',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNASDefaultMountTargetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the mount target of a NAS file system.
     *
     * @remarks
     * When a NAS file system is created, the system automatically generates a mount target. By default, the mount target does not need to be modified. If the mount target is accidentally deleted, you need to specify a new mount target for the NAS file system of the workspace. You can call [CreateMountTarget](https://help.aliyun.com/document_detail/62621.html) to create a mount target.
     *
     * @param request - ModifyNASDefaultMountTargetRequest
     *
     * @returns ModifyNASDefaultMountTargetResponse
     *
     * @param ModifyNASDefaultMountTargetRequest $request
     *
     * @return ModifyNASDefaultMountTargetResponse
     */
    public function modifyNASDefaultMountTarget($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNASDefaultMountTargetWithOptions($request, $runtime);
    }

    /**
     * Modifies the bandwidth of an Internet access package (to be deprecated).
     *
     * @param request - ModifyNetworkPackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNetworkPackageResponse
     *
     * @param ModifyNetworkPackageRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifyNetworkPackageResponse
     */
    public function modifyNetworkPackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNetworkPackage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNetworkPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the bandwidth of an Internet access package (to be deprecated).
     *
     * @param request - ModifyNetworkPackageRequest
     *
     * @returns ModifyNetworkPackageResponse
     *
     * @param ModifyNetworkPackageRequest $request
     *
     * @return ModifyNetworkPackageResponse
     */
    public function modifyNetworkPackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNetworkPackageWithOptions($request, $runtime);
    }

    /**
     * Modifies the bandwidth of a premium Internet bandwidth plan.
     *
     * @param request - ModifyNetworkPackageBandwidthRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNetworkPackageBandwidthResponse
     *
     * @param ModifyNetworkPackageBandwidthRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ModifyNetworkPackageBandwidthResponse
     */
    public function modifyNetworkPackageBandwidthWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNetworkPackageBandwidth',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNetworkPackageBandwidthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the bandwidth of a premium Internet bandwidth plan.
     *
     * @param request - ModifyNetworkPackageBandwidthRequest
     *
     * @returns ModifyNetworkPackageBandwidthResponse
     *
     * @param ModifyNetworkPackageBandwidthRequest $request
     *
     * @return ModifyNetworkPackageBandwidthResponse
     */
    public function modifyNetworkPackageBandwidth($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNetworkPackageBandwidthWithOptions($request, $runtime);
    }

    /**
     * Restores or disables a premium bandwidth plan.
     *
     * @remarks
     * If you want to temporarily disable the Internet access of your cloud computer after the Internet access is enabled for your cloud computer, you can disable the premium bandwidth plan and restore it as needed.
     *
     * @param request - ModifyNetworkPackageEnabledRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNetworkPackageEnabledResponse
     *
     * @param ModifyNetworkPackageEnabledRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyNetworkPackageEnabledResponse
     */
    public function modifyNetworkPackageEnabledWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNetworkPackageEnabled',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNetworkPackageEnabledResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restores or disables a premium bandwidth plan.
     *
     * @remarks
     * If you want to temporarily disable the Internet access of your cloud computer after the Internet access is enabled for your cloud computer, you can disable the premium bandwidth plan and restore it as needed.
     *
     * @param request - ModifyNetworkPackageEnabledRequest
     *
     * @returns ModifyNetworkPackageEnabledResponse
     *
     * @param ModifyNetworkPackageEnabledRequest $request
     *
     * @return ModifyNetworkPackageEnabledResponse
     */
    public function modifyNetworkPackageEnabled($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNetworkPackageEnabledWithOptions($request, $runtime);
    }

    /**
     * Modifies the Global Accelerator (GA) configuration.
     *
     * @param request - ModifyOfficeSiteAcceleratorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteAcceleratorResponse
     *
     * @param ModifyOfficeSiteAcceleratorRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyOfficeSiteAcceleratorResponse
     */
    public function modifyOfficeSiteAcceleratorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accelerateRegion) {
            @$query['AccelerateRegion'] = $request->accelerateRegion;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteAccelerator',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteAcceleratorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the Global Accelerator (GA) configuration.
     *
     * @param request - ModifyOfficeSiteAcceleratorRequest
     *
     * @returns ModifyOfficeSiteAcceleratorResponse
     *
     * @param ModifyOfficeSiteAcceleratorRequest $request
     *
     * @return ModifyOfficeSiteAcceleratorResponse
     */
    public function modifyOfficeSiteAccelerator($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteAcceleratorWithOptions($request, $runtime);
    }

    /**
     * Modifies the basic properties of an office network (formerly workspace), such as the office network name and whether to grant local administrator permissions to users of cloud desktops.
     *
     * @param request - ModifyOfficeSiteAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteAttributeResponse
     *
     * @param ModifyOfficeSiteAttributeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyOfficeSiteAttributeResponse
     */
    public function modifyOfficeSiteAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorityHost) {
            @$query['AuthorityHost'] = $request->authorityHost;
        }

        if (null !== $request->clientId) {
            @$query['ClientId'] = $request->clientId;
        }

        if (null !== $request->clientSecret) {
            @$query['ClientSecret'] = $request->clientSecret;
        }

        if (null !== $request->desktopAccessType) {
            @$query['DesktopAccessType'] = $request->desktopAccessType;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->enableAdminAccess) {
            @$query['EnableAdminAccess'] = $request->enableAdminAccess;
        }

        if (null !== $request->enableUpm) {
            @$query['EnableUpm'] = $request->enableUpm;
        }

        if (null !== $request->needVerifyLoginRisk) {
            @$query['NeedVerifyLoginRisk'] = $request->needVerifyLoginRisk;
        }

        if (null !== $request->needVerifyZeroDevice) {
            @$query['NeedVerifyZeroDevice'] = $request->needVerifyZeroDevice;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteName) {
            @$query['OfficeSiteName'] = $request->officeSiteName;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['TenantId'] = $request->tenantId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteAttribute',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic properties of an office network (formerly workspace), such as the office network name and whether to grant local administrator permissions to users of cloud desktops.
     *
     * @param request - ModifyOfficeSiteAttributeRequest
     *
     * @returns ModifyOfficeSiteAttributeResponse
     *
     * @param ModifyOfficeSiteAttributeRequest $request
     *
     * @return ModifyOfficeSiteAttributeResponse
     */
    public function modifyOfficeSiteAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteAttributeWithOptions($request, $runtime);
    }

    /**
     * Updates the behavior management bridge information.
     *
     * @remarks
     * Only AD office networks in the `ERROR` or `REGISTERING` state support the modification of domain name and DNS-related parameters, including `DomainName`, `SubDomainName`, `DnsAddress.N`, and `SubDomainDnsAddress.N`.
     *
     * @param request - ModifyOfficeSiteBridgeInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteBridgeInfoResponse
     *
     * @param ModifyOfficeSiteBridgeInfoRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyOfficeSiteBridgeInfoResponse
     */
    public function modifyOfficeSiteBridgeInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->bridgeLevel) {
            @$query['BridgeLevel'] = $request->bridgeLevel;
        }

        if (null !== $request->bridgeType) {
            @$query['BridgeType'] = $request->bridgeType;
        }

        if (null !== $request->enableBridge) {
            @$query['EnableBridge'] = $request->enableBridge;
        }

        if (null !== $request->license) {
            @$query['License'] = $request->license;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteBridgeInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteBridgeInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the behavior management bridge information.
     *
     * @remarks
     * Only AD office networks in the `ERROR` or `REGISTERING` state support the modification of domain name and DNS-related parameters, including `DomainName`, `SubDomainName`, `DnsAddress.N`, and `SubDomainDnsAddress.N`.
     *
     * @param request - ModifyOfficeSiteBridgeInfoRequest
     *
     * @returns ModifyOfficeSiteBridgeInfoResponse
     *
     * @param ModifyOfficeSiteBridgeInfoRequest $request
     *
     * @return ModifyOfficeSiteBridgeInfoResponse
     */
    public function modifyOfficeSiteBridgeInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteBridgeInfoWithOptions($request, $runtime);
    }

    /**
     * Enables or disables the communication between cloud computers in an office network (formerly workspace). If you enable the communication between cloud computers in an office network, the cloud computers can access each other.
     *
     * @param request - ModifyOfficeSiteCrossDesktopAccessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteCrossDesktopAccessResponse
     *
     * @param ModifyOfficeSiteCrossDesktopAccessRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ModifyOfficeSiteCrossDesktopAccessResponse
     */
    public function modifyOfficeSiteCrossDesktopAccessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->enableCrossDesktopAccess) {
            @$query['EnableCrossDesktopAccess'] = $request->enableCrossDesktopAccess;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteCrossDesktopAccess',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteCrossDesktopAccessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables the communication between cloud computers in an office network (formerly workspace). If you enable the communication between cloud computers in an office network, the cloud computers can access each other.
     *
     * @param request - ModifyOfficeSiteCrossDesktopAccessRequest
     *
     * @returns ModifyOfficeSiteCrossDesktopAccessResponse
     *
     * @param ModifyOfficeSiteCrossDesktopAccessRequest $request
     *
     * @return ModifyOfficeSiteCrossDesktopAccessResponse
     */
    public function modifyOfficeSiteCrossDesktopAccess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteCrossDesktopAccessWithOptions($request, $runtime);
    }

    /**
     * Modifies the DNS information of an office network.
     *
     * @param request - ModifyOfficeSiteDnsInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteDnsInfoResponse
     *
     * @param ModifyOfficeSiteDnsInfoRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyOfficeSiteDnsInfoResponse
     */
    public function modifyOfficeSiteDnsInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dnsAddress) {
            @$query['DnsAddress'] = $request->dnsAddress;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteDnsInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteDnsInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the DNS information of an office network.
     *
     * @param request - ModifyOfficeSiteDnsInfoRequest
     *
     * @returns ModifyOfficeSiteDnsInfoResponse
     *
     * @param ModifyOfficeSiteDnsInfoRequest $request
     *
     * @return ModifyOfficeSiteDnsInfoResponse
     */
    public function modifyOfficeSiteDnsInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteDnsInfoWithOptions($request, $runtime);
    }

    /**
     * Enables or disables multi-factor authentication (MFA) for an enterprise Active Directory (AD) office network (formerly workspace).
     *
     * @param request - ModifyOfficeSiteMfaEnabledRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteMfaEnabledResponse
     *
     * @param ModifyOfficeSiteMfaEnabledRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyOfficeSiteMfaEnabledResponse
     */
    public function modifyOfficeSiteMfaEnabledWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mfaEnabled) {
            @$query['MfaEnabled'] = $request->mfaEnabled;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteMfaEnabled',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteMfaEnabledResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables multi-factor authentication (MFA) for an enterprise Active Directory (AD) office network (formerly workspace).
     *
     * @param request - ModifyOfficeSiteMfaEnabledRequest
     *
     * @returns ModifyOfficeSiteMfaEnabledResponse
     *
     * @param ModifyOfficeSiteMfaEnabledRequest $request
     *
     * @return ModifyOfficeSiteMfaEnabledResponse
     */
    public function modifyOfficeSiteMfaEnabled($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteMfaEnabledWithOptions($request, $runtime);
    }

    /**
     * Modifies the Network Security Protection Settings for office networks.
     *
     * @param request - ModifyOfficeSiteSecurityProtectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOfficeSiteSecurityProtectionResponse
     *
     * @param ModifyOfficeSiteSecurityProtectionRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ModifyOfficeSiteSecurityProtectionResponse
     */
    public function modifyOfficeSiteSecurityProtectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->officeSiteIds) {
            @$query['OfficeSiteIds'] = $request->officeSiteIds;
        }

        if (null !== $request->securityProtection) {
            @$query['SecurityProtection'] = $request->securityProtection;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOfficeSiteSecurityProtection',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOfficeSiteSecurityProtectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the Network Security Protection Settings for office networks.
     *
     * @param request - ModifyOfficeSiteSecurityProtectionRequest
     *
     * @returns ModifyOfficeSiteSecurityProtectionResponse
     *
     * @param ModifyOfficeSiteSecurityProtectionRequest $request
     *
     * @return ModifyOfficeSiteSecurityProtectionResponse
     */
    public function modifyOfficeSiteSecurityProtection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOfficeSiteSecurityProtectionWithOptions($request, $runtime);
    }

    /**
     * Modifies a cloud computer policy.
     *
     * @param request - ModifyPolicyGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPolicyGroupResponse
     *
     * @param ModifyPolicyGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyPolicyGroupResponse
     */
    public function modifyPolicyGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adminAccess) {
            @$query['AdminAccess'] = $request->adminAccess;
        }

        if (null !== $request->appContentProtection) {
            @$query['AppContentProtection'] = $request->appContentProtection;
        }

        if (null !== $request->authorizeAccessPolicyRule) {
            @$query['AuthorizeAccessPolicyRule'] = $request->authorizeAccessPolicyRule;
        }

        if (null !== $request->authorizeSecurityPolicyRule) {
            @$query['AuthorizeSecurityPolicyRule'] = $request->authorizeSecurityPolicyRule;
        }

        if (null !== $request->cameraRedirect) {
            @$query['CameraRedirect'] = $request->cameraRedirect;
        }

        if (null !== $request->clientType) {
            @$query['ClientType'] = $request->clientType;
        }

        if (null !== $request->clipboard) {
            @$query['Clipboard'] = $request->clipboard;
        }

        if (null !== $request->deviceRedirects) {
            @$query['DeviceRedirects'] = $request->deviceRedirects;
        }

        if (null !== $request->deviceRules) {
            @$query['DeviceRules'] = $request->deviceRules;
        }

        if (null !== $request->domainList) {
            @$query['DomainList'] = $request->domainList;
        }

        if (null !== $request->domainResolveRule) {
            @$query['DomainResolveRule'] = $request->domainResolveRule;
        }

        if (null !== $request->domainResolveRuleType) {
            @$query['DomainResolveRuleType'] = $request->domainResolveRuleType;
        }

        if (null !== $request->endUserApplyAdminCoordinate) {
            @$query['EndUserApplyAdminCoordinate'] = $request->endUserApplyAdminCoordinate;
        }

        if (null !== $request->endUserGroupCoordinate) {
            @$query['EndUserGroupCoordinate'] = $request->endUserGroupCoordinate;
        }

        if (null !== $request->gpuAcceleration) {
            @$query['GpuAcceleration'] = $request->gpuAcceleration;
        }

        if (null !== $request->html5Access) {
            @$query['Html5Access'] = $request->html5Access;
        }

        if (null !== $request->html5FileTransfer) {
            @$query['Html5FileTransfer'] = $request->html5FileTransfer;
        }

        if (null !== $request->internetCommunicationProtocol) {
            @$query['InternetCommunicationProtocol'] = $request->internetCommunicationProtocol;
        }

        if (null !== $request->localDrive) {
            @$query['LocalDrive'] = $request->localDrive;
        }

        if (null !== $request->maxReconnectTime) {
            @$query['MaxReconnectTime'] = $request->maxReconnectTime;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->netRedirect) {
            @$query['NetRedirect'] = $request->netRedirect;
        }

        if (null !== $request->policyGroupId) {
            @$query['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->preemptLogin) {
            @$query['PreemptLogin'] = $request->preemptLogin;
        }

        if (null !== $request->preemptLoginUser) {
            @$query['PreemptLoginUser'] = $request->preemptLoginUser;
        }

        if (null !== $request->printerRedirection) {
            @$query['PrinterRedirection'] = $request->printerRedirection;
        }

        if (null !== $request->recordContent) {
            @$query['RecordContent'] = $request->recordContent;
        }

        if (null !== $request->recordContentExpires) {
            @$query['RecordContentExpires'] = $request->recordContentExpires;
        }

        if (null !== $request->recording) {
            @$query['Recording'] = $request->recording;
        }

        if (null !== $request->recordingAudio) {
            @$query['RecordingAudio'] = $request->recordingAudio;
        }

        if (null !== $request->recordingDuration) {
            @$query['RecordingDuration'] = $request->recordingDuration;
        }

        if (null !== $request->recordingEndTime) {
            @$query['RecordingEndTime'] = $request->recordingEndTime;
        }

        if (null !== $request->recordingExpires) {
            @$query['RecordingExpires'] = $request->recordingExpires;
        }

        if (null !== $request->recordingFps) {
            @$query['RecordingFps'] = $request->recordingFps;
        }

        if (null !== $request->recordingStartTime) {
            @$query['RecordingStartTime'] = $request->recordingStartTime;
        }

        if (null !== $request->recordingUserNotify) {
            @$query['RecordingUserNotify'] = $request->recordingUserNotify;
        }

        if (null !== $request->recordingUserNotifyMessage) {
            @$query['RecordingUserNotifyMessage'] = $request->recordingUserNotifyMessage;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->remoteCoordinate) {
            @$query['RemoteCoordinate'] = $request->remoteCoordinate;
        }

        if (null !== $request->revokeAccessPolicyRule) {
            @$query['RevokeAccessPolicyRule'] = $request->revokeAccessPolicyRule;
        }

        if (null !== $request->revokeSecurityPolicyRule) {
            @$query['RevokeSecurityPolicyRule'] = $request->revokeSecurityPolicyRule;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->scopeValue) {
            @$query['ScopeValue'] = $request->scopeValue;
        }

        if (null !== $request->usbRedirect) {
            @$query['UsbRedirect'] = $request->usbRedirect;
        }

        if (null !== $request->usbSupplyRedirectRule) {
            @$query['UsbSupplyRedirectRule'] = $request->usbSupplyRedirectRule;
        }

        if (null !== $request->videoRedirect) {
            @$query['VideoRedirect'] = $request->videoRedirect;
        }

        if (null !== $request->visualQuality) {
            @$query['VisualQuality'] = $request->visualQuality;
        }

        if (null !== $request->watermark) {
            @$query['Watermark'] = $request->watermark;
        }

        if (null !== $request->watermarkAntiCam) {
            @$query['WatermarkAntiCam'] = $request->watermarkAntiCam;
        }

        if (null !== $request->watermarkColor) {
            @$query['WatermarkColor'] = $request->watermarkColor;
        }

        if (null !== $request->watermarkDegree) {
            @$query['WatermarkDegree'] = $request->watermarkDegree;
        }

        if (null !== $request->watermarkFontSize) {
            @$query['WatermarkFontSize'] = $request->watermarkFontSize;
        }

        if (null !== $request->watermarkFontStyle) {
            @$query['WatermarkFontStyle'] = $request->watermarkFontStyle;
        }

        if (null !== $request->watermarkPower) {
            @$query['WatermarkPower'] = $request->watermarkPower;
        }

        if (null !== $request->watermarkRowAmount) {
            @$query['WatermarkRowAmount'] = $request->watermarkRowAmount;
        }

        if (null !== $request->watermarkSecurity) {
            @$query['WatermarkSecurity'] = $request->watermarkSecurity;
        }

        if (null !== $request->watermarkTransparency) {
            @$query['WatermarkTransparency'] = $request->watermarkTransparency;
        }

        if (null !== $request->watermarkTransparencyValue) {
            @$query['WatermarkTransparencyValue'] = $request->watermarkTransparencyValue;
        }

        if (null !== $request->watermarkType) {
            @$query['WatermarkType'] = $request->watermarkType;
        }

        if (null !== $request->wyAssistant) {
            @$query['WyAssistant'] = $request->wyAssistant;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyPolicyGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPolicyGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a cloud computer policy.
     *
     * @param request - ModifyPolicyGroupRequest
     *
     * @returns ModifyPolicyGroupResponse
     *
     * @param ModifyPolicyGroupRequest $request
     *
     * @return ModifyPolicyGroupResponse
     */
    public function modifyPolicyGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPolicyGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource binding relationship of a rate limiting rule.
     *
     * @param request - ModifyQosEntriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyQosEntriesResponse
     *
     * @param ModifyQosEntriesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ModifyQosEntriesResponse
     */
    public function modifyQosEntriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authAndroidId) {
            @$query['AuthAndroidId'] = $request->authAndroidId;
        }

        if (null !== $request->authDesktopGroupId) {
            @$query['AuthDesktopGroupId'] = $request->authDesktopGroupId;
        }

        if (null !== $request->authDesktopId) {
            @$query['AuthDesktopId'] = $request->authDesktopId;
        }

        if (null !== $request->qosRuleId) {
            @$query['QosRuleId'] = $request->qosRuleId;
        }

        if (null !== $request->revokeAndroidId) {
            @$query['RevokeAndroidId'] = $request->revokeAndroidId;
        }

        if (null !== $request->revokeDesktopGroupId) {
            @$query['RevokeDesktopGroupId'] = $request->revokeDesktopGroupId;
        }

        if (null !== $request->revokeDesktopId) {
            @$query['RevokeDesktopId'] = $request->revokeDesktopId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyQosEntries',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyQosEntriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource binding relationship of a rate limiting rule.
     *
     * @param request - ModifyQosEntriesRequest
     *
     * @returns ModifyQosEntriesResponse
     *
     * @param ModifyQosEntriesRequest $request
     *
     * @return ModifyQosEntriesResponse
     */
    public function modifyQosEntries($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyQosEntriesWithOptions($request, $runtime);
    }

    /**
     * You can modify a rate limiting rule.
     *
     * @param request - ModifyQosRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyQosRuleResponse
     *
     * @param ModifyQosRuleRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ModifyQosRuleResponse
     */
    public function modifyQosRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->download) {
            @$query['Download'] = $request->download;
        }

        if (null !== $request->qosRuleId) {
            @$query['QosRuleId'] = $request->qosRuleId;
        }

        if (null !== $request->qosRuleName) {
            @$query['QosRuleName'] = $request->qosRuleName;
        }

        if (null !== $request->upload) {
            @$query['Upload'] = $request->upload;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyQosRule',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyQosRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can modify a rate limiting rule.
     *
     * @param request - ModifyQosRuleRequest
     *
     * @returns ModifyQosRuleResponse
     *
     * @param ModifyQosRuleRequest $request
     *
     * @return ModifyQosRuleResponse
     */
    public function modifyQosRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyQosRuleWithOptions($request, $runtime);
    }

    /**
     * Modifies a global policy that is associated with a cloud resource.
     *
     * @param request - ModifyResourceCenterPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyResourceCenterPolicyResponse
     *
     * @param ModifyResourceCenterPolicyRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyResourceCenterPolicyResponse
     */
    public function modifyResourceCenterPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->policyGroupIds) {
            @$query['PolicyGroupIds'] = $request->policyGroupIds;
        }

        if (null !== $request->policyGroupType) {
            @$query['PolicyGroupType'] = $request->policyGroupType;
        }

        if (null !== $request->productType) {
            @$query['ProductType'] = $request->productType;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyResourceCenterPolicy',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyResourceCenterPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a global policy that is associated with a cloud resource.
     *
     * @param request - ModifyResourceCenterPolicyRequest
     *
     * @returns ModifyResourceCenterPolicyResponse
     *
     * @param ModifyResourceCenterPolicyRequest $request
     *
     * @return ModifyResourceCenterPolicyResponse
     */
    public function modifyResourceCenterPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyResourceCenterPolicyWithOptions($request, $runtime);
    }

    /**
     * 修改办公网络维度安全组策略.
     *
     * @param request - ModifySecurityGroupAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySecurityGroupAttributeResponse
     *
     * @param ModifySecurityGroupAttributeRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ModifySecurityGroupAttributeResponse
     */
    public function modifySecurityGroupAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizeEgress) {
            @$query['AuthorizeEgress'] = $request->authorizeEgress;
        }

        if (null !== $request->authorizeIngress) {
            @$query['AuthorizeIngress'] = $request->authorizeIngress;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->revokeEgress) {
            @$query['RevokeEgress'] = $request->revokeEgress;
        }

        if (null !== $request->revokeIngress) {
            @$query['RevokeIngress'] = $request->revokeIngress;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySecurityGroupAttribute',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySecurityGroupAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 修改办公网络维度安全组策略.
     *
     * @param request - ModifySecurityGroupAttributeRequest
     *
     * @returns ModifySecurityGroupAttributeResponse
     *
     * @param ModifySecurityGroupAttributeRequest $request
     *
     * @return ModifySecurityGroupAttributeResponse
     */
    public function modifySecurityGroupAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySecurityGroupAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies all parameters of a custom cloud computer template.
     *
     * @remarks
     * >Warning: To ensure compatibility with unset parameters and default upgrade logic in the template, this operation uses full parameter update logic. In other words, any parameter that is not specified is treated as being set to empty.
     *
     * @param request - ModifyTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyTemplateResponse
     *
     * @param ModifyTemplateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyTemplateResponse
     */
    public function modifyTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoPay) {
            @$body['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$body['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        $bodyFlat = [];
        if (null !== $request->dataDiskList) {
            @$bodyFlat['DataDiskList'] = $request->dataDiskList;
        }

        if (null !== $request->defaultLanguage) {
            @$body['DefaultLanguage'] = $request->defaultLanguage;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->imageId) {
            @$body['ImageId'] = $request->imageId;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->period) {
            @$body['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$body['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->policyGroupId) {
            @$body['PolicyGroupId'] = $request->policyGroupId;
        }

        if (null !== $request->postPaidAfterUsedUp) {
            @$body['PostPaidAfterUsedUp'] = $request->postPaidAfterUsedUp;
        }

        if (null !== $request->regionConfigList) {
            @$bodyFlat['RegionConfigList'] = $request->regionConfigList;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceTagList) {
            @$bodyFlat['ResourceTagList'] = $request->resourceTagList;
        }

        if (null !== $request->siteConfigList) {
            @$bodyFlat['SiteConfigList'] = $request->siteConfigList;
        }

        if (null !== $request->systemDiskPerformanceLevel) {
            @$body['SystemDiskPerformanceLevel'] = $request->systemDiskPerformanceLevel;
        }

        if (null !== $request->systemDiskSize) {
            @$body['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->templateId) {
            @$body['TemplateId'] = $request->templateId;
        }

        if (null !== $request->templateName) {
            @$body['TemplateName'] = $request->templateName;
        }

        if (null !== $request->timerGroupId) {
            @$body['TimerGroupId'] = $request->timerGroupId;
        }

        if (null !== $request->userDuration) {
            @$body['UserDuration'] = $request->userDuration;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyTemplate',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies all parameters of a custom cloud computer template.
     *
     * @remarks
     * >Warning: To ensure compatibility with unset parameters and default upgrade logic in the template, this operation uses full parameter update logic. In other words, any parameter that is not specified is treated as being set to empty.
     *
     * @param request - ModifyTemplateRequest
     *
     * @returns ModifyTemplateResponse
     *
     * @param ModifyTemplateRequest $request
     *
     * @return ModifyTemplateResponse
     */
    public function modifyTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyTemplateWithOptions($request, $runtime);
    }

    /**
     * Modifies the basic information of a custom cloud computer template, including the template name and template description.
     *
     * @remarks
     * This operation is used only to modify the name and description of a custom cloud computer template. To modify the parameters of a custom cloud computer template, use [ModifyTemplate](https://help.aliyun.com/document_detail/2925841.html).
     *
     * @param request - ModifyTemplateBaseInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyTemplateBaseInfoResponse
     *
     * @param ModifyTemplateBaseInfoRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyTemplateBaseInfoResponse
     */
    public function modifyTemplateBaseInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->templateId) {
            @$body['TemplateId'] = $request->templateId;
        }

        if (null !== $request->templateName) {
            @$body['TemplateName'] = $request->templateName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyTemplateBaseInfo',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyTemplateBaseInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic information of a custom cloud computer template, including the template name and template description.
     *
     * @remarks
     * This operation is used only to modify the name and description of a custom cloud computer template. To modify the parameters of a custom cloud computer template, use [ModifyTemplate](https://help.aliyun.com/document_detail/2925841.html).
     *
     * @param request - ModifyTemplateBaseInfoRequest
     *
     * @returns ModifyTemplateBaseInfoResponse
     *
     * @param ModifyTemplateBaseInfoRequest $request
     *
     * @return ModifyTemplateBaseInfoResponse
     */
    public function modifyTemplateBaseInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyTemplateBaseInfoWithOptions($request, $runtime);
    }

    /**
     * Modifies the specific settings of a configuration group, such as the configuration of scheduled tasks.
     *
     * @param request - ModifyTimerGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyTimerGroupResponse
     *
     * @param ModifyTimerGroupRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ModifyTimerGroupResponse
     */
    public function modifyTimerGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configTimers) {
            @$query['ConfigTimers'] = $request->configTimers;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyTimerGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyTimerGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the specific settings of a configuration group, such as the configuration of scheduled tasks.
     *
     * @param request - ModifyTimerGroupRequest
     *
     * @returns ModifyTimerGroupResponse
     *
     * @param ModifyTimerGroupRequest $request
     *
     * @return ModifyTimerGroupResponse
     */
    public function modifyTimerGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyTimerGroupWithOptions($request, $runtime);
    }

    /**
     * Adds or removes the authorization of one or more cloud computers for one or more users.
     *
     * @remarks
     * Only cloud computers in the Running state support modifying authorized users.
     *
     * @param request - ModifyUserEntitlementRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserEntitlementResponse
     *
     * @param ModifyUserEntitlementRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyUserEntitlementResponse
     */
    public function modifyUserEntitlementWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizeDesktopId) {
            @$query['AuthorizeDesktopId'] = $request->authorizeDesktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->revokeDesktopId) {
            @$query['RevokeDesktopId'] = $request->revokeDesktopId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyUserEntitlement',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserEntitlementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds or removes the authorization of one or more cloud computers for one or more users.
     *
     * @remarks
     * Only cloud computers in the Running state support modifying authorized users.
     *
     * @param request - ModifyUserEntitlementRequest
     *
     * @returns ModifyUserEntitlementResponse
     *
     * @param ModifyUserEntitlementRequest $request
     *
     * @return ModifyUserEntitlementResponse
     */
    public function modifyUserEntitlement($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserEntitlementWithOptions($request, $runtime);
    }

    /**
     * Replaces the existing authorized users of a cloud computer share with different users.
     *
     * @param request - ModifyUserToDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserToDesktopGroupResponse
     *
     * @param ModifyUserToDesktopGroupRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyUserToDesktopGroupResponse
     */
    public function modifyUserToDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->newEndUserIds) {
            @$query['NewEndUserIds'] = $request->newEndUserIds;
        }

        if (null !== $request->oldEndUserIds) {
            @$query['OldEndUserIds'] = $request->oldEndUserIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyUserToDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserToDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Replaces the existing authorized users of a cloud computer share with different users.
     *
     * @param request - ModifyUserToDesktopGroupRequest
     *
     * @returns ModifyUserToDesktopGroupResponse
     *
     * @param ModifyUserToDesktopGroupRequest $request
     *
     * @return ModifyUserToDesktopGroupResponse
     */
    public function modifyUserToDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserToDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * Upgrades or downgrades the specifications of a virtual bridge.
     *
     * @remarks
     * Deleting an MFA device means unbinding the MFA device, which is equivalent to resetting or disabling the MFA device. The corresponding AD user must bind a new MFA device when logging on to a Cloud Desktop.
     *
     * @param request - ModifyVirtualBridgeLevelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyVirtualBridgeLevelResponse
     *
     * @param ModifyVirtualBridgeLevelRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyVirtualBridgeLevelResponse
     */
    public function modifyVirtualBridgeLevelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->bridgeLevel) {
            @$query['BridgeLevel'] = $request->bridgeLevel;
        }

        if (null !== $request->paidCallBackUrl) {
            @$query['PaidCallBackUrl'] = $request->paidCallBackUrl;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyVirtualBridgeLevel',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyVirtualBridgeLevelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades or downgrades the specifications of a virtual bridge.
     *
     * @remarks
     * Deleting an MFA device means unbinding the MFA device, which is equivalent to resetting or disabling the MFA device. The corresponding AD user must bind a new MFA device when logging on to a Cloud Desktop.
     *
     * @param request - ModifyVirtualBridgeLevelRequest
     *
     * @returns ModifyVirtualBridgeLevelResponse
     *
     * @param ModifyVirtualBridgeLevelRequest $request
     *
     * @return ModifyVirtualBridgeLevelResponse
     */
    public function modifyVirtualBridgeLevel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyVirtualBridgeLevelWithOptions($request, $runtime);
    }

    /**
     * Modifies the status of a virtual bridge.
     *
     * @remarks
     * Only custom images in the Available state can be modified.
     *
     * @param request - ModifyVirtualBridgeStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyVirtualBridgeStatusResponse
     *
     * @param ModifyVirtualBridgeStatusRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyVirtualBridgeStatusResponse
     */
    public function modifyVirtualBridgeStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyVirtualBridgeStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyVirtualBridgeStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the status of a virtual bridge.
     *
     * @remarks
     * Only custom images in the Available state can be modified.
     *
     * @param request - ModifyVirtualBridgeStatusRequest
     *
     * @returns ModifyVirtualBridgeStatusResponse
     *
     * @param ModifyVirtualBridgeStatusRequest $request
     *
     * @return ModifyVirtualBridgeStatusResponse
     */
    public function modifyVirtualBridgeStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyVirtualBridgeStatusWithOptions($request, $runtime);
    }

    /**
     * Moves a file or folder in a cloud disk to a new location.
     *
     * @param request - MoveCdsFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveCdsFileResponse
     *
     * @param MoveCdsFileRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return MoveCdsFileResponse
     */
    public function moveCdsFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->conflictPolicy) {
            @$query['ConflictPolicy'] = $request->conflictPolicy;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->parentFolderId) {
            @$query['ParentFolderId'] = $request->parentFolderId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MoveCdsFile',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveCdsFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves a file or folder in a cloud disk to a new location.
     *
     * @param request - MoveCdsFileRequest
     *
     * @returns MoveCdsFileResponse
     *
     * @param MoveCdsFileRequest $request
     *
     * @return MoveCdsFileResponse
     */
    public function moveCdsFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveCdsFileWithOptions($request, $runtime);
    }

    /**
     * Queries the trend of active user statistics within a specified time range. Returns the number of deduplicated active users at each time slice based on the specified time aggregation granularity (Period) for plotting online user trend charts.
     *
     * @param request - QueryActiveUserStatisticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryActiveUserStatisticResponse
     *
     * @param QueryActiveUserStatisticRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryActiveUserStatisticResponse
     */
    public function queryActiveUserStatisticWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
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
            'action' => 'QueryActiveUserStatistic',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryActiveUserStatisticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the trend of active user statistics within a specified time range. Returns the number of deduplicated active users at each time slice based on the specified time aggregation granularity (Period) for plotting online user trend charts.
     *
     * @param request - QueryActiveUserStatisticRequest
     *
     * @returns QueryActiveUserStatisticResponse
     *
     * @param QueryActiveUserStatisticRequest $request
     *
     * @return QueryActiveUserStatisticResponse
     */
    public function queryActiveUserStatistic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryActiveUserStatisticWithOptions($request, $runtime);
    }

    /**
     * Queries the connection duration statistics of authorized users based on specified conditions. Statistics can be collected by daily cumulative duration or by individual session details.
     *
     * @param request - QueryAuthUserConnectDurationListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryAuthUserConnectDurationListResponse
     *
     * @param QueryAuthUserConnectDurationListRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return QueryAuthUserConnectDurationListResponse
     */
    public function queryAuthUserConnectDurationListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->comparisonOperator) {
            @$query['ComparisonOperator'] = $request->comparisonOperator;
        }

        if (null !== $request->dataDate) {
            @$query['DataDate'] = $request->dataDate;
        }

        if (null !== $request->isAdUser) {
            @$query['IsAdUser'] = $request->isAdUser;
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

        if (null !== $request->statisticType) {
            @$query['StatisticType'] = $request->statisticType;
        }

        if (null !== $request->threshold) {
            @$query['Threshold'] = $request->threshold;
        }

        if (null !== $request->userName) {
            @$query['UserName'] = $request->userName;
        }

        if (null !== $request->withDetail) {
            @$query['WithDetail'] = $request->withDetail;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryAuthUserConnectDurationList',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryAuthUserConnectDurationListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the connection duration statistics of authorized users based on specified conditions. Statistics can be collected by daily cumulative duration or by individual session details.
     *
     * @param request - QueryAuthUserConnectDurationListRequest
     *
     * @returns QueryAuthUserConnectDurationListResponse
     *
     * @param QueryAuthUserConnectDurationListRequest $request
     *
     * @return QueryAuthUserConnectDurationListResponse
     */
    public function queryAuthUserConnectDurationList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryAuthUserConnectDurationListWithOptions($request, $runtime);
    }

    /**
     * Queries the usage duration rankings and details of end users within a specified date range for a tenant. It aggregates offline statistical data, summarizes the connection duration by user, and populates basic information and usage duration details for each cloud desktop for the users on the current page.
     *
     * @param request - QueryEndUserHistoryUsageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryEndUserHistoryUsageResponse
     *
     * @param QueryEndUserHistoryUsageRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryEndUserHistoryUsageResponse
     */
    public function queryEndUserHistoryUsageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->isAdUser) {
            @$query['IsAdUser'] = $request->isAdUser;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryEndUserHistoryUsage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryEndUserHistoryUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the usage duration rankings and details of end users within a specified date range for a tenant. It aggregates offline statistical data, summarizes the connection duration by user, and populates basic information and usage duration details for each cloud desktop for the users on the current page.
     *
     * @param request - QueryEndUserHistoryUsageRequest
     *
     * @returns QueryEndUserHistoryUsageResponse
     *
     * @param QueryEndUserHistoryUsageRequest $request
     *
     * @return QueryEndUserHistoryUsageResponse
     */
    public function queryEndUserHistoryUsage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryEndUserHistoryUsageWithOptions($request, $runtime);
    }

    /**
     * Queries the historical daily active user count and monthly active user count for a specified date.
     *
     * @remarks
     * ## Request description
     * - The `AliUid` parameter is automatically parsed from the AK/SK and does not need to be manually provided.
     * - `BusinessChannel` defaults to Enterprise Edition, but you can also select other business channels.
     * - `DataDate` supports a custom statistical date and defaults to the previous day (T-1). Ensure that the input format is "YYYY-MM-DD".
     *
     * @param request - QueryHistoryActiveUserCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryHistoryActiveUserCountResponse
     *
     * @param QueryHistoryActiveUserCountRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return QueryHistoryActiveUserCountResponse
     */
    public function queryHistoryActiveUserCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataDate) {
            @$query['DataDate'] = $request->dataDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryHistoryActiveUserCount',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryHistoryActiveUserCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical daily active user count and monthly active user count for a specified date.
     *
     * @remarks
     * ## Request description
     * - The `AliUid` parameter is automatically parsed from the AK/SK and does not need to be manually provided.
     * - `BusinessChannel` defaults to Enterprise Edition, but you can also select other business channels.
     * - `DataDate` supports a custom statistical date and defaults to the previous day (T-1). Ensure that the input format is "YYYY-MM-DD".
     *
     * @param request - QueryHistoryActiveUserCountRequest
     *
     * @returns QueryHistoryActiveUserCountResponse
     *
     * @param QueryHistoryActiveUserCountRequest $request
     *
     * @return QueryHistoryActiveUserCountResponse
     */
    public function queryHistoryActiveUserCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryHistoryActiveUserCountWithOptions($request, $runtime);
    }

    /**
     * Queries the daily historical active user count for a tenant within a specified time range. Based on offline statistical data, this operation aggregates and deduplicates active users by date to calculate daily active users (DAU). Filtering by user group and workspace is supported.
     *
     * @param request - QueryHistoryActiveUserStatisticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryHistoryActiveUserStatisticResponse
     *
     * @param QueryHistoryActiveUserStatisticRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return QueryHistoryActiveUserStatisticResponse
     */
    public function queryHistoryActiveUserStatisticWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        if (null !== $request->userGroupId) {
            @$query['UserGroupId'] = $request->userGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryHistoryActiveUserStatistic',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryHistoryActiveUserStatisticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the daily historical active user count for a tenant within a specified time range. Based on offline statistical data, this operation aggregates and deduplicates active users by date to calculate daily active users (DAU). Filtering by user group and workspace is supported.
     *
     * @param request - QueryHistoryActiveUserStatisticRequest
     *
     * @returns QueryHistoryActiveUserStatisticResponse
     *
     * @param QueryHistoryActiveUserStatisticRequest $request
     *
     * @return QueryHistoryActiveUserStatisticResponse
     */
    public function queryHistoryActiveUserStatistic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryHistoryActiveUserStatisticWithOptions($request, $runtime);
    }

    /**
     * Queries the historical average monitoring metrics of desktop resources within a specified date range.
     *
     * @remarks
     * ## Operation description
     * - This operation retrieves the historical average monitoring metrics of desktop resources filtered by specified conditions within a given time period.
     * - The `DataDate` and `EndDate` parameters define the query time range. The default value is the previous day.
     * - Filtering by desktop ID and name is supported. You can also customize numeric ranges to further refine query results.
     * - The response includes detailed information about each matching desktop resource and its corresponding average values.
     * - The pagination parameters `PageNum` and `PageSize` allow you to control the amount of returned data to meet different display requirements.
     * - Note: When using the `Ranges` parameter, ensure that the provided ranges are reasonable. Otherwise, query performance may be affected or invalid results may be returned.
     *
     * @param tmpReq - QueryHistoryAvgMetricListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryHistoryAvgMetricListResponse
     *
     * @param QueryHistoryAvgMetricListRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return QueryHistoryAvgMetricListResponse
     */
    public function queryHistoryAvgMetricListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryHistoryAvgMetricListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->range) {
            $request->rangeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->range, 'Range', 'json');
        }

        $query = [];
        if (null !== $request->dataDate) {
            @$query['DataDate'] = $request->dataDate;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->rangeShrink) {
            @$query['Range'] = $request->rangeShrink;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->sortType) {
            @$query['SortType'] = $request->sortType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryHistoryAvgMetricList',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryHistoryAvgMetricListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical average monitoring metrics of desktop resources within a specified date range.
     *
     * @remarks
     * ## Operation description
     * - This operation retrieves the historical average monitoring metrics of desktop resources filtered by specified conditions within a given time period.
     * - The `DataDate` and `EndDate` parameters define the query time range. The default value is the previous day.
     * - Filtering by desktop ID and name is supported. You can also customize numeric ranges to further refine query results.
     * - The response includes detailed information about each matching desktop resource and its corresponding average values.
     * - The pagination parameters `PageNum` and `PageSize` allow you to control the amount of returned data to meet different display requirements.
     * - Note: When using the `Ranges` parameter, ensure that the provided ranges are reasonable. Otherwise, query performance may be affected or invalid results may be returned.
     *
     * @param request - QueryHistoryAvgMetricListRequest
     *
     * @returns QueryHistoryAvgMetricListResponse
     *
     * @param QueryHistoryAvgMetricListRequest $request
     *
     * @return QueryHistoryAvgMetricListResponse
     */
    public function queryHistoryAvgMetricList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryHistoryAvgMetricListWithOptions($request, $runtime);
    }

    /**
     * Queries the historical distribution of a specific metric within a specified time range.
     *
     * @remarks
     * ## Operation description
     * This API operation is used to query the value distribution of a specific monitoring metrics (such as CPU usage or memory usage) within a specified date range. You can obtain more detailed statistics by defining custom value ranges. Enterprise Edition and Commercial Edition business channels are supported. By default, T-1 (yesterday) data statistics are used.
     * - **BusinessChannel**: Enterprise Edition by default. Commercial Edition is optional.
     * - **StartDate & EndDate**: The default value is T-1, which is yesterday\\"s date. The format must be "YYYY-MM-DD".
     * - **MetricName**: The name of the specific metric to query. Refer to the valid metric list provided in the documentation.
     * - **Ranges**: Allows you to define multiple custom value ranges for more granular data analytics. You can set the minimum value, maximum value, and whether to include border values for each range.
     * Settings:
     *
     * @param request - QueryHistoryMetricDistributionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryHistoryMetricDistributionResponse
     *
     * @param QueryHistoryMetricDistributionRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return QueryHistoryMetricDistributionResponse
     */
    public function queryHistoryMetricDistributionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->ranges) {
            @$query['Ranges'] = $request->ranges;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryHistoryMetricDistribution',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryHistoryMetricDistributionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical distribution of a specific metric within a specified time range.
     *
     * @remarks
     * ## Operation description
     * This API operation is used to query the value distribution of a specific monitoring metrics (such as CPU usage or memory usage) within a specified date range. You can obtain more detailed statistics by defining custom value ranges. Enterprise Edition and Commercial Edition business channels are supported. By default, T-1 (yesterday) data statistics are used.
     * - **BusinessChannel**: Enterprise Edition by default. Commercial Edition is optional.
     * - **StartDate & EndDate**: The default value is T-1, which is yesterday\\"s date. The format must be "YYYY-MM-DD".
     * - **MetricName**: The name of the specific metric to query. Refer to the valid metric list provided in the documentation.
     * - **Ranges**: Allows you to define multiple custom value ranges for more granular data analytics. You can set the minimum value, maximum value, and whether to include border values for each range.
     * Settings:
     *
     * @param request - QueryHistoryMetricDistributionRequest
     *
     * @returns QueryHistoryMetricDistributionResponse
     *
     * @param QueryHistoryMetricDistributionRequest $request
     *
     * @return QueryHistoryMetricDistributionResponse
     */
    public function queryHistoryMetricDistribution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryHistoryMetricDistributionWithOptions($request, $runtime);
    }

    /**
     * Queries and sorts historical usage duration by user or desktop dimension.
     *
     * @remarks
     * ## Request description
     * - **Date range**: Supports querying data within a maximum of 90 days.
     * - **Paged query**: Pagination is implemented through the `NextToken` parameter, which is obtained from the previous response.
     * - **Default and maximum limits**: 5 records are returned by default, with a maximum of 200.
     * - **Authentication**: Uses AccessKey for identity verification.
     * - **Caller account information**: You do not need to manually pass in AliUid. The system automatically parses it.
     * - **Billing**: This API call is free of charge.
     *
     * @param request - QueryHistoryUsageDurationRankRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryHistoryUsageDurationRankResponse
     *
     * @param QueryHistoryUsageDurationRankRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return QueryHistoryUsageDurationRankResponse
     */
    public function queryHistoryUsageDurationRankWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryHistoryUsageDurationRank',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryHistoryUsageDurationRankResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries and sorts historical usage duration by user or desktop dimension.
     *
     * @remarks
     * ## Request description
     * - **Date range**: Supports querying data within a maximum of 90 days.
     * - **Paged query**: Pagination is implemented through the `NextToken` parameter, which is obtained from the previous response.
     * - **Default and maximum limits**: 5 records are returned by default, with a maximum of 200.
     * - **Authentication**: Uses AccessKey for identity verification.
     * - **Caller account information**: You do not need to manually pass in AliUid. The system automatically parses it.
     * - **Billing**: This API call is free of charge.
     *
     * @param request - QueryHistoryUsageDurationRankRequest
     *
     * @returns QueryHistoryUsageDurationRankResponse
     *
     * @param QueryHistoryUsageDurationRankRequest $request
     *
     * @return QueryHistoryUsageDurationRankResponse
     */
    public function queryHistoryUsageDurationRank($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryHistoryUsageDurationRankWithOptions($request, $runtime);
    }

    /**
     * Restarts one or more cloud computers.
     *
     * @remarks
     * The cloud computers must be in the Running state.
     *
     * @param request - RebootDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RebootDesktopsResponse
     *
     * @param RebootDesktopsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return RebootDesktopsResponse
     */
    public function rebootDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->createSnapshot) {
            @$query['CreateSnapshot'] = $request->createSnapshot;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->osUpdate) {
            @$query['OsUpdate'] = $request->osUpdate;
        }

        if (null !== $request->patchId) {
            @$query['PatchId'] = $request->patchId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RebootDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RebootDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts one or more cloud computers.
     *
     * @remarks
     * The cloud computers must be in the Running state.
     *
     * @param request - RebootDesktopsRequest
     *
     * @returns RebootDesktopsResponse
     *
     * @param RebootDesktopsRequest $request
     *
     * @return RebootDesktopsResponse
     */
    public function rebootDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rebootDesktopsWithOptions($request, $runtime);
    }

    /**
     * Restarts the cloud desktops in a cloud desktop group based on the region ID and the cloud desktop group ID.
     *
     * @param request - RebootDesktopsInGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RebootDesktopsInGroupResponse
     *
     * @param RebootDesktopsInGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return RebootDesktopsInGroupResponse
     */
    public function rebootDesktopsInGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RebootDesktopsInGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RebootDesktopsInGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts the cloud desktops in a cloud desktop group based on the region ID and the cloud desktop group ID.
     *
     * @param request - RebootDesktopsInGroupRequest
     *
     * @returns RebootDesktopsInGroupResponse
     *
     * @param RebootDesktopsInGroupRequest $request
     *
     * @return RebootDesktopsInGroupResponse
     */
    public function rebootDesktopsInGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rebootDesktopsInGroupWithOptions($request, $runtime);
    }

    /**
     * Changes the image for one or more cloud computers.
     *
     * @remarks
     * The change image operation has the following limits:
     * - Cloud computers in Hong Kong (China) and regions outside China do not support changing to an image of a different operating system (for example, changing from a Windows image to a Linux image).
     * - Changing between GPU images and non-GPU images is not supported. Graphics-type cloud computers can only use GPU images, and non-graphics-type cloud computers can only use non-GPU images.
     * After the image is changed, the system uses the new image to initialize the system cloud disk of the cloud computer. The impacts are as follows:
     * - Data on the original system cloud disk of the cloud computer is cleared. Snapshots created based on the original system cloud disk become unusable, and the system automatically deletes the related snapshots.
     * - If the operating system of the image is changed, data on the original data cloud disk of the cloud computer is cleared, snapshots created based on the original data cloud disk become unusable, and the system automatically deletes the related snapshots. If the operating system of the image is not changed, data on the original data cloud disk is retained, and the related snapshots remain usable.
     *
     * @param request - RebuildDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RebuildDesktopsResponse
     *
     * @param RebuildDesktopsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RebuildDesktopsResponse
     */
    public function rebuildDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->afterStatus) {
            @$query['AfterStatus'] = $request->afterStatus;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->operateType) {
            @$query['OperateType'] = $request->operateType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RebuildDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RebuildDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the image for one or more cloud computers.
     *
     * @remarks
     * The change image operation has the following limits:
     * - Cloud computers in Hong Kong (China) and regions outside China do not support changing to an image of a different operating system (for example, changing from a Windows image to a Linux image).
     * - Changing between GPU images and non-GPU images is not supported. Graphics-type cloud computers can only use GPU images, and non-graphics-type cloud computers can only use non-GPU images.
     * After the image is changed, the system uses the new image to initialize the system cloud disk of the cloud computer. The impacts are as follows:
     * - Data on the original system cloud disk of the cloud computer is cleared. Snapshots created based on the original system cloud disk become unusable, and the system automatically deletes the related snapshots.
     * - If the operating system of the image is changed, data on the original data cloud disk of the cloud computer is cleared, snapshots created based on the original data cloud disk become unusable, and the system automatically deletes the related snapshots. If the operating system of the image is not changed, data on the original data cloud disk is retained, and the related snapshots remain usable.
     *
     * @param request - RebuildDesktopsRequest
     *
     * @returns RebuildDesktopsResponse
     *
     * @param RebuildDesktopsRequest $request
     *
     * @return RebuildDesktopsResponse
     */
    public function rebuildDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rebuildDesktopsWithOptions($request, $runtime);
    }

    /**
     * 删除公网IP.
     *
     * @param request - ReleaseIpAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReleaseIpAddressResponse
     *
     * @param ReleaseIpAddressRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ReleaseIpAddressResponse
     */
    public function releaseIpAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipId) {
            @$query['EipId'] = $request->eipId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReleaseIpAddress',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReleaseIpAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除公网IP.
     *
     * @param request - ReleaseIpAddressRequest
     *
     * @returns ReleaseIpAddressResponse
     *
     * @param ReleaseIpAddressRequest $request
     *
     * @return ReleaseIpAddressResponse
     */
    public function releaseIpAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->releaseIpAddressWithOptions($request, $runtime);
    }

    /**
     * Removes the specified configuration from a desktop pool based on the desktop pool ID and configuration name.
     *
     * @param request - RemoveDesktopGroupConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveDesktopGroupConfigResponse
     *
     * @param RemoveDesktopGroupConfigRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return RemoveDesktopGroupConfigResponse
     */
    public function removeDesktopGroupConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configName) {
            @$query['ConfigName'] = $request->configName;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveDesktopGroupConfig',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveDesktopGroupConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes the specified configuration from a desktop pool based on the desktop pool ID and configuration name.
     *
     * @param request - RemoveDesktopGroupConfigRequest
     *
     * @returns RemoveDesktopGroupConfigResponse
     *
     * @param RemoveDesktopGroupConfigRequest $request
     *
     * @return RemoveDesktopGroupConfigResponse
     */
    public function removeDesktopGroupConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeDesktopGroupConfigWithOptions($request, $runtime);
    }

    /**
     * Unshares a folder in a cloud disk.
     *
     * @param tmpReq - RemoveFilePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveFilePermissionResponse
     *
     * @param RemoveFilePermissionRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return RemoveFilePermissionResponse
     */
    public function removeFilePermissionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new RemoveFilePermissionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->memberList) {
            $request->memberListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->memberList, 'MemberList', 'json');
        }

        $query = [];
        if (null !== $request->cdsId) {
            @$query['CdsId'] = $request->cdsId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->memberListShrink) {
            @$query['MemberList'] = $request->memberListShrink;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveFilePermission',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveFilePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unshares a folder in a cloud disk.
     *
     * @param request - RemoveFilePermissionRequest
     *
     * @returns RemoveFilePermissionResponse
     *
     * @param RemoveFilePermissionRequest $request
     *
     * @return RemoveFilePermissionResponse
     */
    public function removeFilePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeFilePermissionWithOptions($request, $runtime);
    }

    /**
     * Removes specified authorized users from a shared cloud computer. Removed users can no longer connect to cloud computers within the shared cloud computer.
     *
     * @param request - RemoveUserFromDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserFromDesktopGroupResponse
     *
     * @param RemoveUserFromDesktopGroupRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return RemoveUserFromDesktopGroupResponse
     */
    public function removeUserFromDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopGroupIds) {
            @$query['DesktopGroupIds'] = $request->desktopGroupIds;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->orgId) {
            @$query['OrgId'] = $request->orgId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->simpleUserGroupId) {
            @$query['SimpleUserGroupId'] = $request->simpleUserGroupId;
        }

        if (null !== $request->userGroupName) {
            @$query['UserGroupName'] = $request->userGroupName;
        }

        if (null !== $request->userOuPath) {
            @$query['UserOuPath'] = $request->userOuPath;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserFromDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserFromDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes specified authorized users from a shared cloud computer. Removed users can no longer connect to cloud computers within the shared cloud computer.
     *
     * @param request - RemoveUserFromDesktopGroupRequest
     *
     * @returns RemoveUserFromDesktopGroupResponse
     *
     * @param RemoveUserFromDesktopGroupRequest $request
     *
     * @return RemoveUserFromDesktopGroupResponse
     */
    public function removeUserFromDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserFromDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * 移除超卖用户组用户.
     *
     * @param request - RemoveUserFromDesktopOversoldUserGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserFromDesktopOversoldUserGroupResponse
     *
     * @param RemoveUserFromDesktopOversoldUserGroupRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return RemoveUserFromDesktopOversoldUserGroupResponse
     */
    public function removeUserFromDesktopOversoldUserGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->userDesktopId) {
            @$query['UserDesktopId'] = $request->userDesktopId;
        }

        if (null !== $request->userGroupId) {
            @$query['UserGroupId'] = $request->userGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserFromDesktopOversoldUserGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserFromDesktopOversoldUserGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 移除超卖用户组用户.
     *
     * @param request - RemoveUserFromDesktopOversoldUserGroupRequest
     *
     * @returns RemoveUserFromDesktopOversoldUserGroupResponse
     *
     * @param RemoveUserFromDesktopOversoldUserGroupRequest $request
     *
     * @return RemoveUserFromDesktopOversoldUserGroupResponse
     */
    public function removeUserFromDesktopOversoldUserGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserFromDesktopOversoldUserGroupWithOptions($request, $runtime);
    }

    /**
     * Renews a subscription shared cloud computer.
     *
     * @param request - RenewDesktopGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewDesktopGroupResponse
     *
     * @param RenewDesktopGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RenewDesktopGroupResponse
     */
    public function renewDesktopGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewDesktopGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewDesktopGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews a subscription shared cloud computer.
     *
     * @param request - RenewDesktopGroupRequest
     *
     * @returns RenewDesktopGroupResponse
     *
     * @param RenewDesktopGroupRequest $request
     *
     * @return RenewDesktopGroupResponse
     */
    public function renewDesktopGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewDesktopGroupWithOptions($request, $runtime);
    }

    /**
     * 续费桌面超卖组.
     *
     * @param request - RenewDesktopOversoldGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewDesktopOversoldGroupResponse
     *
     * @param RenewDesktopOversoldGroupRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return RenewDesktopOversoldGroupResponse
     */
    public function renewDesktopOversoldGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->oversoldGroupId) {
            @$query['OversoldGroupId'] = $request->oversoldGroupId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewDesktopOversoldGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewDesktopOversoldGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 续费桌面超卖组.
     *
     * @param request - RenewDesktopOversoldGroupRequest
     *
     * @returns RenewDesktopOversoldGroupResponse
     *
     * @param RenewDesktopOversoldGroupRequest $request
     *
     * @return RenewDesktopOversoldGroupResponse
     */
    public function renewDesktopOversoldGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewDesktopOversoldGroupWithOptions($request, $runtime);
    }

    /**
     * Renews one or more monthly subscription cloud computers.
     *
     * @param request - RenewDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewDesktopsResponse
     *
     * @param RenewDesktopsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return RenewDesktopsResponse
     */
    public function renewDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews one or more monthly subscription cloud computers.
     *
     * @param request - RenewDesktopsRequest
     *
     * @returns RenewDesktopsResponse
     *
     * @param RenewDesktopsRequest $request
     *
     * @return RenewDesktopsResponse
     */
    public function renewDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewDesktopsWithOptions($request, $runtime);
    }

    /**
     * Renews subscription premium Internet bandwidth.
     *
     * @param request - RenewNetworkPackagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewNetworkPackagesResponse
     *
     * @param RenewNetworkPackagesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return RenewNetworkPackagesResponse
     */
    public function renewNetworkPackagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->networkPackageId) {
            @$query['NetworkPackageId'] = $request->networkPackageId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewNetworkPackages',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewNetworkPackagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews subscription premium Internet bandwidth.
     *
     * @param request - RenewNetworkPackagesRequest
     *
     * @returns RenewNetworkPackagesResponse
     *
     * @param RenewNetworkPackagesRequest $request
     *
     * @return RenewNetworkPackagesResponse
     */
    public function renewNetworkPackages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewNetworkPackagesWithOptions($request, $runtime);
    }

    /**
     * Renews a virtual bridge.
     *
     * @remarks
     * After being locked, the status of the MFA device changes to Locked (LOCKED). The corresponding AD account cannot log on to the Wuying terminal because it cannot authenticate the MFA device. You can call [UnlockVirtualMFADevice](~~UnlockVirtualMFADevice~~) to unlock it.
     *
     * @param request - RenewVirtualBridgeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewVirtualBridgeResponse
     *
     * @param RenewVirtualBridgeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return RenewVirtualBridgeResponse
     */
    public function renewVirtualBridgeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->bridgeId) {
            @$query['BridgeId'] = $request->bridgeId;
        }

        if (null !== $request->paidCallBackUrl) {
            @$query['PaidCallBackUrl'] = $request->paidCallBackUrl;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->promotionId) {
            @$query['PromotionId'] = $request->promotionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewVirtualBridge',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewVirtualBridgeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews a virtual bridge.
     *
     * @remarks
     * After being locked, the status of the MFA device changes to Locked (LOCKED). The corresponding AD account cannot log on to the Wuying terminal because it cannot authenticate the MFA device. You can call [UnlockVirtualMFADevice](~~UnlockVirtualMFADevice~~) to unlock it.
     *
     * @param request - RenewVirtualBridgeRequest
     *
     * @returns RenewVirtualBridgeResponse
     *
     * @param RenewVirtualBridgeRequest $request
     *
     * @return RenewVirtualBridgeResponse
     */
    public function renewVirtualBridge($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewVirtualBridgeWithOptions($request, $runtime);
    }

    /**
     * Resets cloud computers within a shared cloud computer.
     *
     * @remarks
     * > This operation applies only to resetting cloud computers within a shared cloud computer. It does not support resetting regular cloud computers.
     *
     * @param request - ResetDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetDesktopsResponse
     *
     * @param ResetDesktopsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ResetDesktopsResponse
     */
    public function resetDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopGroupIds) {
            @$query['DesktopGroupIds'] = $request->desktopGroupIds;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->lastRetryTime) {
            @$query['LastRetryTime'] = $request->lastRetryTime;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resetScope) {
            @$query['ResetScope'] = $request->resetScope;
        }

        if (null !== $request->resetType) {
            @$query['ResetType'] = $request->resetType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets cloud computers within a shared cloud computer.
     *
     * @remarks
     * > This operation applies only to resetting cloud computers within a shared cloud computer. It does not support resetting regular cloud computers.
     *
     * @param request - ResetDesktopsRequest
     *
     * @returns ResetDesktopsResponse
     *
     * @param ResetDesktopsRequest $request
     *
     * @return ResetDesktopsResponse
     */
    public function resetDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetDesktopsWithOptions($request, $runtime);
    }

    /**
     * Resets the mount point of a NAS file system.
     *
     * @remarks
     * When you create a NAS file system, the system automatically generates a mount point. By default, the mount point does not need to be modified. If the mount point is in an inactive state, you need to reset the mount point of the NAS file system.
     *
     * @param request - ResetNASDefaultMountTargetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetNASDefaultMountTargetResponse
     *
     * @param ResetNASDefaultMountTargetRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ResetNASDefaultMountTargetResponse
     */
    public function resetNASDefaultMountTargetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileSystemId) {
            @$query['FileSystemId'] = $request->fileSystemId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetNASDefaultMountTarget',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetNASDefaultMountTargetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the mount point of a NAS file system.
     *
     * @remarks
     * When you create a NAS file system, the system automatically generates a mount point. By default, the mount point does not need to be modified. If the mount point is in an inactive state, you need to reset the mount point of the NAS file system.
     *
     * @param request - ResetNASDefaultMountTargetRequest
     *
     * @returns ResetNASDefaultMountTargetResponse
     *
     * @param ResetNASDefaultMountTargetRequest $request
     *
     * @return ResetNASDefaultMountTargetResponse
     */
    public function resetNASDefaultMountTarget($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetNASDefaultMountTargetWithOptions($request, $runtime);
    }

    /**
     * Recovers disk data from a snapshot.
     *
     * @remarks
     * When calling this interface, ensure the following:
     * - You must back up any data on the disk that you want to save.
     *   > Data recovery is an irreversible operation. After you call this interface, the disk will revert to its state at the time the snapshot was created. Any data created between the snapshot creation time and the current time will be lost. Therefore, back up important data.
     * - You must shut down the cloud computer to which the disk belongs.
     *
     * @param request - ResetSnapshotRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetSnapshotResponse
     *
     * @param ResetSnapshotRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ResetSnapshotResponse
     */
    public function resetSnapshotWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->snapshotId) {
            @$query['SnapshotId'] = $request->snapshotId;
        }

        if (null !== $request->stopDesktop) {
            @$query['StopDesktop'] = $request->stopDesktop;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetSnapshot',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetSnapshotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Recovers disk data from a snapshot.
     *
     * @remarks
     * When calling this interface, ensure the following:
     * - You must back up any data on the disk that you want to save.
     *   > Data recovery is an irreversible operation. After you call this interface, the disk will revert to its state at the time the snapshot was created. Any data created between the snapshot creation time and the current time will be lost. Therefore, back up important data.
     * - You must shut down the cloud computer to which the disk belongs.
     *
     * @param request - ResetSnapshotRequest
     *
     * @returns ResetSnapshotResponse
     *
     * @param ResetSnapshotRequest $request
     *
     * @return ResetSnapshotResponse
     */
    public function resetSnapshot($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetSnapshotWithOptions($request, $runtime);
    }

    /**
     * Cancels the permissions for stream coordination operations.
     *
     * @param request - RevokeCoordinatePrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeCoordinatePrivilegeResponse
     *
     * @param RevokeCoordinatePrivilegeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return RevokeCoordinatePrivilegeResponse
     */
    public function revokeCoordinatePrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->coId) {
            @$query['CoId'] = $request->coId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userType) {
            @$query['UserType'] = $request->userType;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeCoordinatePrivilege',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeCoordinatePrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels the permissions for stream coordination operations.
     *
     * @param request - RevokeCoordinatePrivilegeRequest
     *
     * @returns RevokeCoordinatePrivilegeResponse
     *
     * @param RevokeCoordinatePrivilegeRequest $request
     *
     * @return RevokeCoordinatePrivilegeResponse
     */
    public function revokeCoordinatePrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeCoordinatePrivilegeWithOptions($request, $runtime);
    }

    /**
     * Executes a PowerShell or Bat script on one or more cloud computers that run Windows.
     *
     * @param request - RunCommandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RunCommandResponse
     *
     * @param RunCommandRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return RunCommandResponse
     */
    public function runCommandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->commandContent) {
            @$query['CommandContent'] = $request->commandContent;
        }

        if (null !== $request->commandRole) {
            @$query['CommandRole'] = $request->commandRole;
        }

        if (null !== $request->contentEncoding) {
            @$query['ContentEncoding'] = $request->contentEncoding;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->timeout) {
            @$query['Timeout'] = $request->timeout;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RunCommand',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RunCommandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes a PowerShell or Bat script on one or more cloud computers that run Windows.
     *
     * @param request - RunCommandRequest
     *
     * @returns RunCommandResponse
     *
     * @param RunCommandRequest $request
     *
     * @return RunCommandResponse
     */
    public function runCommand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->runCommandWithOptions($request, $runtime);
    }

    /**
     * Sends a created Elastic Desktop Service management message.
     *
     * @remarks
     * This operation sends a created management message. The message body, client type, recipients, and business type all use the saved configurations. Each call processes only one MessageId.
     * - The message must belong to the current Alibaba Cloud account. Messages in the Init, Pushing, Expired, Deleting, or Failed state cannot be sent. Only messages in the Published state can be sent.
     * - Before the request is accepted, the system checks the number of Pushing messages of the same message type under the current account. If there are 5 or more such messages, the request is rejected. The count is not split by business channel.
     * - Regular notifications and wallpaper messages are pushed through asynchronous tasks. For the OPERATIONAL type, only the publish status is updated. Messages configured for scheduled sending retain their original schedules and are not immediately triggered by this operation.
     * - A Success value of true indicates that the request is accepted, but it does not mean that all recipients have received the message. Published indicates that the message is published or the server-side push processing is complete, and it is not a delivery confirmation for each individual target.
     *
     * @param request - SendConsoleMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendConsoleMessageResponse
     *
     * @param SendConsoleMessageRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return SendConsoleMessageResponse
     */
    public function sendConsoleMessageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->messageId) {
            @$query['MessageId'] = $request->messageId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendConsoleMessage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendConsoleMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a created Elastic Desktop Service management message.
     *
     * @remarks
     * This operation sends a created management message. The message body, client type, recipients, and business type all use the saved configurations. Each call processes only one MessageId.
     * - The message must belong to the current Alibaba Cloud account. Messages in the Init, Pushing, Expired, Deleting, or Failed state cannot be sent. Only messages in the Published state can be sent.
     * - Before the request is accepted, the system checks the number of Pushing messages of the same message type under the current account. If there are 5 or more such messages, the request is rejected. The count is not split by business channel.
     * - Regular notifications and wallpaper messages are pushed through asynchronous tasks. For the OPERATIONAL type, only the publish status is updated. Messages configured for scheduled sending retain their original schedules and are not immediately triggered by this operation.
     * - A Success value of true indicates that the request is accepted, but it does not mean that all recipients have received the message. Published indicates that the message is published or the server-side push processing is complete, and it is not a delivery confirmation for each individual target.
     *
     * @param request - SendConsoleMessageRequest
     *
     * @returns SendConsoleMessageResponse
     *
     * @param SendConsoleMessageRequest $request
     *
     * @return SendConsoleMessageResponse
     */
    public function sendConsoleMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendConsoleMessageWithOptions($request, $runtime);
    }

    /**
     * Retrieves a verification code required when adding a premium office network to a Cloud Enterprise Network (CEN) instance that belongs to a different Alibaba Cloud account.
     *
     * @remarks
     * <props="china">When adding a premium office network to a CEN instance that belongs to a different Alibaba Cloud account, call this operation first to obtain a verification code. After a successful call, the system sends the verification code to the phone number associated with the Alibaba Cloud account.
     * <props="intl">When adding a premium office network to a CEN instance that belongs to a different Alibaba Cloud account, call this operation first to obtain a verification code. After a successful call, the system sends the verification code to the email address associated with the Alibaba Cloud account.
     *
     * @param request - SendVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendVerifyCodeResponse
     *
     * @param SendVerifyCodeRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SendVerifyCodeResponse
     */
    public function sendVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extraInfo) {
            @$query['ExtraInfo'] = $request->extraInfo;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->verifyCodeAction) {
            @$query['VerifyCodeAction'] = $request->verifyCodeAction;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendVerifyCode',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a verification code required when adding a premium office network to a Cloud Enterprise Network (CEN) instance that belongs to a different Alibaba Cloud account.
     *
     * @remarks
     * <props="china">When adding a premium office network to a CEN instance that belongs to a different Alibaba Cloud account, call this operation first to obtain a verification code. After a successful call, the system sends the verification code to the phone number associated with the Alibaba Cloud account.
     * <props="intl">When adding a premium office network to a CEN instance that belongs to a different Alibaba Cloud account, call this operation first to obtain a verification code. After a successful call, the system sends the verification code to the email address associated with the Alibaba Cloud account.
     *
     * @param request - SendVerifyCodeRequest
     *
     * @returns SendVerifyCodeResponse
     *
     * @param SendVerifyCodeRequest $request
     *
     * @return SendVerifyCodeResponse
     */
    public function sendVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Sets an automatic scaling policy for multi-session cloud computers. Multi-session cloud computers allow multiple users to connect to the same cloud computer simultaneously, which reduces costs.
     *
     * @param request - SetDesktopGroupScaleTimerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDesktopGroupScaleTimerResponse
     *
     * @param SetDesktopGroupScaleTimerRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return SetDesktopGroupScaleTimerResponse
     */
    public function setDesktopGroupScaleTimerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->scaleTimerInfos) {
            @$query['ScaleTimerInfos'] = $request->scaleTimerInfos;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetDesktopGroupScaleTimer',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDesktopGroupScaleTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets an automatic scaling policy for multi-session cloud computers. Multi-session cloud computers allow multiple users to connect to the same cloud computer simultaneously, which reduces costs.
     *
     * @param request - SetDesktopGroupScaleTimerRequest
     *
     * @returns SetDesktopGroupScaleTimerResponse
     *
     * @param SetDesktopGroupScaleTimerRequest $request
     *
     * @return SetDesktopGroupScaleTimerResponse
     */
    public function setDesktopGroupScaleTimer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDesktopGroupScaleTimerWithOptions($request, $runtime);
    }

    /**
     * Configures a scheduled start, stop, restart, or reset task for a cloud computer share.
     *
     * @param request - SetDesktopGroupTimerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDesktopGroupTimerResponse
     *
     * @param SetDesktopGroupTimerRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SetDesktopGroupTimerResponse
     */
    public function setDesktopGroupTimerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cronExpression) {
            @$query['CronExpression'] = $request->cronExpression;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->force) {
            @$query['Force'] = $request->force;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resetType) {
            @$query['ResetType'] = $request->resetType;
        }

        if (null !== $request->timerType) {
            @$query['TimerType'] = $request->timerType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetDesktopGroupTimer',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDesktopGroupTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures a scheduled start, stop, restart, or reset task for a cloud computer share.
     *
     * @param request - SetDesktopGroupTimerRequest
     *
     * @returns SetDesktopGroupTimerResponse
     *
     * @param SetDesktopGroupTimerRequest $request
     *
     * @return SetDesktopGroupTimerResponse
     */
    public function setDesktopGroupTimer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDesktopGroupTimerWithOptions($request, $runtime);
    }

    /**
     * Sets the status of a scheduled task for a shared cloud computer, such as enabling or disabling the scheduled task.
     *
     * @param request - SetDesktopGroupTimerStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDesktopGroupTimerStatusResponse
     *
     * @param SetDesktopGroupTimerStatusRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return SetDesktopGroupTimerStatusResponse
     */
    public function setDesktopGroupTimerStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->timerType) {
            @$query['TimerType'] = $request->timerType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetDesktopGroupTimerStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDesktopGroupTimerStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the status of a scheduled task for a shared cloud computer, such as enabling or disabling the scheduled task.
     *
     * @param request - SetDesktopGroupTimerStatusRequest
     *
     * @returns SetDesktopGroupTimerStatusResponse
     *
     * @param SetDesktopGroupTimerStatusRequest $request
     *
     * @return SetDesktopGroupTimerStatusResponse
     */
    public function setDesktopGroupTimerStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDesktopGroupTimerStatusWithOptions($request, $runtime);
    }

    /**
     * Sets the maintenance mode for cloud computers.
     *
     * @remarks
     * If you need to perform maintenance operations on a cloud computer and want to prevent end users from connecting to and using the cloud computer during this period, you can switch it to maintenance mode.
     *
     * @param request - SetDesktopMaintenanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDesktopMaintenanceResponse
     *
     * @param SetDesktopMaintenanceRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SetDesktopMaintenanceResponse
     */
    public function setDesktopMaintenanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetDesktopMaintenance',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDesktopMaintenanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the maintenance mode for cloud computers.
     *
     * @remarks
     * If you need to perform maintenance operations on a cloud computer and want to prevent end users from connecting to and using the cloud computer during this period, you can switch it to maintenance mode.
     *
     * @param request - SetDesktopMaintenanceRequest
     *
     * @returns SetDesktopMaintenanceResponse
     *
     * @param SetDesktopMaintenanceRequest $request
     *
     * @return SetDesktopMaintenanceResponse
     */
    public function setDesktopMaintenance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDesktopMaintenanceWithOptions($request, $runtime);
    }

    /**
     * Enables or shuts down the single sign-on (SSO) feature for an AD-based office network.
     *
     * @remarks
     * This operation has the same function as [SetOfficeSiteSsoStatus](~~SetOfficeSiteSsoStatus~~). We recommend that you use the `SetOfficeSiteSsoStatus` operation.
     *
     * @param request - SetDirectorySsoStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDirectorySsoStatusResponse
     *
     * @param SetDirectorySsoStatusRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SetDirectorySsoStatusResponse
     */
    public function setDirectorySsoStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->enableSso) {
            @$query['EnableSso'] = $request->enableSso;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetDirectorySsoStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDirectorySsoStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or shuts down the single sign-on (SSO) feature for an AD-based office network.
     *
     * @remarks
     * This operation has the same function as [SetOfficeSiteSsoStatus](~~SetOfficeSiteSsoStatus~~). We recommend that you use the `SetOfficeSiteSsoStatus` operation.
     *
     * @param request - SetDirectorySsoStatusRequest
     *
     * @returns SetDirectorySsoStatusResponse
     *
     * @param SetDirectorySsoStatusRequest $request
     *
     * @return SetDirectorySsoStatusResponse
     */
    public function setDirectorySsoStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDirectorySsoStatusWithOptions($request, $runtime);
    }

    /**
     * Uploads metadata for a SAML 2.0-based identity provider (IdP).
     *
     * @param request - SetIdpMetadataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetIdpMetadataResponse
     *
     * @param SetIdpMetadataRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SetIdpMetadataResponse
     */
    public function setIdpMetadataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->idpMetadata) {
            @$query['IdpMetadata'] = $request->idpMetadata;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetIdpMetadata',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetIdpMetadataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads metadata for a SAML 2.0-based identity provider (IdP).
     *
     * @param request - SetIdpMetadataRequest
     *
     * @returns SetIdpMetadataResponse
     *
     * @param SetIdpMetadataRequest $request
     *
     * @return SetIdpMetadataResponse
     */
    public function setIdpMetadata($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setIdpMetadataWithOptions($request, $runtime);
    }

    /**
     * Enables or disables single sign-on (SSO) for an office network.
     *
     * @param request - SetOfficeSiteSsoStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetOfficeSiteSsoStatusResponse
     *
     * @param SetOfficeSiteSsoStatusRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SetOfficeSiteSsoStatusResponse
     */
    public function setOfficeSiteSsoStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->enableSso) {
            @$query['EnableSso'] = $request->enableSso;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetOfficeSiteSsoStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetOfficeSiteSsoStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables single sign-on (SSO) for an office network.
     *
     * @param request - SetOfficeSiteSsoStatusRequest
     *
     * @returns SetOfficeSiteSsoStatusResponse
     *
     * @param SetOfficeSiteSsoStatusRequest $request
     *
     * @return SetOfficeSiteSsoStatusResponse
     */
    public function setOfficeSiteSsoStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setOfficeSiteSsoStatusWithOptions($request, $runtime);
    }

    /**
     * Configures the directory blacklists and whitelists for the UPM feature.
     *
     * @param tmpReq - SetUserProfilePathRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetUserProfilePathRulesResponse
     *
     * @param SetUserProfilePathRulesRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return SetUserProfilePathRulesResponse
     */
    public function setUserProfilePathRulesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SetUserProfilePathRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->userProfilePathRule) {
            $request->userProfilePathRuleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->userProfilePathRule, 'UserProfilePathRule', 'json');
        }

        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->userProfilePathRuleShrink) {
            @$query['UserProfilePathRule'] = $request->userProfilePathRuleShrink;
        }

        if (null !== $request->userProfileRuleType) {
            @$query['UserProfileRuleType'] = $request->userProfileRuleType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetUserProfilePathRules',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetUserProfilePathRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the directory blacklists and whitelists for the UPM feature.
     *
     * @param request - SetUserProfilePathRulesRequest
     *
     * @returns SetUserProfilePathRulesResponse
     *
     * @param SetUserProfilePathRulesRequest $request
     *
     * @return SetUserProfilePathRulesResponse
     */
    public function setUserProfilePathRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setUserProfilePathRulesWithOptions($request, $runtime);
    }

    /**
     * Starts one or more stopped cloud computers. After the operation is called successfully, the cloud computers enter the Running state.
     *
     * @remarks
     * The cloud computers must be in the Stopped state.
     *
     * @param request - StartDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartDesktopsResponse
     *
     * @param StartDesktopsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return StartDesktopsResponse
     */
    public function startDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts one or more stopped cloud computers. After the operation is called successfully, the cloud computers enter the Running state.
     *
     * @remarks
     * The cloud computers must be in the Stopped state.
     *
     * @param request - StartDesktopsRequest
     *
     * @returns StartDesktopsResponse
     *
     * @param StartDesktopsRequest $request
     *
     * @return StartDesktopsResponse
     */
    public function startDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startDesktopsWithOptions($request, $runtime);
    }

    /**
     * Starts the cloud computers in a cloud computer pool based on the region ID and the cloud computer pool ID.
     *
     * @param request - StartDesktopsInGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartDesktopsInGroupResponse
     *
     * @param StartDesktopsInGroupRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return StartDesktopsInGroupResponse
     */
    public function startDesktopsInGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartDesktopsInGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartDesktopsInGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts the cloud computers in a cloud computer pool based on the region ID and the cloud computer pool ID.
     *
     * @param request - StartDesktopsInGroupRequest
     *
     * @returns StartDesktopsInGroupResponse
     *
     * @param StartDesktopsInGroupRequest $request
     *
     * @return StartDesktopsInGroupResponse
     */
    public function startDesktopsInGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startDesktopsInGroupWithOptions($request, $runtime);
    }

    /**
     * Stops one or more running cloud computers. After the operation is called, the cloud computers enter the Stopped state.
     *
     * @remarks
     * The cloud computers must be in the Running state.
     *
     * @param request - StopDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDesktopsResponse
     *
     * @param StopDesktopsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return StopDesktopsResponse
     */
    public function stopDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->createSnapshot) {
            @$query['CreateSnapshot'] = $request->createSnapshot;
        }

        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->osUpdate) {
            @$query['OsUpdate'] = $request->osUpdate;
        }

        if (null !== $request->patchId) {
            @$query['PatchId'] = $request->patchId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->stoppedMode) {
            @$query['StoppedMode'] = $request->stoppedMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops one or more running cloud computers. After the operation is called, the cloud computers enter the Stopped state.
     *
     * @remarks
     * The cloud computers must be in the Running state.
     *
     * @param request - StopDesktopsRequest
     *
     * @returns StopDesktopsResponse
     *
     * @param StopDesktopsRequest $request
     *
     * @return StopDesktopsResponse
     */
    public function stopDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDesktopsWithOptions($request, $runtime);
    }

    /**
     * Stops multiple cloud computers in a specified cloud computer pool in a specified region.
     *
     * @param request - StopDesktopsInGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDesktopsInGroupResponse
     *
     * @param StopDesktopsInGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return StopDesktopsInGroupResponse
     */
    public function stopDesktopsInGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDesktopsInGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDesktopsInGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops multiple cloud computers in a specified cloud computer pool in a specified region.
     *
     * @param request - StopDesktopsInGroupRequest
     *
     * @returns StopDesktopsInGroupResponse
     *
     * @param StopDesktopsInGroupRequest $request
     *
     * @return StopDesktopsInGroupResponse
     */
    public function stopDesktopsInGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDesktopsInGroupWithOptions($request, $runtime);
    }

    /**
     * Stop a process that executes the Cloud Assistant script in one or more cloud computers.
     *
     * @remarks
     * When you stop a one-time execution of a command, the command continues to run on the cloud desktops where it has started to run, and will not run on the cloud desktops where it has not started to run.
     *
     * @param request - StopInvocationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopInvocationResponse
     *
     * @param StopInvocationRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return StopInvocationResponse
     */
    public function stopInvocationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->invokeId) {
            @$query['InvokeId'] = $request->invokeId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopInvocation',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopInvocationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stop a process that executes the Cloud Assistant script in one or more cloud computers.
     *
     * @remarks
     * When you stop a one-time execution of a command, the command continues to run on the cloud desktops where it has started to run, and will not run on the cloud desktops where it has not started to run.
     *
     * @param request - StopInvocationRequest
     *
     * @returns StopInvocationResponse
     *
     * @param StopInvocationRequest $request
     *
     * @return StopInvocationResponse
     */
    public function stopInvocation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopInvocationWithOptions($request, $runtime);
    }

    /**
     * Stops log delivery of file transfer logs from Elastic Desktop Service to Simple Log Service (SLS).
     *
     * @param request - StopPostTransferLogToSlsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopPostTransferLogToSlsResponse
     *
     * @param StopPostTransferLogToSlsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return StopPostTransferLogToSlsResponse
     */
    public function stopPostTransferLogToSlsWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'StopPostTransferLogToSls',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopPostTransferLogToSlsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops log delivery of file transfer logs from Elastic Desktop Service to Simple Log Service (SLS).
     *
     * @param request - StopPostTransferLogToSlsRequest
     *
     * @returns StopPostTransferLogToSlsResponse
     *
     * @param StopPostTransferLogToSlsRequest $request
     *
     * @return StopPostTransferLogToSlsResponse
     */
    public function stopPostTransferLogToSls($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopPostTransferLogToSlsWithOptions($request, $runtime);
    }

    /**
     * Stops the log delivery of Wuying Workspace user audit logs to Simple Log Service (SLS).
     *
     * @param request - StopPostUserAuditLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopPostUserAuditLogResponse
     *
     * @param StopPostUserAuditLogRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return StopPostUserAuditLogResponse
     */
    public function stopPostUserAuditLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->slsRegionId) {
            @$query['SlsRegionId'] = $request->slsRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopPostUserAuditLog',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopPostUserAuditLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the log delivery of Wuying Workspace user audit logs to Simple Log Service (SLS).
     *
     * @param request - StopPostUserAuditLogRequest
     *
     * @returns StopPostUserAuditLogResponse
     *
     * @param StopPostUserAuditLogRequest $request
     *
     * @return StopPostUserAuditLogResponse
     */
    public function stopPostUserAuditLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopPostUserAuditLogWithOptions($request, $runtime);
    }

    /**
     * Adds tags to specified cloud desktops. This makes it easier to filter and manage cloud desktops by tag.
     *
     * @remarks
     * If the specified TagKey already exists, the new TagValue overwrites the original TagValue.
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
            'version' => '2020-09-30',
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
     * Adds tags to specified cloud desktops. This makes it easier to filter and manage cloud desktops by tag.
     *
     * @remarks
     * If the specified TagKey already exists, the new TagValue overwrites the original TagValue.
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
     * Submits the approval result for a file transfer task.
     *
     * @param request - TransferTaskApprovalCallbackRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransferTaskApprovalCallbackResponse
     *
     * @param TransferTaskApprovalCallbackRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return TransferTaskApprovalCallbackResponse
     */
    public function transferTaskApprovalCallbackWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossBucketRegionId) {
            @$query['OssBucketRegionId'] = $request->ossBucketRegionId;
        }

        if (null !== $request->result) {
            @$query['Result'] = $request->result;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TransferTaskApprovalCallback',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransferTaskApprovalCallbackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits the approval result for a file transfer task.
     *
     * @param request - TransferTaskApprovalCallbackRequest
     *
     * @returns TransferTaskApprovalCallbackResponse
     *
     * @param TransferTaskApprovalCallbackRequest $request
     *
     * @return TransferTaskApprovalCallbackResponse
     */
    public function transferTaskApprovalCallback($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transferTaskApprovalCallbackWithOptions($request, $runtime);
    }

    /**
     * Unbinds configuration groups from resources.
     *
     * @param request - UnbindConfigGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindConfigGroupResponse
     *
     * @param UnbindConfigGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UnbindConfigGroupResponse
     */
    public function unbindConfigGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceInfos) {
            @$query['ResourceInfos'] = $request->resourceInfos;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindConfigGroup',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindConfigGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds configuration groups from resources.
     *
     * @param request - UnbindConfigGroupRequest
     *
     * @returns UnbindConfigGroupResponse
     *
     * @param UnbindConfigGroupRequest $request
     *
     * @return UnbindConfigGroupResponse
     */
    public function unbindConfigGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindConfigGroupWithOptions($request, $runtime);
    }

    /**
     * 解绑用户桌面.
     *
     * @param request - UnbindUserDesktopRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindUserDesktopResponse
     *
     * @param UnbindUserDesktopRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UnbindUserDesktopResponse
     */
    public function unbindUserDesktopWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopAgentIds) {
            @$query['DesktopAgentIds'] = $request->desktopAgentIds;
        }

        if (null !== $request->desktopGroupId) {
            @$query['DesktopGroupId'] = $request->desktopGroupId;
        }

        if (null !== $request->desktopIds) {
            @$query['DesktopIds'] = $request->desktopIds;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->force) {
            @$query['Force'] = $request->force;
        }

        if (null !== $request->reason) {
            @$query['Reason'] = $request->reason;
        }

        if (null !== $request->userDesktopIds) {
            @$query['UserDesktopIds'] = $request->userDesktopIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindUserDesktop',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindUserDesktopResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 解绑用户桌面.
     *
     * @param request - UnbindUserDesktopRequest
     *
     * @returns UnbindUserDesktopResponse
     *
     * @param UnbindUserDesktopRequest $request
     *
     * @return UnbindUserDesktopResponse
     */
    public function unbindUserDesktop($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindUserDesktopWithOptions($request, $runtime);
    }

    /**
     * Unlocks a virtual multi-factor authentication (MFA) device that is in the LOCKED state.
     *
     * @param request - UnlockVirtualMFADeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnlockVirtualMFADeviceResponse
     *
     * @param UnlockVirtualMFADeviceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UnlockVirtualMFADeviceResponse
     */
    public function unlockVirtualMFADeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnlockVirtualMFADevice',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnlockVirtualMFADeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unlocks a virtual multi-factor authentication (MFA) device that is in the LOCKED state.
     *
     * @param request - UnlockVirtualMFADeviceRequest
     *
     * @returns UnlockVirtualMFADeviceResponse
     *
     * @param UnlockVirtualMFADeviceRequest $request
     *
     * @return UnlockVirtualMFADeviceResponse
     */
    public function unlockVirtualMFADevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unlockVirtualMFADeviceWithOptions($request, $runtime);
    }

    /**
     * Removes tags from cloud computers. If a removed tag is not attached to any cloud computer, the tag is automatically deleted.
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
            'version' => '2020-09-30',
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
     * Removes tags from cloud computers. If a removed tag is not attached to any cloud computer, the tag is automatically deleted.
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
     * Enables or disables the auto-push feature for an image update task.
     *
     * @remarks
     * You can call this operation to manage each image update task. This operation is valid only when the auto-update switch in the image update module for global image updates is turned off. If the auto-update switch is turned on, the switches for each image update task are always turned on. If you want to turn on or off the auto-update switch, go to the Elastic Desktop Service console and choose **Operations > Image Updates** in the left-side navigation pane.
     *
     * @param request - UpdateFotaTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFotaTaskResponse
     *
     * @param UpdateFotaTaskRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateFotaTaskResponse
     */
    public function updateFotaTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->taskUid) {
            @$query['TaskUid'] = $request->taskUid;
        }

        if (null !== $request->userStatus) {
            @$query['UserStatus'] = $request->userStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFotaTask',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFotaTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables the auto-push feature for an image update task.
     *
     * @remarks
     * You can call this operation to manage each image update task. This operation is valid only when the auto-update switch in the image update module for global image updates is turned off. If the auto-update switch is turned on, the switches for each image update task are always turned on. If you want to turn on or off the auto-update switch, go to the Elastic Desktop Service console and choose **Operations > Image Updates** in the left-side navigation pane.
     *
     * @param request - UpdateFotaTaskRequest
     *
     * @returns UpdateFotaTaskResponse
     *
     * @param UpdateFotaTaskRequest $request
     *
     * @return UpdateFotaTaskResponse
     */
    public function updateFotaTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFotaTaskWithOptions($request, $runtime);
    }

    /**
     * Sets the peripheral driver switch status for a specified driver ownership type.
     *
     * @param request - UpdatePeripheralDriverSwitchStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePeripheralDriverSwitchStatusResponse
     *
     * @param UpdatePeripheralDriverSwitchStatusRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return UpdatePeripheralDriverSwitchStatusResponse
     */
    public function updatePeripheralDriverSwitchStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->driverOwnerType) {
            @$query['DriverOwnerType'] = $request->driverOwnerType;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePeripheralDriverSwitchStatus',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePeripheralDriverSwitchStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the peripheral driver switch status for a specified driver ownership type.
     *
     * @param request - UpdatePeripheralDriverSwitchStatusRequest
     *
     * @returns UpdatePeripheralDriverSwitchStatusResponse
     *
     * @param UpdatePeripheralDriverSwitchStatusRequest $request
     *
     * @return UpdatePeripheralDriverSwitchStatusResponse
     */
    public function updatePeripheralDriverSwitchStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePeripheralDriverSwitchStatusWithOptions($request, $runtime);
    }

    /**
     * Uploads a custom Windows image.
     *
     * @remarks
     * > Only Windows operating system images can be uploaded.
     *
     * @param request - UploadImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadImageResponse
     *
     * @param UploadImageRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UploadImageResponse
     */
    public function uploadImageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bootMode) {
            @$query['BootMode'] = $request->bootMode;
        }

        if (null !== $request->dataDiskSize) {
            @$query['DataDiskSize'] = $request->dataDiskSize;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->enableSecurityCheck) {
            @$query['EnableSecurityCheck'] = $request->enableSecurityCheck;
        }

        if (null !== $request->gpuCategory) {
            @$query['GpuCategory'] = $request->gpuCategory;
        }

        if (null !== $request->gpuDriverType) {
            @$query['GpuDriverType'] = $request->gpuDriverType;
        }

        if (null !== $request->imageName) {
            @$query['ImageName'] = $request->imageName;
        }

        if (null !== $request->licenseType) {
            @$query['LicenseType'] = $request->licenseType;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->ossObjectPath) {
            @$query['OssObjectPath'] = $request->ossObjectPath;
        }

        if (null !== $request->protocolType) {
            @$query['ProtocolType'] = $request->protocolType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->systemDiskSize) {
            @$query['SystemDiskSize'] = $request->systemDiskSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadImage',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a custom Windows image.
     *
     * @remarks
     * > Only Windows operating system images can be uploaded.
     *
     * @param request - UploadImageRequest
     *
     * @returns UploadImageResponse
     *
     * @param UploadImageRequest $request
     *
     * @return UploadImageResponse
     */
    public function uploadImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadImageWithOptions($request, $runtime);
    }

    /**
     * Verifies whether the Cloud Enterprise Network (CEN) instance ID and the associated Alibaba Cloud account ID are correct, and whether CIDR block conflicts exist between the instance routes and the office network IPv4 CIDR block.
     *
     * @param request - VerifyCenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyCenResponse
     *
     * @param VerifyCenRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return VerifyCenResponse
     */
    public function verifyCenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->cenOwnerId) {
            @$query['CenOwnerId'] = $request->cenOwnerId;
        }

        if (null !== $request->cidrBlock) {
            @$query['CidrBlock'] = $request->cidrBlock;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifyCen',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyCenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies whether the Cloud Enterprise Network (CEN) instance ID and the associated Alibaba Cloud account ID are correct, and whether CIDR block conflicts exist between the instance routes and the office network IPv4 CIDR block.
     *
     * @param request - VerifyCenRequest
     *
     * @returns VerifyCenResponse
     *
     * @param VerifyCenRequest $request
     *
     * @return VerifyCenResponse
     */
    public function verifyCen($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyCenWithOptions($request, $runtime);
    }

    /**
     * Wakes up cloud computers from hibernation.
     *
     * @remarks
     * You can wake up only cloud computers that are in the Hibernated state.
     *
     * @param request - WakeupDesktopsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WakeupDesktopsResponse
     *
     * @param WakeupDesktopsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return WakeupDesktopsResponse
     */
    public function wakeupDesktopsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desktopId) {
            @$query['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'WakeupDesktops',
            'version' => '2020-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WakeupDesktopsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Wakes up cloud computers from hibernation.
     *
     * @remarks
     * You can wake up only cloud computers that are in the Hibernated state.
     *
     * @param request - WakeupDesktopsRequest
     *
     * @returns WakeupDesktopsResponse
     *
     * @param WakeupDesktopsRequest $request
     *
     * @return WakeupDesktopsResponse
     */
    public function wakeupDesktops($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->wakeupDesktopsWithOptions($request, $runtime);
    }
}
