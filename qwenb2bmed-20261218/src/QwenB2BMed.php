<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BMed\V20261218;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalAgentChatRequest;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalAgentChatResponse;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalModelInferenceRequest;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalModelInferenceResponse;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\OpenServiceRequest;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\OpenServiceResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class QwenB2BMed extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'QwenB2BMed';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('qwenb2bmed', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Sends a query to the Qwen medical agent and retrieves the response.
     *
     * @remarks
     * ## Request description
     * - This operation is designed for the Qwen health agent and supports medical and health Q&A and physical examination report interpretation. It uses Alibaba Cloud OpenAPI for authentication, and both requests and responses are in JSON format.
     * - Before calling this operation, activate the Qwen health service through `QwenB2BMed / OpenService`.
     * ## Key parameter guidelines
     * - **Direct access to the medical agent**: `params.directAgent` is required. Valid values: `med_qa` for medical Q&A, and `medical_report` for physical examination report interpretation (supports image and PDF input) for accounts with authorization.
     * - **Streaming and deep thinking**: Set `params.responseStreaming` to `true` to enable Server-Sent Events (SSE) streaming responses (which end with a `complete` or `error` event). Use `params.deepthink` to control deep thinking.
     * - **Session and identity**: Specify the business application ID in `communication.appId`. `communication.historyOwner` supports `CLIENT` or `GATEWAY`. The Qwen service stores historical session information only when it is set to `GATEWAY`. Ensure the `communication.requestId` is unique for each request to facilitate troubleshooting.
     *
     * @param request - MedicalAgentChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MedicalAgentChatResponse
     *
     * @param MedicalAgentChatRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return MedicalAgentChatResponse
     */
    public function medicalAgentChatWithSSE($request, $headers, $runtime)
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MedicalAgentChat',
            'version' => '2026-12-18',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/medicalQa',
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

                yield MedicalAgentChatResponse::fromMap([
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
     * Sends a query to the Qwen medical agent and retrieves the response.
     *
     * @remarks
     * ## Request description
     * - This operation is designed for the Qwen health agent and supports medical and health Q&A and physical examination report interpretation. It uses Alibaba Cloud OpenAPI for authentication, and both requests and responses are in JSON format.
     * - Before calling this operation, activate the Qwen health service through `QwenB2BMed / OpenService`.
     * ## Key parameter guidelines
     * - **Direct access to the medical agent**: `params.directAgent` is required. Valid values: `med_qa` for medical Q&A, and `medical_report` for physical examination report interpretation (supports image and PDF input) for accounts with authorization.
     * - **Streaming and deep thinking**: Set `params.responseStreaming` to `true` to enable Server-Sent Events (SSE) streaming responses (which end with a `complete` or `error` event). Use `params.deepthink` to control deep thinking.
     * - **Session and identity**: Specify the business application ID in `communication.appId`. `communication.historyOwner` supports `CLIENT` or `GATEWAY`. The Qwen service stores historical session information only when it is set to `GATEWAY`. Ensure the `communication.requestId` is unique for each request to facilitate troubleshooting.
     *
     * @param request - MedicalAgentChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MedicalAgentChatResponse
     *
     * @param MedicalAgentChatRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return MedicalAgentChatResponse
     */
    public function medicalAgentChatWithOptions($request, $headers, $runtime)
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MedicalAgentChat',
            'version' => '2026-12-18',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/medicalQa',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return MedicalAgentChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a query to the Qwen medical agent and retrieves the response.
     *
     * @remarks
     * ## Request description
     * - This operation is designed for the Qwen health agent and supports medical and health Q&A and physical examination report interpretation. It uses Alibaba Cloud OpenAPI for authentication, and both requests and responses are in JSON format.
     * - Before calling this operation, activate the Qwen health service through `QwenB2BMed / OpenService`.
     * ## Key parameter guidelines
     * - **Direct access to the medical agent**: `params.directAgent` is required. Valid values: `med_qa` for medical Q&A, and `medical_report` for physical examination report interpretation (supports image and PDF input) for accounts with authorization.
     * - **Streaming and deep thinking**: Set `params.responseStreaming` to `true` to enable Server-Sent Events (SSE) streaming responses (which end with a `complete` or `error` event). Use `params.deepthink` to control deep thinking.
     * - **Session and identity**: Specify the business application ID in `communication.appId`. `communication.historyOwner` supports `CLIENT` or `GATEWAY`. The Qwen service stores historical session information only when it is set to `GATEWAY`. Ensure the `communication.requestId` is unique for each request to facilitate troubleshooting.
     *
     * @param request - MedicalAgentChatRequest
     *
     * @returns MedicalAgentChatResponse
     *
     * @param MedicalAgentChatRequest $request
     *
     * @return MedicalAgentChatResponse
     */
    public function medicalAgentChat($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->medicalAgentChatWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs inference by using a specified medical model.
     *
     * @remarks
     * ## Request description
     * - This operation directly invokes the Qwen Health medical large language model for text or image-text inference. It uses Alibaba Cloud OpenAPI authentication. Both requests and responses use the JSON format.
     * - Before you call this operation, you must activate the Qwen Health service by using `QwenB2BMed / OpenService`.
     * ## Key parameter guidelines
     * - **Model selection**: `params.modelName` is required. Specify an authorized exact model name, such as `med_qwen4-vl-125` or `qwen3-vl-32-fec7xzpvec`. The field must strictly use lower camel case.
     * - **Streaming and multimodality**: Set `params.responseStreaming` to `true` to enable Server-Sent Events (SSE) streaming responses, which end with a `complete` or `error` event. `data.messages[].content` supports plain text or image-text content blocks, such as HTTPS URLs or Base64-encoded images.
     * - **Session and identity**: Specify the business application ID in `communication.appId`. `communication.historyOwner` supports `CLIENT` or `GATEWAY`. The Qwen service stores historical session information only when this parameter is set to `GATEWAY`. We recommend that you ensure the `communication.requestId` of each request is unique to facilitate troubleshooting.
     *
     * @param request - MedicalModelInferenceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MedicalModelInferenceResponse
     *
     * @param MedicalModelInferenceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return MedicalModelInferenceResponse
     */
    public function medicalModelInferenceWithSSE($request, $headers, $runtime)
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MedicalModelInference',
            'version' => '2026-12-18',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/directModel',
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

                yield MedicalModelInferenceResponse::fromMap([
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
     * Performs inference by using a specified medical model.
     *
     * @remarks
     * ## Request description
     * - This operation directly invokes the Qwen Health medical large language model for text or image-text inference. It uses Alibaba Cloud OpenAPI authentication. Both requests and responses use the JSON format.
     * - Before you call this operation, you must activate the Qwen Health service by using `QwenB2BMed / OpenService`.
     * ## Key parameter guidelines
     * - **Model selection**: `params.modelName` is required. Specify an authorized exact model name, such as `med_qwen4-vl-125` or `qwen3-vl-32-fec7xzpvec`. The field must strictly use lower camel case.
     * - **Streaming and multimodality**: Set `params.responseStreaming` to `true` to enable Server-Sent Events (SSE) streaming responses, which end with a `complete` or `error` event. `data.messages[].content` supports plain text or image-text content blocks, such as HTTPS URLs or Base64-encoded images.
     * - **Session and identity**: Specify the business application ID in `communication.appId`. `communication.historyOwner` supports `CLIENT` or `GATEWAY`. The Qwen service stores historical session information only when this parameter is set to `GATEWAY`. We recommend that you ensure the `communication.requestId` of each request is unique to facilitate troubleshooting.
     *
     * @param request - MedicalModelInferenceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MedicalModelInferenceResponse
     *
     * @param MedicalModelInferenceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return MedicalModelInferenceResponse
     */
    public function medicalModelInferenceWithOptions($request, $headers, $runtime)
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MedicalModelInference',
            'version' => '2026-12-18',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/directModel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return MedicalModelInferenceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs inference by using a specified medical model.
     *
     * @remarks
     * ## Request description
     * - This operation directly invokes the Qwen Health medical large language model for text or image-text inference. It uses Alibaba Cloud OpenAPI authentication. Both requests and responses use the JSON format.
     * - Before you call this operation, you must activate the Qwen Health service by using `QwenB2BMed / OpenService`.
     * ## Key parameter guidelines
     * - **Model selection**: `params.modelName` is required. Specify an authorized exact model name, such as `med_qwen4-vl-125` or `qwen3-vl-32-fec7xzpvec`. The field must strictly use lower camel case.
     * - **Streaming and multimodality**: Set `params.responseStreaming` to `true` to enable Server-Sent Events (SSE) streaming responses, which end with a `complete` or `error` event. `data.messages[].content` supports plain text or image-text content blocks, such as HTTPS URLs or Base64-encoded images.
     * - **Session and identity**: Specify the business application ID in `communication.appId`. `communication.historyOwner` supports `CLIENT` or `GATEWAY`. The Qwen service stores historical session information only when this parameter is set to `GATEWAY`. We recommend that you ensure the `communication.requestId` of each request is unique to facilitate troubleshooting.
     *
     * @param request - MedicalModelInferenceRequest
     *
     * @returns MedicalModelInferenceResponse
     *
     * @param MedicalModelInferenceRequest $request
     *
     * @return MedicalModelInferenceResponse
     */
    public function medicalModelInference($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->medicalModelInferenceWithOptions($request, $headers, $runtime);
    }

    /**
     * Submits an activation request for the Qwen Health service for the current Alibaba Cloud account.
     *
     * @remarks
     * ## Usage notes
     * - This operation submits an activation request for the Qwen Health service for the current Alibaba Cloud account.
     * - Only Alibaba Cloud OpenAPI authentication (`qwenb2bmed:OpenService`) is required. This operation can be called by an Alibaba Cloud account or a RAM user (**STS temporary roles are not supported**). No additional business credentials are required.
     * - Send an HTTPS POST request with an empty body (or only an empty JSON object `{}`). No business parameters are required. **Calling this operation submits the activation request**.
     * - A return value of `OPENING` indicates that the request is accepted. `ACTIVE` or `ALREADY_OPENED` indicates that the service is activated.
     * ## Common business errors
     * - `400 INVALID_REQUEST`: Keep the request body empty or set it to `{}`. Do not pass extra fields.
     * - `403 NANTIANMEN_ACCOUNT_UNVERIFIED`: Use an Alibaba Cloud account or an authorized RAM user. Do not use an STS temporary role.
     * - `409 NANTIANMEN_ACCOUNT_ALREADY_BOUND` / `NANTIANMEN_ORDER_OWNERSHIP_CONFLICT`: An ownership conflict exists for the current account or order. Provide the request ID and contact support.
     *
     * @param request - OpenServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenServiceResponse
     *
     * @param OpenServiceRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return OpenServiceResponse
     */
    public function openServiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'OpenService',
            'version' => '2026-12-18',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/api/medical/openService',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OpenServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an activation request for the Qwen Health service for the current Alibaba Cloud account.
     *
     * @remarks
     * ## Usage notes
     * - This operation submits an activation request for the Qwen Health service for the current Alibaba Cloud account.
     * - Only Alibaba Cloud OpenAPI authentication (`qwenb2bmed:OpenService`) is required. This operation can be called by an Alibaba Cloud account or a RAM user (**STS temporary roles are not supported**). No additional business credentials are required.
     * - Send an HTTPS POST request with an empty body (or only an empty JSON object `{}`). No business parameters are required. **Calling this operation submits the activation request**.
     * - A return value of `OPENING` indicates that the request is accepted. `ACTIVE` or `ALREADY_OPENED` indicates that the service is activated.
     * ## Common business errors
     * - `400 INVALID_REQUEST`: Keep the request body empty or set it to `{}`. Do not pass extra fields.
     * - `403 NANTIANMEN_ACCOUNT_UNVERIFIED`: Use an Alibaba Cloud account or an authorized RAM user. Do not use an STS temporary role.
     * - `409 NANTIANMEN_ACCOUNT_ALREADY_BOUND` / `NANTIANMEN_ORDER_OWNERSHIP_CONFLICT`: An ownership conflict exists for the current account or order. Provide the request ID and contact support.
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
        $headers = [];

        return $this->openServiceWithOptions($request, $headers, $runtime);
    }
}
