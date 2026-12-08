<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssAgent\V20260622;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\ChatRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\ChatResponse;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\ConfirmRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\ConfirmResponse;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\GetCreditsQuotaRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\GetCreditsQuotaResponse;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\GetCreditsUsageRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\GetCreditsUsageResponse;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\GetSessionContentRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\GetSessionContentResponse;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\InterruptRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\InterruptResponse;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\SetCreditsQuotaRequest;
use AlibabaCloud\SDK\OssAgent\V20260622\Models\SetCreditsQuotaResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class OssAgent extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'OssAgent';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ossagent', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Streams chat messages.
     *
     * @param request - ChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatResponse
     *
     * @param ChatRequest    $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ChatResponse
     */
    public function chatWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->env) {
            @$query['env'] = $request->env;
        }

        $body = [];
        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Chat',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/chat/stream',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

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
     * Streams chat messages.
     *
     * @param request - ChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatResponse
     *
     * @param ChatRequest    $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ChatResponse
     */
    public function chatWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->env) {
            @$query['env'] = $request->env;
        }

        $body = [];
        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Chat',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/chat/stream',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return ChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Streams chat messages.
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
        $headers = [];

        return $this->chatWithOptions($request, $headers, $runtime);
    }

    /**
     * Confirms a tool call.
     *
     * @param request - ConfirmRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfirmResponse
     *
     * @param ConfirmRequest $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ConfirmResponse
     */
    public function confirmWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->env) {
            @$query['env'] = $request->env;
        }

        $body = [];
        if (null !== $request->confirmed) {
            @$body['confirmed'] = $request->confirmed;
        }

        if (null !== $request->phase) {
            @$body['phase'] = $request->phase;
        }

        if (null !== $request->reason) {
            @$body['reason'] = $request->reason;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->toolCalls) {
            @$body['toolCalls'] = $request->toolCalls;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Confirm',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/chat/confirm',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield ConfirmResponse::fromMap([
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
     * Confirms a tool call.
     *
     * @param request - ConfirmRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfirmResponse
     *
     * @param ConfirmRequest $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ConfirmResponse
     */
    public function confirmWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->env) {
            @$query['env'] = $request->env;
        }

        $body = [];
        if (null !== $request->confirmed) {
            @$body['confirmed'] = $request->confirmed;
        }

        if (null !== $request->phase) {
            @$body['phase'] = $request->phase;
        }

        if (null !== $request->reason) {
            @$body['reason'] = $request->reason;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->toolCalls) {
            @$body['toolCalls'] = $request->toolCalls;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Confirm',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/chat/confirm',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return ConfirmResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Confirms a tool call.
     *
     * @param request - ConfirmRequest
     *
     * @returns ConfirmResponse
     *
     * @param ConfirmRequest $request
     *
     * @return ConfirmResponse
     */
    public function confirm($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->confirmWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the monthly Credits usage quota configuration for the Alibaba Cloud account.
     *
     * @param request - GetCreditsQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCreditsQuotaResponse
     *
     * @param GetCreditsQuotaRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetCreditsQuotaResponse
     */
    public function getCreditsQuotaWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCreditsQuota',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/oss/agent/get_credits_quota.json',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCreditsQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the monthly Credits usage quota configuration for the Alibaba Cloud account.
     *
     * @param request - GetCreditsQuotaRequest
     *
     * @returns GetCreditsQuotaResponse
     *
     * @param GetCreditsQuotaRequest $request
     *
     * @return GetCreditsQuotaResponse
     */
    public function getCreditsQuota($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCreditsQuotaWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the monthly credits usage of OSS Agent.
     *
     * @param request - GetCreditsUsageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCreditsUsageResponse
     *
     * @param GetCreditsUsageRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetCreditsUsageResponse
     */
    public function getCreditsUsageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCreditsUsage',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/oss/agent/get_credits_usage.json',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCreditsUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the monthly credits usage of OSS Agent.
     *
     * @param request - GetCreditsUsageRequest
     *
     * @returns GetCreditsUsageResponse
     *
     * @param GetCreditsUsageRequest $request
     *
     * @return GetCreditsUsageResponse
     */
    public function getCreditsUsage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCreditsUsageWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the detailed content of a session. Only sessions generated by the current account can be queried.
     *
     * @param request - GetSessionContentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionContentResponse
     *
     * @param GetSessionContentRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetSessionContentResponse
     */
    public function getSessionContentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->env) {
            @$query['env'] = $request->env;
        }

        if (null !== $request->sessionId) {
            @$query['sessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSessionContent',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/oss/agent/get_session_content.json',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSessionContentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the detailed content of a session. Only sessions generated by the current account can be queried.
     *
     * @param request - GetSessionContentRequest
     *
     * @returns GetSessionContentResponse
     *
     * @param GetSessionContentRequest $request
     *
     * @return GetSessionContentResponse
     */
    public function getSessionContent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSessionContentWithOptions($request, $headers, $runtime);
    }

    /**
     * Interrupts a chat session.
     *
     * @param request - InterruptRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InterruptResponse
     *
     * @param string           $sessionId
     * @param InterruptRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return InterruptResponse
     */
    public function interruptWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->env) {
            @$query['env'] = $request->env;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'Interrupt',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/chat/interrupt/' . Url::percentEncode($sessionId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return InterruptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Interrupts a chat session.
     *
     * @param request - InterruptRequest
     *
     * @returns InterruptResponse
     *
     * @param string           $sessionId
     * @param InterruptRequest $request
     *
     * @return InterruptResponse
     */
    public function interrupt($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->interruptWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Sets the monthly Credits usage quota for the Alibaba Cloud account.
     *
     * @param request - SetCreditsQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetCreditsQuotaResponse
     *
     * @param SetCreditsQuotaRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return SetCreditsQuotaResponse
     */
    public function setCreditsQuotaWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->quota) {
            @$body['quota'] = $request->quota;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetCreditsQuota',
            'version' => '2026-06-22',
            'protocol' => 'HTTPS',
            'pathname' => '/api/oss/agent/set_credits_quota.json',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetCreditsQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the monthly Credits usage quota for the Alibaba Cloud account.
     *
     * @param request - SetCreditsQuotaRequest
     *
     * @returns SetCreditsQuotaResponse
     *
     * @param SetCreditsQuotaRequest $request
     *
     * @return SetCreditsQuotaResponse
     */
    public function setCreditsQuota($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setCreditsQuotaWithOptions($request, $headers, $runtime);
    }
}
