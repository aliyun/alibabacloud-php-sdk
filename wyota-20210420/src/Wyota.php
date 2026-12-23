<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AutoUpgradeInOneGroupRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AutoUpgradeInOneGroupResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BatchAddRgToSdnRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BatchAddRgToSdnResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BatchUnbindDevicesRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BatchUnbindDevicesResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindAccountLessLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindAccountLessLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindPasswordFreeLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindPasswordFreeLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CheckCustomDomainCnameBindRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CheckCustomDomainCnameBindResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CheckSdnInEffectRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CheckSdnInEffectResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CheckTenantCustomDomainRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CheckTenantCustomDomainResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CloseFeedbackIssueRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CloseFeedbackIssueResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CreateUserInvitationCodeRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CreateUserInvitationCodeResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteClientsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteClientsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteCustomProxyServerRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteCustomProxyServerResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteCustomResourceRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteCustomResourceResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteEnvTestReportRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteEnvTestReportResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteInvitationCodeRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteInvitationCodeResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalGroupRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalGroupResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalPolicyRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalPolicyResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DescribeClientsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DescribeClientsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DownloadBindDevicesTemplateRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DownloadBindDevicesTemplateResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetCustomResourceStatsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetCustomResourceStatsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOfficeSiteBindAdminRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOfficeSiteBindAdminResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOrCreateAgwBindTokenRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOrCreateAgwBindTokenResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOrCreateInvitationCodeRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOrCreateInvitationCodeResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetRightsDashboardRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetRightsDashboardResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetTerminalCountRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetTerminalCountResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListBindAccountLessLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListBindAccountLessLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListIpGeolocationRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListIpGeolocationResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListTerminalRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListTerminalResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListUserBindInfosRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListUserBindInfosResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListUserInvitationCodesRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListUserInvitationCodesResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListVersionDistributionRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListVersionDistributionResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ModifyP2pDesktopEgressModeRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ModifyP2pDesktopEgressModeResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ModifySdnNameRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ModifySdnNameResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SendOpsMessageToTerminalsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SendOpsMessageToTerminalsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SetLocationInfoRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SetLocationInfoResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SetLoginConfigRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SetLoginConfigResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindAccountLessLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindAccountLessLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindCustomDomainRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindCustomDomainResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindPasswordFreeLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindPasswordFreeLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindSdnDeviceRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindSdnDeviceResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Wyota extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'wyota';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('wyota', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 添加终端.
     *
     * @param request - AddTerminalRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTerminalResponse
     *
     * @param AddTerminalRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return AddTerminalResponse
     */
    public function addTerminalWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alias) {
            @$body['Alias'] = $request->alias;
        }

        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddTerminal',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddTerminalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加终端.
     *
     * @param request - AddTerminalRequest
     *
     * @returns AddTerminalResponse
     *
     * @param AddTerminalRequest $request
     *
     * @return AddTerminalResponse
     */
    public function addTerminal($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addTerminalWithOptions($request, $runtime);
    }

    /**
     * 添加终端.
     *
     * @param request - AddTerminalsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTerminalsResponse
     *
     * @param AddTerminalsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return AddTerminalsResponse
     */
    public function addTerminalsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->addTerminalParams) {
            @$bodyFlat['AddTerminalParams'] = $request->addTerminalParams;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddTerminals',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddTerminalsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加终端.
     *
     * @param request - AddTerminalsRequest
     *
     * @returns AddTerminalsResponse
     *
     * @param AddTerminalsRequest $request
     *
     * @return AddTerminalsResponse
     */
    public function addTerminals($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addTerminalsWithOptions($request, $runtime);
    }

    /**
     * Upgrades a terminal group automatically and specifies whether to wake up terminals by using the Wuying gateway.
     *
     * @param request - AutoUpgradeInOneGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AutoUpgradeInOneGroupResponse
     *
     * @param AutoUpgradeInOneGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return AutoUpgradeInOneGroupResponse
     */
    public function autoUpgradeInOneGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->wakeUpByAgw) {
            @$body['WakeUpByAgw'] = $request->wakeUpByAgw;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AutoUpgradeInOneGroup',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AutoUpgradeInOneGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades a terminal group automatically and specifies whether to wake up terminals by using the Wuying gateway.
     *
     * @param request - AutoUpgradeInOneGroupRequest
     *
     * @returns AutoUpgradeInOneGroupResponse
     *
     * @param AutoUpgradeInOneGroupRequest $request
     *
     * @return AutoUpgradeInOneGroupResponse
     */
    public function autoUpgradeInOneGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->autoUpgradeInOneGroupWithOptions($request, $runtime);
    }

    /**
     * Adds the specified resource groups to a virtual circuit in batches.
     *
     * @param request - BatchAddRgToSdnRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchAddRgToSdnResponse
     *
     * @param BatchAddRgToSdnRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return BatchAddRgToSdnResponse
     */
    public function batchAddRgToSdnWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->officeSiteId) {
            @$body['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteRegion) {
            @$body['OfficeSiteRegion'] = $request->officeSiteRegion;
        }

        if (null !== $request->resourceGroupIdJsonList) {
            @$body['ResourceGroupIdJsonList'] = $request->resourceGroupIdJsonList;
        }

        if (null !== $request->resourceGroupNameJsonList) {
            @$body['ResourceGroupNameJsonList'] = $request->resourceGroupNameJsonList;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchAddRgToSdn',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchAddRgToSdnResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds the specified resource groups to a virtual circuit in batches.
     *
     * @param request - BatchAddRgToSdnRequest
     *
     * @returns BatchAddRgToSdnResponse
     *
     * @param BatchAddRgToSdnRequest $request
     *
     * @return BatchAddRgToSdnResponse
     */
    public function batchAddRgToSdn($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchAddRgToSdnWithOptions($request, $runtime);
    }

    /**
     * Unbinds restricted logon devices in batches.
     *
     * @param request - BatchUnbindDevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchUnbindDevicesResponse
     *
     * @param BatchUnbindDevicesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return BatchUnbindDevicesResponse
     */
    public function batchUnbindDevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->batchUnbindDevicesParams) {
            @$bodyFlat['BatchUnbindDevicesParams'] = $request->batchUnbindDevicesParams;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchUnbindDevices',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchUnbindDevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds restricted logon devices in batches.
     *
     * @param request - BatchUnbindDevicesRequest
     *
     * @returns BatchUnbindDevicesResponse
     *
     * @param BatchUnbindDevicesRequest $request
     *
     * @return BatchUnbindDevicesResponse
     */
    public function batchUnbindDevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchUnbindDevicesWithOptions($request, $runtime);
    }

    /**
     * Binds a user for passwordless logon.
     *
     * @param request - BindAccountLessLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindAccountLessLoginUserResponse
     *
     * @param BindAccountLessLoginUserRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return BindAccountLessLoginUserResponse
     */
    public function bindAccountLessLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BindAccountLessLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindAccountLessLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds a user for passwordless logon.
     *
     * @param request - BindAccountLessLoginUserRequest
     *
     * @returns BindAccountLessLoginUserResponse
     *
     * @param BindAccountLessLoginUserRequest $request
     *
     * @return BindAccountLessLoginUserResponse
     */
    public function bindAccountLessLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindAccountLessLoginUserWithOptions($request, $runtime);
    }

    /**
     * 绑定免账号登录用户.
     *
     * @param request - BindPasswordFreeLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindPasswordFreeLoginUserResponse
     *
     * @param BindPasswordFreeLoginUserRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return BindPasswordFreeLoginUserResponse
     */
    public function bindPasswordFreeLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BindPasswordFreeLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindPasswordFreeLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 绑定免账号登录用户.
     *
     * @param request - BindPasswordFreeLoginUserRequest
     *
     * @returns BindPasswordFreeLoginUserResponse
     *
     * @param BindPasswordFreeLoginUserRequest $request
     *
     * @return BindPasswordFreeLoginUserResponse
     */
    public function bindPasswordFreeLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindPasswordFreeLoginUserWithOptions($request, $runtime);
    }

    /**
     * Checks the binding status of a CNAME domain name.
     *
     * @param request - CheckCustomDomainCnameBindRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckCustomDomainCnameBindResponse
     *
     * @param CheckCustomDomainCnameBindRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CheckCustomDomainCnameBindResponse
     */
    public function checkCustomDomainCnameBindWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customDomain) {
            @$body['CustomDomain'] = $request->customDomain;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CheckCustomDomainCnameBind',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckCustomDomainCnameBindResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks the binding status of a CNAME domain name.
     *
     * @param request - CheckCustomDomainCnameBindRequest
     *
     * @returns CheckCustomDomainCnameBindResponse
     *
     * @param CheckCustomDomainCnameBindRequest $request
     *
     * @return CheckCustomDomainCnameBindResponse
     */
    public function checkCustomDomainCnameBind($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkCustomDomainCnameBindWithOptions($request, $runtime);
    }

    /**
     * Checks the effective scope of SDN for a specified workspace.
     *
     * @param request - CheckSdnInEffectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckSdnInEffectResponse
     *
     * @param CheckSdnInEffectRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CheckSdnInEffectResponse
     */
    public function checkSdnInEffectWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->officeSiteId) {
            @$body['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteRegion) {
            @$body['OfficeSiteRegion'] = $request->officeSiteRegion;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CheckSdnInEffect',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckSdnInEffectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks the effective scope of SDN for a specified workspace.
     *
     * @param request - CheckSdnInEffectRequest
     *
     * @returns CheckSdnInEffectResponse
     *
     * @param CheckSdnInEffectRequest $request
     *
     * @return CheckSdnInEffectResponse
     */
    public function checkSdnInEffect($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkSdnInEffectWithOptions($request, $runtime);
    }

    /**
     * Queries the custom domain name enablement status for the current tenant.
     *
     * @param request - CheckTenantCustomDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckTenantCustomDomainResponse
     *
     * @param CheckTenantCustomDomainRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CheckTenantCustomDomainResponse
     */
    public function checkTenantCustomDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'CheckTenantCustomDomain',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckTenantCustomDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the custom domain name enablement status for the current tenant.
     *
     * @param request - CheckTenantCustomDomainRequest
     *
     * @returns CheckTenantCustomDomainResponse
     *
     * @param CheckTenantCustomDomainRequest $request
     *
     * @return CheckTenantCustomDomainResponse
     */
    public function checkTenantCustomDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkTenantCustomDomainWithOptions($request, $runtime);
    }

    /**
     * Closes a feedback record by issue ID and specifies the reason for closing.
     *
     * @param request - CloseFeedbackIssueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloseFeedbackIssueResponse
     *
     * @param CloseFeedbackIssueRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CloseFeedbackIssueResponse
     */
    public function closeFeedbackIssueWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->closeReason) {
            @$body['CloseReason'] = $request->closeReason;
        }

        if (null !== $request->issueId) {
            @$body['IssueId'] = $request->issueId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CloseFeedbackIssue',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloseFeedbackIssueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Closes a feedback record by issue ID and specifies the reason for closing.
     *
     * @param request - CloseFeedbackIssueRequest
     *
     * @returns CloseFeedbackIssueResponse
     *
     * @param CloseFeedbackIssueRequest $request
     *
     * @return CloseFeedbackIssueResponse
     */
    public function closeFeedbackIssue($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->closeFeedbackIssueWithOptions($request, $runtime);
    }

    /**
     * Creates dedicated terminal management invitation codes for one or more users under the current Alibaba Cloud account, generates an eight-digit code for each user, and uniformly specifies the terminal group and validity period.
     *
     * @remarks
     * ## Usage notes
     * - Call this operation over HTTPS POST. Sign the request by using an AccessKey pair or STS credentials, and grant the ecd:CreateUserInvitationCode permission. You can only create management codes for users and terminal groups that belong to the Alibaba Cloud account of the caller identity.
     * - You must specify either EndUserIds or the single-user compatible parameter EndUserId. Batch requests support 1 to 100 users. An independent eight-digit management code is generated for each user. Empty items or duplicate users are not supported.
     * - Users in a single request share the same TerminalGroupId and ValidityMinutes. Repeated calls can create multiple different management codes for the same user.
     * - Both the users and the group must already exist and belong to the current account. The group must not be deleted. After parameter and user validation passes, the entire batch is written. The system does not create codes user by user or return partial results.
     * - A management code is a terminal redemption credential. Provide it to the corresponding user only through trusted channels and avoid logging the complete code in public logs.
     * - The Data field in the response is always an array, even if only one code is created. Creating a code does not mean that the terminal has completed management. A UUID and binding time are generated only after the device uses the code to complete management.
     * - Status indicates only the usage status: ACTIVE means unused, and USED means used. To check whether a code has expired, refer to the Expired field returned by the server. The EXPIRED status is not used.
     * - This operation does not have a ClientToken parameter for business idempotence. Resending a creation request may generate a new management code. If you encounter uncertain results such as timeouts, check whether the code has been created before retrying unconditionally.
     *
     * @param request - CreateUserInvitationCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserInvitationCodeResponse
     *
     * @param CreateUserInvitationCodeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateUserInvitationCodeResponse
     */
    public function createUserInvitationCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->adDomain) {
            @$body['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->userType) {
            @$body['UserType'] = $request->userType;
        }

        if (null !== $request->validityMinutes) {
            @$body['ValidityMinutes'] = $request->validityMinutes;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateUserInvitationCode',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUserInvitationCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates dedicated terminal management invitation codes for one or more users under the current Alibaba Cloud account, generates an eight-digit code for each user, and uniformly specifies the terminal group and validity period.
     *
     * @remarks
     * ## Usage notes
     * - Call this operation over HTTPS POST. Sign the request by using an AccessKey pair or STS credentials, and grant the ecd:CreateUserInvitationCode permission. You can only create management codes for users and terminal groups that belong to the Alibaba Cloud account of the caller identity.
     * - You must specify either EndUserIds or the single-user compatible parameter EndUserId. Batch requests support 1 to 100 users. An independent eight-digit management code is generated for each user. Empty items or duplicate users are not supported.
     * - Users in a single request share the same TerminalGroupId and ValidityMinutes. Repeated calls can create multiple different management codes for the same user.
     * - Both the users and the group must already exist and belong to the current account. The group must not be deleted. After parameter and user validation passes, the entire batch is written. The system does not create codes user by user or return partial results.
     * - A management code is a terminal redemption credential. Provide it to the corresponding user only through trusted channels and avoid logging the complete code in public logs.
     * - The Data field in the response is always an array, even if only one code is created. Creating a code does not mean that the terminal has completed management. A UUID and binding time are generated only after the device uses the code to complete management.
     * - Status indicates only the usage status: ACTIVE means unused, and USED means used. To check whether a code has expired, refer to the Expired field returned by the server. The EXPIRED status is not used.
     * - This operation does not have a ClientToken parameter for business idempotence. Resending a creation request may generate a new management code. If you encounter uncertain results such as timeouts, check whether the code has been created before retrying unconditionally.
     *
     * @param request - CreateUserInvitationCodeRequest
     *
     * @returns CreateUserInvitationCodeResponse
     *
     * @param CreateUserInvitationCodeRequest $request
     *
     * @return CreateUserInvitationCodeResponse
     */
    public function createUserInvitationCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUserInvitationCodeWithOptions($request, $runtime);
    }

    /**
     * Removes endpoint devices from management based on their UUIDs.
     *
     * @param request - DeleteClientsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteClientsResponse
     *
     * @param DeleteClientsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteClientsResponse
     */
    public function deleteClientsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callerAliUid) {
            @$query['CallerAliUid'] = $request->callerAliUid;
        }

        $body = [];
        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        $bodyFlat = [];
        if (null !== $request->uuids) {
            @$bodyFlat['Uuids'] = $request->uuids;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteClients',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteClientsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes endpoint devices from management based on their UUIDs.
     *
     * @param request - DeleteClientsRequest
     *
     * @returns DeleteClientsResponse
     *
     * @param DeleteClientsRequest $request
     *
     * @return DeleteClientsResponse
     */
    public function deleteClients($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteClientsWithOptions($request, $runtime);
    }

    /**
     * Deletes a user agent server.
     *
     * @param request - DeleteCustomProxyServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomProxyServerResponse
     *
     * @param DeleteCustomProxyServerRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteCustomProxyServerResponse
     */
    public function deleteCustomProxyServerWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->officeSiteId) {
            @$body['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteRegion) {
            @$body['OfficeSiteRegion'] = $request->officeSiteRegion;
        }

        if (null !== $request->proxyId) {
            @$body['ProxyId'] = $request->proxyId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomProxyServer',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomProxyServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a user agent server.
     *
     * @param request - DeleteCustomProxyServerRequest
     *
     * @returns DeleteCustomProxyServerResponse
     *
     * @param DeleteCustomProxyServerRequest $request
     *
     * @return DeleteCustomProxyServerResponse
     */
    public function deleteCustomProxyServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomProxyServerWithOptions($request, $runtime);
    }

    /**
     * Deletes a custom resource.
     *
     * @param request - DeleteCustomResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomResourceResponse
     *
     * @param DeleteCustomResourceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteCustomResourceResponse
     */
    public function deleteCustomResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customResourceId) {
            @$body['CustomResourceId'] = $request->customResourceId;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomResource',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom resource.
     *
     * @param request - DeleteCustomResourceRequest
     *
     * @returns DeleteCustomResourceResponse
     *
     * @param DeleteCustomResourceRequest $request
     *
     * @return DeleteCustomResourceResponse
     */
    public function deleteCustomResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomResourceWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified environment survey report by report ID.
     *
     * @param request - DeleteEnvTestReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEnvTestReportResponse
     *
     * @param DeleteEnvTestReportRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteEnvTestReportResponse
     */
    public function deleteEnvTestReportWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->testId) {
            @$body['TestId'] = $request->testId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteEnvTestReport',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEnvTestReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified environment survey report by report ID.
     *
     * @param request - DeleteEnvTestReportRequest
     *
     * @returns DeleteEnvTestReportResponse
     *
     * @param DeleteEnvTestReportRequest $request
     *
     * @return DeleteEnvTestReportResponse
     */
    public function deleteEnvTestReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEnvTestReportWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified desktop client management invitation code.
     *
     * @param request - DeleteInvitationCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInvitationCodeResponse
     *
     * @param DeleteInvitationCodeRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteInvitationCodeResponse
     */
    public function deleteInvitationCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->invitationCode) {
            @$body['InvitationCode'] = $request->invitationCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteInvitationCode',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInvitationCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified desktop client management invitation code.
     *
     * @param request - DeleteInvitationCodeRequest
     *
     * @returns DeleteInvitationCodeResponse
     *
     * @param DeleteInvitationCodeRequest $request
     *
     * @return DeleteInvitationCodeResponse
     */
    public function deleteInvitationCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInvitationCodeWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified terminal group by terminal group ID.
     *
     * @param request - DeleteTerminalGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTerminalGroupResponse
     *
     * @param DeleteTerminalGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteTerminalGroupResponse
     */
    public function deleteTerminalGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteTerminalGroup',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTerminalGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified terminal group by terminal group ID.
     *
     * @param request - DeleteTerminalGroupRequest
     *
     * @returns DeleteTerminalGroupResponse
     *
     * @param DeleteTerminalGroupRequest $request
     *
     * @return DeleteTerminalGroupResponse
     */
    public function deleteTerminalGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTerminalGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes an endpoint policy.
     *
     * @param request - DeleteTerminalPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTerminalPolicyResponse
     *
     * @param DeleteTerminalPolicyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteTerminalPolicyResponse
     */
    public function deleteTerminalPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->terminalPolicyId) {
            @$body['TerminalPolicyId'] = $request->terminalPolicyId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteTerminalPolicy',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTerminalPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an endpoint policy.
     *
     * @param request - DeleteTerminalPolicyRequest
     *
     * @returns DeleteTerminalPolicyResponse
     *
     * @param DeleteTerminalPolicyRequest $request
     *
     * @return DeleteTerminalPolicyResponse
     */
    public function deleteTerminalPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTerminalPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the information of all managed clients.
     *
     * @param request - DescribeClientsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientsResponse
     *
     * @param DescribeClientsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeClientsResponse
     */
    public function describeClientsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callerAliUid) {
            @$query['CallerAliUid'] = $request->callerAliUid;
        }

        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->customResourceId) {
            @$body['CustomResourceId'] = $request->customResourceId;
        }

        if (null !== $request->customResourceStatus) {
            @$body['CustomResourceStatus'] = $request->customResourceStatus;
        }

        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        if (null !== $request->includeSubGroups) {
            @$body['IncludeSubGroups'] = $request->includeSubGroups;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->onlineStatus) {
            @$body['OnlineStatus'] = $request->onlineStatus;
        }

        if (null !== $request->platform) {
            @$body['Platform'] = $request->platform;
        }

        if (null !== $request->searchKeyword) {
            @$body['SearchKeyword'] = $request->searchKeyword;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        $bodyFlat = [];
        if (null !== $request->uuids) {
            @$bodyFlat['Uuids'] = $request->uuids;
        }

        if (null !== $request->withBindUser) {
            @$body['WithBindUser'] = $request->withBindUser;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeClients',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of all managed clients.
     *
     * @param request - DescribeClientsRequest
     *
     * @returns DescribeClientsResponse
     *
     * @param DescribeClientsRequest $request
     *
     * @return DescribeClientsResponse
     */
    public function describeClients($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientsWithOptions($request, $runtime);
    }

    /**
     * Downloads the template for batch importing restricted logon devices.
     *
     * @param request - DownloadBindDevicesTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DownloadBindDevicesTemplateResponse
     *
     * @param DownloadBindDevicesTemplateRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DownloadBindDevicesTemplateResponse
     */
    public function downloadBindDevicesTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DownloadBindDevicesTemplate',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DownloadBindDevicesTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Downloads the template for batch importing restricted logon devices.
     *
     * @param request - DownloadBindDevicesTemplateRequest
     *
     * @returns DownloadBindDevicesTemplateResponse
     *
     * @param DownloadBindDevicesTemplateRequest $request
     *
     * @return DownloadBindDevicesTemplateResponse
     */
    public function downloadBindDevicesTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->downloadBindDevicesTemplateWithOptions($request, $runtime);
    }

    /**
     * Retrieves custom resource statistics information.
     *
     * @param request - GetCustomResourceStatsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomResourceStatsResponse
     *
     * @param GetCustomResourceStatsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetCustomResourceStatsResponse
     */
    public function getCustomResourceStatsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCustomResourceStats',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomResourceStatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves custom resource statistics information.
     *
     * @param request - GetCustomResourceStatsRequest
     *
     * @returns GetCustomResourceStatsResponse
     *
     * @param GetCustomResourceStatsRequest $request
     *
     * @return GetCustomResourceStatsResponse
     */
    public function getCustomResourceStats($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomResourceStatsWithOptions($request, $runtime);
    }

    /**
     * Queries the administrators associated with a Linggou Exclusive Edition workspace.
     *
     * @param request - GetOfficeSiteBindAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOfficeSiteBindAdminResponse
     *
     * @param GetOfficeSiteBindAdminRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetOfficeSiteBindAdminResponse
     */
    public function getOfficeSiteBindAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->officeSiteId) {
            @$body['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteRegion) {
            @$body['OfficeSiteRegion'] = $request->officeSiteRegion;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOfficeSiteBindAdmin',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOfficeSiteBindAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the administrators associated with a Linggou Exclusive Edition workspace.
     *
     * @param request - GetOfficeSiteBindAdminRequest
     *
     * @returns GetOfficeSiteBindAdminResponse
     *
     * @param GetOfficeSiteBindAdminRequest $request
     *
     * @return GetOfficeSiteBindAdminResponse
     */
    public function getOfficeSiteBindAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOfficeSiteBindAdminWithOptions($request, $runtime);
    }

    /**
     * Queries or creates a gateway binding token.
     *
     * @param request - GetOrCreateAgwBindTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrCreateAgwBindTokenResponse
     *
     * @param GetOrCreateAgwBindTokenRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetOrCreateAgwBindTokenResponse
     */
    public function getOrCreateAgwBindTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOrCreateAgwBindToken',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOrCreateAgwBindTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries or creates a gateway binding token.
     *
     * @param request - GetOrCreateAgwBindTokenRequest
     *
     * @returns GetOrCreateAgwBindTokenResponse
     *
     * @param GetOrCreateAgwBindTokenRequest $request
     *
     * @return GetOrCreateAgwBindTokenResponse
     */
    public function getOrCreateAgwBindToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOrCreateAgwBindTokenWithOptions($request, $runtime);
    }

    /**
     * Retrieves the invitation code for desktop client management. In query mode, if only TerminalGroupId is specified, the current invitation code and its expiration status are returned. In creation mode, if TerminalGroupId and an expiration duration (ExpireDays or ExpireMinutes) are specified, a new code is generated and overwrites the existing invitation code.
     *
     * @param request - GetOrCreateInvitationCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrCreateInvitationCodeResponse
     *
     * @param GetOrCreateInvitationCodeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetOrCreateInvitationCodeResponse
     */
    public function getOrCreateInvitationCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->expireDays) {
            @$body['ExpireDays'] = $request->expireDays;
        }

        if (null !== $request->expireMinutes) {
            @$body['ExpireMinutes'] = $request->expireMinutes;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->type) {
            @$body['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOrCreateInvitationCode',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOrCreateInvitationCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the invitation code for desktop client management. In query mode, if only TerminalGroupId is specified, the current invitation code and its expiration status are returned. In creation mode, if TerminalGroupId and an expiration duration (ExpireDays or ExpireMinutes) are specified, a new code is generated and overwrites the existing invitation code.
     *
     * @param request - GetOrCreateInvitationCodeRequest
     *
     * @returns GetOrCreateInvitationCodeResponse
     *
     * @param GetOrCreateInvitationCodeRequest $request
     *
     * @return GetOrCreateInvitationCodeResponse
     */
    public function getOrCreateInvitationCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOrCreateInvitationCodeWithOptions($request, $runtime);
    }

    /**
     * Queries the number of privileges that are pending activation, nearing expiration, or failed to activate.
     *
     * @param request - GetRightsDashboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRightsDashboardResponse
     *
     * @param GetRightsDashboardRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetRightsDashboardResponse
     */
    public function getRightsDashboardWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetRightsDashboard',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetRightsDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of privileges that are pending activation, nearing expiration, or failed to activate.
     *
     * @param request - GetRightsDashboardRequest
     *
     * @returns GetRightsDashboardResponse
     *
     * @param GetRightsDashboardRequest $request
     *
     * @return GetRightsDashboardResponse
     */
    public function getRightsDashboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getRightsDashboardWithOptions($request, $runtime);
    }

    /**
     * Retrieves the number of terminals.
     *
     * @param request - GetTerminalCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTerminalCountResponse
     *
     * @param GetTerminalCountRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetTerminalCountResponse
     */
    public function getTerminalCountWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetTerminalCount',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTerminalCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the number of terminals.
     *
     * @param request - GetTerminalCountRequest
     *
     * @returns GetTerminalCountResponse
     *
     * @param GetTerminalCountRequest $request
     *
     * @return GetTerminalCountResponse
     */
    public function getTerminalCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTerminalCountWithOptions($request, $runtime);
    }

    /**
     * Queries the password-free logon information of users.
     *
     * @param request - ListBindAccountLessLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListBindAccountLessLoginUserResponse
     *
     * @param ListBindAccountLessLoginUserRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ListBindAccountLessLoginUserResponse
     */
    public function listBindAccountLessLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        $bodyFlat = [];
        if (null !== $request->endUserIds) {
            @$bodyFlat['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListBindAccountLessLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListBindAccountLessLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the password-free logon information of users.
     *
     * @param request - ListBindAccountLessLoginUserRequest
     *
     * @returns ListBindAccountLessLoginUserResponse
     *
     * @param ListBindAccountLessLoginUserRequest $request
     *
     * @return ListBindAccountLessLoginUserResponse
     */
    public function listBindAccountLessLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listBindAccountLessLoginUserWithOptions($request, $runtime);
    }

    /**
     * Queries the location of the public IP address of a terminal based on the terminal type.
     *
     * @param request - ListIpGeolocationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIpGeolocationResponse
     *
     * @param ListIpGeolocationRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListIpGeolocationResponse
     */
    public function listIpGeolocationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListIpGeolocation',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIpGeolocationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the location of the public IP address of a terminal based on the terminal type.
     *
     * @param request - ListIpGeolocationRequest
     *
     * @returns ListIpGeolocationResponse
     *
     * @param ListIpGeolocationRequest $request
     *
     * @return ListIpGeolocationResponse
     */
    public function listIpGeolocation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIpGeolocationWithOptions($request, $runtime);
    }

    /**
     * 查询终端列表.
     *
     * @param request - ListTerminalRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTerminalResponse
     *
     * @param ListTerminalRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListTerminalResponse
     */
    public function listTerminalWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alias) {
            @$body['Alias'] = $request->alias;
        }

        if (null !== $request->buildId) {
            @$body['BuildId'] = $request->buildId;
        }

        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        if (null !== $request->ipv4) {
            @$body['Ipv4'] = $request->ipv4;
        }

        if (null !== $request->locationInfo) {
            @$body['LocationInfo'] = $request->locationInfo;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKeyword) {
            @$body['SearchKeyword'] = $request->searchKeyword;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListTerminal',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTerminalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询终端列表.
     *
     * @param request - ListTerminalRequest
     *
     * @returns ListTerminalResponse
     *
     * @param ListTerminalRequest $request
     *
     * @return ListTerminalResponse
     */
    public function listTerminal($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTerminalWithOptions($request, $runtime);
    }

    /**
     * Queries the list and count of restricted logon clients for users.
     *
     * @param request - ListUserBindInfosRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserBindInfosResponse
     *
     * @param ListUserBindInfosRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListUserBindInfosResponse
     */
    public function listUserBindInfosWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->adDomain) {
            @$body['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->directoryId) {
            @$body['DirectoryId'] = $request->directoryId;
        }

        $bodyFlat = [];
        if (null !== $request->endUserIds) {
            @$bodyFlat['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->userType) {
            @$body['UserType'] = $request->userType;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListUserBindInfos',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUserBindInfosResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list and count of restricted logon clients for users.
     *
     * @param request - ListUserBindInfosRequest
     *
     * @returns ListUserBindInfosResponse
     *
     * @param ListUserBindInfosRequest $request
     *
     * @return ListUserBindInfosResponse
     */
    public function listUserBindInfos($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUserBindInfosWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query for user-specific terminal management invitation codes under the current Alibaba Cloud account to check the usage status, validity period, and bound terminals of a specified invitation code.
     *
     * @remarks
     * To verify a management application, pass the InvitationCode returned during creation. A single user can have multiple invitation codes. A Status of USED indicates that the code has been bound, and BindTime is the completion time. When Status is ACTIVE and Uuid has a value, the device has occupied the code, and the binding is still pending confirmation. Only when an exact match record simultaneously meets the conditions of Status being ACTIVE, Expired being true, and Uuid being empty, it indicates that the code has expired and is not occupied by any device. If no record is found or an error occurs during the call, the binding result of the code cannot be determined.
     *
     * @param request - ListUserInvitationCodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserInvitationCodesResponse
     *
     * @param ListUserInvitationCodesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListUserInvitationCodesResponse
     */
    public function listUserInvitationCodesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->adDomain) {
            @$body['AdDomain'] = $request->adDomain;
        }

        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->invitationCode) {
            @$body['InvitationCode'] = $request->invitationCode;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchKeyword) {
            @$body['SearchKeyword'] = $request->searchKeyword;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->userName) {
            @$body['UserName'] = $request->userName;
        }

        if (null !== $request->userType) {
            @$body['UserType'] = $request->userType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListUserInvitationCodes',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUserInvitationCodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for user-specific terminal management invitation codes under the current Alibaba Cloud account to check the usage status, validity period, and bound terminals of a specified invitation code.
     *
     * @remarks
     * To verify a management application, pass the InvitationCode returned during creation. A single user can have multiple invitation codes. A Status of USED indicates that the code has been bound, and BindTime is the completion time. When Status is ACTIVE and Uuid has a value, the device has occupied the code, and the binding is still pending confirmation. Only when an exact match record simultaneously meets the conditions of Status being ACTIVE, Expired being true, and Uuid being empty, it indicates that the code has expired and is not occupied by any device. If no record is found or an error occurs during the call, the binding result of the code cannot be determined.
     *
     * @param request - ListUserInvitationCodesRequest
     *
     * @returns ListUserInvitationCodesResponse
     *
     * @param ListUserInvitationCodesRequest $request
     *
     * @return ListUserInvitationCodesResponse
     */
    public function listUserInvitationCodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUserInvitationCodesWithOptions($request, $runtime);
    }

    /**
     * Queries the distribution of endpoint versions.
     *
     * @param request - ListVersionDistributionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVersionDistributionResponse
     *
     * @param ListVersionDistributionRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListVersionDistributionResponse
     */
    public function listVersionDistributionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->versionType) {
            @$body['VersionType'] = $request->versionType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListVersionDistribution',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVersionDistributionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the distribution of endpoint versions.
     *
     * @param request - ListVersionDistributionRequest
     *
     * @returns ListVersionDistributionResponse
     *
     * @param ListVersionDistributionRequest $request
     *
     * @return ListVersionDistributionResponse
     */
    public function listVersionDistribution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVersionDistributionWithOptions($request, $runtime);
    }

    /**
     * Modifies the egress mode of a single P2P desktop.
     *
     * @param request - ModifyP2pDesktopEgressModeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyP2pDesktopEgressModeResponse
     *
     * @param ModifyP2pDesktopEgressModeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyP2pDesktopEgressModeResponse
     */
    public function modifyP2pDesktopEgressModeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->desktopId) {
            @$body['DesktopId'] = $request->desktopId;
        }

        if (null !== $request->egressMode) {
            @$body['EgressMode'] = $request->egressMode;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyP2pDesktopEgressMode',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyP2pDesktopEgressModeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the egress mode of a single P2P desktop.
     *
     * @param request - ModifyP2pDesktopEgressModeRequest
     *
     * @returns ModifyP2pDesktopEgressModeResponse
     *
     * @param ModifyP2pDesktopEgressModeRequest $request
     *
     * @return ModifyP2pDesktopEgressModeResponse
     */
    public function modifyP2pDesktopEgressMode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyP2pDesktopEgressModeWithOptions($request, $runtime);
    }

    /**
     * Modifies the name of a virtual private line in a specified workspace.
     *
     * @param request - ModifySdnNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySdnNameResponse
     *
     * @param ModifySdnNameRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ModifySdnNameResponse
     */
    public function modifySdnNameWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->officeSiteId) {
            @$body['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->officeSiteRegion) {
            @$body['OfficeSiteRegion'] = $request->officeSiteRegion;
        }

        if (null !== $request->sdnId) {
            @$body['SdnId'] = $request->sdnId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifySdnName',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySdnNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the name of a virtual private line in a specified workspace.
     *
     * @param request - ModifySdnNameRequest
     *
     * @returns ModifySdnNameResponse
     *
     * @param ModifySdnNameRequest $request
     *
     * @return ModifySdnNameResponse
     */
    public function modifySdnName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySdnNameWithOptions($request, $runtime);
    }

    /**
     * 向终端发送运维命令.
     *
     * @param request - SendOpsMessageToTerminalsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendOpsMessageToTerminalsResponse
     *
     * @param SendOpsMessageToTerminalsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return SendOpsMessageToTerminalsResponse
     */
    public function sendOpsMessageToTerminalsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->delay) {
            @$query['Delay'] = $request->delay;
        }

        $body = [];
        if (null !== $request->msg) {
            @$body['Msg'] = $request->msg;
        }

        if (null !== $request->opDomain) {
            @$body['OpDomain'] = $request->opDomain;
        }

        if (null !== $request->opsAction) {
            @$body['OpsAction'] = $request->opsAction;
        }

        $bodyFlat = [];
        if (null !== $request->uuids) {
            @$bodyFlat['Uuids'] = $request->uuids;
        }

        if (null !== $request->waitForAck) {
            @$body['WaitForAck'] = $request->waitForAck;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendOpsMessageToTerminals',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendOpsMessageToTerminalsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 向终端发送运维命令.
     *
     * @param request - SendOpsMessageToTerminalsRequest
     *
     * @returns SendOpsMessageToTerminalsResponse
     *
     * @param SendOpsMessageToTerminalsRequest $request
     *
     * @return SendOpsMessageToTerminalsResponse
     */
    public function sendOpsMessageToTerminals($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendOpsMessageToTerminalsWithOptions($request, $runtime);
    }

    /**
     * Sets the location remark.
     *
     * @param request - SetLocationInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetLocationInfoResponse
     *
     * @param SetLocationInfoRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return SetLocationInfoResponse
     */
    public function setLocationInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->locationInfo) {
            @$body['LocationInfo'] = $request->locationInfo;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetLocationInfo',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetLocationInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the location remark.
     *
     * @param request - SetLocationInfoRequest
     *
     * @returns SetLocationInfoResponse
     *
     * @param SetLocationInfoRequest $request
     *
     * @return SetLocationInfoResponse
     */
    public function setLocationInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setLocationInfoWithOptions($request, $runtime);
    }

    /**
     * Sets the office network ID for passwordless logon for a terminal group.
     *
     * @param request - SetLoginConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetLoginConfigResponse
     *
     * @param SetLoginConfigRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return SetLoginConfigResponse
     */
    public function setLoginConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->hideOrgIdPage) {
            @$body['HideOrgIdPage'] = $request->hideOrgIdPage;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->officeSiteId) {
            @$body['OfficeSiteId'] = $request->officeSiteId;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetLoginConfig',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetLoginConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the office network ID for passwordless logon for a terminal group.
     *
     * @param request - SetLoginConfigRequest
     *
     * @returns SetLoginConfigResponse
     *
     * @param SetLoginConfigRequest $request
     *
     * @return SetLoginConfigResponse
     */
    public function setLoginConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setLoginConfigWithOptions($request, $runtime);
    }

    /**
     * Dissociates an account-free logon user.
     *
     * @param request - UnbindAccountLessLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindAccountLessLoginUserResponse
     *
     * @param UnbindAccountLessLoginUserRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UnbindAccountLessLoginUserResponse
     */
    public function unbindAccountLessLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindAccountLessLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindAccountLessLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates an account-free logon user.
     *
     * @param request - UnbindAccountLessLoginUserRequest
     *
     * @returns UnbindAccountLessLoginUserResponse
     *
     * @param UnbindAccountLessLoginUserRequest $request
     *
     * @return UnbindAccountLessLoginUserResponse
     */
    public function unbindAccountLessLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindAccountLessLoginUserWithOptions($request, $runtime);
    }

    /**
     * Dissociates the specified custom access domain name.
     *
     * @param request - UnbindCustomDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindCustomDomainResponse
     *
     * @param UnbindCustomDomainRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UnbindCustomDomainResponse
     */
    public function unbindCustomDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customDomain) {
            @$body['CustomDomain'] = $request->customDomain;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindCustomDomain',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindCustomDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates the specified custom access domain name.
     *
     * @param request - UnbindCustomDomainRequest
     *
     * @returns UnbindCustomDomainResponse
     *
     * @param UnbindCustomDomainRequest $request
     *
     * @return UnbindCustomDomainResponse
     */
    public function unbindCustomDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindCustomDomainWithOptions($request, $runtime);
    }

    /**
     * 解绑免密登录用户.
     *
     * @param request - UnbindPasswordFreeLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindPasswordFreeLoginUserResponse
     *
     * @param UnbindPasswordFreeLoginUserRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UnbindPasswordFreeLoginUserResponse
     */
    public function unbindPasswordFreeLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindPasswordFreeLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindPasswordFreeLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 解绑免密登录用户.
     *
     * @param request - UnbindPasswordFreeLoginUserRequest
     *
     * @returns UnbindPasswordFreeLoginUserResponse
     *
     * @param UnbindPasswordFreeLoginUserRequest $request
     *
     * @return UnbindPasswordFreeLoginUserResponse
     */
    public function unbindPasswordFreeLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindPasswordFreeLoginUserWithOptions($request, $runtime);
    }

    /**
     * Disassociates a specified on-premises device.
     *
     * @param request - UnbindSdnDeviceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindSdnDeviceResponse
     *
     * @param UnbindSdnDeviceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UnbindSdnDeviceResponse
     */
    public function unbindSdnDeviceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindSdnDevice',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindSdnDeviceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates a specified on-premises device.
     *
     * @param request - UnbindSdnDeviceRequest
     *
     * @returns UnbindSdnDeviceResponse
     *
     * @param UnbindSdnDeviceRequest $request
     *
     * @return UnbindSdnDeviceResponse
     */
    public function unbindSdnDevice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindSdnDeviceWithOptions($request, $runtime);
    }
}
