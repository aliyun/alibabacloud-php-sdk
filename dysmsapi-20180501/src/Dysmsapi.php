<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\BatchSendMessageToGlobeRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\BatchSendMessageToGlobeResponse;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\ConversionDataRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\ConversionDataResponse;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\QueryMessageRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\QueryMessageResponse;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendMessageToGlobeRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendMessageToGlobeResponse;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendMessageWithTemplateRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendMessageWithTemplateResponse;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageResponse;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageShrinkRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SmsConversionRequest;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SmsConversionResponse;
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
     * Sends text messages in batches to destinations outside the Chinese mainland.
     *
     * @remarks
     * - This operation does not support sending text messages to the Chinese mainland.
     * - The BatchSendMessageToGlobe operation is mainly used for sending small batches of promotional and notification text messages. To send text messages in large batches, use the quick send feature in the Short Message Service (SMS) console.
     * - If you have requirements for text message timeliness, use the [SendMessageToGlobe](https://www.alibabacloud.com/help/zh/sms/developer-reference/api-dysmsapi-2018-05-01-batchsendmessagetoglobe) operation.
     * - In a single request, you can send text messages to up to 1,000 mobile phone numbers.
     * ### QPS limit
     * The queries per second (QPS) limit for a single user (the same Alibaba Cloud account) is 1 call per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - BatchSendMessageToGlobeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchSendMessageToGlobeResponse
     *
     * @param BatchSendMessageToGlobeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return BatchSendMessageToGlobeResponse
     */
    public function batchSendMessageToGlobeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelId) {
            @$query['ChannelId'] = $request->channelId;
        }

        if (null !== $request->from) {
            @$query['From'] = $request->from;
        }

        if (null !== $request->message) {
            @$query['Message'] = $request->message;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchSendMessageToGlobe',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchSendMessageToGlobeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends text messages in batches to destinations outside the Chinese mainland.
     *
     * @remarks
     * - This operation does not support sending text messages to the Chinese mainland.
     * - The BatchSendMessageToGlobe operation is mainly used for sending small batches of promotional and notification text messages. To send text messages in large batches, use the quick send feature in the Short Message Service (SMS) console.
     * - If you have requirements for text message timeliness, use the [SendMessageToGlobe](https://www.alibabacloud.com/help/zh/sms/developer-reference/api-dysmsapi-2018-05-01-batchsendmessagetoglobe) operation.
     * - In a single request, you can send text messages to up to 1,000 mobile phone numbers.
     * ### QPS limit
     * The queries per second (QPS) limit for a single user (the same Alibaba Cloud account) is 1 call per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - BatchSendMessageToGlobeRequest
     *
     * @returns BatchSendMessageToGlobeResponse
     *
     * @param BatchSendMessageToGlobeRequest $request
     *
     * @return BatchSendMessageToGlobeResponse
     */
    public function batchSendMessageToGlobe($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchSendMessageToGlobeWithOptions($request, $runtime);
    }

    /**
     * Reports SMS conversion rate statistics to the Alibaba Cloud international SMS platform.
     *
     * @remarks
     * Metric descriptions:
     * - OTP sent: The number of OTP messages sent.
     * - OTP conversions: The number of OTP conversions. (The user successfully receives the verification code, and the event is reported back.)
     * Conversion rate = OTP conversions / OTP sent.
     *
     * @param request - ConversionDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConversionDataResponse
     *
     * @param ConversionDataRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ConversionDataResponse
     */
    public function conversionDataWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversionRate) {
            @$body['ConversionRate'] = $request->conversionRate;
        }

        if (null !== $request->reportTime) {
            @$body['ReportTime'] = $request->reportTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ConversionData',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConversionDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports SMS conversion rate statistics to the Alibaba Cloud international SMS platform.
     *
     * @remarks
     * Metric descriptions:
     * - OTP sent: The number of OTP messages sent.
     * - OTP conversions: The number of OTP conversions. (The user successfully receives the verification code, and the event is reported back.)
     * Conversion rate = OTP conversions / OTP sent.
     *
     * @param request - ConversionDataRequest
     *
     * @returns ConversionDataResponse
     *
     * @param ConversionDataRequest $request
     *
     * @return ConversionDataResponse
     */
    public function conversionData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->conversionDataWithOptions($request, $runtime);
    }

    /**
     * Queries the SMS delivery records by using the message ID.
     *
     * @remarks
     * ### QPS limits
     * The queries per second (QPS) limit on this API operation for a single user (within the same Alibaba Cloud account) is 300 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - QueryMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMessageResponse
     *
     * @param QueryMessageRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return QueryMessageResponse
     */
    public function queryMessageWithOptions($request, $runtime)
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
            'action' => 'QueryMessage',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SMS delivery records by using the message ID.
     *
     * @remarks
     * ### QPS limits
     * The queries per second (QPS) limit on this API operation for a single user (within the same Alibaba Cloud account) is 300 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - QueryMessageRequest
     *
     * @returns QueryMessageResponse
     *
     * @param QueryMessageRequest $request
     *
     * @return QueryMessageResponse
     */
    public function queryMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMessageWithOptions($request, $runtime);
    }

    /**
     * Sends a text message to Hong Kong (China), Macao (China), Taiwan (China), and regions outside the Chinese mainland.
     *
     * @remarks
     * - You can invoke this operation to send text messages to Hong Kong (China), Macao (China), Taiwan (China), and regions outside the Chinese mainland, or manually send text messages on the [Send node](https://sms.console.alibabacloud.com/batch) interface.
     * - This operation does not support sending text messages to the Chinese mainland.
     * - Resource plans cannot be used when your account has an overdue payment. Check your [account balance](https://home.console.alibabacloud.com/home/dashboard/ProductAndService) and [resource plan balance](https://sms-intl.console.aliyun.com/expense) before you invoke this operation.
     * - Short Message Service (SMS) on the international site is billed based on the commit status of text messages. You are still charged even if the carrier receipt indicates "failed". For details about resource plans and the pay-as-you-go billing method, see [Billing](https://www.alibabacloud.com/help/zh/sms/product-overview/pricing).
     * ### QPS limit
     * The queries per second (QPS) limit for a single user (the same Alibaba Cloud account) on this operation is 2,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - SendMessageToGlobeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendMessageToGlobeResponse
     *
     * @param SendMessageToGlobeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return SendMessageToGlobeResponse
     */
    public function sendMessageToGlobeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelId) {
            @$query['ChannelId'] = $request->channelId;
        }

        if (null !== $request->from) {
            @$query['From'] = $request->from;
        }

        if (null !== $request->message) {
            @$query['Message'] = $request->message;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendMessageToGlobe',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendMessageToGlobeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a text message to Hong Kong (China), Macao (China), Taiwan (China), and regions outside the Chinese mainland.
     *
     * @remarks
     * - You can invoke this operation to send text messages to Hong Kong (China), Macao (China), Taiwan (China), and regions outside the Chinese mainland, or manually send text messages on the [Send node](https://sms.console.alibabacloud.com/batch) interface.
     * - This operation does not support sending text messages to the Chinese mainland.
     * - Resource plans cannot be used when your account has an overdue payment. Check your [account balance](https://home.console.alibabacloud.com/home/dashboard/ProductAndService) and [resource plan balance](https://sms-intl.console.aliyun.com/expense) before you invoke this operation.
     * - Short Message Service (SMS) on the international site is billed based on the commit status of text messages. You are still charged even if the carrier receipt indicates "failed". For details about resource plans and the pay-as-you-go billing method, see [Billing](https://www.alibabacloud.com/help/zh/sms/product-overview/pricing).
     * ### QPS limit
     * The queries per second (QPS) limit for a single user (the same Alibaba Cloud account) on this operation is 2,000 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - SendMessageToGlobeRequest
     *
     * @returns SendMessageToGlobeResponse
     *
     * @param SendMessageToGlobeRequest $request
     *
     * @return SendMessageToGlobeResponse
     */
    public function sendMessageToGlobe($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendMessageToGlobeWithOptions($request, $runtime);
    }

    /**
     * Sends a text message by using a message template. This operation supports sending text messages only to the Chinese mainland.
     *
     * @remarks
     * ### Usage notes
     * The SendMessageWithTemplate operation only supports sending text messages to the Chinese mainland.
     *
     * @param request - SendMessageWithTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendMessageWithTemplateResponse
     *
     * @param SendMessageWithTemplateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return SendMessageWithTemplateResponse
     */
    public function sendMessageWithTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelId) {
            @$query['ChannelId'] = $request->channelId;
        }

        if (null !== $request->from) {
            @$query['From'] = $request->from;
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

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendMessageWithTemplate',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendMessageWithTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a text message by using a message template. This operation supports sending text messages only to the Chinese mainland.
     *
     * @remarks
     * ### Usage notes
     * The SendMessageWithTemplate operation only supports sending text messages to the Chinese mainland.
     *
     * @param request - SendMessageWithTemplateRequest
     *
     * @returns SendMessageWithTemplateResponse
     *
     * @param SendMessageWithTemplateRequest $request
     *
     * @return SendMessageWithTemplateResponse
     */
    public function sendMessageWithTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendMessageWithTemplateWithOptions($request, $runtime);
    }

    /**
     * Sends an RCS text, image, video, standalone card, or carousel message to an international mobile phone number. This operation is only supported for international site customers who have activated the international SMS and RCS services. Before calling this operation, ensure that the agent used for sending is registered in the target country or region and the carrier network. The operation synchronously returns the acceptance result. Confirm the delivery and read statuses through receipts.
     *
     * @param tmpReq - SendRcsMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendRcsMessageResponse
     *
     * @param SendRcsMessageRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return SendRcsMessageResponse
     */
    public function sendRcsMessageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendRcsMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->content) {
            $request->contentShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->content, 'Content', 'json');
        }

        $query = [];
        if (null !== $request->agentId) {
            @$query['AgentId'] = $request->agentId;
        }

        if (null !== $request->contentShrink) {
            @$query['Content'] = $request->contentShrink;
        }

        if (null !== $request->extra) {
            @$query['Extra'] = $request->extra;
        }

        if (null !== $request->recipient) {
            @$query['Recipient'] = $request->recipient;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendRcsMessage',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendRcsMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends an RCS text, image, video, standalone card, or carousel message to an international mobile phone number. This operation is only supported for international site customers who have activated the international SMS and RCS services. Before calling this operation, ensure that the agent used for sending is registered in the target country or region and the carrier network. The operation synchronously returns the acceptance result. Confirm the delivery and read statuses through receipts.
     *
     * @param request - SendRcsMessageRequest
     *
     * @returns SendRcsMessageResponse
     *
     * @param SendRcsMessageRequest $request
     *
     * @return SendRcsMessageResponse
     */
    public function sendRcsMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendRcsMessageWithOptions($request, $runtime);
    }

    /**
     * Reports the delivery status of the SMS message corresponding to each message ID to the Alibaba Cloud international SMS platform.
     *
     * @remarks
     * Metric description:
     * - OTP sent: The number of verification codes sent.
     * - OTP conversions: The number of verification codes successfully received and reported back by users.
     * Conversion rate = OTP conversions / OTP sent.
     * > The conversion rate feedback feature may intrude on your business system to some extent. To prevent API call fluctuations from affecting your business logic, consider the following measures:
     * - Use an asynchronous mode, such as a queue or event-driven approach, to call the API.
     * - Implement a fallback mechanism to protect your business logic, such as manual fallback or automatic fallback by using a circuit breaker.
     *
     * @param request - SmsConversionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SmsConversionResponse
     *
     * @param SmsConversionRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return SmsConversionResponse
     */
    public function smsConversionWithOptions($request, $runtime)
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

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SmsConversion',
            'version' => '2018-05-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SmsConversionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports the delivery status of the SMS message corresponding to each message ID to the Alibaba Cloud international SMS platform.
     *
     * @remarks
     * Metric description:
     * - OTP sent: The number of verification codes sent.
     * - OTP conversions: The number of verification codes successfully received and reported back by users.
     * Conversion rate = OTP conversions / OTP sent.
     * > The conversion rate feedback feature may intrude on your business system to some extent. To prevent API call fluctuations from affecting your business logic, consider the following measures:
     * - Use an asynchronous mode, such as a queue or event-driven approach, to call the API.
     * - Implement a fallback mechanism to protect your business logic, such as manual fallback or automatic fallback by using a circuit breaker.
     *
     * @param request - SmsConversionRequest
     *
     * @returns SmsConversionResponse
     *
     * @param SmsConversionRequest $request
     *
     * @return SmsConversionResponse
     */
    public function smsConversion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->smsConversionWithOptions($request, $runtime);
    }
}
