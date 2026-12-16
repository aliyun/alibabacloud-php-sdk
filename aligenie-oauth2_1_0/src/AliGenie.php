<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AliGenie\Voauth2_1_0;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\CreatePlayingListRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\CreatePlayingListResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\CreatePlayingListShrinkRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\ExecuteSceneRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\ExecuteSceneResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\ExecuteSmartHomeSceneRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\ExecuteSmartHomeSceneResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetSceneListRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetSceneListResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetSmartHomeSceneListRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetSmartHomeSceneListResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetUserBasicInfoRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetUserBasicInfoResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetUserPhoneRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\GetUserPhoneResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\OAuth2RevocationEndpointHeaders;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\OAuth2RevocationEndpointRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\OAuth2RevocationEndpointResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\OAuth2TokenEndpointHeaders;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\OAuth2TokenEndpointRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\OAuth2TokenEndpointResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\PushDeviceNotificationRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\PushDeviceNotificationResponse;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\PushDeviceNotificationShrinkRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\QueryDeviceListRequest;
use AlibabaCloud\SDK\AliGenie\Voauth2_1_0\Models\QueryDeviceListResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class AliGenie extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'AliGenie';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('aligenie', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Create a playlist.
     *
     * @param tmpReq - CreatePlayingListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePlayingListResponse
     *
     * @param CreatePlayingListRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreatePlayingListResponse
     */
    public function createPlayingListWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreatePlayingListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->deviceInfo) {
            $request->deviceInfoShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->deviceInfo, 'DeviceInfo', 'json');
        }

        if (null !== $tmpReq->openCreatePlayingListRequest) {
            $request->openCreatePlayingListRequestShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->openCreatePlayingListRequest, 'OpenCreatePlayingListRequest', 'json');
        }

        $query = [];
        if (null !== $request->deviceInfoShrink) {
            @$query['DeviceInfo'] = $request->deviceInfoShrink;
        }

        $body = [];
        if (null !== $request->openCreatePlayingListRequestShrink) {
            @$body['OpenCreatePlayingListRequest'] = $request->openCreatePlayingListRequestShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePlayingList',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/content/playing/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePlayingListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Create a playlist.
     *
     * @param request - CreatePlayingListRequest
     *
     * @returns CreatePlayingListResponse
     *
     * @param CreatePlayingListRequest $request
     *
     * @return CreatePlayingListResponse
     */
    public function createPlayingList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPlayingListWithOptions($request, $headers, $runtime);
    }

    /**
     * Execute scenario.
     *
     * @param request - ExecuteSceneRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteSceneResponse
     *
     * @param ExecuteSceneRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ExecuteSceneResponse
     */
    public function executeSceneWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->sceneId) {
            @$body['SceneId'] = $request->sceneId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteScene',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/iot/scene/execute',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteSceneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Execute scenario.
     *
     * @param request - ExecuteSceneRequest
     *
     * @returns ExecuteSceneResponse
     *
     * @param ExecuteSceneRequest $request
     *
     * @return ExecuteSceneResponse
     */
    public function executeScene($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->executeSceneWithOptions($request, $headers, $runtime);
    }

    /**
     * Execute a scenario configured by the User in the Whole House App that includes third-party devices.
     *
     * @param request - ExecuteSmartHomeSceneRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteSmartHomeSceneResponse
     *
     * @param ExecuteSmartHomeSceneRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ExecuteSmartHomeSceneResponse
     */
    public function executeSmartHomeSceneWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->familyId) {
            @$body['FamilyId'] = $request->familyId;
        }

        if (null !== $request->sceneId) {
            @$body['SceneId'] = $request->sceneId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteSmartHomeScene',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/iot/smart_home/scene/execute',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteSmartHomeSceneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Execute a scenario configured by the User in the Whole House App that includes third-party devices.
     *
     * @param request - ExecuteSmartHomeSceneRequest
     *
     * @returns ExecuteSmartHomeSceneResponse
     *
     * @param ExecuteSmartHomeSceneRequest $request
     *
     * @return ExecuteSmartHomeSceneResponse
     */
    public function executeSmartHomeScene($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->executeSmartHomeSceneWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieve the scenario list.
     *
     * @param request - GetSceneListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSceneListResponse
     *
     * @param GetSceneListRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetSceneListResponse
     */
    public function getSceneListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSceneList',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/iot/scene/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSceneListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieve the scenario list.
     *
     * @param request - GetSceneListRequest
     *
     * @returns GetSceneListResponse
     *
     * @param GetSceneListRequest $request
     *
     * @return GetSceneListResponse
     */
    public function getSceneList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSceneListWithOptions($request, $headers, $runtime);
    }

    /**
     * Obtain the User-configured scenario control List in the Whole House App that includes third-party devices.
     *
     * @param request - GetSmartHomeSceneListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSmartHomeSceneListResponse
     *
     * @param GetSmartHomeSceneListRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetSmartHomeSceneListResponse
     */
    public function getSmartHomeSceneListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSmartHomeSceneList',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/iot/smart_home/scene/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSmartHomeSceneListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtain the User-configured scenario control List in the Whole House App that includes third-party devices.
     *
     * @param request - GetSmartHomeSceneListRequest
     *
     * @returns GetSmartHomeSceneListResponse
     *
     * @param GetSmartHomeSceneListRequest $request
     *
     * @return GetSmartHomeSceneListResponse
     */
    public function getSmartHomeSceneList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSmartHomeSceneListWithOptions($request, $headers, $runtime);
    }

    /**
     * Obtain basic user information.
     *
     * @param request - GetUserBasicInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserBasicInfoResponse
     *
     * @param GetUserBasicInfoRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetUserBasicInfoResponse
     */
    public function getUserBasicInfoWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetUserBasicInfo',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/users/basic',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserBasicInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtain basic user information.
     *
     * @param request - GetUserBasicInfoRequest
     *
     * @returns GetUserBasicInfoResponse
     *
     * @param GetUserBasicInfoRequest $request
     *
     * @return GetUserBasicInfoResponse
     */
    public function getUserBasicInfo($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUserBasicInfoWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieve the phone number attached to a Tmall Genie user.
     *
     * @param request - GetUserPhoneRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserPhoneResponse
     *
     * @param GetUserPhoneRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetUserPhoneResponse
     */
    public function getUserPhoneWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetUserPhone',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/user/profile/phone',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserPhoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieve the phone number attached to a Tmall Genie user.
     *
     * @param request - GetUserPhoneRequest
     *
     * @returns GetUserPhoneResponse
     *
     * @param GetUserPhoneRequest $request
     *
     * @return GetUserPhoneResponse
     */
    public function getUserPhone($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUserPhoneWithOptions($request, $headers, $runtime);
    }

    /**
     * OAuth 2.0 token revocation endpoint.
     *
     * @param request - OAuth2RevocationEndpointRequest
     * @param headers - OAuth2RevocationEndpointHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OAuth2RevocationEndpointResponse
     *
     * @param OAuth2RevocationEndpointRequest $request
     * @param OAuth2RevocationEndpointHeaders $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return OAuth2RevocationEndpointResponse
     */
    public function oAuth2RevocationEndpointWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->token) {
            @$body['Token'] = $request->token;
        }

        if (null !== $request->tokenTypeHint) {
            @$body['TokenTypeHint'] = $request->tokenTypeHint;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAligenieAccessToken) {
            @$realHeaders['x-acs-aligenie-access-token'] = '' . $headers->xAcsAligenieAccessToken;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'OAuth2RevocationEndpoint',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/revoke',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OAuth2RevocationEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * OAuth 2.0 token revocation endpoint.
     *
     * @param request - OAuth2RevocationEndpointRequest
     *
     * @returns OAuth2RevocationEndpointResponse
     *
     * @param OAuth2RevocationEndpointRequest $request
     *
     * @return OAuth2RevocationEndpointResponse
     */
    public function oAuth2RevocationEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new OAuth2RevocationEndpointHeaders([]);

        return $this->oAuth2RevocationEndpointWithOptions($request, $headers, $runtime);
    }

    /**
     * The OAuth2 token endpoint currently supports the following two operations:
     * 1. Obtain an access_token by using an authorization code.
     * 2. Refresh an access_token by using a refresh token.
     *
     * @param request - OAuth2TokenEndpointRequest
     * @param headers - OAuth2TokenEndpointHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OAuth2TokenEndpointResponse
     *
     * @param OAuth2TokenEndpointRequest $request
     * @param OAuth2TokenEndpointHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return OAuth2TokenEndpointResponse
     */
    public function oAuth2TokenEndpointWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->code) {
            @$body['Code'] = $request->code;
        }

        if (null !== $request->grantType) {
            @$body['GrantType'] = $request->grantType;
        }

        if (null !== $request->redirectUri) {
            @$body['RedirectUri'] = $request->redirectUri;
        }

        if (null !== $request->refreshToken) {
            @$body['RefreshToken'] = $request->refreshToken;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAligenieAccessToken) {
            @$realHeaders['x-acs-aligenie-access-token'] = '' . $headers->xAcsAligenieAccessToken;
        }

        if (null !== $headers->authorization) {
            @$realHeaders['Authorization'] = '' . $headers->authorization;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'OAuth2TokenEndpoint',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/token',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OAuth2TokenEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * The OAuth2 token endpoint currently supports the following two operations:
     * 1. Obtain an access_token by using an authorization code.
     * 2. Refresh an access_token by using a refresh token.
     *
     * @param request - OAuth2TokenEndpointRequest
     *
     * @returns OAuth2TokenEndpointResponse
     *
     * @param OAuth2TokenEndpointRequest $request
     *
     * @return OAuth2TokenEndpointResponse
     */
    public function oAuth2TokenEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new OAuth2TokenEndpointHeaders([]);

        return $this->oAuth2TokenEndpointWithOptions($request, $headers, $runtime);
    }

    /**
     * Push device notifications.
     *
     * @param tmpReq - PushDeviceNotificationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PushDeviceNotificationResponse
     *
     * @param PushDeviceNotificationRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return PushDeviceNotificationResponse
     */
    public function pushDeviceNotificationWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new PushDeviceNotificationShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tenantInfo) {
            $request->tenantInfoShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tenantInfo, 'TenantInfo', 'json');
        }

        if (null !== $tmpReq->body) {
            $request->bodyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->body, 'body', 'json');
        }

        $body = [];
        if (null !== $request->tenantInfoShrink) {
            @$body['TenantInfo'] = $request->tenantInfoShrink;
        }

        if (null !== $request->bodyShrink) {
            @$body['body'] = $request->bodyShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PushDeviceNotification',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/device/notification/push',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PushDeviceNotificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Push device notifications.
     *
     * @param request - PushDeviceNotificationRequest
     *
     * @returns PushDeviceNotificationResponse
     *
     * @param PushDeviceNotificationRequest $request
     *
     * @return PushDeviceNotificationResponse
     */
    public function pushDeviceNotification($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->pushDeviceNotificationWithOptions($request, $headers, $runtime);
    }

    /**
     * Provides third-party clients with a query for the list of devices that the user has authorized (the third party must have previously requested authorization for the PK list).
     *
     * @param request - QueryDeviceListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDeviceListResponse
     *
     * @param QueryDeviceListRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return QueryDeviceListResponse
     */
    public function queryDeviceListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'QueryDeviceList',
            'version' => 'oauth2_1.0',
            'protocol' => 'HTTPS',
            'pathname' => '/v1.0/oauth2/device/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryDeviceListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Provides third-party clients with a query for the list of devices that the user has authorized (the third party must have previously requested authorization for the PK list).
     *
     * @param request - QueryDeviceListRequest
     *
     * @returns QueryDeviceListResponse
     *
     * @param QueryDeviceListRequest $request
     *
     * @return QueryDeviceListResponse
     */
    public function queryDeviceList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryDeviceListWithOptions($request, $headers, $runtime);
    }
}
