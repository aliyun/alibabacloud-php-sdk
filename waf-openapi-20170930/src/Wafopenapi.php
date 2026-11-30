<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\AppOpenAckRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\AppOpenAckResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\CreateDomainConfigRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\CreateDomainConfigResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeDomainNamesRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeDomainNamesResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeDomainsRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeDomainsResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeHttpsCertInUseRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeHttpsCertInUseResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeNeedUpgradeDomainLimitRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeNeedUpgradeDomainLimitResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribePackageRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribePackageResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeQpsRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeQpsResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeRegionStatusRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeRegionStatusResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\ModifyDomainConfigRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\ModifyDomainConfigResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\ModifyDomainPackageCountRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\ModifyDomainPackageCountResponse;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\ModifyWafSwitchRequest;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\ModifyWafSwitchResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Wafopenapi extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'waf-openapi';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-qingdao' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-beijing' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-chengdu' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-zhangjiakou' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-huhehaote' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-hangzhou' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-shanghai' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-shenzhen' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-heyuan' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-wulanchabu' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-hongkong' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'ap-southeast-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'ap-southeast-2' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'ap-southeast-3' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'ap-southeast-5' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'eu-west-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'us-west-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'us-east-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'eu-central-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'me-east-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'ap-south-1' => 'wafopenapi.ap-southeast-1.aliyuncs.com',
            'cn-shanghai-finance-1' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
            'cn-north-2-gov-1' => 'wafopenapi.cn-hangzhou.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('waf-openapi', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 测试.
     *
     * @param request - AppOpenAckRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AppOpenAckResponse
     *
     * @param AppOpenAckRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return AppOpenAckResponse
     */
    public function appOpenAckWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ack) {
            @$query['Ack'] = $request->ack;
        }

        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->asyncMethod) {
            @$query['AsyncMethod'] = $request->asyncMethod;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AppOpenAck',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AppOpenAckResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - AppOpenAckRequest
     *
     * @returns AppOpenAckResponse
     *
     * @param AppOpenAckRequest $request
     *
     * @return AppOpenAckResponse
     */
    public function appOpenAck($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->appOpenAckWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - CreateDomainConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDomainConfigResponse
     *
     * @param CreateDomainConfigRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateDomainConfigResponse
     */
    public function createDomainConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caller) {
            @$query['Caller'] = $request->caller;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->httpPort) {
            @$query['HttpPort'] = $request->httpPort;
        }

        if (null !== $request->httpToUserIp) {
            @$query['HttpToUserIp'] = $request->httpToUserIp;
        }

        if (null !== $request->httpsPort) {
            @$query['HttpsPort'] = $request->httpsPort;
        }

        if (null !== $request->httpsRedirect) {
            @$query['HttpsRedirect'] = $request->httpsRedirect;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->isAccessProduct) {
            @$query['IsAccessProduct'] = $request->isAccessProduct;
        }

        if (null !== $request->isNonStandardPort) {
            @$query['IsNonStandardPort'] = $request->isNonStandardPort;
        }

        if (null !== $request->loadBalancing) {
            @$query['LoadBalancing'] = $request->loadBalancing;
        }

        if (null !== $request->protocols) {
            @$query['Protocols'] = $request->protocols;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->rsType) {
            @$query['RsType'] = $request->rsType;
        }

        if (null !== $request->sourceIps) {
            @$query['SourceIps'] = $request->sourceIps;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDomainConfig',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDomainConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - CreateDomainConfigRequest
     *
     * @returns CreateDomainConfigResponse
     *
     * @param CreateDomainConfigRequest $request
     *
     * @return CreateDomainConfigResponse
     */
    public function createDomainConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDomainConfigWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeDomainNamesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDomainNamesResponse
     *
     * @param DescribeDomainNamesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeDomainNamesResponse
     */
    public function describeDomainNamesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDomainNames',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDomainNamesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeDomainNamesRequest
     *
     * @returns DescribeDomainNamesResponse
     *
     * @param DescribeDomainNamesRequest $request
     *
     * @return DescribeDomainNamesResponse
     */
    public function describeDomainNames($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDomainNamesWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeDomainsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDomainsResponse
     *
     * @param DescribeDomainsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeDomainsResponse
     */
    public function describeDomainsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDomains',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDomainsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeDomainsRequest
     *
     * @returns DescribeDomainsResponse
     *
     * @param DescribeDomainsRequest $request
     *
     * @return DescribeDomainsResponse
     */
    public function describeDomains($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDomainsWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeHttpsCertInUseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHttpsCertInUseResponse
     *
     * @param DescribeHttpsCertInUseRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeHttpsCertInUseResponse
     */
    public function describeHttpsCertInUseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHttpsCertInUse',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHttpsCertInUseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeHttpsCertInUseRequest
     *
     * @returns DescribeHttpsCertInUseResponse
     *
     * @param DescribeHttpsCertInUseRequest $request
     *
     * @return DescribeHttpsCertInUseResponse
     */
    public function describeHttpsCertInUse($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHttpsCertInUseWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeNeedUpgradeDomainLimitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNeedUpgradeDomainLimitResponse
     *
     * @param DescribeNeedUpgradeDomainLimitRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeNeedUpgradeDomainLimitResponse
     */
    public function describeNeedUpgradeDomainLimitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNeedUpgradeDomainLimit',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNeedUpgradeDomainLimitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeNeedUpgradeDomainLimitRequest
     *
     * @returns DescribeNeedUpgradeDomainLimitResponse
     *
     * @param DescribeNeedUpgradeDomainLimitRequest $request
     *
     * @return DescribeNeedUpgradeDomainLimitResponse
     */
    public function describeNeedUpgradeDomainLimit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNeedUpgradeDomainLimitWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribePackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePackageResponse
     *
     * @param DescribePackageRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribePackageResponse
     */
    public function describePackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePackage',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribePackageRequest
     *
     * @returns DescribePackageResponse
     *
     * @param DescribePackageRequest $request
     *
     * @return DescribePackageResponse
     */
    public function describePackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePackageWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeQpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeQpsResponse
     *
     * @param DescribeQpsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DescribeQpsResponse
     */
    public function describeQpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->endMillisecond) {
            @$query['EndMillisecond'] = $request->endMillisecond;
        }

        if (null !== $request->field) {
            @$query['Field'] = $request->field;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->startMillisecond) {
            @$query['StartMillisecond'] = $request->startMillisecond;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeQps',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeQpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeQpsRequest
     *
     * @returns DescribeQpsResponse
     *
     * @param DescribeQpsRequest $request
     *
     * @return DescribeQpsResponse
     */
    public function describeQps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeQpsWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeRegionStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionStatusResponse
     *
     * @param DescribeRegionStatusRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeRegionStatusResponse
     */
    public function describeRegionStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceSource) {
            @$query['InstanceSource'] = $request->instanceSource;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->sourceIp) {
            @$query['SourceIp'] = $request->sourceIp;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegionStatus',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRegionStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeRegionStatusRequest
     *
     * @returns DescribeRegionStatusResponse
     *
     * @param DescribeRegionStatusRequest $request
     *
     * @return DescribeRegionStatusResponse
     */
    public function describeRegionStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRegionStatusWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - DescribeRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - DescribeRegionsRequest
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRegionsWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - ModifyDomainConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDomainConfigResponse
     *
     * @param ModifyDomainConfigRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyDomainConfigResponse
     */
    public function modifyDomainConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caller) {
            @$query['Caller'] = $request->caller;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->httpPort) {
            @$query['HttpPort'] = $request->httpPort;
        }

        if (null !== $request->httpToUserIp) {
            @$query['HttpToUserIp'] = $request->httpToUserIp;
        }

        if (null !== $request->httpsPort) {
            @$query['HttpsPort'] = $request->httpsPort;
        }

        if (null !== $request->httpsRedirect) {
            @$query['HttpsRedirect'] = $request->httpsRedirect;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->isAccessProduct) {
            @$query['IsAccessProduct'] = $request->isAccessProduct;
        }

        if (null !== $request->isNonStandardPort) {
            @$query['IsNonStandardPort'] = $request->isNonStandardPort;
        }

        if (null !== $request->loadBalancing) {
            @$query['LoadBalancing'] = $request->loadBalancing;
        }

        if (null !== $request->protocols) {
            @$query['Protocols'] = $request->protocols;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->rsType) {
            @$query['RsType'] = $request->rsType;
        }

        if (null !== $request->sourceIps) {
            @$query['SourceIps'] = $request->sourceIps;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDomainConfig',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDomainConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - ModifyDomainConfigRequest
     *
     * @returns ModifyDomainConfigResponse
     *
     * @param ModifyDomainConfigRequest $request
     *
     * @return ModifyDomainConfigResponse
     */
    public function modifyDomainConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDomainConfigWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - ModifyDomainPackageCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDomainPackageCountResponse
     *
     * @param ModifyDomainPackageCountRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyDomainPackageCountResponse
     */
    public function modifyDomainPackageCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainPackageCount) {
            @$query['DomainPackageCount'] = $request->domainPackageCount;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDomainPackageCount',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDomainPackageCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - ModifyDomainPackageCountRequest
     *
     * @returns ModifyDomainPackageCountResponse
     *
     * @param ModifyDomainPackageCountRequest $request
     *
     * @return ModifyDomainPackageCountResponse
     */
    public function modifyDomainPackageCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDomainPackageCountWithOptions($request, $runtime);
    }

    /**
     * 测试.
     *
     * @param request - ModifyWafSwitchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyWafSwitchResponse
     *
     * @param ModifyWafSwitchRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ModifyWafSwitchResponse
     */
    public function modifyWafSwitchWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->caller) {
            @$query['Caller'] = $request->caller;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->serviceOn) {
            @$query['ServiceOn'] = $request->serviceOn;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyWafSwitch',
            'version' => '2017-09-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyWafSwitchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 测试.
     *
     * @param request - ModifyWafSwitchRequest
     *
     * @returns ModifyWafSwitchResponse
     *
     * @param ModifyWafSwitchRequest $request
     *
     * @return ModifyWafSwitchResponse
     */
    public function modifyWafSwitch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyWafSwitchWithOptions($request, $runtime);
    }
}
