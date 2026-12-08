<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20210602;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Ecd\V20210602\Models\CreateTenantSkillRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\CreateTenantSkillResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\CreateTenantSkillShrinkRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\DeleteTenantSkillsRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\DeleteTenantSkillsResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\GetOssStsTokenRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\GetOssStsTokenResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\GetParseProgressRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\GetParseProgressResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListGlobalDesktopRuleRelRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListGlobalDesktopRuleRelResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListSecureSkillIdentitiesRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListSecureSkillIdentitiesResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListSkillAuthedIdentitiesRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListSkillAuthedIdentitiesResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListSkillsRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListSkillsResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListTenantAppRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ListTenantAppResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ParseSkillPackageRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\ParseSkillPackageResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\SetIdentitySkillAuthRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\SetIdentitySkillAuthResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\SetIdentitySkillSecurityRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\SetIdentitySkillSecurityResponse;
use AlibabaCloud\SDK\Ecd\V20210602\Models\SetTenantSkillEnabledRequest;
use AlibabaCloud\SDK\Ecd\V20210602\Models\SetTenantSkillEnabledResponse;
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
     * Creates a tenant skill.
     *
     * @param tmpReq - CreateTenantSkillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTenantSkillResponse
     *
     * @param CreateTenantSkillRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateTenantSkillResponse
     */
    public function createTenantSkillWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateTenantSkillShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->envVars) {
            $request->envVarsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->envVars, 'EnvVars', 'json');
        }

        $query = [];
        if (null !== $request->apiKey) {
            @$query['ApiKey'] = $request->apiKey;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
        }

        if (null !== $request->envVarsShrink) {
            @$query['EnvVars'] = $request->envVarsShrink;
        }

        if (null !== $request->iconETag) {
            @$query['IconETag'] = $request->iconETag;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        if (null !== $request->skillIcon) {
            @$query['SkillIcon'] = $request->skillIcon;
        }

        if (null !== $request->skillVersion) {
            @$query['SkillVersion'] = $request->skillVersion;
        }

        if (null !== $request->slug) {
            @$query['Slug'] = $request->slug;
        }

        if (null !== $request->taskKey) {
            @$query['TaskKey'] = $request->taskKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTenantSkill',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateTenantSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a tenant skill.
     *
     * @param request - CreateTenantSkillRequest
     *
     * @returns CreateTenantSkillResponse
     *
     * @param CreateTenantSkillRequest $request
     *
     * @return CreateTenantSkillResponse
     */
    public function createTenantSkill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createTenantSkillWithOptions($request, $runtime);
    }

    /**
     * Deletes multiple skills.
     *
     * @param request - DeleteTenantSkillsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTenantSkillsResponse
     *
     * @param DeleteTenantSkillsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteTenantSkillsResponse
     */
    public function deleteTenantSkillsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        if (null !== $request->skillIds) {
            @$query['SkillIds'] = $request->skillIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteTenantSkills',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTenantSkillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes multiple skills.
     *
     * @param request - DeleteTenantSkillsRequest
     *
     * @returns DeleteTenantSkillsResponse
     *
     * @param DeleteTenantSkillsRequest $request
     *
     * @return DeleteTenantSkillsResponse
     */
    public function deleteTenantSkills($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTenantSkillsWithOptions($request, $runtime);
    }

    /**
     * Retrieves temporary OSS token credentials.
     *
     * @remarks
     * The retrieved SecurityToken is valid for 15 minutes.
     *
     * @param request - GetOssStsTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOssStsTokenResponse
     *
     * @param GetOssStsTokenRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetOssStsTokenResponse
     */
    public function getOssStsTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetOssStsToken',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOssStsTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves temporary OSS token credentials.
     *
     * @remarks
     * The retrieved SecurityToken is valid for 15 minutes.
     *
     * @param request - GetOssStsTokenRequest
     *
     * @returns GetOssStsTokenResponse
     *
     * @param GetOssStsTokenRequest $request
     *
     * @return GetOssStsTokenResponse
     */
    public function getOssStsToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOssStsTokenWithOptions($request, $runtime);
    }

    /**
     * Retrieves the parsed content of a skill package.
     *
     * @remarks
     * Call the ParseSkillPackage operation first. Poll this operation every 3 seconds.
     *
     * @param request - GetParseProgressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetParseProgressResponse
     *
     * @param GetParseProgressRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetParseProgressResponse
     */
    public function getParseProgressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskKey) {
            @$query['TaskKey'] = $request->taskKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetParseProgress',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetParseProgressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the parsed content of a skill package.
     *
     * @remarks
     * Call the ParseSkillPackage operation first. Poll this operation every 3 seconds.
     *
     * @param request - GetParseProgressRequest
     *
     * @returns GetParseProgressResponse
     *
     * @param GetParseProgressRequest $request
     *
     * @return GetParseProgressResponse
     */
    public function getParseProgress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getParseProgressWithOptions($request, $runtime);
    }

    /**
     * Queries a list of cloud desktops based on application control rules.
     *
     * @param request - ListGlobalDesktopRuleRelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGlobalDesktopRuleRelResponse
     *
     * @param ListGlobalDesktopRuleRelRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListGlobalDesktopRuleRelResponse
     */
    public function listGlobalDesktopRuleRelWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizRegionId) {
            @$body['BizRegionId'] = $request->bizRegionId;
        }

        if (null !== $request->bound) {
            @$body['Bound'] = $request->bound;
        }

        if (null !== $request->businessChannel) {
            @$body['BusinessChannel'] = $request->businessChannel;
        }

        if (null !== $request->desktopId) {
            @$body['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->desktopName) {
            @$body['DesktopName'] = $request->desktopName;
        }

        if (null !== $request->desktopStatus) {
            @$body['DesktopStatus'] = $request->desktopStatus;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->ruleId) {
            @$body['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleType) {
            @$body['RuleType'] = $request->ruleType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListGlobalDesktopRuleRel',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListGlobalDesktopRuleRelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of cloud desktops based on application control rules.
     *
     * @param request - ListGlobalDesktopRuleRelRequest
     *
     * @returns ListGlobalDesktopRuleRelResponse
     *
     * @param ListGlobalDesktopRuleRelRequest $request
     *
     * @return ListGlobalDesktopRuleRelResponse
     */
    public function listGlobalDesktopRuleRel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listGlobalDesktopRuleRelWithOptions($request, $runtime);
    }

    /**
     * Queries the identities for which security policies are enabled.
     *
     * @remarks
     * Only cloud desktops are supported as the resource type.
     *
     * @param request - ListSecureSkillIdentitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSecureSkillIdentitiesResponse
     *
     * @param ListSecureSkillIdentitiesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListSecureSkillIdentitiesResponse
     */
    public function listSecureSkillIdentitiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSecureSkillIdentities',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSecureSkillIdentitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the identities for which security policies are enabled.
     *
     * @remarks
     * Only cloud desktops are supported as the resource type.
     *
     * @param request - ListSecureSkillIdentitiesRequest
     *
     * @returns ListSecureSkillIdentitiesResponse
     *
     * @param ListSecureSkillIdentitiesRequest $request
     *
     * @return ListSecureSkillIdentitiesResponse
     */
    public function listSecureSkillIdentities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSecureSkillIdentitiesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of identities authorized for a skill.
     *
     * @remarks
     * Only cloud computers are supported as authorized objects.
     *
     * @param request - ListSkillAuthedIdentitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSkillAuthedIdentitiesResponse
     *
     * @param ListSkillAuthedIdentitiesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListSkillAuthedIdentitiesResponse
     */
    public function listSkillAuthedIdentitiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        if (null !== $request->skillId) {
            @$query['SkillId'] = $request->skillId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSkillAuthedIdentities',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSkillAuthedIdentitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of identities authorized for a skill.
     *
     * @remarks
     * Only cloud computers are supported as authorized objects.
     *
     * @param request - ListSkillAuthedIdentitiesRequest
     *
     * @returns ListSkillAuthedIdentitiesResponse
     *
     * @param ListSkillAuthedIdentitiesRequest $request
     *
     * @return ListSkillAuthedIdentitiesResponse
     */
    public function listSkillAuthedIdentities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSkillAuthedIdentitiesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of skills.
     *
     * @param request - ListSkillsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSkillsResponse
     *
     * @param ListSkillsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListSkillsResponse
     */
    public function listSkillsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        if (null !== $request->skillIds) {
            @$query['SkillIds'] = $request->skillIds;
        }

        if (null !== $request->supplierType) {
            @$query['SupplierType'] = $request->supplierType;
        }

        if (null !== $request->tagCodes) {
            @$query['TagCodes'] = $request->tagCodes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSkills',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSkillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of skills.
     *
     * @param request - ListSkillsRequest
     *
     * @returns ListSkillsResponse
     *
     * @param ListSkillsRequest $request
     *
     * @return ListSkillsResponse
     */
    public function listSkills($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSkillsWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query of desktop applications visible to the current tenant, with support for filtering by application name and source.
     *
     * @remarks
     * The query scope is determined by the caller identity and includes applications uploaded by the current tenant and marketplace applications that the tenant is authorized to view. The visibility of marketplace applications is subject to authorization and display policy restrictions. The authorization and auto-installation information in the list represents application configurations and does not indicate the actual installation result on a specific terminal.
     * - **Application identity**: Id is the numeric application ID, and AppUid is the string UID. The two cannot be used interchangeably.
     * - **Authorization scope**: DistributeType is used together with AuthType. For example, `AuthType=auth_type_user` and `DistributeType=ALL` indicate that the application is allocated to all users on a per-user dimension.
     * - **Auto-installation**: AutoInstallmentType specifies the auto-installation scope policy, which is used to distinguish between full, partial, or disabled auto-installation.
     * - **Partial auto-installation**: When AutoInstallmentType is set to 1, use SetAutoInstallUser or SetAutoInstallDesktop to configure specific users or cloud desktops. OperationType=1 indicates enabled, and OperationType=2 indicates disabled. ListTenantApp only returns configurations and does not modify auto-installation settings.
     * - **Capabilities and execution results**: The silent installation capability is application metadata returned in the response. To determine the actual installation or execution result on a terminal, use the corresponding execution result query capability.
     * - **Optional information**: Information such as timestamps may be empty.
     * - **Compatibility handling**: Extension information and subtype do not use closed enumerations. Clients should ignore unrecognized extension fields and be compatible with new enumeration values.
     *
     * @param request - ListTenantAppRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTenantAppResponse
     *
     * @param ListTenantAppRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListTenantAppResponse
     */
    public function listTenantAppWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyName) {
            @$query['KeyName'] = $request->keyName;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTenantApp',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTenantAppResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query of desktop applications visible to the current tenant, with support for filtering by application name and source.
     *
     * @remarks
     * The query scope is determined by the caller identity and includes applications uploaded by the current tenant and marketplace applications that the tenant is authorized to view. The visibility of marketplace applications is subject to authorization and display policy restrictions. The authorization and auto-installation information in the list represents application configurations and does not indicate the actual installation result on a specific terminal.
     * - **Application identity**: Id is the numeric application ID, and AppUid is the string UID. The two cannot be used interchangeably.
     * - **Authorization scope**: DistributeType is used together with AuthType. For example, `AuthType=auth_type_user` and `DistributeType=ALL` indicate that the application is allocated to all users on a per-user dimension.
     * - **Auto-installation**: AutoInstallmentType specifies the auto-installation scope policy, which is used to distinguish between full, partial, or disabled auto-installation.
     * - **Partial auto-installation**: When AutoInstallmentType is set to 1, use SetAutoInstallUser or SetAutoInstallDesktop to configure specific users or cloud desktops. OperationType=1 indicates enabled, and OperationType=2 indicates disabled. ListTenantApp only returns configurations and does not modify auto-installation settings.
     * - **Capabilities and execution results**: The silent installation capability is application metadata returned in the response. To determine the actual installation or execution result on a terminal, use the corresponding execution result query capability.
     * - **Optional information**: Information such as timestamps may be empty.
     * - **Compatibility handling**: Extension information and subtype do not use closed enumerations. Clients should ignore unrecognized extension fields and be compatible with new enumeration values.
     *
     * @param request - ListTenantAppRequest
     *
     * @returns ListTenantAppResponse
     *
     * @param ListTenantAppRequest $request
     *
     * @return ListTenantAppResponse
     */
    public function listTenantApp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTenantAppWithOptions($request, $runtime);
    }

    /**
     * Parses a skill package.
     *
     * @param request - ParseSkillPackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ParseSkillPackageResponse
     *
     * @param ParseSkillPackageRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ParseSkillPackageResponse
     */
    public function parseSkillPackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ossObjectETag) {
            @$query['OssObjectETag'] = $request->ossObjectETag;
        }

        if (null !== $request->ossObjectKey) {
            @$query['OssObjectKey'] = $request->ossObjectKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ParseSkillPackage',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ParseSkillPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Parses a skill package.
     *
     * @param request - ParseSkillPackageRequest
     *
     * @returns ParseSkillPackageResponse
     *
     * @param ParseSkillPackageRequest $request
     *
     * @return ParseSkillPackageResponse
     */
    public function parseSkillPackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->parseSkillPackageWithOptions($request, $runtime);
    }

    /**
     * Configures skill authorization for identities.
     *
     * @remarks
     * Only cloud computers are supported as authorization objects.
     *
     * @param request - SetIdentitySkillAuthRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetIdentitySkillAuthResponse
     *
     * @param SetIdentitySkillAuthRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SetIdentitySkillAuthResponse
     */
    public function setIdentitySkillAuthWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoInstall) {
            @$query['AutoInstall'] = $request->autoInstall;
        }

        if (null !== $request->identities) {
            @$query['Identities'] = $request->identities;
        }

        if (null !== $request->operationType) {
            @$query['OperationType'] = $request->operationType;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        if (null !== $request->skillIds) {
            @$query['SkillIds'] = $request->skillIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetIdentitySkillAuth',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetIdentitySkillAuthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures skill authorization for identities.
     *
     * @remarks
     * Only cloud computers are supported as authorization objects.
     *
     * @param request - SetIdentitySkillAuthRequest
     *
     * @returns SetIdentitySkillAuthResponse
     *
     * @param SetIdentitySkillAuthRequest $request
     *
     * @return SetIdentitySkillAuthResponse
     */
    public function setIdentitySkillAuth($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setIdentitySkillAuthWithOptions($request, $runtime);
    }

    /**
     * Configures the identity skill security policy.
     *
     * @remarks
     * The resource type supports only cloud computers.
     *
     * @param request - SetIdentitySkillSecurityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetIdentitySkillSecurityResponse
     *
     * @param SetIdentitySkillSecurityRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return SetIdentitySkillSecurityResponse
     */
    public function setIdentitySkillSecurityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        if (null !== $request->identityIds) {
            @$query['IdentityIds'] = $request->identityIds;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetIdentitySkillSecurity',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetIdentitySkillSecurityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the identity skill security policy.
     *
     * @remarks
     * The resource type supports only cloud computers.
     *
     * @param request - SetIdentitySkillSecurityRequest
     *
     * @returns SetIdentitySkillSecurityResponse
     *
     * @param SetIdentitySkillSecurityRequest $request
     *
     * @return SetIdentitySkillSecurityResponse
     */
    public function setIdentitySkillSecurity($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setIdentitySkillSecurityWithOptions($request, $runtime);
    }

    /**
     * Sets the enablement status of skills for a tenant.
     *
     * @param request - SetTenantSkillEnabledRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetTenantSkillEnabledResponse
     *
     * @param SetTenantSkillEnabledRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SetTenantSkillEnabledResponse
     */
    public function setTenantSkillEnabledWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        if (null !== $request->skillChannel) {
            @$query['SkillChannel'] = $request->skillChannel;
        }

        if (null !== $request->skillIds) {
            @$query['SkillIds'] = $request->skillIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetTenantSkillEnabled',
            'version' => '2021-06-02',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetTenantSkillEnabledResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the enablement status of skills for a tenant.
     *
     * @param request - SetTenantSkillEnabledRequest
     *
     * @returns SetTenantSkillEnabledResponse
     *
     * @param SetTenantSkillEnabledRequest $request
     *
     * @return SetTenantSkillEnabledResponse
     */
    public function setTenantSkillEnabled($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setTenantSkillEnabledWithOptions($request, $runtime);
    }
}
