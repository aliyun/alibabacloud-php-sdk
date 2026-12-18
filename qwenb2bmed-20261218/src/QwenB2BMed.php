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
     * 向千问医疗 Agent 提问并获取回答.
     *
     * @remarks
     * ## 请求说明
     * - 本接口面向千问健康 Agent，支持医疗健康问答及体检报告解读，使用阿里云 OpenAPI 鉴权，请求与响应均采用 JSON 格式。
     * - 调用前需先通过 `QwenB2BMed / OpenService` 开通千问健康服务。
     * ## 关键参数要点
     * - **直达医疗 Agent**：`params.directAgent` 必填，支持 `med_qa`（医疗问答）以及已授权账号下的 `medical_report`（体检报告解读，支持图片/PDF 输入）。
     * - **流式与深度思考**：`params.responseStreaming` 设为 `true` 可开启 SSE 流式返回（以 `complete` / `error` 事件结束）；`params.deepthink` 控制深度思考。
     * - **会话与身份**：`communication.appId` 请填写业务应用标识，`communication.historyOwner` 支持 `CLIENT` 或 `GATEWAY`（仅当设置为 `GATEWAY` 时，千问服务才会存储历史会话信息，否则不存储）；建议保证单次请求的 `communication.requestId` 唯一，便于排查。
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
        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->appScene) {
            @$body['appScene'] = $request->appScene;
        }

        if (null !== $request->historyOwner) {
            @$body['historyOwner'] = $request->historyOwner;
        }

        if (null !== $request->requestId) {
            @$body['requestId'] = $request->requestId;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->userInfo) {
            @$body['userInfo'] = $request->userInfo;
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
     * 向千问医疗 Agent 提问并获取回答.
     *
     * @remarks
     * ## 请求说明
     * - 本接口面向千问健康 Agent，支持医疗健康问答及体检报告解读，使用阿里云 OpenAPI 鉴权，请求与响应均采用 JSON 格式。
     * - 调用前需先通过 `QwenB2BMed / OpenService` 开通千问健康服务。
     * ## 关键参数要点
     * - **直达医疗 Agent**：`params.directAgent` 必填，支持 `med_qa`（医疗问答）以及已授权账号下的 `medical_report`（体检报告解读，支持图片/PDF 输入）。
     * - **流式与深度思考**：`params.responseStreaming` 设为 `true` 可开启 SSE 流式返回（以 `complete` / `error` 事件结束）；`params.deepthink` 控制深度思考。
     * - **会话与身份**：`communication.appId` 请填写业务应用标识，`communication.historyOwner` 支持 `CLIENT` 或 `GATEWAY`（仅当设置为 `GATEWAY` 时，千问服务才会存储历史会话信息，否则不存储）；建议保证单次请求的 `communication.requestId` 唯一，便于排查。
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
        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->appScene) {
            @$body['appScene'] = $request->appScene;
        }

        if (null !== $request->historyOwner) {
            @$body['historyOwner'] = $request->historyOwner;
        }

        if (null !== $request->requestId) {
            @$body['requestId'] = $request->requestId;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->userInfo) {
            @$body['userInfo'] = $request->userInfo;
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
     * 向千问医疗 Agent 提问并获取回答.
     *
     * @remarks
     * ## 请求说明
     * - 本接口面向千问健康 Agent，支持医疗健康问答及体检报告解读，使用阿里云 OpenAPI 鉴权，请求与响应均采用 JSON 格式。
     * - 调用前需先通过 `QwenB2BMed / OpenService` 开通千问健康服务。
     * ## 关键参数要点
     * - **直达医疗 Agent**：`params.directAgent` 必填，支持 `med_qa`（医疗问答）以及已授权账号下的 `medical_report`（体检报告解读，支持图片/PDF 输入）。
     * - **流式与深度思考**：`params.responseStreaming` 设为 `true` 可开启 SSE 流式返回（以 `complete` / `error` 事件结束）；`params.deepthink` 控制深度思考。
     * - **会话与身份**：`communication.appId` 请填写业务应用标识，`communication.historyOwner` 支持 `CLIENT` 或 `GATEWAY`（仅当设置为 `GATEWAY` 时，千问服务才会存储历史会话信息，否则不存储）；建议保证单次请求的 `communication.requestId` 唯一，便于排查。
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
     * 指定医疗模型进行推理.
     *
     * @remarks
     * ## 请求说明
     * - 本接口用于直接调用千问健康医疗大模型进行文本或图文推理，使用阿里云 OpenAPI 鉴权，请求与响应均采用 JSON 格式。
     * - 调用前需先通过 `QwenB2BMed / OpenService` 开通千问健康服务。
     * ## 关键参数要点
     * - **模型选择**：`params.modelName` 必填，请传入已授权的精确模型名（例如 `med_qwen4-vl-125`、`qwen3-vl-32-fec7xzpvec`），字段需严格使用小驼峰命名。
     * - **流式与多模态**：`params.responseStreaming` 设为 `true` 可开启 SSE 流式返回（以 `complete` / `error` 事件结束）；`data.messages[].content` 支持纯文本或图文内容块（HTTPS URL / Base64 图片）。
     * - **会话与身份**：`communication.appId` 请填写业务应用标识，`communication.historyOwner` 支持 `CLIENT` 或 `GATEWAY`（仅当设置为 `GATEWAY` 时，千问服务才会存储历史会话信息，否则不存储）；建议保证单次请求的 `communication.requestId` 唯一，便于排查。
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
        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->appScene) {
            @$body['appScene'] = $request->appScene;
        }

        if (null !== $request->historyOwner) {
            @$body['historyOwner'] = $request->historyOwner;
        }

        if (null !== $request->requestId) {
            @$body['requestId'] = $request->requestId;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->userInfo) {
            @$body['userInfo'] = $request->userInfo;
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
     * 指定医疗模型进行推理.
     *
     * @remarks
     * ## 请求说明
     * - 本接口用于直接调用千问健康医疗大模型进行文本或图文推理，使用阿里云 OpenAPI 鉴权，请求与响应均采用 JSON 格式。
     * - 调用前需先通过 `QwenB2BMed / OpenService` 开通千问健康服务。
     * ## 关键参数要点
     * - **模型选择**：`params.modelName` 必填，请传入已授权的精确模型名（例如 `med_qwen4-vl-125`、`qwen3-vl-32-fec7xzpvec`），字段需严格使用小驼峰命名。
     * - **流式与多模态**：`params.responseStreaming` 设为 `true` 可开启 SSE 流式返回（以 `complete` / `error` 事件结束）；`data.messages[].content` 支持纯文本或图文内容块（HTTPS URL / Base64 图片）。
     * - **会话与身份**：`communication.appId` 请填写业务应用标识，`communication.historyOwner` 支持 `CLIENT` 或 `GATEWAY`（仅当设置为 `GATEWAY` 时，千问服务才会存储历史会话信息，否则不存储）；建议保证单次请求的 `communication.requestId` 唯一，便于排查。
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
        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->appScene) {
            @$body['appScene'] = $request->appScene;
        }

        if (null !== $request->historyOwner) {
            @$body['historyOwner'] = $request->historyOwner;
        }

        if (null !== $request->requestId) {
            @$body['requestId'] = $request->requestId;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->userInfo) {
            @$body['userInfo'] = $request->userInfo;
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
     * 指定医疗模型进行推理.
     *
     * @remarks
     * ## 请求说明
     * - 本接口用于直接调用千问健康医疗大模型进行文本或图文推理，使用阿里云 OpenAPI 鉴权，请求与响应均采用 JSON 格式。
     * - 调用前需先通过 `QwenB2BMed / OpenService` 开通千问健康服务。
     * ## 关键参数要点
     * - **模型选择**：`params.modelName` 必填，请传入已授权的精确模型名（例如 `med_qwen4-vl-125`、`qwen3-vl-32-fec7xzpvec`），字段需严格使用小驼峰命名。
     * - **流式与多模态**：`params.responseStreaming` 设为 `true` 可开启 SSE 流式返回（以 `complete` / `error` 事件结束）；`data.messages[].content` 支持纯文本或图文内容块（HTTPS URL / Base64 图片）。
     * - **会话与身份**：`communication.appId` 请填写业务应用标识，`communication.historyOwner` 支持 `CLIENT` 或 `GATEWAY`（仅当设置为 `GATEWAY` 时，千问服务才会存储历史会话信息，否则不存储）；建议保证单次请求的 `communication.requestId` 唯一，便于排查。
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
     * 为当前阿里云主账号申请开通千问健康服务。
     *
     * @remarks
     * ## 使用说明
     * - 本接口用于为当前阿里云主账号申请开通千问健康服务。
     * - 仅需使用阿里云 OpenAPI 鉴权（`qwenb2bmed:OpenService`），支持阿里云主账号或 RAM 用户调用（**不支持 STS 临时角色**），无需额外业务凭据。
     * - 发送空正文的 HTTPS POST 请求（或仅传空 JSON 对象 `{}`），无需传入业务参数；**调用即提交开通申请**。
     * - 返回 `OPENING` 表示已受理，`ACTIVE` / `ALREADY_OPENED` 表示已开通。
     * ## 常见业务错误
     * - `400 INVALID_REQUEST`：请保持请求正文留空或 `{}`，勿传多余字段。
     * - `403 NANTIANMEN_ACCOUNT_UNVERIFIED`：请使用主账号或获授权 RAM 用户，勿使用 STS 临时角色。
     * - `409 NANTIANMEN_ACCOUNT_ALREADY_BOUND` / `NANTIANMEN_ORDER_OWNERSHIP_CONFLICT`：当前账号或订单存在归属冲突，请提供请求号联系支持。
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
     * 为当前阿里云主账号申请开通千问健康服务。
     *
     * @remarks
     * ## 使用说明
     * - 本接口用于为当前阿里云主账号申请开通千问健康服务。
     * - 仅需使用阿里云 OpenAPI 鉴权（`qwenb2bmed:OpenService`），支持阿里云主账号或 RAM 用户调用（**不支持 STS 临时角色**），无需额外业务凭据。
     * - 发送空正文的 HTTPS POST 请求（或仅传空 JSON 对象 `{}`），无需传入业务参数；**调用即提交开通申请**。
     * - 返回 `OPENING` 表示已受理，`ACTIVE` / `ALREADY_OPENED` 表示已开通。
     * ## 常见业务错误
     * - `400 INVALID_REQUEST`：请保持请求正文留空或 `{}`，勿传多余字段。
     * - `403 NANTIANMEN_ACCOUNT_UNVERIFIED`：请使用主账号或获授权 RAM 用户，勿使用 STS 临时角色。
     * - `409 NANTIANMEN_ACCOUNT_ALREADY_BOUND` / `NANTIANMEN_ORDER_OWNERSHIP_CONFLICT`：当前账号或订单存在归属冲突，请提供请求号联系支持。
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
