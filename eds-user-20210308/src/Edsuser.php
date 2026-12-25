<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\AttachUserLoginPolicyUserGroupsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\AttachUserLoginPolicyUserGroupsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\AuthorizeSaseRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\AuthorizeSaseResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\BatchDeleteUserPropertiesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\BatchDeleteUserPropertiesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\BatchSetDesktopManagerRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\BatchSetDesktopManagerResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\BatchSetUserPropertiesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\BatchSetUserPropertiesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CancelSaseTasksRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CancelSaseTasksResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ChangeUserPasswordRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ChangeUserPasswordResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CheckSasePermissionRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CheckSasePermissionResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CheckUsedPropertyRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CheckUsedPropertyResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CheckUsedPropertyValueRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CheckUsedPropertyValueResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateOrgRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateOrgResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreatePropertyRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreatePropertyResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateResourceGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateResourceGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\CreateUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DeleteResourceGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DeleteResourceGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DeleteSamlIdpMetadataRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DeleteSamlIdpMetadataResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DeleteUserPropertyValueRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DeleteUserPropertyValueResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeBoundRamUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeBoundRamUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeGroupsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeGroupsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeGroupUserRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeGroupUserResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeKeyContentRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeKeyContentResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeMfaDevicesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeMfaDevicesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeOrgByLayerRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeOrgByLayerResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeOrgsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeOrgsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeOrgsShrinkRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeResourceGroupsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeResourceGroupsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeThirdAppsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeThirdAppsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUserLoginPoliciesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUserLoginPoliciesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUserRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUserResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersBasicInfoByWyIdRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersBasicInfoByWyIdResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersBasicInfoRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersBasicInfoResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersShrinkRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DetachUserLoginPolicyUserGroupsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DetachUserLoginPolicyUserGroupsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\FileImportUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\FileImportUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\FilterUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\FilterUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\FilterUsersShrinkRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetAdUsersCountRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetAdUsersCountResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetManagerInfoByAuthCodeRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetManagerInfoByAuthCodeResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetTenantPasswordStrategyRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetTenantPasswordStrategyResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetUsersCountRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\GetUsersCountResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\InitTenantAliasRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\InitTenantAliasResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListAdOfficeSitesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListAdOfficeSitesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListPropertyRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListPropertyResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListPropertyValueRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListPropertyValueResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\LockMfaDeviceRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\LockMfaDeviceResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\LockUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\LockUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyIdpStatusRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyIdpStatusResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyLoginMethodStatusRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyLoginMethodStatusResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyOrgRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyOrgResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserBasicInfoRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserBasicInfoResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserLoginPolicyOrderRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserLoginPolicyOrderResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserPasswordExpireDaysRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserPasswordExpireDaysResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserPolicyBasicInfoRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserPolicyBasicInfoResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ModifyUserResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\MoveOrgRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\MoveOrgResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\MoveUserOrgRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\MoveUserOrgResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\OperateThirdAppSecretsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\OperateThirdAppSecretsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\PrepareMcpAuthorizationRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\PrepareMcpAuthorizationResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\PrepareMcpAuthorizationShrinkRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\QuerySyncStatusByAliUidRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\QuerySyncStatusByAliUidResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveMfaDeviceRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveMfaDeviceResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveOrgChildrenRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveOrgChildrenResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveOrgRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveOrgResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemovePropertyRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemovePropertyResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveThirdAppsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveThirdAppsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveUserLoginPoliciesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveUserLoginPoliciesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveWaIdsRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\RemoveWaIdsResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ResetUserPasswordRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ResetUserPasswordResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SetManagerUserRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SetManagerUserResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SetUserPropertiesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SetUserPropertiesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SetUserPropertyValueRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SetUserPropertyValueResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\StopSyncRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\StopSyncResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SwitchOfficeSiteLoginRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SwitchOfficeSiteLoginResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\SyncAllEduInfoResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\TransferResourcesIntoGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\TransferResourcesIntoGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\TransferResourcesOutofGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\TransferResourcesOutofGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\TransferUserResourcesRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\TransferUserResourcesResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UnlockMfaDeviceRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UnlockMfaDeviceResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UnlockUsersRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UnlockUsersResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UpdatePropertyRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UpdatePropertyResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UserBatchJoinGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UserBatchJoinGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UserBatchQuitGroupRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\UserBatchQuitGroupResponse;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\VerifyResourceOwnershipUniqueRequest;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\VerifyResourceOwnershipUniqueResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Edsuser extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'eds-user';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('eds-user', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Associates specified user groups with a specified logon policy.
     *
     * @param request - AttachUserLoginPolicyUserGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachUserLoginPolicyUserGroupsResponse
     *
     * @param AttachUserLoginPolicyUserGroupsRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return AttachUserLoginPolicyUserGroupsResponse
     */
    public function attachUserLoginPolicyUserGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->userGroupIds) {
            @$query['UserGroupIds'] = $request->userGroupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachUserLoginPolicyUserGroups',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachUserLoginPolicyUserGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates specified user groups with a specified logon policy.
     *
     * @param request - AttachUserLoginPolicyUserGroupsRequest
     *
     * @returns AttachUserLoginPolicyUserGroupsResponse
     *
     * @param AttachUserLoginPolicyUserGroupsRequest $request
     *
     * @return AttachUserLoginPolicyUserGroupsResponse
     */
    public function attachUserLoginPolicyUserGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachUserLoginPolicyUserGroupsWithOptions($request, $runtime);
    }

    /**
     * Grants SASE service authorization.
     *
     * @param request - AuthorizeSaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeSaseResponse
     *
     * @param AuthorizeSaseRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return AuthorizeSaseResponse
     */
    public function authorizeSaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeSase',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeSaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants SASE service authorization.
     *
     * @param request - AuthorizeSaseRequest
     *
     * @returns AuthorizeSaseResponse
     *
     * @param AuthorizeSaseRequest $request
     *
     * @return AuthorizeSaseResponse
     */
    public function authorizeSase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeSaseWithOptions($request, $runtime);
    }

    /**
     * Deletes custom user properties in batches.
     *
     * @param request - BatchDeleteUserPropertiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchDeleteUserPropertiesResponse
     *
     * @param BatchDeleteUserPropertiesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return BatchDeleteUserPropertiesResponse
     */
    public function batchDeleteUserPropertiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->properties) {
            @$query['Properties'] = $request->properties;
        }

        if (null !== $request->users) {
            @$query['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchDeleteUserProperties',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchDeleteUserPropertiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes custom user properties in batches.
     *
     * @param request - BatchDeleteUserPropertiesRequest
     *
     * @returns BatchDeleteUserPropertiesResponse
     *
     * @param BatchDeleteUserPropertiesRequest $request
     *
     * @return BatchDeleteUserPropertiesResponse
     */
    public function batchDeleteUserProperties($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchDeleteUserPropertiesWithOptions($request, $runtime);
    }

    /**
     * Grants or revokes local administrator permissions on a cloud desktop for a convenience account.
     *
     * @remarks
     * A convenience account with local administrator permissions can install software or modify specific system settings on the cloud desktop.
     *
     * @param request - BatchSetDesktopManagerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchSetDesktopManagerResponse
     *
     * @param BatchSetDesktopManagerRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return BatchSetDesktopManagerResponse
     */
    public function batchSetDesktopManagerWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->isDesktopManager) {
            @$body['IsDesktopManager'] = $request->isDesktopManager;
        }

        if (null !== $request->users) {
            @$body['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchSetDesktopManager',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchSetDesktopManagerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants or revokes local administrator permissions on a cloud desktop for a convenience account.
     *
     * @remarks
     * A convenience account with local administrator permissions can install software or modify specific system settings on the cloud desktop.
     *
     * @param request - BatchSetDesktopManagerRequest
     *
     * @returns BatchSetDesktopManagerResponse
     *
     * @param BatchSetDesktopManagerRequest $request
     *
     * @return BatchSetDesktopManagerResponse
     */
    public function batchSetDesktopManager($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchSetDesktopManagerWithOptions($request, $runtime);
    }

    /**
     * Sets custom user properties in batches.
     *
     * @param request - BatchSetUserPropertiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchSetUserPropertiesResponse
     *
     * @param BatchSetUserPropertiesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return BatchSetUserPropertiesResponse
     */
    public function batchSetUserPropertiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->properties) {
            @$query['Properties'] = $request->properties;
        }

        if (null !== $request->users) {
            @$query['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchSetUserProperties',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchSetUserPropertiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets custom user properties in batches.
     *
     * @param request - BatchSetUserPropertiesRequest
     *
     * @returns BatchSetUserPropertiesResponse
     *
     * @param BatchSetUserPropertiesRequest $request
     *
     * @return BatchSetUserPropertiesResponse
     */
    public function batchSetUserProperties($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchSetUserPropertiesWithOptions($request, $runtime);
    }

    /**
     * Cancels SASE tasks.
     *
     * @param request - CancelSaseTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelSaseTasksResponse
     *
     * @param CancelSaseTasksRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CancelSaseTasksResponse
     */
    public function cancelSaseTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->taskIds) {
            @$query['TaskIds'] = $request->taskIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelSaseTasks',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelSaseTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels SASE tasks.
     *
     * @param request - CancelSaseTasksRequest
     *
     * @returns CancelSaseTasksResponse
     *
     * @param CancelSaseTasksRequest $request
     *
     * @return CancelSaseTasksResponse
     */
    public function cancelSaseTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelSaseTasksWithOptions($request, $runtime);
    }

    /**
     * Modifies the logon password of a user in administrator activation mode.
     *
     * @param request - ChangeUserPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeUserPasswordResponse
     *
     * @param ChangeUserPasswordRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ChangeUserPasswordResponse
     */
    public function changeUserPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->newPassword) {
            @$body['NewPassword'] = $request->newPassword;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeUserPassword',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeUserPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the logon password of a user in administrator activation mode.
     *
     * @param request - ChangeUserPasswordRequest
     *
     * @returns ChangeUserPasswordResponse
     *
     * @param ChangeUserPasswordRequest $request
     *
     * @return ChangeUserPasswordResponse
     */
    public function changeUserPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeUserPasswordWithOptions($request, $runtime);
    }

    /**
     * Queries whether the current caller has SASE service authorization.
     *
     * @param request - CheckSasePermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckSasePermissionResponse
     *
     * @param CheckSasePermissionRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CheckSasePermissionResponse
     */
    public function checkSasePermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'CheckSasePermission',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckSasePermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether the current caller has SASE service authorization.
     *
     * @param request - CheckSasePermissionRequest
     *
     * @returns CheckSasePermissionResponse
     *
     * @param CheckSasePermissionRequest $request
     *
     * @return CheckSasePermissionResponse
     */
    public function checkSasePermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkSasePermissionWithOptions($request, $runtime);
    }

    /**
     * Queries the number of convenience accounts associated with a specified custom property.
     *
     * @param request - CheckUsedPropertyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckUsedPropertyResponse
     *
     * @param CheckUsedPropertyRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CheckUsedPropertyResponse
     */
    public function checkUsedPropertyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->propertyId) {
            @$query['PropertyId'] = $request->propertyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckUsedProperty',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckUsedPropertyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of convenience accounts associated with a specified custom property.
     *
     * @param request - CheckUsedPropertyRequest
     *
     * @returns CheckUsedPropertyResponse
     *
     * @param CheckUsedPropertyRequest $request
     *
     * @return CheckUsedPropertyResponse
     */
    public function checkUsedProperty($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkUsedPropertyWithOptions($request, $runtime);
    }

    /**
     * Queries the number of convenience accounts associated with a specified custom property value.
     *
     * @param request - CheckUsedPropertyValueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckUsedPropertyValueResponse
     *
     * @param CheckUsedPropertyValueRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CheckUsedPropertyValueResponse
     */
    public function checkUsedPropertyValueWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->propertyId) {
            @$query['PropertyId'] = $request->propertyId;
        }

        if (null !== $request->propertyValueId) {
            @$query['PropertyValueId'] = $request->propertyValueId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckUsedPropertyValue',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckUsedPropertyValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of convenience accounts associated with a specified custom property value.
     *
     * @param request - CheckUsedPropertyValueRequest
     *
     * @returns CheckUsedPropertyValueResponse
     *
     * @param CheckUsedPropertyValueRequest $request
     *
     * @return CheckUsedPropertyValueResponse
     */
    public function checkUsedPropertyValue($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkUsedPropertyValueWithOptions($request, $runtime);
    }

    /**
     * Creates a user group.
     *
     * @param request - CreateGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGroupResponse
     *
     * @param CreateGroupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateGroupResponse
     */
    public function createGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->parentGroupId) {
            @$query['ParentGroupId'] = $request->parentGroupId;
        }

        if (null !== $request->solutionId) {
            @$query['SolutionId'] = $request->solutionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a user group.
     *
     * @param request - CreateGroupRequest
     *
     * @returns CreateGroupResponse
     *
     * @param CreateGroupRequest $request
     *
     * @return CreateGroupResponse
     */
    public function createGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGroupWithOptions($request, $runtime);
    }

    /**
     * Creates an organization.
     *
     * @param request - CreateOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOrgResponse
     *
     * @param CreateOrgRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return CreateOrgResponse
     */
    public function createOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->orgName) {
            @$query['OrgName'] = $request->orgName;
        }

        if (null !== $request->parentOrgId) {
            @$query['ParentOrgId'] = $request->parentOrgId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOrg',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an organization.
     *
     * @param request - CreateOrgRequest
     *
     * @returns CreateOrgResponse
     *
     * @param CreateOrgRequest $request
     *
     * @return CreateOrgResponse
     */
    public function createOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOrgWithOptions($request, $runtime);
    }

    /**
     * Creates a user property.
     *
     * @remarks
     * - You can create up to 10 different properties under an Alibaba Cloud account. Each property includes a property key (PropertyKey) and multiple property values (PropertyValue).
     * - You can add up to 50 different property values to a single property.
     *
     * @param request - CreatePropertyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePropertyResponse
     *
     * @param CreatePropertyRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreatePropertyResponse
     */
    public function createPropertyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->propertyKey) {
            @$body['PropertyKey'] = $request->propertyKey;
        }

        if (null !== $request->propertyValues) {
            @$body['PropertyValues'] = $request->propertyValues;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateProperty',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePropertyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a user property.
     *
     * @remarks
     * - You can create up to 10 different properties under an Alibaba Cloud account. Each property includes a property key (PropertyKey) and multiple property values (PropertyValue).
     * - You can add up to 50 different property values to a single property.
     *
     * @param request - CreatePropertyRequest
     *
     * @returns CreatePropertyResponse
     *
     * @param CreatePropertyRequest $request
     *
     * @return CreatePropertyResponse
     */
    public function createProperty($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPropertyWithOptions($request, $runtime);
    }

    /**
     * Creates a resource group.
     *
     * @remarks
     * The number of resource groups in each categorization is subject to the enterprise resource group quota limit. By default, a maximum of 20 resource groups are allowed for each categorization, but the quota limit configured for your enterprise may vary. If the quota limit is reached, the ExceedNumberQuota error is returned. You can invoke the DescribeResourceGroups operation to query the number of existing resource groups in the corresponding categorization.
     *
     * @param request - CreateResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResourceGroupResponse
     *
     * @param CreateResourceGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateResourceGroupResponse
     */
    public function createResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->enableAliyunResourceGroup) {
            @$query['EnableAliyunResourceGroup'] = $request->enableAliyunResourceGroup;
        }

        if (null !== $request->isResourceGroupWithOfficeSite) {
            @$query['IsResourceGroupWithOfficeSite'] = $request->isResourceGroupWithOfficeSite;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->resourceClassification) {
            @$query['ResourceClassification'] = $request->resourceClassification;
        }

        if (null !== $request->resourceGroupDescription) {
            @$query['ResourceGroupDescription'] = $request->resourceGroupDescription;
        }

        if (null !== $request->resourceGroupName) {
            @$query['ResourceGroupName'] = $request->resourceGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateResourceGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a resource group.
     *
     * @remarks
     * The number of resource groups in each categorization is subject to the enterprise resource group quota limit. By default, a maximum of 20 resource groups are allowed for each categorization, but the quota limit configured for your enterprise may vary. If the quota limit is reached, the ExceedNumberQuota error is returned. You can invoke the DescribeResourceGroups operation to query the number of existing resource groups in the corresponding categorization.
     *
     * @param request - CreateResourceGroupRequest
     *
     * @returns CreateResourceGroupResponse
     *
     * @param CreateResourceGroupRequest $request
     *
     * @return CreateResourceGroupResponse
     */
    public function createResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a convenience account for an end user.
     *
     * @remarks
     * <props="china">A convenience account is an account system dedicated to Wuying Workspace, which is suitable for simple scenarios where you do not want to connect to an enterprise Active Directory (AD). The information of a convenience account includes the username, email address, and phone number. The username is required, and you must specify at least one of the email address and phone number.
     * <props="intl">A convenience account is an account system dedicated to Wuying Workspace, which is suitable for simple scenarios where you do not want to connect to an enterprise Active Directory (AD). The information of a convenience account includes the username and email address, both of which are required.
     *
     * @param request - CreateUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUsersResponse
     *
     * @param CreateUsersRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateUsersResponse
     */
    public function createUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoLockTime) {
            @$query['AutoLockTime'] = $request->autoLockTime;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->isLocalAdmin) {
            @$query['IsLocalAdmin'] = $request->isLocalAdmin;
        }

        if (null !== $request->passwordExpireDays) {
            @$query['PasswordExpireDays'] = $request->passwordExpireDays;
        }

        $body = [];
        if (null !== $request->password) {
            @$body['Password'] = $request->password;
        }

        if (null !== $request->users) {
            @$body['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a convenience account for an end user.
     *
     * @remarks
     * <props="china">A convenience account is an account system dedicated to Wuying Workspace, which is suitable for simple scenarios where you do not want to connect to an enterprise Active Directory (AD). The information of a convenience account includes the username, email address, and phone number. The username is required, and you must specify at least one of the email address and phone number.
     * <props="intl">A convenience account is an account system dedicated to Wuying Workspace, which is suitable for simple scenarios where you do not want to connect to an enterprise Active Directory (AD). The information of a convenience account includes the username and email address, both of which are required.
     *
     * @param request - CreateUsersRequest
     *
     * @returns CreateUsersResponse
     *
     * @param CreateUsersRequest $request
     *
     * @return CreateUsersResponse
     */
    public function createUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUsersWithOptions($request, $runtime);
    }

    /**
     * Deletes a resource group.
     *
     * @param request - DeleteResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceGroupResponse
     *
     * @param DeleteResourceGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteResourceGroupResponse
     */
    public function deleteResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceGroupIds) {
            @$query['ResourceGroupIds'] = $request->resourceGroupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteResourceGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a resource group.
     *
     * @param request - DeleteResourceGroupRequest
     *
     * @returns DeleteResourceGroupResponse
     *
     * @param DeleteResourceGroupRequest $request
     *
     * @return DeleteResourceGroupResponse
     */
    public function deleteResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes the identity provider metadata of a specified SAML identity source.
     *
     * @param request - DeleteSamlIdpMetadataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSamlIdpMetadataResponse
     *
     * @param DeleteSamlIdpMetadataRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteSamlIdpMetadataResponse
     */
    public function deleteSamlIdpMetadataWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->idpId) {
            @$body['IdpId'] = $request->idpId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteSamlIdpMetadata',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSamlIdpMetadataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the identity provider metadata of a specified SAML identity source.
     *
     * @param request - DeleteSamlIdpMetadataRequest
     *
     * @returns DeleteSamlIdpMetadataResponse
     *
     * @param DeleteSamlIdpMetadataRequest $request
     *
     * @return DeleteSamlIdpMetadataResponse
     */
    public function deleteSamlIdpMetadata($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSamlIdpMetadataWithOptions($request, $runtime);
    }

    /**
     * Dissociates a user from a user property.
     *
     * @param request - DeleteUserPropertyValueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserPropertyValueResponse
     *
     * @param DeleteUserPropertyValueRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteUserPropertyValueResponse
     */
    public function deleteUserPropertyValueWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->propertyId) {
            @$body['PropertyId'] = $request->propertyId;
        }

        if (null !== $request->propertyValueId) {
            @$body['PropertyValueId'] = $request->propertyValueId;
        }

        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteUserPropertyValue',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteUserPropertyValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates a user from a user property.
     *
     * @param request - DeleteUserPropertyValueRequest
     *
     * @returns DeleteUserPropertyValueResponse
     *
     * @param DeleteUserPropertyValueRequest $request
     *
     * @return DeleteUserPropertyValueResponse
     */
    public function deleteUserPropertyValue($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteUserPropertyValueWithOptions($request, $runtime);
    }

    /**
     * Queries the list of bound RAM user IDs.
     *
     * @param request - DescribeBoundRamUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeBoundRamUsersResponse
     *
     * @param DescribeBoundRamUsersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeBoundRamUsersResponse
     */
    public function describeBoundRamUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeBoundRamUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeBoundRamUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of bound RAM user IDs.
     *
     * @param request - DescribeBoundRamUsersRequest
     *
     * @returns DescribeBoundRamUsersResponse
     *
     * @param DescribeBoundRamUsersRequest $request
     *
     * @return DescribeBoundRamUsersResponse
     */
    public function describeBoundRamUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeBoundRamUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the members of a user group.
     *
     * @param request - DescribeGroupUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGroupUserResponse
     *
     * @param DescribeGroupUserRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeGroupUserResponse
     */
    public function describeGroupUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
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

        if (null !== $request->solutionId) {
            @$query['SolutionId'] = $request->solutionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGroupUser',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGroupUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the members of a user group.
     *
     * @param request - DescribeGroupUserRequest
     *
     * @returns DescribeGroupUserResponse
     *
     * @param DescribeGroupUserRequest $request
     *
     * @return DescribeGroupUserResponse
     */
    public function describeGroupUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGroupUserWithOptions($request, $runtime);
    }

    /**
     * Queries user groups.
     *
     * @param request - DescribeGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGroupsResponse
     *
     * @param DescribeGroupsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeGroupsResponse
     */
    public function describeGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->excludeAttachedLoginPolicyGroups) {
            @$query['ExcludeAttachedLoginPolicyGroups'] = $request->excludeAttachedLoginPolicyGroups;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->idpId) {
            @$query['IdpId'] = $request->idpId;
        }

        if (null !== $request->loginPolicyId) {
            @$query['LoginPolicyId'] = $request->loginPolicyId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->solutionId) {
            @$query['SolutionId'] = $request->solutionId;
        }

        if (null !== $request->transferFileNeedApproval) {
            @$query['TransferFileNeedApproval'] = $request->transferFileNeedApproval;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGroups',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries user groups.
     *
     * @param request - DescribeGroupsRequest
     *
     * @returns DescribeGroupsResponse
     *
     * @param DescribeGroupsRequest $request
     *
     * @return DescribeGroupsResponse
     */
    public function describeGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the content of an API key.
     *
     * @param request - DescribeKeyContentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeKeyContentResponse
     *
     * @param DescribeKeyContentRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeKeyContentResponse
     */
    public function describeKeyContentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyId) {
            @$query['KeyId'] = $request->keyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeKeyContent',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeKeyContentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the content of an API key.
     *
     * @param request - DescribeKeyContentRequest
     *
     * @returns DescribeKeyContentResponse
     *
     * @param DescribeKeyContentRequest $request
     *
     * @return DescribeKeyContentResponse
     */
    public function describeKeyContent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeKeyContentWithOptions($request, $runtime);
    }

    /**
     * Queries the virtual MFA devices bound to convenience accounts.
     *
     * @param request - DescribeMfaDevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMfaDevicesResponse
     *
     * @param DescribeMfaDevicesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMfaDevicesResponse
     */
    public function describeMfaDevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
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

        if (null !== $request->serialNumbers) {
            @$query['SerialNumbers'] = $request->serialNumbers;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMfaDevices',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMfaDevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the virtual MFA devices bound to convenience accounts.
     *
     * @param request - DescribeMfaDevicesRequest
     *
     * @returns DescribeMfaDevicesResponse
     *
     * @param DescribeMfaDevicesRequest $request
     *
     * @return DescribeMfaDevicesResponse
     */
    public function describeMfaDevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMfaDevicesWithOptions($request, $runtime);
    }

    /**
     * Queries subordinate organizations.
     *
     * @param request - DescribeOrgByLayerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOrgByLayerResponse
     *
     * @param DescribeOrgByLayerRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeOrgByLayerResponse
     */
    public function describeOrgByLayerWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->orgName) {
            @$body['OrgName'] = $request->orgName;
        }

        if (null !== $request->parentOrgId) {
            @$body['ParentOrgId'] = $request->parentOrgId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeOrgByLayer',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOrgByLayerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries subordinate organizations.
     *
     * @param request - DescribeOrgByLayerRequest
     *
     * @returns DescribeOrgByLayerResponse
     *
     * @param DescribeOrgByLayerRequest $request
     *
     * @return DescribeOrgByLayerResponse
     */
    public function describeOrgByLayer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOrgByLayerWithOptions($request, $runtime);
    }

    /**
     * Queries the list of organizations.
     *
     * @remarks
     * Organizations use a tree structure. The root organization ID is org-aliyun-wy-org-id.
     *
     * @param tmpReq - DescribeOrgsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeOrgsResponse
     *
     * @param DescribeOrgsRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeOrgsResponse
     */
    public function describeOrgsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeOrgsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->showExtras) {
            $request->showExtrasShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->showExtras, 'ShowExtras', 'json');
        }

        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->includeOrgIds) {
            @$query['IncludeOrgIds'] = $request->includeOrgIds;
        }

        if (null !== $request->isQueryAllSubOrgs) {
            @$query['IsQueryAllSubOrgs'] = $request->isQueryAllSubOrgs;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orgName) {
            @$query['OrgName'] = $request->orgName;
        }

        if (null !== $request->parentOrgId) {
            @$query['ParentOrgId'] = $request->parentOrgId;
        }

        if (null !== $request->showExtrasShrink) {
            @$query['ShowExtras'] = $request->showExtrasShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeOrgs',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeOrgsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of organizations.
     *
     * @remarks
     * Organizations use a tree structure. The root organization ID is org-aliyun-wy-org-id.
     *
     * @param request - DescribeOrgsRequest
     *
     * @returns DescribeOrgsResponse
     *
     * @param DescribeOrgsRequest $request
     *
     * @return DescribeOrgsResponse
     */
    public function describeOrgs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeOrgsWithOptions($request, $runtime);
    }

    /**
     * Queries resource groups.
     *
     * @param request - DescribeResourceGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeResourceGroupsResponse
     *
     * @param DescribeResourceGroupsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeResourceGroupsResponse
     */
    public function describeResourceGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->aliyunResourceGroupIds) {
            @$query['AliyunResourceGroupIds'] = $request->aliyunResourceGroupIds;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->needContainResourceGroupWithOfficeSite) {
            @$query['NeedContainResourceGroupWithOfficeSite'] = $request->needContainResourceGroupWithOfficeSite;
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

        if (null !== $request->resourceClassification) {
            @$query['ResourceClassification'] = $request->resourceClassification;
        }

        if (null !== $request->resourceGroupIds) {
            @$query['ResourceGroupIds'] = $request->resourceGroupIds;
        }

        if (null !== $request->resourceGroupName) {
            @$query['ResourceGroupName'] = $request->resourceGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeResourceGroups',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeResourceGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries resource groups.
     *
     * @param request - DescribeResourceGroupsRequest
     *
     * @returns DescribeResourceGroupsResponse
     *
     * @param DescribeResourceGroupsRequest $request
     *
     * @return DescribeResourceGroupsResponse
     */
    public function describeResourceGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeResourceGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries applications.
     *
     * @param request - DescribeThirdAppsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeThirdAppsResponse
     *
     * @param DescribeThirdAppsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeThirdAppsResponse
     */
    public function describeThirdAppsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKeys) {
            @$query['AppKeys'] = $request->appKeys;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeThirdApps',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeThirdAppsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries applications.
     *
     * @param request - DescribeThirdAppsRequest
     *
     * @returns DescribeThirdAppsResponse
     *
     * @param DescribeThirdAppsRequest $request
     *
     * @return DescribeThirdAppsResponse
     */
    public function describeThirdApps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeThirdAppsWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of a user.
     *
     * @param request - DescribeUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserResponse
     *
     * @param DescribeUserRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeUserResponse
     */
    public function describeUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->requireExtraAttributes) {
            @$query['RequireExtraAttributes'] = $request->requireExtraAttributes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUser',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of a user.
     *
     * @param request - DescribeUserRequest
     *
     * @returns DescribeUserResponse
     *
     * @param DescribeUserRequest $request
     *
     * @return DescribeUserResponse
     */
    public function describeUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserWithOptions($request, $runtime);
    }

    /**
     * Queries logon policies.
     *
     * @param request - DescribeUserLoginPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserLoginPoliciesResponse
     *
     * @param DescribeUserLoginPoliciesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeUserLoginPoliciesResponse
     */
    public function describeUserLoginPoliciesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->policyIds) {
            @$query['PolicyIds'] = $request->policyIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUserLoginPolicies',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserLoginPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries logon policies.
     *
     * @param request - DescribeUserLoginPoliciesRequest
     *
     * @returns DescribeUserLoginPoliciesResponse
     *
     * @param DescribeUserLoginPoliciesRequest $request
     *
     * @return DescribeUserLoginPoliciesResponse
     */
    public function describeUserLoginPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserLoginPoliciesWithOptions($request, $runtime);
    }

    /**
     * Queries the information about convenience accounts, such as usernames, email addresses, and remarks.
     *
     * @param tmpReq - DescribeUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUsersResponse
     *
     * @param DescribeUsersRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeUsersResponse
     */
    public function describeUsersWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeUsersShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filterMap) {
            $request->filterMapShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filterMap, 'FilterMap', 'json');
        }

        if (null !== $tmpReq->filterWithAssignedResource) {
            $request->filterWithAssignedResourceShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filterWithAssignedResource, 'FilterWithAssignedResource', 'json');
        }

        if (null !== $tmpReq->filterWithAssignedResources) {
            $request->filterWithAssignedResourcesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filterWithAssignedResources, 'FilterWithAssignedResources', 'json');
        }

        if (null !== $tmpReq->showExtras) {
            $request->showExtrasShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->showExtras, 'ShowExtras', 'json');
        }

        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->filterMapShrink) {
            @$query['FilterMap'] = $request->filterMapShrink;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $body = [];
        if (null !== $request->bizType) {
            @$body['BizType'] = $request->bizType;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->excludeEndUserIds) {
            @$body['ExcludeEndUserIds'] = $request->excludeEndUserIds;
        }

        if (null !== $request->excludeGroupId) {
            @$body['ExcludeGroupId'] = $request->excludeGroupId;
        }

        if (null !== $request->filterWithAssignedResourceShrink) {
            @$body['FilterWithAssignedResource'] = $request->filterWithAssignedResourceShrink;
        }

        if (null !== $request->filterWithAssignedResourcesShrink) {
            @$body['FilterWithAssignedResources'] = $request->filterWithAssignedResourcesShrink;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->isQueryAllSubOrgs) {
            @$body['IsQueryAllSubOrgs'] = $request->isQueryAllSubOrgs;
        }

        if (null !== $request->orgId) {
            @$body['OrgId'] = $request->orgId;
        }

        if (null !== $request->showExtrasShrink) {
            @$body['ShowExtras'] = $request->showExtrasShrink;
        }

        if (null !== $request->solutionId) {
            @$body['SolutionId'] = $request->solutionId;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about convenience accounts, such as usernames, email addresses, and remarks.
     *
     * @param request - DescribeUsersRequest
     *
     * @returns DescribeUsersResponse
     *
     * @param DescribeUsersRequest $request
     *
     * @return DescribeUsersResponse
     */
    public function describeUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of users.
     *
     * @param request - DescribeUsersBasicInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUsersBasicInfoResponse
     *
     * @param DescribeUsersBasicInfoRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeUsersBasicInfoResponse
     */
    public function describeUsersBasicInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserIds) {
            @$query['EndUserIds'] = $request->endUserIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUsersBasicInfo',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUsersBasicInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of users.
     *
     * @param request - DescribeUsersBasicInfoRequest
     *
     * @returns DescribeUsersBasicInfoResponse
     *
     * @param DescribeUsersBasicInfoRequest $request
     *
     * @return DescribeUsersBasicInfoResponse
     */
    public function describeUsersBasicInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUsersBasicInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the basic user information by WyId.
     *
     * @param request - DescribeUsersBasicInfoByWyIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUsersBasicInfoByWyIdResponse
     *
     * @param DescribeUsersBasicInfoByWyIdRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeUsersBasicInfoByWyIdResponse
     */
    public function describeUsersBasicInfoByWyIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->wyIds) {
            @$query['WyIds'] = $request->wyIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUsersBasicInfoByWyId',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUsersBasicInfoByWyIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic user information by WyId.
     *
     * @param request - DescribeUsersBasicInfoByWyIdRequest
     *
     * @returns DescribeUsersBasicInfoByWyIdResponse
     *
     * @param DescribeUsersBasicInfoByWyIdRequest $request
     *
     * @return DescribeUsersBasicInfoByWyIdResponse
     */
    public function describeUsersBasicInfoByWyId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUsersBasicInfoByWyIdWithOptions($request, $runtime);
    }

    /**
     * Dissociates the specified user groups from the logon policy.
     *
     * @param request - DetachUserLoginPolicyUserGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachUserLoginPolicyUserGroupsResponse
     *
     * @param DetachUserLoginPolicyUserGroupsRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DetachUserLoginPolicyUserGroupsResponse
     */
    public function detachUserLoginPolicyUserGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->userGroupIds) {
            @$query['UserGroupIds'] = $request->userGroupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachUserLoginPolicyUserGroups',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachUserLoginPolicyUserGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates the specified user groups from the logon policy.
     *
     * @param request - DetachUserLoginPolicyUserGroupsRequest
     *
     * @returns DetachUserLoginPolicyUserGroupsResponse
     *
     * @param DetachUserLoginPolicyUserGroupsRequest $request
     *
     * @return DetachUserLoginPolicyUserGroupsResponse
     */
    public function detachUserLoginPolicyUserGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachUserLoginPolicyUserGroupsWithOptions($request, $runtime);
    }

    /**
     * Imports users from a file.
     *
     * @param request - FileImportUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FileImportUsersResponse
     *
     * @param FileImportUsersRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return FileImportUsersResponse
     */
    public function fileImportUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoLockTime) {
            @$body['AutoLockTime'] = $request->autoLockTime;
        }

        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->filePath) {
            @$body['FilePath'] = $request->filePath;
        }

        if (null !== $request->isLocalAdmin) {
            @$body['IsLocalAdmin'] = $request->isLocalAdmin;
        }

        if (null !== $request->ownerType) {
            @$body['OwnerType'] = $request->ownerType;
        }

        if (null !== $request->passwordExpireDays) {
            @$body['PasswordExpireDays'] = $request->passwordExpireDays;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FileImportUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FileImportUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Imports users from a file.
     *
     * @param request - FileImportUsersRequest
     *
     * @returns FileImportUsersResponse
     *
     * @param FileImportUsersRequest $request
     *
     * @return FileImportUsersResponse
     */
    public function fileImportUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->fileImportUsersWithOptions($request, $runtime);
    }

    /**
     * Queries convenience account information filtered by user property.
     *
     * @param tmpReq - FilterUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FilterUsersResponse
     *
     * @param FilterUsersRequest $tmpReq
     * @param RuntimeOptions     $runtime
     *
     * @return FilterUsersResponse
     */
    public function filterUsersWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new FilterUsersShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filterMap) {
            $request->filterMapShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filterMap, 'FilterMap', 'json');
        }

        if (null !== $tmpReq->orderParam) {
            $request->orderParamShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderParam, 'OrderParam', 'json');
        }

        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->excludeEndUserIds) {
            @$query['ExcludeEndUserIds'] = $request->excludeEndUserIds;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->filterMapShrink) {
            @$query['FilterMap'] = $request->filterMapShrink;
        }

        if (null !== $request->includeDesktopCount) {
            @$query['IncludeDesktopCount'] = $request->includeDesktopCount;
        }

        if (null !== $request->includeDesktopGroupCount) {
            @$query['IncludeDesktopGroupCount'] = $request->includeDesktopGroupCount;
        }

        if (null !== $request->includeEndUserIds) {
            @$query['IncludeEndUserIds'] = $request->includeEndUserIds;
        }

        if (null !== $request->includeOrgInfo) {
            @$query['IncludeOrgInfo'] = $request->includeOrgInfo;
        }

        if (null !== $request->includeSupportIdps) {
            @$query['IncludeSupportIdps'] = $request->includeSupportIdps;
        }

        if (null !== $request->isQueryAllSubOrgs) {
            @$query['IsQueryAllSubOrgs'] = $request->isQueryAllSubOrgs;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderParamShrink) {
            @$query['OrderParam'] = $request->orderParamShrink;
        }

        if (null !== $request->orgId) {
            @$query['OrgId'] = $request->orgId;
        }

        if (null !== $request->ownerType) {
            @$query['OwnerType'] = $request->ownerType;
        }

        if (null !== $request->propertyFilterParam) {
            @$query['PropertyFilterParam'] = $request->propertyFilterParam;
        }

        if (null !== $request->propertyKeyValueFilterParam) {
            @$query['PropertyKeyValueFilterParam'] = $request->propertyKeyValueFilterParam;
        }

        if (null !== $request->showExtras) {
            @$query['ShowExtras'] = $request->showExtras;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FilterUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FilterUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries convenience account information filtered by user property.
     *
     * @param request - FilterUsersRequest
     *
     * @returns FilterUsersResponse
     *
     * @param FilterUsersRequest $request
     *
     * @return FilterUsersResponse
     */
    public function filterUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->filterUsersWithOptions($request, $runtime);
    }

    /**
     * Retrieves the number of Active Directory (AD) users.
     *
     * @remarks
     * For security purposes, you can lock convenience accounts. Locked convenience users cannot log on to Wuying terminals and therefore cannot access any Wuying cloud resources.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query convenience account information. If the returned `Status` value is 0, the convenience account is not locked. If the `Status` value is 9, the convenience account is locked.
     *
     * @param request - GetAdUsersCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAdUsersCountResponse
     *
     * @param GetAdUsersCountRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetAdUsersCountResponse
     */
    public function getAdUsersCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $body = [];
        if (null !== $request->bizType) {
            @$body['BizType'] = $request->bizType;
        }

        if (null !== $request->solutionId) {
            @$body['SolutionId'] = $request->solutionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAdUsersCount',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAdUsersCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the number of Active Directory (AD) users.
     *
     * @remarks
     * For security purposes, you can lock convenience accounts. Locked convenience users cannot log on to Wuying terminals and therefore cannot access any Wuying cloud resources.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query convenience account information. If the returned `Status` value is 0, the convenience account is not locked. If the `Status` value is 9, the convenience account is locked.
     *
     * @param request - GetAdUsersCountRequest
     *
     * @returns GetAdUsersCountResponse
     *
     * @param GetAdUsersCountRequest $request
     *
     * @return GetAdUsersCountResponse
     */
    public function getAdUsersCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAdUsersCountWithOptions($request, $runtime);
    }

    /**
     * Retrieves the information of the currently logged-on administrator based on the authorization code.
     *
     * @param request - GetManagerInfoByAuthCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetManagerInfoByAuthCodeResponse
     *
     * @param GetManagerInfoByAuthCodeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetManagerInfoByAuthCodeResponse
     */
    public function getManagerInfoByAuthCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authCode) {
            @$query['AuthCode'] = $request->authCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetManagerInfoByAuthCode',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetManagerInfoByAuthCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information of the currently logged-on administrator based on the authorization code.
     *
     * @param request - GetManagerInfoByAuthCodeRequest
     *
     * @returns GetManagerInfoByAuthCodeResponse
     *
     * @param GetManagerInfoByAuthCodeRequest $request
     *
     * @return GetManagerInfoByAuthCodeResponse
     */
    public function getManagerInfoByAuthCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getManagerInfoByAuthCodeWithOptions($request, $runtime);
    }

    /**
     * Queries the password configuration of a tenant.
     *
     * @param request - GetTenantPasswordStrategyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTenantPasswordStrategyResponse
     *
     * @param GetTenantPasswordStrategyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetTenantPasswordStrategyResponse
     */
    public function getTenantPasswordStrategyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTenantPasswordStrategy',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTenantPasswordStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the password configuration of a tenant.
     *
     * @param request - GetTenantPasswordStrategyRequest
     *
     * @returns GetTenantPasswordStrategyResponse
     *
     * @param GetTenantPasswordStrategyRequest $request
     *
     * @return GetTenantPasswordStrategyResponse
     */
    public function getTenantPasswordStrategy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTenantPasswordStrategyWithOptions($request, $runtime);
    }

    /**
     * Retrieves the total number of Wuying convenience users.
     *
     * @remarks
     * For security purposes, you can lock convenience accounts. Locked convenience users cannot log on to Wuying terminals and therefore cannot access any Wuying cloud resources.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query convenience account information. If the `Status` value in the returned data is 0, the convenience account is not locked. If the `Status` value is 9, the convenience account is locked.
     *
     * @param request - GetUsersCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUsersCountResponse
     *
     * @param GetUsersCountRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetUsersCountResponse
     */
    public function getUsersCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $body = [];
        if (null !== $request->bizType) {
            @$body['BizType'] = $request->bizType;
        }

        if (null !== $request->solutionId) {
            @$body['SolutionId'] = $request->solutionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUsersCount',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUsersCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the total number of Wuying convenience users.
     *
     * @remarks
     * For security purposes, you can lock convenience accounts. Locked convenience users cannot log on to Wuying terminals and therefore cannot access any Wuying cloud resources.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query convenience account information. If the `Status` value in the returned data is 0, the convenience account is not locked. If the `Status` value is 9, the convenience account is locked.
     *
     * @param request - GetUsersCountRequest
     *
     * @returns GetUsersCountResponse
     *
     * @param GetUsersCountRequest $request
     *
     * @return GetUsersCountResponse
     */
    public function getUsersCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUsersCountWithOptions($request, $runtime);
    }

    /**
     * Initializes the organization ID.
     *
     * @param request - InitTenantAliasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InitTenantAliasResponse
     *
     * @param InitTenantAliasRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return InitTenantAliasResponse
     */
    public function initTenantAliasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InitTenantAlias',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return InitTenantAliasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initializes the organization ID.
     *
     * @param request - InitTenantAliasRequest
     *
     * @returns InitTenantAliasResponse
     *
     * @param InitTenantAliasRequest $request
     *
     * @return InitTenantAliasResponse
     */
    public function initTenantAlias($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->initTenantAliasWithOptions($request, $runtime);
    }

    /**
     * Queries all AD workspaces for a tenant.
     *
     * @param request - ListAdOfficeSitesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAdOfficeSitesResponse
     *
     * @param ListAdOfficeSitesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListAdOfficeSitesResponse
     */
    public function listAdOfficeSitesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAdOfficeSites',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAdOfficeSitesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all AD workspaces for a tenant.
     *
     * @param request - ListAdOfficeSitesRequest
     *
     * @returns ListAdOfficeSitesResponse
     *
     * @param ListAdOfficeSitesRequest $request
     *
     * @return ListAdOfficeSitesResponse
     */
    public function listAdOfficeSites($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAdOfficeSitesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of user properties under the current account.
     *
     * @param request - ListPropertyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPropertyResponse
     *
     * @param ListPropertyRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListPropertyResponse
     */
    public function listPropertyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProperty',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPropertyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of user properties under the current account.
     *
     * @param request - ListPropertyRequest
     *
     * @returns ListPropertyResponse
     *
     * @param ListPropertyRequest $request
     *
     * @return ListPropertyResponse
     */
    public function listProperty($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPropertyWithOptions($request, $runtime);
    }

    /**
     * Queries the list of property values for a specific user property.
     *
     * @param request - ListPropertyValueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPropertyValueResponse
     *
     * @param ListPropertyValueRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListPropertyValueResponse
     */
    public function listPropertyValueWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->propertyId) {
            @$query['PropertyId'] = $request->propertyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPropertyValue',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPropertyValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of property values for a specific user property.
     *
     * @param request - ListPropertyValueRequest
     *
     * @returns ListPropertyValueResponse
     *
     * @param ListPropertyValueRequest $request
     *
     * @return ListPropertyValueResponse
     */
    public function listPropertyValue($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPropertyValueWithOptions($request, $runtime);
    }

    /**
     * Locks the virtual MFA device bound to a convenience account.
     *
     * @remarks
     * After the device is locked, the status of the virtual MFA device changes to LOCKED. When the corresponding convenience account logs on to a Wuying terminal through an office network with MFA enabled, the logon fails because the MFA device cannot be authenticated. You can call [UnlockMfaDevice](~~UnlockMfaDevice~~) to unlock the device.
     *
     * @param request - LockMfaDeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LockMfaDeviceResponse
     *
     * @param LockMfaDeviceRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return LockMfaDeviceResponse
     */
    public function lockMfaDeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'LockMfaDevice',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LockMfaDeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Locks the virtual MFA device bound to a convenience account.
     *
     * @remarks
     * After the device is locked, the status of the virtual MFA device changes to LOCKED. When the corresponding convenience account logs on to a Wuying terminal through an office network with MFA enabled, the logon fails because the MFA device cannot be authenticated. You can call [UnlockMfaDevice](~~UnlockMfaDevice~~) to unlock the device.
     *
     * @param request - LockMfaDeviceRequest
     *
     * @returns LockMfaDeviceResponse
     *
     * @param LockMfaDeviceRequest $request
     *
     * @return LockMfaDeviceResponse
     */
    public function lockMfaDevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->lockMfaDeviceWithOptions($request, $runtime);
    }

    /**
     * Locks one or more convenience accounts. Locked convenience accounts cannot log on to cloud desktop terminals.
     *
     * @remarks
     * For security purposes, you can lock convenience accounts. Locked convenience users cannot log on to cloud desktop terminals and therefore cannot access any cloud desktop resources.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query convenience account information. If the `Status` value in the response is 0, the convenience account is not locked. If the `Status` value is 9, the convenience account is locked.
     *
     * @param request - LockUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LockUsersResponse
     *
     * @param LockUsersRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return LockUsersResponse
     */
    public function lockUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->logoutSession) {
            @$query['LogoutSession'] = $request->logoutSession;
        }

        $body = [];
        if (null !== $request->users) {
            @$body['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LockUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LockUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Locks one or more convenience accounts. Locked convenience accounts cannot log on to cloud desktop terminals.
     *
     * @remarks
     * For security purposes, you can lock convenience accounts. Locked convenience users cannot log on to cloud desktop terminals and therefore cannot access any cloud desktop resources.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query convenience account information. If the `Status` value in the response is 0, the convenience account is not locked. If the `Status` value is 9, the convenience account is locked.
     *
     * @param request - LockUsersRequest
     *
     * @returns LockUsersResponse
     *
     * @param LockUsersRequest $request
     *
     * @return LockUsersResponse
     */
    public function lockUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->lockUsersWithOptions($request, $runtime);
    }

    /**
     * Updates the name and description of a user group.
     *
     * @param request - ModifyGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGroupResponse
     *
     * @param ModifyGroupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ModifyGroupResponse
     */
    public function modifyGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->newGroupName) {
            @$query['NewGroupName'] = $request->newGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the name and description of a user group.
     *
     * @param request - ModifyGroupRequest
     *
     * @returns ModifyGroupResponse
     *
     * @param ModifyGroupRequest $request
     *
     * @return ModifyGroupResponse
     */
    public function modifyGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the status of an identity source.
     *
     * @param request - ModifyIdpStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyIdpStatusResponse
     *
     * @param ModifyIdpStatusRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ModifyIdpStatusResponse
     */
    public function modifyIdpStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->idpId) {
            @$query['IdpId'] = $request->idpId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyIdpStatus',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyIdpStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the status of an identity source.
     *
     * @param request - ModifyIdpStatusRequest
     *
     * @returns ModifyIdpStatusResponse
     *
     * @param ModifyIdpStatusRequest $request
     *
     * @return ModifyIdpStatusResponse
     */
    public function modifyIdpStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyIdpStatusWithOptions($request, $runtime);
    }

    /**
     * Enables or disables the logon method for a specified identity source.
     *
     * @param request - ModifyLoginMethodStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyLoginMethodStatusResponse
     *
     * @param ModifyLoginMethodStatusRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyLoginMethodStatusResponse
     */
    public function modifyLoginMethodStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->enable) {
            @$query['Enable'] = $request->enable;
        }

        if (null !== $request->idpId) {
            @$query['IdpId'] = $request->idpId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyLoginMethodStatus',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyLoginMethodStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables the logon method for a specified identity source.
     *
     * @param request - ModifyLoginMethodStatusRequest
     *
     * @returns ModifyLoginMethodStatusResponse
     *
     * @param ModifyLoginMethodStatusRequest $request
     *
     * @return ModifyLoginMethodStatusResponse
     */
    public function modifyLoginMethodStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyLoginMethodStatusWithOptions($request, $runtime);
    }

    /**
     * Updates an organization.
     *
     * @param request - ModifyOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyOrgResponse
     *
     * @param ModifyOrgRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return ModifyOrgResponse
     */
    public function modifyOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->orgId) {
            @$query['OrgId'] = $request->orgId;
        }

        if (null !== $request->orgName) {
            @$query['OrgName'] = $request->orgName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyOrg',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an organization.
     *
     * @param request - ModifyOrgRequest
     *
     * @returns ModifyOrgResponse
     *
     * @param ModifyOrgRequest $request
     *
     * @return ModifyOrgResponse
     */
    public function modifyOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyOrgWithOptions($request, $runtime);
    }

    /**
     * Updates the contact information of a convenience account.
     *
     * @param request - ModifyUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserResponse
     *
     * @param ModifyUserRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ModifyUserResponse
     */
    public function modifyUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->phone) {
            @$query['Phone'] = $request->phone;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyUser',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the contact information of a convenience account.
     *
     * @param request - ModifyUserRequest
     *
     * @returns ModifyUserResponse
     *
     * @param ModifyUserRequest $request
     *
     * @return ModifyUserResponse
     */
    public function modifyUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of a user.
     *
     * @param request - ModifyUserBasicInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserBasicInfoResponse
     *
     * @param ModifyUserBasicInfoRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyUserBasicInfoResponse
     */
    public function modifyUserBasicInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->phone) {
            @$query['Phone'] = $request->phone;
        }

        if (null !== $request->realNickName) {
            @$query['RealNickName'] = $request->realNickName;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyUserBasicInfo',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserBasicInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of a user.
     *
     * @param request - ModifyUserBasicInfoRequest
     *
     * @returns ModifyUserBasicInfoResponse
     *
     * @param ModifyUserBasicInfoRequest $request
     *
     * @return ModifyUserBasicInfoResponse
     */
    public function modifyUserBasicInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserBasicInfoWithOptions($request, $runtime);
    }

    /**
     * Modifies the order of logon policies. The request parameters provide the policy IDs arranged in the target order.
     *
     * @param request - ModifyUserLoginPolicyOrderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserLoginPolicyOrderResponse
     *
     * @param ModifyUserLoginPolicyOrderRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyUserLoginPolicyOrderResponse
     */
    public function modifyUserLoginPolicyOrderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->policyIds) {
            @$query['PolicyIds'] = $request->policyIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyUserLoginPolicyOrder',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserLoginPolicyOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the order of logon policies. The request parameters provide the policy IDs arranged in the target order.
     *
     * @param request - ModifyUserLoginPolicyOrderRequest
     *
     * @returns ModifyUserLoginPolicyOrderResponse
     *
     * @param ModifyUserLoginPolicyOrderRequest $request
     *
     * @return ModifyUserLoginPolicyOrderResponse
     */
    public function modifyUserLoginPolicyOrder($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserLoginPolicyOrderWithOptions($request, $runtime);
    }

    /**
     * Sets the password expiration period in days for the specified users in batches.
     *
     * @param request - ModifyUserPasswordExpireDaysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserPasswordExpireDaysResponse
     *
     * @param ModifyUserPasswordExpireDaysRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ModifyUserPasswordExpireDaysResponse
     */
    public function modifyUserPasswordExpireDaysWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->passwordExpireDays) {
            @$body['PasswordExpireDays'] = $request->passwordExpireDays;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyUserPasswordExpireDays',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserPasswordExpireDaysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the password expiration period in days for the specified users in batches.
     *
     * @param request - ModifyUserPasswordExpireDaysRequest
     *
     * @returns ModifyUserPasswordExpireDaysResponse
     *
     * @param ModifyUserPasswordExpireDaysRequest $request
     *
     * @return ModifyUserPasswordExpireDaysResponse
     */
    public function modifyUserPasswordExpireDays($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserPasswordExpireDaysWithOptions($request, $runtime);
    }

    /**
     * Modifies the logon policy.
     *
     * @param request - ModifyUserPolicyBasicInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyUserPolicyBasicInfoResponse
     *
     * @param ModifyUserPolicyBasicInfoRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyUserPolicyBasicInfoResponse
     */
    public function modifyUserPolicyBasicInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyUserPolicyBasicInfo',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyUserPolicyBasicInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the logon policy.
     *
     * @param request - ModifyUserPolicyBasicInfoRequest
     *
     * @returns ModifyUserPolicyBasicInfoResponse
     *
     * @param ModifyUserPolicyBasicInfoRequest $request
     *
     * @return ModifyUserPolicyBasicInfoResponse
     */
    public function modifyUserPolicyBasicInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyUserPolicyBasicInfoWithOptions($request, $runtime);
    }

    /**
     * Moves an organization.
     *
     * @param request - MoveOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveOrgResponse
     *
     * @param MoveOrgRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return MoveOrgResponse
     */
    public function moveOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->newParentOrgId) {
            @$body['NewParentOrgId'] = $request->newParentOrgId;
        }

        if (null !== $request->orgId) {
            @$body['OrgId'] = $request->orgId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MoveOrg',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves an organization.
     *
     * @param request - MoveOrgRequest
     *
     * @returns MoveOrgResponse
     *
     * @param MoveOrgRequest $request
     *
     * @return MoveOrgResponse
     */
    public function moveOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveOrgWithOptions($request, $runtime);
    }

    /**
     * Moves users to the target organizational structure.
     *
     * @param request - MoveUserOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveUserOrgResponse
     *
     * @param MoveUserOrgRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return MoveUserOrgResponse
     */
    public function moveUserOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->orgId) {
            @$body['OrgId'] = $request->orgId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MoveUserOrg',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveUserOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves users to the target organizational structure.
     *
     * @param request - MoveUserOrgRequest
     *
     * @returns MoveUserOrgResponse
     *
     * @param MoveUserOrgRequest $request
     *
     * @return MoveUserOrgResponse
     */
    public function moveUserOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveUserOrgWithOptions($request, $runtime);
    }

    /**
     * Processes keys.
     *
     * @param request - OperateThirdAppSecretsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateThirdAppSecretsResponse
     *
     * @param OperateThirdAppSecretsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return OperateThirdAppSecretsResponse
     */
    public function operateThirdAppSecretsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->operateType) {
            @$query['OperateType'] = $request->operateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OperateThirdAppSecrets',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OperateThirdAppSecretsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Processes keys.
     *
     * @param request - OperateThirdAppSecretsRequest
     *
     * @returns OperateThirdAppSecretsResponse
     *
     * @param OperateThirdAppSecretsRequest $request
     *
     * @return OperateThirdAppSecretsResponse
     */
    public function operateThirdAppSecrets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->operateThirdAppSecretsWithOptions($request, $runtime);
    }

    /**
     * Prepares MCP delegated access authorization for cloud desktop pool resources for a specified end user. If the user does not exist, automatic creation of a convenience account is performed and a delegated access credential is issued.
     *
     * @param tmpReq - PrepareMcpAuthorizationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PrepareMcpAuthorizationResponse
     *
     * @param PrepareMcpAuthorizationRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return PrepareMcpAuthorizationResponse
     */
    public function prepareMcpAuthorizationWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new PrepareMcpAuthorizationShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resource) {
            $request->resourceShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resource, 'Resource', 'json');
        }

        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->expiration) {
            @$body['Expiration'] = $request->expiration;
        }

        if (null !== $request->resourceShrink) {
            @$body['Resource'] = $request->resourceShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PrepareMcpAuthorization',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PrepareMcpAuthorizationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Prepares MCP delegated access authorization for cloud desktop pool resources for a specified end user. If the user does not exist, automatic creation of a convenience account is performed and a delegated access credential is issued.
     *
     * @param request - PrepareMcpAuthorizationRequest
     *
     * @returns PrepareMcpAuthorizationResponse
     *
     * @param PrepareMcpAuthorizationRequest $request
     *
     * @return PrepareMcpAuthorizationResponse
     */
    public function prepareMcpAuthorization($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->prepareMcpAuthorizationWithOptions($request, $runtime);
    }

    /**
     * Queries the user synchronization status.
     *
     * @param request - QuerySyncStatusByAliUidRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySyncStatusByAliUidResponse
     *
     * @param QuerySyncStatusByAliUidRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return QuerySyncStatusByAliUidResponse
     */
    public function querySyncStatusByAliUidWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySyncStatusByAliUid',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySyncStatusByAliUidResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the user synchronization status.
     *
     * @param request - QuerySyncStatusByAliUidRequest
     *
     * @returns QuerySyncStatusByAliUidResponse
     *
     * @param QuerySyncStatusByAliUidRequest $request
     *
     * @return QuerySyncStatusByAliUidResponse
     */
    public function querySyncStatusByAliUid($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySyncStatusByAliUidWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more user groups. Batch operations are supported.
     *
     * @param request - RemoveGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveGroupResponse
     *
     * @param RemoveGroupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return RemoveGroupResponse
     */
    public function removeGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more user groups. Batch operations are supported.
     *
     * @param request - RemoveGroupRequest
     *
     * @returns RemoveGroupResponse
     *
     * @param RemoveGroupRequest $request
     *
     * @return RemoveGroupResponse
     */
    public function removeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes the virtual MFA device bound to a convenience user.
     *
     * @remarks
     * Deleting the virtual MFA device bound to a convenience user unbinds the MFA device, which is equivalent to resetting or disabling the MFA device. The convenience user must bind a new virtual MFA device when logging on to the Wuying terminal.
     *
     * @param request - RemoveMfaDeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveMfaDeviceResponse
     *
     * @param RemoveMfaDeviceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RemoveMfaDeviceResponse
     */
    public function removeMfaDeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveMfaDevice',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveMfaDeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the virtual MFA device bound to a convenience user.
     *
     * @remarks
     * Deleting the virtual MFA device bound to a convenience user unbinds the MFA device, which is equivalent to resetting or disabling the MFA device. The convenience user must bind a new virtual MFA device when logging on to the Wuying terminal.
     *
     * @param request - RemoveMfaDeviceRequest
     *
     * @returns RemoveMfaDeviceResponse
     *
     * @param RemoveMfaDeviceRequest $request
     *
     * @return RemoveMfaDeviceResponse
     */
    public function removeMfaDevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeMfaDeviceWithOptions($request, $runtime);
    }

    /**
     * Removes an organization.
     *
     * @param request - RemoveOrgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveOrgResponse
     *
     * @param RemoveOrgRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return RemoveOrgResponse
     */
    public function removeOrgWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->orgId) {
            @$body['OrgId'] = $request->orgId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveOrg',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveOrgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an organization.
     *
     * @param request - RemoveOrgRequest
     *
     * @returns RemoveOrgResponse
     *
     * @param RemoveOrgRequest $request
     *
     * @return RemoveOrgResponse
     */
    public function removeOrg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeOrgWithOptions($request, $runtime);
    }

    /**
     * Removes an organization and its child organizations.
     *
     * @param request - RemoveOrgChildrenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveOrgChildrenResponse
     *
     * @param RemoveOrgChildrenRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RemoveOrgChildrenResponse
     */
    public function removeOrgChildrenWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->orgId) {
            @$body['OrgId'] = $request->orgId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveOrgChildren',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveOrgChildrenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an organization and its child organizations.
     *
     * @param request - RemoveOrgChildrenRequest
     *
     * @returns RemoveOrgChildrenResponse
     *
     * @param RemoveOrgChildrenRequest $request
     *
     * @return RemoveOrgChildrenResponse
     */
    public function removeOrgChildren($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeOrgChildrenWithOptions($request, $runtime);
    }

    /**
     * Deletes a set of user properties.
     *
     * @param request - RemovePropertyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemovePropertyResponse
     *
     * @param RemovePropertyRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return RemovePropertyResponse
     */
    public function removePropertyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $body = [];
        if (null !== $request->propertyId) {
            @$body['PropertyId'] = $request->propertyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveProperty',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemovePropertyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a set of user properties.
     *
     * @param request - RemovePropertyRequest
     *
     * @returns RemovePropertyResponse
     *
     * @param RemovePropertyRequest $request
     *
     * @return RemovePropertyResponse
     */
    public function removeProperty($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removePropertyWithOptions($request, $runtime);
    }

    /**
     * Deletes an application.
     *
     * @param request - RemoveThirdAppsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveThirdAppsResponse
     *
     * @param RemoveThirdAppsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RemoveThirdAppsResponse
     */
    public function removeThirdAppsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKeys) {
            @$query['AppKeys'] = $request->appKeys;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveThirdApps',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveThirdAppsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an application.
     *
     * @param request - RemoveThirdAppsRequest
     *
     * @returns RemoveThirdAppsResponse
     *
     * @param RemoveThirdAppsRequest $request
     *
     * @return RemoveThirdAppsResponse
     */
    public function removeThirdApps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeThirdAppsWithOptions($request, $runtime);
    }

    /**
     * Deletes a logon policy.
     *
     * @param request - RemoveUserLoginPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserLoginPoliciesResponse
     *
     * @param RemoveUserLoginPoliciesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return RemoveUserLoginPoliciesResponse
     */
    public function removeUserLoginPoliciesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->policyIds) {
            @$query['PolicyIds'] = $request->policyIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserLoginPolicies',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserLoginPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a logon policy.
     *
     * @param request - RemoveUserLoginPoliciesRequest
     *
     * @returns RemoveUserLoginPoliciesResponse
     *
     * @param RemoveUserLoginPoliciesRequest $request
     *
     * @return RemoveUserLoginPoliciesResponse
     */
    public function removeUserLoginPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserLoginPoliciesWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more convenience users.
     *
     * @param request - RemoveUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUsersResponse
     *
     * @param RemoveUsersRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return RemoveUsersResponse
     */
    public function removeUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->unbindDesktops) {
            @$query['UnbindDesktops'] = $request->unbindDesktops;
        }

        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->users) {
            @$body['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more convenience users.
     *
     * @param request - RemoveUsersRequest
     *
     * @returns RemoveUsersResponse
     *
     * @param RemoveUsersRequest $request
     *
     * @return RemoveUsersResponse
     */
    public function removeUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUsersWithOptions($request, $runtime);
    }

    /**
     * Deletes an administrator.
     *
     * @param request - RemoveWaIdsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveWaIdsResponse
     *
     * @param RemoveWaIdsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return RemoveWaIdsResponse
     */
    public function removeWaIdsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->waIds) {
            @$query['WaIds'] = $request->waIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveWaIds',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveWaIdsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an administrator.
     *
     * @param request - RemoveWaIdsRequest
     *
     * @returns RemoveWaIdsResponse
     *
     * @param RemoveWaIdsRequest $request
     *
     * @return RemoveWaIdsResponse
     */
    public function removeWaIds($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeWaIdsWithOptions($request, $runtime);
    }

    /**
     * Resets the password of a convenience user, including generating a password reset token and sending a password reset email to the email address of the convenience user.
     *
     * @param request - ResetUserPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetUserPasswordResponse
     *
     * @param ResetUserPasswordRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ResetUserPasswordResponse
     */
    public function resetUserPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->notifyType) {
            @$body['NotifyType'] = $request->notifyType;
        }

        if (null !== $request->users) {
            @$body['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResetUserPassword',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetUserPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the password of a convenience user, including generating a password reset token and sending a password reset email to the email address of the convenience user.
     *
     * @param request - ResetUserPasswordRequest
     *
     * @returns ResetUserPasswordResponse
     *
     * @param ResetUserPasswordRequest $request
     *
     * @return ResetUserPasswordResponse
     */
    public function resetUserPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetUserPasswordWithOptions($request, $runtime);
    }

    /**
     * Sets the tenant administrator status for a specified convenience account.
     *
     * @param request - SetManagerUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetManagerUserResponse
     *
     * @param SetManagerUserRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SetManagerUserResponse
     */
    public function setManagerUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserId) {
            @$query['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->isTenantManager) {
            @$query['IsTenantManager'] = $request->isTenantManager;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetManagerUser',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetManagerUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the tenant administrator status for a specified convenience account.
     *
     * @param request - SetManagerUserRequest
     *
     * @returns SetManagerUserResponse
     *
     * @param SetManagerUserRequest $request
     *
     * @return SetManagerUserResponse
     */
    public function setManagerUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setManagerUserWithOptions($request, $runtime);
    }

    /**
     * Sets custom user property values.
     *
     * @param request - SetUserPropertiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetUserPropertiesResponse
     *
     * @param SetUserPropertiesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SetUserPropertiesResponse
     */
    public function setUserPropertiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->properties) {
            @$query['Properties'] = $request->properties;
        }

        $body = [];
        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        if (null !== $request->userName) {
            @$body['UserName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetUserProperties',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetUserPropertiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets custom user property values.
     *
     * @param request - SetUserPropertiesRequest
     *
     * @returns SetUserPropertiesResponse
     *
     * @param SetUserPropertiesRequest $request
     *
     * @return SetUserPropertiesResponse
     */
    public function setUserProperties($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setUserPropertiesWithOptions($request, $runtime);
    }

    /**
     * Associates a user property with a specified user.
     *
     * @param request - SetUserPropertyValueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetUserPropertyValueResponse
     *
     * @param SetUserPropertyValueRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SetUserPropertyValueResponse
     */
    public function setUserPropertyValueWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->propertyId) {
            @$body['PropertyId'] = $request->propertyId;
        }

        if (null !== $request->propertyValueId) {
            @$body['PropertyValueId'] = $request->propertyValueId;
        }

        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        if (null !== $request->userName) {
            @$body['UserName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetUserPropertyValue',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetUserPropertyValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates a user property with a specified user.
     *
     * @param request - SetUserPropertyValueRequest
     *
     * @returns SetUserPropertyValueResponse
     *
     * @param SetUserPropertyValueRequest $request
     *
     * @return SetUserPropertyValueResponse
     */
    public function setUserPropertyValue($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setUserPropertyValueWithOptions($request, $runtime);
    }

    /**
     * Stops a user synchronization task.
     *
     * @param request - StopSyncRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopSyncResponse
     *
     * @param StopSyncRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return StopSyncResponse
     */
    public function stopSyncWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->idpId) {
            @$query['IdpId'] = $request->idpId;
        }

        if (null !== $request->officeSiteId) {
            @$query['OfficeSiteId'] = $request->officeSiteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopSync',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a user synchronization task.
     *
     * @param request - StopSyncRequest
     *
     * @returns StopSyncResponse
     *
     * @param StopSyncRequest $request
     *
     * @return StopSyncResponse
     */
    public function stopSync($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopSyncWithOptions($request, $runtime);
    }

    /**
     * Enables or disables the workspace logon feature.
     *
     * @param request - SwitchOfficeSiteLoginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SwitchOfficeSiteLoginResponse
     *
     * @param SwitchOfficeSiteLoginRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SwitchOfficeSiteLoginResponse
     */
    public function switchOfficeSiteLoginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SwitchOfficeSiteLogin',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SwitchOfficeSiteLoginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables the workspace logon feature.
     *
     * @param request - SwitchOfficeSiteLoginRequest
     *
     * @returns SwitchOfficeSiteLoginResponse
     *
     * @param SwitchOfficeSiteLoginRequest $request
     *
     * @return SwitchOfficeSiteLoginResponse
     */
    public function switchOfficeSiteLogin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->switchOfficeSiteLoginWithOptions($request, $runtime);
    }

    /**
     * Synchronizes all education information.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncAllEduInfoResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return SyncAllEduInfoResponse
     */
    public function syncAllEduInfoWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'SyncAllEduInfo',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SyncAllEduInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes all education information.
     *
     * @returns SyncAllEduInfoResponse
     *
     * @return SyncAllEduInfoResponse
     */
    public function syncAllEduInfo()
    {
        $runtime = new RuntimeOptions([]);

        return $this->syncAllEduInfoWithOptions($runtime);
    }

    /**
     * Transfers resources to a resource group.
     *
     * @param request - TransferResourcesIntoGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransferResourcesIntoGroupResponse
     *
     * @param TransferResourcesIntoGroupRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return TransferResourcesIntoGroupResponse
     */
    public function transferResourcesIntoGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resources) {
            @$query['Resources'] = $request->resources;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TransferResourcesIntoGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransferResourcesIntoGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Transfers resources to a resource group.
     *
     * @param request - TransferResourcesIntoGroupRequest
     *
     * @returns TransferResourcesIntoGroupResponse
     *
     * @param TransferResourcesIntoGroupRequest $request
     *
     * @return TransferResourcesIntoGroupResponse
     */
    public function transferResourcesIntoGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transferResourcesIntoGroupWithOptions($request, $runtime);
    }

    /**
     * Moves resources out of a resource group.
     *
     * @param request - TransferResourcesOutofGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransferResourcesOutofGroupResponse
     *
     * @param TransferResourcesOutofGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return TransferResourcesOutofGroupResponse
     */
    public function transferResourcesOutofGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appRuleId) {
            @$query['AppRuleId'] = $request->appRuleId;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resources) {
            @$query['Resources'] = $request->resources;
        }

        if (null !== $request->targetResourceGroupId) {
            @$query['TargetResourceGroupId'] = $request->targetResourceGroupId;
        }

        if (null !== $request->timerId) {
            @$query['TimerId'] = $request->timerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TransferResourcesOutofGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransferResourcesOutofGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves resources out of a resource group.
     *
     * @param request - TransferResourcesOutofGroupRequest
     *
     * @returns TransferResourcesOutofGroupResponse
     *
     * @param TransferResourcesOutofGroupRequest $request
     *
     * @return TransferResourcesOutofGroupResponse
     */
    public function transferResourcesOutofGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transferResourcesOutofGroupWithOptions($request, $runtime);
    }

    /**
     * Transfers user resources.
     *
     * @param request - TransferUserResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransferUserResourcesResponse
     *
     * @param TransferUserResourcesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return TransferUserResourcesResponse
     */
    public function transferUserResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->sourceUser) {
            @$query['SourceUser'] = $request->sourceUser;
        }

        if (null !== $request->targetUser) {
            @$query['TargetUser'] = $request->targetUser;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TransferUserResources',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TransferUserResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Transfers user resources.
     *
     * @param request - TransferUserResourcesRequest
     *
     * @returns TransferUserResourcesResponse
     *
     * @param TransferUserResourcesRequest $request
     *
     * @return TransferUserResourcesResponse
     */
    public function transferUserResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->transferUserResourcesWithOptions($request, $runtime);
    }

    /**
     * Unlocks the virtual MFA device bound to a convenience account.
     *
     * @param request - UnlockMfaDeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnlockMfaDeviceResponse
     *
     * @param UnlockMfaDeviceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UnlockMfaDeviceResponse
     */
    public function unlockMfaDeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adDomain) {
            @$query['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->serialNumber) {
            @$query['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnlockMfaDevice',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnlockMfaDeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unlocks the virtual MFA device bound to a convenience account.
     *
     * @param request - UnlockMfaDeviceRequest
     *
     * @returns UnlockMfaDeviceResponse
     *
     * @param UnlockMfaDeviceRequest $request
     *
     * @return UnlockMfaDeviceResponse
     */
    public function unlockMfaDevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unlockMfaDeviceWithOptions($request, $runtime);
    }

    /**
     * Unlocks one or more convenience users. Unlocked convenience users can log on to Wuying terminals.
     *
     * @remarks
     * Locked convenience users cannot log on to Wuying terminals and therefore cannot access any Wuying cloud resources. To allow a convenience user to log on to a Wuying terminal, you must unlock the user first.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query the information of convenience users. If the `Status` parameter in the response is 0, the convenience user is not locked. If the `Status` parameter is 9, the convenience user is locked.
     *
     * @param request - UnlockUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnlockUsersResponse
     *
     * @param UnlockUsersRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UnlockUsersResponse
     */
    public function unlockUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoLockTime) {
            @$query['AutoLockTime'] = $request->autoLockTime;
        }

        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $body = [];
        if (null !== $request->users) {
            @$body['Users'] = $request->users;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnlockUsers',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnlockUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unlocks one or more convenience users. Unlocked convenience users can log on to Wuying terminals.
     *
     * @remarks
     * Locked convenience users cannot log on to Wuying terminals and therefore cannot access any Wuying cloud resources. To allow a convenience user to log on to a Wuying terminal, you must unlock the user first.
     * > You can call [DescribeUsers](https://help.aliyun.com/document_detail/283609.html) to query the information of convenience users. If the `Status` parameter in the response is 0, the convenience user is not locked. If the `Status` parameter is 9, the convenience user is locked.
     *
     * @param request - UnlockUsersRequest
     *
     * @returns UnlockUsersResponse
     *
     * @param UnlockUsersRequest $request
     *
     * @return UnlockUsersResponse
     */
    public function unlockUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unlockUsersWithOptions($request, $runtime);
    }

    /**
     * Updates user properties.
     *
     * @param request - UpdatePropertyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePropertyResponse
     *
     * @param UpdatePropertyRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdatePropertyResponse
     */
    public function updatePropertyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        $body = [];
        if (null !== $request->propertyId) {
            @$body['PropertyId'] = $request->propertyId;
        }

        if (null !== $request->propertyKey) {
            @$body['PropertyKey'] = $request->propertyKey;
        }

        if (null !== $request->propertyValues) {
            @$body['PropertyValues'] = $request->propertyValues;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateProperty',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePropertyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates user properties.
     *
     * @param request - UpdatePropertyRequest
     *
     * @returns UpdatePropertyResponse
     *
     * @param UpdatePropertyRequest $request
     *
     * @return UpdatePropertyResponse
     */
    public function updateProperty($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePropertyWithOptions($request, $runtime);
    }

    /**
     * Adds users to a user group in batches.
     *
     * @param request - UserBatchJoinGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UserBatchJoinGroupResponse
     *
     * @param UserBatchJoinGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UserBatchJoinGroupResponse
     */
    public function userBatchJoinGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UserBatchJoinGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UserBatchJoinGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds users to a user group in batches.
     *
     * @param request - UserBatchJoinGroupRequest
     *
     * @returns UserBatchJoinGroupResponse
     *
     * @param UserBatchJoinGroupRequest $request
     *
     * @return UserBatchJoinGroupResponse
     */
    public function userBatchJoinGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->userBatchJoinGroupWithOptions($request, $runtime);
    }

    /**
     * Removes multiple users from a user group.
     *
     * @param request - UserBatchQuitGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UserBatchQuitGroupResponse
     *
     * @param UserBatchQuitGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UserBatchQuitGroupResponse
     */
    public function userBatchQuitGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UserBatchQuitGroup',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UserBatchQuitGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes multiple users from a user group.
     *
     * @param request - UserBatchQuitGroupRequest
     *
     * @returns UserBatchQuitGroupResponse
     *
     * @param UserBatchQuitGroupRequest $request
     *
     * @return UserBatchQuitGroupResponse
     */
    public function userBatchQuitGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->userBatchQuitGroupWithOptions($request, $runtime);
    }

    /**
     * Checks whether the resource ownership in a resource group is unique.
     *
     * @param request - VerifyResourceOwnershipUniqueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyResourceOwnershipUniqueResponse
     *
     * @param VerifyResourceOwnershipUniqueRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return VerifyResourceOwnershipUniqueResponse
     */
    public function verifyResourceOwnershipUniqueWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessChannel) {
            @$query['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->resourceGroupIds) {
            @$query['ResourceGroupIds'] = $request->resourceGroupIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifyResourceOwnershipUnique',
            'version' => '2021-03-08',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyResourceOwnershipUniqueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether the resource ownership in a resource group is unique.
     *
     * @param request - VerifyResourceOwnershipUniqueRequest
     *
     * @returns VerifyResourceOwnershipUniqueResponse
     *
     * @param VerifyResourceOwnershipUniqueRequest $request
     *
     * @return VerifyResourceOwnershipUniqueResponse
     */
    public function verifyResourceOwnershipUnique($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyResourceOwnershipUniqueWithOptions($request, $runtime);
    }
}
