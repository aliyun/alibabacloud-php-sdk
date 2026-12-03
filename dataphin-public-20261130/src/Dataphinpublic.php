<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20261130;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dataphinpublic\V20261130\Models\TestFirstAPIRequest;
use AlibabaCloud\SDK\Dataphinpublic\V20261130\Models\TestFirstAPIResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Dataphinpublic extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'dataphin-public';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dataphin-public', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 获取项目详情。
     *
     * @param request - TestFirstAPIRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TestFirstAPIResponse
     *
     * @param TestFirstAPIRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return TestFirstAPIResponse
     */
    public function testFirstAPIWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->opTenantId) {
            @$query['OpTenantId'] = $request->opTenantId;
        }

        if (null !== $request->opUserId) {
            @$query['OpUserId'] = $request->opUserId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TestFirstAPI',
            'version' => '2026-11-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TestFirstAPIResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 获取项目详情。
     *
     * @param request - TestFirstAPIRequest
     *
     * @returns TestFirstAPIResponse
     *
     * @param TestFirstAPIRequest $request
     *
     * @return TestFirstAPIResponse
     */
    public function testFirstAPI($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->testFirstAPIWithOptions($request, $runtime);
    }
}
