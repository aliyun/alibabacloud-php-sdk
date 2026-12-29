<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentApiGrayStatusRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentApiGrayStatusResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactProductsRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactProductsResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactRegionsRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactRegionsResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentProgressRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentProgressResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentsRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentsResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListSupportedProductsRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListSupportedProductsResponse;
use AlibabaCloud\SDK\Health\V20261215\Models\ListSupportedRegionsRequest;
use AlibabaCloud\SDK\Health\V20261215\Models\ListSupportedRegionsResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Health extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Health';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->_endpointMap = [
            'cn-hangzhou' => 'health-vpc.cn-hangzhou.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('health', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 查询服务事件基础信息.
     *
     * @param request - GetIncidentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIncidentResponse
     *
     * @param GetIncidentRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetIncidentResponse
     */
    public function getIncidentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->incidentId) {
            @$query['IncidentId'] = $request->incidentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIncident',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIncidentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询服务事件基础信息.
     *
     * @param request - GetIncidentRequest
     *
     * @returns GetIncidentResponse
     *
     * @param GetIncidentRequest $request
     *
     * @return GetIncidentResponse
     */
    public function getIncident($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIncidentWithOptions($request, $runtime);
    }

    /**
     * 查询当前用户的服务事件OpenAPI灰度状态
     *
     * @param request - GetIncidentApiGrayStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIncidentApiGrayStatusResponse
     *
     * @param GetIncidentApiGrayStatusRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetIncidentApiGrayStatusResponse
     */
    public function getIncidentApiGrayStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetIncidentApiGrayStatus',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIncidentApiGrayStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询当前用户的服务事件OpenAPI灰度状态
     *
     * @param request - GetIncidentApiGrayStatusRequest
     *
     * @returns GetIncidentApiGrayStatusResponse
     *
     * @param GetIncidentApiGrayStatusRequest $request
     *
     * @return GetIncidentApiGrayStatusResponse
     */
    public function getIncidentApiGrayStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIncidentApiGrayStatusWithOptions($request, $runtime);
    }

    /**
     * 查询服务事件影响产品
     *
     * @param request - ListIncidentImpactProductsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentImpactProductsResponse
     *
     * @param ListIncidentImpactProductsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListIncidentImpactProductsResponse
     */
    public function listIncidentImpactProductsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->incidentId) {
            @$query['IncidentId'] = $request->incidentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidentImpactProducts',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentImpactProductsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询服务事件影响产品
     *
     * @param request - ListIncidentImpactProductsRequest
     *
     * @returns ListIncidentImpactProductsResponse
     *
     * @param ListIncidentImpactProductsRequest $request
     *
     * @return ListIncidentImpactProductsResponse
     */
    public function listIncidentImpactProducts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentImpactProductsWithOptions($request, $runtime);
    }

    /**
     * 查询服务事件影响地域
     *
     * @param request - ListIncidentImpactRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentImpactRegionsResponse
     *
     * @param ListIncidentImpactRegionsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListIncidentImpactRegionsResponse
     */
    public function listIncidentImpactRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->incidentId) {
            @$query['IncidentId'] = $request->incidentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidentImpactRegions',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentImpactRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询服务事件影响地域
     *
     * @param request - ListIncidentImpactRegionsRequest
     *
     * @returns ListIncidentImpactRegionsResponse
     *
     * @param ListIncidentImpactRegionsRequest $request
     *
     * @return ListIncidentImpactRegionsResponse
     */
    public function listIncidentImpactRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentImpactRegionsWithOptions($request, $runtime);
    }

    /**
     * 分页查询服务事件影响资源.
     *
     * @param request - ListIncidentImpactResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentImpactResourcesResponse
     *
     * @param ListIncidentImpactResourcesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListIncidentImpactResourcesResponse
     */
    public function listIncidentImpactResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->incidentId) {
            @$query['IncidentId'] = $request->incidentId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidentImpactResources',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentImpactResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询服务事件影响资源.
     *
     * @param request - ListIncidentImpactResourcesRequest
     *
     * @returns ListIncidentImpactResourcesResponse
     *
     * @param ListIncidentImpactResourcesRequest $request
     *
     * @return ListIncidentImpactResourcesResponse
     */
    public function listIncidentImpactResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentImpactResourcesWithOptions($request, $runtime);
    }

    /**
     * 查询服务事件处理进展.
     *
     * @param request - ListIncidentProgressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentProgressResponse
     *
     * @param ListIncidentProgressRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListIncidentProgressResponse
     */
    public function listIncidentProgressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->incidentId) {
            @$query['IncidentId'] = $request->incidentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidentProgress',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentProgressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询服务事件处理进展.
     *
     * @param request - ListIncidentProgressRequest
     *
     * @returns ListIncidentProgressResponse
     *
     * @param ListIncidentProgressRequest $request
     *
     * @return ListIncidentProgressResponse
     */
    public function listIncidentProgress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentProgressWithOptions($request, $runtime);
    }

    /**
     * 分页查询服务事件列表（含已完成）.
     *
     * @param request - ListIncidentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentsResponse
     *
     * @param ListIncidentsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListIncidentsResponse
     */
    public function listIncidentsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->regionCode) {
            @$query['RegionCode'] = $request->regionCode;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidents',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIncidentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 分页查询服务事件列表（含已完成）.
     *
     * @param request - ListIncidentsRequest
     *
     * @returns ListIncidentsResponse
     *
     * @param ListIncidentsRequest $request
     *
     * @return ListIncidentsResponse
     */
    public function listIncidents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIncidentsWithOptions($request, $runtime);
    }

    /**
     * 查询进行中的服务异常事件列表.
     *
     * @param request - ListServiceIncidentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceIncidentsResponse
     *
     * @param ListServiceIncidentsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListServiceIncidentsResponse
     */
    public function listServiceIncidentsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->regionCode) {
            @$query['RegionCode'] = $request->regionCode;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServiceIncidents',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListServiceIncidentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询进行中的服务异常事件列表.
     *
     * @param request - ListServiceIncidentsRequest
     *
     * @returns ListServiceIncidentsResponse
     *
     * @param ListServiceIncidentsRequest $request
     *
     * @return ListServiceIncidentsResponse
     */
    public function listServiceIncidents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listServiceIncidentsWithOptions($request, $runtime);
    }

    /**
     * 查询服务事件支持的产品数据集.
     *
     * @param request - ListSupportedProductsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSupportedProductsResponse
     *
     * @param ListSupportedProductsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListSupportedProductsResponse
     */
    public function listSupportedProductsWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListSupportedProducts',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSupportedProductsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询服务事件支持的产品数据集.
     *
     * @param request - ListSupportedProductsRequest
     *
     * @returns ListSupportedProductsResponse
     *
     * @param ListSupportedProductsRequest $request
     *
     * @return ListSupportedProductsResponse
     */
    public function listSupportedProducts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSupportedProductsWithOptions($request, $runtime);
    }

    /**
     * 查询服务事件支持的地域数据集.
     *
     * @param request - ListSupportedRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSupportedRegionsResponse
     *
     * @param ListSupportedRegionsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListSupportedRegionsResponse
     */
    public function listSupportedRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListSupportedRegions',
            'version' => '2026-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSupportedRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询服务事件支持的地域数据集.
     *
     * @param request - ListSupportedRegionsRequest
     *
     * @returns ListSupportedRegionsResponse
     *
     * @param ListSupportedRegionsRequest $request
     *
     * @return ListSupportedRegionsResponse
     */
    public function listSupportedRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSupportedRegionsWithOptions($request, $runtime);
    }
}
