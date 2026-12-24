<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Qwen2BScan\V20261109;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Qwen2BScan\V20261109\Models\OpenQwenScanServiceRequest;
use AlibabaCloud\SDK\Qwen2BScan\V20261109\Models\OpenQwenScanServiceResponse;
use AlibabaCloud\SDK\Qwen2BScan\V20261109\Models\QwenScanDocRequest;
use AlibabaCloud\SDK\Qwen2BScan\V20261109\Models\QwenScanDocResponse;
use AlibabaCloud\SDK\Qwen2BScan\V20261109\Models\QwenScanOcrRequest;
use AlibabaCloud\SDK\Qwen2BScan\V20261109\Models\QwenScanOcrResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Qwen2BScan extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Qwen2BScan';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = '';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('qwen2bscan', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Qwen2BScan 服务开通：按签名主账号免开通实例，返回实例与订单信息，不执行识别.
     *
     * @param request - OpenQwenScanServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenQwenScanServiceResponse
     *
     * @param OpenQwenScanServiceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return OpenQwenScanServiceResponse
     */
    public function openQwenScanServiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'OpenQwenScanService',
            'version' => '2026-11-09',
            'protocol' => 'HTTPS',
            'pathname' => '/qwenscan/open',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OpenQwenScanServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Qwen2BScan 服务开通：按签名主账号免开通实例，返回实例与订单信息，不执行识别.
     *
     * @param request - OpenQwenScanServiceRequest
     *
     * @returns OpenQwenScanServiceResponse
     *
     * @param OpenQwenScanServiceRequest $request
     *
     * @return OpenQwenScanServiceResponse
     */
    public function openQwenScanService($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->openQwenScanServiceWithOptions($request, $headers, $runtime);
    }

    /**
     * 千问文档大模型.
     *
     * @param request - QwenScanDocRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QwenScanDocResponse
     *
     * @param QwenScanDocRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return QwenScanDocResponse
     */
    public function qwenScanDocWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataBase64) {
            @$body['dataBase64'] = $request->dataBase64;
        }

        if (null !== $request->dataType) {
            @$body['dataType'] = $request->dataType;
        }

        if (null !== $request->dataUrl) {
            @$body['dataUrl'] = $request->dataUrl;
        }

        if (null !== $request->inputConfigs) {
            @$body['inputConfigs'] = $request->inputConfigs;
        }

        if (null !== $request->serviceOption) {
            @$body['serviceOption'] = $request->serviceOption;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QwenScanDoc',
            'version' => '2026-11-09',
            'protocol' => 'HTTPS',
            'pathname' => '/qwenscan/doc',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QwenScanDocResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 千问文档大模型.
     *
     * @param request - QwenScanDocRequest
     *
     * @returns QwenScanDocResponse
     *
     * @param QwenScanDocRequest $request
     *
     * @return QwenScanDocResponse
     */
    public function qwenScanDoc($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->qwenScanDocWithOptions($request, $headers, $runtime);
    }

    /**
     * 千问AI套件智能扫描.
     *
     * @param request - QwenScanOcrRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QwenScanOcrResponse
     *
     * @param QwenScanOcrRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return QwenScanOcrResponse
     */
    public function qwenScanOcrWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataBase64) {
            @$body['dataBase64'] = $request->dataBase64;
        }

        if (null !== $request->dataType) {
            @$body['dataType'] = $request->dataType;
        }

        if (null !== $request->dataUrl) {
            @$body['dataUrl'] = $request->dataUrl;
        }

        if (null !== $request->inputConfigs) {
            @$body['inputConfigs'] = $request->inputConfigs;
        }

        if (null !== $request->serviceOption) {
            @$body['serviceOption'] = $request->serviceOption;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QwenScanOcr',
            'version' => '2026-11-09',
            'protocol' => 'HTTPS',
            'pathname' => '/qwenscan/ocr',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QwenScanOcrResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 千问AI套件智能扫描.
     *
     * @param request - QwenScanOcrRequest
     *
     * @returns QwenScanOcrResponse
     *
     * @param QwenScanOcrRequest $request
     *
     * @return QwenScanOcrResponse
     */
    public function qwenScanOcr($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->qwenScanOcrWithOptions($request, $headers, $runtime);
    }
}
