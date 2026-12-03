<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dypnsapi\V20170525;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\CheckSmsVerifyCodeRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\CheckSmsVerifyCodeResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\CreateSchemeConfigRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\CreateSchemeConfigResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\CreateVerifySchemeRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\CreateVerifySchemeResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\DeleteVerifySchemeRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\DeleteVerifySchemeResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\DescribeVerifySchemeRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\DescribeVerifySchemeResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetAuthorizationUrlRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetAuthorizationUrlResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetAuthTokenRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetAuthTokenResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetFusionAuthTokenRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetFusionAuthTokenResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetMobileRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetMobileResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetPhoneWithTokenRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetPhoneWithTokenResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetSmsAuthTokensRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\GetSmsAuthTokensResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\QueryGateVerifyBillingPublicRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\QueryGateVerifyBillingPublicResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\QueryGateVerifyStatisticPublicRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\QueryGateVerifyStatisticPublicResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\SendSmsVerifyCodeRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\SendSmsVerifyCodeResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifyMobileRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifyMobileResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifyPhoneWithTokenRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifyPhoneWithTokenResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifySmsCodeRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifySmsCodeResponse;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifyWithFusionAuthTokenRequest;
use AlibabaCloud\SDK\Dypnsapi\V20170525\Models\VerifyWithFusionAuthTokenResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Dypnsapi extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Dypnsapi';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dypnsapi', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Verifies an SMS verification code and returns the verification result.
     *
     * @param request - CheckSmsVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckSmsVerifyCodeResponse
     *
     * @param CheckSmsVerifyCodeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CheckSmsVerifyCodeResponse
     */
    public function checkSmsVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caseAuthPolicy) {
            @$query['CaseAuthPolicy'] = $request->caseAuthPolicy;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->schemeName) {
            @$query['SchemeName'] = $request->schemeName;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckSmsVerifyCode',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckSmsVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies an SMS verification code and returns the verification result.
     *
     * @param request - CheckSmsVerifyCodeRequest
     *
     * @returns CheckSmsVerifyCodeResponse
     *
     * @param CheckSmsVerifyCodeRequest $request
     *
     * @return CheckSmsVerifyCodeResponse
     */
    public function checkSmsVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkSmsVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Creates a unified authentication scheme and retrieves the scheme code. A unified authentication scheme identifies the authentication scenario for an app. Typically, one scheme corresponds to one app package name and package signature.
     *
     * @param request - CreateSchemeConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSchemeConfigResponse
     *
     * @param CreateSchemeConfigRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateSchemeConfigResponse
     */
    public function createSchemeConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->androidPackageName) {
            @$query['AndroidPackageName'] = $request->androidPackageName;
        }

        if (null !== $request->androidPackageSign) {
            @$query['AndroidPackageSign'] = $request->androidPackageSign;
        }

        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->h5Origin) {
            @$query['H5Origin'] = $request->h5Origin;
        }

        if (null !== $request->h5Url) {
            @$query['H5Url'] = $request->h5Url;
        }

        if (null !== $request->iosBundleId) {
            @$query['IosBundleId'] = $request->iosBundleId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->schemeName) {
            @$query['SchemeName'] = $request->schemeName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSchemeConfig',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSchemeConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a unified authentication scheme and retrieves the scheme code. A unified authentication scheme identifies the authentication scenario for an app. Typically, one scheme corresponds to one app package name and package signature.
     *
     * @param request - CreateSchemeConfigRequest
     *
     * @returns CreateSchemeConfigResponse
     *
     * @param CreateSchemeConfigRequest $request
     *
     * @return CreateSchemeConfigResponse
     */
    public function createSchemeConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSchemeConfigWithOptions($request, $runtime);
    }

    /**
     * Creates an authentication scheme. An authentication scheme identifies the authentication scenario for an app. Typically, one authentication scheme corresponds to information such as the app name, package name, and package signature. The required parameters vary based on the client type.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user is 100 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - CreateVerifySchemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVerifySchemeResponse
     *
     * @param CreateVerifySchemeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateVerifySchemeResponse
     */
    public function createVerifySchemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->authType) {
            @$query['AuthType'] = $request->authType;
        }

        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->cmApiCode) {
            @$query['CmApiCode'] = $request->cmApiCode;
        }

        if (null !== $request->ctApiCode) {
            @$query['CtApiCode'] = $request->ctApiCode;
        }

        if (null !== $request->cuApiCode) {
            @$query['CuApiCode'] = $request->cuApiCode;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->hmAppIdentifier) {
            @$query['HmAppIdentifier'] = $request->hmAppIdentifier;
        }

        if (null !== $request->hmPackageName) {
            @$query['HmPackageName'] = $request->hmPackageName;
        }

        if (null !== $request->hmSignName) {
            @$query['HmSignName'] = $request->hmSignName;
        }

        if (null !== $request->ipWhiteList) {
            @$query['IpWhiteList'] = $request->ipWhiteList;
        }

        if (null !== $request->origin) {
            @$query['Origin'] = $request->origin;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->packName) {
            @$query['PackName'] = $request->packName;
        }

        if (null !== $request->packSign) {
            @$query['PackSign'] = $request->packSign;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->sceneType) {
            @$query['SceneType'] = $request->sceneType;
        }

        if (null !== $request->schemeName) {
            @$query['SchemeName'] = $request->schemeName;
        }

        if (null !== $request->smsSignName) {
            @$query['SmsSignName'] = $request->smsSignName;
        }

        if (null !== $request->url) {
            @$query['Url'] = $request->url;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateVerifyScheme',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVerifySchemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an authentication scheme. An authentication scheme identifies the authentication scenario for an app. Typically, one authentication scheme corresponds to information such as the app name, package name, and package signature. The required parameters vary based on the client type.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user is 100 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - CreateVerifySchemeRequest
     *
     * @returns CreateVerifySchemeResponse
     *
     * @param CreateVerifySchemeRequest $request
     *
     * @return CreateVerifySchemeResponse
     */
    public function createVerifyScheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVerifySchemeWithOptions($request, $runtime);
    }

    /**
     * Deletes an authentication scheme. If you no longer use an authentication scheme, call this operation or delete the scheme in the Phone  Number Verification Service console.
     *
     * @remarks
     * - After the scheme is deleted, authentication can no longer be initiated based on this scheme. Proceed with caution.
     * - Newly added authentication schemes cannot be modified. If necessary, call this operation to delete the original scheme, create a new one, and integrate your application based on the parameters of the new scheme.
     * ### QPS limit
     * The QPS limit for a single user is 100 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - DeleteVerifySchemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVerifySchemeResponse
     *
     * @param DeleteVerifySchemeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteVerifySchemeResponse
     */
    public function deleteVerifySchemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customerId) {
            @$query['CustomerId'] = $request->customerId;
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

        if (null !== $request->schemeCode) {
            @$query['SchemeCode'] = $request->schemeCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteVerifyScheme',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVerifySchemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an authentication scheme. If you no longer use an authentication scheme, call this operation or delete the scheme in the Phone  Number Verification Service console.
     *
     * @remarks
     * - After the scheme is deleted, authentication can no longer be initiated based on this scheme. Proceed with caution.
     * - Newly added authentication schemes cannot be modified. If necessary, call this operation to delete the original scheme, create a new one, and integrate your application based on the parameters of the new scheme.
     * ### QPS limit
     * The QPS limit for a single user is 100 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - DeleteVerifySchemeRequest
     *
     * @returns DeleteVerifySchemeResponse
     *
     * @param DeleteVerifySchemeRequest $request
     *
     * @return DeleteVerifySchemeResponse
     */
    public function deleteVerifyScheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVerifySchemeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the authentication scheme key information required for calling other API operations.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user is 100 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable rate.
     *
     * @param request - DescribeVerifySchemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVerifySchemeResponse
     *
     * @param DescribeVerifySchemeRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeVerifySchemeResponse
     */
    public function describeVerifySchemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customerId) {
            @$query['CustomerId'] = $request->customerId;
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

        if (null !== $request->schemeCode) {
            @$query['SchemeCode'] = $request->schemeCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVerifyScheme',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVerifySchemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the authentication scheme key information required for calling other API operations.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user is 100 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable rate.
     *
     * @param request - DescribeVerifySchemeRequest
     *
     * @returns DescribeVerifySchemeResponse
     *
     * @param DescribeVerifySchemeRequest $request
     *
     * @return DescribeVerifySchemeResponse
     */
    public function describeVerifyScheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVerifySchemeWithOptions($request, $runtime);
    }

    /**
     * Retrieves an authorization token for H5 local phone number verification authentication. The response includes an AccessToken and a JwtToken.
     *
     * @remarks
     * ### Preparations
     * Before you begin, complete the registration of an Alibaba Cloud account, obtain Alibaba Cloud access credentials, and create an authentication scheme. For more information, see [H5 local phone number verification workflow](https://www.alibabacloud.com/help/en/pnvs/getting-started/h5-page-integration).
     * ### QPS limit
     * The QPS limit for a single user calling this API operation is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - GetAuthTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuthTokenResponse
     *
     * @param GetAuthTokenRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetAuthTokenResponse
     */
    public function getAuthTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->cmApiCode) {
            @$query['CmApiCode'] = $request->cmApiCode;
        }

        if (null !== $request->ctApiCode) {
            @$query['CtApiCode'] = $request->ctApiCode;
        }

        if (null !== $request->cuApiCode) {
            @$query['CuApiCode'] = $request->cuApiCode;
        }

        if (null !== $request->origin) {
            @$query['Origin'] = $request->origin;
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

        if (null !== $request->sceneCode) {
            @$query['SceneCode'] = $request->sceneCode;
        }

        if (null !== $request->url) {
            @$query['Url'] = $request->url;
        }

        if (null !== $request->version) {
            @$query['Version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAuthToken',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAuthTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an authorization token for H5 local phone number verification authentication. The response includes an AccessToken and a JwtToken.
     *
     * @remarks
     * ### Preparations
     * Before you begin, complete the registration of an Alibaba Cloud account, obtain Alibaba Cloud access credentials, and create an authentication scheme. For more information, see [H5 local phone number verification workflow](https://www.alibabacloud.com/help/en/pnvs/getting-started/h5-page-integration).
     * ### QPS limit
     * The QPS limit for a single user calling this API operation is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - GetAuthTokenRequest
     *
     * @returns GetAuthTokenResponse
     *
     * @param GetAuthTokenRequest $request
     *
     * @return GetAuthTokenResponse
     */
    public function getAuthToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAuthTokenWithOptions($request, $runtime);
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * ### Preparations
     * Complete the Alibaba Cloud account registration and obtain the Alibaba Cloud access key pair. For more information, see [Procedure for using Communication Authorization Service](https://help.aliyun.com/document_detail/196922.html).
     * ### QPS limit
     * The QPS limit per user is 1,000 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API operation at a reasonable frequency.
     *
     * @param request - GetAuthorizationUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuthorizationUrlResponse
     *
     * @param GetAuthorizationUrlRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetAuthorizationUrlResponse
     */
    public function getAuthorizationUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNo) {
            @$query['PhoneNo'] = $request->phoneNo;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->schemeId) {
            @$query['SchemeId'] = $request->schemeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAuthorizationUrl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAuthorizationUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * ### Preparations
     * Complete the Alibaba Cloud account registration and obtain the Alibaba Cloud access key pair. For more information, see [Procedure for using Communication Authorization Service](https://help.aliyun.com/document_detail/196922.html).
     * ### QPS limit
     * The QPS limit per user is 1,000 queries per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API operation at a reasonable frequency.
     *
     * @param request - GetAuthorizationUrlRequest
     *
     * @returns GetAuthorizationUrlResponse
     *
     * @param GetAuthorizationUrlRequest $request
     *
     * @return GetAuthorizationUrlResponse
     */
    public function getAuthorizationUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAuthorizationUrlWithOptions($request, $runtime);
    }

    /**
     * Obtains an authentication token after the integrated authentication client completes initialization. The developer server calls this operation to obtain the authentication token, which is then passed to the SDK for authentication.
     *
     * @param request - GetFusionAuthTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFusionAuthTokenResponse
     *
     * @param GetFusionAuthTokenRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetFusionAuthTokenResponse
     */
    public function getFusionAuthTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->durationSeconds) {
            @$query['DurationSeconds'] = $request->durationSeconds;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->packageName) {
            @$query['PackageName'] = $request->packageName;
        }

        if (null !== $request->packageSign) {
            @$query['PackageSign'] = $request->packageSign;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->schemeCode) {
            @$query['SchemeCode'] = $request->schemeCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFusionAuthToken',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFusionAuthTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains an authentication token after the integrated authentication client completes initialization. The developer server calls this operation to obtain the authentication token, which is then passed to the SDK for authentication.
     *
     * @param request - GetFusionAuthTokenRequest
     *
     * @returns GetFusionAuthTokenResponse
     *
     * @param GetFusionAuthTokenRequest $request
     *
     * @return GetFusionAuthTokenResponse
     */
    public function getFusionAuthToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFusionAuthTokenWithOptions($request, $runtime);
    }

    /**
     * Retrieves the mobile phone number for one-click logon on the server side of the Phone  Number Verification Service and returns the number upon success.
     *
     * @remarks
     * ### Preparations
     * - Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of the Phone  Number Verification Service before you invoke this operation.
     * - Complete operations such as creating an Alibaba Cloud account, obtaining an Alibaba Cloud AccessKey pair, and creating an authentication scheme. For more information, see [Quick Start](https://help.aliyun.com/document_detail/84541.html).
     * > This operation applies only to one-click logon or registration scenarios. It can be invoked only after the end user confirms authorization on the authorization page provided by the one-click logon SDK. Developers must not impersonate or bypass authorization by any means. Otherwise, we reserve the right to terminate the service and pursue corresponding legal liabilities.
     * ### QPS limit
     * The QPS limit per user for this operation is 5,000 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the API appropriately.
     *
     * @param request - GetMobileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMobileResponse
     *
     * @param GetMobileRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return GetMobileResponse
     */
    public function getMobileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessToken) {
            @$query['AccessToken'] = $request->accessToken;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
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
            'action' => 'GetMobile',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMobileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the mobile phone number for one-click logon on the server side of the Phone  Number Verification Service and returns the number upon success.
     *
     * @remarks
     * ### Preparations
     * - Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of the Phone  Number Verification Service before you invoke this operation.
     * - Complete operations such as creating an Alibaba Cloud account, obtaining an Alibaba Cloud AccessKey pair, and creating an authentication scheme. For more information, see [Quick Start](https://help.aliyun.com/document_detail/84541.html).
     * > This operation applies only to one-click logon or registration scenarios. It can be invoked only after the end user confirms authorization on the authorization page provided by the one-click logon SDK. Developers must not impersonate or bypass authorization by any means. Otherwise, we reserve the right to terminate the service and pursue corresponding legal liabilities.
     * ### QPS limit
     * The QPS limit per user for this operation is 5,000 invocations per second. If the limit is exceeded, API invocations are throttled, which may affect your business. Invoke the API appropriately.
     *
     * @param request - GetMobileRequest
     *
     * @returns GetMobileResponse
     *
     * @param GetMobileRequest $request
     *
     * @return GetMobileResponse
     */
    public function getMobile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMobileWithOptions($request, $runtime);
    }

    /**
     * Obtains a phone number for one-click logon. This operation is exclusive to HTML5 pages.
     *
     * @remarks
     * ### [](#)Preparations
     * You must register an Alibaba Cloud account, obtain an Alibaba Cloud AccessKey pair, and create a verification service. For more information, see [Getting Started](https://help.aliyun.com/document_detail/84541.html).
     * >  This operation is applicable only to one-click logon or registration in HTML5 pages. You can call this operation only after you confirm the authorization on the authorization page provided by the JavaScript SDK. You are prohibited from simulating or bypassing the authorization process. Alibaba Cloud reserves the right to terminate our services and take legal actions against such violations.
     * ### [](#qps)QPS limits
     * You can call this operation up to 500 times per second per account. If the number of calls per second exceeds the limit, throttling is triggered. As a result, your business may be affected. We recommend that you take note of the limit when you call this operation.
     *
     * @param request - GetPhoneWithTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPhoneWithTokenResponse
     *
     * @param GetPhoneWithTokenRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetPhoneWithTokenResponse
     */
    public function getPhoneWithTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->spToken) {
            @$query['SpToken'] = $request->spToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPhoneWithToken',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPhoneWithTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains a phone number for one-click logon. This operation is exclusive to HTML5 pages.
     *
     * @remarks
     * ### [](#)Preparations
     * You must register an Alibaba Cloud account, obtain an Alibaba Cloud AccessKey pair, and create a verification service. For more information, see [Getting Started](https://help.aliyun.com/document_detail/84541.html).
     * >  This operation is applicable only to one-click logon or registration in HTML5 pages. You can call this operation only after you confirm the authorization on the authorization page provided by the JavaScript SDK. You are prohibited from simulating or bypassing the authorization process. Alibaba Cloud reserves the right to terminate our services and take legal actions against such violations.
     * ### [](#qps)QPS limits
     * You can call this operation up to 500 times per second per account. If the number of calls per second exceeds the limit, throttling is triggered. As a result, your business may be affected. We recommend that you take note of the limit when you call this operation.
     *
     * @param request - GetPhoneWithTokenRequest
     *
     * @returns GetPhoneWithTokenResponse
     *
     * @param GetPhoneWithTokenRequest $request
     *
     * @return GetPhoneWithTokenResponse
     */
    public function getPhoneWithToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPhoneWithTokenWithOptions($request, $runtime);
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * ### Preparations
     * Complete Alibaba Cloud account registration, obtain Alibaba Cloud access credentials, and create an authentication scheme. For more information, see [SMS authentication workflow](https://help.aliyun.com/document_detail/313209.html).
     * ### QPS limits
     * The QPS limit for a single user is 5,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - GetSmsAuthTokensRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSmsAuthTokensResponse
     *
     * @param GetSmsAuthTokensRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetSmsAuthTokensResponse
     */
    public function getSmsAuthTokensWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bundleId) {
            @$query['BundleId'] = $request->bundleId;
        }

        if (null !== $request->expire) {
            @$query['Expire'] = $request->expire;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->packageName) {
            @$query['PackageName'] = $request->packageName;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->sceneCode) {
            @$query['SceneCode'] = $request->sceneCode;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->smsCodeExpire) {
            @$query['SmsCodeExpire'] = $request->smsCodeExpire;
        }

        if (null !== $request->smsTemplateCode) {
            @$query['SmsTemplateCode'] = $request->smsTemplateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSmsAuthTokens',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSmsAuthTokensResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * ### Preparations
     * Complete Alibaba Cloud account registration, obtain Alibaba Cloud access credentials, and create an authentication scheme. For more information, see [SMS authentication workflow](https://help.aliyun.com/document_detail/313209.html).
     * ### QPS limits
     * The QPS limit for a single user is 5,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - GetSmsAuthTokensRequest
     *
     * @returns GetSmsAuthTokensResponse
     *
     * @param GetSmsAuthTokensRequest $request
     *
     * @return GetSmsAuthTokensResponse
     */
    public function getSmsAuthTokens($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSmsAuthTokensWithOptions($request, $runtime);
    }

    /**
     * Queries the monthly billing details for a specific authentication method.
     *
     * @remarks
     * ### QPS limits
     * The queries per second (QPS) limit per user is 500. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - QueryGateVerifyBillingPublicRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryGateVerifyBillingPublicResponse
     *
     * @param QueryGateVerifyBillingPublicRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return QueryGateVerifyBillingPublicResponse
     */
    public function queryGateVerifyBillingPublicWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authenticationType) {
            @$query['AuthenticationType'] = $request->authenticationType;
        }

        if (null !== $request->month) {
            @$query['Month'] = $request->month;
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
            'action' => 'QueryGateVerifyBillingPublic',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryGateVerifyBillingPublicResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the monthly billing details for a specific authentication method.
     *
     * @remarks
     * ### QPS limits
     * The queries per second (QPS) limit per user is 500. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - QueryGateVerifyBillingPublicRequest
     *
     * @returns QueryGateVerifyBillingPublicResponse
     *
     * @param QueryGateVerifyBillingPublicRequest $request
     *
     * @return QueryGateVerifyBillingPublicResponse
     */
    public function queryGateVerifyBillingPublic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryGateVerifyBillingPublicWithOptions($request, $runtime);
    }

    /**
     * Queries the total call volume, successful calls, failed calls, and unknown calls for a specific authentication method within a specified date range, as well as the daily usage statistics.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user calling this API operation is 500 queries per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - QueryGateVerifyStatisticPublicRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryGateVerifyStatisticPublicResponse
     *
     * @param QueryGateVerifyStatisticPublicRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return QueryGateVerifyStatisticPublicResponse
     */
    public function queryGateVerifyStatisticPublicWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authenticationType) {
            @$query['AuthenticationType'] = $request->authenticationType;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sceneCode) {
            @$query['SceneCode'] = $request->sceneCode;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryGateVerifyStatisticPublic',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryGateVerifyStatisticPublicResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the total call volume, successful calls, failed calls, and unknown calls for a specific authentication method within a specified date range, as well as the daily usage statistics.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user calling this API operation is 500 queries per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - QueryGateVerifyStatisticPublicRequest
     *
     * @returns QueryGateVerifyStatisticPublicResponse
     *
     * @param QueryGateVerifyStatisticPublicRequest $request
     *
     * @return QueryGateVerifyStatisticPublicResponse
     */
    public function queryGateVerifyStatisticPublic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryGateVerifyStatisticPublicWithOptions($request, $runtime);
    }

    /**
     * Sends an SMS verification code.
     *
     * @remarks
     * - Due to recent stricter control over SMS signatures by carriers, custom signatures may fail to be delivered. Use the complimentary SMS signatures and templates provided in the Phone  Number Verification Service console for SMS verification. Complimentary signatures must be used with complimentary templates.
     * - Before using this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of Phone  Number Verification Service. The SMS verification service charges only SMS sending fees (billed based on the carrier receipt status. No fee is charged if the SMS commit succeeds but the carrier receipt failed). The verification service is free of charge.
     *
     * @param request - SendSmsVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendSmsVerifyCodeResponse
     *
     * @param SendSmsVerifyCodeRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SendSmsVerifyCodeResponse
     */
    public function sendSmsVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRetry) {
            @$query['AutoRetry'] = $request->autoRetry;
        }

        if (null !== $request->codeLength) {
            @$query['CodeLength'] = $request->codeLength;
        }

        if (null !== $request->codeType) {
            @$query['CodeType'] = $request->codeType;
        }

        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->duplicatePolicy) {
            @$query['DuplicatePolicy'] = $request->duplicatePolicy;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->returnVerifyCode) {
            @$query['ReturnVerifyCode'] = $request->returnVerifyCode;
        }

        if (null !== $request->schemeName) {
            @$query['SchemeName'] = $request->schemeName;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->smsUpExtendCode) {
            @$query['SmsUpExtendCode'] = $request->smsUpExtendCode;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateParam) {
            @$query['TemplateParam'] = $request->templateParam;
        }

        if (null !== $request->validTime) {
            @$query['ValidTime'] = $request->validTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendSmsVerifyCode',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendSmsVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends an SMS verification code.
     *
     * @remarks
     * - Due to recent stricter control over SMS signatures by carriers, custom signatures may fail to be delivered. Use the complimentary SMS signatures and templates provided in the Phone  Number Verification Service console for SMS verification. Complimentary signatures must be used with complimentary templates.
     * - Before using this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of Phone  Number Verification Service. The SMS verification service charges only SMS sending fees (billed based on the carrier receipt status. No fee is charged if the SMS commit succeeds but the carrier receipt failed). The verification service is free of charge.
     *
     * @param request - SendSmsVerifyCodeRequest
     *
     * @returns SendSmsVerifyCodeResponse
     *
     * @param SendSmsVerifyCodeRequest $request
     *
     * @return SendSmsVerifyCodeResponse
     */
    public function sendSmsVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendSmsVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Verifies the mobile phone number of the current device and returns the verification result.
     *
     * @remarks
     * ### Preparations
     * - Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of Phone  Number Verification Service before you call this operation.
     * - Register an Alibaba Cloud account, obtain an AccessKey pair, and create a verification scheme. For more information, see [Quick Start](https://help.aliyun.com/document_detail/84541.html).
     * > This operation applies only to local mobile phone number verification. If you want to use one-click logon, see [GetMobile](https://help.aliyun.com/document_detail/189865.html).
     * ### QPS limits
     * The QPS limit per user is 5,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - VerifyMobileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyMobileResponse
     *
     * @param VerifyMobileRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return VerifyMobileResponse
     */
    public function verifyMobileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessCode) {
            @$query['AccessCode'] = $request->accessCode;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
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
            'action' => 'VerifyMobile',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyMobileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies the mobile phone number of the current device and returns the verification result.
     *
     * @remarks
     * ### Preparations
     * - Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of Phone  Number Verification Service before you call this operation.
     * - Register an Alibaba Cloud account, obtain an AccessKey pair, and create a verification scheme. For more information, see [Quick Start](https://help.aliyun.com/document_detail/84541.html).
     * > This operation applies only to local mobile phone number verification. If you want to use one-click logon, see [GetMobile](https://help.aliyun.com/document_detail/189865.html).
     * ### QPS limits
     * The QPS limit per user is 5,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - VerifyMobileRequest
     *
     * @returns VerifyMobileResponse
     *
     * @param VerifyMobileRequest $request
     *
     * @return VerifyMobileResponse
     */
    public function verifyMobile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyMobileWithOptions($request, $runtime);
    }

    /**
     * Verifies a local phone number on an H5 page and returns the verification result.
     *
     * @remarks
     * ### Preparations
     * - Ensure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of Phone  Number Verification Service before you call this operation.
     * - Register an Alibaba Cloud account, obtain an Alibaba Cloud AccessKey pair, and create a verification scheme. For more information, see [H5 local phone number verification workflow](https://help.aliyun.com/document_detail/169786.html).
     * ### QPS limit
     * The QPS limit for a single user is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - VerifyPhoneWithTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyPhoneWithTokenResponse
     *
     * @param VerifyPhoneWithTokenRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return VerifyPhoneWithTokenResponse
     */
    public function verifyPhoneWithTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->spToken) {
            @$query['SpToken'] = $request->spToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifyPhoneWithToken',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyPhoneWithTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies a local phone number on an H5 page and returns the verification result.
     *
     * @remarks
     * ### Preparations
     * - Ensure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/85132.html) of Phone  Number Verification Service before you call this operation.
     * - Register an Alibaba Cloud account, obtain an Alibaba Cloud AccessKey pair, and create a verification scheme. For more information, see [H5 local phone number verification workflow](https://help.aliyun.com/document_detail/169786.html).
     * ### QPS limit
     * The QPS limit for a single user is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - VerifyPhoneWithTokenRequest
     *
     * @returns VerifyPhoneWithTokenResponse
     *
     * @param VerifyPhoneWithTokenRequest $request
     *
     * @return VerifyPhoneWithTokenResponse
     */
    public function verifyPhoneWithToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyPhoneWithTokenWithOptions($request, $runtime);
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * ### Preparations
     * Before you begin, create an Alibaba Cloud account, obtain Alibaba Cloud access credentials, and create an authentication scheme. For more information, see [SMS authentication procedure](https://help.aliyun.com/document_detail/313209.html).
     * ### Rate limit
     * The QPS limit per user is 500 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - VerifySmsCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifySmsCodeResponse
     *
     * @param VerifySmsCodeRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return VerifySmsCodeResponse
     */
    public function verifySmsCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->smsCode) {
            @$query['SmsCode'] = $request->smsCode;
        }

        if (null !== $request->smsToken) {
            @$query['SmsToken'] = $request->smsToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifySmsCode',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifySmsCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * ### Preparations
     * Before you begin, create an Alibaba Cloud account, obtain Alibaba Cloud access credentials, and create an authentication scheme. For more information, see [SMS authentication procedure](https://help.aliyun.com/document_detail/313209.html).
     * ### Rate limit
     * The QPS limit per user is 500 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - VerifySmsCodeRequest
     *
     * @returns VerifySmsCodeResponse
     *
     * @param VerifySmsCodeRequest $request
     *
     * @return VerifySmsCodeResponse
     */
    public function verifySmsCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifySmsCodeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the authentication result of integrated authentication initiated by the client. The developer server calls this operation by using an authentication token exchanged for an authorization token.
     *
     * @param request - VerifyWithFusionAuthTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyWithFusionAuthTokenResponse
     *
     * @param VerifyWithFusionAuthTokenRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return VerifyWithFusionAuthTokenResponse
     */
    public function verifyWithFusionAuthTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->verifyToken) {
            @$query['VerifyToken'] = $request->verifyToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifyWithFusionAuthToken',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyWithFusionAuthTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the authentication result of integrated authentication initiated by the client. The developer server calls this operation by using an authentication token exchanged for an authorization token.
     *
     * @param request - VerifyWithFusionAuthTokenRequest
     *
     * @returns VerifyWithFusionAuthTokenResponse
     *
     * @param VerifyWithFusionAuthTokenRequest $request
     *
     * @return VerifyWithFusionAuthTokenResponse
     */
    public function verifyWithFusionAuthToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyWithFusionAuthTokenWithOptions($request, $runtime);
    }
}
