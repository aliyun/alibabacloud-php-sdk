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
     * Sends text or multimodal messages for web-connected conversations. Supports deep thinking, session history management, and full JSON or Server-Sent Events (SSE) streaming responses. Available agents and media capabilities depend on your activated services.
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
     * Sends text or multimodal messages for web-connected conversations. Supports deep thinking, session history management, and full JSON or Server-Sent Events (SSE) streaming responses. Available agents and media capabilities depend on your activated services.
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
     * Sends text or multimodal messages for web-connected conversations. Supports deep thinking, session history management, and full JSON or Server-Sent Events (SSE) streaming responses. Available agents and media capabilities depend on your activated services.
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
     * Queries, upgrades, or downgrades the edition entitlements of the internet agent.
     *
     * @remarks
     * # ManageAgentEntitlements Manage internet agent entitlements
     * Queries the activation status and effective edition of the current internet agent service, or upgrades or downgrades the edition of an active service.
     * Before calling this operation, call `OpenService` to activate the service for the first time and obtain the tenant business credentials (`accessKey` and `secretKey`). This operation uses **dual authentication**: Alibaba Cloud OpenAPI (POP ACS3) authentication and business gateway tenant AK/SK (`X-GW-*`) signature. The server identifies the tenant based on `X-GW-Access`.
     * ## 1. Basic information
     * | Item | Content |
     * | --- | --- |
     * | Product / Action / Version | `QwenB2BChat` / `ManageAgentEntitlements` / `2026-11-27` |
     * | Method and path | `POST /v1/api/agent/entitlements` (HTTPS, UTF-8 JSON body, no query parameters) |
     * | Service domain name | Use the public POP endpoint provided by the service, such as `https://qwenb2bchat.cn-zhangjiakou.aliyuncs.com` |
     * | RAM Action | `qwenb2bchat:ManageAgentEntitlements` |
     * ### Edition entitlements
     * Editions are ranked from lowest to highest: `BASIC` (Basic Edition) -> `FLAGSHIP` (Ultimate Edition) -> `PROFESSIONAL` (Professional Edition). When upgrading or downgrading, you can directly specify any target edition that aligns with the direction (for example, upgrade directly from `BASIC` to `PROFESSIONAL`).
     * | Edition code | Name | Core capabilities |
     * | --- | --- | --- |
     * | `BASIC` | Basic Edition | Single-turn web search Q&A with plain text (supports Markdown lists and tables). |
     * | `FLAGSHIP` | Ultimate Edition | Capabilities of Basic Edition + multi-turn conversations, image input/output, deep thinking, and real-time interactive voice response (`StreamVoice`). |
     * | `PROFESSIONAL` | Professional Edition | Capabilities of Ultimate Edition + medical Q&A (`med_qa`). Other dedicated direct-access scenarios (such as study Q&A `study_qa`) require separate activation and authorization. |
     * ## 2. Request description
     * ### 2.1 Request headers and business signature
     * - Required request headers: `Content-Type: application/json`, and four business gateway signature headers: `X-GW-Access`, `X-GW-Timestamp`, `X-GW-Nonce`, and `X-GW-Signature`. When using HTTP/1.1, keep the header names in the exact case.
     * - Optional request header: `X-Request-Id` (1 to 128 characters matching `[A-Za-z0-9._:-]`. If omitted, it is generated by the server).
     * - **The `X-GW-Protocol` request header is strictly prohibited**: Unlike `Chat` or `StreamVoice`, this operation does not support `X-GW-Protocol: aliyun-roa`. Including this header directly returns `400 INVALID_REQUEST`.
     * The business signature uses the tenant SK returned by `OpenService` to calculate HMAC-SHA256 on the following six UTF-8 canonical strings (joined by `\\n`, with no trailing newline, and the third string is an empty line). The output is a 64-character lowercase hexadecimal string, which is filled in `X-GW-Signature`:
     * ```text
     * POST
     * /v1/api/agent/entitlements
     * <SHA-256 lowercase hexadecimal digest of the original UTF-8 bytes of the request body>
     * <X-GW-Timestamp>
     * <X-GW-Nonce>
     * ```
     * ### 2.2 Request body
     * > **Important validation rules**: The server strictly validates the request body against the JSON field set. **Do not pass extra fields or `null` placeholder fields**:
     * > - When `action: "QUERY"`, the request body **must contain only the `action` field** (that is, `{"action":"QUERY"}`). You must **omit** `edition` and `operationId`. Do not pass `null` or empty strings. Otherwise, `400 INVALID_REQUEST` is returned.
     * > - When `action: "UPGRADE"` or `"DOWNGRADE"`, you must pass the `action`, `edition`, and `operationId` fields at the same time. Do not omit or add other fields.
     * | Field | Type | Required | Default value | Description |
     * | --- | --- | --- | --- | --- |
     * | `action` | string | Yes | None | The operation type: `QUERY` (query), `UPGRADE` (upgrade), or `DOWNGRADE` (downgrade). |
     * | `edition` | string | Required for upgrade or downgrade; must be omitted for `QUERY` | None | The target edition: `BASIC`, `FLAGSHIP`, or `PROFESSIONAL`. |
     * | `operationId` | string | Required for upgrade or downgrade; must be omitted for `QUERY` | None | The idempotent operation ID, matching `^[A-Za-z0-9._-]{1,64}$`. Retries for the same specification change must reuse the original value. Modifying target parameters with the same `operationId` returns `409 CONFLICT`. |
     * ## 3. Response description
     * A successful response returns HTTP 200 and includes the `status`, `edition`, and `effective` fields (excluding `error`). A failed response returns a non-2xx HTTP status code and an `error` object.
     * | Field | Type | Description |
     * | --- | --- | --- |
     * | `status` | string | The current entitlement status: `NOT_OPENED` (not activated), `OPENING` (activation in progress), `ORDER_UNKNOWN` (order created and pending confirmation), `REJECTED` (activation rejected), `ACTIVE` (active), `INACTIVE` (temporarily unavailable, such as suspended or not activated), or `CLOSED` (closed). |
     * | `edition` | string | The current entitlement edition: `BASIC`, `FLAGSHIP`, or `PROFESSIONAL`. If the edition is not active, pending fulfillment, or closed, the value is `NONE`. |
     * | `effective` | boolean | Indicates whether the current entitlement is available. The value is `true` only when `status == "ACTIVE"` and `edition != "NONE"`. |
     * | `error` | object | Returned only when the request fails. Includes `code`, `message`, and `requestId`. |
     * ## 4. Error codes
     * | HTTP status | Error code | Description and solution |
     * | --- | --- | --- |
     * | 400 | `INVALID_REQUEST` | The JSON format is invalid, `edition` or `operationId` (including `null`) is mistakenly passed for `QUERY`, required fields are missing for upgrade or downgrade, the `X-GW-Protocol` header is mistakenly passed, or query parameters are included. |
     * | 401 | `AUTH_INVALID_KEY` / `AUTH_INVALID_SIGNATURE` / `AUTH_TIMESTAMP_EXPIRED` / `AUTH_FAILED` | `X-GW-*` tenant authentication failed. Check the business AK/SK, the 6-segment signature string, and the clock skew (300 seconds by default). |
     * | 403 | `AUTH_DISABLED` / `AUTH_URI_FORBIDDEN` / `TENANT_DISABLED` | The credential or tenant is disabled, or the credential does not have permissions for `/v1/api/agent/entitlements`. |
     * | 403 | `NANTIANMEN_ACCOUNT_UNVERIFIED` | No valid activation binding record is found for the current tenant. Ensure that you have completed the activation by calling `OpenService`. |
     * | 409 | `CONFLICT` | The change direction conflicts with the current edition (for example, requesting `UPGRADE` when the current edition is already `PROFESSIONAL`), the parameters for the same `operationId` are inconsistent, or the current plan source does not support self-service specification changes. |
     * | 409 | `NANTIANMEN_ACTIVE_INSTANCE_REQUIRED` | Upgrading or downgrading requires the service to be in the `ACTIVE` state. Specification changes are not allowed when the service is pending fulfillment, suspended, or released. |
     * | 409 | `NANTIANMEN_ORDER_OWNERSHIP_CONFLICT` | The tenant has a multi-account binding conflict. Contact technical support. |
     * | 415 | `UNSUPPORTED_MEDIA_TYPE` | `Content-Type` must be `application/json`. |
     * | 503 | `NANTIANMEN_OPEN_UNAVAILABLE` | The service is temporarily unavailable or busy with concurrent requests. Try again later. |
     * ## 5. Request and response examples
     * ### 5.1 Query current entitlements
     * Request body:
     * ```json
     * {"action":"QUERY"}
     * ```
     * Successful response (HTTP 200, Basic Edition is active):
     * ```json
     * {"status":"ACTIVE","edition":"BASIC","effective":true}
     * ```
     * ### 5.2 Upgrade to Professional Edition
     * Request body:
     * ```json
     * {"action":"UPGRADE","edition":"PROFESSIONAL","operationId":"upgrade-20261201-001"}
     * ```
     * Successful response (HTTP 200):
     * ```json
     * {"status":"ACTIVE","edition":"PROFESSIONAL","effective":true}
     * ```
     * ### 5.3 Downgrade to Basic Edition
     * Request body:
     * ```json
     * {"action":"DOWNGRADE","edition":"BASIC","operationId":"downgrade-20261201-001"}
     * ```
     * Successful response (HTTP 200):
     * ```json
     * {"status":"ACTIVE","edition":"BASIC","effective":true}
     * ```
     * ### 5.4 Complete Python 3 dual-signature call example
     * Uses only Python 3 standard libraries. Executes `QUERY` by default. Set `ACTION=UPGRADE`, `EDITION=FLAGSHIP` (or `PROFESSIONAL`), and `OPERATION_ID=upgrade-001` to perform an upgrade or downgrade.
     * ```python
     * import datetime, hashlib, hmac, http.client, json, os, secrets, time
     * def sha(data: bytes) -> str:
     *     return hashlib.sha256(data).hexdigest()
     * def mac(secret: str, value: str) -> str:
     *     return hmac.new(secret.encode("utf-8"), value.encode("utf-8"), hashlib.sha256).hexdigest()
     * host = os.environ.get("POP_HOST", "qwenb2bchat.cn-zhangjiakou.aliyuncs.com")
     * path = "/v1/api/agent/entitlements"
     * action = os.environ.get("ACTION", "QUERY").upper()
     * body = {"action": action}
     * if action in ("UPGRADE", "DOWNGRADE"):
     *     body["edition"] = os.environ["EDITION"]
     *     body["operationId"] = os.environ.get("OPERATION_ID", f"{action.lower()}-{secrets.token_hex(6)}")
     * ```
     * ```python
     * # Serialize once: The POP digest, business X-GW signature, and actual payload share the same UTF-8 bytes.
     * payload = json.dumps(body, ensure_ascii=False, separators=(",", ":")).encode("utf-8")
     * payload_hash = sha(payload)
     * timestamp = str(time.time_ns() // 1_000_000)
     * gw_nonce = secrets.token_hex(16)
     * gw_canonical = "\\n".join(("POST", path, "", payload_hash, timestamp, gw_nonce))
     * ```
     * ```python
     * # Note: The X-GW-Protocol request header is strictly prohibited for this operation.
     * headers = {
     *     "host": host,
     *     "content-type": "application/json",
     *     "X-Request-Id": "entitlement-" + secrets.token_hex(8),
     *     "X-GW-Access": os.environ["GW_ACCESS_KEY_ID"],
     *     "X-GW-Timestamp": timestamp,
     *     "X-GW-Nonce": gw_nonce,
     *     "X-GW-Signature": mac(os.environ["GW_ACCESS_KEY_SECRET"], gw_canonical),
     *     "x-acs-action": "ManageAgentEntitlements",
     *     "x-acs-version": "2026-11-27",
     *     "x-acs-date": datetime.datetime.now(datetime.timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
     *     "x-acs-signature-nonce": secrets.token_hex(16),
     *     "x-acs-content-sha256": payload_hash,
     * }
     * if os.environ.get("POP_SECURITY_TOKEN"):
     *     headers["x-acs-security-token"] = os.environ["POP_SECURITY_TOKEN"]
     * signed_names = sorted(k for k in headers if k in ("host", "content-type") or k.startswith("x-acs-"))
     * canonical_headers = "".join(k + ":" + headers[k].strip() + "\\n" for k in signed_names)
     * signed_headers = ";".join(signed_names)
     * canonical_request = "\\n".join(("POST", path, "", canonical_headers, signed_headers, payload_hash))
     * pop_sig = mac(os.environ["POP_ACCESS_KEY_SECRET"], "ACS3-HMAC-SHA256\\n" + sha(canonical_request.encode("utf-8")))
     * headers["Authorization"] = (
     *     "ACS3-HMAC-SHA256 Credential=" + os.environ["POP_ACCESS_KEY_ID"]
     *     + ",SignedHeaders=" + signed_headers + ",Signature=" + pop_sig
     * )
     * conn = http.client.HTTPSConnection(host, timeout=30)
     * try:
     *     conn.request("POST", path, body=payload, headers=headers)
     *     resp = conn.getresponse()
     *     print("HTTP", resp.status, "POP RequestId:", resp.getheader("x-acs-request-id"))
     *     print(resp.read().decode("utf-8"))
     * finally:
     *     conn.close()
     * ```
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
     * Queries, upgrades, or downgrades the edition entitlements of the internet agent.
     *
     * @remarks
     * # ManageAgentEntitlements Manage internet agent entitlements
     * Queries the activation status and effective edition of the current internet agent service, or upgrades or downgrades the edition of an active service.
     * Before calling this operation, call `OpenService` to activate the service for the first time and obtain the tenant business credentials (`accessKey` and `secretKey`). This operation uses **dual authentication**: Alibaba Cloud OpenAPI (POP ACS3) authentication and business gateway tenant AK/SK (`X-GW-*`) signature. The server identifies the tenant based on `X-GW-Access`.
     * ## 1. Basic information
     * | Item | Content |
     * | --- | --- |
     * | Product / Action / Version | `QwenB2BChat` / `ManageAgentEntitlements` / `2026-11-27` |
     * | Method and path | `POST /v1/api/agent/entitlements` (HTTPS, UTF-8 JSON body, no query parameters) |
     * | Service domain name | Use the public POP endpoint provided by the service, such as `https://qwenb2bchat.cn-zhangjiakou.aliyuncs.com` |
     * | RAM Action | `qwenb2bchat:ManageAgentEntitlements` |
     * ### Edition entitlements
     * Editions are ranked from lowest to highest: `BASIC` (Basic Edition) -> `FLAGSHIP` (Ultimate Edition) -> `PROFESSIONAL` (Professional Edition). When upgrading or downgrading, you can directly specify any target edition that aligns with the direction (for example, upgrade directly from `BASIC` to `PROFESSIONAL`).
     * | Edition code | Name | Core capabilities |
     * | --- | --- | --- |
     * | `BASIC` | Basic Edition | Single-turn web search Q&A with plain text (supports Markdown lists and tables). |
     * | `FLAGSHIP` | Ultimate Edition | Capabilities of Basic Edition + multi-turn conversations, image input/output, deep thinking, and real-time interactive voice response (`StreamVoice`). |
     * | `PROFESSIONAL` | Professional Edition | Capabilities of Ultimate Edition + medical Q&A (`med_qa`). Other dedicated direct-access scenarios (such as study Q&A `study_qa`) require separate activation and authorization. |
     * ## 2. Request description
     * ### 2.1 Request headers and business signature
     * - Required request headers: `Content-Type: application/json`, and four business gateway signature headers: `X-GW-Access`, `X-GW-Timestamp`, `X-GW-Nonce`, and `X-GW-Signature`. When using HTTP/1.1, keep the header names in the exact case.
     * - Optional request header: `X-Request-Id` (1 to 128 characters matching `[A-Za-z0-9._:-]`. If omitted, it is generated by the server).
     * - **The `X-GW-Protocol` request header is strictly prohibited**: Unlike `Chat` or `StreamVoice`, this operation does not support `X-GW-Protocol: aliyun-roa`. Including this header directly returns `400 INVALID_REQUEST`.
     * The business signature uses the tenant SK returned by `OpenService` to calculate HMAC-SHA256 on the following six UTF-8 canonical strings (joined by `\\n`, with no trailing newline, and the third string is an empty line). The output is a 64-character lowercase hexadecimal string, which is filled in `X-GW-Signature`:
     * ```text
     * POST
     * /v1/api/agent/entitlements
     * <SHA-256 lowercase hexadecimal digest of the original UTF-8 bytes of the request body>
     * <X-GW-Timestamp>
     * <X-GW-Nonce>
     * ```
     * ### 2.2 Request body
     * > **Important validation rules**: The server strictly validates the request body against the JSON field set. **Do not pass extra fields or `null` placeholder fields**:
     * > - When `action: "QUERY"`, the request body **must contain only the `action` field** (that is, `{"action":"QUERY"}`). You must **omit** `edition` and `operationId`. Do not pass `null` or empty strings. Otherwise, `400 INVALID_REQUEST` is returned.
     * > - When `action: "UPGRADE"` or `"DOWNGRADE"`, you must pass the `action`, `edition`, and `operationId` fields at the same time. Do not omit or add other fields.
     * | Field | Type | Required | Default value | Description |
     * | --- | --- | --- | --- | --- |
     * | `action` | string | Yes | None | The operation type: `QUERY` (query), `UPGRADE` (upgrade), or `DOWNGRADE` (downgrade). |
     * | `edition` | string | Required for upgrade or downgrade; must be omitted for `QUERY` | None | The target edition: `BASIC`, `FLAGSHIP`, or `PROFESSIONAL`. |
     * | `operationId` | string | Required for upgrade or downgrade; must be omitted for `QUERY` | None | The idempotent operation ID, matching `^[A-Za-z0-9._-]{1,64}$`. Retries for the same specification change must reuse the original value. Modifying target parameters with the same `operationId` returns `409 CONFLICT`. |
     * ## 3. Response description
     * A successful response returns HTTP 200 and includes the `status`, `edition`, and `effective` fields (excluding `error`). A failed response returns a non-2xx HTTP status code and an `error` object.
     * | Field | Type | Description |
     * | --- | --- | --- |
     * | `status` | string | The current entitlement status: `NOT_OPENED` (not activated), `OPENING` (activation in progress), `ORDER_UNKNOWN` (order created and pending confirmation), `REJECTED` (activation rejected), `ACTIVE` (active), `INACTIVE` (temporarily unavailable, such as suspended or not activated), or `CLOSED` (closed). |
     * | `edition` | string | The current entitlement edition: `BASIC`, `FLAGSHIP`, or `PROFESSIONAL`. If the edition is not active, pending fulfillment, or closed, the value is `NONE`. |
     * | `effective` | boolean | Indicates whether the current entitlement is available. The value is `true` only when `status == "ACTIVE"` and `edition != "NONE"`. |
     * | `error` | object | Returned only when the request fails. Includes `code`, `message`, and `requestId`. |
     * ## 4. Error codes
     * | HTTP status | Error code | Description and solution |
     * | --- | --- | --- |
     * | 400 | `INVALID_REQUEST` | The JSON format is invalid, `edition` or `operationId` (including `null`) is mistakenly passed for `QUERY`, required fields are missing for upgrade or downgrade, the `X-GW-Protocol` header is mistakenly passed, or query parameters are included. |
     * | 401 | `AUTH_INVALID_KEY` / `AUTH_INVALID_SIGNATURE` / `AUTH_TIMESTAMP_EXPIRED` / `AUTH_FAILED` | `X-GW-*` tenant authentication failed. Check the business AK/SK, the 6-segment signature string, and the clock skew (300 seconds by default). |
     * | 403 | `AUTH_DISABLED` / `AUTH_URI_FORBIDDEN` / `TENANT_DISABLED` | The credential or tenant is disabled, or the credential does not have permissions for `/v1/api/agent/entitlements`. |
     * | 403 | `NANTIANMEN_ACCOUNT_UNVERIFIED` | No valid activation binding record is found for the current tenant. Ensure that you have completed the activation by calling `OpenService`. |
     * | 409 | `CONFLICT` | The change direction conflicts with the current edition (for example, requesting `UPGRADE` when the current edition is already `PROFESSIONAL`), the parameters for the same `operationId` are inconsistent, or the current plan source does not support self-service specification changes. |
     * | 409 | `NANTIANMEN_ACTIVE_INSTANCE_REQUIRED` | Upgrading or downgrading requires the service to be in the `ACTIVE` state. Specification changes are not allowed when the service is pending fulfillment, suspended, or released. |
     * | 409 | `NANTIANMEN_ORDER_OWNERSHIP_CONFLICT` | The tenant has a multi-account binding conflict. Contact technical support. |
     * | 415 | `UNSUPPORTED_MEDIA_TYPE` | `Content-Type` must be `application/json`. |
     * | 503 | `NANTIANMEN_OPEN_UNAVAILABLE` | The service is temporarily unavailable or busy with concurrent requests. Try again later. |
     * ## 5. Request and response examples
     * ### 5.1 Query current entitlements
     * Request body:
     * ```json
     * {"action":"QUERY"}
     * ```
     * Successful response (HTTP 200, Basic Edition is active):
     * ```json
     * {"status":"ACTIVE","edition":"BASIC","effective":true}
     * ```
     * ### 5.2 Upgrade to Professional Edition
     * Request body:
     * ```json
     * {"action":"UPGRADE","edition":"PROFESSIONAL","operationId":"upgrade-20261201-001"}
     * ```
     * Successful response (HTTP 200):
     * ```json
     * {"status":"ACTIVE","edition":"PROFESSIONAL","effective":true}
     * ```
     * ### 5.3 Downgrade to Basic Edition
     * Request body:
     * ```json
     * {"action":"DOWNGRADE","edition":"BASIC","operationId":"downgrade-20261201-001"}
     * ```
     * Successful response (HTTP 200):
     * ```json
     * {"status":"ACTIVE","edition":"BASIC","effective":true}
     * ```
     * ### 5.4 Complete Python 3 dual-signature call example
     * Uses only Python 3 standard libraries. Executes `QUERY` by default. Set `ACTION=UPGRADE`, `EDITION=FLAGSHIP` (or `PROFESSIONAL`), and `OPERATION_ID=upgrade-001` to perform an upgrade or downgrade.
     * ```python
     * import datetime, hashlib, hmac, http.client, json, os, secrets, time
     * def sha(data: bytes) -> str:
     *     return hashlib.sha256(data).hexdigest()
     * def mac(secret: str, value: str) -> str:
     *     return hmac.new(secret.encode("utf-8"), value.encode("utf-8"), hashlib.sha256).hexdigest()
     * host = os.environ.get("POP_HOST", "qwenb2bchat.cn-zhangjiakou.aliyuncs.com")
     * path = "/v1/api/agent/entitlements"
     * action = os.environ.get("ACTION", "QUERY").upper()
     * body = {"action": action}
     * if action in ("UPGRADE", "DOWNGRADE"):
     *     body["edition"] = os.environ["EDITION"]
     *     body["operationId"] = os.environ.get("OPERATION_ID", f"{action.lower()}-{secrets.token_hex(6)}")
     * ```
     * ```python
     * # Serialize once: The POP digest, business X-GW signature, and actual payload share the same UTF-8 bytes.
     * payload = json.dumps(body, ensure_ascii=False, separators=(",", ":")).encode("utf-8")
     * payload_hash = sha(payload)
     * timestamp = str(time.time_ns() // 1_000_000)
     * gw_nonce = secrets.token_hex(16)
     * gw_canonical = "\\n".join(("POST", path, "", payload_hash, timestamp, gw_nonce))
     * ```
     * ```python
     * # Note: The X-GW-Protocol request header is strictly prohibited for this operation.
     * headers = {
     *     "host": host,
     *     "content-type": "application/json",
     *     "X-Request-Id": "entitlement-" + secrets.token_hex(8),
     *     "X-GW-Access": os.environ["GW_ACCESS_KEY_ID"],
     *     "X-GW-Timestamp": timestamp,
     *     "X-GW-Nonce": gw_nonce,
     *     "X-GW-Signature": mac(os.environ["GW_ACCESS_KEY_SECRET"], gw_canonical),
     *     "x-acs-action": "ManageAgentEntitlements",
     *     "x-acs-version": "2026-11-27",
     *     "x-acs-date": datetime.datetime.now(datetime.timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
     *     "x-acs-signature-nonce": secrets.token_hex(16),
     *     "x-acs-content-sha256": payload_hash,
     * }
     * if os.environ.get("POP_SECURITY_TOKEN"):
     *     headers["x-acs-security-token"] = os.environ["POP_SECURITY_TOKEN"]
     * signed_names = sorted(k for k in headers if k in ("host", "content-type") or k.startswith("x-acs-"))
     * canonical_headers = "".join(k + ":" + headers[k].strip() + "\\n" for k in signed_names)
     * signed_headers = ";".join(signed_names)
     * canonical_request = "\\n".join(("POST", path, "", canonical_headers, signed_headers, payload_hash))
     * pop_sig = mac(os.environ["POP_ACCESS_KEY_SECRET"], "ACS3-HMAC-SHA256\\n" + sha(canonical_request.encode("utf-8")))
     * headers["Authorization"] = (
     *     "ACS3-HMAC-SHA256 Credential=" + os.environ["POP_ACCESS_KEY_ID"]
     *     + ",SignedHeaders=" + signed_headers + ",Signature=" + pop_sig
     * )
     * conn = http.client.HTTPSConnection(host, timeout=30)
     * try:
     *     conn.request("POST", path, body=payload, headers=headers)
     *     resp = conn.getresponse()
     *     print("HTTP", resp.status, "POP RequestId:", resp.getheader("x-acs-request-id"))
     *     print(resp.read().decode("utf-8"))
     * finally:
     *     conn.close()
     * ```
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
     * Verifies the activation interface for the web-search agent, or applies for initial activation for the current Alibaba Cloud primary account.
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

        if (null !== $request->tenantName) {
            @$body['tenantName'] = $request->tenantName;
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
     * Verifies the activation interface for the web-search agent, or applies for initial activation for the current Alibaba Cloud primary account.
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
     * Uploads audio over a WebSocket connection and receives recognized text, agent responses, and synthesized audio. Supports image and text auxiliary inputs, recognition context, and session history. The operation description covers the complete handshake, control frames, audio frames, response events, and error handling protocols.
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
     * Uploads audio over a WebSocket connection and receives recognized text, agent responses, and synthesized audio. Supports image and text auxiliary inputs, recognition context, and session history. The operation description covers the complete handshake, control frames, audio frames, response events, and error handling protocols.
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
