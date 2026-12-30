<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Promotion\V20161220;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Promotion\V20161220\Models\CheckCodeRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\CheckCodeResponse;
use AlibabaCloud\SDK\Promotion\V20161220\Models\ClaimCodeRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\ClaimCodeResponse;
use AlibabaCloud\SDK\Promotion\V20161220\Models\FindCodeRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\FindCodeResponse;
use AlibabaCloud\SDK\Promotion\V20161220\Models\FindLatestUserCodeRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\FindLatestUserCodeResponse;
use AlibabaCloud\SDK\Promotion\V20161220\Models\GetClickDetailRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\GetClickDetailResponse;
use AlibabaCloud\SDK\Promotion\V20161220\Models\GetPromotionClickDetailRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\GetPromotionClickDetailResponse;
use AlibabaCloud\SDK\Promotion\V20161220\Models\SaveCodeCommonUseLogRequest;
use AlibabaCloud\SDK\Promotion\V20161220\Models\SaveCodeCommonUseLogResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Promotion extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Promotion';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = '';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('promotion', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * @param request - CheckCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckCodeResponse
     *
     * @param CheckCodeRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return CheckCodeResponse
     */
    public function checkCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliuid) {
            @$query['aliuid'] = $request->aliuid;
        }

        if (null !== $request->code) {
            @$query['code'] = $request->code;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckCode',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - CheckCodeRequest
     *
     * @returns CheckCodeResponse
     *
     * @param CheckCodeRequest $request
     *
     * @return CheckCodeResponse
     */
    public function checkCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkCodeWithOptions($request, $runtime);
    }

    /**
     * @param request - ClaimCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ClaimCodeResponse
     *
     * @param ClaimCodeRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return ClaimCodeResponse
     */
    public function claimCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliuid) {
            @$query['aliuid'] = $request->aliuid;
        }

        if (null !== $request->definitionCode) {
            @$query['definitionCode'] = $request->definitionCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ClaimCode',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ClaimCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ClaimCodeRequest
     *
     * @returns ClaimCodeResponse
     *
     * @param ClaimCodeRequest $request
     *
     * @return ClaimCodeResponse
     */
    public function claimCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->claimCodeWithOptions($request, $runtime);
    }

    /**
     * @param request - FindCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FindCodeResponse
     *
     * @param FindCodeRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return FindCodeResponse
     */
    public function findCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->code) {
            @$query['code'] = $request->code;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FindCode',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FindCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - FindCodeRequest
     *
     * @returns FindCodeResponse
     *
     * @param FindCodeRequest $request
     *
     * @return FindCodeResponse
     */
    public function findCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->findCodeWithOptions($request, $runtime);
    }

    /**
     * @param request - FindLatestUserCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FindLatestUserCodeResponse
     *
     * @param FindLatestUserCodeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return FindLatestUserCodeResponse
     */
    public function findLatestUserCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliuid) {
            @$query['aliuid'] = $request->aliuid;
        }

        if (null !== $request->definitionCode) {
            @$query['definitionCode'] = $request->definitionCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FindLatestUserCode',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FindLatestUserCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - FindLatestUserCodeRequest
     *
     * @returns FindLatestUserCodeResponse
     *
     * @param FindLatestUserCodeRequest $request
     *
     * @return FindLatestUserCodeResponse
     */
    public function findLatestUserCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->findLatestUserCodeWithOptions($request, $runtime);
    }

    /**
     * @param request - GetClickDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetClickDetailResponse
     *
     * @param GetClickDetailRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetClickDetailResponse
     */
    public function getClickDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->needToDecrypt) {
            @$query['needToDecrypt'] = $request->needToDecrypt;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetClickDetail',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetClickDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetClickDetailRequest
     *
     * @returns GetClickDetailResponse
     *
     * @param GetClickDetailRequest $request
     *
     * @return GetClickDetailResponse
     */
    public function getClickDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getClickDetailWithOptions($request, $runtime);
    }

    /**
     * @param request - GetPromotionClickDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPromotionClickDetailResponse
     *
     * @param GetPromotionClickDetailRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetPromotionClickDetailResponse
     */
    public function getPromotionClickDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->needToDecrypt) {
            @$query['needToDecrypt'] = $request->needToDecrypt;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPromotionClickDetail',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPromotionClickDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetPromotionClickDetailRequest
     *
     * @returns GetPromotionClickDetailResponse
     *
     * @param GetPromotionClickDetailRequest $request
     *
     * @return GetPromotionClickDetailResponse
     */
    public function getPromotionClickDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPromotionClickDetailWithOptions($request, $runtime);
    }

    /**
     * @param request - SaveCodeCommonUseLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveCodeCommonUseLogResponse
     *
     * @param SaveCodeCommonUseLogRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SaveCodeCommonUseLogResponse
     */
    public function saveCodeCommonUseLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->codeId) {
            @$query['codeId'] = $request->codeId;
        }

        if (null !== $request->memo) {
            @$query['memo'] = $request->memo;
        }

        if (null !== $request->usedAliyunId) {
            @$query['usedAliyunId'] = $request->usedAliyunId;
        }

        if (null !== $request->usedScene) {
            @$query['usedScene'] = $request->usedScene;
        }

        if (null !== $request->usedTime) {
            @$query['usedTime'] = $request->usedTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SaveCodeCommonUseLog',
            'version' => '2016-12-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveCodeCommonUseLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - SaveCodeCommonUseLogRequest
     *
     * @returns SaveCodeCommonUseLogResponse
     *
     * @param SaveCodeCommonUseLogRequest $request
     *
     * @return SaveCodeCommonUseLogResponse
     */
    public function saveCodeCommonUseLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveCodeCommonUseLogWithOptions($request, $runtime);
    }
}
