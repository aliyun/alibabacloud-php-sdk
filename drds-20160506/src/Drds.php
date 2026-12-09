<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Drds\V20160506;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Drds\V20160506\Models\OrderRefundRequest;
use AlibabaCloud\SDK\Drds\V20160506\Models\OrderRefundResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Drds extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Drds';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-1' => 'drds.ap-southeast-1.aliyuncs.com',
            'ap-northeast-2-pop' => 'drds.ap-southeast-1.aliyuncs.com',
            'ap-south-1' => 'drds.ap-southeast-1.aliyuncs.com',
            'ap-southeast-2' => 'drds.ap-southeast-1.aliyuncs.com',
            'ap-southeast-3' => 'drds.ap-southeast-1.aliyuncs.com',
            'ap-southeast-5' => 'drds.ap-southeast-1.aliyuncs.com',
            'cn-beijing-finance-1' => 'drds.aliyuncs.com',
            'cn-beijing-finance-pop' => 'drds.aliyuncs.com',
            'cn-beijing-gov-1' => 'drds.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'drds.aliyuncs.com',
            'cn-chengdu' => 'drds.aliyuncs.com',
            'cn-edge-1' => 'drds.aliyuncs.com',
            'cn-fujian' => 'drds.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'drds.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'drds.aliyuncs.com',
            'cn-hangzhou-finance' => 'drds.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'drds.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'drds.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'drds.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'drds.aliyuncs.com',
            'cn-hangzhou-test-306' => 'drds.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'drds.aliyuncs.com',
            'cn-qingdao-nebula' => 'drds.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'drds.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'drds.aliyuncs.com',
            'cn-shanghai-inner' => 'drds.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'drds.aliyuncs.com',
            'cn-shenzhen-inner' => 'drds.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'drds.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'drds.aliyuncs.com',
            'cn-wuhan' => 'drds.aliyuncs.com',
            'cn-yushanfang' => 'drds.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'drds.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'drds.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'drds.aliyuncs.com',
            'eu-central-1' => 'drds.ap-southeast-1.aliyuncs.com',
            'eu-west-1' => 'drds.ap-southeast-1.aliyuncs.com',
            'eu-west-1-oxs' => 'drds.ap-southeast-1.aliyuncs.com',
            'me-east-1' => 'drds.ap-southeast-1.aliyuncs.com',
            'rus-west-1-pop' => 'drds.ap-southeast-1.aliyuncs.com',
            'us-west-1' => 'drds.ap-southeast-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('drds', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * @param request - OrderRefundRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OrderRefundResponse
     *
     * @param OrderRefundRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return OrderRefundResponse
     */
    public function orderRefundWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->data) {
            @$query['data'] = $request->data;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OrderRefund',
            'version' => '2016-05-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OrderRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - OrderRefundRequest
     *
     * @returns OrderRefundResponse
     *
     * @param OrderRefundRequest $request
     *
     * @return OrderRefundResponse
     */
    public function orderRefund($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->orderRefundWithOptions($request, $runtime);
    }
}
