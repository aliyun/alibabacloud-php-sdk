<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eiamdeveloperapi\V20220225;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\AddUsersToGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\AddUsersToGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\AddUsersToGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\AddUserToOrganizationalUnitsHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\AddUserToOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\AddUserToOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateOrganizationalUnitHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateUserExclusiveCredentialHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateUserExclusiveCredentialRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateUserExclusiveCredentialResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\CreateUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteOrganizationalUnitHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DeleteUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DisableUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DisableUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\DisableUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\EnableUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\EnableUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\EnableUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\FetchOAuthAuthenticationTokenHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\FetchOAuthAuthenticationTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\FetchOAuthAuthenticationTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateDeviceCodeRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateDeviceCodeResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateJwtAuthenticationTokenHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateJwtAuthenticationTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateJwtAuthenticationTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateTokenByAuthorizationServerRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateTokenByAuthorizationServerResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GenerateTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetApplicationProvisioningScopeHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetApplicationProvisioningScopeRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetApplicationProvisioningScopeResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOAuthAuthorizationSessionHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOAuthAuthorizationSessionRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOAuthAuthorizationSessionResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOrganizationalUnitHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOrganizationalUnitIdByExternalIdHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOrganizationalUnitIdByExternalIdRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOrganizationalUnitIdByExternalIdResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByEmailHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByEmailRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByEmailResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByPhoneNumberHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByPhoneNumberRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByPhoneNumberResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByUserExternalIdHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByUserExternalIdRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByUserExternalIdResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByUsernameHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByUsernameRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserIdByUsernameResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserInfoHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserInfoRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserInfoResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\GetUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAssumableCloudAccountRolesHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAssumableCloudAccountRolesRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAssumableCloudAccountRolesResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAuthenticationTokensHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAuthenticationTokensRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAuthenticationTokensResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListGroupsForUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListGroupsForUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListGroupsForUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListGroupsHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListGroupsRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListGroupsResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListOrganizationalUnitParentIdsHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListOrganizationalUnitParentIdsRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListOrganizationalUnitParentIdsResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListOrganizationalUnitsHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListUsersForGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListUsersForGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListUsersForGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListUsersHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListUsersRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListUsersResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainCloudAccountRoleAccessCredentialHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainCloudAccountRoleAccessCredentialRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainCloudAccountRoleAccessCredentialResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainCredentialHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainCredentialRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainCredentialResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainJwtAuthenticationTokenByDerivedShortTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainJwtAuthenticationTokenByDerivedShortTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainJwtAuthenticationTokenHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainJwtAuthenticationTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ObtainJwtAuthenticationTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchOrganizationalUnitHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchOrganizationalUnitParentIdHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchOrganizationalUnitParentIdRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchOrganizationalUnitParentIdResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchUserHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchUserRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\PatchUserResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ReinstateAuthenticationTokenByConsumerHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ReinstateAuthenticationTokenByConsumerRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ReinstateAuthenticationTokenByConsumerResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ReinstateAuthenticationTokenHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ReinstateAuthenticationTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ReinstateAuthenticationTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RemoveUserFromOrganizationalUnitsHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RemoveUserFromOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RemoveUserFromOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RemoveUsersFromGroupHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RemoveUsersFromGroupRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RemoveUsersFromGroupResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeAuthenticationTokenByConsumerHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeAuthenticationTokenByConsumerRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeAuthenticationTokenByConsumerResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeAuthenticationTokenHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeAuthenticationTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeAuthenticationTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\RevokeTokenResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\SetUserPrimaryOrganizationalUnitHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\SetUserPrimaryOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\SetUserPrimaryOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\UpdateUserPasswordHeaders;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\UpdateUserPasswordRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\UpdateUserPasswordResponse;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ValidateAuthenticationTokenRequest;
use AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ValidateAuthenticationTokenResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Eiamdeveloperapi extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'Eiam-developerapi';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('eiam-developerapi', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/eiam-developerapi-20220225')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/eiam-developerapi-20220225') ?: 'u';
                    }
                } catch (\Exception $e) {
                }
            }
            if (!isset($this->_endpoint) || !$this->_endpoint) {
                $this->_attributeMap->key['endpointSource'] = 'u';
            } elseif ($this->_endpoint !== $_endpointSource) {
                $this->_attributeMap->key['endpointSource'] = 'l';
            } else {
                $this->_attributeMap->key['endpointSource'] = 'p';
            }
        }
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
     * Adds an EIAM account to multiple EIAM organizations as subordinate organizations. If the account already belongs to the specified organizations, no update is performed.
     *
     * @param request - AddUserToOrganizationalUnitsRequest
     * @param headers - AddUserToOrganizationalUnitsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToOrganizationalUnitsResponse
     *
     * @param string                              $instanceId
     * @param string                              $applicationId
     * @param string                              $userId
     * @param AddUserToOrganizationalUnitsRequest $request
     * @param AddUserToOrganizationalUnitsHeaders $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return AddUserToOrganizationalUnitsResponse
     */
    public function addUserToOrganizationalUnitsWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->organizationalUnitIds) {
            @$body['organizationalUnitIds'] = $request->organizationalUnitIds;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddUserToOrganizationalUnits',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/addUserToOrganizationalUnits',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AddUserToOrganizationalUnitsResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Adds an EIAM account to multiple EIAM organizations as subordinate organizations. If the account already belongs to the specified organizations, no update is performed.
     *
     * @param request - AddUserToOrganizationalUnitsRequest
     *
     * @returns AddUserToOrganizationalUnitsResponse
     *
     * @param string                              $instanceId
     * @param string                              $applicationId
     * @param string                              $userId
     * @param AddUserToOrganizationalUnitsRequest $request
     *
     * @return AddUserToOrganizationalUnitsResponse
     */
    public function addUserToOrganizationalUnits($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new AddUserToOrganizationalUnitsHeaders([]);

        return $this->addUserToOrganizationalUnitsWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Adds multiple EIAM accounts to an EIAM group. If an account already belongs to the group, no update is performed.
     *
     * @param request - AddUsersToGroupRequest
     * @param headers - AddUsersToGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUsersToGroupResponse
     *
     * @param string                 $instanceId
     * @param string                 $applicationId
     * @param string                 $groupId
     * @param AddUsersToGroupRequest $request
     * @param AddUsersToGroupHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return AddUsersToGroupResponse
     */
    public function addUsersToGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->userIds) {
            @$body['userIds'] = $request->userIds;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddUsersToGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups/' . Url::percentEncode($groupId) . '/actions/addUsersToGroup',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AddUsersToGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Adds multiple EIAM accounts to an EIAM group. If an account already belongs to the group, no update is performed.
     *
     * @param request - AddUsersToGroupRequest
     *
     * @returns AddUsersToGroupResponse
     *
     * @param string                 $instanceId
     * @param string                 $applicationId
     * @param string                 $groupId
     * @param AddUsersToGroupRequest $request
     *
     * @return AddUsersToGroupResponse
     */
    public function addUsersToGroup($instanceId, $applicationId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new AddUsersToGroupHeaders([]);

        return $this->addUsersToGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Creates a group.
     *
     * @param request - CreateGroupRequest
     * @param headers - CreateGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGroupResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param CreateGroupRequest $request
     * @param CreateGroupHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateGroupResponse
     */
    public function createGroupWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupExternalId) {
            @$body['groupExternalId'] = $request->groupExternalId;
        }

        if (null !== $request->groupName) {
            @$body['groupName'] = $request->groupName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Creates a group.
     *
     * @param request - CreateGroupRequest
     *
     * @returns CreateGroupResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param CreateGroupRequest $request
     *
     * @return CreateGroupResponse
     */
    public function createGroup($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateGroupHeaders([]);

        return $this->createGroupWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Creates an organizational unit under a specified organization.
     *
     * @param request - CreateOrganizationalUnitRequest
     * @param headers - CreateOrganizationalUnitHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOrganizationalUnitResponse
     *
     * @param string                          $instanceId
     * @param string                          $applicationId
     * @param CreateOrganizationalUnitRequest $request
     * @param CreateOrganizationalUnitHeaders $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateOrganizationalUnitResponse
     */
    public function createOrganizationalUnitWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->organizationalUnitExternalId) {
            @$body['organizationalUnitExternalId'] = $request->organizationalUnitExternalId;
        }

        if (null !== $request->organizationalUnitName) {
            @$body['organizationalUnitName'] = $request->organizationalUnitName;
        }

        if (null !== $request->parentId) {
            @$body['parentId'] = $request->parentId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOrganizationalUnit',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateOrganizationalUnitResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Creates an organizational unit under a specified organization.
     *
     * @param request - CreateOrganizationalUnitRequest
     *
     * @returns CreateOrganizationalUnitResponse
     *
     * @param string                          $instanceId
     * @param string                          $applicationId
     * @param CreateOrganizationalUnitRequest $request
     *
     * @return CreateOrganizationalUnitResponse
     */
    public function createOrganizationalUnit($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateOrganizationalUnitHeaders([]);

        return $this->createOrganizationalUnitWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Creates an EIAM account in a specified organization.
     *
     * @param request - CreateUserRequest
     * @param headers - CreateUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param CreateUserRequest $request
     * @param CreateUserHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateUserResponse
     */
    public function createUserWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customFields) {
            @$body['customFields'] = $request->customFields;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->email) {
            @$body['email'] = $request->email;
        }

        if (null !== $request->emailVerified) {
            @$body['emailVerified'] = $request->emailVerified;
        }

        if (null !== $request->password) {
            @$body['password'] = $request->password;
        }

        if (null !== $request->passwordInitializationConfig) {
            @$body['passwordInitializationConfig'] = $request->passwordInitializationConfig;
        }

        if (null !== $request->phoneNumber) {
            @$body['phoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->phoneNumberVerified) {
            @$body['phoneNumberVerified'] = $request->phoneNumberVerified;
        }

        if (null !== $request->phoneRegion) {
            @$body['phoneRegion'] = $request->phoneRegion;
        }

        if (null !== $request->primaryOrganizationalUnitId) {
            @$body['primaryOrganizationalUnitId'] = $request->primaryOrganizationalUnitId;
        }

        if (null !== $request->userExternalId) {
            @$body['userExternalId'] = $request->userExternalId;
        }

        if (null !== $request->username) {
            @$body['username'] = $request->username;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Creates an EIAM account in a specified organization.
     *
     * @param request - CreateUserRequest
     *
     * @returns CreateUserResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param CreateUserRequest $request
     *
     * @return CreateUserResponse
     */
    public function createUser($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateUserHeaders([]);

        return $this->createUserWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Creates an account-specific credential.
     *
     * @remarks
     * This API uses an access token issued by IDaaS for authentication and authorization.
     * Ensure that the access token has the permission to manage static credentials for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|credential:manage`.
     *
     * @param request - CreateUserExclusiveCredentialRequest
     * @param headers - CreateUserExclusiveCredentialHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserExclusiveCredentialResponse
     *
     * @param string                               $instanceId
     * @param CreateUserExclusiveCredentialRequest $request
     * @param CreateUserExclusiveCredentialHeaders $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return CreateUserExclusiveCredentialResponse
     */
    public function createUserExclusiveCredentialWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->credentialContent) {
            @$body['credentialContent'] = $request->credentialContent;
        }

        if (null !== $request->credentialExternalId) {
            @$body['credentialExternalId'] = $request->credentialExternalId;
        }

        if (null !== $request->credentialIdentifier) {
            @$body['credentialIdentifier'] = $request->credentialIdentifier;
        }

        if (null !== $request->credentialName) {
            @$body['credentialName'] = $request->credentialName;
        }

        if (null !== $request->credentialScenarioLabel) {
            @$body['credentialScenarioLabel'] = $request->credentialScenarioLabel;
        }

        if (null !== $request->credentialType) {
            @$body['credentialType'] = $request->credentialType;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->returnCiphertext) {
            @$body['returnCiphertext'] = $request->returnCiphertext;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateUserExclusiveCredential',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/credentials/_/actions/createUserExclusive',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateUserExclusiveCredentialResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Creates an account-specific credential.
     *
     * @remarks
     * This API uses an access token issued by IDaaS for authentication and authorization.
     * Ensure that the access token has the permission to manage static credentials for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|credential:manage`.
     *
     * @param request - CreateUserExclusiveCredentialRequest
     *
     * @returns CreateUserExclusiveCredentialResponse
     *
     * @param string                               $instanceId
     * @param CreateUserExclusiveCredentialRequest $request
     *
     * @return CreateUserExclusiveCredentialResponse
     */
    public function createUserExclusiveCredential($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateUserExclusiveCredentialHeaders([]);

        return $this->createUserExclusiveCredentialWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified group.
     *
     * @param request - DeleteGroupRequest
     * @param headers - DeleteGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGroupResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param string             $groupId
     * @param DeleteGroupRequest $request
     * @param DeleteGroupHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteGroupResponse
     */
    public function deleteGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups/' . Url::percentEncode($groupId) . '',
            'method' => 'DELETE',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Deletes a specified group.
     *
     * @param request - DeleteGroupRequest
     *
     * @returns DeleteGroupResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param string             $groupId
     * @param DeleteGroupRequest $request
     *
     * @return DeleteGroupResponse
     */
    public function deleteGroup($instanceId, $applicationId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteGroupHeaders([]);

        return $this->deleteGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified organizational unit.
     *
     * @param request - DeleteOrganizationalUnitRequest
     * @param headers - DeleteOrganizationalUnitHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOrganizationalUnitResponse
     *
     * @param string                          $instanceId
     * @param string                          $applicationId
     * @param string                          $organizationalUnitId
     * @param DeleteOrganizationalUnitRequest $request
     * @param DeleteOrganizationalUnitHeaders $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteOrganizationalUnitResponse
     */
    public function deleteOrganizationalUnitWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteOrganizationalUnit',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits/' . Url::percentEncode($organizationalUnitId) . '',
            'method' => 'DELETE',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteOrganizationalUnitResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Deletes a specified organizational unit.
     *
     * @param request - DeleteOrganizationalUnitRequest
     *
     * @returns DeleteOrganizationalUnitResponse
     *
     * @param string                          $instanceId
     * @param string                          $applicationId
     * @param string                          $organizationalUnitId
     * @param DeleteOrganizationalUnitRequest $request
     *
     * @return DeleteOrganizationalUnitResponse
     */
    public function deleteOrganizationalUnit($instanceId, $applicationId, $organizationalUnitId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteOrganizationalUnitHeaders([]);

        return $this->deleteOrganizationalUnitWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime);
    }

    /**
     * Deletes an EIAM account.
     *
     * @param request - DeleteUserRequest
     * @param headers - DeleteUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param string            $userId
     * @param DeleteUserRequest $request
     * @param DeleteUserHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteUserResponse
     */
    public function deleteUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '',
            'method' => 'DELETE',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Deletes an EIAM account.
     *
     * @param request - DeleteUserRequest
     *
     * @returns DeleteUserResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param string            $userId
     * @param DeleteUserRequest $request
     *
     * @return DeleteUserResponse
     */
    public function deleteUser($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteUserHeaders([]);

        return $this->deleteUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Disables an Employee Identity and Access Management (EIAM) account.
     *
     * @param request - DisableUserRequest
     * @param headers - DisableUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableUserResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param string             $userId
     * @param DisableUserRequest $request
     * @param DisableUserHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return DisableUserResponse
     */
    public function disableUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DisableUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/disable',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DisableUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Disables an Employee Identity and Access Management (EIAM) account.
     *
     * @param request - DisableUserRequest
     *
     * @returns DisableUserResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param string             $userId
     * @param DisableUserRequest $request
     *
     * @return DisableUserResponse
     */
    public function disableUser($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DisableUserHeaders([]);

        return $this->disableUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Enables a specified EIAM account.
     *
     * @param request - EnableUserRequest
     * @param headers - EnableUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableUserResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param string            $userId
     * @param EnableUserRequest $request
     * @param EnableUserHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return EnableUserResponse
     */
    public function enableUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'EnableUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/enable',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return EnableUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Enables a specified EIAM account.
     *
     * @param request - EnableUserRequest
     *
     * @returns EnableUserResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param string            $userId
     * @param EnableUserRequest $request
     *
     * @return EnableUserResponse
     */
    public function enableUser($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new EnableUserHeaders([]);

        return $this->enableUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a valid OAuth authentication token.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Make sure that the access token you pass has the functional authorization to access the built-in Privileged Access Management (PAM) application in IDaaS and obtain authentication tokens.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:obtain`.
     *
     * @param request - FetchOAuthAuthenticationTokenRequest
     * @param headers - FetchOAuthAuthenticationTokenHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FetchOAuthAuthenticationTokenResponse
     *
     * @param string                               $instanceId
     * @param FetchOAuthAuthenticationTokenRequest $request
     * @param FetchOAuthAuthenticationTokenHeaders $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return FetchOAuthAuthenticationTokenResponse
     */
    public function fetchOAuthAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->credentialProviderIdentifier) {
            @$body['credentialProviderIdentifier'] = $request->credentialProviderIdentifier;
        }

        if (null !== $request->customParameters) {
            @$body['customParameters'] = $request->customParameters;
        }

        if (null !== $request->forceAuthentication) {
            @$body['forceAuthentication'] = $request->forceAuthentication;
        }

        if (null !== $request->scope) {
            @$body['scope'] = $request->scope;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FetchOAuthAuthenticationToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/fetchOAuthAccessToken',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FetchOAuthAuthenticationTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves a valid OAuth authentication token.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Make sure that the access token you pass has the functional authorization to access the built-in Privileged Access Management (PAM) application in IDaaS and obtain authentication tokens.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:obtain`.
     *
     * @param request - FetchOAuthAuthenticationTokenRequest
     *
     * @returns FetchOAuthAuthenticationTokenResponse
     *
     * @param string                               $instanceId
     * @param FetchOAuthAuthenticationTokenRequest $request
     *
     * @return FetchOAuthAuthenticationTokenResponse
     */
    public function fetchOAuthAuthenticationToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FetchOAuthAuthenticationTokenHeaders([]);

        return $this->fetchOAuthAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Generates a device flow code.
     *
     * @param request - GenerateDeviceCodeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateDeviceCodeResponse
     *
     * @param string                    $instanceId
     * @param string                    $applicationId
     * @param GenerateDeviceCodeRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GenerateDeviceCodeResponse
     */
    public function generateDeviceCodeWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->scope) {
            @$query['scope'] = $request->scope;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateDeviceCode',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/oauth2/device/code',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateDeviceCodeResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Generates a device flow code.
     *
     * @param request - GenerateDeviceCodeRequest
     *
     * @returns GenerateDeviceCodeResponse
     *
     * @param string                    $instanceId
     * @param string                    $applicationId
     * @param GenerateDeviceCodeRequest $request
     *
     * @return GenerateDeviceCodeResponse
     */
    public function generateDeviceCode($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->generateDeviceCodeWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Generates a JWT authentication token.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Make sure that the passed access token has the functional authorization to access the built-in Privileged Access Management (PAM) application of IDaaS and obtain authentication tokens.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:obtain`.
     *
     * @param request - GenerateJwtAuthenticationTokenRequest
     * @param headers - GenerateJwtAuthenticationTokenHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateJwtAuthenticationTokenResponse
     *
     * @param string                                $instanceId
     * @param GenerateJwtAuthenticationTokenRequest $request
     * @param GenerateJwtAuthenticationTokenHeaders $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GenerateJwtAuthenticationTokenResponse
     */
    public function generateJwtAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->audiences) {
            @$body['audiences'] = $request->audiences;
        }

        if (null !== $request->credentialProviderIdentifier) {
            @$body['credentialProviderIdentifier'] = $request->credentialProviderIdentifier;
        }

        if (null !== $request->customClaims) {
            @$body['customClaims'] = $request->customClaims;
        }

        if (null !== $request->expiration) {
            @$body['expiration'] = $request->expiration;
        }

        if (null !== $request->includeDerivedShortToken) {
            @$body['includeDerivedShortToken'] = $request->includeDerivedShortToken;
        }

        if (null !== $request->issuer) {
            @$body['issuer'] = $request->issuer;
        }

        if (null !== $request->subject) {
            @$body['subject'] = $request->subject;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GenerateJwtAuthenticationToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/generateJwt',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateJwtAuthenticationTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Generates a JWT authentication token.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Make sure that the passed access token has the functional authorization to access the built-in Privileged Access Management (PAM) application of IDaaS and obtain authentication tokens.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:obtain`.
     *
     * @param request - GenerateJwtAuthenticationTokenRequest
     *
     * @returns GenerateJwtAuthenticationTokenResponse
     *
     * @param string                                $instanceId
     * @param GenerateJwtAuthenticationTokenRequest $request
     *
     * @return GenerateJwtAuthenticationTokenResponse
     */
    public function generateJwtAuthenticationToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GenerateJwtAuthenticationTokenHeaders([]);

        return $this->generateJwtAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Generates an access token for an application in a specified IDaaS EIAM instance by using credential information.
     *
     * @remarks
     * Supported grant types: authorization code, device flow, refresh token, client credentials, and password.
     * ### 1. Authorization code grant (Authorization Code)
     * Applicable scenario: Standard OAuth 2.0 authorization code flow, suitable for web applications with frontend interaction.
     * Call example:
     *  ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=authorization_code
     * &code={authorization_code}
     * &redirect_uri={redirect_uri}
     * &client_id={client_id}
     * &client_secret={client_secret}
     *  ```
     * Parameter description:
     * ● code: The authorization code obtained from the authorization endpoint.
     * ● redirect_uri: Must be the same as the redirect_uri used when obtaining the code.
     * ### 1.1 Authorization code grant for public clients
     * Applicable scenario: Suitable for applications that cannot securely store secrets, such as SPAs and native applications. In this flow, client_secret is not required, but the PKCE mechanism must be used. Call example:
     *  ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=authorization_code
     * &code={authorization_code}
     * &redirect_uri={redirect_uri}
     * &client_id={client_id}
     * &code_verifier={code_verifier}
     *  ```
     * Parameter description:
     * ● code_verifier: The verification key in the PKCE mechanism. It is generated by the client when initiating the authorization request and is used to derive the code_challenge. When exchanging the token, this value must be submitted as is and must match the value used to generate the code_challenge.
     * Java example for generating code_verifier and code_challenge:
     * ``` java
     * String codeVerifier = Base64.getUrlEncoder().withoutPadding().encodeToString(new SecureRandom().generateSeed(43));
     * String codeChallenge = Base64.getUrlEncoder().withoutPadding().encodeToString(java.security.MessageDigest.getInstance("SHA-256").digest(codeVerifier.getBytes()));
     * ```
     * ### 2. Device flow
     * Applicable scenario: Suitable for input-constrained devices such as TVs and IoT devices. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=urn:ietf:params:oauth:grant-type:device_code
     * &device_code={device_code}
     * &client_id={client_id}
     * &client_secret={client_secret}
     * ```
     * Obtaining the device code: You must first call `/oauth2/device/code` to obtain the device_code and user_code.
     * ### 2.1 Device flow for public clients
     * Applicable scenario: Suitable for public clients where interactive logon is inconvenient. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=urn:ietf:params:oauth:grant-type:device_code
     * &device_code={device_code}
     * &client_id={client_id}
     * ```
     * ### 3. Refresh token
     * Applicable scenario: Use a refresh_token to obtain a new access_token. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=refresh_token
     * &refresh_token={refresh_token}
     * &client_id={client_id}
     * &client_secret={client_secret}
     * ```
     * ### 4. Client credentials grant
     * Applicable scenario: Server-to-server authentication without user involvement. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=client_credentials
     * &client_id={client_id}
     * &client_secret={client_secret}
     * &scope={scope}
     * ```
     * ### 5. Password grant
     * Applicable scenario: Traditional username and password authentication (use with caution). Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=password
     * &username={username}
     * &password={password}
     * &client_id={client_id}
     * &scope={scope}
     * ```
     *
     * @param request - GenerateTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateTokenResponse
     *
     * @param string               $instanceId
     * @param string               $applicationId
     * @param GenerateTokenRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GenerateTokenResponse
     */
    public function generateTokenWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientId) {
            @$query['client_id'] = $request->clientId;
        }

        if (null !== $request->clientSecret) {
            @$query['client_secret'] = $request->clientSecret;
        }

        if (null !== $request->code) {
            @$query['code'] = $request->code;
        }

        if (null !== $request->codeVerifier) {
            @$query['code_verifier'] = $request->codeVerifier;
        }

        if (null !== $request->deviceCode) {
            @$query['device_code'] = $request->deviceCode;
        }

        if (null !== $request->exclusiveTag) {
            @$query['exclusive_tag'] = $request->exclusiveTag;
        }

        if (null !== $request->grantType) {
            @$query['grant_type'] = $request->grantType;
        }

        if (null !== $request->password) {
            @$query['password'] = $request->password;
        }

        if (null !== $request->redirectUri) {
            @$query['redirect_uri'] = $request->redirectUri;
        }

        if (null !== $request->refreshToken) {
            @$query['refresh_token'] = $request->refreshToken;
        }

        if (null !== $request->scope) {
            @$query['scope'] = $request->scope;
        }

        if (null !== $request->username) {
            @$query['username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/oauth2/token',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Generates an access token for an application in a specified IDaaS EIAM instance by using credential information.
     *
     * @remarks
     * Supported grant types: authorization code, device flow, refresh token, client credentials, and password.
     * ### 1. Authorization code grant (Authorization Code)
     * Applicable scenario: Standard OAuth 2.0 authorization code flow, suitable for web applications with frontend interaction.
     * Call example:
     *  ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=authorization_code
     * &code={authorization_code}
     * &redirect_uri={redirect_uri}
     * &client_id={client_id}
     * &client_secret={client_secret}
     *  ```
     * Parameter description:
     * ● code: The authorization code obtained from the authorization endpoint.
     * ● redirect_uri: Must be the same as the redirect_uri used when obtaining the code.
     * ### 1.1 Authorization code grant for public clients
     * Applicable scenario: Suitable for applications that cannot securely store secrets, such as SPAs and native applications. In this flow, client_secret is not required, but the PKCE mechanism must be used. Call example:
     *  ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=authorization_code
     * &code={authorization_code}
     * &redirect_uri={redirect_uri}
     * &client_id={client_id}
     * &code_verifier={code_verifier}
     *  ```
     * Parameter description:
     * ● code_verifier: The verification key in the PKCE mechanism. It is generated by the client when initiating the authorization request and is used to derive the code_challenge. When exchanging the token, this value must be submitted as is and must match the value used to generate the code_challenge.
     * Java example for generating code_verifier and code_challenge:
     * ``` java
     * String codeVerifier = Base64.getUrlEncoder().withoutPadding().encodeToString(new SecureRandom().generateSeed(43));
     * String codeChallenge = Base64.getUrlEncoder().withoutPadding().encodeToString(java.security.MessageDigest.getInstance("SHA-256").digest(codeVerifier.getBytes()));
     * ```
     * ### 2. Device flow
     * Applicable scenario: Suitable for input-constrained devices such as TVs and IoT devices. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=urn:ietf:params:oauth:grant-type:device_code
     * &device_code={device_code}
     * &client_id={client_id}
     * &client_secret={client_secret}
     * ```
     * Obtaining the device code: You must first call `/oauth2/device/code` to obtain the device_code and user_code.
     * ### 2.1 Device flow for public clients
     * Applicable scenario: Suitable for public clients where interactive logon is inconvenient. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=urn:ietf:params:oauth:grant-type:device_code
     * &device_code={device_code}
     * &client_id={client_id}
     * ```
     * ### 3. Refresh token
     * Applicable scenario: Use a refresh_token to obtain a new access_token. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=refresh_token
     * &refresh_token={refresh_token}
     * &client_id={client_id}
     * &client_secret={client_secret}
     * ```
     * ### 4. Client credentials grant
     * Applicable scenario: Server-to-server authentication without user involvement. Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=client_credentials
     * &client_id={client_id}
     * &client_secret={client_secret}
     * &scope={scope}
     * ```
     * ### 5. Password grant
     * Applicable scenario: Traditional username and password authentication (use with caution). Call example:
     * ```
     * POST /v2/{instanceId}/{applicationId}/oauth2/token
     * Content-Type: application/x-www-form-urlencoded
     * grant_type=password
     * &username={username}
     * &password={password}
     * &client_id={client_id}
     * &scope={scope}
     * ```
     *
     * @param request - GenerateTokenRequest
     *
     * @returns GenerateTokenResponse
     *
     * @param string               $instanceId
     * @param string               $applicationId
     * @param GenerateTokenRequest $request
     *
     * @return GenerateTokenResponse
     */
    public function generateToken($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->generateTokenWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Generates an application authentication token from the instance-level authorization server token endpoint.
     *
     * @param request - GenerateTokenByAuthorizationServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateTokenByAuthorizationServerResponse
     *
     * @param string                                    $instanceId
     * @param string                                    $authorizationServerId
     * @param GenerateTokenByAuthorizationServerRequest $request
     * @param string[]                                  $headers
     * @param RuntimeOptions                            $runtime
     *
     * @return GenerateTokenByAuthorizationServerResponse
     */
    public function generateTokenByAuthorizationServerWithOptions($instanceId, $authorizationServerId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialName) {
            @$query['application_federated_credential_name'] = $request->applicationFederatedCredentialName;
        }

        if (null !== $request->clientAssertion) {
            @$query['client_assertion'] = $request->clientAssertion;
        }

        if (null !== $request->clientAssertionType) {
            @$query['client_assertion_type'] = $request->clientAssertionType;
        }

        if (null !== $request->clientId) {
            @$query['client_id'] = $request->clientId;
        }

        if (null !== $request->clientSecret) {
            @$query['client_secret'] = $request->clientSecret;
        }

        if (null !== $request->clientX509) {
            @$query['client_x509'] = $request->clientX509;
        }

        if (null !== $request->clientX509Chain) {
            @$query['client_x509_chain'] = $request->clientX509Chain;
        }

        if (null !== $request->code) {
            @$query['code'] = $request->code;
        }

        if (null !== $request->codeVerifier) {
            @$query['code_verifier'] = $request->codeVerifier;
        }

        if (null !== $request->deviceCode) {
            @$query['device_code'] = $request->deviceCode;
        }

        if (null !== $request->grantType) {
            @$query['grant_type'] = $request->grantType;
        }

        if (null !== $request->password) {
            @$query['password'] = $request->password;
        }

        if (null !== $request->redirectUri) {
            @$query['redirect_uri'] = $request->redirectUri;
        }

        if (null !== $request->refreshToken) {
            @$query['refresh_token'] = $request->refreshToken;
        }

        if (null !== $request->scope) {
            @$query['scope'] = $request->scope;
        }

        if (null !== $request->username) {
            @$query['username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateTokenByAuthorizationServer',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authorizationServer/' . Url::percentEncode($authorizationServerId) . '/oauth2/token',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateTokenByAuthorizationServerResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Generates an application authentication token from the instance-level authorization server token endpoint.
     *
     * @param request - GenerateTokenByAuthorizationServerRequest
     *
     * @returns GenerateTokenByAuthorizationServerResponse
     *
     * @param string                                    $instanceId
     * @param string                                    $authorizationServerId
     * @param GenerateTokenByAuthorizationServerRequest $request
     *
     * @return GenerateTokenByAuthorizationServerResponse
     */
    public function generateTokenByAuthorizationServer($instanceId, $authorizationServerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->generateTokenByAuthorizationServerWithOptions($instanceId, $authorizationServerId, $request, $headers, $runtime);
    }

    /**
     * The GetApplicationProvisioningScope operation retrieves the synchronization scope of an application in a specific instance.
     *
     * @remarks
     * > - You can set the synchronization scope in Application Management in the IDaaS console. After you create an application, you have permission to call this API by default.
     *
     * @param request - GetApplicationProvisioningScopeRequest
     * @param headers - GetApplicationProvisioningScopeHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationProvisioningScopeResponse
     *
     * @param string                                 $instanceId
     * @param string                                 $applicationId
     * @param GetApplicationProvisioningScopeRequest $request
     * @param GetApplicationProvisioningScopeHeaders $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return GetApplicationProvisioningScopeResponse
     */
    public function getApplicationProvisioningScopeWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetApplicationProvisioningScope',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/provisioningScope',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetApplicationProvisioningScopeResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * The GetApplicationProvisioningScope operation retrieves the synchronization scope of an application in a specific instance.
     *
     * @remarks
     * > - You can set the synchronization scope in Application Management in the IDaaS console. After you create an application, you have permission to call this API by default.
     *
     * @param request - GetApplicationProvisioningScopeRequest
     *
     * @returns GetApplicationProvisioningScopeResponse
     *
     * @param string                                 $instanceId
     * @param string                                 $applicationId
     * @param GetApplicationProvisioningScopeRequest $request
     *
     * @return GetApplicationProvisioningScopeResponse
     */
    public function getApplicationProvisioningScope($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetApplicationProvisioningScopeHeaders([]);

        return $this->getApplicationProvisioningScopeWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified group.
     *
     * @param request - GetGroupRequest
     * @param headers - GetGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGroupResponse
     *
     * @param string          $instanceId
     * @param string          $applicationId
     * @param string          $groupId
     * @param GetGroupRequest $request
     * @param GetGroupHeaders $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetGroupResponse
     */
    public function getGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups/' . Url::percentEncode($groupId) . '',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the details of a specified group.
     *
     * @param request - GetGroupRequest
     *
     * @returns GetGroupResponse
     *
     * @param string          $instanceId
     * @param string          $applicationId
     * @param string          $groupId
     * @param GetGroupRequest $request
     *
     * @return GetGroupResponse
     */
    public function getGroup($instanceId, $applicationId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetGroupHeaders([]);

        return $this->getGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Queries the current status and authorization result of an OAuth authorization session.
     *
     * @param request - GetOAuthAuthorizationSessionRequest
     * @param headers - GetOAuthAuthorizationSessionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOAuthAuthorizationSessionResponse
     *
     * @param string                              $instanceId
     * @param GetOAuthAuthorizationSessionRequest $request
     * @param GetOAuthAuthorizationSessionHeaders $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return GetOAuthAuthorizationSessionResponse
     */
    public function getOAuthAuthorizationSessionWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->sessionUri) {
            @$body['sessionUri'] = $request->sessionUri;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOAuthAuthorizationSession',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/oauthAuthorizationSessions/_/actions/get',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOAuthAuthorizationSessionResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the current status and authorization result of an OAuth authorization session.
     *
     * @param request - GetOAuthAuthorizationSessionRequest
     *
     * @returns GetOAuthAuthorizationSessionResponse
     *
     * @param string                              $instanceId
     * @param GetOAuthAuthorizationSessionRequest $request
     *
     * @return GetOAuthAuthorizationSessionResponse
     */
    public function getOAuthAuthorizationSession($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetOAuthAuthorizationSessionHeaders([]);

        return $this->getOAuthAuthorizationSessionWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified organizational unit.
     *
     * @param request - GetOrganizationalUnitRequest
     * @param headers - GetOrganizationalUnitHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrganizationalUnitResponse
     *
     * @param string                       $instanceId
     * @param string                       $applicationId
     * @param string                       $organizationalUnitId
     * @param GetOrganizationalUnitRequest $request
     * @param GetOrganizationalUnitHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetOrganizationalUnitResponse
     */
    public function getOrganizationalUnitWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetOrganizationalUnit',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits/' . Url::percentEncode($organizationalUnitId) . '',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOrganizationalUnitResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the details of a specified organizational unit.
     *
     * @param request - GetOrganizationalUnitRequest
     *
     * @returns GetOrganizationalUnitResponse
     *
     * @param string                       $instanceId
     * @param string                       $applicationId
     * @param string                       $organizationalUnitId
     * @param GetOrganizationalUnitRequest $request
     *
     * @return GetOrganizationalUnitResponse
     */
    public function getOrganizationalUnit($instanceId, $applicationId, $organizationalUnitId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetOrganizationalUnitHeaders([]);

        return $this->getOrganizationalUnitWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime);
    }

    /**
     * Obtains the ID of an organizational unit based on the external ID.
     *
     * @param request - GetOrganizationalUnitIdByExternalIdRequest
     * @param headers - GetOrganizationalUnitIdByExternalIdHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrganizationalUnitIdByExternalIdResponse
     *
     * @param string                                     $instanceId
     * @param string                                     $applicationId
     * @param GetOrganizationalUnitIdByExternalIdRequest $request
     * @param GetOrganizationalUnitIdByExternalIdHeaders $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return GetOrganizationalUnitIdByExternalIdResponse
     */
    public function getOrganizationalUnitIdByExternalIdWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->organizationalUnitExternalId) {
            @$body['organizationalUnitExternalId'] = $request->organizationalUnitExternalId;
        }

        if (null !== $request->organizationalUnitSourceId) {
            @$body['organizationalUnitSourceId'] = $request->organizationalUnitSourceId;
        }

        if (null !== $request->organizationalUnitSourceType) {
            @$body['organizationalUnitSourceType'] = $request->organizationalUnitSourceType;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOrganizationalUnitIdByExternalId',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits/_/actions/getOrganizationalUnitIdByExternalId',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOrganizationalUnitIdByExternalIdResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Obtains the ID of an organizational unit based on the external ID.
     *
     * @param request - GetOrganizationalUnitIdByExternalIdRequest
     *
     * @returns GetOrganizationalUnitIdByExternalIdResponse
     *
     * @param string                                     $instanceId
     * @param string                                     $applicationId
     * @param GetOrganizationalUnitIdByExternalIdRequest $request
     *
     * @return GetOrganizationalUnitIdByExternalIdResponse
     */
    public function getOrganizationalUnitIdByExternalId($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetOrganizationalUnitIdByExternalIdHeaders([]);

        return $this->getOrganizationalUnitIdByExternalIdWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an EIAM account.
     *
     * @param request - GetUserRequest
     * @param headers - GetUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserResponse
     *
     * @param string         $instanceId
     * @param string         $applicationId
     * @param string         $userId
     * @param GetUserRequest $request
     * @param GetUserHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetUserResponse
     */
    public function getUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the details of an EIAM account.
     *
     * @param request - GetUserRequest
     *
     * @returns GetUserResponse
     *
     * @param string         $instanceId
     * @param string         $applicationId
     * @param string         $userId
     * @param GetUserRequest $request
     *
     * @return GetUserResponse
     */
    public function getUser($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUserHeaders([]);

        return $this->getUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the EIAM account ID by email address.
     *
     * @param request - GetUserIdByEmailRequest
     * @param headers - GetUserIdByEmailHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserIdByEmailResponse
     *
     * @param string                  $instanceId
     * @param string                  $applicationId
     * @param GetUserIdByEmailRequest $request
     * @param GetUserIdByEmailHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetUserIdByEmailResponse
     */
    public function getUserIdByEmailWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->email) {
            @$body['email'] = $request->email;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserIdByEmail',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/_/actions/getUserIdByEmail',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserIdByEmailResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves the EIAM account ID by email address.
     *
     * @param request - GetUserIdByEmailRequest
     *
     * @returns GetUserIdByEmailResponse
     *
     * @param string                  $instanceId
     * @param string                  $applicationId
     * @param GetUserIdByEmailRequest $request
     *
     * @return GetUserIdByEmailResponse
     */
    public function getUserIdByEmail($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUserIdByEmailHeaders([]);

        return $this->getUserIdByEmailWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Queries the ID of an Employee Identity and Access Management (EIAM) account based on the mobile number.
     *
     * @param request - GetUserIdByPhoneNumberRequest
     * @param headers - GetUserIdByPhoneNumberHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserIdByPhoneNumberResponse
     *
     * @param string                        $instanceId
     * @param string                        $applicationId
     * @param GetUserIdByPhoneNumberRequest $request
     * @param GetUserIdByPhoneNumberHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetUserIdByPhoneNumberResponse
     */
    public function getUserIdByPhoneNumberWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->phoneNumber) {
            @$body['phoneNumber'] = $request->phoneNumber;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserIdByPhoneNumber',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/_/actions/getUserIdByPhoneNumber',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserIdByPhoneNumberResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the ID of an Employee Identity and Access Management (EIAM) account based on the mobile number.
     *
     * @param request - GetUserIdByPhoneNumberRequest
     *
     * @returns GetUserIdByPhoneNumberResponse
     *
     * @param string                        $instanceId
     * @param string                        $applicationId
     * @param GetUserIdByPhoneNumberRequest $request
     *
     * @return GetUserIdByPhoneNumberResponse
     */
    public function getUserIdByPhoneNumber($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUserIdByPhoneNumberHeaders([]);

        return $this->getUserIdByPhoneNumberWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Queries the ID of an Employee Identity and Access Management (EIAM) account based on the external ID.
     *
     * @param request - GetUserIdByUserExternalIdRequest
     * @param headers - GetUserIdByUserExternalIdHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserIdByUserExternalIdResponse
     *
     * @param string                           $instanceId
     * @param string                           $applicationId
     * @param GetUserIdByUserExternalIdRequest $request
     * @param GetUserIdByUserExternalIdHeaders $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GetUserIdByUserExternalIdResponse
     */
    public function getUserIdByUserExternalIdWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->userExternalId) {
            @$body['userExternalId'] = $request->userExternalId;
        }

        if (null !== $request->userSourceId) {
            @$body['userSourceId'] = $request->userSourceId;
        }

        if (null !== $request->userSourceType) {
            @$body['userSourceType'] = $request->userSourceType;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserIdByUserExternalId',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/_/actions/getUserIdByExternalId',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserIdByUserExternalIdResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the ID of an Employee Identity and Access Management (EIAM) account based on the external ID.
     *
     * @param request - GetUserIdByUserExternalIdRequest
     *
     * @returns GetUserIdByUserExternalIdResponse
     *
     * @param string                           $instanceId
     * @param string                           $applicationId
     * @param GetUserIdByUserExternalIdRequest $request
     *
     * @return GetUserIdByUserExternalIdResponse
     */
    public function getUserIdByUserExternalId($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUserIdByUserExternalIdHeaders([]);

        return $this->getUserIdByUserExternalIdWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Queries the ID of an Employee Identity and Access Management (EIAM) account based on the username.
     *
     * @param request - GetUserIdByUsernameRequest
     * @param headers - GetUserIdByUsernameHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserIdByUsernameResponse
     *
     * @param string                     $instanceId
     * @param string                     $applicationId
     * @param GetUserIdByUsernameRequest $request
     * @param GetUserIdByUsernameHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetUserIdByUsernameResponse
     */
    public function getUserIdByUsernameWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->username) {
            @$body['username'] = $request->username;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUserIdByUsername',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/_/actions/getUserIdByUsername',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserIdByUsernameResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries the ID of an Employee Identity and Access Management (EIAM) account based on the username.
     *
     * @param request - GetUserIdByUsernameRequest
     *
     * @returns GetUserIdByUsernameResponse
     *
     * @param string                     $instanceId
     * @param string                     $applicationId
     * @param GetUserIdByUsernameRequest $request
     *
     * @return GetUserIdByUsernameResponse
     */
    public function getUserIdByUsername($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUserIdByUsernameHeaders([]);

        return $this->getUserIdByUsernameWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the information about a user by using the user token.
     *
     * @param request - GetUserInfoRequest
     * @param headers - GetUserInfoHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserInfoResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param GetUserInfoRequest $request
     * @param GetUserInfoHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetUserInfoResponse
     */
    public function getUserInfoWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetUserInfo',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/oauth2/userinfo',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserInfoResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves the information about a user by using the user token.
     *
     * @param request - GetUserInfoRequest
     *
     * @returns GetUserInfoResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param GetUserInfoRequest $request
     *
     * @return GetUserInfoResponse
     */
    public function getUserInfo($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUserInfoHeaders([]);

        return $this->getUserInfoWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query for cloud roles with authorization for the current user or application. You can use paging to simultaneously query roles with authorization through permission templates. This operation returns only role information and does not issue temporary access credentials.
     *
     * @remarks
     * ## Prerequisites
     * Use an access token issued by IDaaS. The token must have the "Obtain cloud role access credentials" permission in Privileged Access Management (PAM), which corresponds to the OAuth scope `urn:cloud:idaas:pam|cloud_account_role:obtain_access_credential`. The query target is determined by the token, so you do not need to pass a user ID or application ID.
     * ## Query scope
     * - To query only directly authorized cloud roles, omit `includePermissionTemplateRoles` or set it to `false`.
     * - To also query cloud roles authorized through permission templates, pass `includePermissionTemplateRoles=true` on each page. Only templates that are enabled, have a usage type matching the current principal, and are associated with roles are merged. User principals correspond to human-user templates, and application principals correspond to machine-user templates. If a role has multiple authorization paths, it is deduplicated by role ID before pagination.
     * ## Pagination and credential exchange
     * Do not pass `nextToken` in the first request. To continue the query, keep the instance, calling principal, and query mode unchanged, and pass the `nextToken` returned from the previous page as is. When switching the query mode, restart the query from the first page.
     * The list may contain disabled roles. When temporary credentials are required, select an enabled target role from `entities` and pass its `cloudAccountRoleExternalId` to `ObtainCloudAccountRoleAccessCredential`. Access permissions are re-verified during credential exchange.
     *
     * @param request - ListAssumableCloudAccountRolesRequest
     * @param headers - ListAssumableCloudAccountRolesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAssumableCloudAccountRolesResponse
     *
     * @param string                                $instanceId
     * @param ListAssumableCloudAccountRolesRequest $request
     * @param ListAssumableCloudAccountRolesHeaders $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListAssumableCloudAccountRolesResponse
     */
    public function listAssumableCloudAccountRolesWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includePermissionTemplateRoles) {
            @$query['includePermissionTemplateRoles'] = $request->includePermissionTemplateRoles;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAssumableCloudAccountRoles',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/cloudAccountRoles/_/actions/listAssumableCloudAccountRoles',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAssumableCloudAccountRolesResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Performs a paged query for cloud roles with authorization for the current user or application. You can use paging to simultaneously query roles with authorization through permission templates. This operation returns only role information and does not issue temporary access credentials.
     *
     * @remarks
     * ## Prerequisites
     * Use an access token issued by IDaaS. The token must have the "Obtain cloud role access credentials" permission in Privileged Access Management (PAM), which corresponds to the OAuth scope `urn:cloud:idaas:pam|cloud_account_role:obtain_access_credential`. The query target is determined by the token, so you do not need to pass a user ID or application ID.
     * ## Query scope
     * - To query only directly authorized cloud roles, omit `includePermissionTemplateRoles` or set it to `false`.
     * - To also query cloud roles authorized through permission templates, pass `includePermissionTemplateRoles=true` on each page. Only templates that are enabled, have a usage type matching the current principal, and are associated with roles are merged. User principals correspond to human-user templates, and application principals correspond to machine-user templates. If a role has multiple authorization paths, it is deduplicated by role ID before pagination.
     * ## Pagination and credential exchange
     * Do not pass `nextToken` in the first request. To continue the query, keep the instance, calling principal, and query mode unchanged, and pass the `nextToken` returned from the previous page as is. When switching the query mode, restart the query from the first page.
     * The list may contain disabled roles. When temporary credentials are required, select an enabled target role from `entities` and pass its `cloudAccountRoleExternalId` to `ObtainCloudAccountRoleAccessCredential`. Access permissions are re-verified during credential exchange.
     *
     * @param request - ListAssumableCloudAccountRolesRequest
     *
     * @returns ListAssumableCloudAccountRolesResponse
     *
     * @param string                                $instanceId
     * @param ListAssumableCloudAccountRolesRequest $request
     *
     * @return ListAssumableCloudAccountRolesResponse
     */
    public function listAssumableCloudAccountRoles($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListAssumableCloudAccountRolesHeaders([]);

        return $this->listAssumableCloudAccountRolesWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Lists authentication tokens.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Ensure that the provided access token is authorized to query authentication tokens in the built-in Privileged Access Management (PAM) application of IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:read`.
     *
     * @param request - ListAuthenticationTokensRequest
     * @param headers - ListAuthenticationTokensHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthenticationTokensResponse
     *
     * @param string                          $instanceId
     * @param ListAuthenticationTokensRequest $request
     * @param ListAuthenticationTokensHeaders $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAuthenticationTokensResponse
     */
    public function listAuthenticationTokensWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->consumerId) {
            @$query['consumerId'] = $request->consumerId;
        }

        if (null !== $request->credentialProviderIdentifier) {
            @$query['credentialProviderIdentifier'] = $request->credentialProviderIdentifier;
        }

        if (null !== $request->expired) {
            @$query['expired'] = $request->expired;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->revoked) {
            @$query['revoked'] = $request->revoked;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthenticationTokens',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAuthenticationTokensResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Lists authentication tokens.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Ensure that the provided access token is authorized to query authentication tokens in the built-in Privileged Access Management (PAM) application of IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:read`.
     *
     * @param request - ListAuthenticationTokensRequest
     *
     * @returns ListAuthenticationTokensResponse
     *
     * @param string                          $instanceId
     * @param ListAuthenticationTokensRequest $request
     *
     * @return ListAuthenticationTokensResponse
     */
    public function listAuthenticationTokens($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListAuthenticationTokensHeaders([]);

        return $this->listAuthenticationTokensWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves information about Employee Identity and Access Management (EIAM) groups by page.
     *
     * @param request - ListGroupsRequest
     * @param headers - ListGroupsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param ListGroupsRequest $request
     * @param ListGroupsHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListGroupsResponse
     */
    public function listGroupsWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupNameStartWith) {
            @$query['groupNameStartWith'] = $request->groupNameStartWith;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroups',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGroupsResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves information about Employee Identity and Access Management (EIAM) groups by page.
     *
     * @param request - ListGroupsRequest
     *
     * @returns ListGroupsResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param ListGroupsRequest $request
     *
     * @return ListGroupsResponse
     */
    public function listGroups($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListGroupsHeaders([]);

        return $this->listGroupsWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Lists the groups that an EIAM user is a member of.
     *
     * @param request - ListGroupsForUserRequest
     * @param headers - ListGroupsForUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsForUserResponse
     *
     * @param string                   $instanceId
     * @param string                   $applicationId
     * @param string                   $userId
     * @param ListGroupsForUserRequest $request
     * @param ListGroupsForUserHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListGroupsForUserResponse
     */
    public function listGroupsForUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroupsForUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/listGroupsForUser',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGroupsForUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Lists the groups that an EIAM user is a member of.
     *
     * @param request - ListGroupsForUserRequest
     *
     * @returns ListGroupsForUserResponse
     *
     * @param string                   $instanceId
     * @param string                   $applicationId
     * @param string                   $userId
     * @param ListGroupsForUserRequest $request
     *
     * @return ListGroupsForUserResponse
     */
    public function listGroupsForUser($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListGroupsForUserHeaders([]);

        return $this->listGroupsForUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the information about all the parent organizational units of an organizational unit.
     *
     * @param request - ListOrganizationalUnitParentIdsRequest
     * @param headers - ListOrganizationalUnitParentIdsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationalUnitParentIdsResponse
     *
     * @param string                                 $instanceId
     * @param string                                 $applicationId
     * @param string                                 $organizationalUnitId
     * @param ListOrganizationalUnitParentIdsRequest $request
     * @param ListOrganizationalUnitParentIdsHeaders $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return ListOrganizationalUnitParentIdsResponse
     */
    public function listOrganizationalUnitParentIdsWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListOrganizationalUnitParentIds',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits/' . Url::percentEncode($organizationalUnitId) . '/parentIds',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOrganizationalUnitParentIdsResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves the information about all the parent organizational units of an organizational unit.
     *
     * @param request - ListOrganizationalUnitParentIdsRequest
     *
     * @returns ListOrganizationalUnitParentIdsResponse
     *
     * @param string                                 $instanceId
     * @param string                                 $applicationId
     * @param string                                 $organizationalUnitId
     * @param ListOrganizationalUnitParentIdsRequest $request
     *
     * @return ListOrganizationalUnitParentIdsResponse
     */
    public function listOrganizationalUnitParentIds($instanceId, $applicationId, $organizationalUnitId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListOrganizationalUnitParentIdsHeaders([]);

        return $this->listOrganizationalUnitParentIdsWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve organization information from EIAM.
     *
     * @remarks
     * To retrieve the direct child organizations of the root organization, set the request parameter as follows:
     * ```
     * {
     *   "parentOrganizationalUnitId": "ou_root"
     * }
     * ```
     *
     * @param request - ListOrganizationalUnitsRequest
     * @param headers - ListOrganizationalUnitsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationalUnitsResponse
     *
     * @param string                         $instanceId
     * @param string                         $applicationId
     * @param ListOrganizationalUnitsRequest $request
     * @param ListOrganizationalUnitsHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListOrganizationalUnitsResponse
     */
    public function listOrganizationalUnitsWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->parentId) {
            @$query['parentId'] = $request->parentId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOrganizationalUnits',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOrganizationalUnitsResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve organization information from EIAM.
     *
     * @remarks
     * To retrieve the direct child organizations of the root organization, set the request parameter as follows:
     * ```
     * {
     *   "parentOrganizationalUnitId": "ou_root"
     * }
     * ```
     *
     * @param request - ListOrganizationalUnitsRequest
     *
     * @returns ListOrganizationalUnitsResponse
     *
     * @param string                         $instanceId
     * @param string                         $applicationId
     * @param ListOrganizationalUnitsRequest $request
     *
     * @return ListOrganizationalUnitsResponse
     */
    public function listOrganizationalUnits($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListOrganizationalUnitsHeaders([]);

        return $this->listOrganizationalUnitsWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query for EIAM account information.
     *
     * @param request - ListUsersRequest
     * @param headers - ListUsersHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersResponse
     *
     * @param string           $instanceId
     * @param string           $applicationId
     * @param ListUsersRequest $request
     * @param ListUsersHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListUsersResponse
     */
    public function listUsersWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->organizationalUnitId) {
            @$query['organizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsers',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUsersResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Performs a paged query for EIAM account information.
     *
     * @param request - ListUsersRequest
     *
     * @returns ListUsersResponse
     *
     * @param string           $instanceId
     * @param string           $applicationId
     * @param ListUsersRequest $request
     *
     * @return ListUsersResponse
     */
    public function listUsers($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListUsersHeaders([]);

        return $this->listUsersWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Queries accounts in an Employee Identity and Access Management (EIAM) group.
     *
     * @param request - ListUsersForGroupRequest
     * @param headers - ListUsersForGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersForGroupResponse
     *
     * @param string                   $instanceId
     * @param string                   $applicationId
     * @param string                   $groupId
     * @param ListUsersForGroupRequest $request
     * @param ListUsersForGroupHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListUsersForGroupResponse
     */
    public function listUsersForGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsersForGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups/' . Url::percentEncode($groupId) . '/actions/listUsersForGroup',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUsersForGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries accounts in an Employee Identity and Access Management (EIAM) group.
     *
     * @param request - ListUsersForGroupRequest
     *
     * @returns ListUsersForGroupResponse
     *
     * @param string                   $instanceId
     * @param string                   $applicationId
     * @param string                   $groupId
     * @param ListUsersForGroupRequest $request
     *
     * @return ListUsersForGroupResponse
     */
    public function listUsersForGroup($instanceId, $applicationId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListUsersForGroupHeaders([]);

        return $this->listUsersForGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the temporary access credentials for a cloud account role.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Make sure that the access token you pass has the functional authorization to access the built-in Privileged Access Management (PAM) application of IDaaS and obtain cloud account role access credentials.
     * > The corresponding scope is `urn:cloud:idaas:pam|cloud_account_role:obtain_access_credential`.
     *
     * @param request - ObtainCloudAccountRoleAccessCredentialRequest
     * @param headers - ObtainCloudAccountRoleAccessCredentialHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainCloudAccountRoleAccessCredentialResponse
     *
     * @param string                                        $instanceId
     * @param ObtainCloudAccountRoleAccessCredentialRequest $request
     * @param ObtainCloudAccountRoleAccessCredentialHeaders $headers
     * @param RuntimeOptions                                $runtime
     *
     * @return ObtainCloudAccountRoleAccessCredentialResponse
     */
    public function obtainCloudAccountRoleAccessCredentialWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountRoleExternalId) {
            @$query['cloudAccountRoleExternalId'] = $request->cloudAccountRoleExternalId;
        }

        if (null !== $request->durationSeconds) {
            @$query['durationSeconds'] = $request->durationSeconds;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ObtainCloudAccountRoleAccessCredential',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/cloudAccountRoles/_/actions/obtainAccessCredential',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ObtainCloudAccountRoleAccessCredentialResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves the temporary access credentials for a cloud account role.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Make sure that the access token you pass has the functional authorization to access the built-in Privileged Access Management (PAM) application of IDaaS and obtain cloud account role access credentials.
     * > The corresponding scope is `urn:cloud:idaas:pam|cloud_account_role:obtain_access_credential`.
     *
     * @param request - ObtainCloudAccountRoleAccessCredentialRequest
     *
     * @returns ObtainCloudAccountRoleAccessCredentialResponse
     *
     * @param string                                        $instanceId
     * @param ObtainCloudAccountRoleAccessCredentialRequest $request
     *
     * @return ObtainCloudAccountRoleAccessCredentialResponse
     */
    public function obtainCloudAccountRoleAccessCredential($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ObtainCloudAccountRoleAccessCredentialHeaders([]);

        return $this->obtainCloudAccountRoleAccessCredentialWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Queries credential information and retrieves the credential plaintext.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Ensure that the access token passed in has the functional authorization to obtain static credentials for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|credential:obtain`.
     *
     * @param request - ObtainCredentialRequest
     * @param headers - ObtainCredentialHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainCredentialResponse
     *
     * @param string                  $instanceId
     * @param ObtainCredentialRequest $request
     * @param ObtainCredentialHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ObtainCredentialResponse
     */
    public function obtainCredentialWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialIdentifier) {
            @$query['credentialIdentifier'] = $request->credentialIdentifier;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ObtainCredential',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/credentials/_/actions/obtain',
            'method' => 'GET',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ObtainCredentialResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries credential information and retrieves the credential plaintext.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Ensure that the access token passed in has the functional authorization to obtain static credentials for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|credential:obtain`.
     *
     * @param request - ObtainCredentialRequest
     *
     * @returns ObtainCredentialResponse
     *
     * @param string                  $instanceId
     * @param ObtainCredentialRequest $request
     *
     * @return ObtainCredentialResponse
     */
    public function obtainCredential($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ObtainCredentialHeaders([]);

        return $this->obtainCredentialWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the plaintext of a JWT authentication token.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Ensure that the provided access token is authorized to access the "Obtain Authentication Token" feature of the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:obtain`.
     *
     * @param request - ObtainJwtAuthenticationTokenRequest
     * @param headers - ObtainJwtAuthenticationTokenHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainJwtAuthenticationTokenResponse
     *
     * @param string                              $instanceId
     * @param ObtainJwtAuthenticationTokenRequest $request
     * @param ObtainJwtAuthenticationTokenHeaders $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ObtainJwtAuthenticationTokenResponse
     */
    public function obtainJwtAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->authenticationTokenId) {
            @$body['authenticationTokenId'] = $request->authenticationTokenId;
        }

        if (null !== $request->consumerId) {
            @$body['consumerId'] = $request->consumerId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ObtainJwtAuthenticationToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/obtainJwt',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ObtainJwtAuthenticationTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Retrieves the plaintext of a JWT authentication token.
     *
     * @remarks
     * This API performs authentication and authorization based on an access token issued by IDaaS.
     * Ensure that the provided access token is authorized to access the "Obtain Authentication Token" feature of the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:obtain`.
     *
     * @param request - ObtainJwtAuthenticationTokenRequest
     *
     * @returns ObtainJwtAuthenticationTokenResponse
     *
     * @param string                              $instanceId
     * @param ObtainJwtAuthenticationTokenRequest $request
     *
     * @return ObtainJwtAuthenticationTokenResponse
     */
    public function obtainJwtAuthenticationToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ObtainJwtAuthenticationTokenHeaders([]);

        return $this->obtainJwtAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Queries a JWT authentication token based on a derived short token.
     *
     * @param request - ObtainJwtAuthenticationTokenByDerivedShortTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainJwtAuthenticationTokenByDerivedShortTokenResponse
     *
     * @param string                                                 $instanceId
     * @param ObtainJwtAuthenticationTokenByDerivedShortTokenRequest $request
     * @param string[]                                               $headers
     * @param RuntimeOptions                                         $runtime
     *
     * @return ObtainJwtAuthenticationTokenByDerivedShortTokenResponse
     */
    public function obtainJwtAuthenticationTokenByDerivedShortTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->derivedShortToken) {
            @$body['derivedShortToken'] = $request->derivedShortToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ObtainJwtAuthenticationTokenByDerivedShortToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/obtainJwtByDerivedShortToken',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ObtainJwtAuthenticationTokenByDerivedShortTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Queries a JWT authentication token based on a derived short token.
     *
     * @param request - ObtainJwtAuthenticationTokenByDerivedShortTokenRequest
     *
     * @returns ObtainJwtAuthenticationTokenByDerivedShortTokenResponse
     *
     * @param string                                                 $instanceId
     * @param ObtainJwtAuthenticationTokenByDerivedShortTokenRequest $request
     *
     * @return ObtainJwtAuthenticationTokenByDerivedShortTokenResponse
     */
    public function obtainJwtAuthenticationTokenByDerivedShortToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->obtainJwtAuthenticationTokenByDerivedShortTokenWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Modifies information about an Employee Identity and Access Management (EIAM) group.
     *
     * @param request - PatchGroupRequest
     * @param headers - PatchGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PatchGroupResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param string            $groupId
     * @param PatchGroupRequest $request
     * @param PatchGroupHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return PatchGroupResponse
     */
    public function patchGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupName) {
            @$body['groupName'] = $request->groupName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PatchGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups/' . Url::percentEncode($groupId) . '',
            'method' => 'PATCH',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PatchGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Modifies information about an Employee Identity and Access Management (EIAM) group.
     *
     * @param request - PatchGroupRequest
     *
     * @returns PatchGroupResponse
     *
     * @param string            $instanceId
     * @param string            $applicationId
     * @param string            $groupId
     * @param PatchGroupRequest $request
     *
     * @return PatchGroupResponse
     */
    public function patchGroup($instanceId, $applicationId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PatchGroupHeaders([]);

        return $this->patchGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Modifies an EIAM organizational unit.
     *
     * @remarks
     * The operation conforms to the HTTP PATCH request method. The value of a parameter is modified only if the parameter is specified in the request.
     *
     * @param request - PatchOrganizationalUnitRequest
     * @param headers - PatchOrganizationalUnitHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PatchOrganizationalUnitResponse
     *
     * @param string                         $instanceId
     * @param string                         $applicationId
     * @param string                         $organizationalUnitId
     * @param PatchOrganizationalUnitRequest $request
     * @param PatchOrganizationalUnitHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return PatchOrganizationalUnitResponse
     */
    public function patchOrganizationalUnitWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->organizationalUnitName) {
            @$body['organizationalUnitName'] = $request->organizationalUnitName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PatchOrganizationalUnit',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits/' . Url::percentEncode($organizationalUnitId) . '',
            'method' => 'PATCH',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PatchOrganizationalUnitResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Modifies an EIAM organizational unit.
     *
     * @remarks
     * The operation conforms to the HTTP PATCH request method. The value of a parameter is modified only if the parameter is specified in the request.
     *
     * @param request - PatchOrganizationalUnitRequest
     *
     * @returns PatchOrganizationalUnitResponse
     *
     * @param string                         $instanceId
     * @param string                         $applicationId
     * @param string                         $organizationalUnitId
     * @param PatchOrganizationalUnitRequest $request
     *
     * @return PatchOrganizationalUnitResponse
     */
    public function patchOrganizationalUnit($instanceId, $applicationId, $organizationalUnitId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PatchOrganizationalUnitHeaders([]);

        return $this->patchOrganizationalUnitWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime);
    }

    /**
     * Moves an organizational unit.
     *
     * @param request - PatchOrganizationalUnitParentIdRequest
     * @param headers - PatchOrganizationalUnitParentIdHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PatchOrganizationalUnitParentIdResponse
     *
     * @param string                                 $instanceId
     * @param string                                 $applicationId
     * @param string                                 $organizationalUnitId
     * @param PatchOrganizationalUnitParentIdRequest $request
     * @param PatchOrganizationalUnitParentIdHeaders $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return PatchOrganizationalUnitParentIdResponse
     */
    public function patchOrganizationalUnitParentIdWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->parentId) {
            @$body['parentId'] = $request->parentId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PatchOrganizationalUnitParentId',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/organizationalUnits/' . Url::percentEncode($organizationalUnitId) . '/parentId',
            'method' => 'PATCH',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PatchOrganizationalUnitParentIdResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Moves an organizational unit.
     *
     * @param request - PatchOrganizationalUnitParentIdRequest
     *
     * @returns PatchOrganizationalUnitParentIdResponse
     *
     * @param string                                 $instanceId
     * @param string                                 $applicationId
     * @param string                                 $organizationalUnitId
     * @param PatchOrganizationalUnitParentIdRequest $request
     *
     * @return PatchOrganizationalUnitParentIdResponse
     */
    public function patchOrganizationalUnitParentId($instanceId, $applicationId, $organizationalUnitId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PatchOrganizationalUnitParentIdHeaders([]);

        return $this->patchOrganizationalUnitParentIdWithOptions($instanceId, $applicationId, $organizationalUnitId, $request, $headers, $runtime);
    }

    /**
     * Modifies an Employee Identity and Access Management (EIAM) account.
     *
     * @remarks
     * The operation conforms to the HTTP PATCH request method. The value of a parameter is modified only if the parameter is specified in the request.
     *
     * @param request - PatchUserRequest
     * @param headers - PatchUserHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PatchUserResponse
     *
     * @param string           $instanceId
     * @param string           $applicationId
     * @param string           $userId
     * @param PatchUserRequest $request
     * @param PatchUserHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return PatchUserResponse
     */
    public function patchUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customFields) {
            @$body['customFields'] = $request->customFields;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->email) {
            @$body['email'] = $request->email;
        }

        if (null !== $request->emailVerified) {
            @$body['emailVerified'] = $request->emailVerified;
        }

        if (null !== $request->phoneNumber) {
            @$body['phoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->phoneNumberVerified) {
            @$body['phoneNumberVerified'] = $request->phoneNumberVerified;
        }

        if (null !== $request->phoneRegion) {
            @$body['phoneRegion'] = $request->phoneRegion;
        }

        if (null !== $request->username) {
            @$body['username'] = $request->username;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PatchUser',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '',
            'method' => 'PATCH',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PatchUserResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Modifies an Employee Identity and Access Management (EIAM) account.
     *
     * @remarks
     * The operation conforms to the HTTP PATCH request method. The value of a parameter is modified only if the parameter is specified in the request.
     *
     * @param request - PatchUserRequest
     *
     * @returns PatchUserResponse
     *
     * @param string           $instanceId
     * @param string           $applicationId
     * @param string           $userId
     * @param PatchUserRequest $request
     *
     * @return PatchUserResponse
     */
    public function patchUser($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PatchUserHeaders([]);

        return $this->patchUserWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Recovers an authentication token.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Make sure that the access token you pass is authorized with the Manage Authentication Tokens permission for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT authentication tokens support this operation.
     *
     * @param request - ReinstateAuthenticationTokenRequest
     * @param headers - ReinstateAuthenticationTokenHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReinstateAuthenticationTokenResponse
     *
     * @param string                              $instanceId
     * @param ReinstateAuthenticationTokenRequest $request
     * @param ReinstateAuthenticationTokenHeaders $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ReinstateAuthenticationTokenResponse
     */
    public function reinstateAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        if (null !== $request->tokenTypeHint) {
            @$body['token_type_hint'] = $request->tokenTypeHint;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReinstateAuthenticationToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/reinstate',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return ReinstateAuthenticationTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Recovers an authentication token.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Make sure that the access token you pass is authorized with the Manage Authentication Tokens permission for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT authentication tokens support this operation.
     *
     * @param request - ReinstateAuthenticationTokenRequest
     *
     * @returns ReinstateAuthenticationTokenResponse
     *
     * @param string                              $instanceId
     * @param ReinstateAuthenticationTokenRequest $request
     *
     * @return ReinstateAuthenticationTokenResponse
     */
    public function reinstateAuthenticationToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ReinstateAuthenticationTokenHeaders([]);

        return $this->reinstateAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Recovers an authentication token based on the consumer.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Ensure that the provided access token is authorized to manage authentication tokens in the built-in Privileged Access Management (PAM) application of IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT authentication tokens support this operation.
     *
     * @param request - ReinstateAuthenticationTokenByConsumerRequest
     * @param headers - ReinstateAuthenticationTokenByConsumerHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReinstateAuthenticationTokenByConsumerResponse
     *
     * @param string                                        $instanceId
     * @param ReinstateAuthenticationTokenByConsumerRequest $request
     * @param ReinstateAuthenticationTokenByConsumerHeaders $headers
     * @param RuntimeOptions                                $runtime
     *
     * @return ReinstateAuthenticationTokenByConsumerResponse
     */
    public function reinstateAuthenticationTokenByConsumerWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->consumerId) {
            @$body['consumerId'] = $request->consumerId;
        }

        if (null !== $request->credentialProviderIdentifier) {
            @$body['credentialProviderIdentifier'] = $request->credentialProviderIdentifier;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReinstateAuthenticationTokenByConsumer',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/reinstateByConsumer',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return ReinstateAuthenticationTokenByConsumerResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Recovers an authentication token based on the consumer.
     *
     * @remarks
     * This API authenticates and authorizes requests based on an access token issued by IDaaS.
     * Ensure that the provided access token is authorized to manage authentication tokens in the built-in Privileged Access Management (PAM) application of IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT authentication tokens support this operation.
     *
     * @param request - ReinstateAuthenticationTokenByConsumerRequest
     *
     * @returns ReinstateAuthenticationTokenByConsumerResponse
     *
     * @param string                                        $instanceId
     * @param ReinstateAuthenticationTokenByConsumerRequest $request
     *
     * @return ReinstateAuthenticationTokenByConsumerResponse
     */
    public function reinstateAuthenticationTokenByConsumer($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ReinstateAuthenticationTokenByConsumerHeaders([]);

        return $this->reinstateAuthenticationTokenByConsumerWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Removes an EIAM account from one or more EIAM organizational units. The operation succeeds even if the account is not in the specified organizational units.
     *
     * @param request - RemoveUserFromOrganizationalUnitsRequest
     * @param headers - RemoveUserFromOrganizationalUnitsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserFromOrganizationalUnitsResponse
     *
     * @param string                                   $instanceId
     * @param string                                   $applicationId
     * @param string                                   $userId
     * @param RemoveUserFromOrganizationalUnitsRequest $request
     * @param RemoveUserFromOrganizationalUnitsHeaders $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return RemoveUserFromOrganizationalUnitsResponse
     */
    public function removeUserFromOrganizationalUnitsWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->organizationalUnitIds) {
            @$body['organizationalUnitIds'] = $request->organizationalUnitIds;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveUserFromOrganizationalUnits',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/removeUserFromOrganizationalUnits',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RemoveUserFromOrganizationalUnitsResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Removes an EIAM account from one or more EIAM organizational units. The operation succeeds even if the account is not in the specified organizational units.
     *
     * @param request - RemoveUserFromOrganizationalUnitsRequest
     *
     * @returns RemoveUserFromOrganizationalUnitsResponse
     *
     * @param string                                   $instanceId
     * @param string                                   $applicationId
     * @param string                                   $userId
     * @param RemoveUserFromOrganizationalUnitsRequest $request
     *
     * @return RemoveUserFromOrganizationalUnitsResponse
     */
    public function removeUserFromOrganizationalUnits($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RemoveUserFromOrganizationalUnitsHeaders([]);

        return $this->removeUserFromOrganizationalUnitsWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Removes multiple Employee Identity and Access Management (EIAM) accounts from an EIAM group. If an account does not belong to the group, the removal succeeds by default.
     *
     * @param request - RemoveUsersFromGroupRequest
     * @param headers - RemoveUsersFromGroupHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUsersFromGroupResponse
     *
     * @param string                      $instanceId
     * @param string                      $applicationId
     * @param string                      $groupId
     * @param RemoveUsersFromGroupRequest $request
     * @param RemoveUsersFromGroupHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return RemoveUsersFromGroupResponse
     */
    public function removeUsersFromGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->userIds) {
            @$body['userIds'] = $request->userIds;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveUsersFromGroup',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/groups/' . Url::percentEncode($groupId) . '/actions/removeUsersFromGroup',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RemoveUsersFromGroupResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Removes multiple Employee Identity and Access Management (EIAM) accounts from an EIAM group. If an account does not belong to the group, the removal succeeds by default.
     *
     * @param request - RemoveUsersFromGroupRequest
     *
     * @returns RemoveUsersFromGroupResponse
     *
     * @param string                      $instanceId
     * @param string                      $applicationId
     * @param string                      $groupId
     * @param RemoveUsersFromGroupRequest $request
     *
     * @return RemoveUsersFromGroupResponse
     */
    public function removeUsersFromGroup($instanceId, $applicationId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RemoveUsersFromGroupHeaders([]);

        return $this->removeUsersFromGroupWithOptions($instanceId, $applicationId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Revokes an authentication token.
     *
     * @remarks
     * This API uses an access token issued by IDaaS for authentication and authorization.
     * Ensure that the provided access token is authorized to manage authentication tokens for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT-based authentication tokens support this operation.
     *
     * @param request - RevokeAuthenticationTokenRequest
     * @param headers - RevokeAuthenticationTokenHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeAuthenticationTokenResponse
     *
     * @param string                           $instanceId
     * @param RevokeAuthenticationTokenRequest $request
     * @param RevokeAuthenticationTokenHeaders $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return RevokeAuthenticationTokenResponse
     */
    public function revokeAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        if (null !== $request->tokenTypeHint) {
            @$body['token_type_hint'] = $request->tokenTypeHint;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RevokeAuthenticationToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/revoke',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RevokeAuthenticationTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Revokes an authentication token.
     *
     * @remarks
     * This API uses an access token issued by IDaaS for authentication and authorization.
     * Ensure that the provided access token is authorized to manage authentication tokens for the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT-based authentication tokens support this operation.
     *
     * @param request - RevokeAuthenticationTokenRequest
     *
     * @returns RevokeAuthenticationTokenResponse
     *
     * @param string                           $instanceId
     * @param RevokeAuthenticationTokenRequest $request
     *
     * @return RevokeAuthenticationTokenResponse
     */
    public function revokeAuthenticationToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RevokeAuthenticationTokenHeaders([]);

        return $this->revokeAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Revokes an authentication token based on the consumer.
     *
     * @remarks
     * This API performs identity authentication and authorization based on the access token issued by IDaaS.
     * Ensure that the access token you pass has the required permissions to access the "Manage Authentication Tokens" feature of the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT authentication tokens support this operation.
     *
     * @param request - RevokeAuthenticationTokenByConsumerRequest
     * @param headers - RevokeAuthenticationTokenByConsumerHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeAuthenticationTokenByConsumerResponse
     *
     * @param string                                     $instanceId
     * @param RevokeAuthenticationTokenByConsumerRequest $request
     * @param RevokeAuthenticationTokenByConsumerHeaders $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return RevokeAuthenticationTokenByConsumerResponse
     */
    public function revokeAuthenticationTokenByConsumerWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->consumerId) {
            @$body['consumerId'] = $request->consumerId;
        }

        if (null !== $request->credentialProviderIdentifier) {
            @$body['credentialProviderIdentifier'] = $request->credentialProviderIdentifier;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RevokeAuthenticationTokenByConsumer',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/revokeByConsumer',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RevokeAuthenticationTokenByConsumerResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Revokes an authentication token based on the consumer.
     *
     * @remarks
     * This API performs identity authentication and authorization based on the access token issued by IDaaS.
     * Ensure that the access token you pass has the required permissions to access the "Manage Authentication Tokens" feature of the built-in Privileged Access Management (PAM) application in IDaaS.
     * > The corresponding scope is `urn:cloud:idaas:pam|authentication_token:manage`.
     * >Notice: Currently, only JWT authentication tokens support this operation.
     *
     * @param request - RevokeAuthenticationTokenByConsumerRequest
     *
     * @returns RevokeAuthenticationTokenByConsumerResponse
     *
     * @param string                                     $instanceId
     * @param RevokeAuthenticationTokenByConsumerRequest $request
     *
     * @return RevokeAuthenticationTokenByConsumerResponse
     */
    public function revokeAuthenticationTokenByConsumer($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RevokeAuthenticationTokenByConsumerHeaders([]);

        return $this->revokeAuthenticationTokenByConsumerWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Revokes a specified access token or refresh token.
     *
     * @param request - RevokeTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeTokenResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param RevokeTokenRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return RevokeTokenResponse
     */
    public function revokeTokenWithOptions($instanceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientId) {
            @$query['client_id'] = $request->clientId;
        }

        if (null !== $request->clientSecret) {
            @$query['client_secret'] = $request->clientSecret;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->tokenTypeHint) {
            @$query['token_type_hint'] = $request->tokenTypeHint;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/oauth2/revoke',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RevokeTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Revokes a specified access token or refresh token.
     *
     * @param request - RevokeTokenRequest
     *
     * @returns RevokeTokenResponse
     *
     * @param string             $instanceId
     * @param string             $applicationId
     * @param RevokeTokenRequest $request
     *
     * @return RevokeTokenResponse
     */
    public function revokeToken($instanceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->revokeTokenWithOptions($instanceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Sets the primary organization for an EIAM account. This operation removes the account from the old primary organization and adds it to the new one.
     *
     * @param request - SetUserPrimaryOrganizationalUnitRequest
     * @param headers - SetUserPrimaryOrganizationalUnitHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetUserPrimaryOrganizationalUnitResponse
     *
     * @param string                                  $instanceId
     * @param string                                  $applicationId
     * @param string                                  $userId
     * @param SetUserPrimaryOrganizationalUnitRequest $request
     * @param SetUserPrimaryOrganizationalUnitHeaders $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return SetUserPrimaryOrganizationalUnitResponse
     */
    public function setUserPrimaryOrganizationalUnitWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->organizationalUnitId) {
            @$body['organizationalUnitId'] = $request->organizationalUnitId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetUserPrimaryOrganizationalUnit',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/setUserPrimaryOrganizationalUnit',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return SetUserPrimaryOrganizationalUnitResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Sets the primary organization for an EIAM account. This operation removes the account from the old primary organization and adds it to the new one.
     *
     * @param request - SetUserPrimaryOrganizationalUnitRequest
     *
     * @returns SetUserPrimaryOrganizationalUnitResponse
     *
     * @param string                                  $instanceId
     * @param string                                  $applicationId
     * @param string                                  $userId
     * @param SetUserPrimaryOrganizationalUnitRequest $request
     *
     * @return SetUserPrimaryOrganizationalUnitResponse
     */
    public function setUserPrimaryOrganizationalUnit($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new SetUserPrimaryOrganizationalUnitHeaders([]);

        return $this->setUserPrimaryOrganizationalUnitWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Updates the password information of a specified EIAM account.
     *
     * @param request - UpdateUserPasswordRequest
     * @param headers - UpdateUserPasswordHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUserPasswordResponse
     *
     * @param string                    $instanceId
     * @param string                    $applicationId
     * @param string                    $userId
     * @param UpdateUserPasswordRequest $request
     * @param UpdateUserPasswordHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateUserPasswordResponse
     */
    public function updateUserPasswordWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->password) {
            @$body['password'] = $request->password;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateUserPassword',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/' . Url::percentEncode($applicationId) . '/users/' . Url::percentEncode($userId) . '/actions/updateUserPassword',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateUserPasswordResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Updates the password information of a specified EIAM account.
     *
     * @param request - UpdateUserPasswordRequest
     *
     * @returns UpdateUserPasswordResponse
     *
     * @param string                    $instanceId
     * @param string                    $applicationId
     * @param string                    $userId
     * @param UpdateUserPasswordRequest $request
     *
     * @return UpdateUserPasswordResponse
     */
    public function updateUserPassword($instanceId, $applicationId, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateUserPasswordHeaders([]);

        return $this->updateUserPasswordWithOptions($instanceId, $applicationId, $userId, $request, $headers, $runtime);
    }

    /**
     * Validates an authentication token.
     *
     * @remarks
     * >Notice: Currently, only JWT authentication tokens support this operation.</notice>
     *
     * @param request - ValidateAuthenticationTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateAuthenticationTokenResponse
     *
     * @param string                             $instanceId
     * @param ValidateAuthenticationTokenRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ValidateAuthenticationTokenResponse
     */
    public function validateAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        if (null !== $request->tokenTypeHint) {
            @$body['token_type_hint'] = $request->tokenTypeHint;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ValidateAuthenticationToken',
            'version' => '2022-02-25',
            'protocol' => 'HTTPS',
            'pathname' => '/v2/' . Url::percentEncode($instanceId) . '/authenticationTokens/_/actions/validate',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ValidateAuthenticationTokenResponse::fromMap($this->doROARequest($params->action, $params->version, $params->protocol, $params->method, $params->authType, $params->pathname, $params->bodyType, $req, $runtime));
    }

    /**
     * Validates an authentication token.
     *
     * @remarks
     * >Notice: Currently, only JWT authentication tokens support this operation.</notice>
     *
     * @param request - ValidateAuthenticationTokenRequest
     *
     * @returns ValidateAuthenticationTokenResponse
     *
     * @param string                             $instanceId
     * @param ValidateAuthenticationTokenRequest $request
     *
     * @return ValidateAuthenticationTokenResponse
     */
    public function validateAuthenticationToken($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->validateAuthenticationTokenWithOptions($instanceId, $request, $headers, $runtime);
    }
}
