<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\AddOrganizationMemberRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\AddOrganizationMemberResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\BatchAssignSeatsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\BatchAssignSeatsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\BatchRevokeSeatsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\BatchRevokeSeatsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\BatchRevokeSeatsShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateApiKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateTokenPlanInviteLinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateTokenPlanInviteLinkResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateTokenPlanKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateTokenPlanKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateWorkspaceRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\CreateWorkspaceResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DeleteApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DeleteWorkspaceRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DeleteWorkspaceResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DisableApiKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DisableApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DisableTelemetryRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\DisableTelemetryResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\EnableApiKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\EnableApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\EnableTelemetryRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\EnableTelemetryResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetBillingOverviewRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetBillingOverviewResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetBillingOverviewShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetBillingTrendRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetBillingTrendResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetBillingTrendShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetOrganizationMemberSeatStatsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetOrganizationMemberSeatStatsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetOrganizationRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetOrganizationResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetSubscriptionSeatDetailsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetSubscriptionSeatDetailsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetSubscriptionStatsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetSubscriptionStatsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTelemetrySettingsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTelemetrySettingsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTelemetrySettingsShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTelemetryStoreInstanceRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTelemetryStoreInstanceResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTokenPlanAccountDetailRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTokenPlanAccountDetailResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTokenPlanInviteLinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTokenPlanInviteLinkResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTokenPlanOrgInviteConfigRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\GetTokenPlanOrgInviteConfigResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\InitTelemetryStoreInstanceRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\InitTelemetryStoreInstanceResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListApiKeysRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListApiKeysResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelLimitsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelLimitsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelPermissionsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelPermissionsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListModelsShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListOrganizationMembersRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListOrganizationMembersResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListSubscriptionSharedPackagesRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListSubscriptionSharedPackagesResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListWorkspacesRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ListWorkspacesResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\QueryPayAsYouGoQuotaRuleRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\QueryPayAsYouGoQuotaRuleResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\QueryPayAsYouGoQuotaRuleShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\RemoveOrganizationMemberRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\RemoveOrganizationMemberResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ResetApiKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\ResetApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\RevokeTokenPlanInviteLinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\RevokeTokenPlanInviteLinkResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\RotateTokenPlanKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\RotateTokenPlanKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\SetPayAsYouGoQuotaRuleRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\SetPayAsYouGoQuotaRuleResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\SetPayAsYouGoQuotaRuleShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\SetTokenPlanOrgInviteConfigRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\SetTokenPlanOrgInviteConfigResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateApiKeyRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateApiKeyResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateModelLimitsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateModelLimitsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateModelLimitsShrinkRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateModelPermissionsRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateModelPermissionsResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateOrganizationMemberRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateOrganizationMemberResponse;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateOrganizationRequest;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\UpdateOrganizationResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class ModelStudio extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'ModelStudio';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('modelstudio', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/modelstudio-20260210')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/modelstudio-20260210') ?: 'u';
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
     * Creates an account and directly adds a member.
     *
     * @param request - AddOrganizationMemberRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddOrganizationMemberResponse
     *
     * @param AddOrganizationMemberRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return AddOrganizationMemberResponse
     */
    public function addOrganizationMemberWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountName) {
            @$query['AccountName'] = $request->accountName;
        }

        if (null !== $request->orgRoleCode) {
            @$query['OrgRoleCode'] = $request->orgRoleCode;
        }

        if (null !== $request->specType) {
            @$query['SpecType'] = $request->specType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddOrganizationMember',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization/member-additions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddOrganizationMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an account and directly adds a member.
     *
     * @param request - AddOrganizationMemberRequest
     *
     * @returns AddOrganizationMemberResponse
     *
     * @param AddOrganizationMemberRequest $request
     *
     * @return AddOrganizationMemberResponse
     */
    public function addOrganizationMember($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addOrganizationMemberWithOptions($request, $headers, $runtime);
    }

    /**
     * Assigns seats to member accounts in batches.
     *
     * @param request - BatchAssignSeatsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchAssignSeatsResponse
     *
     * @param BatchAssignSeatsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return BatchAssignSeatsResponse
     */
    public function batchAssignSeatsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountIds) {
            @$query['AccountIds'] = $request->accountIds;
        }

        if (null !== $request->locale) {
            @$query['Locale'] = $request->locale;
        }

        if (null !== $request->seatType) {
            @$query['SeatType'] = $request->seatType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchAssignSeats',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/subscription/seat-assignments',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return BatchAssignSeatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Assigns seats to member accounts in batches.
     *
     * @param request - BatchAssignSeatsRequest
     *
     * @returns BatchAssignSeatsResponse
     *
     * @param BatchAssignSeatsRequest $request
     *
     * @return BatchAssignSeatsResponse
     */
    public function batchAssignSeats($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->batchAssignSeatsWithOptions($request, $headers, $runtime);
    }

    /**
     * Revokes member-level seats in bulk.
     *
     * @param tmpReq - BatchRevokeSeatsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchRevokeSeatsResponse
     *
     * @param BatchRevokeSeatsRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return BatchRevokeSeatsResponse
     */
    public function batchRevokeSeatsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchRevokeSeatsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->items) {
            $request->itemsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->items, 'Items', 'json');
        }

        $query = [];
        if (null !== $request->itemsShrink) {
            @$query['Items'] = $request->itemsShrink;
        }

        if (null !== $request->locale) {
            @$query['Locale'] = $request->locale;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchRevokeSeats',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/subscription/seat-revocations',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return BatchRevokeSeatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes member-level seats in bulk.
     *
     * @param request - BatchRevokeSeatsRequest
     *
     * @returns BatchRevokeSeatsResponse
     *
     * @param BatchRevokeSeatsRequest $request
     *
     * @return BatchRevokeSeatsResponse
     */
    public function batchRevokeSeats($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->batchRevokeSeatsWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an API key as an authentication credential before you use large models or applications in Alibaba Cloud Model Studio.
     *
     * @param request - CreateApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApiKeyResponse
     *
     * @param CreateApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateApiKeyResponse
     */
    public function createApiKeyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['description'] = $request->description;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->auth) {
            @$body['auth'] = $request->auth;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an API key as an authentication credential before you use large models or applications in Alibaba Cloud Model Studio.
     *
     * @param request - CreateApiKeyRequest
     *
     * @returns CreateApiKeyResponse
     *
     * @param CreateApiKeyRequest $request
     *
     * @return CreateApiKeyResponse
     */
    public function createApiKey($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createApiKeyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an invitation link for a TokenPlan member.
     *
     * @remarks
     * A user can have only one valid invitation link.
     * If the user already has a valid invitation link, this operation returns the existing link.
     * To create a new link, call the RevokeTokenPlanInviteLink operation to invalidate the current link.
     * This operation returns only the generated token. The invitation link is concatenated in the following format: `https://{host}/accept-invite?token=[token]&orgId=[orgId]`.
     * * For the China site, the host is tokenplan-enterprise.bailian.aliyunportal.com.
     * * For the international site, the host is tokenplan-enterprise.modelstudio.aliyunportal.com.
     *
     * @param request - CreateTokenPlanInviteLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTokenPlanInviteLinkResponse
     *
     * @param CreateTokenPlanInviteLinkRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateTokenPlanInviteLinkResponse
     */
    public function createTokenPlanInviteLinkWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expireType) {
            @$query['ExpireType'] = $request->expireType;
        }

        if (null !== $request->ssoSource) {
            @$query['SsoSource'] = $request->ssoSource;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTokenPlanInviteLink',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/invite/link/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTokenPlanInviteLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an invitation link for a TokenPlan member.
     *
     * @remarks
     * A user can have only one valid invitation link.
     * If the user already has a valid invitation link, this operation returns the existing link.
     * To create a new link, call the RevokeTokenPlanInviteLink operation to invalidate the current link.
     * This operation returns only the generated token. The invitation link is concatenated in the following format: `https://{host}/accept-invite?token=[token]&orgId=[orgId]`.
     * * For the China site, the host is tokenplan-enterprise.bailian.aliyunportal.com.
     * * For the international site, the host is tokenplan-enterprise.modelstudio.aliyunportal.com.
     *
     * @param request - CreateTokenPlanInviteLinkRequest
     *
     * @returns CreateTokenPlanInviteLinkResponse
     *
     * @param CreateTokenPlanInviteLinkRequest $request
     *
     * @return CreateTokenPlanInviteLinkResponse
     */
    public function createTokenPlanInviteLink($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTokenPlanInviteLinkWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a UAC API key.
     *
     * @param request - CreateTokenPlanKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTokenPlanKeyResponse
     *
     * @param CreateTokenPlanKeyRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateTokenPlanKeyResponse
     */
    public function createTokenPlanKeyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountId) {
            @$query['AccountId'] = $request->accountId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTokenPlanKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/api-keys',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTokenPlanKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a UAC API key.
     *
     * @param request - CreateTokenPlanKeyRequest
     *
     * @returns CreateTokenPlanKeyResponse
     *
     * @param CreateTokenPlanKeyRequest $request
     *
     * @return CreateTokenPlanKeyResponse
     */
    public function createTokenPlanKey($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTokenPlanKeyWithOptions($request, $headers, $runtime);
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
        $query = [];
        if (null !== $request->serviceSite) {
            @$query['serviceSite'] = $request->serviceSite;
        }

        if (null !== $request->workspaceName) {
            @$query['workspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspace',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/workspaces',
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
     * Deletes an authentication API key.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApiKeyResponse
     *
     * @param string         $apiKeyId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteApiKeyResponse
     */
    public function deleteApiKeyWithOptions($apiKeyId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys/' . Url::percentEncode($apiKeyId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an authentication API key.
     *
     * @returns DeleteApiKeyResponse
     *
     * @param string $apiKeyId
     *
     * @return DeleteApiKeyResponse
     */
    public function deleteApiKey($apiKeyId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteApiKeyWithOptions($apiKeyId, $headers, $runtime);
    }

    /**
     * Deletes a workspace.
     *
     * @remarks
     * You can delete a workspace only if it meets the following conditional requirements:
     * 1. The workspace is not the default workspace.
     * 2. The workspace is not used to purchase other services, such as AMB.
     * 3. The workspace is not granted to Resource Access Management (RAM) users or RAM roles in permission management.
     * 4. No resources exist in the workspace, such as API keys, model deployments, or knowledge bases.
     *
     * @param request - DeleteWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceResponse
     *
     * @param string                 $workspaceId
     * @param DeleteWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspaceWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspace',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/workspaces/' . Url::percentEncode($workspaceId) . '',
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
     * @remarks
     * You can delete a workspace only if it meets the following conditional requirements:
     * 1. The workspace is not the default workspace.
     * 2. The workspace is not used to purchase other services, such as AMB.
     * 3. The workspace is not granted to Resource Access Management (RAM) users or RAM roles in permission management.
     * 4. No resources exist in the workspace, such as API keys, model deployments, or knowledge bases.
     *
     * @param request - DeleteWorkspaceRequest
     *
     * @returns DeleteWorkspaceResponse
     *
     * @param string                 $workspaceId
     * @param DeleteWorkspaceRequest $request
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspace($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Disables an API key.
     *
     * @remarks
     * You cannot disable an API key repeatedly.
     *
     * @param request - DisableApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApiKeyResponse
     *
     * @param string               $apiKeyId
     * @param DisableApiKeyRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DisableApiKeyResponse
     */
    public function disableApiKeyWithOptions($apiKeyId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DisableApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys/' . Url::percentEncode($apiKeyId) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables an API key.
     *
     * @remarks
     * You cannot disable an API key repeatedly.
     *
     * @param request - DisableApiKeyRequest
     *
     * @returns DisableApiKeyResponse
     *
     * @param string               $apiKeyId
     * @param DisableApiKeyRequest $request
     *
     * @return DisableApiKeyResponse
     */
    public function disableApiKey($apiKeyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableApiKeyWithOptions($apiKeyId, $request, $headers, $runtime);
    }

    /**
     * Performs a shutdown of log delivery of audit logs or inference logs for all models in a specified workspace.
     *
     * @remarks
     * This operation performs a shutdown of log delivery of audit logs or inference logs for all models in a specified workspace.
     * ### Before you begin
     * The identity used to invoke the operation must have access permissions to the target workspace. Before the shutdown of audit logs, you must first perform a shutdown of inference logs for the same workspace.
     * ### Usage notes
     * - Currently, only `resourceType=model` and `resourceId=all` are supported.
     * - If both audit logs and inference logs are enabled, invoke this operation with `telemetryType=InferenceLog` first, and then invoke it with `telemetryType=AuditLog`.
     * - Repeated invocations with the same configuration after shutdown do not update the configuration again. However, concurrent changes may still return a fault indicating that status changes are too frequent.
     * - This operation performs a shutdown of the log delivery configuration. The retention of historical logs is managed by the data retention policy in Simple Log Service.
     * - After a successful invocation, you can query the configuration by using `GetTelemetrySettings`. To re-enable the configuration, invoke `EnableTelemetry`.
     *
     * @param request - DisableTelemetryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableTelemetryResponse
     *
     * @param DisableTelemetryRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DisableTelemetryResponse
     */
    public function disableTelemetryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->resourceId) {
            @$query['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->telemetryType) {
            @$query['telemetryType'] = $request->telemetryType;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableTelemetry',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/telemetry-settings/disable',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableTelemetryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a shutdown of log delivery of audit logs or inference logs for all models in a specified workspace.
     *
     * @remarks
     * This operation performs a shutdown of log delivery of audit logs or inference logs for all models in a specified workspace.
     * ### Before you begin
     * The identity used to invoke the operation must have access permissions to the target workspace. Before the shutdown of audit logs, you must first perform a shutdown of inference logs for the same workspace.
     * ### Usage notes
     * - Currently, only `resourceType=model` and `resourceId=all` are supported.
     * - If both audit logs and inference logs are enabled, invoke this operation with `telemetryType=InferenceLog` first, and then invoke it with `telemetryType=AuditLog`.
     * - Repeated invocations with the same configuration after shutdown do not update the configuration again. However, concurrent changes may still return a fault indicating that status changes are too frequent.
     * - This operation performs a shutdown of the log delivery configuration. The retention of historical logs is managed by the data retention policy in Simple Log Service.
     * - After a successful invocation, you can query the configuration by using `GetTelemetrySettings`. To re-enable the configuration, invoke `EnableTelemetry`.
     *
     * @param request - DisableTelemetryRequest
     *
     * @returns DisableTelemetryResponse
     *
     * @param DisableTelemetryRequest $request
     *
     * @return DisableTelemetryResponse
     */
    public function disableTelemetry($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableTelemetryWithOptions($request, $headers, $runtime);
    }

    /**
     * Enables an API key.
     *
     * @remarks
     * You cannot enable an API key multiple times.
     *
     * @param request - EnableApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApiKeyResponse
     *
     * @param string              $apiKeyId
     * @param EnableApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return EnableApiKeyResponse
     */
    public function enableApiKeyWithOptions($apiKeyId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'EnableApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys/' . Url::percentEncode($apiKeyId) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables an API key.
     *
     * @remarks
     * You cannot enable an API key multiple times.
     *
     * @param request - EnableApiKeyRequest
     *
     * @returns EnableApiKeyResponse
     *
     * @param string              $apiKeyId
     * @param EnableApiKeyRequest $request
     *
     * @return EnableApiKeyResponse
     */
    public function enableApiKey($apiKeyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableApiKeyWithOptions($apiKeyId, $request, $headers, $runtime);
    }

    /**
     * Enables audit or inference log delivery for all models in a specified workspace.
     *
     * @remarks
     * *Make sure that you fully understand the [Billable methods and pricing](https://www.alibabacloud.com/help/en/sls/billing-overview/) of Simple Log Service before you invoke this operation.**
     * This operation enables model log telemetry for a specified workspace and configures log delivery to a log storage instance after initialization.
     * The following telemetry types are supported:
     * - **Model audit logs**: Records information such as the request identity, model name, duration, invocation status, and usage of model invocations.
     * - **Model inference logs**: Records the input and output information of model invocations.
     * ### Before you begin
     * 1. Simple Log Service is activated, and the service-linked role for Simple Log Service is authorized.
     * 2. The caller has access permissions to the target workspace.
     * 3. You have called `InitTelemetryStoreInstance` to initialize the storage instance for the corresponding log type, and confirmed that `instanceStatus` is `Ready` by calling `GetTelemetryStoreInstance`.
     * 4. Before enabling inference logs, you must first enable audit logs for the same workspace.
     * The mapping between the log types of this operation and the storage instance operations is as follows:
     * | `telemetryType` of this operation | `serviceType` of the storage instance operation |
     * |---|---|
     * | `AuditLog` | `ModelAuditLog` |
     * | `InferenceLog` | `ModelInferenceLog` |
     * ### Usage notes
     * - Currently, log delivery can only be enabled for all models in the target workspace. `resourceType` must be set to `model`, and `resourceId` must be set to `all`.
     * - You must call this operation separately to enable audit logs and inference logs.
     * - Repeated calls with the same configuration that is already enabled do not update the configuration again. Concurrent changes may still return an error indicating that the status changes too frequently.
     * - After a successful call, you can query the telemetry settings by calling `GetTelemetrySettings` and disable log delivery by calling `DisableTelemetry`.
     *
     * @param request - EnableTelemetryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableTelemetryResponse
     *
     * @param EnableTelemetryRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return EnableTelemetryResponse
     */
    public function enableTelemetryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->resourceId) {
            @$query['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->telemetryType) {
            @$query['telemetryType'] = $request->telemetryType;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableTelemetry',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/telemetry-settings/enable',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableTelemetryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables audit or inference log delivery for all models in a specified workspace.
     *
     * @remarks
     * *Make sure that you fully understand the [Billable methods and pricing](https://www.alibabacloud.com/help/en/sls/billing-overview/) of Simple Log Service before you invoke this operation.**
     * This operation enables model log telemetry for a specified workspace and configures log delivery to a log storage instance after initialization.
     * The following telemetry types are supported:
     * - **Model audit logs**: Records information such as the request identity, model name, duration, invocation status, and usage of model invocations.
     * - **Model inference logs**: Records the input and output information of model invocations.
     * ### Before you begin
     * 1. Simple Log Service is activated, and the service-linked role for Simple Log Service is authorized.
     * 2. The caller has access permissions to the target workspace.
     * 3. You have called `InitTelemetryStoreInstance` to initialize the storage instance for the corresponding log type, and confirmed that `instanceStatus` is `Ready` by calling `GetTelemetryStoreInstance`.
     * 4. Before enabling inference logs, you must first enable audit logs for the same workspace.
     * The mapping between the log types of this operation and the storage instance operations is as follows:
     * | `telemetryType` of this operation | `serviceType` of the storage instance operation |
     * |---|---|
     * | `AuditLog` | `ModelAuditLog` |
     * | `InferenceLog` | `ModelInferenceLog` |
     * ### Usage notes
     * - Currently, log delivery can only be enabled for all models in the target workspace. `resourceType` must be set to `model`, and `resourceId` must be set to `all`.
     * - You must call this operation separately to enable audit logs and inference logs.
     * - Repeated calls with the same configuration that is already enabled do not update the configuration again. Concurrent changes may still return an error indicating that the status changes too frequently.
     * - After a successful call, you can query the telemetry settings by calling `GetTelemetrySettings` and disable log delivery by calling `DisableTelemetry`.
     *
     * @param request - EnableTelemetryRequest
     *
     * @returns EnableTelemetryResponse
     *
     * @param EnableTelemetryRequest $request
     *
     * @return EnableTelemetryResponse
     */
    public function enableTelemetry($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableTelemetryWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the information about a specified API key.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApiKeyResponse
     *
     * @param string         $apiKeyId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetApiKeyResponse
     */
    public function getApiKeyWithOptions($apiKeyId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys/' . Url::percentEncode($apiKeyId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information about a specified API key.
     *
     * @returns GetApiKeyResponse
     *
     * @param string $apiKeyId
     *
     * @return GetApiKeyResponse
     */
    public function getApiKey($apiKeyId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getApiKeyWithOptions($apiKeyId, $headers, $runtime);
    }

    /**
     * Queries the billing overview.
     *
     * @param tmpReq - GetBillingOverviewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetBillingOverviewResponse
     *
     * @param GetBillingOverviewRequest $tmpReq
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetBillingOverviewResponse
     */
    public function getBillingOverviewWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetBillingOverviewShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'filter', 'json');
        }

        if (null !== $tmpReq->groupBy) {
            $request->groupByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->groupBy, 'groupBy', 'json');
        }

        if (null !== $tmpReq->timePeriod) {
            $request->timePeriodShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->timePeriod, 'timePeriod', 'json');
        }

        $query = [];
        if (null !== $request->billMonth) {
            @$query['billMonth'] = $request->billMonth;
        }

        if (null !== $request->filterShrink) {
            @$query['filter'] = $request->filterShrink;
        }

        if (null !== $request->granularity) {
            @$query['granularity'] = $request->granularity;
        }

        if (null !== $request->groupByShrink) {
            @$query['groupBy'] = $request->groupByShrink;
        }

        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->timePeriodShrink) {
            @$query['timePeriod'] = $request->timePeriodShrink;
        }

        if (null !== $request->topNum) {
            @$query['topNum'] = $request->topNum;
        }

        if (null !== $request->zeroFilter) {
            @$query['zeroFilter'] = $request->zeroFilter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetBillingOverview',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/billing/overview',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetBillingOverviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the billing overview.
     *
     * @param request - GetBillingOverviewRequest
     *
     * @returns GetBillingOverviewResponse
     *
     * @param GetBillingOverviewRequest $request
     *
     * @return GetBillingOverviewResponse
     */
    public function getBillingOverview($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getBillingOverviewWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries billing trends.
     *
     * @param tmpReq - GetBillingTrendRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetBillingTrendResponse
     *
     * @param GetBillingTrendRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetBillingTrendResponse
     */
    public function getBillingTrendWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetBillingTrendShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'filter', 'json');
        }

        if (null !== $tmpReq->groupBy) {
            $request->groupByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->groupBy, 'groupBy', 'json');
        }

        if (null !== $tmpReq->timePeriod) {
            $request->timePeriodShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->timePeriod, 'timePeriod', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['filter'] = $request->filterShrink;
        }

        if (null !== $request->granularity) {
            @$query['granularity'] = $request->granularity;
        }

        if (null !== $request->groupByShrink) {
            @$query['groupBy'] = $request->groupByShrink;
        }

        if (null !== $request->includeHistoryPeriod) {
            @$query['includeHistoryPeriod'] = $request->includeHistoryPeriod;
        }

        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->timePeriodShrink) {
            @$query['timePeriod'] = $request->timePeriodShrink;
        }

        if (null !== $request->topNum) {
            @$query['topNum'] = $request->topNum;
        }

        if (null !== $request->zeroFilter) {
            @$query['zeroFilter'] = $request->zeroFilter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetBillingTrend',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/billing/trend',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetBillingTrendResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries billing trends.
     *
     * @param request - GetBillingTrendRequest
     *
     * @returns GetBillingTrendResponse
     *
     * @param GetBillingTrendRequest $request
     *
     * @return GetBillingTrendResponse
     */
    public function getBillingTrend($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getBillingTrendWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specified organization.
     *
     * @remarks
     * Retrieves the details of a specified organization by using the organization ID.
     *
     * @param request - GetOrganizationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrganizationResponse
     *
     * @param GetOrganizationRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetOrganizationResponse
     */
    public function getOrganizationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOrganization',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOrganizationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified organization.
     *
     * @remarks
     * Retrieves the details of a specified organization by using the organization ID.
     *
     * @param request - GetOrganizationRequest
     *
     * @returns GetOrganizationResponse
     *
     * @param GetOrganizationRequest $request
     *
     * @return GetOrganizationResponse
     */
    public function getOrganization($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOrganizationWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the statistics information of organization members, including the total number of members, the number of administrators, the number of regular members, the number of members with allocated seats, and the number of members without allocated seats.
     *
     * @param request - GetOrganizationMemberSeatStatsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrganizationMemberSeatStatsResponse
     *
     * @param GetOrganizationMemberSeatStatsRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetOrganizationMemberSeatStatsResponse
     */
    public function getOrganizationMemberSeatStatsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOrganizationMemberSeatStats',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization/member-seat-stats',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOrganizationMemberSeatStatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the statistics information of organization members, including the total number of members, the number of administrators, the number of regular members, the number of members with allocated seats, and the number of members without allocated seats.
     *
     * @param request - GetOrganizationMemberSeatStatsRequest
     *
     * @returns GetOrganizationMemberSeatStatsResponse
     *
     * @param GetOrganizationMemberSeatStatsRequest $request
     *
     * @return GetOrganizationMemberSeatStatsResponse
     */
    public function getOrganizationMemberSeatStats($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOrganizationMemberSeatStatsWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query on seat details with paging.
     *
     * @param request - GetSubscriptionSeatDetailsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubscriptionSeatDetailsResponse
     *
     * @param GetSubscriptionSeatDetailsRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return GetSubscriptionSeatDetailsResponse
     */
    public function getSubscriptionSeatDetailsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceCode) {
            @$query['InstanceCode'] = $request->instanceCode;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryAssigned) {
            @$query['QueryAssigned'] = $request->queryAssigned;
        }

        if (null !== $request->seatId) {
            @$query['SeatId'] = $request->seatId;
        }

        if (null !== $request->seatType) {
            @$query['SeatType'] = $request->seatType;
        }

        if (null !== $request->statusList) {
            @$query['StatusList'] = $request->statusList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSubscriptionSeatDetails',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/subscription/seat-detail',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSubscriptionSeatDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on seat details with paging.
     *
     * @param request - GetSubscriptionSeatDetailsRequest
     *
     * @returns GetSubscriptionSeatDetailsResponse
     *
     * @param GetSubscriptionSeatDetailsRequest $request
     *
     * @return GetSubscriptionSeatDetailsResponse
     */
    public function getSubscriptionSeatDetails($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSubscriptionSeatDetailsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the member and seat count information for member management.
     *
     * @param request - GetSubscriptionStatsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubscriptionStatsResponse
     *
     * @param GetSubscriptionStatsRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetSubscriptionStatsResponse
     */
    public function getSubscriptionStatsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSubscriptionStats',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/subscription/stats',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSubscriptionStatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the member and seat count information for member management.
     *
     * @param request - GetSubscriptionStatsRequest
     *
     * @returns GetSubscriptionStatsResponse
     *
     * @param GetSubscriptionStatsRequest $request
     *
     * @return GetSubscriptionStatsResponse
     */
    public function getSubscriptionStats($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSubscriptionStatsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the observability settings for model audit logs or inference logs of the current account.
     *
     * @remarks
     * This operation queries the observability configurations for model audit logs or inference logs of the current account.
     * ### Query scope
     * - resourceType currently supports only `model`. resourceIds currently supports only `["all"]`.
     * - If a sub-workspace ID is used, only the configurations of that workspace are returned.
     * - If a main workspace ID is used, configurations of multiple workspaces under the account may be returned. Refer to the workspaceId in each record.
     * - Use telemetryType=AuditLog to query audit logs and telemetryType=InferenceLog to query inference logs.
     * ### Result description
     * This operation returns the saved observability settings. It does not perform storage initialization or toggle operations, nor does it check the actual delivery status of Simple Log Service (SLS) or CloudMonitor (CMS) in real time. If no matching configuration is found, data: [] is returned. An empty array is not equivalent to returning a `disable` record.
     * telemetryStatus=`enable` indicates that the configuration is enabled, and `disable` indicates that the configuration is disabled. To verify the storage readiness, call GetTelemetryStoreInstance.
     *
     * @param tmpReq - GetTelemetrySettingsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTelemetrySettingsResponse
     *
     * @param GetTelemetrySettingsRequest $tmpReq
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetTelemetrySettingsResponse
     */
    public function getTelemetrySettingsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetTelemetrySettingsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceIds) {
            $request->resourceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceIds, 'resourceIds', 'json');
        }

        $query = [];
        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->resourceIdsShrink) {
            @$query['resourceIds'] = $request->resourceIdsShrink;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->telemetryType) {
            @$query['telemetryType'] = $request->telemetryType;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTelemetrySettings',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/telemetry-settings',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTelemetrySettingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the observability settings for model audit logs or inference logs of the current account.
     *
     * @remarks
     * This operation queries the observability configurations for model audit logs or inference logs of the current account.
     * ### Query scope
     * - resourceType currently supports only `model`. resourceIds currently supports only `["all"]`.
     * - If a sub-workspace ID is used, only the configurations of that workspace are returned.
     * - If a main workspace ID is used, configurations of multiple workspaces under the account may be returned. Refer to the workspaceId in each record.
     * - Use telemetryType=AuditLog to query audit logs and telemetryType=InferenceLog to query inference logs.
     * ### Result description
     * This operation returns the saved observability settings. It does not perform storage initialization or toggle operations, nor does it check the actual delivery status of Simple Log Service (SLS) or CloudMonitor (CMS) in real time. If no matching configuration is found, data: [] is returned. An empty array is not equivalent to returning a `disable` record.
     * telemetryStatus=`enable` indicates that the configuration is enabled, and `disable` indicates that the configuration is disabled. To verify the storage readiness, call GetTelemetryStoreInstance.
     *
     * @param request - GetTelemetrySettingsRequest
     *
     * @returns GetTelemetrySettingsResponse
     *
     * @param GetTelemetrySettingsRequest $request
     *
     * @return GetTelemetrySettingsResponse
     */
    public function getTelemetrySettings($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTelemetrySettingsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the service activation status and observability storage instance status for the log type associated with the current account.
     *
     * @remarks
     * Queries the activation status of Simple Log Service and the observability storage instance status for the log type associated with the current account. This operation does not create a new observability storage instance or enable log delivery for the workspace.
     * ### Prerequisites and sharing scope
     * - The caller has workspace access permissions and has completed the authorization of the service-linked role for Simple Log Service.
     * - Model log storage instances are shared by account, current service region, and log type. The `workspaceId` is used for authentication and call context, and does not mean that each workspace has an independent storage instance.
     * - `serviceType=ModelAuditLog` corresponds to model audit logs. `ModelInferenceLog` corresponds to model inference logs.
     * ### Response status
     * If Simple Log Service is not activated, the operation can still return `success=true` and `serviceOpenStatus=false`. In this case, the instance status and instance information may be empty. Activate Simple Log Service first.
     * If Simple Log Service is activated, determine the instance status based on `instanceStatus`:
     * | instanceStatus | Meaning | Recommended action |
     * |---|---|---|
     * | `NotExist` | No storage instance is found. | Call `InitTelemetryStoreInstance` to initialize the instance. |
     * | `NotReady` | The instance is being initialized or is temporarily unavailable for queries. | Retry the query later. |
     * | `Ready` | The storage instance is ready. | Call `EnableTelemetry` to enable log delivery. |
     * `success=true` only indicates that the current query is successful. It does not mean that the instance is ready or that log delivery is enabled. To check the log delivery switch, call `GetTelemetrySettings`.
     *
     * @param request - GetTelemetryStoreInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTelemetryStoreInstanceResponse
     *
     * @param GetTelemetryStoreInstanceRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GetTelemetryStoreInstanceResponse
     */
    public function getTelemetryStoreInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->serviceType) {
            @$query['serviceType'] = $request->serviceType;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTelemetryStoreInstance',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/telemetry-store-instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTelemetryStoreInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the service activation status and observability storage instance status for the log type associated with the current account.
     *
     * @remarks
     * Queries the activation status of Simple Log Service and the observability storage instance status for the log type associated with the current account. This operation does not create a new observability storage instance or enable log delivery for the workspace.
     * ### Prerequisites and sharing scope
     * - The caller has workspace access permissions and has completed the authorization of the service-linked role for Simple Log Service.
     * - Model log storage instances are shared by account, current service region, and log type. The `workspaceId` is used for authentication and call context, and does not mean that each workspace has an independent storage instance.
     * - `serviceType=ModelAuditLog` corresponds to model audit logs. `ModelInferenceLog` corresponds to model inference logs.
     * ### Response status
     * If Simple Log Service is not activated, the operation can still return `success=true` and `serviceOpenStatus=false`. In this case, the instance status and instance information may be empty. Activate Simple Log Service first.
     * If Simple Log Service is activated, determine the instance status based on `instanceStatus`:
     * | instanceStatus | Meaning | Recommended action |
     * |---|---|---|
     * | `NotExist` | No storage instance is found. | Call `InitTelemetryStoreInstance` to initialize the instance. |
     * | `NotReady` | The instance is being initialized or is temporarily unavailable for queries. | Retry the query later. |
     * | `Ready` | The storage instance is ready. | Call `EnableTelemetry` to enable log delivery. |
     * `success=true` only indicates that the current query is successful. It does not mean that the instance is ready or that log delivery is enabled. To check the log delivery switch, call `GetTelemetrySettings`.
     *
     * @param request - GetTelemetryStoreInstanceRequest
     *
     * @returns GetTelemetryStoreInstanceResponse
     *
     * @param GetTelemetryStoreInstanceRequest $request
     *
     * @return GetTelemetryStoreInstanceResponse
     */
    public function getTelemetryStoreInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTelemetryStoreInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details and organization information of a TokenPlan account.
     *
     * @remarks
     * Retrieves the account information from the TokenPlan management platform when logged on.
     *
     * @param request - GetTokenPlanAccountDetailRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTokenPlanAccountDetailResponse
     *
     * @param GetTokenPlanAccountDetailRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GetTokenPlanAccountDetailResponse
     */
    public function getTokenPlanAccountDetailWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTokenPlanAccountDetail',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/account',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTokenPlanAccountDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details and organization information of a TokenPlan account.
     *
     * @remarks
     * Retrieves the account information from the TokenPlan management platform when logged on.
     *
     * @param request - GetTokenPlanAccountDetailRequest
     *
     * @returns GetTokenPlanAccountDetailResponse
     *
     * @param GetTokenPlanAccountDetailRequest $request
     *
     * @return GetTokenPlanAccountDetailResponse
     */
    public function getTokenPlanAccountDetail($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTokenPlanAccountDetailWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the invitation link for a TokenPlan member.
     *
     * @remarks
     * This operation returns only the generated token and expiration time. The invitation link is concatenated in the following format: `https://{host}/accept-invite?token=[token]&orgId=[orgId]`.
     * * For the China site, the host is tokenplan-enterprise.bailian.aliyunportal.com.
     * * For the international site, the host is tokenplan-enterprise.modelstudio.aliyunportal.com.
     *
     * @param request - GetTokenPlanInviteLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTokenPlanInviteLinkResponse
     *
     * @param GetTokenPlanInviteLinkRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetTokenPlanInviteLinkResponse
     */
    public function getTokenPlanInviteLinkWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTokenPlanInviteLink',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/invite/link/get',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTokenPlanInviteLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the invitation link for a TokenPlan member.
     *
     * @remarks
     * This operation returns only the generated token and expiration time. The invitation link is concatenated in the following format: `https://{host}/accept-invite?token=[token]&orgId=[orgId]`.
     * * For the China site, the host is tokenplan-enterprise.bailian.aliyunportal.com.
     * * For the international site, the host is tokenplan-enterprise.modelstudio.aliyunportal.com.
     *
     * @param request - GetTokenPlanInviteLinkRequest
     *
     * @returns GetTokenPlanInviteLinkResponse
     *
     * @param GetTokenPlanInviteLinkRequest $request
     *
     * @return GetTokenPlanInviteLinkResponse
     */
    public function getTokenPlanInviteLink($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTokenPlanInviteLinkWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the TokenPlan member invitation configuration.
     *
     * @param request - GetTokenPlanOrgInviteConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTokenPlanOrgInviteConfigResponse
     *
     * @param GetTokenPlanOrgInviteConfigRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return GetTokenPlanOrgInviteConfigResponse
     */
    public function getTokenPlanOrgInviteConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTokenPlanOrgInviteConfig',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/invite/config/get',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTokenPlanOrgInviteConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the TokenPlan member invitation configuration.
     *
     * @param request - GetTokenPlanOrgInviteConfigRequest
     *
     * @returns GetTokenPlanOrgInviteConfigResponse
     *
     * @param GetTokenPlanOrgInviteConfigRequest $request
     *
     * @return GetTokenPlanOrgInviteConfigResponse
     */
    public function getTokenPlanOrgInviteConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTokenPlanOrgInviteConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Initializes the observability storage instance for the specified log type of the current account and returns the service activation status and instance status.
     *
     * @remarks
     * *Before you invoke this operation, make sure that you fully understand the [Billable methods and pricing](https://www.alibabacloud.com/help/en/sls/billing-overview/) of Simple Log Service (SLS).**
     * Initializes the observability storage instance for the specified log type of the current account. If the instance is ready, the current instance status is returned. If initialization is required, the corresponding storage resources are created or prepared. After initialization, you must invoke `EnableTelemetry` to enable log delivery for the workspace.
     * ### Prerequisites and sharing scope
     * - The caller has workspace access permissions and has completed the authorization of the service-linked role for Simple Log Service.
     * - Activate Simple Log Service first. This operation does not activate Simple Log Service on your behalf.
     * - Model log storage instances are shared by account, current service region, and log type. The `workspaceId` is used for authentication and call context, and does not mean that each workspace has an independent storage instance.
     * - `serviceType=ModelAuditLog` corresponds to model audit logs. `ModelInferenceLog` corresponds to model inference logs. The two log types must be initialized separately.
     * ### Status and What to do next
     * If Simple Log Service is not activated, the operation can return a Normal response with `success=true` and `serviceOpenStatus=false`. The instance status and instance information may be empty. Activate Simple Log Service first.
     * | instanceStatus | Meaning | Recommended operation |
     * |---|---|---|
     * | `NotExist` | No storage instance is found. | Invoke `InitTelemetryStoreInstance` to initialize the instance. |
     * | `NotReady` | The instance is in initialization or is temporarily unqueryable. | Query again later. |
     * | `Ready` | The storage instance is ready. | Invoke `EnableTelemetry` to enable delivery. |
     * Initialization may not be completed within a single invoke. If `NotReady` is returned, invoke `GetTelemetryStoreInstance` later to query the status, and then invoke `EnableTelemetry` after the status becomes `Ready`. If a ready instance already exists, repeated invokes return the existing instance status.
     * `success=true` indicates that the current request is processed successfully. It does not indicate that the instance is ready or that log delivery for the workspace is enabled.
     *
     * @param request - InitTelemetryStoreInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InitTelemetryStoreInstanceResponse
     *
     * @param InitTelemetryStoreInstanceRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return InitTelemetryStoreInstanceResponse
     */
    public function initTelemetryStoreInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->serviceType) {
            @$query['serviceType'] = $request->serviceType;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InitTelemetryStoreInstance',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/telemetry-store-instances',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InitTelemetryStoreInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initializes the observability storage instance for the specified log type of the current account and returns the service activation status and instance status.
     *
     * @remarks
     * *Before you invoke this operation, make sure that you fully understand the [Billable methods and pricing](https://www.alibabacloud.com/help/en/sls/billing-overview/) of Simple Log Service (SLS).**
     * Initializes the observability storage instance for the specified log type of the current account. If the instance is ready, the current instance status is returned. If initialization is required, the corresponding storage resources are created or prepared. After initialization, you must invoke `EnableTelemetry` to enable log delivery for the workspace.
     * ### Prerequisites and sharing scope
     * - The caller has workspace access permissions and has completed the authorization of the service-linked role for Simple Log Service.
     * - Activate Simple Log Service first. This operation does not activate Simple Log Service on your behalf.
     * - Model log storage instances are shared by account, current service region, and log type. The `workspaceId` is used for authentication and call context, and does not mean that each workspace has an independent storage instance.
     * - `serviceType=ModelAuditLog` corresponds to model audit logs. `ModelInferenceLog` corresponds to model inference logs. The two log types must be initialized separately.
     * ### Status and What to do next
     * If Simple Log Service is not activated, the operation can return a Normal response with `success=true` and `serviceOpenStatus=false`. The instance status and instance information may be empty. Activate Simple Log Service first.
     * | instanceStatus | Meaning | Recommended operation |
     * |---|---|---|
     * | `NotExist` | No storage instance is found. | Invoke `InitTelemetryStoreInstance` to initialize the instance. |
     * | `NotReady` | The instance is in initialization or is temporarily unqueryable. | Query again later. |
     * | `Ready` | The storage instance is ready. | Invoke `EnableTelemetry` to enable delivery. |
     * Initialization may not be completed within a single invoke. If `NotReady` is returned, invoke `GetTelemetryStoreInstance` later to query the status, and then invoke `EnableTelemetry` after the status becomes `Ready`. If a ready instance already exists, repeated invokes return the existing instance status.
     * `success=true` indicates that the current request is processed successfully. It does not indicate that the instance is ready or that log delivery for the workspace is enabled.
     *
     * @param request - InitTelemetryStoreInstanceRequest
     *
     * @returns InitTelemetryStoreInstanceResponse
     *
     * @param InitTelemetryStoreInstanceRequest $request
     *
     * @return InitTelemetryStoreInstanceResponse
     */
    public function initTelemetryStoreInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->initTelemetryStoreInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of API Key authentication credentials.
     *
     * @param request - ListApiKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApiKeysResponse
     *
     * @param ListApiKeysRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListApiKeysResponse
     */
    public function listApiKeysWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->apiKeyId) {
            @$query['apiKeyId'] = $request->apiKeyId;
        }

        if (null !== $request->description) {
            @$query['description'] = $request->description;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApiKeys',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListApiKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of API Key authentication credentials.
     *
     * @param request - ListApiKeysRequest
     *
     * @returns ListApiKeysResponse
     *
     * @param ListApiKeysRequest $request
     *
     * @return ListApiKeysResponse
     */
    public function listApiKeys($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listApiKeysWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the model throttling configurations for a workspace.
     *
     * @param request - ListModelLimitsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListModelLimitsResponse
     *
     * @param ListModelLimitsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListModelLimitsResponse
     */
    public function listModelLimitsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$query['model'] = $request->model;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListModelLimits',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/models/limits',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListModelLimitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the model throttling configurations for a workspace.
     *
     * @param request - ListModelLimitsRequest
     *
     * @returns ListModelLimitsResponse
     *
     * @param ListModelLimitsRequest $request
     *
     * @return ListModelLimitsResponse
     */
    public function listModelLimits($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listModelLimitsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries model authorizations in a workspace.
     *
     * @remarks
     * ## Request description
     * - Specify the workspace to query by using `workspaceId` (required and cannot be empty).
     * - Uses token-based pagination: `nextToken` is a string offset and is not required for the first page. The default value of `maxResults` is 20. If the value exceeds the upper limit, the `InvalidParameter.maxResults` error is returned.
     * - `authorizationScope` controls the query dimension: `AUTHORIZED` specifies models that are authorized for the specified action, and `AUTHORIZABLE` specifies all authorizable directories.
     * - `modelAction` specifies the authorization action dimension. Currently, only `INFERENCE` is supported. If this parameter is left empty, the default value `INFERENCE` is used.
     * - `filter` supports filtering by `name` (fuzzy match for model and name) or `model` (exact match for a single model).
     * - Returns `TokenBasedPage`, which contains the authorization status (inference, fine-tuning, and deployment) and throttling information for each model.
     *
     * @param request - ListModelPermissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListModelPermissionsResponse
     *
     * @param ListModelPermissionsRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListModelPermissionsResponse
     */
    public function listModelPermissionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationScope) {
            @$query['authorizationScope'] = $request->authorizationScope;
        }

        if (null !== $request->filter) {
            @$query['filter'] = $request->filter;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->modelAction) {
            @$query['modelAction'] = $request->modelAction;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListModelPermissions',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/models/permissions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListModelPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries model authorizations in a workspace.
     *
     * @remarks
     * ## Request description
     * - Specify the workspace to query by using `workspaceId` (required and cannot be empty).
     * - Uses token-based pagination: `nextToken` is a string offset and is not required for the first page. The default value of `maxResults` is 20. If the value exceeds the upper limit, the `InvalidParameter.maxResults` error is returned.
     * - `authorizationScope` controls the query dimension: `AUTHORIZED` specifies models that are authorized for the specified action, and `AUTHORIZABLE` specifies all authorizable directories.
     * - `modelAction` specifies the authorization action dimension. Currently, only `INFERENCE` is supported. If this parameter is left empty, the default value `INFERENCE` is used.
     * - `filter` supports filtering by `name` (fuzzy match for model and name) or `model` (exact match for a single model).
     * - Returns `TokenBasedPage`, which contains the authorization status (inference, fine-tuning, and deployment) and throttling information for each model.
     *
     * @param request - ListModelPermissionsRequest
     *
     * @returns ListModelPermissionsResponse
     *
     * @param ListModelPermissionsRequest $request
     *
     * @return ListModelPermissionsResponse
     */
    public function listModelPermissions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listModelPermissionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of models.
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
        if (null !== $tmpReq->capabilities) {
            $request->capabilitiesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->capabilities, 'capabilities', 'json');
        }

        if (null !== $tmpReq->features) {
            $request->featuresShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->features, 'features', 'json');
        }

        if (null !== $tmpReq->providers) {
            $request->providersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->providers, 'providers', 'json');
        }

        $query = [];
        if (null !== $request->capabilitiesShrink) {
            @$query['capabilities'] = $request->capabilitiesShrink;
        }

        if (null !== $request->contextWindow) {
            @$query['contextWindow'] = $request->contextWindow;
        }

        if (null !== $request->featuresShrink) {
            @$query['features'] = $request->featuresShrink;
        }

        if (null !== $request->language) {
            @$query['language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$query['model'] = $request->model;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->providersShrink) {
            @$query['providers'] = $request->providersShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListModels',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/models',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListModelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of models.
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
     * Queries a list of organization members, including seat information. Supports filtering by name, status, and seat allocation status, and supports pagination.
     *
     * @param request - ListOrganizationMembersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationMembersResponse
     *
     * @param ListOrganizationMembersRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListOrganizationMembersResponse
     */
    public function listOrganizationMembersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->hasSeat) {
            @$query['HasSeat'] = $request->hasSeat;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOrganizationMembers',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization/members',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOrganizationMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of organization members, including seat information. Supports filtering by name, status, and seat allocation status, and supports pagination.
     *
     * @param request - ListOrganizationMembersRequest
     *
     * @returns ListOrganizationMembersResponse
     *
     * @param ListOrganizationMembersRequest $request
     *
     * @return ListOrganizationMembersResponse
     */
    public function listOrganizationMembers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOrganizationMembersWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of shared packages by paging.
     *
     * @param request - ListSubscriptionSharedPackagesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSubscriptionSharedPackagesResponse
     *
     * @param ListSubscriptionSharedPackagesRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListSubscriptionSharedPackagesResponse
     */
    public function listSubscriptionSharedPackagesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->statusList) {
            @$query['StatusList'] = $request->statusList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSubscriptionSharedPackages',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/subscription/shared-packages',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSubscriptionSharedPackagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of shared packages by paging.
     *
     * @param request - ListSubscriptionSharedPackagesRequest
     *
     * @returns ListSubscriptionSharedPackagesResponse
     *
     * @param ListSubscriptionSharedPackagesRequest $request
     *
     * @return ListSubscriptionSharedPackagesResponse
     */
    public function listSubscriptionSharedPackages($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSubscriptionSharedPackagesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of workspaces.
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
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        if (null !== $request->workspaceName) {
            @$query['workspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaces',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/workspaces',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspacesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of workspaces.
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
     * Queries budget details.
     *
     * @param tmpReq - QueryPayAsYouGoQuotaRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryPayAsYouGoQuotaRuleResponse
     *
     * @param QueryPayAsYouGoQuotaRuleRequest $tmpReq
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryPayAsYouGoQuotaRuleResponse
     */
    public function queryPayAsYouGoQuotaRuleWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryPayAsYouGoQuotaRuleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->accSubObjValues) {
            $request->accSubObjValuesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->accSubObjValues, 'accSubObjValues', 'json');
        }

        $query = [];
        if (null !== $request->accSubObjType) {
            @$query['accSubObjType'] = $request->accSubObjType;
        }

        if (null !== $request->accSubObjValuesShrink) {
            @$query['accSubObjValues'] = $request->accSubObjValuesShrink;
        }

        if (null !== $request->billTime) {
            @$query['billTime'] = $request->billTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryPayAsYouGoQuotaRule',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/budget/queryPayAsYouGoQuotaRule',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryPayAsYouGoQuotaRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries budget details.
     *
     * @param request - QueryPayAsYouGoQuotaRuleRequest
     *
     * @returns QueryPayAsYouGoQuotaRuleResponse
     *
     * @param QueryPayAsYouGoQuotaRuleRequest $request
     *
     * @return QueryPayAsYouGoQuotaRuleResponse
     */
    public function queryPayAsYouGoQuotaRule($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryPayAsYouGoQuotaRuleWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes organization members. Before removal, checks whether the member holds a seat. If the member holds a seat, the removal is rejected.
     *
     * @param request - RemoveOrganizationMemberRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveOrganizationMemberResponse
     *
     * @param RemoveOrganizationMemberRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return RemoveOrganizationMemberResponse
     */
    public function removeOrganizationMemberWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountIds) {
            @$query['AccountIds'] = $request->accountIds;
        }

        if (null !== $request->locale) {
            @$query['Locale'] = $request->locale;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveOrganizationMember',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization/member-removals',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveOrganizationMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes organization members. Before removal, checks whether the member holds a seat. If the member holds a seat, the removal is rejected.
     *
     * @param request - RemoveOrganizationMemberRequest
     *
     * @returns RemoveOrganizationMemberResponse
     *
     * @param RemoveOrganizationMemberRequest $request
     *
     * @return RemoveOrganizationMemberResponse
     */
    public function removeOrganizationMember($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeOrganizationMemberWithOptions($request, $headers, $runtime);
    }

    /**
     * Resets an API key.
     *
     * @remarks
     * Only the API key changes. The API key ID remains unchanged.
     *
     * @param request - ResetApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetApiKeyResponse
     *
     * @param string             $apiKeyId
     * @param ResetApiKeyRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ResetApiKeyResponse
     */
    public function resetApiKeyWithOptions($apiKeyId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ResetApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys/' . Url::percentEncode($apiKeyId) . '/reset',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ResetApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets an API key.
     *
     * @remarks
     * Only the API key changes. The API key ID remains unchanged.
     *
     * @param request - ResetApiKeyRequest
     *
     * @returns ResetApiKeyResponse
     *
     * @param string             $apiKeyId
     * @param ResetApiKeyRequest $request
     *
     * @return ResetApiKeyResponse
     */
    public function resetApiKey($apiKeyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->resetApiKeyWithOptions($apiKeyId, $request, $headers, $runtime);
    }

    /**
     * Revokes the TokenPlan member invitation link.
     *
     * @param request - RevokeTokenPlanInviteLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeTokenPlanInviteLinkResponse
     *
     * @param RevokeTokenPlanInviteLinkRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return RevokeTokenPlanInviteLinkResponse
     */
    public function revokeTokenPlanInviteLinkWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RevokeTokenPlanInviteLink',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/invite/link/revoke',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RevokeTokenPlanInviteLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the TokenPlan member invitation link.
     *
     * @param request - RevokeTokenPlanInviteLinkRequest
     *
     * @returns RevokeTokenPlanInviteLinkResponse
     *
     * @param RevokeTokenPlanInviteLinkRequest $request
     *
     * @return RevokeTokenPlanInviteLinkResponse
     */
    public function revokeTokenPlanInviteLink($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->revokeTokenPlanInviteLinkWithOptions($request, $headers, $runtime);
    }

    /**
     * Resets the UAC API key.
     *
     * @remarks
     * Only the API key changes. The API key ID remains unchanged.
     *
     * @param request - RotateTokenPlanKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RotateTokenPlanKeyResponse
     *
     * @param RotateTokenPlanKeyRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return RotateTokenPlanKeyResponse
     */
    public function rotateTokenPlanKeyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->apiKeyId) {
            @$query['ApiKeyId'] = $request->apiKeyId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RotateTokenPlanKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/api-key-rotations',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RotateTokenPlanKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the UAC API key.
     *
     * @remarks
     * Only the API key changes. The API key ID remains unchanged.
     *
     * @param request - RotateTokenPlanKeyRequest
     *
     * @returns RotateTokenPlanKeyResponse
     *
     * @param RotateTokenPlanKeyRequest $request
     *
     * @return RotateTokenPlanKeyResponse
     */
    public function rotateTokenPlanKey($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->rotateTokenPlanKeyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a budget.
     *
     * @param tmpReq - SetPayAsYouGoQuotaRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetPayAsYouGoQuotaRuleResponse
     *
     * @param SetPayAsYouGoQuotaRuleRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return SetPayAsYouGoQuotaRuleResponse
     */
    public function setPayAsYouGoQuotaRuleWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new SetPayAsYouGoQuotaRuleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->accSubObjValues) {
            $request->accSubObjValuesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->accSubObjValues, 'accSubObjValues', 'json');
        }

        $query = [];
        if (null !== $request->accSubObjType) {
            @$query['accSubObjType'] = $request->accSubObjType;
        }

        if (null !== $request->accSubObjValuesShrink) {
            @$query['accSubObjValues'] = $request->accSubObjValuesShrink;
        }

        if (null !== $request->alertStatus) {
            @$query['alertStatus'] = $request->alertStatus;
        }

        if (null !== $request->alertThresholdAmount) {
            @$query['alertThresholdAmount'] = $request->alertThresholdAmount;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->thresholdAmount) {
            @$query['thresholdAmount'] = $request->thresholdAmount;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetPayAsYouGoQuotaRule',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/budget/setPayAsYouGoQuotaRule',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetPayAsYouGoQuotaRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a budget.
     *
     * @param request - SetPayAsYouGoQuotaRuleRequest
     *
     * @returns SetPayAsYouGoQuotaRuleResponse
     *
     * @param SetPayAsYouGoQuotaRuleRequest $request
     *
     * @return SetPayAsYouGoQuotaRuleResponse
     */
    public function setPayAsYouGoQuotaRule($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setPayAsYouGoQuotaRuleWithOptions($request, $headers, $runtime);
    }

    /**
     * Configures the member invitation settings for a TokenPlan.
     *
     * @param request - SetTokenPlanOrgInviteConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetTokenPlanOrgInviteConfigResponse
     *
     * @param SetTokenPlanOrgInviteConfigRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return SetTokenPlanOrgInviteConfigResponse
     */
    public function setTokenPlanOrgInviteConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->defaultRoleId) {
            @$query['DefaultRoleId'] = $request->defaultRoleId;
        }

        if (null !== $request->seatAssignStrategy) {
            @$query['SeatAssignStrategy'] = $request->seatAssignStrategy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetTokenPlanOrgInviteConfig',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/invite/config/set',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetTokenPlanOrgInviteConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the member invitation settings for a TokenPlan.
     *
     * @param request - SetTokenPlanOrgInviteConfigRequest
     *
     * @returns SetTokenPlanOrgInviteConfigResponse
     *
     * @param SetTokenPlanOrgInviteConfigRequest $request
     *
     * @return SetTokenPlanOrgInviteConfigResponse
     */
    public function setTokenPlanOrgInviteConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setTokenPlanOrgInviteConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Modifies the information of an API key.
     *
     * @param request - UpdateApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApiKeyResponse
     *
     * @param string              $apiKeyId
     * @param UpdateApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateApiKeyResponse
     */
    public function updateApiKeyWithOptions($apiKeyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['description'] = $request->description;
        }

        $body = [];
        if (null !== $request->auth) {
            @$body['auth'] = $request->auth;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateApiKey',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/apikeys/' . Url::percentEncode($apiKeyId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the information of an API key.
     *
     * @param request - UpdateApiKeyRequest
     *
     * @returns UpdateApiKeyResponse
     *
     * @param string              $apiKeyId
     * @param UpdateApiKeyRequest $request
     *
     * @return UpdateApiKeyResponse
     */
    public function updateApiKey($apiKeyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateApiKeyWithOptions($apiKeyId, $request, $headers, $runtime);
    }

    /**
     * Updates the model throttling settings for a workspace.
     *
     * @param tmpReq - UpdateModelLimitsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateModelLimitsResponse
     *
     * @param UpdateModelLimitsRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateModelLimitsResponse
     */
    public function updateModelLimitsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateModelLimitsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->workspaceLimits) {
            $request->workspaceLimitsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->workspaceLimits, 'workspaceLimits', 'json');
        }

        $body = [];
        if (null !== $request->workspaceId) {
            @$body['workspaceId'] = $request->workspaceId;
        }

        if (null !== $request->workspaceLimitsShrink) {
            @$body['workspaceLimits'] = $request->workspaceLimitsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateModelLimits',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/models/limits',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateModelLimitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the model throttling settings for a workspace.
     *
     * @param request - UpdateModelLimitsRequest
     *
     * @returns UpdateModelLimitsResponse
     *
     * @param UpdateModelLimitsRequest $request
     *
     * @return UpdateModelLimitsResponse
     */
    public function updateModelLimits($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateModelLimitsWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the model authorization for a workspace.
     *
     * @param request - UpdateModelPermissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateModelPermissionsResponse
     *
     * @param UpdateModelPermissionsRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateModelPermissionsResponse
     */
    public function updateModelPermissionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessAllEntities) {
            @$body['accessAllEntities'] = $request->accessAllEntities;
        }

        if (null !== $request->models) {
            @$body['models'] = $request->models;
        }

        if (null !== $request->workspaceId) {
            @$body['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateModelPermissions',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/modelstudio/models/permissions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateModelPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the model authorization for a workspace.
     *
     * @param request - UpdateModelPermissionsRequest
     *
     * @returns UpdateModelPermissionsResponse
     *
     * @param UpdateModelPermissionsRequest $request
     *
     * @return UpdateModelPermissionsResponse
     */
    public function updateModelPermissions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateModelPermissionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the organization information.
     *
     * @param request - UpdateOrganizationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOrganizationResponse
     *
     * @param UpdateOrganizationRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateOrganizationResponse
     */
    public function updateOrganizationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOrganization',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOrganizationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the organization information.
     *
     * @param request - UpdateOrganizationRequest
     *
     * @returns UpdateOrganizationResponse
     *
     * @param UpdateOrganizationRequest $request
     *
     * @return UpdateOrganizationResponse
     */
    public function updateOrganization($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOrganizationWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the roles of organization members.
     *
     * @param request - UpdateOrganizationMemberRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOrganizationMemberResponse
     *
     * @param UpdateOrganizationMemberRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateOrganizationMemberResponse
     */
    public function updateOrganizationMemberWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountIds) {
            @$query['AccountIds'] = $request->accountIds;
        }

        if (null !== $request->newRoleCode) {
            @$query['NewRoleCode'] = $request->newRoleCode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOrganizationMember',
            'version' => '2026-02-10',
            'protocol' => 'HTTPS',
            'pathname' => '/tokenplan/organization/members/update',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOrganizationMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the roles of organization members.
     *
     * @param request - UpdateOrganizationMemberRequest
     *
     * @returns UpdateOrganizationMemberResponse
     *
     * @param UpdateOrganizationMemberRequest $request
     *
     * @return UpdateOrganizationMemberResponse
     */
    public function updateOrganizationMember($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOrganizationMemberWithOptions($request, $headers, $runtime);
    }
}
