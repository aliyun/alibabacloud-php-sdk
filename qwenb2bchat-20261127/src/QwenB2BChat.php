<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BChat\V20261127;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ChatHeaders;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ChatRequest;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ChatResponse;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ManageAgentEntitlementsHeaders;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ManageAgentEntitlementsRequest;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ManageAgentEntitlementsResponse;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\OpenServiceHeaders;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\OpenServiceRequest;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\OpenServiceResponse;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\StreamVoiceHeaders;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\StreamVoiceRequest;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\StreamVoiceResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;
use Darabonba\OpenApi\WebsocketUtils\Client as WebSocketUtilsClient;

class QwenB2BChat extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'QwenB2BChat';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('qwenb2bchat', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Sends text or multimodal messages for web-enabled conversations, supporting deep thinking, session history management, and full JSON or Server-Sent Events (SSE) streaming responses. Available agents and media capabilities depend on your activated services.
     *
     * @param request - ChatRequest
     * @param headers - ChatHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatResponse
     *
     * @param ChatRequest    $request
     * @param ChatHeaders    $headers
     * @param RuntimeOptions $runtime
     *
     * @return ChatResponse
     */
    public function chatWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->communication) {
            @$body['communication'] = $request->communication;
        }

        if (null !== $request->data) {
            @$body['data'] = $request->data;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->accept) {
            @$realHeaders['Accept'] = '' . $headers->accept;
        }

        if (null !== $headers->xDashScopeSSE) {
            @$realHeaders['X-DashScope-SSE'] = '' . $headers->xDashScopeSSE;
        }

        if (null !== $headers->xGWAccess) {
            @$realHeaders['X-GW-Access'] = '' . $headers->xGWAccess;
        }

        if (null !== $headers->xGWNonce) {
            @$realHeaders['X-GW-Nonce'] = '' . $headers->xGWNonce;
        }

        if (null !== $headers->xGWProtocol) {
            @$realHeaders['X-GW-Protocol'] = '' . $headers->xGWProtocol;
        }

        if (null !== $headers->xGWSignature) {
            @$realHeaders['X-GW-Signature'] = '' . $headers->xGWSignature;
        }

        if (null !== $headers->xGWTimestamp) {
            @$realHeaders['X-GW-Timestamp'] = '' . $headers->xGWTimestamp;
        }

        if (null !== $headers->xRequestId) {
            @$realHeaders['X-Request-Id'] = '' . $headers->xRequestId;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Chat',
            'version' => '2026-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield ChatResponse::fromMap([
                    'statusCode' => $resp->statusCode,
                    'headers' => $resp->headers,
                    'id' => $resp->event->id,
                    'event' => $resp->event->event,
                    'body' => $data,
                ]);
            }
        }
    }

    /**
     * Sends text or multimodal messages for web-enabled conversations, supporting deep thinking, session history management, and full JSON or Server-Sent Events (SSE) streaming responses. Available agents and media capabilities depend on your activated services.
     *
     * @param request - ChatRequest
     * @param headers - ChatHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatResponse
     *
     * @param ChatRequest    $request
     * @param ChatHeaders    $headers
     * @param RuntimeOptions $runtime
     *
     * @return ChatResponse
     */
    public function chatWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->communication) {
            @$body['communication'] = $request->communication;
        }

        if (null !== $request->data) {
            @$body['data'] = $request->data;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->accept) {
            @$realHeaders['Accept'] = '' . $headers->accept;
        }

        if (null !== $headers->xDashScopeSSE) {
            @$realHeaders['X-DashScope-SSE'] = '' . $headers->xDashScopeSSE;
        }

        if (null !== $headers->xGWAccess) {
            @$realHeaders['X-GW-Access'] = '' . $headers->xGWAccess;
        }

        if (null !== $headers->xGWNonce) {
            @$realHeaders['X-GW-Nonce'] = '' . $headers->xGWNonce;
        }

        if (null !== $headers->xGWProtocol) {
            @$realHeaders['X-GW-Protocol'] = '' . $headers->xGWProtocol;
        }

        if (null !== $headers->xGWSignature) {
            @$realHeaders['X-GW-Signature'] = '' . $headers->xGWSignature;
        }

        if (null !== $headers->xGWTimestamp) {
            @$realHeaders['X-GW-Timestamp'] = '' . $headers->xGWTimestamp;
        }

        if (null !== $headers->xRequestId) {
            @$realHeaders['X-Request-Id'] = '' . $headers->xRequestId;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Chat',
            'version' => '2026-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends text or multimodal messages for web-enabled conversations, supporting deep thinking, session history management, and full JSON or Server-Sent Events (SSE) streaming responses. Available agents and media capabilities depend on your activated services.
     *
     * @param request - ChatRequest
     *
     * @returns ChatResponse
     *
     * @param ChatRequest $request
     *
     * @return ChatResponse
     */
    public function chat($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChatHeaders([]);

        return $this->chatWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries, upgrades, or downgrades the edition entitlements for the network-connected agent.
     *
     * @remarks
     * # Query and manage network-connected agent entitlements
     * Customers who have activated the service through self-service can query their current entitlements or adjust the edition. Zhenyuan uses Alibaba Cloud OpenAPI for authentication. Customers also sign requests with the tenant AccessKey ID and AccessKey secret issued by OpenService. The management console identifies the tenant based on the tenant AccessKey ID.
     * | Item | Content |
     * | --- | --- |
     * | API | `QwenB2BChat.ManageAgentEntitlements` |
     * | Request | `POST /v1/api/agent/entitlements`, HTTPS, JSON body, no query parameters |
     * | Zhenyuan permission | `qwenb2bchat:ManageAgentEntitlements` |
     * ## Request parameters
     * | Field | Type | Required | Default value | Description |
     * | --- | --- | --- | --- | --- |
     * | `action` | string | Yes | None | `QUERY` to query, `UPGRADE` to upgrade, or `DOWNGRADE` to downgrade. |
     * | `edition` | string | Required for upgrade or downgrade | None | The target edition. The order is Basic Edition (`BASIC`), Flagship Edition (`FLAGSHIP`), and Professional Edition (`PROFESSIONAL`). You can specify any edition that matches the upgrade or downgrade direction. |
     * | `operationId` | string | Required for upgrade or downgrade | None | A string of 1 to 64 characters, including letters, digits, and `._-`. Use the same value for retries of the same operation. |
     * Set the `Content-Type: application/json` request header. Set `X-GW-Access` to the tenant AccessKey ID, `X-GW-Timestamp` to the current UNIX timestamp in milliseconds, `X-GW-Nonce` to a random string for the current request, and `X-GW-Signature` to the signature. Use the tenant AccessKey secret to calculate the HMAC-SHA256 signature for the UTF-8 bytes of the following content, and format the result in lowercase hexadecimal. Connect each segment with a line break. Do not add a line break after the last segment.
     * ```text
     * POST
     * /v1/api/agent/entitlements
     * <SHA-256 lowercase hexadecimal digest of the raw bytes of the request body>
     * <X-GW-Timestamp>
     * <X-GW-Nonce>
     * ```
     * ## Examples
     * Query: `{"action":"QUERY"}`. If the Basic Edition is active, the response is `{"status":"ACTIVE","edition":"BASIC","effective":true}`.
     * Upgrade: `{"action":"UPGRADE","edition":"PROFESSIONAL","operationId":"upgrade-001"}`. Downgrade: `{"action":"DOWNGRADE","edition":"BASIC","operationId":"downgrade-001"}`. Upgrades and downgrades require an active SP instance. If the direction conflicts with the current edition, an HTTP 409 `CONFLICT` error is returned.
     * ## Response fields
     * | Field | Type | Description |
     * | --- | --- | --- |
     * | `status` | string | The current entitlement status, such as `OPENING`, `ACTIVE`, `INACTIVE`, or `CLOSED`. |
     * | `edition` | string | The current entitlement edition. The value is `NONE` if no edition is granted or the entitlement is disabled. |
     * | `effective` | boolean | Indicates whether the current entitlement is available. |
     * | `error` | object | The error object, which includes `code`, `message`, and `requestId` when an error occurs. |
     *
     * @param request - ManageAgentEntitlementsRequest
     * @param headers - ManageAgentEntitlementsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ManageAgentEntitlementsResponse
     *
     * @param ManageAgentEntitlementsRequest $request
     * @param ManageAgentEntitlementsHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ManageAgentEntitlementsResponse
     */
    public function manageAgentEntitlementsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->edition) {
            @$body['edition'] = $request->edition;
        }

        if (null !== $request->operationId) {
            @$body['operationId'] = $request->operationId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xGWAccess) {
            @$realHeaders['X-GW-Access'] = '' . $headers->xGWAccess;
        }

        if (null !== $headers->xGWNonce) {
            @$realHeaders['X-GW-Nonce'] = '' . $headers->xGWNonce;
        }

        if (null !== $headers->xGWSignature) {
            @$realHeaders['X-GW-Signature'] = '' . $headers->xGWSignature;
        }

        if (null !== $headers->xGWTimestamp) {
            @$realHeaders['X-GW-Timestamp'] = '' . $headers->xGWTimestamp;
        }

        if (null !== $headers->xRequestId) {
            @$realHeaders['X-Request-Id'] = '' . $headers->xRequestId;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ManageAgentEntitlements',
            'version' => '2026-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/agent/entitlements',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ManageAgentEntitlementsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries, upgrades, or downgrades the edition entitlements for the network-connected agent.
     *
     * @remarks
     * # Query and manage network-connected agent entitlements
     * Customers who have activated the service through self-service can query their current entitlements or adjust the edition. Zhenyuan uses Alibaba Cloud OpenAPI for authentication. Customers also sign requests with the tenant AccessKey ID and AccessKey secret issued by OpenService. The management console identifies the tenant based on the tenant AccessKey ID.
     * | Item | Content |
     * | --- | --- |
     * | API | `QwenB2BChat.ManageAgentEntitlements` |
     * | Request | `POST /v1/api/agent/entitlements`, HTTPS, JSON body, no query parameters |
     * | Zhenyuan permission | `qwenb2bchat:ManageAgentEntitlements` |
     * ## Request parameters
     * | Field | Type | Required | Default value | Description |
     * | --- | --- | --- | --- | --- |
     * | `action` | string | Yes | None | `QUERY` to query, `UPGRADE` to upgrade, or `DOWNGRADE` to downgrade. |
     * | `edition` | string | Required for upgrade or downgrade | None | The target edition. The order is Basic Edition (`BASIC`), Flagship Edition (`FLAGSHIP`), and Professional Edition (`PROFESSIONAL`). You can specify any edition that matches the upgrade or downgrade direction. |
     * | `operationId` | string | Required for upgrade or downgrade | None | A string of 1 to 64 characters, including letters, digits, and `._-`. Use the same value for retries of the same operation. |
     * Set the `Content-Type: application/json` request header. Set `X-GW-Access` to the tenant AccessKey ID, `X-GW-Timestamp` to the current UNIX timestamp in milliseconds, `X-GW-Nonce` to a random string for the current request, and `X-GW-Signature` to the signature. Use the tenant AccessKey secret to calculate the HMAC-SHA256 signature for the UTF-8 bytes of the following content, and format the result in lowercase hexadecimal. Connect each segment with a line break. Do not add a line break after the last segment.
     * ```text
     * POST
     * /v1/api/agent/entitlements
     * <SHA-256 lowercase hexadecimal digest of the raw bytes of the request body>
     * <X-GW-Timestamp>
     * <X-GW-Nonce>
     * ```
     * ## Examples
     * Query: `{"action":"QUERY"}`. If the Basic Edition is active, the response is `{"status":"ACTIVE","edition":"BASIC","effective":true}`.
     * Upgrade: `{"action":"UPGRADE","edition":"PROFESSIONAL","operationId":"upgrade-001"}`. Downgrade: `{"action":"DOWNGRADE","edition":"BASIC","operationId":"downgrade-001"}`. Upgrades and downgrades require an active SP instance. If the direction conflicts with the current edition, an HTTP 409 `CONFLICT` error is returned.
     * ## Response fields
     * | Field | Type | Description |
     * | --- | --- | --- |
     * | `status` | string | The current entitlement status, such as `OPENING`, `ACTIVE`, `INACTIVE`, or `CLOSED`. |
     * | `edition` | string | The current entitlement edition. The value is `NONE` if no edition is granted or the entitlement is disabled. |
     * | `effective` | boolean | Indicates whether the current entitlement is available. |
     * | `error` | object | The error object, which includes `code`, `message`, and `requestId` when an error occurs. |
     *
     * @param request - ManageAgentEntitlementsRequest
     *
     * @returns ManageAgentEntitlementsResponse
     *
     * @param ManageAgentEntitlementsRequest $request
     *
     * @return ManageAgentEntitlementsResponse
     */
    public function manageAgentEntitlements($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ManageAgentEntitlementsHeaders([]);

        return $this->manageAgentEntitlementsWithOptions($request, $headers, $runtime);
    }

    /**
     * Validates the Internet-enabled agent activation API, or applies for initial activation for the current Alibaba Cloud account.
     *
     * @param request - OpenServiceRequest
     * @param headers - OpenServiceHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenServiceResponse
     *
     * @param OpenServiceRequest $request
     * @param OpenServiceHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return OpenServiceResponse
     */
    public function openServiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->openBenefits) {
            @$body['openBenefits'] = $request->openBenefits;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xGWAccess) {
            @$realHeaders['X-GW-Access'] = '' . $headers->xGWAccess;
        }

        if (null !== $headers->xGWNonce) {
            @$realHeaders['X-GW-Nonce'] = '' . $headers->xGWNonce;
        }

        if (null !== $headers->xGWSignature) {
            @$realHeaders['X-GW-Signature'] = '' . $headers->xGWSignature;
        }

        if (null !== $headers->xGWTimestamp) {
            @$realHeaders['X-GW-Timestamp'] = '' . $headers->xGWTimestamp;
        }

        if (null !== $headers->xRequestId) {
            @$realHeaders['X-Request-Id'] = '' . $headers->xRequestId;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'OpenService',
            'version' => '2026-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/openService',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OpenServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the Internet-enabled agent activation API, or applies for initial activation for the current Alibaba Cloud account.
     *
     * @param request - OpenServiceRequest
     *
     * @returns OpenServiceResponse
     *
     * @param OpenServiceRequest $request
     *
     * @return OpenServiceResponse
     */
    public function openService($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new OpenServiceHeaders([]);

        return $this->openServiceWithOptions($request, $headers, $runtime);
    }

    /**
     * Streams voice audio over a WebSocket connection to receive recognized text, agent responses, and synthesized audio. Supports auxiliary image and text input, recognition context, and session history. The operation description covers the complete handshake, control frames, audio frames, response events, and error handling protocols.
     *
     * @param request - StreamVoiceRequest
     * @param headers - StreamVoiceHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StreamVoiceResponse
     *
     * @param StreamVoiceRequest $request
     * @param StreamVoiceHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return StreamVoiceResponse
     */
    public function streamVoiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xGWAccess) {
            @$realHeaders['X-GW-Access'] = '' . $headers->xGWAccess;
        }

        if (null !== $headers->xGWNonce) {
            @$realHeaders['X-GW-Nonce'] = '' . $headers->xGWNonce;
        }

        if (null !== $headers->xGWProtocol) {
            @$realHeaders['X-GW-Protocol'] = '' . $headers->xGWProtocol;
        }

        if (null !== $headers->xGWSignature) {
            @$realHeaders['X-GW-Signature'] = '' . $headers->xGWSignature;
        }

        if (null !== $headers->xGWTimestamp) {
            @$realHeaders['X-GW-Timestamp'] = '' . $headers->xGWTimestamp;
        }

        if (null !== $headers->xRequestId) {
            @$realHeaders['X-Request-Id'] = '' . $headers->xRequestId;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'StreamVoice',
            'version' => '2026-11-27',
            'protocol' => 'wss',
            'pathname' => '/v1/api/voice',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
            'websocketSubProtocol' => 'general',
        ]);
        $res = new StreamVoiceResponse([]);
        $tmp = $this->callApi($params, $req, $runtime);
        if (null !== @$tmp['webSocketClient']) {
            $res->webSocketClient = WebSocketUtilsClient::createWebSocketClient(@$tmp['webSocketClient']);
        }

        return $res;
    }

    /**
     * Streams voice audio over a WebSocket connection to receive recognized text, agent responses, and synthesized audio. Supports auxiliary image and text input, recognition context, and session history. The operation description covers the complete handshake, control frames, audio frames, response events, and error handling protocols.
     *
     * @param request - StreamVoiceRequest
     *
     * @returns StreamVoiceResponse
     *
     * @param StreamVoiceRequest $request
     *
     * @return StreamVoiceResponse
     */
    public function streamVoice($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StreamVoiceHeaders([]);

        return $this->streamVoiceWithOptions($request, $headers, $runtime);
    }
}
