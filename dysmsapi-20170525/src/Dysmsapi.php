<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddExtCodeSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddExtCodeSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddRcsSignMenuRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddRcsSignMenuResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddShortUrlRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddShortUrlResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddSmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddSmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddTemplateSignRelRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\AddTemplateSignRelResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ChangeSignatureQualificationRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ChangeSignatureQualificationResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CheckMobilesCardSupportRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CheckMobilesCardSupportResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ConversionDataIntlRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ConversionDataIntlResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateCardSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateCardSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateCardSmsTemplateShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateDigitalSignOrderRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateDigitalSignOrderResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateDigitalSignOrderShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateDigitalSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateDigitalSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateRCSAssetRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateRCSAssetResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateRCSMobileCapableTaskRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateRCSMobileCapableTaskResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateRCSTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateRCSTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmartShortUrlRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmartShortUrlResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsAppIcpRecordRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsAppIcpRecordResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsAuthorizationLetterRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsAuthorizationLetterResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsAuthorizationLetterShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsSignShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsTemplateShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsTrademarkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\CreateSmsTrademarkResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteExtCodeSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteExtCodeSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteRCSAssetRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteRCSAssetResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteShortUrlRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteShortUrlResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteSmsQualificationRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteSmsQualificationResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteSmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteSmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteTemplateSignRelRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\DeleteTemplateSignRelResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetCardSmsDetailsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetCardSmsDetailsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetCardSmsLinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetCardSmsLinkResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetMediaResourceIdRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetMediaResourceIdResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetOSSInfoForCardTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetOSSInfoForUploadFileRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetOSSInfoForUploadFileResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetQualificationOssInfoRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetQualificationOssInfoResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetRCSSignatureRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetRCSSignatureResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsOcrOssInfoRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsOcrOssInfoResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateListRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateListResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateListShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ModifySmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ModifySmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ModifySmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ModifySmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryCardSmsTemplateReportRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryCardSmsTemplateReportResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryCardSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryCardSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryDigitalSignByNameRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryDigitalSignByNameResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryExtCodeSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryExtCodeSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryMobilesCardSupportRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryMobilesCardSupportResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryMobilesCardSupportShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryPageSmartShortUrlLogRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryPageSmartShortUrlLogResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetDetailRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetDetailResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSMobileCapableRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSMobileCapableResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSMobileCapableTaskResultRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSMobileCapableTaskResultResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSSendRecordsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSSendRecordsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRcsSignMenuByVersionRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRcsSignMenuByVersionResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSUpRecordsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSUpRecordsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySendDetailsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySendDetailsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySendStatisticsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySendStatisticsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryShortUrlRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryShortUrlResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySingleSmsQualificationRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySingleSmsQualificationResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsAppIcpRecordRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsAppIcpRecordResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsAppIcpRecordShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsAuthorizationLetterRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsAuthorizationLetterResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsAuthorizationLetterShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsQualificationRecordRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsQualificationRecordResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsSignListRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsSignListResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTemplateListRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTemplateListResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTrademarkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTrademarkResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QuerySmsTrademarkShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\RequiredPhoneCodeRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\RequiredPhoneCodeResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendBatchCardSmsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendBatchCardSmsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendBatchSmsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendBatchSmsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendCardSmsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendCardSmsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendLogisticsSmsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendLogisticsSmsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendRCSReplyRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendRCSReplyResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendRCSRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendRCSResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendSmsRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendSmsResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendTestVerificationRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendTestVerificationResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SmsConversionIntlRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SmsConversionIntlResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SubmitSmsQualificationRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SubmitSmsQualificationResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SubmitSmsQualificationShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateExtCodeSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateExtCodeSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateRCSSignatureRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateRCSSignatureResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsQualificationRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsQualificationResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsQualificationShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsSignRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsSignResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsSignShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpdateSmsTemplateShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpgradeToRCSSignatureRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\UpgradeToRCSSignatureResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ValidPhoneCodeRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\ValidPhoneCodeResponse;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\VerifyLogisticsSmsMailNoRequest;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\VerifyLogisticsSmsMailNoResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Dysmsapi extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Dysmsapi';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->_endpointMap = [
            'ap-southeast-1' => 'dysmsapi.ap-southeast-1.aliyuncs.com',
            'ap-southeast-5' => 'dysmsapi.ap-southeast-5.aliyuncs.com',
            'cn-beijing' => 'dysmsapi-proxy.cn-beijing.aliyuncs.com',
            'cn-hongkong' => 'dysmsapi-xman.cn-hongkong.aliyuncs.com',
            'eu-central-1' => 'dysmsapi.eu-central-1.aliyuncs.com',
            'us-east-1' => 'dysmsapi.us-east-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dysmsapi', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 添加验证码签名信息.
     *
     * @param request - AddExtCodeSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddExtCodeSignResponse
     *
     * @param AddExtCodeSignRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return AddExtCodeSignResponse
     */
    public function addExtCodeSignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extCode) {
            @$query['ExtCode'] = $request->extCode;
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddExtCodeSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddExtCodeSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加验证码签名信息.
     *
     * @param request - AddExtCodeSignRequest
     *
     * @returns AddExtCodeSignResponse
     *
     * @param AddExtCodeSignRequest $request
     *
     * @return AddExtCodeSignResponse
     */
    public function addExtCodeSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addExtCodeSignWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies a fixed menu for 5G messaging.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G messaging signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * ## Usage notes
     * - Only one fixed menu is supported under the same signature. Repeated calls overwrite the existing menu content.
     * ## QPS limit
     * The queries per second (QPS) limit per user for this operation is 50. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - AddRcsSignMenuRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddRcsSignMenuResponse
     *
     * @param AddRcsSignMenuRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return AddRcsSignMenuResponse
     */
    public function addRcsSignMenuWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->menuContent) {
            @$query['MenuContent'] = $request->menuContent;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddRcsSignMenu',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddRcsSignMenuResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies a fixed menu for 5G messaging.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G messaging signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * ## Usage notes
     * - Only one fixed menu is supported under the same signature. Repeated calls overwrite the existing menu content.
     * ## QPS limit
     * The queries per second (QPS) limit per user for this operation is 50. If the limit is exceeded, API calls are throttled, which may affect your services. Call this operation as needed.
     *
     * @param request - AddRcsSignMenuRequest
     *
     * @returns AddRcsSignMenuResponse
     *
     * @param AddRcsSignMenuRequest $request
     *
     * @return AddRcsSignMenuResponse
     */
    public function addRcsSignMenu($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addRcsSignMenuWithOptions($request, $runtime);
    }

    /**
     * Creates a short URL.
     *
     * @remarks
     * >Notice: Short Message Service (SMS) does not currently support this operation.
     * - You can create up to 3,000 short URLs per calendar year day.
     * - After a short URL is generated, it must undergo a security review. The review typically takes 10 minutes to 2 hours. The short URL cannot be accessed until the security review is passed.
     *
     * @param request - AddShortUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddShortUrlResponse
     *
     * @param AddShortUrlRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return AddShortUrlResponse
     */
    public function addShortUrlWithOptions($request, $runtime)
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

        $body = [];
        if (null !== $request->effectiveDays) {
            @$body['EffectiveDays'] = $request->effectiveDays;
        }

        if (null !== $request->shortUrlName) {
            @$body['ShortUrlName'] = $request->shortUrlName;
        }

        if (null !== $request->sourceUrl) {
            @$body['SourceUrl'] = $request->sourceUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddShortUrl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddShortUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a short URL.
     *
     * @remarks
     * >Notice: Short Message Service (SMS) does not currently support this operation.
     * - You can create up to 3,000 short URLs per calendar year day.
     * - After a short URL is generated, it must undergo a security review. The review typically takes 10 minutes to 2 hours. The short URL cannot be accessed until the security review is passed.
     *
     * @param request - AddShortUrlRequest
     *
     * @returns AddShortUrlResponse
     *
     * @param AddShortUrlRequest $request
     *
     * @return AddShortUrlResponse
     */
    public function addShortUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addShortUrlWithOptions($request, $runtime);
    }

    /**
     * This operation is deprecated.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and [carrier requirements](https://help.aliyun.com/document_detail/2806975.html), Alibaba Cloud has upgraded the signature-related API feature. To improve the review efficiency and approval rate of your signatures, use the new operation [CreateSmsSign](https://help.aliyun.com/document_detail/2807427.html).
     * - Individual users can apply for one signature per calendar day per Alibaba Cloud account. Enterprise users have no limit on the number of applications. For more information about the differences between individual and enterprise user privileges, see [Before you begin](https://help.aliyun.com/document_detail/55324.html).
     * - Signatures applied for through this operation are synchronized to the Short Message Service console. For information about how to manage signatures in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     * - After you submit a signature application, you can call the [QuerySmsSign](https://help.aliyun.com/document_detail/419283.html) operation to query the review status and details of the signature. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) and call the [SignSmsReport](https://help.aliyun.com/document_detail/120998.html) operation to obtain the review status of the signature.
     * ### QPS limit
     * The single-user QPS limit for this operation is 1 call per second. If this limit is exceeded, throttling is triggered, which may affect your business. Call this operation as needed.
     *
     * @param request - AddSmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddSmsSignResponse
     *
     * @param AddSmsSignRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return AddSmsSignResponse
     */
    public function addSmsSignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->signSource) {
            @$query['SignSource'] = $request->signSource;
        }

        if (null !== $request->signType) {
            @$query['SignType'] = $request->signType;
        }

        $body = [];
        if (null !== $request->signFileList) {
            @$body['SignFileList'] = $request->signFileList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddSmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddSmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This operation is deprecated.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and [carrier requirements](https://help.aliyun.com/document_detail/2806975.html), Alibaba Cloud has upgraded the signature-related API feature. To improve the review efficiency and approval rate of your signatures, use the new operation [CreateSmsSign](https://help.aliyun.com/document_detail/2807427.html).
     * - Individual users can apply for one signature per calendar day per Alibaba Cloud account. Enterprise users have no limit on the number of applications. For more information about the differences between individual and enterprise user privileges, see [Before you begin](https://help.aliyun.com/document_detail/55324.html).
     * - Signatures applied for through this operation are synchronized to the Short Message Service console. For information about how to manage signatures in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     * - After you submit a signature application, you can call the [QuerySmsSign](https://help.aliyun.com/document_detail/419283.html) operation to query the review status and details of the signature. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) and call the [SignSmsReport](https://help.aliyun.com/document_detail/120998.html) operation to obtain the review status of the signature.
     * ### QPS limit
     * The single-user QPS limit for this operation is 1 call per second. If this limit is exceeded, throttling is triggered, which may affect your business. Call this operation as needed.
     *
     * @param request - AddSmsSignRequest
     *
     * @returns AddSmsSignResponse
     *
     * @param AddSmsSignRequest $request
     *
     * @return AddSmsSignResponse
     */
    public function addSmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addSmsSignWithOptions($request, $runtime);
    }

    /**
     * This operation has been discontinued.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology and [carrier requirements](https://help.aliyun.com/document_detail/2806975.html), Alibaba Cloud has upgraded the template-related API features. To improve the review efficiency and approval rate of your templates, use the new operation [CreateSmsTemplate](https://help.aliyun.com/document_detail/2807431.html).
     * - You can commit up to 100 SMS template applications per calendar day through the API. Wait at least 30 seconds between submissions. If you apply for SMS templates through the [console](https://dysms.console.aliyun.com/domestic/text/template), there is no limit on the number of submissions.
     * - Template information submitted through the API is synchronized with the China Short Message Service (China SMS) console. For related operations on templates in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * - After you commit a template application, you can call the [QuerySmsTemplate](https://help.aliyun.com/document_detail/419289.html) operation to query the template review status and details. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) and obtain the template review status through [TemplateSmsReport](https://help.aliyun.com/document_detail/120999.html).
     * - China SMS templates and international/Hong Kong, Macao, and Taiwan SMS templates are not interchangeable. Apply for templates based on your business scenarios.
     * - Only users who verify your identity - Enterprise account can apply for promotional SMS messages and international/Hong Kong, Macao, and Taiwan messages. For more information about the differences between individual and enterprise user privileges, see [Before you begin](https://help.aliyun.com/document_detail/55324.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @deprecated openAPI AddSmsTemplate is deprecated, please use Dysmsapi::2017-05-25::CreateSmsTemplate instead
     *
     * @param request - AddSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddSmsTemplateResponse
     *
     * @param AddSmsTemplateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return AddSmsTemplateResponse
     */
    public function addSmsTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateContent) {
            @$query['TemplateContent'] = $request->templateContent;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * This operation has been discontinued.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology and [carrier requirements](https://help.aliyun.com/document_detail/2806975.html), Alibaba Cloud has upgraded the template-related API features. To improve the review efficiency and approval rate of your templates, use the new operation [CreateSmsTemplate](https://help.aliyun.com/document_detail/2807431.html).
     * - You can commit up to 100 SMS template applications per calendar day through the API. Wait at least 30 seconds between submissions. If you apply for SMS templates through the [console](https://dysms.console.aliyun.com/domestic/text/template), there is no limit on the number of submissions.
     * - Template information submitted through the API is synchronized with the China Short Message Service (China SMS) console. For related operations on templates in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * - After you commit a template application, you can call the [QuerySmsTemplate](https://help.aliyun.com/document_detail/419289.html) operation to query the template review status and details. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) and obtain the template review status through [TemplateSmsReport](https://help.aliyun.com/document_detail/120999.html).
     * - China SMS templates and international/Hong Kong, Macao, and Taiwan SMS templates are not interchangeable. Apply for templates based on your business scenarios.
     * - Only users who verify your identity - Enterprise account can apply for promotional SMS messages and international/Hong Kong, Macao, and Taiwan messages. For more information about the differences between individual and enterprise user privileges, see [Before you begin](https://help.aliyun.com/document_detail/55324.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @deprecated openAPI AddSmsTemplate is deprecated, please use Dysmsapi::2017-05-25::CreateSmsTemplate instead
     *
     * @param request - AddSmsTemplateRequest
     *
     * @returns AddSmsTemplateResponse
     *
     * @param AddSmsTemplateRequest $request
     *
     * @return AddSmsTemplateResponse
     */
    public function addSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Associates signatures with a template. When you use this template to send messages, the SMS service specifications corresponding to the template are applied to the associated signatures.
     *
     * @param request - AddTemplateSignRelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTemplateSignRelResponse
     *
     * @param AddTemplateSignRelRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return AddTemplateSignRelResponse
     */
    public function addTemplateSignRelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->signNames) {
            @$query['SignNames'] = $request->signNames;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddTemplateSignRel',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddTemplateSignRelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates signatures with a template. When you use this template to send messages, the SMS service specifications corresponding to the template are applied to the associated signatures.
     *
     * @param request - AddTemplateSignRelRequest
     *
     * @returns AddTemplateSignRelResponse
     *
     * @param AddTemplateSignRelRequest $request
     *
     * @return AddTemplateSignRelResponse
     */
    public function addTemplateSignRel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addTemplateSignRelWithOptions($request, $runtime);
    }

    /**
     * Replaces the qualification and authorization letter for a signature.
     *
     * @param request - ChangeSignatureQualificationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeSignatureQualificationResponse
     *
     * @param ChangeSignatureQualificationRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ChangeSignatureQualificationResponse
     */
    public function changeSignatureQualificationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationLetterId) {
            @$query['AuthorizationLetterId'] = $request->authorizationLetterId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationId) {
            @$query['QualificationId'] = $request->qualificationId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signatureName) {
            @$query['SignatureName'] = $request->signatureName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeSignatureQualification',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeSignatureQualificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Replaces the qualification and authorization letter for a signature.
     *
     * @param request - ChangeSignatureQualificationRequest
     *
     * @returns ChangeSignatureQualificationResponse
     *
     * @param ChangeSignatureQualificationRequest $request
     *
     * @return ChangeSignatureQualificationResponse
     */
    public function changeSignatureQualification($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeSignatureQualificationWithOptions($request, $runtime);
    }

    /**
     * Checks whether a phone number supports card messages.
     *
     * @remarks
     * - Alibaba Cloud accounts that have not activated the card message service cannot call this API.
     * - Card messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or [contact Alibaba Cloud pre-sales consulting](https://help.aliyun.com/document_detail/464625.html).
     * - Use the new operation [QueryMobilesCardSupport](~~QueryMobilesCardSupport~~) to query whether a phone number supports card messages.
     * ### QPS limit
     * The single-user QPS limit for this operation is 2,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - CheckMobilesCardSupportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckMobilesCardSupportResponse
     *
     * @param CheckMobilesCardSupportRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CheckMobilesCardSupportResponse
     */
    public function checkMobilesCardSupportWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mobiles) {
            @$query['Mobiles'] = $request->mobiles;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckMobilesCardSupport',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckMobilesCardSupportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether a phone number supports card messages.
     *
     * @remarks
     * - Alibaba Cloud accounts that have not activated the card message service cannot call this API.
     * - Card messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or [contact Alibaba Cloud pre-sales consulting](https://help.aliyun.com/document_detail/464625.html).
     * - Use the new operation [QueryMobilesCardSupport](~~QueryMobilesCardSupport~~) to query whether a phone number supports card messages.
     * ### QPS limit
     * The single-user QPS limit for this operation is 2,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - CheckMobilesCardSupportRequest
     *
     * @returns CheckMobilesCardSupportResponse
     *
     * @param CheckMobilesCardSupportRequest $request
     *
     * @return CheckMobilesCardSupportResponse
     */
    public function checkMobilesCardSupport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkMobilesCardSupportWithOptions($request, $runtime);
    }

    /**
     * Reports SMS conversion rate statistics to the Alibaba Cloud SMS platform.
     *
     * @remarks
     * Metric description: Conversion rate = OTP conversions / OTP sends.
     * - OTP sends: The number of verification codes sent.
     * - OTP conversions: The number of verification codes converted (the user successfully obtains the verification code and reports it back).
     * >The conversion rate feedback feature is somewhat intrusive to your business system. To prevent jitter from calling the conversion rate API from affecting your business logic, consider the following:
     * >- Use an asynchronous mode (such as a queue or event-driven approach) to call the API.
     * >- Add a degradable solution to protect your business logic (such as manual degradation or automatic degradation using a circuit breaker).
     *
     * @param request - ConversionDataIntlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConversionDataIntlResponse
     *
     * @param ConversionDataIntlRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ConversionDataIntlResponse
     */
    public function conversionDataIntlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversionRate) {
            @$query['ConversionRate'] = $request->conversionRate;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->reportTime) {
            @$query['ReportTime'] = $request->reportTime;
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
            'action' => 'ConversionDataIntl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConversionDataIntlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports SMS conversion rate statistics to the Alibaba Cloud SMS platform.
     *
     * @remarks
     * Metric description: Conversion rate = OTP conversions / OTP sends.
     * - OTP sends: The number of verification codes sent.
     * - OTP conversions: The number of verification codes converted (the user successfully obtains the verification code and reports it back).
     * >The conversion rate feedback feature is somewhat intrusive to your business system. To prevent jitter from calling the conversion rate API from affecting your business logic, consider the following:
     * >- Use an asynchronous mode (such as a queue or event-driven approach) to call the API.
     * >- Add a degradable solution to protect your business logic (such as manual degradation or automatic degradation using a circuit breaker).
     *
     * @param request - ConversionDataIntlRequest
     *
     * @returns ConversionDataIntlResponse
     *
     * @param ConversionDataIntlRequest $request
     *
     * @return ConversionDataIntlResponse
     */
    public function conversionDataIntl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->conversionDataIntlWithOptions($request, $runtime);
    }

    /**
     * Creates a card SMS template.
     *
     * @remarks
     * - Card SMS is currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation, or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213273d4Xe6UEu#section-81n-72q-ybm).
     * - Saves the card SMS template information, submits it to mobile phone manufacturers for review, and returns the template code.
     * - When you use CreateCardSmsTemplate to create a card SMS template, if the template contains templatetypes or events that are not supported by a manufacturer, the template is not committed to that manufacturer for review. For more information, see [Template types supported by manufacturers](https://help.aliyun.com/document_detail/434611.html).
     * - For more card SMS template examples, see [Card SMS template examples](https://help.aliyun.com/document_detail/435361.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 300 calls per second. If this limit is exceeded, the API invocations are throttled, which may affect your business. Invoke this operation as appropriate.
     *
     * @param tmpReq - CreateCardSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCardSmsTemplateResponse
     *
     * @param CreateCardSmsTemplateRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return CreateCardSmsTemplateResponse
     */
    public function createCardSmsTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateCardSmsTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->template) {
            $request->templateShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->template, 'Template', 'json');
        }

        $query = [];
        if (null !== $request->factorys) {
            @$query['Factorys'] = $request->factorys;
        }

        if (null !== $request->memo) {
            @$query['Memo'] = $request->memo;
        }

        if (null !== $request->templateShrink) {
            @$query['Template'] = $request->templateShrink;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCardSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCardSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a card SMS template.
     *
     * @remarks
     * - Card SMS is currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation, or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213273d4Xe6UEu#section-81n-72q-ybm).
     * - Saves the card SMS template information, submits it to mobile phone manufacturers for review, and returns the template code.
     * - When you use CreateCardSmsTemplate to create a card SMS template, if the template contains templatetypes or events that are not supported by a manufacturer, the template is not committed to that manufacturer for review. For more information, see [Template types supported by manufacturers](https://help.aliyun.com/document_detail/434611.html).
     * - For more card SMS template examples, see [Card SMS template examples](https://help.aliyun.com/document_detail/435361.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 300 calls per second. If this limit is exceeded, the API invocations are throttled, which may affect your business. Invoke this operation as appropriate.
     *
     * @param request - CreateCardSmsTemplateRequest
     *
     * @returns CreateCardSmsTemplateResponse
     *
     * @param CreateCardSmsTemplateRequest $request
     *
     * @return CreateCardSmsTemplateResponse
     */
    public function createCardSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCardSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Manages operation orders for digital SMS signatures.
     *
     * @remarks
     * Creates, updates, or deletes a signature.
     *
     * @param tmpReq - CreateDigitalSignOrderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDigitalSignOrderResponse
     *
     * @param CreateDigitalSignOrderRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDigitalSignOrderResponse
     */
    public function createDigitalSignOrderWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDigitalSignOrderShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->orderContext) {
            $request->orderContextShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderContext, 'OrderContext', 'json');
        }

        $query = [];
        if (null !== $request->extendMessage) {
            @$query['ExtendMessage'] = $request->extendMessage;
        }

        if (null !== $request->orderContextShrink) {
            @$query['OrderContext'] = $request->orderContextShrink;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationId) {
            @$query['QualificationId'] = $request->qualificationId;
        }

        if (null !== $request->qualificationVersion) {
            @$query['QualificationVersion'] = $request->qualificationVersion;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signId) {
            @$query['SignId'] = $request->signId;
        }

        if (null !== $request->signIndustry) {
            @$query['SignIndustry'] = $request->signIndustry;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->signSource) {
            @$query['SignSource'] = $request->signSource;
        }

        if (null !== $request->submitter) {
            @$query['Submitter'] = $request->submitter;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDigitalSignOrder',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDigitalSignOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Manages operation orders for digital SMS signatures.
     *
     * @remarks
     * Creates, updates, or deletes a signature.
     *
     * @param request - CreateDigitalSignOrderRequest
     *
     * @returns CreateDigitalSignOrderResponse
     *
     * @param CreateDigitalSignOrderRequest $request
     *
     * @return CreateDigitalSignOrderResponse
     */
    public function createDigitalSignOrder($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDigitalSignOrderWithOptions($request, $runtime);
    }

    /**
     * Creates a digital SMS template.
     *
     * @remarks
     * Creates a digital SMS template.
     *
     * @param request - CreateDigitalSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDigitalSmsTemplateResponse
     *
     * @param CreateDigitalSmsTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateDigitalSmsTemplateResponse
     */
    public function createDigitalSmsTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateContents) {
            @$query['TemplateContents'] = $request->templateContents;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDigitalSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDigitalSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a digital SMS template.
     *
     * @remarks
     * Creates a digital SMS template.
     *
     * @param request - CreateDigitalSmsTemplateRequest
     *
     * @returns CreateDigitalSmsTemplateResponse
     *
     * @param CreateDigitalSmsTemplateRequest $request
     *
     * @return CreateDigitalSmsTemplateResponse
     */
    public function createDigitalSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDigitalSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates a 5G messaging asset.
     *
     * @remarks
     * ### Before you begin
     * - You have upgraded a text message signature to a 5G messaging signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have obtained the OSS upload information by calling the [GetOSSInfoForUploadFile](~~GetOSSInfoForUploadFile~~) operation with the BusinessType parameter set to fcMediaSms, and uploaded the file directly to OSS. For more information, see [How to upload files to OSS](https://help.aliyun.com/document_detail/2833114.html).
     * ### Usage notes
     * - After you pass in the OSS key, an asset record is synchronously created and the asset code (assetCode) is returned. The format is ASSET_ followed by a timestamp and a random suffix. The review task is triggered asynchronously.
     * - The maximum size of an image is 20 MB. Supported formats include JPG, JPEG, PNG, BMP, and GIF. The maximum size of an audio file is 20 MB. Supported formats include AMR, MP3, M4A, and AAC. The maximum size of a video file is 20 MB. Supported formats include 3GP, MP4, and WEBM. The maximum size of a thumbnail is 10 KB. Supported formats include JPG, JPEG, PNG, and BMP.
     * - Thumbnails are optional for images, but required for audio and video files.
     * ### Asset validity period and limits
     * - If an asset is not used for more than one month, it expires. Expired assets do not count towards the asset quantity and storage capacity quotas.
     * - Assets under a single signature are subject to the following limits:
     *   - The total number of assets cannot exceed 100.
     *   - The total size of assets cannot exceed 450 MB.
     * ### Error codes
     * If the call fails, the Success parameter returns false and the Code parameter returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter verification failed. The Message parameter returns the specific verification error message.
     * - **SIGN_NOT_FOUND**: The signature does not exist.
     * - **SYSTEM_ERROR**: A system error occurred.
     * ### QPS limit
     * The QPS limit per user for this operation is 50. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - CreateRCSAssetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRCSAssetResponse
     *
     * @param CreateRCSAssetRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateRCSAssetResponse
     */
    public function createRCSAssetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->assetFileOssKey) {
            @$query['AssetFileOssKey'] = $request->assetFileOssKey;
        }

        if (null !== $request->assetFileType) {
            @$query['AssetFileType'] = $request->assetFileType;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->thumbnailFileOssKey) {
            @$query['ThumbnailFileOssKey'] = $request->thumbnailFileOssKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRCSAsset',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRCSAssetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a 5G messaging asset.
     *
     * @remarks
     * ### Before you begin
     * - You have upgraded a text message signature to a 5G messaging signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have obtained the OSS upload information by calling the [GetOSSInfoForUploadFile](~~GetOSSInfoForUploadFile~~) operation with the BusinessType parameter set to fcMediaSms, and uploaded the file directly to OSS. For more information, see [How to upload files to OSS](https://help.aliyun.com/document_detail/2833114.html).
     * ### Usage notes
     * - After you pass in the OSS key, an asset record is synchronously created and the asset code (assetCode) is returned. The format is ASSET_ followed by a timestamp and a random suffix. The review task is triggered asynchronously.
     * - The maximum size of an image is 20 MB. Supported formats include JPG, JPEG, PNG, BMP, and GIF. The maximum size of an audio file is 20 MB. Supported formats include AMR, MP3, M4A, and AAC. The maximum size of a video file is 20 MB. Supported formats include 3GP, MP4, and WEBM. The maximum size of a thumbnail is 10 KB. Supported formats include JPG, JPEG, PNG, and BMP.
     * - Thumbnails are optional for images, but required for audio and video files.
     * ### Asset validity period and limits
     * - If an asset is not used for more than one month, it expires. Expired assets do not count towards the asset quantity and storage capacity quotas.
     * - Assets under a single signature are subject to the following limits:
     *   - The total number of assets cannot exceed 100.
     *   - The total size of assets cannot exceed 450 MB.
     * ### Error codes
     * If the call fails, the Success parameter returns false and the Code parameter returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter verification failed. The Message parameter returns the specific verification error message.
     * - **SIGN_NOT_FOUND**: The signature does not exist.
     * - **SYSTEM_ERROR**: A system error occurred.
     * ### QPS limit
     * The QPS limit per user for this operation is 50. If the limit is exceeded, API calls are throttled, which may affect your services. Call the operation at a reasonable frequency.
     *
     * @param request - CreateRCSAssetRequest
     *
     * @returns CreateRCSAssetResponse
     *
     * @param CreateRCSAssetRequest $request
     *
     * @return CreateRCSAssetResponse
     */
    public function createRCSAsset($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRCSAssetWithOptions($request, $runtime);
    }

    /**
     * Creates an asynchronous task to query the 5G compatibility of terminals.
     *
     * @remarks
     * Calls the CreateRCSMobileCapableTask operation to create a task that queries the 5G compatibility of terminals.
     * ### Usage notes
     * - The maximum QPS for the task submission operation is 5, and up to 100,000 mobile phone numbers can be submitted in a single request.
     * - After submission, you must asynchronously poll the results by calling the QueryRCSMobileCapableTaskResult operation.
     * - The task completes the query within a maximum of 1 hour.
     *
     * @param request - CreateRCSMobileCapableTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRCSMobileCapableTaskResponse
     *
     * @param CreateRCSMobileCapableTaskRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateRCSMobileCapableTaskResponse
     */
    public function createRCSMobileCapableTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->phoneNumbersFile) {
            @$query['PhoneNumbersFile'] = $request->phoneNumbersFile;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRCSMobileCapableTask',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRCSMobileCapableTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an asynchronous task to query the 5G compatibility of terminals.
     *
     * @remarks
     * Calls the CreateRCSMobileCapableTask operation to create a task that queries the 5G compatibility of terminals.
     * ### Usage notes
     * - The maximum QPS for the task submission operation is 5, and up to 100,000 mobile phone numbers can be submitted in a single request.
     * - After submission, you must asynchronously poll the results by calling the QueryRCSMobileCapableTaskResult operation.
     * - The task completes the query within a maximum of 1 hour.
     *
     * @param request - CreateRCSMobileCapableTaskRequest
     *
     * @returns CreateRCSMobileCapableTaskResponse
     *
     * @param CreateRCSMobileCapableTaskRequest $request
     *
     * @return CreateRCSMobileCapableTaskResponse
     */
    public function createRCSMobileCapableTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRCSMobileCapableTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a 5G message template.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * ## Usage notes
     * After a template is created and submitted, it must be reviewed. You can use the template to send messages only after it passes the review. The TemplateCode returned after a successful creation can be used as an input parameter for the [SendRCS](~~SendRCS~~) and [SendRCSReply](~~SendRCSReply~~) operations to send messages. The template variable rules specified in TemplateRule must correspond one-to-one with the variables in the template content.
     * ## QPS limit
     * The QPS limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - CreateRCSTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRCSTemplateResponse
     *
     * @param CreateRCSTemplateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateRCSTemplateResponse
     */
    public function createRCSTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->relatedSignNames) {
            @$query['RelatedSignNames'] = $request->relatedSignNames;
        }

        if (null !== $request->templateContent) {
            @$query['TemplateContent'] = $request->templateContent;
        }

        if (null !== $request->templateFormat) {
            @$query['TemplateFormat'] = $request->templateFormat;
        }

        if (null !== $request->templateMenu) {
            @$query['TemplateMenu'] = $request->templateMenu;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateRule) {
            @$query['TemplateRule'] = $request->templateRule;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRCSTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRCSTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a 5G message template.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * ## Usage notes
     * After a template is created and submitted, it must be reviewed. You can use the template to send messages only after it passes the review. The TemplateCode returned after a successful creation can be used as an input parameter for the [SendRCS](~~SendRCS~~) and [SendRCSReply](~~SendRCSReply~~) operations to send messages. The template variable rules specified in TemplateRule must correspond one-to-one with the variables in the template content.
     * ## QPS limit
     * The QPS limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - CreateRCSTemplateRequest
     *
     * @returns CreateRCSTemplateResponse
     *
     * @param CreateRCSTemplateRequest $request
     *
     * @return CreateRCSTemplateResponse
     */
    public function createRCSTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRCSTemplateWithOptions($request, $runtime);
    }

    /**
     * 创建短链.
     *
     * @param request - CreateSmartShortUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSmartShortUrlResponse
     *
     * @param CreateSmartShortUrlRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateSmartShortUrlResponse
     */
    public function createSmartShortUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumbers) {
            @$query['PhoneNumbers'] = $request->phoneNumbers;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->sourceUrl) {
            @$query['SourceUrl'] = $request->sourceUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSmartShortUrl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSmartShortUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 创建短链.
     *
     * @param request - CreateSmartShortUrlRequest
     *
     * @returns CreateSmartShortUrlResponse
     *
     * @param CreateSmartShortUrlRequest $request
     *
     * @return CreateSmartShortUrlResponse
     */
    public function createSmartShortUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSmartShortUrlWithOptions($request, $runtime);
    }

    /**
     * Creates an APP-ICP filing entity. Scenarios: ICP filing information must be uploaded when the signature source is APP. The signature source online APP is no longer supported.
     *
     * @remarks
     * <notice>The signature source **Released APP** is no longer supported.</notice>
     * If you select Released APP as the signature source, you must upload an ICP filing screenshot.
     *
     * @param request - CreateSmsAppIcpRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSmsAppIcpRecordResponse
     *
     * @param CreateSmsAppIcpRecordRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateSmsAppIcpRecordResponse
     */
    public function createSmsAppIcpRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appApprovalDate) {
            @$query['AppApprovalDate'] = $request->appApprovalDate;
        }

        if (null !== $request->appIcpLicenseNumber) {
            @$query['AppIcpLicenseNumber'] = $request->appIcpLicenseNumber;
        }

        if (null !== $request->appIcpRecordPic) {
            @$query['AppIcpRecordPic'] = $request->appIcpRecordPic;
        }

        if (null !== $request->appPrincipalUnitName) {
            @$query['AppPrincipalUnitName'] = $request->appPrincipalUnitName;
        }

        if (null !== $request->appRuntimePic) {
            @$query['AppRuntimePic'] = $request->appRuntimePic;
        }

        if (null !== $request->appServiceName) {
            @$query['AppServiceName'] = $request->appServiceName;
        }

        if (null !== $request->appStoreDownloadPic) {
            @$query['AppStoreDownloadPic'] = $request->appStoreDownloadPic;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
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
            'action' => 'CreateSmsAppIcpRecord',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSmsAppIcpRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an APP-ICP filing entity. Scenarios: ICP filing information must be uploaded when the signature source is APP. The signature source online APP is no longer supported.
     *
     * @remarks
     * <notice>The signature source **Released APP** is no longer supported.</notice>
     * If you select Released APP as the signature source, you must upload an ICP filing screenshot.
     *
     * @param request - CreateSmsAppIcpRecordRequest
     *
     * @returns CreateSmsAppIcpRecordResponse
     *
     * @param CreateSmsAppIcpRecordRequest $request
     *
     * @return CreateSmsAppIcpRecordResponse
     */
    public function createSmsAppIcpRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSmsAppIcpRecordWithOptions($request, $runtime);
    }

    /**
     * Creates an authorization letter. If the qualification is applied for third-party use or the signature involves third-party rights, you must obtain third-party authorization and create an authorization letter before submitting the application.
     *
     * @remarks
     * - Before you begin, read the [Authorization letter specifications](https://help.aliyun.com/document_detail/56741.html), download the [authorization letter template](https://help-static-aliyun-doc.aliyuncs.com/file-manage-files/zh-CN/20250414/bvpcmo/%E6%8E%88%E6%9D%83%E5%A7%94%E6%89%98%E4%B9%A6%E6%A8%A1%E7%89%88.doc), fill in the template according to the specifications, stamp it, and upload it.
     * - The authorization letter you create can be used when you apply for SMS qualifications or SMS signatures. If your qualification or signature involves third-party use, you must create and submit an authorization letter.
     * - After creating an authorization letter, you can call [QuerySmsAuthorizationLetter](~~QuerySmsAuthorizationLetter~~) to query the details of the created authorization letter. Authorization letter information created through the API is synchronized to the Short Message Service console.
     *
     * @param tmpReq - CreateSmsAuthorizationLetterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSmsAuthorizationLetterResponse
     *
     * @param CreateSmsAuthorizationLetterRequest $tmpReq
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateSmsAuthorizationLetterResponse
     */
    public function createSmsAuthorizationLetterWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateSmsAuthorizationLetterShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->signList) {
            $request->signListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->signList, 'SignList', 'json');
        }

        $query = [];
        if (null !== $request->authorization) {
            @$query['Authorization'] = $request->authorization;
        }

        if (null !== $request->authorizationLetterExpDate) {
            @$query['AuthorizationLetterExpDate'] = $request->authorizationLetterExpDate;
        }

        if (null !== $request->authorizationLetterName) {
            @$query['AuthorizationLetterName'] = $request->authorizationLetterName;
        }

        if (null !== $request->authorizationLetterPic) {
            @$query['AuthorizationLetterPic'] = $request->authorizationLetterPic;
        }

        if (null !== $request->organizationCode) {
            @$query['OrganizationCode'] = $request->organizationCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->proxyAuthorization) {
            @$query['ProxyAuthorization'] = $request->proxyAuthorization;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signListShrink) {
            @$query['SignList'] = $request->signListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSmsAuthorizationLetter',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSmsAuthorizationLetterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an authorization letter. If the qualification is applied for third-party use or the signature involves third-party rights, you must obtain third-party authorization and create an authorization letter before submitting the application.
     *
     * @remarks
     * - Before you begin, read the [Authorization letter specifications](https://help.aliyun.com/document_detail/56741.html), download the [authorization letter template](https://help-static-aliyun-doc.aliyuncs.com/file-manage-files/zh-CN/20250414/bvpcmo/%E6%8E%88%E6%9D%83%E5%A7%94%E6%89%98%E4%B9%A6%E6%A8%A1%E7%89%88.doc), fill in the template according to the specifications, stamp it, and upload it.
     * - The authorization letter you create can be used when you apply for SMS qualifications or SMS signatures. If your qualification or signature involves third-party use, you must create and submit an authorization letter.
     * - After creating an authorization letter, you can call [QuerySmsAuthorizationLetter](~~QuerySmsAuthorizationLetter~~) to query the details of the created authorization letter. Authorization letter information created through the API is synchronized to the Short Message Service console.
     *
     * @param request - CreateSmsAuthorizationLetterRequest
     *
     * @returns CreateSmsAuthorizationLetterResponse
     *
     * @param CreateSmsAuthorizationLetterRequest $request
     *
     * @return CreateSmsAuthorizationLetterResponse
     */
    public function createSmsAuthorizationLetter($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSmsAuthorizationLetterWithOptions($request, $runtime);
    }

    /**
     * Creates a text message signature. A text message signature identifies the sender of a text message. Before you send text messages, you must apply for a signature and a template. The system adds the approved signature to the beginning of the message content and sends it to the recipient along with the content.
     *
     * @remarks
     * - For details about the changes between the new and original API operations, see [Announcement on updating the signature and template API operations of Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Users who verify your identity - Individual account can apply for one formal signature per natural day under the same Alibaba Cloud account. Users who verify your identity - Enterprise account currently have no limits. For details about the differences in benefits between individual and enterprise users, see [Usage notes](https://help.aliyun.com/document_detail/55324.html).
     * - Read the [Signature specifications](https://help.aliyun.com/document_detail/108076.html) to understand the specific review specifications for text message signatures.
     * - Signature information applied through the API operation undergoes synchronization in the Short Message Service console. For console Related operations, see [Text message signatures](https://help.aliyun.com/document_detail/108073.html).
     * - After committing a signature application, you can call the [GetSmsSign](https://help.aliyun.com/document_detail/2807429.html) API operation to query the review status and details of the signature. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) to obtain the review status messages of the signature through [SignSmsReport](https://help.aliyun.com/document_detail/120998.html).
     *
     * @param tmpReq - CreateSmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSmsSignResponse
     *
     * @param CreateSmsSignRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return CreateSmsSignResponse
     */
    public function createSmsSignWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateSmsSignShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->moreData) {
            $request->moreDataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->moreData, 'MoreData', 'json');
        }

        $query = [];
        if (null !== $request->appIcpRecordId) {
            @$query['AppIcpRecordId'] = $request->appIcpRecordId;
        }

        if (null !== $request->applySceneContent) {
            @$query['ApplySceneContent'] = $request->applySceneContent;
        }

        if (null !== $request->authorizationLetterId) {
            @$query['AuthorizationLetterId'] = $request->authorizationLetterId;
        }

        if (null !== $request->moreDataShrink) {
            @$query['MoreData'] = $request->moreDataShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationId) {
            @$query['QualificationId'] = $request->qualificationId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->signSource) {
            @$query['SignSource'] = $request->signSource;
        }

        if (null !== $request->signType) {
            @$query['SignType'] = $request->signType;
        }

        if (null !== $request->thirdParty) {
            @$query['ThirdParty'] = $request->thirdParty;
        }

        if (null !== $request->trademarkId) {
            @$query['TrademarkId'] = $request->trademarkId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a text message signature. A text message signature identifies the sender of a text message. Before you send text messages, you must apply for a signature and a template. The system adds the approved signature to the beginning of the message content and sends it to the recipient along with the content.
     *
     * @remarks
     * - For details about the changes between the new and original API operations, see [Announcement on updating the signature and template API operations of Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Users who verify your identity - Individual account can apply for one formal signature per natural day under the same Alibaba Cloud account. Users who verify your identity - Enterprise account currently have no limits. For details about the differences in benefits between individual and enterprise users, see [Usage notes](https://help.aliyun.com/document_detail/55324.html).
     * - Read the [Signature specifications](https://help.aliyun.com/document_detail/108076.html) to understand the specific review specifications for text message signatures.
     * - Signature information applied through the API operation undergoes synchronization in the Short Message Service console. For console Related operations, see [Text message signatures](https://help.aliyun.com/document_detail/108073.html).
     * - After committing a signature application, you can call the [GetSmsSign](https://help.aliyun.com/document_detail/2807429.html) API operation to query the review status and details of the signature. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) to obtain the review status messages of the signature through [SignSmsReport](https://help.aliyun.com/document_detail/120998.html).
     *
     * @param request - CreateSmsSignRequest
     *
     * @returns CreateSmsSignResponse
     *
     * @param CreateSmsSignRequest $request
     *
     * @return CreateSmsSignResponse
     */
    public function createSmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSmsSignWithOptions($request, $runtime);
    }

    /**
     * An SMS template defines the content that recipients receive, including variables and template body. You can apply for verification code, notification, or promotional SMS templates based on your business needs. SMS messages can be sent only after the template is approved.
     *
     * @remarks
     * - For details about the changes between the new and original operations, see [Announcement on updating signature and template operations for Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - When applying for SMS templates through the API, allow at least 30 seconds between consecutive requests.
     * - Templates applied through the API are synchronized to the Short Message Service console in synchronization. For console-based operations on templates, see [SMS templates](https://help.aliyun.com/document_detail/108085.html). For related operations on templates in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * - After you submit a template application, you can call the [GetSmsTemplate](https://help.aliyun.com/document_detail/2807433.html) operation to query the template review status and details. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) and use [TemplateSmsReport](https://help.aliyun.com/document_detail/120999.html) to obtain the template review status.
     * - China mainland SMS templates and international/Hong Kong (China), Macao (China), and Taiwan (China) SMS templates are not interchangeable. Apply for templates based on your business scenarios.
     * - Only users that have completed verify your identity - Enterprise account can apply for promotional SMS and international/Hong Kong (China), Macao (China), and Taiwan (China) messages. For differences between individual and enterprise user privileges, see [Usage notes](https://help.aliyun.com/document_detail/55324.html).
     *
     * @param tmpReq - CreateSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSmsTemplateResponse
     *
     * @param CreateSmsTemplateRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSmsTemplateResponse
     */
    public function createSmsTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateSmsTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->moreData) {
            $request->moreDataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->moreData, 'MoreData', 'json');
        }

        $query = [];
        if (null !== $request->applySceneContent) {
            @$query['ApplySceneContent'] = $request->applySceneContent;
        }

        if (null !== $request->intlType) {
            @$query['IntlType'] = $request->intlType;
        }

        if (null !== $request->moreDataShrink) {
            @$query['MoreData'] = $request->moreDataShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->relatedSignName) {
            @$query['RelatedSignName'] = $request->relatedSignName;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->saleSkuCode) {
            @$query['SaleSkuCode'] = $request->saleSkuCode;
        }

        if (null !== $request->templateContent) {
            @$query['TemplateContent'] = $request->templateContent;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateRule) {
            @$query['TemplateRule'] = $request->templateRule;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        if (null !== $request->trafficDriving) {
            @$query['TrafficDriving'] = $request->trafficDriving;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * An SMS template defines the content that recipients receive, including variables and template body. You can apply for verification code, notification, or promotional SMS templates based on your business needs. SMS messages can be sent only after the template is approved.
     *
     * @remarks
     * - For details about the changes between the new and original operations, see [Announcement on updating signature and template operations for Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - When applying for SMS templates through the API, allow at least 30 seconds between consecutive requests.
     * - Templates applied through the API are synchronized to the Short Message Service console in synchronization. For console-based operations on templates, see [SMS templates](https://help.aliyun.com/document_detail/108085.html). For related operations on templates in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * - After you submit a template application, you can call the [GetSmsTemplate](https://help.aliyun.com/document_detail/2807433.html) operation to query the template review status and details. You can also [configure receipt messages](https://help.aliyun.com/document_detail/101508.html) and use [TemplateSmsReport](https://help.aliyun.com/document_detail/120999.html) to obtain the template review status.
     * - China mainland SMS templates and international/Hong Kong (China), Macao (China), and Taiwan (China) SMS templates are not interchangeable. Apply for templates based on your business scenarios.
     * - Only users that have completed verify your identity - Enterprise account can apply for promotional SMS and international/Hong Kong (China), Macao (China), and Taiwan (China) messages. For differences between individual and enterprise user privileges, see [Usage notes](https://help.aliyun.com/document_detail/55324.html).
     *
     * @param request - CreateSmsTemplateRequest
     *
     * @returns CreateSmsTemplateResponse
     *
     * @param CreateSmsTemplateRequest $request
     *
     * @return CreateSmsTemplateResponse
     */
    public function createSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates a trademark entity. Scenarios: Upload trademark information when the signature source is set to trademark.
     *
     * @remarks
     * The trademark must be searchable on the China Trademark Office website of the National Intellectual Property Administration, and the trademark owner must match the enterprise name.
     *
     * @param request - CreateSmsTrademarkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSmsTrademarkResponse
     *
     * @param CreateSmsTrademarkRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateSmsTrademarkResponse
     */
    public function createSmsTrademarkWithOptions($request, $runtime)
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

        if (null !== $request->trademarkApplicantName) {
            @$query['TrademarkApplicantName'] = $request->trademarkApplicantName;
        }

        if (null !== $request->trademarkEffExpDate) {
            @$query['TrademarkEffExpDate'] = $request->trademarkEffExpDate;
        }

        if (null !== $request->trademarkName) {
            @$query['TrademarkName'] = $request->trademarkName;
        }

        if (null !== $request->trademarkPic) {
            @$query['TrademarkPic'] = $request->trademarkPic;
        }

        if (null !== $request->trademarkRegistrationNumber) {
            @$query['TrademarkRegistrationNumber'] = $request->trademarkRegistrationNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSmsTrademark',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSmsTrademarkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a trademark entity. Scenarios: Upload trademark information when the signature source is set to trademark.
     *
     * @remarks
     * The trademark must be searchable on the China Trademark Office website of the National Intellectual Property Administration, and the trademark owner must match the enterprise name.
     *
     * @param request - CreateSmsTrademarkRequest
     *
     * @returns CreateSmsTrademarkResponse
     *
     * @param CreateSmsTrademarkRequest $request
     *
     * @return CreateSmsTrademarkResponse
     */
    public function createSmsTrademark($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSmsTrademarkWithOptions($request, $runtime);
    }

    /**
     * 删除验证码签名.
     *
     * @param request - DeleteExtCodeSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExtCodeSignResponse
     *
     * @param DeleteExtCodeSignRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteExtCodeSignResponse
     */
    public function deleteExtCodeSignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extCode) {
            @$query['ExtCode'] = $request->extCode;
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteExtCodeSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteExtCodeSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除验证码签名.
     *
     * @param request - DeleteExtCodeSignRequest
     *
     * @returns DeleteExtCodeSignResponse
     *
     * @param DeleteExtCodeSignRequest $request
     *
     * @return DeleteExtCodeSignResponse
     */
    public function deleteExtCodeSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteExtCodeSignWithOptions($request, $runtime);
    }

    /**
     * Deletes a 5G message asset.
     *
     * @remarks
     * ### Before you begin
     * You have uploaded a 5G message asset by calling the [CreateRCSAsset](~~CreateRCSAsset~~) operation.
     * ### Usage notes
     * - Synchronously marks the asset as deleted and asynchronously triggers the vendor to clean up files.
     * - Deleted assets cannot be recovered. If you attempt to delete an already deleted asset, an error is returned.
     * ### Error codes
     * If the call fails, Success returns false and Code returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter verification failed. The specific error message is returned in Message.
     * - **ASSET_NOT_FOUND**: The asset does not exist.
     * - **ASSET_ALREADY_DELETED**: The asset is already deleted.
     * - **SYSTEM_ERROR**: A system error occurred.
     * ### QPS limit
     * The queries per second (QPS) limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls within the limit.
     *
     * @param request - DeleteRCSAssetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRCSAssetResponse
     *
     * @param DeleteRCSAssetRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteRCSAssetResponse
     */
    public function deleteRCSAssetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->assetCode) {
            @$query['AssetCode'] = $request->assetCode;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRCSAsset',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRCSAssetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a 5G message asset.
     *
     * @remarks
     * ### Before you begin
     * You have uploaded a 5G message asset by calling the [CreateRCSAsset](~~CreateRCSAsset~~) operation.
     * ### Usage notes
     * - Synchronously marks the asset as deleted and asynchronously triggers the vendor to clean up files.
     * - Deleted assets cannot be recovered. If you attempt to delete an already deleted asset, an error is returned.
     * ### Error codes
     * If the call fails, Success returns false and Code returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter verification failed. The specific error message is returned in Message.
     * - **ASSET_NOT_FOUND**: The asset does not exist.
     * - **ASSET_ALREADY_DELETED**: The asset is already deleted.
     * - **SYSTEM_ERROR**: A system error occurred.
     * ### QPS limit
     * The queries per second (QPS) limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls within the limit.
     *
     * @param request - DeleteRCSAssetRequest
     *
     * @returns DeleteRCSAssetResponse
     *
     * @param DeleteRCSAssetRequest $request
     *
     * @return DeleteRCSAssetResponse
     */
    public function deleteRCSAsset($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRCSAssetWithOptions($request, $runtime);
    }

    /**
     * Deletes a short URL. After deletion, the short URL becomes unusable and cannot be restored to the original URL.
     *
     * @remarks
     * >Notice: Short Message Service (SMS) does not currently support this operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 100 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - DeleteShortUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteShortUrlResponse
     *
     * @param DeleteShortUrlRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteShortUrlResponse
     */
    public function deleteShortUrlWithOptions($request, $runtime)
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

        $body = [];
        if (null !== $request->sourceUrl) {
            @$body['SourceUrl'] = $request->sourceUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteShortUrl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteShortUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a short URL. After deletion, the short URL becomes unusable and cannot be restored to the original URL.
     *
     * @remarks
     * >Notice: Short Message Service (SMS) does not currently support this operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 100 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - DeleteShortUrlRequest
     *
     * @returns DeleteShortUrlResponse
     *
     * @param DeleteShortUrlRequest $request
     *
     * @return DeleteShortUrlResponse
     */
    public function deleteShortUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteShortUrlWithOptions($request, $runtime);
    }

    /**
     * Deletes an SMS qualification that is no longer needed.
     *
     * @remarks
     * >Warning: A deleted qualification cannot be recovered and cannot be selected when you apply for signatures later. Proceed with caution.
     * - Qualifications under review cannot be modified or deleted. You can withdraw the application on the Short Message Service [console](https://dysms.console.aliyun.com/domestic/text/qualification) before performing the operation.
     * - An approved qualification that is already bound to a signature cannot be deleted.
     * - A rejected qualification can be resubmitted for review after you [update the qualification information](~~UpdateSmsQualification~~).
     *
     * @param request - DeleteSmsQualificationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSmsQualificationResponse
     *
     * @param DeleteSmsQualificationRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteSmsQualificationResponse
     */
    public function deleteSmsQualificationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationGroupId) {
            @$query['QualificationGroupId'] = $request->qualificationGroupId;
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
            'action' => 'DeleteSmsQualification',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSmsQualificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an SMS qualification that is no longer needed.
     *
     * @remarks
     * >Warning: A deleted qualification cannot be recovered and cannot be selected when you apply for signatures later. Proceed with caution.
     * - Qualifications under review cannot be modified or deleted. You can withdraw the application on the Short Message Service [console](https://dysms.console.aliyun.com/domestic/text/qualification) before performing the operation.
     * - An approved qualification that is already bound to a signature cannot be deleted.
     * - A rejected qualification can be resubmitted for review after you [update the qualification information](~~UpdateSmsQualification~~).
     *
     * @param request - DeleteSmsQualificationRequest
     *
     * @returns DeleteSmsQualificationResponse
     *
     * @param DeleteSmsQualificationRequest $request
     *
     * @return DeleteSmsQualificationResponse
     */
    public function deleteSmsQualification($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSmsQualificationWithOptions($request, $runtime);
    }

    /**
     * Deletes an SMS signature that is no longer needed.
     *
     * @remarks
     * - You can delete signatures that have been withdrawn, failed the review, or passed the review. Signatures that are under review cannot be deleted.
     * - Deleted SMS signatures cannot be recovered, and the deleted signature can no longer be used to send messages. Proceed with caution.
     * - Signature deletions performed through this API are subject to synchronization with the China Short Message Service console. For related operations on templates in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     *
     * @param request - DeleteSmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSmsSignResponse
     *
     * @param DeleteSmsSignRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteSmsSignResponse
     */
    public function deleteSmsSignWithOptions($request, $runtime)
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an SMS signature that is no longer needed.
     *
     * @remarks
     * - You can delete signatures that have been withdrawn, failed the review, or passed the review. Signatures that are under review cannot be deleted.
     * - Deleted SMS signatures cannot be recovered, and the deleted signature can no longer be used to send messages. Proceed with caution.
     * - Signature deletions performed through this API are subject to synchronization with the China Short Message Service console. For related operations on templates in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     *
     * @param request - DeleteSmsSignRequest
     *
     * @returns DeleteSmsSignResponse
     *
     * @param DeleteSmsSignRequest $request
     *
     * @return DeleteSmsSignResponse
     */
    public function deleteSmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSmsSignWithOptions($request, $runtime);
    }

    /**
     * Deletes an SMS template that is no longer needed.
     *
     * @remarks
     * - You can delete templates that are withdrawn, rejected, or approved. Templates that are under review cannot be deleted.
     * - Deleted SMS templates cannot be recovered, and the deleted template can no longer be used to send messages. Proceed with caution.
     * - Deleting a template through this API operation is synchronized to the Short Message Service (SMS) console. For information about template-related operations in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * ### QPS limit
     * The single-user QPS limit for this API is 1,000 calls per second. If this limit is exceeded, throttling is triggered, which may affect your business. Call this operation as appropriate.
     *
     * @param request - DeleteSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSmsTemplateResponse
     *
     * @param DeleteSmsTemplateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteSmsTemplateResponse
     */
    public function deleteSmsTemplateWithOptions($request, $runtime)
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

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an SMS template that is no longer needed.
     *
     * @remarks
     * - You can delete templates that are withdrawn, rejected, or approved. Templates that are under review cannot be deleted.
     * - Deleted SMS templates cannot be recovered, and the deleted template can no longer be used to send messages. Proceed with caution.
     * - Deleting a template through this API operation is synchronized to the Short Message Service (SMS) console. For information about template-related operations in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * ### QPS limit
     * The single-user QPS limit for this API is 1,000 calls per second. If this limit is exceeded, throttling is triggered, which may affect your business. Call this operation as appropriate.
     *
     * @param request - DeleteSmsTemplateRequest
     *
     * @returns DeleteSmsTemplateResponse
     *
     * @param DeleteSmsTemplateRequest $request
     *
     * @return DeleteSmsTemplateResponse
     */
    public function deleteSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Dissociates signatures from a template. After the dissociation, the SMS service specifications associated with the signatures no longer apply when the template is used to send messages.
     *
     * @param request - DeleteTemplateSignRelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTemplateSignRelResponse
     *
     * @param DeleteTemplateSignRelRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteTemplateSignRelResponse
     */
    public function deleteTemplateSignRelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->signNames) {
            @$query['SignNames'] = $request->signNames;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteTemplateSignRel',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTemplateSignRelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates signatures from a template. After the dissociation, the SMS service specifications associated with the signatures no longer apply when the template is used to send messages.
     *
     * @param request - DeleteTemplateSignRelRequest
     *
     * @returns DeleteTemplateSignRelResponse
     *
     * @param DeleteTemplateSignRelRequest $request
     *
     * @return DeleteTemplateSignRelResponse
     */
    public function deleteTemplateSignRel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTemplateSignRelWithOptions($request, $runtime);
    }

    /**
     * Queries the sending records and sending status of card SMS messages for a single phone number.
     *
     * @param request - GetCardSmsDetailsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCardSmsDetailsResponse
     *
     * @param GetCardSmsDetailsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetCardSmsDetailsResponse
     */
    public function getCardSmsDetailsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizCardId) {
            @$query['BizCardId'] = $request->bizCardId;
        }

        if (null !== $request->bizDigitId) {
            @$query['BizDigitId'] = $request->bizDigitId;
        }

        if (null !== $request->bizSmsId) {
            @$query['BizSmsId'] = $request->bizSmsId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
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

        if (null !== $request->sendDate) {
            @$query['SendDate'] = $request->sendDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCardSmsDetails',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCardSmsDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the sending records and sending status of card SMS messages for a single phone number.
     *
     * @param request - GetCardSmsDetailsRequest
     *
     * @returns GetCardSmsDetailsResponse
     *
     * @param GetCardSmsDetailsRequest $request
     *
     * @return GetCardSmsDetailsResponse
     */
    public function getCardSmsDetails($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCardSmsDetailsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the short link for a card message.
     *
     * @remarks
     * - Card messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213273d4Xe6UEu#section-81n-72q-ybm).
     * ### QPS limits
     * - The QPS limit for a single user calling this API operation is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - GetCardSmsLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCardSmsLinkResponse
     *
     * @param GetCardSmsLinkRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetCardSmsLinkResponse
     */
    public function getCardSmsLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cardCodeType) {
            @$query['CardCodeType'] = $request->cardCodeType;
        }

        if (null !== $request->cardLinkType) {
            @$query['CardLinkType'] = $request->cardLinkType;
        }

        if (null !== $request->cardTemplateCode) {
            @$query['CardTemplateCode'] = $request->cardTemplateCode;
        }

        if (null !== $request->cardTemplateParamJson) {
            @$query['CardTemplateParamJson'] = $request->cardTemplateParamJson;
        }

        if (null !== $request->customShortCodeJson) {
            @$query['CustomShortCodeJson'] = $request->customShortCodeJson;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->phoneNumberJson) {
            @$query['PhoneNumberJson'] = $request->phoneNumberJson;
        }

        if (null !== $request->signNameJson) {
            @$query['SignNameJson'] = $request->signNameJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCardSmsLink',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCardSmsLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the short link for a card message.
     *
     * @remarks
     * - Card messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213273d4Xe6UEu#section-81n-72q-ybm).
     * ### QPS limits
     * - The QPS limit for a single user calling this API operation is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - GetCardSmsLinkRequest
     *
     * @returns GetCardSmsLinkResponse
     *
     * @param GetCardSmsLinkRequest $request
     *
     * @return GetCardSmsLinkResponse
     */
    public function getCardSmsLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCardSmsLinkWithOptions($request, $runtime);
    }

    /**
     * Converts images and videos uploaded by users to the card message OSS storage into resource data for unified management, and returns resource IDs that users can manage on their own.
     *
     * @remarks
     * ### QPS limit
     * The single-user QPS limit for this operation is 300 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetMediaResourceIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMediaResourceIdResponse
     *
     * @param GetMediaResourceIdRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetMediaResourceIdResponse
     */
    public function getMediaResourceIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extendInfo) {
            @$query['ExtendInfo'] = $request->extendInfo;
        }

        if (null !== $request->fileSize) {
            @$query['FileSize'] = $request->fileSize;
        }

        if (null !== $request->memo) {
            @$query['Memo'] = $request->memo;
        }

        if (null !== $request->ossKey) {
            @$query['OssKey'] = $request->ossKey;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMediaResourceId',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMediaResourceIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts images and videos uploaded by users to the card message OSS storage into resource data for unified management, and returns resource IDs that users can manage on their own.
     *
     * @remarks
     * ### QPS limit
     * The single-user QPS limit for this operation is 300 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetMediaResourceIdRequest
     *
     * @returns GetMediaResourceIdResponse
     *
     * @param GetMediaResourceIdRequest $request
     *
     * @return GetMediaResourceIdResponse
     */
    public function getMediaResourceId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMediaResourceIdWithOptions($request, $runtime);
    }

    /**
     * Retrieves the Object Storage Service (OSS) resource configuration information for card text messages. This configuration information is used for subsequent OSS file upload operations.
     *
     * @remarks
     * - Before you invoke API operations related to card text messages, you must activate the card text message feature. Currently, the card text message feature is in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html).
     * - Media assets such as images and videos used in card text message templates can be uploaded to the OSS file system for storage. For file upload operations, refer to [OSS file upload](https://help.aliyun.com/document_detail/437303.html).
     * ### QPS limits
     * The queries per second (QPS) limit for a single user invoking this API operation is 300. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke the API operation at a reasonable frequency.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOSSInfoForCardTemplateResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return GetOSSInfoForCardTemplateResponse
     */
    public function getOSSInfoForCardTemplateWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetOSSInfoForCardTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOSSInfoForCardTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Object Storage Service (OSS) resource configuration information for card text messages. This configuration information is used for subsequent OSS file upload operations.
     *
     * @remarks
     * - Before you invoke API operations related to card text messages, you must activate the card text message feature. Currently, the card text message feature is in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html).
     * - Media assets such as images and videos used in card text message templates can be uploaded to the OSS file system for storage. For file upload operations, refer to [OSS file upload](https://help.aliyun.com/document_detail/437303.html).
     * ### QPS limits
     * The queries per second (QPS) limit for a single user invoking this API operation is 300. If the limit is exceeded, API invocations are throttled, which may affect your services. Invoke the API operation at a reasonable frequency.
     *
     * @returns GetOSSInfoForCardTemplateResponse
     *
     * @return GetOSSInfoForCardTemplateResponse
     */
    public function getOSSInfoForCardTemplate()
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOSSInfoForCardTemplateWithOptions($runtime);
    }

    /**
     * Retrieves the OSS resource configuration information that is used for subsequent OSS file upload operations.
     *
     * @remarks
     * - When you create a signature or template, you can upload materials such as login page screenshots with links, backend page screenshots, software copyright certificates, and supplementary agreements. These materials help reviewers understand your business details. If you have multiple materials, you can combine them into a single file. Supported formats include png, jpg, jpeg, doc, docx, and pdf.
     * - Additional materials required for creating a signature or template can be uploaded to the OSS file system for storage. For file upload operations, see [Upload files to OSS](https://help.aliyun.com/document_detail/2833114.html).
     *
     * @param request - GetOSSInfoForUploadFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOSSInfoForUploadFileResponse
     *
     * @param GetOSSInfoForUploadFileRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetOSSInfoForUploadFileResponse
     */
    public function getOSSInfoForUploadFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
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
            'action' => 'GetOSSInfoForUploadFile',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOSSInfoForUploadFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the OSS resource configuration information that is used for subsequent OSS file upload operations.
     *
     * @remarks
     * - When you create a signature or template, you can upload materials such as login page screenshots with links, backend page screenshots, software copyright certificates, and supplementary agreements. These materials help reviewers understand your business details. If you have multiple materials, you can combine them into a single file. Supported formats include png, jpg, jpeg, doc, docx, and pdf.
     * - Additional materials required for creating a signature or template can be uploaded to the OSS file system for storage. For file upload operations, see [Upload files to OSS](https://help.aliyun.com/document_detail/2833114.html).
     *
     * @param request - GetOSSInfoForUploadFileRequest
     *
     * @returns GetOSSInfoForUploadFileResponse
     *
     * @param GetOSSInfoForUploadFileRequest $request
     *
     * @return GetOSSInfoForUploadFileResponse
     */
    public function getOSSInfoForUploadFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOSSInfoForUploadFileWithOptions($request, $runtime);
    }

    /**
     * Obtains the OSS resource configuration information for qualification materials. This configuration information will be used for subsequent uploads of qualification files such as authorization letters and enterprise certificates.
     *
     * @remarks
     * - When you apply for a qualification or signature, if the purpose is for other use or involves a third party, you must provide an [authorization letter](https://help.aliyun.com/document_detail/56741.html).
     * - After you use this API to obtain the OSS resource configuration information, upload the related qualification materials through OSS. For more information, see [Upload files through OSS](https://help.aliyun.com/document_detail/2833114.html).
     * - The names of files to be uploaded cannot contain Chinese characters or special symbols.
     *
     * @param request - GetQualificationOssInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQualificationOssInfoResponse
     *
     * @param GetQualificationOssInfoRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetQualificationOssInfoResponse
     */
    public function getQualificationOssInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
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
            'action' => 'GetQualificationOssInfo',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetQualificationOssInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the OSS resource configuration information for qualification materials. This configuration information will be used for subsequent uploads of qualification files such as authorization letters and enterprise certificates.
     *
     * @remarks
     * - When you apply for a qualification or signature, if the purpose is for other use or involves a third party, you must provide an [authorization letter](https://help.aliyun.com/document_detail/56741.html).
     * - After you use this API to obtain the OSS resource configuration information, upload the related qualification materials through OSS. For more information, see [Upload files through OSS](https://help.aliyun.com/document_detail/2833114.html).
     * - The names of files to be uploaded cannot contain Chinese characters or special symbols.
     *
     * @param request - GetQualificationOssInfoRequest
     *
     * @returns GetQualificationOssInfoResponse
     *
     * @param GetQualificationOssInfoRequest $request
     *
     * @return GetQualificationOssInfoResponse
     */
    public function getQualificationOssInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getQualificationOssInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a 5G message signature.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * ## Operation description
     * Queries the complete information of a signature by signature name, including Chatbot information, service information, registration results, and listing results.
     * ## Rate limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - GetRCSSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRCSSignatureResponse
     *
     * @param GetRCSSignatureRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetRCSSignatureResponse
     */
    public function getRCSSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRCSSignature',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetRCSSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a 5G message signature.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * ## Operation description
     * Queries the complete information of a signature by signature name, including Chatbot information, service information, registration results, and listing results.
     * ## Rate limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - GetRCSSignatureRequest
     *
     * @returns GetRCSSignatureResponse
     *
     * @param GetRCSSignatureRequest $request
     *
     * @return GetRCSSignatureResponse
     */
    public function getRCSSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getRCSSignatureWithOptions($request, $runtime);
    }

    /**
     * Retrieves the OSS information for OCR.
     *
     * @param request - GetSmsOcrOssInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSmsOcrOssInfoResponse
     *
     * @param GetSmsOcrOssInfoRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetSmsOcrOssInfoResponse
     */
    public function getSmsOcrOssInfoWithOptions($request, $runtime)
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

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSmsOcrOssInfo',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSmsOcrOssInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the OSS information for OCR.
     *
     * @param request - GetSmsOcrOssInfoRequest
     *
     * @returns GetSmsOcrOssInfoResponse
     *
     * @param GetSmsOcrOssInfoRequest $request
     *
     * @return GetSmsOcrOssInfoResponse
     */
    public function getSmsOcrOssInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSmsOcrOssInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the review details of a text message signature after the application is submitted.
     *
     * @remarks
     * - You can query only the information of signatures that are **created for the first time** or **most recently approved**.
     * - For more information about the changes to the new and original API operations, see [Announcement on updating the signature and template API operations of Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Review duration: In most cases, Alibaba Cloud completes the review within 2 hours after a signature is submitted. Review working hours are 09:00 to 19:00 from Monday to Sunday. The review time is extended for statutory holidays.
     * - If a signature fails the review, the reason for the failure is returned. Refer to [Suggestions for handling text message review failures](https://help.aliyun.com/document_detail/65990.html), call the [UpdateSmsSign](https://help.aliyun.com/document_detail/2807428.html) operation, or modify the unapproved text message signature on the [Signature Management](https://dysms.console.aliyun.com/domestic/text/sign) page.
     * - You can call the [QuerySmsSignList](~~QuerySmsSignList~~) operation to query all signatures under your account, including the signature review status, signature type, and signature name.
     * - The queries per second (QPS) limit for a single user on this operation is 150. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable frequency.
     *
     * @param request - GetSmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSmsSignResponse
     *
     * @param GetSmsSignRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetSmsSignResponse
     */
    public function getSmsSignWithOptions($request, $runtime)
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the review details of a text message signature after the application is submitted.
     *
     * @remarks
     * - You can query only the information of signatures that are **created for the first time** or **most recently approved**.
     * - For more information about the changes to the new and original API operations, see [Announcement on updating the signature and template API operations of Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Review duration: In most cases, Alibaba Cloud completes the review within 2 hours after a signature is submitted. Review working hours are 09:00 to 19:00 from Monday to Sunday. The review time is extended for statutory holidays.
     * - If a signature fails the review, the reason for the failure is returned. Refer to [Suggestions for handling text message review failures](https://help.aliyun.com/document_detail/65990.html), call the [UpdateSmsSign](https://help.aliyun.com/document_detail/2807428.html) operation, or modify the unapproved text message signature on the [Signature Management](https://dysms.console.aliyun.com/domestic/text/sign) page.
     * - You can call the [QuerySmsSignList](~~QuerySmsSignList~~) operation to query all signatures under your account, including the signature review status, signature type, and signature name.
     * - The queries per second (QPS) limit for a single user on this operation is 150. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable frequency.
     *
     * @param request - GetSmsSignRequest
     *
     * @returns GetSmsSignResponse
     *
     * @param GetSmsSignRequest $request
     *
     * @return GetSmsSignResponse
     */
    public function getSmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSmsSignWithOptions($request, $runtime);
    }

    /**
     * Queries the review details of a message template to check the review status after the template is submitted.
     *
     * @remarks
     * - For details about the changes between the new and original operations, see [Announcement on updating signature and template operations for Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Review time: In most cases, Alibaba Cloud completes the review within 2 hours after the template is submitted. The review working hours are 09:00 to 19:00 from Monday to Sunday, and the review time is extended for statutory holidays.
     * - If the template fails the review, the reason for the failure is returned. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), call the [UpdateSmsTemplate](~~UpdateSmsTemplate~~) operation, or modify the message template on the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page.
     * - This operation queries the review details of a single template by template code. You can call the [QuerySmsTemplateList](https://help.aliyun.com/document_detail/419288.html) operation to query the details of all templates under your current account.
     *
     * @param request - GetSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSmsTemplateResponse
     *
     * @param GetSmsTemplateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetSmsTemplateResponse
     */
    public function getSmsTemplateWithOptions($request, $runtime)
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

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the review details of a message template to check the review status after the template is submitted.
     *
     * @remarks
     * - For details about the changes between the new and original operations, see [Announcement on updating signature and template operations for Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Review time: In most cases, Alibaba Cloud completes the review within 2 hours after the template is submitted. The review working hours are 09:00 to 19:00 from Monday to Sunday, and the review time is extended for statutory holidays.
     * - If the template fails the review, the reason for the failure is returned. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), call the [UpdateSmsTemplate](~~UpdateSmsTemplate~~) operation, or modify the message template on the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page.
     * - This operation queries the review details of a single template by template code. You can call the [QuerySmsTemplateList](https://help.aliyun.com/document_detail/419288.html) operation to query the details of all templates under your current account.
     *
     * @param request - GetSmsTemplateRequest
     *
     * @returns GetSmsTemplateResponse
     *
     * @param GetSmsTemplateRequest $request
     *
     * @return GetSmsTemplateResponse
     */
    public function getSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a template list (new operation).
     *
     * @param tmpReq - GetSmsTemplateListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSmsTemplateListResponse
     *
     * @param GetSmsTemplateListRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return GetSmsTemplateListResponse
     */
    public function getSmsTemplateListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetSmsTemplateListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->usableStateList) {
            $request->usableStateListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->usableStateList, 'UsableStateList', 'json');
        }

        $query = [];
        if (null !== $request->auditStatus) {
            @$query['AuditStatus'] = $request->auditStatus;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateTag) {
            @$query['TemplateTag'] = $request->templateTag;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        if (null !== $request->usableStateListShrink) {
            @$query['UsableStateList'] = $request->usableStateListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSmsTemplateList',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSmsTemplateListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a template list (new operation).
     *
     * @param request - GetSmsTemplateListRequest
     *
     * @returns GetSmsTemplateListResponse
     *
     * @param GetSmsTemplateListRequest $request
     *
     * @return GetSmsTemplateListResponse
     */
    public function getSmsTemplateList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSmsTemplateListWithOptions($request, $runtime);
    }

    /**
     * Tags are markers that you add to templates. Each tag consists of a key-value pair (Key-Value). You can query the template codes bound to a tag key-value pair, or query all tags bound to a specific template.
     *
     * @remarks
     * You can log on to the Short Message Service (SMS) console and go to the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page to filter SMS templates that are bound to tag key-value pairs, or click **Details** in the Actions column to view the tags that are bound to the current template.
     * ### QPS limit
     * The per-user QPS limit of this operation is 50 calls per second. If the limit is exceeded, API calls will be throttled, which may affect your business. Call this operation properly.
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

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->prodCode) {
            @$query['ProdCode'] = $request->prodCode;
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
            'version' => '2017-05-25',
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
     * Tags are markers that you add to templates. Each tag consists of a key-value pair (Key-Value). You can query the template codes bound to a tag key-value pair, or query all tags bound to a specific template.
     *
     * @remarks
     * You can log on to the Short Message Service (SMS) console and go to the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page to filter SMS templates that are bound to tag key-value pairs, or click **Details** in the Actions column to view the tags that are bound to the current template.
     * ### QPS limit
     * The per-user QPS limit of this operation is 50 calls per second. If the limit is exceeded, API calls will be throttled, which may affect your business. Call this operation properly.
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
     * This API operation is offline.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of carriers, Alibaba Cloud has upgraded the features of signature-related API operations. To improve the review efficiency and approval rate of your signatures, use the new [UpdateSmsSign - Update SMS signature](https://help.aliyun.com/document_detail/2807428.html) API operation.
     * - You can only modify signatures that have failed the review. For more information, see [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html). After you invoke this API operation to modify a signature, an autocommit is triggered to commit the signature for review, and the signature enters the pending review state.
     * - Signature modifications made by invoking this API operation undergo synchronization to the Short Message Service console. For related operations on signatures in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     *
     * @param request - ModifySmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySmsSignResponse
     *
     * @param ModifySmsSignRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ModifySmsSignResponse
     */
    public function modifySmsSignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->signSource) {
            @$query['SignSource'] = $request->signSource;
        }

        if (null !== $request->signType) {
            @$query['SignType'] = $request->signType;
        }

        $body = [];
        if (null !== $request->signFileList) {
            @$body['SignFileList'] = $request->signFileList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifySmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of carriers, Alibaba Cloud has upgraded the features of signature-related API operations. To improve the review efficiency and approval rate of your signatures, use the new [UpdateSmsSign - Update SMS signature](https://help.aliyun.com/document_detail/2807428.html) API operation.
     * - You can only modify signatures that have failed the review. For more information, see [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html). After you invoke this API operation to modify a signature, an autocommit is triggered to commit the signature for review, and the signature enters the pending review state.
     * - Signature modifications made by invoking this API operation undergo synchronization to the Short Message Service console. For related operations on signatures in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     *
     * @param request - ModifySmsSignRequest
     *
     * @returns ModifySmsSignResponse
     *
     * @param ModifySmsSignRequest $request
     *
     * @return ModifySmsSignResponse
     */
    public function modifySmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySmsSignWithOptions($request, $runtime);
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of telecom carriers, Alibaba Cloud has upgraded the features of template-related API operations. To improve the review efficiency and approval rate of your templates, use the new [UpdateSmsTemplate - Modify SMS templates](https://help.aliyun.com/document_detail/2807432.html) API operation.
     * - You can only modify templates that failed the review. For more information, see [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html). After modifying the template by calling this API operation, resubmit it for review.
     * - Template modifications made through API operations are synchronized to the Short Message Service console. For related operations on templates in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * ### QPS limit
     * The QPS limit for a single user is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @deprecated openAPI ModifySmsTemplate is deprecated, please use Dysmsapi::2017-05-25::UpdateSmsTemplate instead
     *
     * @param request - ModifySmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySmsTemplateResponse
     *
     * @param ModifySmsTemplateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifySmsTemplateResponse
     */
    public function modifySmsTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateContent) {
            @$query['TemplateContent'] = $request->templateContent;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * This API operation is offline.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of telecom carriers, Alibaba Cloud has upgraded the features of template-related API operations. To improve the review efficiency and approval rate of your templates, use the new [UpdateSmsTemplate - Modify SMS templates](https://help.aliyun.com/document_detail/2807432.html) API operation.
     * - You can only modify templates that failed the review. For more information, see [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html). After modifying the template by calling this API operation, resubmit it for review.
     * - Template modifications made through API operations are synchronized to the Short Message Service console. For related operations on templates in the console, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * ### QPS limit
     * The QPS limit for a single user is 1,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @deprecated openAPI ModifySmsTemplate is deprecated, please use Dysmsapi::2017-05-25::UpdateSmsTemplate instead
     *
     * @param request - ModifySmsTemplateRequest
     *
     * @returns ModifySmsTemplateResponse
     *
     * @param ModifySmsTemplateRequest $request
     *
     * @return ModifySmsTemplateResponse
     */
    public function modifySmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the review status of a card message template and returns review information from mobile phone manufacturers.
     *
     * @remarks
     * - Alibaba Cloud accounts that have not activated the card message service cannot call this API.
     * - The card message service is currently in an internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or [contact Alibaba Cloud pre-sales consulting](https://help.aliyun.com/document_detail/464625.html).
     * - You can also log on to the console and go to the [China Card Messages](https://dysms.console.aliyun.com/domestic/card) page to view the review status of card message templates on the Template Management tab.
     * ### QPS limit
     * The single-user QPS limit for this API is 300 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this API appropriately.
     *
     * @param request - QueryCardSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryCardSmsTemplateResponse
     *
     * @param QueryCardSmsTemplateRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return QueryCardSmsTemplateResponse
     */
    public function queryCardSmsTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryCardSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryCardSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the review status of a card message template and returns review information from mobile phone manufacturers.
     *
     * @remarks
     * - Alibaba Cloud accounts that have not activated the card message service cannot call this API.
     * - The card message service is currently in an internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or [contact Alibaba Cloud pre-sales consulting](https://help.aliyun.com/document_detail/464625.html).
     * - You can also log on to the console and go to the [China Card Messages](https://dysms.console.aliyun.com/domestic/card) page to view the review status of card message templates on the Template Management tab.
     * ### QPS limit
     * The single-user QPS limit for this API is 300 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this API appropriately.
     *
     * @param request - QueryCardSmsTemplateRequest
     *
     * @returns QueryCardSmsTemplateResponse
     *
     * @param QueryCardSmsTemplateRequest $request
     *
     * @return QueryCardSmsTemplateResponse
     */
    public function queryCardSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryCardSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the parsing data of a specified card SMS template. The parsing data includes the number of successful SMS parsing receipts, the number of message exposures, and the number of message clicks.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit on this operation is 300 calls per second per user. If the number of calls per second exceeds the limit, throttling is triggered. This may affect your business. Call this operation at a reasonable pace.
     *
     * @param request - QueryCardSmsTemplateReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryCardSmsTemplateReportResponse
     *
     * @param QueryCardSmsTemplateReportRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return QueryCardSmsTemplateReportResponse
     */
    public function queryCardSmsTemplateReportWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        if (null !== $request->templateCodes) {
            @$query['TemplateCodes'] = $request->templateCodes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryCardSmsTemplateReport',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryCardSmsTemplateReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the parsing data of a specified card SMS template. The parsing data includes the number of successful SMS parsing receipts, the number of message exposures, and the number of message clicks.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit on this operation is 300 calls per second per user. If the number of calls per second exceeds the limit, throttling is triggered. This may affect your business. Call this operation at a reasonable pace.
     *
     * @param request - QueryCardSmsTemplateReportRequest
     *
     * @returns QueryCardSmsTemplateReportResponse
     *
     * @param QueryCardSmsTemplateReportRequest $request
     *
     * @return QueryCardSmsTemplateReportResponse
     */
    public function queryCardSmsTemplateReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryCardSmsTemplateReportWithOptions($request, $runtime);
    }

    /**
     * Retrieves the name of an approved digital SMS signature.
     *
     * @remarks
     * Query scope: Only digital SMS signatures applied for under the current Alibaba Cloud account can be queried.
     *
     * @param request - QueryDigitalSignByNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDigitalSignByNameResponse
     *
     * @param QueryDigitalSignByNameRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return QueryDigitalSignByNameResponse
     */
    public function queryDigitalSignByNameWithOptions($request, $runtime)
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryDigitalSignByName',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryDigitalSignByNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the name of an approved digital SMS signature.
     *
     * @remarks
     * Query scope: Only digital SMS signatures applied for under the current Alibaba Cloud account can be queried.
     *
     * @param request - QueryDigitalSignByNameRequest
     *
     * @returns QueryDigitalSignByNameResponse
     *
     * @param QueryDigitalSignByNameRequest $request
     *
     * @return QueryDigitalSignByNameResponse
     */
    public function queryDigitalSignByName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryDigitalSignByNameWithOptions($request, $runtime);
    }

    /**
     * 查询验证码签名.
     *
     * @param request - QueryExtCodeSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryExtCodeSignResponse
     *
     * @param QueryExtCodeSignRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QueryExtCodeSignResponse
     */
    public function queryExtCodeSignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extCode) {
            @$query['ExtCode'] = $request->extCode;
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

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryExtCodeSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryExtCodeSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询验证码签名.
     *
     * @param request - QueryExtCodeSignRequest
     *
     * @returns QueryExtCodeSignResponse
     *
     * @param QueryExtCodeSignRequest $request
     *
     * @return QueryExtCodeSignResponse
     */
    public function queryExtCodeSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryExtCodeSignWithOptions($request, $runtime);
    }

    /**
     * Queries whether phone numbers support card SMS.
     *
     * @remarks
     * - Alibaba Cloud accounts that have not activated the card SMS service cannot call this API operation.
     * - Card SMS is currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or [contact Alibaba Cloud pre-sales consulting](https://help.aliyun.com/document_detail/464625.html).
     *
     * @param tmpReq - QueryMobilesCardSupportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMobilesCardSupportResponse
     *
     * @param QueryMobilesCardSupportRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryMobilesCardSupportResponse
     */
    public function queryMobilesCardSupportWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryMobilesCardSupportShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->mobiles) {
            $request->mobilesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->mobiles, 'Mobiles', 'json');
        }

        $query = [];
        if (null !== $request->encryptType) {
            @$query['EncryptType'] = $request->encryptType;
        }

        if (null !== $request->mobilesShrink) {
            @$query['Mobiles'] = $request->mobilesShrink;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMobilesCardSupport',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMobilesCardSupportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether phone numbers support card SMS.
     *
     * @remarks
     * - Alibaba Cloud accounts that have not activated the card SMS service cannot call this API operation.
     * - Card SMS is currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or [contact Alibaba Cloud pre-sales consulting](https://help.aliyun.com/document_detail/464625.html).
     *
     * @param request - QueryMobilesCardSupportRequest
     *
     * @returns QueryMobilesCardSupportResponse
     *
     * @param QueryMobilesCardSupportRequest $request
     *
     * @return QueryMobilesCardSupportResponse
     */
    public function queryMobilesCardSupport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMobilesCardSupportWithOptions($request, $runtime);
    }

    /**
     * 点击明细查询.
     *
     * @param request - QueryPageSmartShortUrlLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryPageSmartShortUrlLogResponse
     *
     * @param QueryPageSmartShortUrlLogRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return QueryPageSmartShortUrlLogResponse
     */
    public function queryPageSmartShortUrlLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->createDateEnd) {
            @$query['CreateDateEnd'] = $request->createDateEnd;
        }

        if (null !== $request->createDateStart) {
            @$query['CreateDateStart'] = $request->createDateStart;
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

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->shortUrl) {
            @$query['ShortUrl'] = $request->shortUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryPageSmartShortUrlLog',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryPageSmartShortUrlLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 点击明细查询.
     *
     * @param request - QueryPageSmartShortUrlLogRequest
     *
     * @returns QueryPageSmartShortUrlLogResponse
     *
     * @param QueryPageSmartShortUrlLogRequest $request
     *
     * @return QueryPageSmartShortUrlLogResponse
     */
    public function queryPageSmartShortUrlLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryPageSmartShortUrlLogWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a single 5G message asset.
     *
     * @remarks
     * ### Before you begin
     * You have uploaded a 5G message asset by calling the [CreateRCSAsset](~~CreateRCSAsset~~) operation.
     * ### Operation description
     * - Returns basic asset information, including the file type, file size, download URL, and expiration status. The file size is in kB.
     * - Returns a list of review statuses aggregated by carrier and product type. Review failure information is returned only when the review fails.
     * - The download URLs for asset files and thumbnails include signatures and expiration times. Use them promptly.
     * ### Asset validity period and limits
     * - If an asset is not used for more than one month, it changes to the expired status. Expired assets do not count toward the asset quantity or storage capacity quota.
     * - Assets under a single signature are subject to the following limits:
     *   - The total number of assets cannot exceed 100.
     *   - The total size of assets cannot exceed 450 MB.
     * ### Error codes
     * If the invocation fails, Success returns false and Code returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter validation failed. The specific validation error message is returned in Message.
     * - **ASSET_NOT_FOUND**: The asset does not exist.
     * - **SYSTEM_ERROR**: A system error occurred.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - QueryRCSAssetDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSAssetDetailResponse
     *
     * @param QueryRCSAssetDetailRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return QueryRCSAssetDetailResponse
     */
    public function queryRCSAssetDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->assetCode) {
            @$query['AssetCode'] = $request->assetCode;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSAssetDetail',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSAssetDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single 5G message asset.
     *
     * @remarks
     * ### Before you begin
     * You have uploaded a 5G message asset by calling the [CreateRCSAsset](~~CreateRCSAsset~~) operation.
     * ### Operation description
     * - Returns basic asset information, including the file type, file size, download URL, and expiration status. The file size is in kB.
     * - Returns a list of review statuses aggregated by carrier and product type. Review failure information is returned only when the review fails.
     * - The download URLs for asset files and thumbnails include signatures and expiration times. Use them promptly.
     * ### Asset validity period and limits
     * - If an asset is not used for more than one month, it changes to the expired status. Expired assets do not count toward the asset quantity or storage capacity quota.
     * - Assets under a single signature are subject to the following limits:
     *   - The total number of assets cannot exceed 100.
     *   - The total size of assets cannot exceed 450 MB.
     * ### Error codes
     * If the invocation fails, Success returns false and Code returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter validation failed. The specific validation error message is returned in Message.
     * - **ASSET_NOT_FOUND**: The asset does not exist.
     * - **SYSTEM_ERROR**: A system error occurred.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - QueryRCSAssetDetailRequest
     *
     * @returns QueryRCSAssetDetailResponse
     *
     * @param QueryRCSAssetDetailRequest $request
     *
     * @return QueryRCSAssetDetailResponse
     */
    public function queryRCSAssetDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSAssetDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the details of 5G message assets in batches.
     *
     * @remarks
     * ### Before you begin
     * You have uploaded 5G message assets by calling the [CreateRCSAsset](~~CreateRCSAsset~~) operation.
     * ### Operation description
     * - This operation performs a paged query of the asset list by signature with paging. It returns the total number of assets, total size, and the review status of each asset with aggregation by carrier and product type. The file size in the list items is in kB.
     * - You can filter assets by expiration status. If you do not specify ExpireStatus, all assets are returned.
     * - The download URLs for asset files and thumbnails contain signatures and expiration times. Use them promptly.
     * ### Asset validity period and limits
     * - An asset that has not been used for more than one month becomes expired. Expired assets do not count toward the asset quantity or storage capacity quota.
     * - Assets under a single signature are subject to the following limits:
     *   - The total number of assets cannot exceed 100.
     *   - The total size of assets cannot exceed 450 MB.
     * ### Error codes
     * If the invoke fails, Success returns false and Code returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter validation failed. The Message field returns the specific validation error message.
     * - **SYSTEM_ERROR**: A system fault occurred.
     * ### Rate limit
     * The single-user queries per second (QPS) limit for this operation is 50. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - QueryRCSAssetListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSAssetListResponse
     *
     * @param QueryRCSAssetListRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return QueryRCSAssetListResponse
     */
    public function queryRCSAssetListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->assetCode) {
            @$query['AssetCode'] = $request->assetCode;
        }

        if (null !== $request->expireStatus) {
            @$query['ExpireStatus'] = $request->expireStatus;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSAssetList',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSAssetListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of 5G message assets in batches.
     *
     * @remarks
     * ### Before you begin
     * You have uploaded 5G message assets by calling the [CreateRCSAsset](~~CreateRCSAsset~~) operation.
     * ### Operation description
     * - This operation performs a paged query of the asset list by signature with paging. It returns the total number of assets, total size, and the review status of each asset with aggregation by carrier and product type. The file size in the list items is in kB.
     * - You can filter assets by expiration status. If you do not specify ExpireStatus, all assets are returned.
     * - The download URLs for asset files and thumbnails contain signatures and expiration times. Use them promptly.
     * ### Asset validity period and limits
     * - An asset that has not been used for more than one month becomes expired. Expired assets do not count toward the asset quantity or storage capacity quota.
     * - Assets under a single signature are subject to the following limits:
     *   - The total number of assets cannot exceed 100.
     *   - The total size of assets cannot exceed 450 MB.
     * ### Error codes
     * If the invoke fails, Success returns false and Code returns the corresponding error code:
     * - **ILLEGAL_PARAM**: Parameter validation failed. The Message field returns the specific validation error message.
     * - **SYSTEM_ERROR**: A system fault occurred.
     * ### Rate limit
     * The single-user queries per second (QPS) limit for this operation is 50. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - QueryRCSAssetListRequest
     *
     * @returns QueryRCSAssetListResponse
     *
     * @param QueryRCSAssetListRequest $request
     *
     * @return QueryRCSAssetListResponse
     */
    public function queryRCSAssetList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSAssetListWithOptions($request, $runtime);
    }

    /**
     * Synchronously queries the 5G message compatibility of terminals in batches.
     *
     * @remarks
     * ## Before you begin
     * - You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have created a 5G message template by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation.
     * ## Usage notes
     * - The query results are returned synchronously in the API response.
     * - You can query up to 100 mobile phone numbers at a time. Separate multiple mobile phone numbers with commas (,).
     * - The response includes four lists of mobile phone numbers: supported, not supported, unknown, and invalid.
     * ## QPS limits
     * The queries per second (QPS) limit per user for this API operation is 5. If the limit is exceeded, API calls are throttled. This may affect your business. Call the operation at a reasonable rate.
     *
     * @param request - QueryRCSMobileCapableRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSMobileCapableResponse
     *
     * @param QueryRCSMobileCapableRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return QueryRCSMobileCapableResponse
     */
    public function queryRCSMobileCapableWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->phoneNumbers) {
            @$query['PhoneNumbers'] = $request->phoneNumbers;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSMobileCapable',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSMobileCapableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronously queries the 5G message compatibility of terminals in batches.
     *
     * @remarks
     * ## Before you begin
     * - You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have created a 5G message template by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation.
     * ## Usage notes
     * - The query results are returned synchronously in the API response.
     * - You can query up to 100 mobile phone numbers at a time. Separate multiple mobile phone numbers with commas (,).
     * - The response includes four lists of mobile phone numbers: supported, not supported, unknown, and invalid.
     * ## QPS limits
     * The queries per second (QPS) limit per user for this API operation is 5. If the limit is exceeded, API calls are throttled. This may affect your business. Call the operation at a reasonable rate.
     *
     * @param request - QueryRCSMobileCapableRequest
     *
     * @returns QueryRCSMobileCapableResponse
     *
     * @param QueryRCSMobileCapableRequest $request
     *
     * @return QueryRCSMobileCapableResponse
     */
    public function queryRCSMobileCapable($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSMobileCapableWithOptions($request, $runtime);
    }

    /**
     * Queries the result of the terminal 5G compatibility check task.
     *
     * @remarks
     * Call the QueryRCSMobileCapableTaskResult operation to query the execution result of an asynchronous task.
     * ### Usage notes
     * - After you create a task by calling the CreateRCSMobileCapableTask operation, use this operation to poll the result.
     * - When Finished is set to true, it indicates that the task is completed, and the result is returned as a Base64-encoded TXT file.
     * - The task takes up to 1 hour to complete.
     * ### QPS limit
     * The QPS limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled. Use the API properly.
     *
     * @param request - QueryRCSMobileCapableTaskResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSMobileCapableTaskResultResponse
     *
     * @param QueryRCSMobileCapableTaskResultRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return QueryRCSMobileCapableTaskResultResponse
     */
    public function queryRCSMobileCapableTaskResultWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSMobileCapableTaskResult',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSMobileCapableTaskResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the result of the terminal 5G compatibility check task.
     *
     * @remarks
     * Call the QueryRCSMobileCapableTaskResult operation to query the execution result of an asynchronous task.
     * ### Usage notes
     * - After you create a task by calling the CreateRCSMobileCapableTask operation, use this operation to poll the result.
     * - When Finished is set to true, it indicates that the task is completed, and the result is returned as a Base64-encoded TXT file.
     * - The task takes up to 1 hour to complete.
     * ### QPS limit
     * The QPS limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled. Use the API properly.
     *
     * @param request - QueryRCSMobileCapableTaskResultRequest
     *
     * @returns QueryRCSMobileCapableTaskResultResponse
     *
     * @param QueryRCSMobileCapableTaskResultRequest $request
     *
     * @return QueryRCSMobileCapableTaskResultResponse
     */
    public function queryRCSMobileCapableTaskResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSMobileCapableTaskResultWithOptions($request, $runtime);
    }

    /**
     * Queries the sending details of 5G messages.
     *
     * @param request - QueryRCSSendRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSSendRecordsResponse
     *
     * @param QueryRCSSendRecordsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return QueryRCSSendRecordsResponse
     */
    public function queryRCSSendRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->rcsId) {
            @$query['RcsId'] = $request->rcsId;
        }

        if (null !== $request->readStatus) {
            @$query['ReadStatus'] = $request->readStatus;
        }

        if (null !== $request->sendStatus) {
            @$query['SendStatus'] = $request->sendStatus;
        }

        if (null !== $request->sendTimeEnd) {
            @$query['SendTimeEnd'] = $request->sendTimeEnd;
        }

        if (null !== $request->sendTimeStart) {
            @$query['SendTimeStart'] = $request->sendTimeStart;
        }

        if (null !== $request->sendType) {
            @$query['SendType'] = $request->sendType;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateFormat) {
            @$query['TemplateFormat'] = $request->templateFormat;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSSendRecords',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSSendRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the sending details of 5G messages.
     *
     * @param request - QueryRCSSendRecordsRequest
     *
     * @returns QueryRCSSendRecordsResponse
     *
     * @param QueryRCSSendRecordsRequest $request
     *
     * @return QueryRCSSendRecordsResponse
     */
    public function queryRCSSendRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSSendRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a 5G message template.
     *
     * @remarks
     * ### Before you begin
     * A 5G message template has been created by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation.
     * ### Description
     * You can query the complete information of a template by template code, including the template content, variable rules, floating menu, review status, and validity status.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - QueryRCSTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSTemplateResponse
     *
     * @param QueryRCSTemplateRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QueryRCSTemplateResponse
     */
    public function queryRCSTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a 5G message template.
     *
     * @remarks
     * ### Before you begin
     * A 5G message template has been created by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation.
     * ### Description
     * You can query the complete information of a template by template code, including the template content, variable rules, floating menu, review status, and validity status.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - QueryRCSTemplateRequest
     *
     * @returns QueryRCSTemplateResponse
     *
     * @param QueryRCSTemplateRequest $request
     *
     * @return QueryRCSTemplateResponse
     */
    public function queryRCSTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the details of upstream 5G messages.
     *
     * @param request - QueryRCSUpRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRCSUpRecordsResponse
     *
     * @param QueryRCSUpRecordsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return QueryRCSUpRecordsResponse
     */
    public function queryRCSUpRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->inReplyToRcsId) {
            @$query['InReplyToRcsId'] = $request->inReplyToRcsId;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->sendTimeEnd) {
            @$query['SendTimeEnd'] = $request->sendTimeEnd;
        }

        if (null !== $request->sendTimeStart) {
            @$query['SendTimeStart'] = $request->sendTimeStart;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->upType) {
            @$query['UpType'] = $request->upType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRCSUpRecords',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRCSUpRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of upstream 5G messages.
     *
     * @param request - QueryRCSUpRecordsRequest
     *
     * @returns QueryRCSUpRecordsResponse
     *
     * @param QueryRCSUpRecordsRequest $request
     *
     * @return QueryRCSUpRecordsResponse
     */
    public function queryRCSUpRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRCSUpRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a 5G message fixed menu for a specified version.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation, and created a fixed menu by calling the [AddRcsSignMenu](~~AddRcsSignMenu~~) operation.
     * ## Usage notes
     * You can only query the most recently submitted version, as well as versions that are partially or fully effective.
     * ## QPS limit
     * The queries per second (QPS) limit for a single user calling this operation is 50. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - QueryRcsSignMenuByVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRcsSignMenuByVersionResponse
     *
     * @param QueryRcsSignMenuByVersionRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return QueryRcsSignMenuByVersionResponse
     */
    public function queryRcsSignMenuByVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->rcsMenuVersion) {
            @$query['RcsMenuVersion'] = $request->rcsMenuVersion;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRcsSignMenuByVersion',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRcsSignMenuByVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a 5G message fixed menu for a specified version.
     *
     * @remarks
     * ## Before you begin
     * You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation, and created a fixed menu by calling the [AddRcsSignMenu](~~AddRcsSignMenu~~) operation.
     * ## Usage notes
     * You can only query the most recently submitted version, as well as versions that are partially or fully effective.
     * ## QPS limit
     * The queries per second (QPS) limit for a single user calling this operation is 50. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - QueryRcsSignMenuByVersionRequest
     *
     * @returns QueryRcsSignMenuByVersionResponse
     *
     * @param QueryRcsSignMenuByVersionRequest $request
     *
     * @return QueryRcsSignMenuByVersionResponse
     */
    public function queryRcsSignMenuByVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRcsSignMenuByVersionWithOptions($request, $runtime);
    }

    /**
     * Queries the SMS sending records and sending status of a single phone number.
     *
     * @remarks
     * - This operation queries the details of SMS messages sent to a specific phone number on a specified date. You can also specify the sending serial number (BizId) to query a specific sending record for the phone number.
     * - This operation only supports querying the sending details of a single phone number. To view the sending details of SMS messages in batches, call the [QuerySendStatistics](https://help.aliyun.com/document_detail/419276.html) operation to query the statistical details of SMS sending, or log on to the [Sending Record Query](https://dysms.console.aliyun.com/record) page in the console.
     * ### QPS limit
     * The QPS limit for a single user is 5,000 requests per second. If the limit is exceeded, API calls are throttled. Use the API properly.
     *
     * @param request - QuerySendDetailsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySendDetailsResponse
     *
     * @param QuerySendDetailsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QuerySendDetailsResponse
     */
    public function querySendDetailsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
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

        if (null !== $request->sendDate) {
            @$query['SendDate'] = $request->sendDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySendDetails',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySendDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SMS sending records and sending status of a single phone number.
     *
     * @remarks
     * - This operation queries the details of SMS messages sent to a specific phone number on a specified date. You can also specify the sending serial number (BizId) to query a specific sending record for the phone number.
     * - This operation only supports querying the sending details of a single phone number. To view the sending details of SMS messages in batches, call the [QuerySendStatistics](https://help.aliyun.com/document_detail/419276.html) operation to query the statistical details of SMS sending, or log on to the [Sending Record Query](https://dysms.console.aliyun.com/record) page in the console.
     * ### QPS limit
     * The QPS limit for a single user is 5,000 requests per second. If the limit is exceeded, API calls are throttled. Use the API properly.
     *
     * @param request - QuerySendDetailsRequest
     *
     * @returns QuerySendDetailsResponse
     *
     * @param QuerySendDetailsRequest $request
     *
     * @return QuerySendDetailsResponse
     */
    public function querySendDetails($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySendDetailsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of SMS sending statistics, including the sending time, the number of successfully sent messages, and the number of received receipts.
     *
     * @remarks
     * - If the selected time range is long, you can view the records by page. Specify the number of SMS details to display on each page and the page number to view the sending records by page.
     * - You can log on to the [Short Message Service console](https://dysms.console.aliyun.com/dysms.htm#/overview) and choose **Business Statistics** > **Sending Records** to query the sending details.
     *
     * @param request - QuerySendStatisticsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySendStatisticsResponse
     *
     * @param QuerySendStatisticsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return QuerySendStatisticsResponse
     */
    public function querySendStatisticsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->isGlobe) {
            @$query['IsGlobe'] = $request->isGlobe;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->skuCode) {
            @$query['SkuCode'] = $request->skuCode;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySendStatistics',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySendStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of SMS sending statistics, including the sending time, the number of successfully sent messages, and the number of received receipts.
     *
     * @remarks
     * - If the selected time range is long, you can view the records by page. Specify the number of SMS details to display on each page and the page number to view the sending records by page.
     * - You can log on to the [Short Message Service console](https://dysms.console.aliyun.com/dysms.htm#/overview) and choose **Business Statistics** > **Sending Records** to query the sending details.
     *
     * @param request - QuerySendStatisticsRequest
     *
     * @returns QuerySendStatisticsResponse
     *
     * @param QuerySendStatisticsRequest $request
     *
     * @return QuerySendStatisticsResponse
     */
    public function querySendStatistics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySendStatisticsWithOptions($request, $runtime);
    }

    /**
     * Queries the status of a short URL to determine whether the short URL is available.
     *
     * @remarks
     * >Notice: Short Message Service (SMS) does not support this operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 20 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - QueryShortUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryShortUrlResponse
     *
     * @param QueryShortUrlRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return QueryShortUrlResponse
     */
    public function queryShortUrlWithOptions($request, $runtime)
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

        $body = [];
        if (null !== $request->shortUrl) {
            @$body['ShortUrl'] = $request->shortUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryShortUrl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryShortUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of a short URL to determine whether the short URL is available.
     *
     * @remarks
     * >Notice: Short Message Service (SMS) does not support this operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 20 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - QueryShortUrlRequest
     *
     * @returns QueryShortUrlResponse
     *
     * @param QueryShortUrlRequest $request
     *
     * @return QueryShortUrlResponse
     */
    public function queryShortUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryShortUrlWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a single SMS qualification.
     *
     * @remarks
     * - This operation queries the details of a single qualification, including enterprise information, legal representative information, and administrator information.
     * - To query all qualifications under your current account or to query review details, call [Query qualification list](~~QuerySmsQualificationRecord~~).
     * - Due to the real-name registration requirements for SMS signatures, the volume of qualification review tickets is growing rapidly, and the review time may be extended. Please be patient. The review is expected to be completed within 2 business days (review working hours: Monday to Sunday, 09:00 to 19:00, postponed on statutory holidays). In special cases, the review time may be further extended. Please be patient.
     *
     * @param request - QuerySingleSmsQualificationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySingleSmsQualificationResponse
     *
     * @param QuerySingleSmsQualificationRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return QuerySingleSmsQualificationResponse
     */
    public function querySingleSmsQualificationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationGroupId) {
            @$query['QualificationGroupId'] = $request->qualificationGroupId;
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
            'action' => 'QuerySingleSmsQualification',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySingleSmsQualificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single SMS qualification.
     *
     * @remarks
     * - This operation queries the details of a single qualification, including enterprise information, legal representative information, and administrator information.
     * - To query all qualifications under your current account or to query review details, call [Query qualification list](~~QuerySmsQualificationRecord~~).
     * - Due to the real-name registration requirements for SMS signatures, the volume of qualification review tickets is growing rapidly, and the review time may be extended. Please be patient. The review is expected to be completed within 2 business days (review working hours: Monday to Sunday, 09:00 to 19:00, postponed on statutory holidays). In special cases, the review time may be further extended. Please be patient.
     *
     * @param request - QuerySingleSmsQualificationRequest
     *
     * @returns QuerySingleSmsQualificationResponse
     *
     * @param QuerySingleSmsQualificationRequest $request
     *
     * @return QuerySingleSmsQualificationResponse
     */
    public function querySingleSmsQualification($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySingleSmsQualificationWithOptions($request, $runtime);
    }

    /**
     * Queries the details of ICP filings.
     *
     * @remarks
     * Queries the details of ICP filings based on a list of ICP filing IDs. For example, you can obtain ICP filing IDs by calling signature query operations such as QuerySmsSignList or GetSmsSign, and then use this operation to query the details.
     *
     * @param tmpReq - QuerySmsAppIcpRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsAppIcpRecordResponse
     *
     * @param QuerySmsAppIcpRecordRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return QuerySmsAppIcpRecordResponse
     */
    public function querySmsAppIcpRecordWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QuerySmsAppIcpRecordShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->appIcpRecordIdList) {
            $request->appIcpRecordIdListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->appIcpRecordIdList, 'AppIcpRecordIdList', 'json');
        }

        $query = [];
        if (null !== $request->appIcpRecordIdListShrink) {
            @$query['AppIcpRecordIdList'] = $request->appIcpRecordIdListShrink;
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
            'action' => 'QuerySmsAppIcpRecord',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsAppIcpRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of ICP filings.
     *
     * @remarks
     * Queries the details of ICP filings based on a list of ICP filing IDs. For example, you can obtain ICP filing IDs by calling signature query operations such as QuerySmsSignList or GetSmsSign, and then use this operation to query the details.
     *
     * @param request - QuerySmsAppIcpRecordRequest
     *
     * @returns QuerySmsAppIcpRecordResponse
     *
     * @param QuerySmsAppIcpRecordRequest $request
     *
     * @return QuerySmsAppIcpRecordResponse
     */
    public function querySmsAppIcpRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsAppIcpRecordWithOptions($request, $runtime);
    }

    /**
     * Queries created authorization letters to view the review status and authorized signature scope.
     *
     * @remarks
     * - Supports full query or conditional query:
     *   - **Full query**: Queries all authorization letters under your current account. No parameters are required. This is the default query mode.
     *   - **Conditional query**: Supports querying by authorization letter ID, signature name, and authorization letter review status. Specify the parameters that you want to use for filtering.
     * - Review time: Due to the real-name registration requirements for SMS signatures, the volume of qualification verification tickets is increasing rapidly, which may extend the review time. The review is expected to be completed within two business days. SMS signatures and templates are expected to be reviewed within 2 hours after submission. If government or enterprise entities are involved, the review is generally completed within two business days. In case of upgraded verification, a large number of review tasks, or non-working hours, the review time may be extended (review working hours: Monday to Sunday, 09:00 to 19:00, postponed on statutory holidays).
     *
     * @param tmpReq - QuerySmsAuthorizationLetterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsAuthorizationLetterResponse
     *
     * @param QuerySmsAuthorizationLetterRequest $tmpReq
     * @param RuntimeOptions                     $runtime
     *
     * @return QuerySmsAuthorizationLetterResponse
     */
    public function querySmsAuthorizationLetterWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QuerySmsAuthorizationLetterShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->authorizationLetterIdList) {
            $request->authorizationLetterIdListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->authorizationLetterIdList, 'AuthorizationLetterIdList', 'json');
        }

        $query = [];
        if (null !== $request->authorizationLetterIdListShrink) {
            @$query['AuthorizationLetterIdList'] = $request->authorizationLetterIdListShrink;
        }

        if (null !== $request->organizationCode) {
            @$query['OrganizationCode'] = $request->organizationCode;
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySmsAuthorizationLetter',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsAuthorizationLetterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries created authorization letters to view the review status and authorized signature scope.
     *
     * @remarks
     * - Supports full query or conditional query:
     *   - **Full query**: Queries all authorization letters under your current account. No parameters are required. This is the default query mode.
     *   - **Conditional query**: Supports querying by authorization letter ID, signature name, and authorization letter review status. Specify the parameters that you want to use for filtering.
     * - Review time: Due to the real-name registration requirements for SMS signatures, the volume of qualification verification tickets is increasing rapidly, which may extend the review time. The review is expected to be completed within two business days. SMS signatures and templates are expected to be reviewed within 2 hours after submission. If government or enterprise entities are involved, the review is generally completed within two business days. In case of upgraded verification, a large number of review tasks, or non-working hours, the review time may be extended (review working hours: Monday to Sunday, 09:00 to 19:00, postponed on statutory holidays).
     *
     * @param request - QuerySmsAuthorizationLetterRequest
     *
     * @returns QuerySmsAuthorizationLetterResponse
     *
     * @param QuerySmsAuthorizationLetterRequest $request
     *
     * @return QuerySmsAuthorizationLetterResponse
     */
    public function querySmsAuthorizationLetter($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsAuthorizationLetterWithOptions($request, $runtime);
    }

    /**
     * Queries the list of SMS qualifications and their qualification verification details, and supports conditional filtered queries.
     *
     * @remarks
     * - Supports full or conditional queries:
     *   - **Full query**: Queries all SMS qualifications under your current account. No parameters are required. This is the default query mode.
     *   - **Conditional query**: Queries SMS qualifications based on the qualification name, enterprise name, legal representative name, review status, review ticket ID, or qualification purpose. Specify the parameters you want to filter by.
     * - This operation is used to query qualifications and their review information. To query the specific information of a single qualification, such as enterprise information, legal representative information, and administrator information, call the [Query the details of a single SMS qualification](~~QuerySingleSmsQualification~~) operation.
     * - Due to the real-name registration requirements for SMS signatures, the number of qualification verification tickets is growing rapidly, and the qualification verification time may be extended. Please wait patiently. The qualification verification is expected to be completed within 2 business days (qualification verification business hours: Monday to Sunday, 09:00 to 19:00, extended on statutory holidays). In special cases, the qualification verification time may be further extended. Please wait patiently.
     * - If a qualification fails the qualification verification, the qualification verification remark `AuditRemark` returns the reason for the failure. Refer to [Suggestions for handling qualification verification failures](~~2384377#a96cc318b94x1~~), call the [Update an SMS qualification](~~UpdateSmsQualification~~) operation, or modify the qualification information on the [Qualification Management](https://dysms.console.aliyun.com/domestic/text/qualification) page in the console, and then resubmit the qualification for verification.
     *
     * @param request - QuerySmsQualificationRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsQualificationRecordResponse
     *
     * @param QuerySmsQualificationRecordRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return QuerySmsQualificationRecordResponse
     */
    public function querySmsQualificationRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->companyName) {
            @$query['CompanyName'] = $request->companyName;
        }

        if (null !== $request->legalPersonName) {
            @$query['LegalPersonName'] = $request->legalPersonName;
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

        if (null !== $request->qualificationGroupName) {
            @$query['QualificationGroupName'] = $request->qualificationGroupName;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->useBySelf) {
            @$query['UseBySelf'] = $request->useBySelf;
        }

        if (null !== $request->workOrderId) {
            @$query['WorkOrderId'] = $request->workOrderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySmsQualificationRecord',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsQualificationRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of SMS qualifications and their qualification verification details, and supports conditional filtered queries.
     *
     * @remarks
     * - Supports full or conditional queries:
     *   - **Full query**: Queries all SMS qualifications under your current account. No parameters are required. This is the default query mode.
     *   - **Conditional query**: Queries SMS qualifications based on the qualification name, enterprise name, legal representative name, review status, review ticket ID, or qualification purpose. Specify the parameters you want to filter by.
     * - This operation is used to query qualifications and their review information. To query the specific information of a single qualification, such as enterprise information, legal representative information, and administrator information, call the [Query the details of a single SMS qualification](~~QuerySingleSmsQualification~~) operation.
     * - Due to the real-name registration requirements for SMS signatures, the number of qualification verification tickets is growing rapidly, and the qualification verification time may be extended. Please wait patiently. The qualification verification is expected to be completed within 2 business days (qualification verification business hours: Monday to Sunday, 09:00 to 19:00, extended on statutory holidays). In special cases, the qualification verification time may be further extended. Please wait patiently.
     * - If a qualification fails the qualification verification, the qualification verification remark `AuditRemark` returns the reason for the failure. Refer to [Suggestions for handling qualification verification failures](~~2384377#a96cc318b94x1~~), call the [Update an SMS qualification](~~UpdateSmsQualification~~) operation, or modify the qualification information on the [Qualification Management](https://dysms.console.aliyun.com/domestic/text/qualification) page in the console, and then resubmit the qualification for verification.
     *
     * @param request - QuerySmsQualificationRecordRequest
     *
     * @returns QuerySmsQualificationRecordResponse
     *
     * @param QuerySmsQualificationRecordRequest $request
     *
     * @return QuerySmsQualificationRecordResponse
     */
    public function querySmsQualificationRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsQualificationRecordWithOptions($request, $runtime);
    }

    /**
     * Queries the review status of a signature.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of carriers, Alibaba Cloud has upgraded the features of signature-related API operations. Use the new [GetSmsSign - Query signature details](https://help.aliyun.com/document_detail/2807429.html) operation. The response parameters of the new operation return more signature details than the original operation.
     * - Review time: Generally, Alibaba Cloud completes the review within 2 hours after a signature is submitted. The review working hours are from 09:00 to 19:00 (UTC+8) Monday to Sunday, excluding public holidays. Submit your application before 18:00.
     * - If a signature fails the review, the reason for the failure is returned. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), call the [ModifySmsTemplate](https://help.aliyun.com/document_detail/419287.html) operation, or modify the SMS signature on the [Signature Management](https://dysms.console.aliyun.com/domestic/text) page.
     * - This operation queries the review details of a single signature by signature name. You can call the [QuerySmsSignList](https://help.aliyun.com/document_detail/419288.html) operation to query the details of all signatures under your current account.
     *
     * @param request - QuerySmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsSignResponse
     *
     * @param QuerySmsSignRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return QuerySmsSignResponse
     */
    public function querySmsSignWithOptions($request, $runtime)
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the review status of a signature.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of carriers, Alibaba Cloud has upgraded the features of signature-related API operations. Use the new [GetSmsSign - Query signature details](https://help.aliyun.com/document_detail/2807429.html) operation. The response parameters of the new operation return more signature details than the original operation.
     * - Review time: Generally, Alibaba Cloud completes the review within 2 hours after a signature is submitted. The review working hours are from 09:00 to 19:00 (UTC+8) Monday to Sunday, excluding public holidays. Submit your application before 18:00.
     * - If a signature fails the review, the reason for the failure is returned. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), call the [ModifySmsTemplate](https://help.aliyun.com/document_detail/419287.html) operation, or modify the SMS signature on the [Signature Management](https://dysms.console.aliyun.com/domestic/text) page.
     * - This operation queries the review details of a single signature by signature name. You can call the [QuerySmsSignList](https://help.aliyun.com/document_detail/419288.html) operation to query the details of all signatures under your current account.
     *
     * @param request - QuerySmsSignRequest
     *
     * @returns QuerySmsSignResponse
     *
     * @param QuerySmsSignRequest $request
     *
     * @return QuerySmsSignResponse
     */
    public function querySmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsSignWithOptions($request, $runtime);
    }

    /**
     * Queries all signatures under your account, allowing you to view signature details, including the signature approval status, signature type, and signature name.
     *
     * @remarks
     * This operation queries the signature details that were **initially created** or **most recently approved** under your current account. To query additional information such as common scenarios content or file materials uploaded during the application, invoke the [GetSmsSign](~~GetSmsSign~~) operation to query the approval details of a single signature by signature name.
     *
     * @param request - QuerySmsSignListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsSignListResponse
     *
     * @param QuerySmsSignListRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QuerySmsSignListResponse
     */
    public function querySmsSignListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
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
            'action' => 'QuerySmsSignList',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsSignListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all signatures under your account, allowing you to view signature details, including the signature approval status, signature type, and signature name.
     *
     * @remarks
     * This operation queries the signature details that were **initially created** or **most recently approved** under your current account. To query additional information such as common scenarios content or file materials uploaded during the application, invoke the [GetSmsSign](~~GetSmsSign~~) operation to query the approval details of a single signature by signature name.
     *
     * @param request - QuerySmsSignListRequest
     *
     * @returns QuerySmsSignListResponse
     *
     * @param QuerySmsSignListRequest $request
     *
     * @return QuerySmsSignListResponse
     */
    public function querySmsSignList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsSignListWithOptions($request, $runtime);
    }

    /**
     * This API operation is offline.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of carriers, Alibaba Cloud has upgraded the features of template-related API operations. Use the new [GetSmsTemplate - Query template review details](https://help.aliyun.com/document_detail/2807433.html) API operation. The new API operation returns more template details in the response parameters than the original API operation.
     * - Review time: In most cases, Alibaba Cloud completes the review within 2 hours after a template is submitted. The review working hours are from 09:00 to 19:00 from Monday to Sunday, and the time is extended for statutory holidays. Submit your application before 18:00.
     * - If a template fails the review, the cause of the failure is returned. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), call the [ModifySmsTemplate](https://help.aliyun.com/document_detail/419287.html) API operation, or modify the SMS template on the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page.
     * - The QuerySmsTemplate API operation queries the review details of a single template by template code. The [QuerySmsTemplateList](https://help.aliyun.com/document_detail/419288.html) API operation queries the details of all templates under your current account.
     *
     * @deprecated openAPI QuerySmsTemplate is deprecated, please use Dysmsapi::2017-05-25::GetSmsTemplate instead
     *
     * @param request - QuerySmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsTemplateResponse
     *
     * @param QuerySmsTemplateRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QuerySmsTemplateResponse
     */
    public function querySmsTemplateWithOptions($request, $runtime)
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

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * This API operation is offline.
     *
     * @remarks
     * - In accordance with the regulations of the Ministry of Industry and Information Technology (MIIT) and the [relevant requirements](https://help.aliyun.com/document_detail/2806975.html) of carriers, Alibaba Cloud has upgraded the features of template-related API operations. Use the new [GetSmsTemplate - Query template review details](https://help.aliyun.com/document_detail/2807433.html) API operation. The new API operation returns more template details in the response parameters than the original API operation.
     * - Review time: In most cases, Alibaba Cloud completes the review within 2 hours after a template is submitted. The review working hours are from 09:00 to 19:00 from Monday to Sunday, and the time is extended for statutory holidays. Submit your application before 18:00.
     * - If a template fails the review, the cause of the failure is returned. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), call the [ModifySmsTemplate](https://help.aliyun.com/document_detail/419287.html) API operation, or modify the SMS template on the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page.
     * - The QuerySmsTemplate API operation queries the review details of a single template by template code. The [QuerySmsTemplateList](https://help.aliyun.com/document_detail/419288.html) API operation queries the details of all templates under your current account.
     *
     * @deprecated openAPI QuerySmsTemplate is deprecated, please use Dysmsapi::2017-05-25::GetSmsTemplate instead
     *
     * @param request - QuerySmsTemplateRequest
     *
     * @returns QuerySmsTemplateResponse
     *
     * @param QuerySmsTemplateRequest $request
     *
     * @return QuerySmsTemplateResponse
     */
    public function querySmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries all templates under your account to facilitate viewing template details, including the review status, templatetype, and template content.
     *
     * @remarks
     * - This operation queries the details of all templates under your current account. If you need to query more information such as the template variable content and the file materials uploaded during the application, you can call the [GetSmsTemplate](~~GetSmsTemplate~~) operation to query the review details of a single template by template code.
     * - You can also log on to the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page in the Short Message Service console to view the details of all templates under your current account.
     *
     * @param request - QuerySmsTemplateListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsTemplateListResponse
     *
     * @param QuerySmsTemplateListRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return QuerySmsTemplateListResponse
     */
    public function querySmsTemplateListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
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

        if (null !== $request->skuCode) {
            @$query['SkuCode'] = $request->skuCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySmsTemplateList',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsTemplateListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all templates under your account to facilitate viewing template details, including the review status, templatetype, and template content.
     *
     * @remarks
     * - This operation queries the details of all templates under your current account. If you need to query more information such as the template variable content and the file materials uploaded during the application, you can call the [GetSmsTemplate](~~GetSmsTemplate~~) operation to query the review details of a single template by template code.
     * - You can also log on to the [Template Management](https://dysms.console.aliyun.com/domestic/text/template) page in the Short Message Service console to view the details of all templates under your current account.
     *
     * @param request - QuerySmsTemplateListRequest
     *
     * @returns QuerySmsTemplateListResponse
     *
     * @param QuerySmsTemplateListRequest $request
     *
     * @return QuerySmsTemplateListResponse
     */
    public function querySmsTemplateList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsTemplateListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of trademark entities.
     *
     * @remarks
     * Pass in a list of trademark IDs to retrieve trademark details.
     * If you call a signature query operation (QuerySmsSignList/GetSmsSign), the response returns trademark IDs. You can then use this operation to query the details.
     *
     * @param tmpReq - QuerySmsTrademarkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySmsTrademarkResponse
     *
     * @param QuerySmsTrademarkRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return QuerySmsTrademarkResponse
     */
    public function querySmsTrademarkWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QuerySmsTrademarkShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->trademarkIdList) {
            $request->trademarkIdListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->trademarkIdList, 'TrademarkIdList', 'json');
        }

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

        if (null !== $request->trademarkIdListShrink) {
            @$query['TrademarkIdList'] = $request->trademarkIdListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySmsTrademark',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySmsTrademarkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of trademark entities.
     *
     * @remarks
     * Pass in a list of trademark IDs to retrieve trademark details.
     * If you call a signature query operation (QuerySmsSignList/GetSmsSign), the response returns trademark IDs. You can then use this operation to query the details.
     *
     * @param request - QuerySmsTrademarkRequest
     *
     * @returns QuerySmsTrademarkResponse
     *
     * @param QuerySmsTrademarkRequest $request
     *
     * @return QuerySmsTrademarkResponse
     */
    public function querySmsTrademark($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySmsTrademarkWithOptions($request, $runtime);
    }

    /**
     * Obtains an SMS verification code for verifying the administrator phone number when applying for SMS qualifications.
     *
     * @remarks
     * - After receiving the phone verification code, pass it to the `CertifyCode` parameter of the [Apply for SMS qualifications](~~SubmitSmsQualification~~) or [Update SMS qualifications](~~UpdateSmsQualification~~) operation.
     * - You can call the [ValidPhoneCode](~~ValidPhoneCode~~) operation to check whether the SMS verification code is correct.
     * - This operation has [rate limits](~~44335#section-0wh-xn6-0t7~~) for obtaining SMS verification codes. Do not call this operation frequently. A maximum of 1 message per minute, 5 messages per hour, and 10 messages per day can be sent to the same phone number.
     *
     * @param request - RequiredPhoneCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RequiredPhoneCodeResponse
     *
     * @param RequiredPhoneCodeRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RequiredPhoneCodeResponse
     */
    public function requiredPhoneCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RequiredPhoneCode',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RequiredPhoneCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains an SMS verification code for verifying the administrator phone number when applying for SMS qualifications.
     *
     * @remarks
     * - After receiving the phone verification code, pass it to the `CertifyCode` parameter of the [Apply for SMS qualifications](~~SubmitSmsQualification~~) or [Update SMS qualifications](~~UpdateSmsQualification~~) operation.
     * - You can call the [ValidPhoneCode](~~ValidPhoneCode~~) operation to check whether the SMS verification code is correct.
     * - This operation has [rate limits](~~44335#section-0wh-xn6-0t7~~) for obtaining SMS verification codes. Do not call this operation frequently. A maximum of 1 message per minute, 5 messages per hour, and 10 messages per day can be sent to the same phone number.
     *
     * @param request - RequiredPhoneCodeRequest
     *
     * @returns RequiredPhoneCodeResponse
     *
     * @param RequiredPhoneCodeRequest $request
     *
     * @return RequiredPhoneCodeResponse
     */
    public function requiredPhoneCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->requiredPhoneCodeWithOptions($request, $runtime);
    }

    /**
     * Sends card messages to multiple recipients in a batch.
     *
     * @remarks
     * - Sending card messages is a billable operation. You are not charged if the card message fails to be sent or rendered. For more information, see [Multimedia message pricing](https://help.aliyun.com/document_detail/437951.html).
     * - Card messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213219fcSn2Ykj#section-81n-72q-ybm).
     * - Set the timeout period for card messages to 3 seconds or more. If a timeout failure occurs, check the receipt status before deciding whether to retry. Do not enable the SDK retry logic when calling this operation. Otherwise, the message may be sent multiple times. For more information about timeout and retry settings, see [Timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [Retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - Domestic messages, international messages, and multimedia messages do not support idempotence. Implement idempotence control to prevent duplicate operations caused by multiple retries.
     * - Before sending card messages, add a card message template and ensure it passes the review. This operation verifies whether the phone number supports card messages. If the phone number does not support card messages, you can configure fallback to digital messages or text messages to improve the delivery rate.
     * - When sending card messages in a batch, each phone number can use a different signature and a different fallback. You can send card messages to up to 100 phone numbers in a single request.
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - SendBatchCardSmsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendBatchCardSmsResponse
     *
     * @param SendBatchCardSmsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return SendBatchCardSmsResponse
     */
    public function sendBatchCardSmsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cardTemplateCode) {
            @$query['CardTemplateCode'] = $request->cardTemplateCode;
        }

        if (null !== $request->cardTemplateParamJson) {
            @$query['CardTemplateParamJson'] = $request->cardTemplateParamJson;
        }

        if (null !== $request->digitalTemplateCode) {
            @$query['DigitalTemplateCode'] = $request->digitalTemplateCode;
        }

        if (null !== $request->digitalTemplateParamJson) {
            @$query['DigitalTemplateParamJson'] = $request->digitalTemplateParamJson;
        }

        if (null !== $request->fallbackType) {
            @$query['FallbackType'] = $request->fallbackType;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->phoneNumberJson) {
            @$query['PhoneNumberJson'] = $request->phoneNumberJson;
        }

        if (null !== $request->signNameJson) {
            @$query['SignNameJson'] = $request->signNameJson;
        }

        if (null !== $request->smsTemplateCode) {
            @$query['SmsTemplateCode'] = $request->smsTemplateCode;
        }

        if (null !== $request->smsTemplateParamJson) {
            @$query['SmsTemplateParamJson'] = $request->smsTemplateParamJson;
        }

        if (null !== $request->smsUpExtendCodeJson) {
            @$query['SmsUpExtendCodeJson'] = $request->smsUpExtendCodeJson;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateParamJson) {
            @$query['TemplateParamJson'] = $request->templateParamJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendBatchCardSms',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendBatchCardSmsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends card messages to multiple recipients in a batch.
     *
     * @remarks
     * - Sending card messages is a billable operation. You are not charged if the card message fails to be sent or rendered. For more information, see [Multimedia message pricing](https://help.aliyun.com/document_detail/437951.html).
     * - Card messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213219fcSn2Ykj#section-81n-72q-ybm).
     * - Set the timeout period for card messages to 3 seconds or more. If a timeout failure occurs, check the receipt status before deciding whether to retry. Do not enable the SDK retry logic when calling this operation. Otherwise, the message may be sent multiple times. For more information about timeout and retry settings, see [Timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [Retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - Domestic messages, international messages, and multimedia messages do not support idempotence. Implement idempotence control to prevent duplicate operations caused by multiple retries.
     * - Before sending card messages, add a card message template and ensure it passes the review. This operation verifies whether the phone number supports card messages. If the phone number does not support card messages, you can configure fallback to digital messages or text messages to improve the delivery rate.
     * - When sending card messages in a batch, each phone number can use a different signature and a different fallback. You can send card messages to up to 100 phone numbers in a single request.
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - SendBatchCardSmsRequest
     *
     * @returns SendBatchCardSmsResponse
     *
     * @param SendBatchCardSmsRequest $request
     *
     * @return SendBatchCardSmsResponse
     */
    public function sendBatchCardSms($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendBatchCardSmsWithOptions($request, $runtime);
    }

    /**
     * This operation sends messages to different phone numbers using a single template, with different signatures and template variables for each recipient.
     *
     * @remarks
     * ### Basic information
     * - You can send messages to a maximum of 100 phone numbers in a single call.
     * - The global [endpoint](https://help.aliyun.com/document_detail/419270.html) is `dysmsapi.aliyuncs.com`. For a list of region-specific endpoints, see [Endpoints](https://help.aliyun.com/document_detail/419270.html).
     * ### API calls
     * - We recommend calling this operation using an SDK. For more information, see [Make your first API call](https://help.aliyun.com/document_detail/2841024.html).
     * - To send messages from the console, see [Send group messages](https://help.aliyun.com/document_detail/108266.html).
     * - To build your own API requests, see [V3 request body and signature mechanism](https://help.aliyun.com/document_detail/2593177.html).
     * ### Usage notes
     * - For domestic SMS, we recommend setting the timeout period to 1 second or longer. If a timeout occurs, check the delivery receipt status before you retry the request. For more information about timeout and retry settings, see [timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - This operation does not support idempotence for domestic SMS, international SMS, or Multimedia Messaging Service (MMS) messages. You must implement your own idempotence controls to prevent duplicate operations caused by multiple retries.
     * - This is a billable operation. For domestic SMS, you are charged based on the delivery receipt status from the carrier. You are not charged for messages that are successfully submitted but fail carrier delivery. For more information, see [Billing overview](https://help.aliyun.com/document_detail/44340.html).
     *   >Warning:
     *   Batch message delivery may be delayed due to system capacity limits. For time-sensitive messages, such as verification codes or alert notifications, use the SendSms operation to send messages individually.
     *
     * ### QPS limit
     * The Queries Per Second (QPS) limit for a single user is 5,000. Calls that exceed this limit are throttled. Plan your usage accordingly.
     *
     * @param request - SendBatchSmsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendBatchSmsResponse
     *
     * @param SendBatchSmsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return SendBatchSmsResponse
     */
    public function sendBatchSmsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        $body = [];
        if (null !== $request->phoneNumberJson) {
            @$body['PhoneNumberJson'] = $request->phoneNumberJson;
        }

        if (null !== $request->signNameJson) {
            @$body['SignNameJson'] = $request->signNameJson;
        }

        if (null !== $request->smsUpExtendCodeJson) {
            @$body['SmsUpExtendCodeJson'] = $request->smsUpExtendCodeJson;
        }

        if (null !== $request->templateParamJson) {
            @$body['TemplateParamJson'] = $request->templateParamJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendBatchSms',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendBatchSmsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This operation sends messages to different phone numbers using a single template, with different signatures and template variables for each recipient.
     *
     * @remarks
     * ### Basic information
     * - You can send messages to a maximum of 100 phone numbers in a single call.
     * - The global [endpoint](https://help.aliyun.com/document_detail/419270.html) is `dysmsapi.aliyuncs.com`. For a list of region-specific endpoints, see [Endpoints](https://help.aliyun.com/document_detail/419270.html).
     * ### API calls
     * - We recommend calling this operation using an SDK. For more information, see [Make your first API call](https://help.aliyun.com/document_detail/2841024.html).
     * - To send messages from the console, see [Send group messages](https://help.aliyun.com/document_detail/108266.html).
     * - To build your own API requests, see [V3 request body and signature mechanism](https://help.aliyun.com/document_detail/2593177.html).
     * ### Usage notes
     * - For domestic SMS, we recommend setting the timeout period to 1 second or longer. If a timeout occurs, check the delivery receipt status before you retry the request. For more information about timeout and retry settings, see [timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - This operation does not support idempotence for domestic SMS, international SMS, or Multimedia Messaging Service (MMS) messages. You must implement your own idempotence controls to prevent duplicate operations caused by multiple retries.
     * - This is a billable operation. For domestic SMS, you are charged based on the delivery receipt status from the carrier. You are not charged for messages that are successfully submitted but fail carrier delivery. For more information, see [Billing overview](https://help.aliyun.com/document_detail/44340.html).
     *   >Warning:
     *   Batch message delivery may be delayed due to system capacity limits. For time-sensitive messages, such as verification codes or alert notifications, use the SendSms operation to send messages individually.
     *
     * ### QPS limit
     * The Queries Per Second (QPS) limit for a single user is 5,000. Calls that exceed this limit are throttled. Plan your usage accordingly.
     *
     * @param request - SendBatchSmsRequest
     *
     * @returns SendBatchSmsResponse
     *
     * @param SendBatchSmsRequest $request
     *
     * @return SendBatchSmsResponse
     */
    public function sendBatchSms($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendBatchSmsWithOptions($request, $runtime);
    }

    /**
     * Sends a card short message.
     *
     * @remarks
     * - Sending card short messages is a billable operation. You are not charged if the card short message fails to be sent or rendered. For more information, see [Multimedia message pricing](https://help.aliyun.com/document_detail/437951.html).
     * - Card short messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213219fcSn2Ykj#section-81n-72q-ybm).
     * - Set the timeout period for card short messages to 3 seconds or more. If a timeout failure occurs, check the receipt status before deciding whether to retry. Do not enable the SDK retry logic when calling this operation. Otherwise, the message may be sent multiple times. For more information about timeout and retry settings, see [Timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [Retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - Domestic messages, international messages, and multimedia messages do not support idempotence. Implement idempotence control to prevent duplicate operations caused by multiple retries.
     * - Before sending a card short message, add a card short message template and ensure that the template passes the review. This operation verifies whether the phone number supports card short messages. If the phone number does not support card short messages, you can specify whether to fall back to a digital short message or a text short message to improve the delivery rate.
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - SendCardSmsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendCardSmsResponse
     *
     * @param SendCardSmsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return SendCardSmsResponse
     */
    public function sendCardSmsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cardObjects) {
            @$query['CardObjects'] = $request->cardObjects;
        }

        if (null !== $request->cardTemplateCode) {
            @$query['CardTemplateCode'] = $request->cardTemplateCode;
        }

        if (null !== $request->digitalTemplateCode) {
            @$query['DigitalTemplateCode'] = $request->digitalTemplateCode;
        }

        if (null !== $request->digitalTemplateParam) {
            @$query['DigitalTemplateParam'] = $request->digitalTemplateParam;
        }

        if (null !== $request->fallbackType) {
            @$query['FallbackType'] = $request->fallbackType;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->smsTemplateCode) {
            @$query['SmsTemplateCode'] = $request->smsTemplateCode;
        }

        if (null !== $request->smsTemplateParam) {
            @$query['SmsTemplateParam'] = $request->smsTemplateParam;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendCardSms',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendCardSmsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a card short message.
     *
     * @remarks
     * - Sending card short messages is a billable operation. You are not charged if the card short message fails to be sent or rendered. For more information, see [Multimedia message pricing](https://help.aliyun.com/document_detail/437951.html).
     * - Card short messages are currently in the internal invitation phase. Contact your Alibaba Cloud account manager to apply for activation or contact [Alibaba Cloud pre-sales consultation](https://help.aliyun.com/document_detail/464625.html?spm=a2c4g.11186623.0.0.213219fcSn2Ykj#section-81n-72q-ybm).
     * - Set the timeout period for card short messages to 3 seconds or more. If a timeout failure occurs, check the receipt status before deciding whether to retry. Do not enable the SDK retry logic when calling this operation. Otherwise, the message may be sent multiple times. For more information about timeout and retry settings, see [Timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [Retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - Domestic messages, international messages, and multimedia messages do not support idempotence. Implement idempotence control to prevent duplicate operations caused by multiple retries.
     * - Before sending a card short message, add a card short message template and ensure that the template passes the review. This operation verifies whether the phone number supports card short messages. If the phone number does not support card short messages, you can specify whether to fall back to a digital short message or a text short message to improve the delivery rate.
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - SendCardSmsRequest
     *
     * @returns SendCardSmsResponse
     *
     * @param SendCardSmsRequest $request
     *
     * @return SendCardSmsResponse
     */
    public function sendCardSms($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendCardSmsWithOptions($request, $runtime);
    }

    /**
     * 发送物流短信
     *
     * @param request - SendLogisticsSmsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendLogisticsSmsResponse
     *
     * @param SendLogisticsSmsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return SendLogisticsSmsResponse
     */
    public function sendLogisticsSmsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expressCompanyCode) {
            @$query['ExpressCompanyCode'] = $request->expressCompanyCode;
        }

        if (null !== $request->mailNo) {
            @$query['MailNo'] = $request->mailNo;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->platformCompanyCode) {
            @$query['PlatformCompanyCode'] = $request->platformCompanyCode;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateParam) {
            @$query['TemplateParam'] = $request->templateParam;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendLogisticsSms',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendLogisticsSmsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 发送物流短信
     *
     * @param request - SendLogisticsSmsRequest
     *
     * @returns SendLogisticsSmsResponse
     *
     * @param SendLogisticsSmsRequest $request
     *
     * @return SendLogisticsSmsResponse
     */
    public function sendLogisticsSms($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendLogisticsSmsWithOptions($request, $runtime);
    }

    /**
     * Sends an initial outbound 5G message.
     *
     * @remarks
     * ### Before you begin
     * - You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have created a 5G message template by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation, and the template has been approved.
     * ### Usage notes
     * - Supports sending 5G message templates such as plain text and rich media cards.
     * - Initial outbound messages do not need to be associated with an inbound message ID.
     * - If the terminal does not support 5G messages, the message automatically falls back to a text message.
     * - Delivery results are pushed through receipt messages, which carry the BizId and OutId.
     * ### Supported scope
     * - Supported carriers: China Mobile, China Unicom, and China Telecom.
     * - Supported terminals: Requires support from the terminal operating system or SMS app, and the corresponding switches must be enabled. Supported terminal operating systems and SMS apps include:
     *   - iPhone 11 and later, with iOS 18.1 and later.
     *   - Huawei HarmonyOS 2.0, or EMUI 9.0 to 11.0, with Messages app version 11.1.0.551 and later.
     *   - Xiaomi 2 to 15, with SMS app version 12.3.2.7.
     *   - Honor Magic OS or Magic UI 4.0 and later, with Smart SMS plugin 8.0.1.300 and later.
     *   - vivo Android 7.0 and later, FuntouchOS or OriginOS, with Quick App framework version 1.09.40900 and later, and SMS app 6.0.0 and later.
     *   - OPPO ColorOS 11 and later, or ColorOS 7.0 and later with Android 10 to 11, Quick App 5.7 and later, and SMS app 5.17 and later.
     *   - Samsung OneUI 4.1 and later, with SMS app 13.2.20.13.
     * - Mobile terminals must also enable switches for 5G, RCS messaging, smart SMS recognition, rich text SMS, smart information services, and information card display based on the device model.
     * ### QPS limits
     * - The QPS limit for a single user calling this operation is 1,000 requests per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     * - The maximum message sending rate is 300 messages per second. Messages that exceed the maximum sending rate are queued and sent one by one.
     *
     * @param request - SendRCSRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendRCSResponse
     *
     * @param SendRCSRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return SendRCSResponse
     */
    public function sendRCSWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fallbackStrategy) {
            @$query['FallbackStrategy'] = $request->fallbackStrategy;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->phoneNumbers) {
            @$query['PhoneNumbers'] = $request->phoneNumbers;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateParam) {
            @$query['TemplateParam'] = $request->templateParam;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendRCS',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendRCSResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends an initial outbound 5G message.
     *
     * @remarks
     * ### Before you begin
     * - You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have created a 5G message template by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation, and the template has been approved.
     * ### Usage notes
     * - Supports sending 5G message templates such as plain text and rich media cards.
     * - Initial outbound messages do not need to be associated with an inbound message ID.
     * - If the terminal does not support 5G messages, the message automatically falls back to a text message.
     * - Delivery results are pushed through receipt messages, which carry the BizId and OutId.
     * ### Supported scope
     * - Supported carriers: China Mobile, China Unicom, and China Telecom.
     * - Supported terminals: Requires support from the terminal operating system or SMS app, and the corresponding switches must be enabled. Supported terminal operating systems and SMS apps include:
     *   - iPhone 11 and later, with iOS 18.1 and later.
     *   - Huawei HarmonyOS 2.0, or EMUI 9.0 to 11.0, with Messages app version 11.1.0.551 and later.
     *   - Xiaomi 2 to 15, with SMS app version 12.3.2.7.
     *   - Honor Magic OS or Magic UI 4.0 and later, with Smart SMS plugin 8.0.1.300 and later.
     *   - vivo Android 7.0 and later, FuntouchOS or OriginOS, with Quick App framework version 1.09.40900 and later, and SMS app 6.0.0 and later.
     *   - OPPO ColorOS 11 and later, or ColorOS 7.0 and later with Android 10 to 11, Quick App 5.7 and later, and SMS app 5.17 and later.
     *   - Samsung OneUI 4.1 and later, with SMS app 13.2.20.13.
     * - Mobile terminals must also enable switches for 5G, RCS messaging, smart SMS recognition, rich text SMS, smart information services, and information card display based on the device model.
     * ### QPS limits
     * - The QPS limit for a single user calling this operation is 1,000 requests per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     * - The maximum message sending rate is 300 messages per second. Messages that exceed the maximum sending rate are queued and sent one by one.
     *
     * @param request - SendRCSRequest
     *
     * @returns SendRCSResponse
     *
     * @param SendRCSRequest $request
     *
     * @return SendRCSResponse
     */
    public function sendRCS($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendRCSWithOptions($request, $runtime);
    }

    /**
     * Sends an interactive downstream 5G message to reply to an upstream message from a user.
     *
     * @remarks
     * ### Before you begin
     * - You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have created a 5G message template by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation, and the template has been approved.
     * - You have received the upstream message receipt from the user and obtained the rcs_id from the receipt.
     * ### Usage notes
     * - An interactive downstream message must be associated with the RcsID of the user\\"s upstream message.
     * - You can only specify the rcs_id of the user\\"s upstream message for InReplyToRcsID. Do not specify the ID of a downstream message.
     * - The sending result is pushed through a receipt message. The receipt contains BizId and OutId.
     * ### Supported scope
     * - Supported carriers: China Mobile, China Unicom, and China Telecom.
     * - Supported devices: The device operating system or SMS app must support 5G messages, and the corresponding switches must be turned on. Supported operating systems and SMS apps include:
     *   - iPhone 11 or later with iOS 18.1 or later.
     *   - Huawei HarmonyOS 2.0, or EMUI 9.0 to 11.0, with Messages app version 11.1.0.551 or later.
     *   - Xiaomi 2 to 15 with SMS app version 12.3.2.7.
     *   - Honor Magic OS or Magic UI 4.0 or later with Smart SMS plugin 8.0.1.300 or later.
     *   - vivo devices with Android 7.0 or later, running FuntouchOS or OriginOS, with Quick App framework version 1.09.40900 or later and SMS app 6.0.0 or later.
     *   - OPPO devices with ColorOS 11 or later, or ColorOS 7.0 or later with Android 10 to 11, Quick App 5.7 or later, and SMS app 5.17 or later.
     *   - Samsung devices with One UI 4.1 or later and SMS app 13.2.20.13.
     * - You must also turn on switches for 5G, RCS messages, smart SMS recognition, rich media SMS, smart information services, and information card display on the mobile device based on the device model.
     * ### QPS limits
     * - The queries per second (QPS) limit per user for this operation is 1,000. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     * - The maximum message sending rate is 300 messages per second. If the maximum rate is exceeded, messages are queued and sent one by one.
     *
     * @param request - SendRCSReplyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendRCSReplyResponse
     *
     * @param SendRCSReplyRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return SendRCSReplyResponse
     */
    public function sendRCSReplyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inReplyToRcsID) {
            @$query['InReplyToRcsID'] = $request->inReplyToRcsID;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->phoneNumbers) {
            @$query['PhoneNumbers'] = $request->phoneNumbers;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateParam) {
            @$query['TemplateParam'] = $request->templateParam;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendRCSReply',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendRCSReplyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends an interactive downstream 5G message to reply to an upstream message from a user.
     *
     * @remarks
     * ### Before you begin
     * - You have upgraded a text message signature to a 5G message signature by calling the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation.
     * - You have created a 5G message template by calling the [CreateRCSTemplate](~~CreateRCSTemplate~~) operation, and the template has been approved.
     * - You have received the upstream message receipt from the user and obtained the rcs_id from the receipt.
     * ### Usage notes
     * - An interactive downstream message must be associated with the RcsID of the user\\"s upstream message.
     * - You can only specify the rcs_id of the user\\"s upstream message for InReplyToRcsID. Do not specify the ID of a downstream message.
     * - The sending result is pushed through a receipt message. The receipt contains BizId and OutId.
     * ### Supported scope
     * - Supported carriers: China Mobile, China Unicom, and China Telecom.
     * - Supported devices: The device operating system or SMS app must support 5G messages, and the corresponding switches must be turned on. Supported operating systems and SMS apps include:
     *   - iPhone 11 or later with iOS 18.1 or later.
     *   - Huawei HarmonyOS 2.0, or EMUI 9.0 to 11.0, with Messages app version 11.1.0.551 or later.
     *   - Xiaomi 2 to 15 with SMS app version 12.3.2.7.
     *   - Honor Magic OS or Magic UI 4.0 or later with Smart SMS plugin 8.0.1.300 or later.
     *   - vivo devices with Android 7.0 or later, running FuntouchOS or OriginOS, with Quick App framework version 1.09.40900 or later and SMS app 6.0.0 or later.
     *   - OPPO devices with ColorOS 11 or later, or ColorOS 7.0 or later with Android 10 to 11, Quick App 5.7 or later, and SMS app 5.17 or later.
     *   - Samsung devices with One UI 4.1 or later and SMS app 13.2.20.13.
     * - You must also turn on switches for 5G, RCS messages, smart SMS recognition, rich media SMS, smart information services, and information card display on the mobile device based on the device model.
     * ### QPS limits
     * - The queries per second (QPS) limit per user for this operation is 1,000. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     * - The maximum message sending rate is 300 messages per second. If the maximum rate is exceeded, messages are queued and sent one by one.
     *
     * @param request - SendRCSReplyRequest
     *
     * @returns SendRCSReplyResponse
     *
     * @param SendRCSReplyRequest $request
     *
     * @return SendRCSReplyResponse
     */
    public function sendRCSReply($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendRCSReplyWithOptions($request, $runtime);
    }

    /**
     * Sends an SMS message to one or more specified mobile numbers.
     *
     * @remarks
     * Use this API to send an SMS message to a single mobile number. This API also supports sending messages with the same signature and template variables to multiple mobile numbers, up to 1,000 per request. Note that bulk sending may experience some latency. If you need to send messages with different signatures or template variables to multiple recipients, use the [SendBatchSms](https://help.aliyun.com/document_detail/419274.html) API, which supports up to 100 mobile numbers per request.
     * ### Usage notes
     * - For SMS messages sent to the Chinese mainland, we recommend setting the timeout period to 1 second or longer. If a timeout occurs, check the delivery receipt status before retrying the request. For more information about timeout and retry settings, see [Timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [Retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - This API does not support idempotence for domestic, international, or multimedia SMS messages. You must implement your own idempotence controls to prevent sending duplicate messages during retries.
     * - This is a billable API. For messages sent to the Chinese mainland, billing is based on the delivery receipt status from the carrier. You are not charged if the API call is successful but the carrier fails to deliver the message. For more information, see [Billing](https://help.aliyun.com/document_detail/44340.html).
     * ### QPS limit
     * This API has a queries per second (QPS) limit of 5,000 for each user. The system throttles calls that exceed this limit. To avoid throttling, use this API within the specified limit.
     *
     * @param request - SendSmsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendSmsResponse
     *
     * @param SendSmsRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return SendSmsResponse
     */
    public function sendSmsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumbers) {
            @$query['PhoneNumbers'] = $request->phoneNumbers;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendSms',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendSmsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends an SMS message to one or more specified mobile numbers.
     *
     * @remarks
     * Use this API to send an SMS message to a single mobile number. This API also supports sending messages with the same signature and template variables to multiple mobile numbers, up to 1,000 per request. Note that bulk sending may experience some latency. If you need to send messages with different signatures or template variables to multiple recipients, use the [SendBatchSms](https://help.aliyun.com/document_detail/419274.html) API, which supports up to 100 mobile numbers per request.
     * ### Usage notes
     * - For SMS messages sent to the Chinese mainland, we recommend setting the timeout period to 1 second or longer. If a timeout occurs, check the delivery receipt status before retrying the request. For more information about timeout and retry settings, see [Timeout mechanism](https://help.aliyun.com/document_detail/262079.html) and [Retry mechanism](https://help.aliyun.com/document_detail/262080.html).
     * - This API does not support idempotence for domestic, international, or multimedia SMS messages. You must implement your own idempotence controls to prevent sending duplicate messages during retries.
     * - This is a billable API. For messages sent to the Chinese mainland, billing is based on the delivery receipt status from the carrier. You are not charged if the API call is successful but the carrier fails to deliver the message. For more information, see [Billing](https://help.aliyun.com/document_detail/44340.html).
     * ### QPS limit
     * This API has a queries per second (QPS) limit of 5,000 for each user. The system throttles calls that exceed this limit. To avoid throttling, use this API within the specified limit.
     *
     * @param request - SendSmsRequest
     *
     * @returns SendSmsResponse
     *
     * @param SendSmsRequest $request
     *
     * @return SendSmsResponse
     */
    public function sendSms($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendSmsWithOptions($request, $runtime);
    }

    /**
     * Sends a test verification code SMS message.
     *
     * @param request - SendTestVerificationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendTestVerificationResponse
     *
     * @param SendTestVerificationRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SendTestVerificationResponse
     */
    public function sendTestVerificationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->phone) {
            @$query['Phone'] = $request->phone;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendTestVerification',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendTestVerificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a test verification code SMS message.
     *
     * @param request - SendTestVerificationRequest
     *
     * @returns SendTestVerificationResponse
     *
     * @param SendTestVerificationRequest $request
     *
     * @return SendTestVerificationResponse
     */
    public function sendTestVerification($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendTestVerificationWithOptions($request, $runtime);
    }

    /**
     * Reports the delivery status of each message (by MessageId) to the Alibaba Cloud international SMS platform.
     *
     * @remarks
     * Metric description:
     * - OTP send volume: The number of verification codes sent.
     * - OTP conversion volume: The number of verification codes converted. (The user successfully receives the verification code and reports it back.)
     * Conversion rate = OTP conversion volume / OTP send volume.
     * > The conversion rate feedback feature is somewhat intrusive to your business system. To prevent jitter in conversion rate API calls from affecting your business logic, consider the following:  - Use an asynchronous mode (such as a queue or event-driven approach) to call the API.  - Add a degradable solution to protect your business logic (such as manual degradation or automatic degradation using a circuit breaker).
     *
     * @param request - SmsConversionIntlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SmsConversionIntlResponse
     *
     * @param SmsConversionIntlRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SmsConversionIntlResponse
     */
    public function smsConversionIntlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversionTime) {
            @$query['ConversionTime'] = $request->conversionTime;
        }

        if (null !== $request->delivered) {
            @$query['Delivered'] = $request->delivered;
        }

        if (null !== $request->messageId) {
            @$query['MessageId'] = $request->messageId;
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
            'action' => 'SmsConversionIntl',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SmsConversionIntlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports the delivery status of each message (by MessageId) to the Alibaba Cloud international SMS platform.
     *
     * @remarks
     * Metric description:
     * - OTP send volume: The number of verification codes sent.
     * - OTP conversion volume: The number of verification codes converted. (The user successfully receives the verification code and reports it back.)
     * Conversion rate = OTP conversion volume / OTP send volume.
     * > The conversion rate feedback feature is somewhat intrusive to your business system. To prevent jitter in conversion rate API calls from affecting your business logic, consider the following:  - Use an asynchronous mode (such as a queue or event-driven approach) to call the API.  - Add a degradable solution to protect your business logic (such as manual degradation or automatic degradation using a circuit breaker).
     *
     * @param request - SmsConversionIntlRequest
     *
     * @returns SmsConversionIntlResponse
     *
     * @param SmsConversionIntlRequest $request
     *
     * @return SmsConversionIntlResponse
     */
    public function smsConversionIntl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->smsConversionIntlWithOptions($request, $runtime);
    }

    /**
     * Applies for an SMS qualification. According to the real-name registration requirements of the Ministry of Industry and Information Technology (MIIT) and carriers, qualification certificate information of the signature owner is required for domestic SMS messages. Apply for an SMS qualification before applying for signatures and templates.
     *
     * @remarks
     * - Before submitting an application, read the [Qualification material instructions](https://help.aliyun.com/document_detail/2384377.html) and prepare the relevant qualification materials.
     * - Currently, only users who have completed **verify your identity - Enterprise account** can use the API to apply for SMS qualifications. If your current Alibaba Cloud account has completed **verify your identity - Individual account**, apply for qualifications through the SMS Service [console](https://dysms.console.aliyun.com/domestic/text/qualification/add), or [upgrade to verify your identity - Enterprise account](https://help.aliyun.com/document_detail/37178.html). [View my account verification type](https://myaccount.console.aliyun.com/cert-info)
     * - Batch applications for SMS qualifications are not supported. Leave an interval of at least 5 seconds between applications.
     *
     * @param tmpReq - SubmitSmsQualificationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitSmsQualificationResponse
     *
     * @param SubmitSmsQualificationRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return SubmitSmsQualificationResponse
     */
    public function submitSmsQualificationWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SubmitSmsQualificationShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->businessLicensePics) {
            $request->businessLicensePicsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->businessLicensePics, 'BusinessLicensePics', 'json');
        }

        if (null !== $tmpReq->otherFiles) {
            $request->otherFilesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->otherFiles, 'OtherFiles', 'json');
        }

        $query = [];
        if (null !== $request->adminIDCardExpDate) {
            @$query['AdminIDCardExpDate'] = $request->adminIDCardExpDate;
        }

        if (null !== $request->adminIDCardFrontFace) {
            @$query['AdminIDCardFrontFace'] = $request->adminIDCardFrontFace;
        }

        if (null !== $request->adminIDCardNo) {
            @$query['AdminIDCardNo'] = $request->adminIDCardNo;
        }

        if (null !== $request->adminIDCardPic) {
            @$query['AdminIDCardPic'] = $request->adminIDCardPic;
        }

        if (null !== $request->adminIDCardType) {
            @$query['AdminIDCardType'] = $request->adminIDCardType;
        }

        if (null !== $request->adminName) {
            @$query['AdminName'] = $request->adminName;
        }

        if (null !== $request->adminPhoneNo) {
            @$query['AdminPhoneNo'] = $request->adminPhoneNo;
        }

        if (null !== $request->businessLicensePicsShrink) {
            @$query['BusinessLicensePics'] = $request->businessLicensePicsShrink;
        }

        if (null !== $request->bussinessLicenseExpDate) {
            @$query['BussinessLicenseExpDate'] = $request->bussinessLicenseExpDate;
        }

        if (null !== $request->certifyCode) {
            @$query['CertifyCode'] = $request->certifyCode;
        }

        if (null !== $request->companyName) {
            @$query['CompanyName'] = $request->companyName;
        }

        if (null !== $request->companyType) {
            @$query['CompanyType'] = $request->companyType;
        }

        if (null !== $request->legalPersonIDCardNo) {
            @$query['LegalPersonIDCardNo'] = $request->legalPersonIDCardNo;
        }

        if (null !== $request->legalPersonIDCardType) {
            @$query['LegalPersonIDCardType'] = $request->legalPersonIDCardType;
        }

        if (null !== $request->legalPersonIdCardBackSide) {
            @$query['LegalPersonIdCardBackSide'] = $request->legalPersonIdCardBackSide;
        }

        if (null !== $request->legalPersonIdCardEffTime) {
            @$query['LegalPersonIdCardEffTime'] = $request->legalPersonIdCardEffTime;
        }

        if (null !== $request->legalPersonIdCardFrontSide) {
            @$query['LegalPersonIdCardFrontSide'] = $request->legalPersonIdCardFrontSide;
        }

        if (null !== $request->legalPersonName) {
            @$query['LegalPersonName'] = $request->legalPersonName;
        }

        if (null !== $request->organizationCode) {
            @$query['OrganizationCode'] = $request->organizationCode;
        }

        if (null !== $request->otherFilesShrink) {
            @$query['OtherFiles'] = $request->otherFilesShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationName) {
            @$query['QualificationName'] = $request->qualificationName;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->useBySelf) {
            @$query['UseBySelf'] = $request->useBySelf;
        }

        if (null !== $request->whetherShare) {
            @$query['WhetherShare'] = $request->whetherShare;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitSmsQualification',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitSmsQualificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for an SMS qualification. According to the real-name registration requirements of the Ministry of Industry and Information Technology (MIIT) and carriers, qualification certificate information of the signature owner is required for domestic SMS messages. Apply for an SMS qualification before applying for signatures and templates.
     *
     * @remarks
     * - Before submitting an application, read the [Qualification material instructions](https://help.aliyun.com/document_detail/2384377.html) and prepare the relevant qualification materials.
     * - Currently, only users who have completed **verify your identity - Enterprise account** can use the API to apply for SMS qualifications. If your current Alibaba Cloud account has completed **verify your identity - Individual account**, apply for qualifications through the SMS Service [console](https://dysms.console.aliyun.com/domestic/text/qualification/add), or [upgrade to verify your identity - Enterprise account](https://help.aliyun.com/document_detail/37178.html). [View my account verification type](https://myaccount.console.aliyun.com/cert-info)
     * - Batch applications for SMS qualifications are not supported. Leave an interval of at least 5 seconds between applications.
     *
     * @param request - SubmitSmsQualificationRequest
     *
     * @returns SubmitSmsQualificationResponse
     *
     * @param SubmitSmsQualificationRequest $request
     *
     * @return SubmitSmsQualificationResponse
     */
    public function submitSmsQualification($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitSmsQualificationWithOptions($request, $runtime);
    }

    /**
     * Tags can mark resources, allowing enterprises or individuals to categorize templates of the same type for easier search and resource aggregation. Calls this operation to attach tags to SMS templates.
     *
     * @remarks
     * - Each template can have up to 20 tags attached.
     * - Tag keys must be unique for the same template. If two tags with the same key but different values are set for a template, the new value overwrites the old value.
     * - This feature applies only to China site domestic text messages of Short Message Service.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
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
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->prodCode) {
            @$query['ProdCode'] = $request->prodCode;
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
            'action' => 'TagResources',
            'version' => '2017-05-25',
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
     * Tags can mark resources, allowing enterprises or individuals to categorize templates of the same type for easier search and resource aggregation. Calls this operation to attach tags to SMS templates.
     *
     * @remarks
     * - Each template can have up to 20 tags attached.
     * - Tag keys must be unique for the same template. If two tags with the same key but different values are set for a template, the new value overwrites the old value.
     * - This feature applies only to China site domestic text messages of Short Message Service.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. If this limit is exceeded, the API call is throttled, which may affect your business. Call this operation appropriately.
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
     * Tags can mark resources, allowing enterprises or individuals to categorize templates of the same type for easier search and resource aggregation. If a template is no longer applicable to its currently bound tags, you can unbind the tags from the template. You can delete a single tag or delete tags in batches.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit per user for this operation is 50 calls per second. If the limit is exceeded, API calls will be throttled, which may affect your business. Please call the operation reasonably.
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

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->prodCode) {
            @$query['ProdCode'] = $request->prodCode;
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

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2017-05-25',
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
     * Tags can mark resources, allowing enterprises or individuals to categorize templates of the same type for easier search and resource aggregation. If a template is no longer applicable to its currently bound tags, you can unbind the tags from the template. You can delete a single tag or delete tags in batches.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit per user for this operation is 50 calls per second. If the limit is exceeded, API calls will be throttled, which may affect your business. Please call the operation reasonably.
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
     * 修改验证码签名.
     *
     * @param request - UpdateExtCodeSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateExtCodeSignResponse
     *
     * @param UpdateExtCodeSignRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateExtCodeSignResponse
     */
    public function updateExtCodeSignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->existExtCode) {
            @$query['ExistExtCode'] = $request->existExtCode;
        }

        if (null !== $request->newExtCode) {
            @$query['NewExtCode'] = $request->newExtCode;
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

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateExtCodeSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateExtCodeSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 修改验证码签名.
     *
     * @param request - UpdateExtCodeSignRequest
     *
     * @returns UpdateExtCodeSignResponse
     *
     * @param UpdateExtCodeSignRequest $request
     *
     * @return UpdateExtCodeSignResponse
     */
    public function updateExtCodeSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateExtCodeSignWithOptions($request, $runtime);
    }

    /**
     * Modifies the signature information of an existing 5G message signature.
     *
     * @remarks
     * ## Before you begin
     * Use the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation to upgrade a text SMS signature to a 5G message signature.
     * ## Instructions
     * - The edited signature information is resubmitted for review and takes effect after approval.
     * - The signature name SignName cannot be modified. It is used only to locate the 5G signature to edit.
     * ### QPS limit
     * The QPS limit for this operation is 50 calls per second per user. Requests that exceed this limit are throttled. Use this operation responsibly.
     *
     * @param request - UpdateRCSSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRCSSignatureResponse
     *
     * @param UpdateRCSSignatureRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateRCSSignatureResponse
     */
    public function updateRCSSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->latitude) {
            @$query['Latitude'] = $request->latitude;
        }

        if (null !== $request->logo) {
            @$query['Logo'] = $request->logo;
        }

        if (null !== $request->longitude) {
            @$query['Longitude'] = $request->longitude;
        }

        if (null !== $request->officeAddress) {
            @$query['OfficeAddress'] = $request->officeAddress;
        }

        if (null !== $request->serviceEmail) {
            @$query['ServiceEmail'] = $request->serviceEmail;
        }

        if (null !== $request->servicePhone) {
            @$query['ServicePhone'] = $request->servicePhone;
        }

        if (null !== $request->serviceTerms) {
            @$query['ServiceTerms'] = $request->serviceTerms;
        }

        if (null !== $request->serviceWebsite) {
            @$query['ServiceWebsite'] = $request->serviceWebsite;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateRCSSignature',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateRCSSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the signature information of an existing 5G message signature.
     *
     * @remarks
     * ## Before you begin
     * Use the [UpgradeToRCSSignature](~~UpgradeToRCSSignature~~) operation to upgrade a text SMS signature to a 5G message signature.
     * ## Instructions
     * - The edited signature information is resubmitted for review and takes effect after approval.
     * - The signature name SignName cannot be modified. It is used only to locate the 5G signature to edit.
     * ### QPS limit
     * The QPS limit for this operation is 50 calls per second per user. Requests that exceed this limit are throttled. Use this operation responsibly.
     *
     * @param request - UpdateRCSSignatureRequest
     *
     * @returns UpdateRCSSignatureResponse
     *
     * @param UpdateRCSSignatureRequest $request
     *
     * @return UpdateRCSSignatureResponse
     */
    public function updateRCSSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateRCSSignatureWithOptions($request, $runtime);
    }

    /**
     * Submits a modification request to update SMS qualification information. The qualification re-enters the review process after submission.
     *
     * @remarks
     * - Qualifications under review cannot be modified. Wait for the review process to finish or [withdraw the application](https://dysms.console.aliyun.com/domestic/text/qualification) in the Short Message Service console before making modifications.
     * - Modified SMS qualifications **must be reviewed again** (including approved qualifications). Upload materials that meet the specifications according to the [qualification material instructions](https://help.aliyun.com/document_detail/2384377.html).
     * - You **cannot modify** the qualification name, application purpose, or unified social credit code.
     * - Batch modification of SMS qualifications is not supported. Leave an interval of at least 5 seconds between modifications.
     *
     * @param tmpReq - UpdateSmsQualificationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSmsQualificationResponse
     *
     * @param UpdateSmsQualificationRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateSmsQualificationResponse
     */
    public function updateSmsQualificationWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateSmsQualificationShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->businessLicensePics) {
            $request->businessLicensePicsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->businessLicensePics, 'BusinessLicensePics', 'json');
        }

        if (null !== $tmpReq->otherFiles) {
            $request->otherFilesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->otherFiles, 'OtherFiles', 'json');
        }

        $query = [];
        if (null !== $request->adminIDCardExpDate) {
            @$query['AdminIDCardExpDate'] = $request->adminIDCardExpDate;
        }

        if (null !== $request->adminIDCardFrontFace) {
            @$query['AdminIDCardFrontFace'] = $request->adminIDCardFrontFace;
        }

        if (null !== $request->adminIDCardNo) {
            @$query['AdminIDCardNo'] = $request->adminIDCardNo;
        }

        if (null !== $request->adminIDCardPic) {
            @$query['AdminIDCardPic'] = $request->adminIDCardPic;
        }

        if (null !== $request->adminIDCardType) {
            @$query['AdminIDCardType'] = $request->adminIDCardType;
        }

        if (null !== $request->adminName) {
            @$query['AdminName'] = $request->adminName;
        }

        if (null !== $request->adminPhoneNo) {
            @$query['AdminPhoneNo'] = $request->adminPhoneNo;
        }

        if (null !== $request->businessLicensePicsShrink) {
            @$query['BusinessLicensePics'] = $request->businessLicensePicsShrink;
        }

        if (null !== $request->bussinessLicenseExpDate) {
            @$query['BussinessLicenseExpDate'] = $request->bussinessLicenseExpDate;
        }

        if (null !== $request->certifyCode) {
            @$query['CertifyCode'] = $request->certifyCode;
        }

        if (null !== $request->companyName) {
            @$query['CompanyName'] = $request->companyName;
        }

        if (null !== $request->legalPersonIDCardNo) {
            @$query['LegalPersonIDCardNo'] = $request->legalPersonIDCardNo;
        }

        if (null !== $request->legalPersonIDCardType) {
            @$query['LegalPersonIDCardType'] = $request->legalPersonIDCardType;
        }

        if (null !== $request->legalPersonIdCardBackSide) {
            @$query['LegalPersonIdCardBackSide'] = $request->legalPersonIdCardBackSide;
        }

        if (null !== $request->legalPersonIdCardEffTime) {
            @$query['LegalPersonIdCardEffTime'] = $request->legalPersonIdCardEffTime;
        }

        if (null !== $request->legalPersonIdCardFrontSide) {
            @$query['LegalPersonIdCardFrontSide'] = $request->legalPersonIdCardFrontSide;
        }

        if (null !== $request->legalPersonName) {
            @$query['LegalPersonName'] = $request->legalPersonName;
        }

        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        if (null !== $request->otherFilesShrink) {
            @$query['OtherFiles'] = $request->otherFilesShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationGroupId) {
            @$query['QualificationGroupId'] = $request->qualificationGroupId;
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
            'action' => 'UpdateSmsQualification',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSmsQualificationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a modification request to update SMS qualification information. The qualification re-enters the review process after submission.
     *
     * @remarks
     * - Qualifications under review cannot be modified. Wait for the review process to finish or [withdraw the application](https://dysms.console.aliyun.com/domestic/text/qualification) in the Short Message Service console before making modifications.
     * - Modified SMS qualifications **must be reviewed again** (including approved qualifications). Upload materials that meet the specifications according to the [qualification material instructions](https://help.aliyun.com/document_detail/2384377.html).
     * - You **cannot modify** the qualification name, application purpose, or unified social credit code.
     * - Batch modification of SMS qualifications is not supported. Leave an interval of at least 5 seconds between modifications.
     *
     * @param request - UpdateSmsQualificationRequest
     *
     * @returns UpdateSmsQualificationResponse
     *
     * @param UpdateSmsQualificationRequest $request
     *
     * @return UpdateSmsQualificationResponse
     */
    public function updateSmsQualification($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSmsQualificationWithOptions($request, $runtime);
    }

    /**
     * Modifies SMS signatures that have failed the review or have been approved. After the modification, an autocommit is performed to commit the signature for review, and the signature enters the pending review state.
     *
     * @remarks
     * - For details about the changes between the new and original API operations, see [Announcement on updating the signature and template API operations of Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - You can modify signatures that **failed the review** or **have been approved**. For more information, see [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html). Call this API operation to modify the signature and resubmit it for review.
     * - This API operation does not support editing the name of a signature that **failed the review**. To edit the name, go to the console. [Short Message Service signature console](https://dysms.console.aliyun.com/domestic/text/sign).
     * - Signature information applied for through API operations is synchronized to the Short Message Service console. For related operations on signatures in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     *
     * @param tmpReq - UpdateSmsSignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSmsSignResponse
     *
     * @param UpdateSmsSignRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateSmsSignResponse
     */
    public function updateSmsSignWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateSmsSignShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->moreData) {
            $request->moreDataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->moreData, 'MoreData', 'json');
        }

        $query = [];
        if (null !== $request->appIcpRecordId) {
            @$query['AppIcpRecordId'] = $request->appIcpRecordId;
        }

        if (null !== $request->applySceneContent) {
            @$query['ApplySceneContent'] = $request->applySceneContent;
        }

        if (null !== $request->authorizationLetterId) {
            @$query['AuthorizationLetterId'] = $request->authorizationLetterId;
        }

        if (null !== $request->moreDataShrink) {
            @$query['MoreData'] = $request->moreDataShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->qualificationId) {
            @$query['QualificationId'] = $request->qualificationId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        if (null !== $request->signSource) {
            @$query['SignSource'] = $request->signSource;
        }

        if (null !== $request->signType) {
            @$query['SignType'] = $request->signType;
        }

        if (null !== $request->thirdParty) {
            @$query['ThirdParty'] = $request->thirdParty;
        }

        if (null !== $request->trademarkId) {
            @$query['TrademarkId'] = $request->trademarkId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateSmsSign',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSmsSignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies SMS signatures that have failed the review or have been approved. After the modification, an autocommit is performed to commit the signature for review, and the signature enters the pending review state.
     *
     * @remarks
     * - For details about the changes between the new and original API operations, see [Announcement on updating the signature and template API operations of Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - You can modify signatures that **failed the review** or **have been approved**. For more information, see [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html). Call this API operation to modify the signature and resubmit it for review.
     * - This API operation does not support editing the name of a signature that **failed the review**. To edit the name, go to the console. [Short Message Service signature console](https://dysms.console.aliyun.com/domestic/text/sign).
     * - Signature information applied for through API operations is synchronized to the Short Message Service console. For related operations on signatures in the console, see [SMS signatures](https://help.aliyun.com/document_detail/108073.html).
     *
     * @param request - UpdateSmsSignRequest
     *
     * @returns UpdateSmsSignResponse
     *
     * @param UpdateSmsSignRequest $request
     *
     * @return UpdateSmsSignResponse
     */
    public function updateSmsSign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSmsSignWithOptions($request, $runtime);
    }

    /**
     * Modifies an SMS template that failed the review. The modified template is automatically submitted for review after this operation is called.
     *
     * @remarks
     * - For details about the changes between the new and original operations, see [Announcement on updating signature and Related operations for Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Only templates that failed the review can be modified. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), modify the template by calling this operation, and resubmit it for review.
     * - Template modifications made through this operation are synchronized to the Short Message Service console. For console-based Related operations, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param tmpReq - UpdateSmsTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSmsTemplateResponse
     *
     * @param UpdateSmsTemplateRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateSmsTemplateResponse
     */
    public function updateSmsTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateSmsTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->moreData) {
            $request->moreDataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->moreData, 'MoreData', 'json');
        }

        $query = [];
        if (null !== $request->applySceneContent) {
            @$query['ApplySceneContent'] = $request->applySceneContent;
        }

        if (null !== $request->intlType) {
            @$query['IntlType'] = $request->intlType;
        }

        if (null !== $request->moreDataShrink) {
            @$query['MoreData'] = $request->moreDataShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->relatedSignName) {
            @$query['RelatedSignName'] = $request->relatedSignName;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->saleSkuCode) {
            @$query['SaleSkuCode'] = $request->saleSkuCode;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateContent) {
            @$query['TemplateContent'] = $request->templateContent;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateRule) {
            @$query['TemplateRule'] = $request->templateRule;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        if (null !== $request->trafficDriving) {
            @$query['TrafficDriving'] = $request->trafficDriving;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateSmsTemplate',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSmsTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an SMS template that failed the review. The modified template is automatically submitted for review after this operation is called.
     *
     * @remarks
     * - For details about the changes between the new and original operations, see [Announcement on updating signature and Related operations for Short Message Service](https://help.aliyun.com/document_detail/2806975.html).
     * - Only templates that failed the review can be modified. Refer to [Suggestions for handling SMS review failures](https://help.aliyun.com/document_detail/65990.html), modify the template by calling this operation, and resubmit it for review.
     * - Template modifications made through this operation are synchronized to the Short Message Service console. For console-based Related operations, see [SMS templates](https://help.aliyun.com/document_detail/108085.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 1,000 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - UpdateSmsTemplateRequest
     *
     * @returns UpdateSmsTemplateResponse
     *
     * @param UpdateSmsTemplateRequest $request
     *
     * @return UpdateSmsTemplateResponse
     */
    public function updateSmsTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSmsTemplateWithOptions($request, $runtime);
    }

    /**
     * Upgrades an approved SMS signature to a 5G message signature.
     *
     * @remarks
     * Upgrades an approved SMS signature to a 5G message signature. After a successful upgrade, the system assigns a unique SignId and ChatbotCode to the signature for use in subsequent 5G message sending.
     * ## Before you begin
     * - You have created an SMS signature in the SMS console, and the signature approval status is **Approved**.
     * - You have activated the 5G message service.
     * ## Usage notes
     * - After you submit a signature upgrade, the carrier must review it.
     * - The fileKey for the Logo and BackgroundImage parameters must be obtained by uploading files through the [GetOSSInfoForUploadFile](~~GetOSSInfoForUploadFile~~) operation.
     *
     * @param request - UpgradeToRCSSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeToRCSSignatureResponse
     *
     * @param UpgradeToRCSSignatureRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpgradeToRCSSignatureResponse
     */
    public function upgradeToRCSSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->latitude) {
            @$query['Latitude'] = $request->latitude;
        }

        if (null !== $request->logo) {
            @$query['Logo'] = $request->logo;
        }

        if (null !== $request->longitude) {
            @$query['Longitude'] = $request->longitude;
        }

        if (null !== $request->officeAddress) {
            @$query['OfficeAddress'] = $request->officeAddress;
        }

        if (null !== $request->serviceEmail) {
            @$query['ServiceEmail'] = $request->serviceEmail;
        }

        if (null !== $request->servicePhone) {
            @$query['ServicePhone'] = $request->servicePhone;
        }

        if (null !== $request->serviceTerms) {
            @$query['ServiceTerms'] = $request->serviceTerms;
        }

        if (null !== $request->serviceWebsite) {
            @$query['ServiceWebsite'] = $request->serviceWebsite;
        }

        if (null !== $request->signName) {
            @$query['SignName'] = $request->signName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeToRCSSignature',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeToRCSSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades an approved SMS signature to a 5G message signature.
     *
     * @remarks
     * Upgrades an approved SMS signature to a 5G message signature. After a successful upgrade, the system assigns a unique SignId and ChatbotCode to the signature for use in subsequent 5G message sending.
     * ## Before you begin
     * - You have created an SMS signature in the SMS console, and the signature approval status is **Approved**.
     * - You have activated the 5G message service.
     * ## Usage notes
     * - After you submit a signature upgrade, the carrier must review it.
     * - The fileKey for the Logo and BackgroundImage parameters must be obtained by uploading files through the [GetOSSInfoForUploadFile](~~GetOSSInfoForUploadFile~~) operation.
     *
     * @param request - UpgradeToRCSSignatureRequest
     *
     * @returns UpgradeToRCSSignatureResponse
     *
     * @param UpgradeToRCSSignatureRequest $request
     *
     * @return UpgradeToRCSSignatureResponse
     */
    public function upgradeToRCSSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeToRCSSignatureWithOptions($request, $runtime);
    }

    /**
     * Verifies the phone number and the verification code received when applying for SMS qualifications, which requires administrator phone number verification.
     *
     * @remarks
     * - Call the [Get phone verification code](~~RequiredPhoneCode~~) operation first. Alibaba Cloud will send an SMS verification code to the phone number you provided.
     * - This operation does not affect the SMS qualification application process and is only used to verify the SMS verification code. When actually applying, pass the verification code in the `CertifyCode` parameter of the [Apply for SMS qualification](~~SubmitSmsQualification~~) operation.
     *
     * @param request - ValidPhoneCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidPhoneCodeResponse
     *
     * @param ValidPhoneCodeRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ValidPhoneCodeResponse
     */
    public function validPhoneCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->certifyCode) {
            @$query['CertifyCode'] = $request->certifyCode;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ValidPhoneCode',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ValidPhoneCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies the phone number and the verification code received when applying for SMS qualifications, which requires administrator phone number verification.
     *
     * @remarks
     * - Call the [Get phone verification code](~~RequiredPhoneCode~~) operation first. Alibaba Cloud will send an SMS verification code to the phone number you provided.
     * - This operation does not affect the SMS qualification application process and is only used to verify the SMS verification code. When actually applying, pass the verification code in the `CertifyCode` parameter of the [Apply for SMS qualification](~~SubmitSmsQualification~~) operation.
     *
     * @param request - ValidPhoneCodeRequest
     *
     * @returns ValidPhoneCodeResponse
     *
     * @param ValidPhoneCodeRequest $request
     *
     * @return ValidPhoneCodeResponse
     */
    public function validPhoneCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->validPhoneCodeWithOptions($request, $runtime);
    }

    /**
     * 物流短信运单号校验.
     *
     * @param request - VerifyLogisticsSmsMailNoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyLogisticsSmsMailNoResponse
     *
     * @param VerifyLogisticsSmsMailNoRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return VerifyLogisticsSmsMailNoResponse
     */
    public function verifyLogisticsSmsMailNoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expressCompanyCode) {
            @$query['ExpressCompanyCode'] = $request->expressCompanyCode;
        }

        if (null !== $request->mailNo) {
            @$query['MailNo'] = $request->mailNo;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->platformCompanyCode) {
            @$query['PlatformCompanyCode'] = $request->platformCompanyCode;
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
            'action' => 'VerifyLogisticsSmsMailNo',
            'version' => '2017-05-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyLogisticsSmsMailNoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 物流短信运单号校验.
     *
     * @param request - VerifyLogisticsSmsMailNoRequest
     *
     * @returns VerifyLogisticsSmsMailNoResponse
     *
     * @param VerifyLogisticsSmsMailNoRequest $request
     *
     * @return VerifyLogisticsSmsMailNoResponse
     */
    public function verifyLogisticsSmsMailNo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyLogisticsSmsMailNoWithOptions($request, $runtime);
    }
}
