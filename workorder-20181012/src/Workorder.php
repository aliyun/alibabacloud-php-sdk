<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Workorder\V20181012;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Workorder\V20181012\Models\GetAttachTempURLRequest;
use AlibabaCloud\SDK\Workorder\V20181012\Models\GetAttachTempURLResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Workorder extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Workorder';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->_endpointMap = [
            'ap-northeast-1' => 'workorder.ap-northeast-1.aliyuncs.com',
            'ap-southeast-1' => 'workorder.ap-southeast-1.aliyuncs.com',
            'ap-northeast-2' => 'pai-dlc.ap-northeast-2.aliyuncs.com',
            'ap-southeast-6' => 'r-kvstore.ap-southeast-6.aliyuncs.com',
            'ap-southeast-7' => 'clickhouse.aliyuncs.com',
            'ap-southeast-8' => 'mongodb.ap-southeast-8.aliyuncs.com',
            'cn-fuzhou' => 'cs.cn-fuzhou.aliyuncs.com',
            'cn-guangzhou' => 'imm.cn-guangzhou.aliyuncs.com',
            'cn-heyuan' => 'vpc.cn-heyuan.aliyuncs.com',
            'cn-nanjing' => 'nlb.cn-nanjing.aliyuncs.com',
            'cn-wuhan-lr' => 'dts.cn-wuhan-lr.aliyuncs.com',
            'cn-wulanchabu' => 'paillmtrace.cn-wulanchabu.aliyuncs.com',
            'cn-zhengzhou-jva' => 'mse.cn-zhengzhou-jva.aliyuncs.com',
            'cn-zhongwei' => 'eflo-controller.cn-zhongwei.aliyuncs.com',
            'mq-internet-access' => 'ons-share.aliyuncs.com',
            'us-southeast-1' => 'oos.us-southeast-1.aliyuncs.com',
            'sa-east-1' => 'acc.sa-east-1.aliyuncs.com',
            'na-south-1' => 'mongodb.na-south-1.aliyuncs.com',
            'eu-west-3' => 'kms.eu-west-3.aliyuncs.com',
            'eu-west-2' => 'nas.eu-west-2.aliyuncs.com',
            'public' => 'acm.public.aliyuncs.com',
            'me-central-1' => 'mse.me-central-1.aliyuncs.com',
            'cn-wulanchabu-gic-1' => 'cs.cn-wulanchabu-gic-1.aliyuncs.com',
            'cn-heyuan-acdr-1' => 'ros.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('workorder', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * @param request - GetAttachTempURLRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAttachTempURLResponse
     *
     * @param GetAttachTempURLRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetAttachTempURLResponse
     */
    public function getAttachTempURLWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->attachId) {
            @$query['AttachId'] = $request->attachId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAttachTempURL',
            'version' => '2018-10-12',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAttachTempURLResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetAttachTempURLRequest
     *
     * @returns GetAttachTempURLResponse
     *
     * @param GetAttachTempURLRequest $request
     *
     * @return GetAttachTempURLResponse
     */
    public function getAttachTempURL($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAttachTempURLWithOptions($request, $runtime);
    }
}
