<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\BuyLxCommodityRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\BuyLxCommodityResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CancelCloneNamespaceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CancelCloneNamespaceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CloneNamespaceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CloneNamespaceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CloneNamespaceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CloseFlinkAiServiceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CloseFlinkAiServiceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertHybridInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertHybridInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertHybridInstanceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertInstanceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertPrepayInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ConvertPrepayInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateFlussInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateFlussInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateFlussInstanceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateInstanceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateNamespaceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateNamespaceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CreateNamespaceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DeleteInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DeleteInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DeleteNamespaceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DeleteNamespaceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeFlussInstancesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeFlussInstancesResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeInstancesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeInstancesResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeInstancesShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeNamespacesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeNamespacesResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeNamespacesShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeSupportedRegionsResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeSupportedZonesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeSupportedZonesResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\GetFlinkAiServiceFreeQuotaRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\GetFlinkAiServiceFreeQuotaResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\GetFlinkAiServiceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\GetFlinkAiServiceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyAiServiceProtectionRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyAiServiceProtectionResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyDnsRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyDnsResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyDnsShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyElasticResourceSpecRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyElasticResourceSpecResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyElasticResourceSpecShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyFlussInstanceSpecRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyFlussInstanceSpecResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyFlussInstanceSpecShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceMetadataRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceMetadataResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceMonitorTypeRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceMonitorTypeResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceSpecRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceSpecResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceSpecShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceVswitchRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceVswitchResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyInstanceVswitchShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyNamespaceSpecV2Request;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyNamespaceSpecV2Response;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyNamespaceSpecV2ShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyPrepayInstanceSpecRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyPrepayInstanceSpecResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyPrepayInstanceSpecShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyPrepayNamespaceSpecRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyPrepayNamespaceSpecResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\ModifyPrepayNamespaceSpecShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\OpenFlinkAiServiceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\OpenFlinkAiServiceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryConvertInstancePriceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryConvertInstancePriceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryConvertInstancePriceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryConvertPrepayInstancePriceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryConvertPrepayInstancePriceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryCreateInstancePriceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryCreateInstancePriceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryCreateInstancePriceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryModifyInstancePriceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryModifyInstancePriceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryModifyInstancePriceShrinkRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryRenewInstancePriceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\QueryRenewInstancePriceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\RenewInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\RenewInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\TerminateHybridInstanceRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\TerminateHybridInstanceResponse;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\UntagResourcesResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Foasconsole extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'foasconsole';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->_endpointMap = [
            'cn-wulanchabu' => 'foasconsole.cn-wulanchabu.aliyuncs.com',
            'cn-beijing' => 'foasconsole.cn-beijing.aliyuncs.com',
            'cn-qingdao' => 'foasconsole.cn-qingdao.aliyuncs.com',
            'cn-shanghai' => 'foasconsole.cn-shanghai.aliyuncs.com',
            'cn-hongkong' => 'foasconsole.cn-hongkong.aliyuncs.com',
            'cn-zhangjiakou' => 'foasconsole.cn-zhangjiakou.aliyuncs.com',
            'cn-shenzhen' => 'foasconsole.cn-shenzhen.aliyuncs.com',
            'ap-northeast-1' => 'foasconsole.ap-northeast-1.aliyuncs.com',
            'ap-southeast-1' => 'foasconsole.ap-southeast-1.aliyuncs.com',
            'ap-southeast-3' => 'foasconsole.ap-southeast-3.aliyuncs.com',
            'ap-southeast-5' => 'foasconsole.ap-southeast-5.aliyuncs.com',
            'cn-hangzhou' => 'foasconsole.cn-hangzhou.aliyuncs.com',
            'us-east-1' => 'foasconsole.us-east-1.aliyuncs.com',
            'eu-west-1' => 'foasconsole.eu-west-1.aliyuncs.com',
            'us-west-1' => 'foasconsole.us-west-1.aliyuncs.com',
            'eu-central-1' => 'foasconsole.eu-central-1.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'foasconsole.cn-shenzhen-finance-1.aliyuncs.com',
            'cn-shanghai-finance-1' => 'foasconsole.cn-shanghai-finance-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('foasconsole', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Purchases other Lingxiao resources.
     *
     * @param request - BuyLxCommodityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BuyLxCommodityResponse
     *
     * @param BuyLxCommodityRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return BuyLxCommodityResponse
     */
    public function buyLxCommodityWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->buyLxCommodityRequest) {
            @$bodyFlat['BuyLxCommodityRequest'] = $request->buyLxCommodityRequest;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BuyLxCommodity',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BuyLxCommodityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Purchases other Lingxiao resources.
     *
     * @param request - BuyLxCommodityRequest
     *
     * @returns BuyLxCommodityResponse
     *
     * @param BuyLxCommodityRequest $request
     *
     * @return BuyLxCommodityResponse
     */
    public function buyLxCommodity($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->buyLxCommodityWithOptions($request, $runtime);
    }

    /**
     * Cancels cross-workspace project space replication.
     *
     * @param request - CancelCloneNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelCloneNamespaceResponse
     *
     * @param CancelCloneNamespaceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CancelCloneNamespaceResponse
     */
    public function cancelCloneNamespaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelCloneNamespace',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelCloneNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels cross-workspace project space replication.
     *
     * @param request - CancelCloneNamespaceRequest
     *
     * @returns CancelCloneNamespaceResponse
     *
     * @param CancelCloneNamespaceRequest $request
     *
     * @return CancelCloneNamespaceResponse
     */
    public function cancelCloneNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelCloneNamespaceWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource group.
     *
     * @param request - ChangeResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource group.
     *
     * @param request - ChangeResourceGroupRequest
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Copies a project across workspaces.
     *
     * @param tmpReq - CloneNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloneNamespaceResponse
     *
     * @param CloneNamespaceRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return CloneNamespaceResponse
     */
    public function cloneNamespaceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CloneNamespaceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->deploymentIds) {
            $request->deploymentIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->deploymentIds, 'DeploymentIds', 'json');
        }

        if (null !== $tmpReq->selectedCloneTypes) {
            $request->selectedCloneTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->selectedCloneTypes, 'SelectedCloneTypes', 'json');
        }

        $query = [];
        if (null !== $request->cloneDeploymentWithState) {
            @$query['CloneDeploymentWithState'] = $request->cloneDeploymentWithState;
        }

        if (null !== $request->cloneType) {
            @$query['CloneType'] = $request->cloneType;
        }

        if (null !== $request->cloneVersion) {
            @$query['CloneVersion'] = $request->cloneVersion;
        }

        if (null !== $request->deploymentCloneType) {
            @$query['DeploymentCloneType'] = $request->deploymentCloneType;
        }

        if (null !== $request->deploymentIdsShrink) {
            @$query['DeploymentIds'] = $request->deploymentIdsShrink;
        }

        if (null !== $request->errorHandlingMode) {
            @$query['ErrorHandlingMode'] = $request->errorHandlingMode;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->runningStreamDeploymentCloneMode) {
            @$query['RunningStreamDeploymentCloneMode'] = $request->runningStreamDeploymentCloneMode;
        }

        if (null !== $request->selectedCloneTypesShrink) {
            @$query['SelectedCloneTypes'] = $request->selectedCloneTypesShrink;
        }

        if (null !== $request->sourceInstanceId) {
            @$query['SourceInstanceId'] = $request->sourceInstanceId;
        }

        if (null !== $request->sourceNamespace) {
            @$query['SourceNamespace'] = $request->sourceNamespace;
        }

        if (null !== $request->targetInstanceId) {
            @$query['TargetInstanceId'] = $request->targetInstanceId;
        }

        if (null !== $request->targetNamespace) {
            @$query['TargetNamespace'] = $request->targetNamespace;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CloneNamespace',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloneNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Copies a project across workspaces.
     *
     * @param request - CloneNamespaceRequest
     *
     * @returns CloneNamespaceResponse
     *
     * @param CloneNamespaceRequest $request
     *
     * @return CloneNamespaceResponse
     */
    public function cloneNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cloneNamespaceWithOptions($request, $runtime);
    }

    /**
     * Disables the Flink AI service.
     *
     * @remarks
     * Disables the Flink AI service.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CloseFlinkAiServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloseFlinkAiServiceResponse
     *
     * @param CloseFlinkAiServiceRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CloseFlinkAiServiceResponse
     */
    public function closeFlinkAiServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CloseFlinkAiService',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloseFlinkAiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the Flink AI service.
     *
     * @remarks
     * Disables the Flink AI service.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CloseFlinkAiServiceRequest
     *
     * @returns CloseFlinkAiServiceResponse
     *
     * @param CloseFlinkAiServiceRequest $request
     *
     * @return CloseFlinkAiServiceResponse
     */
    public function closeFlinkAiService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->closeFlinkAiServiceWithOptions($request, $runtime);
    }

    /**
     * Converts a subscription instance to a hybrid billing instance.
     *
     * @remarks
     * *Before using this operation, make sure you fully understand the billing method and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/hybrid-pricing) of hybrid billing for Fully Managed Flink.**
     *
     * @param tmpReq - ConvertHybridInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConvertHybridInstanceResponse
     *
     * @param ConvertHybridInstanceRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return ConvertHybridInstanceResponse
     */
    public function convertHybridInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ConvertHybridInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$query['ResourceSpec'] = $request->resourceSpecShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConvertHybridInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConvertHybridInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts a subscription instance to a hybrid billing instance.
     *
     * @remarks
     * *Before using this operation, make sure you fully understand the billing method and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/hybrid-pricing) of hybrid billing for Fully Managed Flink.**
     *
     * @param request - ConvertHybridInstanceRequest
     *
     * @returns ConvertHybridInstanceResponse
     *
     * @param ConvertHybridInstanceRequest $request
     *
     * @return ConvertHybridInstanceResponse
     */
    public function convertHybridInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->convertHybridInstanceWithOptions($request, $runtime);
    }

    /**
     * Converts a pay-as-you-go workspace to a subscription workspace.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/switch-from-pay-as-you-go-to-subscription) of fully managed Flink before you call this operation.**
     *
     * @param tmpReq - ConvertInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConvertInstanceResponse
     *
     * @param ConvertInstanceRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ConvertInstanceResponse
     */
    public function convertInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ConvertInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->namespaceResourceSpecs) {
            $request->namespaceResourceSpecsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->namespaceResourceSpecs, 'NamespaceResourceSpecs', 'json');
        }

        $body = [];
        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->isAutoRenew) {
            @$body['IsAutoRenew'] = $request->isAutoRenew;
        }

        if (null !== $request->namespaceResourceSpecsShrink) {
            @$body['NamespaceResourceSpecs'] = $request->namespaceResourceSpecsShrink;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ConvertInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConvertInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts a pay-as-you-go workspace to a subscription workspace.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/switch-from-pay-as-you-go-to-subscription) of fully managed Flink before you call this operation.**
     *
     * @param request - ConvertInstanceRequest
     *
     * @returns ConvertInstanceResponse
     *
     * @param ConvertInstanceRequest $request
     *
     * @return ConvertInstanceResponse
     */
    public function convertInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->convertInstanceWithOptions($request, $runtime);
    }

    /**
     * Converts a subscription instance to pay-as-you-go.
     *
     * @remarks
     * Before using this operation, make sure that you fully understand the [billing methods and pricing](https://www.alibabacloud.com/help/en/flink/product-overview/switch-from-subscription-to-pay-as-you-go) of Alibaba Cloud Realtime Compute for Apache Flink.
     *
     * @param request - ConvertPrepayInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConvertPrepayInstanceResponse
     *
     * @param ConvertPrepayInstanceRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ConvertPrepayInstanceResponse
     */
    public function convertPrepayInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ConvertPrepayInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConvertPrepayInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts a subscription instance to pay-as-you-go.
     *
     * @remarks
     * Before using this operation, make sure that you fully understand the [billing methods and pricing](https://www.alibabacloud.com/help/en/flink/product-overview/switch-from-subscription-to-pay-as-you-go) of Alibaba Cloud Realtime Compute for Apache Flink.
     *
     * @param request - ConvertPrepayInstanceRequest
     *
     * @returns ConvertPrepayInstanceResponse
     *
     * @param ConvertPrepayInstanceRequest $request
     *
     * @return ConvertPrepayInstanceResponse
     */
    public function convertPrepayInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->convertPrepayInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a Fluss instance.
     *
     * @param tmpReq - CreateFlussInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFlussInstanceResponse
     *
     * @param CreateFlussInstanceRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return CreateFlussInstanceResponse
     */
    public function createFlussInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateFlussInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->flussResourceSpec) {
            $request->flussResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->flussResourceSpec, 'FlussResourceSpec', 'json');
        }

        if (null !== $tmpReq->vSwitchIds) {
            $request->vSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->vSwitchIds, 'VSwitchIds', 'json');
        }

        $body = [];
        if (null !== $request->autoRenew) {
            @$body['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->flussResourceSpecShrink) {
            @$body['FlussResourceSpec'] = $request->flussResourceSpecShrink;
        }

        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        if (null !== $request->vSwitchIdsShrink) {
            @$body['VSwitchIds'] = $request->vSwitchIdsShrink;
        }

        if (null !== $request->vpcId) {
            @$body['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateFlussInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateFlussInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Fluss instance.
     *
     * @param request - CreateFlussInstanceRequest
     *
     * @returns CreateFlussInstanceResponse
     *
     * @param CreateFlussInstanceRequest $request
     *
     * @return CreateFlussInstanceResponse
     */
    public function createFlussInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createFlussInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a subscription or pay-as-you-go fully managed Flink workspace.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/billing-overview) of fully managed Flink.**
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official Skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the operation directly, append the AlibabaCloud-Agent-Skills/custom identifier to the User-Agent in the request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param tmpReq - CreateInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInstanceResponse
     *
     * @param CreateInstanceRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return CreateInstanceResponse
     */
    public function createInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->defaultHaNamespaceResourceSpec) {
            $request->defaultHaNamespaceResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->defaultHaNamespaceResourceSpec, 'DefaultHaNamespaceResourceSpec', 'json');
        }

        if (null !== $tmpReq->defaultNamespaceResourceSpec) {
            $request->defaultNamespaceResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->defaultNamespaceResourceSpec, 'DefaultNamespaceResourceSpec', 'json');
        }

        if (null !== $tmpReq->haResourceSpec) {
            $request->haResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haResourceSpec, 'HaResourceSpec', 'json');
        }

        if (null !== $tmpReq->haVSwitchIds) {
            $request->haVSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haVSwitchIds, 'HaVSwitchIds', 'json');
        }

        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        if (null !== $tmpReq->storage) {
            $request->storageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->storage, 'Storage', 'json');
        }

        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'Tag', 'json');
        }

        if (null !== $tmpReq->vSwitchIds) {
            $request->vSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->vSwitchIds, 'VSwitchIds', 'json');
        }

        $body = [];
        if (null !== $request->architectureType) {
            @$body['ArchitectureType'] = $request->architectureType;
        }

        if (null !== $request->autoRenew) {
            @$body['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->defaultHaNamespaceResourceSpecShrink) {
            @$body['DefaultHaNamespaceResourceSpec'] = $request->defaultHaNamespaceResourceSpecShrink;
        }

        if (null !== $request->defaultNamespaceResourceSpecShrink) {
            @$body['DefaultNamespaceResourceSpec'] = $request->defaultNamespaceResourceSpecShrink;
        }

        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->extra) {
            @$body['Extra'] = $request->extra;
        }

        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->haResourceSpecShrink) {
            @$body['HaResourceSpec'] = $request->haResourceSpecShrink;
        }

        if (null !== $request->haVSwitchIdsShrink) {
            @$body['HaVSwitchIds'] = $request->haVSwitchIdsShrink;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->monitorType) {
            @$body['MonitorType'] = $request->monitorType;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        if (null !== $request->storageShrink) {
            @$body['Storage'] = $request->storageShrink;
        }

        if (null !== $request->tagShrink) {
            @$body['Tag'] = $request->tagShrink;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        if (null !== $request->vSwitchIdsShrink) {
            @$body['VSwitchIds'] = $request->vSwitchIdsShrink;
        }

        if (null !== $request->vpcId) {
            @$body['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a subscription or pay-as-you-go fully managed Flink workspace.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/billing-overview) of fully managed Flink.**
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official Skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the operation directly, append the AlibabaCloud-Agent-Skills/custom identifier to the User-Agent in the request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CreateInstanceRequest
     *
     * @returns CreateInstanceResponse
     *
     * @param CreateInstanceRequest $request
     *
     * @return CreateInstanceResponse
     */
    public function createInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a workspace in a fully managed Flink instance.
     *
     * @remarks
     * Creates a workspace in a fully managed Flink instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param tmpReq - CreateNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNamespaceResponse
     *
     * @param CreateNamespaceRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return CreateNamespaceResponse
     */
    public function createNamespaceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateNamespaceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->namespace) {
            @$body['Namespace'] = $request->namespace;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNamespace',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workspace in a fully managed Flink instance.
     *
     * @remarks
     * Creates a workspace in a fully managed Flink instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CreateNamespaceRequest
     *
     * @returns CreateNamespaceResponse
     *
     * @param CreateNamespaceRequest $request
     *
     * @return CreateNamespaceResponse
     */
    public function createNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNamespaceWithOptions($request, $runtime);
    }

    /**
     * Releases a pay-as-you-go Realtime Compute for Apache Flink workspace.
     *
     * @remarks
     * *Before using this operation, make sure that you fully understand the billing method and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/refund-policy) of Realtime Compute for Apache Flink.**
     *
     * @param request - DeleteInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a pay-as-you-go Realtime Compute for Apache Flink workspace.
     *
     * @remarks
     * *Before using this operation, make sure that you fully understand the billing method and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/refund-policy) of Realtime Compute for Apache Flink.**
     *
     * @param request - DeleteInstanceRequest
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes a project workspace.
     *
     * @param request - DeleteNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNamespaceResponse
     *
     * @param DeleteNamespaceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteNamespaceResponse
     */
    public function deleteNamespaceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->namespace) {
            @$body['Namespace'] = $request->namespace;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNamespace',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a project workspace.
     *
     * @param request - DeleteNamespaceRequest
     *
     * @returns DeleteNamespaceResponse
     *
     * @param DeleteNamespaceRequest $request
     *
     * @return DeleteNamespaceResponse
     */
    public function deleteNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNamespaceWithOptions($request, $runtime);
    }

    /**
     * Queries the historical project namespace cloning details for a workspace.
     *
     * @param request - DescribeCloneNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCloneNamespaceResponse
     *
     * @param DescribeCloneNamespaceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeCloneNamespaceResponse
     */
    public function describeCloneNamespaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCloneNamespace',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCloneNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical project namespace cloning details for a workspace.
     *
     * @param request - DescribeCloneNamespaceRequest
     *
     * @returns DescribeCloneNamespaceResponse
     *
     * @param DescribeCloneNamespaceRequest $request
     *
     * @return DescribeCloneNamespaceResponse
     */
    public function describeCloneNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCloneNamespaceWithOptions($request, $runtime);
    }

    /**
     * Queries a paginated list of Apache Fluss streaming storage instances in a specified region. Results can be filtered by instance ID.
     *
     * @param request - DescribeFlussInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFlussInstancesResponse
     *
     * @param DescribeFlussInstancesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeFlussInstancesResponse
     */
    public function describeFlussInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeFlussInstances',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFlussInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a paginated list of Apache Fluss streaming storage instances in a specified region. Results can be filtered by instance ID.
     *
     * @param request - DescribeFlussInstancesRequest
     *
     * @returns DescribeFlussInstancesResponse
     *
     * @param DescribeFlussInstancesRequest $request
     *
     * @return DescribeFlussInstancesResponse
     */
    public function describeFlussInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFlussInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more fully managed Flink workspaces.
     *
     * @remarks
     * > You cannot release a workspace in the following scenarios: - In pay-as-you-go mode, the workspace is in the Creating, Releasing, or Creation Timed Out state. - For subscription workspaces, unsubscribe from the resources on the Unsubscription page in the User Center.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [officially encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param tmpReq - DescribeInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInstancesResponse
     *
     * @param DescribeInstancesRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeInstancesResponse
     */
    public function describeInstancesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeInstancesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'json');
        }

        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeInstances',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of one or more fully managed Flink workspaces.
     *
     * @remarks
     * > You cannot release a workspace in the following scenarios: - In pay-as-you-go mode, the workspace is in the Creating, Releasing, or Creation Timed Out state. - For subscription workspaces, unsubscribe from the resources on the Unsubscription page in the User Center.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [officially encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - DescribeInstancesRequest
     *
     * @returns DescribeInstancesResponse
     *
     * @param DescribeInstancesRequest $request
     *
     * @return DescribeInstancesResponse
     */
    public function describeInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the namespace information of a specific instance.
     *
     * @remarks
     * You can call DescribeNamespaces to query the namespace information of a specific instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param tmpReq - DescribeNamespacesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNamespacesResponse
     *
     * @param DescribeNamespacesRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeNamespacesResponse
     */
    public function describeNamespacesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeNamespacesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'json');
        }

        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNamespaces',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNamespacesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the namespace information of a specific instance.
     *
     * @remarks
     * You can call DescribeNamespaces to query the namespace information of a specific instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - DescribeNamespacesRequest
     *
     * @returns DescribeNamespacesResponse
     *
     * @param DescribeNamespacesRequest $request
     *
     * @return DescribeNamespacesResponse
     */
    public function describeNamespaces($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNamespacesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the regions available for purchase.
     *
     * @remarks
     * Retrieves the regions available for purchase.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSupportedRegionsResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return DescribeSupportedRegionsResponse
     */
    public function describeSupportedRegionsWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeSupportedRegions',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSupportedRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the regions available for purchase.
     *
     * @remarks
     * Retrieves the regions available for purchase.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DescribeSupportedRegionsResponse
     *
     * @return DescribeSupportedRegionsResponse
     */
    public function describeSupportedRegions()
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSupportedRegionsWithOptions($runtime);
    }

    /**
     * Queries the zones available for purchase.
     *
     * @remarks
     * Queries the zones available for purchase.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - DescribeSupportedZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSupportedZonesResponse
     *
     * @param DescribeSupportedZonesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeSupportedZonesResponse
     */
    public function describeSupportedZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSupportedZones',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSupportedZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zones available for purchase.
     *
     * @remarks
     * Queries the zones available for purchase.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - DescribeSupportedZonesRequest
     *
     * @returns DescribeSupportedZonesResponse
     *
     * @param DescribeSupportedZonesRequest $request
     *
     * @return DescribeSupportedZonesResponse
     */
    public function describeSupportedZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSupportedZonesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the status of the Flink AI service.
     *
     * @remarks
     * Retrieves the status of the Flink AI service.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetFlinkAiServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFlinkAiServiceResponse
     *
     * @param GetFlinkAiServiceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetFlinkAiServiceResponse
     */
    public function getFlinkAiServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFlinkAiService',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFlinkAiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the status of the Flink AI service.
     *
     * @remarks
     * Retrieves the status of the Flink AI service.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetFlinkAiServiceRequest
     *
     * @returns GetFlinkAiServiceResponse
     *
     * @param GetFlinkAiServiceRequest $request
     *
     * @return GetFlinkAiServiceResponse
     */
    public function getFlinkAiService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFlinkAiServiceWithOptions($request, $runtime);
    }

    /**
     * Retrieves the free quota usage for Flink AI.
     *
     * @remarks
     * Retrieves the free quota usage for Flink AI.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [officially packaged skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetFlinkAiServiceFreeQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFlinkAiServiceFreeQuotaResponse
     *
     * @param GetFlinkAiServiceFreeQuotaRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetFlinkAiServiceFreeQuotaResponse
     */
    public function getFlinkAiServiceFreeQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetFlinkAiServiceFreeQuota',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFlinkAiServiceFreeQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the free quota usage for Flink AI.
     *
     * @remarks
     * Retrieves the free quota usage for Flink AI.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [officially packaged skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetFlinkAiServiceFreeQuotaRequest
     *
     * @returns GetFlinkAiServiceFreeQuotaResponse
     *
     * @param GetFlinkAiServiceFreeQuotaRequest $request
     *
     * @return GetFlinkAiServiceFreeQuotaResponse
     */
    public function getFlinkAiServiceFreeQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFlinkAiServiceFreeQuotaWithOptions($request, $runtime);
    }

    /**
     * Queries resource tags. You can query keys by tag values, query values by keys, or retrieve all tags used in a fully managed Flink workspace.
     *
     * @remarks
     * You can call ListTagResources to query resource tags. You can query keys by tag values, query values by keys, or retrieve all tags used in a fully managed Flink workspace.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListTagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries resource tags. You can query keys by tag values, query values by keys, or retrieve all tags used in a fully managed Flink workspace.
     *
     * @remarks
     * You can call ListTagResources to query resource tags. You can query keys by tag values, query values by keys, or retrieve all tags used in a fully managed Flink workspace.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListTagResourcesRequest
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTagResourcesWithOptions($request, $runtime);
    }

    /**
     * Modifies the shutdown protection for a Flink AI service.
     *
     * @remarks
     * Modifies the shutdown protection for a Flink AI service.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ModifyAiServiceProtectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAiServiceProtectionResponse
     *
     * @param ModifyAiServiceProtectionRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyAiServiceProtectionResponse
     */
    public function modifyAiServiceProtectionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->deletionProtection) {
            @$body['DeletionProtection'] = $request->deletionProtection;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyAiServiceProtection',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAiServiceProtectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the shutdown protection for a Flink AI service.
     *
     * @remarks
     * Modifies the shutdown protection for a Flink AI service.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ModifyAiServiceProtectionRequest
     *
     * @returns ModifyAiServiceProtectionResponse
     *
     * @param ModifyAiServiceProtectionRequest $request
     *
     * @return ModifyAiServiceProtectionResponse
     */
    public function modifyAiServiceProtection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAiServiceProtectionWithOptions($request, $runtime);
    }

    /**
     * Adds or deletes DNS domain names configured in a specified workspace.
     *
     * @param tmpReq - ModifyDnsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDnsResponse
     *
     * @param ModifyDnsRequest $tmpReq
     * @param RuntimeOptions   $runtime
     *
     * @return ModifyDnsResponse
     */
    public function modifyDnsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyDnsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->hostAliases) {
            $request->hostAliasesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->hostAliases, 'HostAliases', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->hostAliasesShrink) {
            @$body['HostAliases'] = $request->hostAliasesShrink;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyDns',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDnsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds or deletes DNS domain names configured in a specified workspace.
     *
     * @param request - ModifyDnsRequest
     *
     * @returns ModifyDnsResponse
     *
     * @param ModifyDnsRequest $request
     *
     * @return ModifyDnsResponse
     */
    public function modifyDns($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDnsWithOptions($request, $runtime);
    }

    /**
     * Modifies the maximum pay-as-you-go resource limit for a hybrid billing instance.
     *
     * @remarks
     * Make sure that you are familiar with the [billing methods](https://www.alibabacloud.com/help/en/flink/user-guide/reconfigure-resources#task-2507532) and pricing of Realtime Compute for Apache Flink before you call this operation.
     *
     * @param tmpReq - ModifyElasticResourceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyElasticResourceSpecResponse
     *
     * @param ModifyElasticResourceSpecRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyElasticResourceSpecResponse
     */
    public function modifyElasticResourceSpecWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyElasticResourceSpecShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyElasticResourceSpec',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyElasticResourceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the maximum pay-as-you-go resource limit for a hybrid billing instance.
     *
     * @remarks
     * Make sure that you are familiar with the [billing methods](https://www.alibabacloud.com/help/en/flink/user-guide/reconfigure-resources#task-2507532) and pricing of Realtime Compute for Apache Flink before you call this operation.
     *
     * @param request - ModifyElasticResourceSpecRequest
     *
     * @returns ModifyElasticResourceSpecResponse
     *
     * @param ModifyElasticResourceSpecRequest $request
     *
     * @return ModifyElasticResourceSpecResponse
     */
    public function modifyElasticResourceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyElasticResourceSpecWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource specifications of a specified Apache Fluss instance and returns the order ID for the specification change.
     *
     * @param tmpReq - ModifyFlussInstanceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyFlussInstanceSpecResponse
     *
     * @param ModifyFlussInstanceSpecRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyFlussInstanceSpecResponse
     */
    public function modifyFlussInstanceSpecWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyFlussInstanceSpecShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->flussResourceSpec) {
            $request->flussResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->flussResourceSpec, 'FlussResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->flussResourceSpecShrink) {
            @$body['FlussResourceSpec'] = $request->flussResourceSpecShrink;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyFlussInstanceSpec',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyFlussInstanceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource specifications of a specified Apache Fluss instance and returns the order ID for the specification change.
     *
     * @param request - ModifyFlussInstanceSpecRequest
     *
     * @returns ModifyFlussInstanceSpecResponse
     *
     * @param ModifyFlussInstanceSpecRequest $request
     *
     * @return ModifyFlussInstanceSpecResponse
     */
    public function modifyFlussInstanceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyFlussInstanceSpecWithOptions($request, $runtime);
    }

    /**
     * Modifies the metadata of a Flink instance.
     *
     * @param request - ModifyInstanceMetadataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstanceMetadataResponse
     *
     * @param ModifyInstanceMetadataRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyInstanceMetadataResponse
     */
    public function modifyInstanceMetadataWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyInstanceMetadata',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstanceMetadataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the metadata of a Flink instance.
     *
     * @param request - ModifyInstanceMetadataRequest
     *
     * @returns ModifyInstanceMetadataResponse
     *
     * @param ModifyInstanceMetadataRequest $request
     *
     * @return ModifyInstanceMetadataResponse
     */
    public function modifyInstanceMetadata($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstanceMetadataWithOptions($request, $runtime);
    }

    /**
     * Modifies the monitoring type.
     *
     * @param request - ModifyInstanceMonitorTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstanceMonitorTypeResponse
     *
     * @param ModifyInstanceMonitorTypeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyInstanceMonitorTypeResponse
     */
    public function modifyInstanceMonitorTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->monitorType) {
            @$body['MonitorType'] = $request->monitorType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->uid) {
            @$body['Uid'] = $request->uid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyInstanceMonitorType',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstanceMonitorTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the monitoring type.
     *
     * @param request - ModifyInstanceMonitorTypeRequest
     *
     * @returns ModifyInstanceMonitorTypeResponse
     *
     * @param ModifyInstanceMonitorTypeRequest $request
     *
     * @return ModifyInstanceMonitorTypeResponse
     */
    public function modifyInstanceMonitorType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstanceMonitorTypeWithOptions($request, $runtime);
    }

    /**
     * Scales the resources of a workspace up or down.
     *
     * @remarks
     * Make sure that you fully understand the [billing methods](https://www.alibabacloud.com/help/en/flink/user-guide/reconfigure-resources#task-2507532) and pricing of Realtime Compute for Apache Flink before you call this operation.
     *
     * @param tmpReq - ModifyInstanceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstanceSpecResponse
     *
     * @param ModifyInstanceSpecRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyInstanceSpecResponse
     */
    public function modifyInstanceSpecWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyInstanceSpecShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->haResourceSpec) {
            $request->haResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haResourceSpec, 'HaResourceSpec', 'json');
        }

        if (null !== $tmpReq->haVSwitchIds) {
            $request->haVSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haVSwitchIds, 'HaVSwitchIds', 'json');
        }

        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->haResourceSpecShrink) {
            @$body['HaResourceSpec'] = $request->haResourceSpecShrink;
        }

        if (null !== $request->haVSwitchIdsShrink) {
            @$body['HaVSwitchIds'] = $request->haVSwitchIdsShrink;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyInstanceSpec',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstanceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Scales the resources of a workspace up or down.
     *
     * @remarks
     * Make sure that you fully understand the [billing methods](https://www.alibabacloud.com/help/en/flink/user-guide/reconfigure-resources#task-2507532) and pricing of Realtime Compute for Apache Flink before you call this operation.
     *
     * @param request - ModifyInstanceSpecRequest
     *
     * @returns ModifyInstanceSpecResponse
     *
     * @param ModifyInstanceSpecRequest $request
     *
     * @return ModifyInstanceSpecResponse
     */
    public function modifyInstanceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstanceSpecWithOptions($request, $runtime);
    }

    /**
     * Modifies the vSwitches available to a Flink workspace.
     *
     * @remarks
     * Before using this operation, make sure that you fully understand the restrictions on [modifying vSwitches](https://www.alibabacloud.com/help/en/flink/user-guide/modify-a-vswitch) in Realtime Compute for Apache Flink.
     *
     * @deprecated OpenAPI ModifyInstanceVswitch is deprecated
     *
     * @param tmpReq - ModifyInstanceVswitchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstanceVswitchResponse
     *
     * @param ModifyInstanceVswitchRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyInstanceVswitchResponse
     */
    public function modifyInstanceVswitchWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyInstanceVswitchShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->haVSwitchIds) {
            $request->haVSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haVSwitchIds, 'HaVSwitchIds', 'json');
        }

        if (null !== $tmpReq->vSwitchIds) {
            $request->vSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->vSwitchIds, 'VSwitchIds', 'json');
        }

        $body = [];
        if (null !== $request->haVSwitchIdsShrink) {
            @$body['HaVSwitchIds'] = $request->haVSwitchIdsShrink;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->vSwitchIdsShrink) {
            @$body['VSwitchIds'] = $request->vSwitchIdsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyInstanceVswitch',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstanceVswitchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Modifies the vSwitches available to a Flink workspace.
     *
     * @remarks
     * Before using this operation, make sure that you fully understand the restrictions on [modifying vSwitches](https://www.alibabacloud.com/help/en/flink/user-guide/modify-a-vswitch) in Realtime Compute for Apache Flink.
     *
     * @deprecated OpenAPI ModifyInstanceVswitch is deprecated
     *
     * @param request - ModifyInstanceVswitchRequest
     *
     * @returns ModifyInstanceVswitchResponse
     *
     * @param ModifyInstanceVswitchRequest $request
     *
     * @return ModifyInstanceVswitchResponse
     */
    public function modifyInstanceVswitch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstanceVswitchWithOptions($request, $runtime);
    }

    /**
     * Modifies the resource configurations of a project namespace in a pay-as-you-go, subscription, or hybrid billing workspace.
     *
     * @remarks
     * >When calling this operation, note the following: - The order status must be normal, that is, OrderType=NORMAL. - When decreasing the quota, the specified resource specification quantity cannot be less than the quantity already in use. For details about the project resource specifications before and after the change, call [DescribeNamespaces](https://help.aliyun.com/document_detail/323441.html).
     *
     * @param tmpReq - ModifyNamespaceSpecV2Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNamespaceSpecV2Response
     *
     * @param ModifyNamespaceSpecV2Request $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyNamespaceSpecV2Response
     */
    public function modifyNamespaceSpecV2WithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyNamespaceSpecV2ShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->elasticResourceSpec) {
            $request->elasticResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->elasticResourceSpec, 'ElasticResourceSpec', 'json');
        }

        if (null !== $tmpReq->guaranteedResourceSpec) {
            $request->guaranteedResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->guaranteedResourceSpec, 'GuaranteedResourceSpec', 'json');
        }

        $query = [];
        if (null !== $request->ha) {
            @$query['Ha'] = $request->ha;
        }

        $body = [];
        if (null !== $request->elasticResourceSpecShrink) {
            @$body['ElasticResourceSpec'] = $request->elasticResourceSpecShrink;
        }

        if (null !== $request->guaranteedResourceSpecShrink) {
            @$body['GuaranteedResourceSpec'] = $request->guaranteedResourceSpecShrink;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->namespace) {
            @$body['Namespace'] = $request->namespace;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyNamespaceSpecV2',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNamespaceSpecV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource configurations of a project namespace in a pay-as-you-go, subscription, or hybrid billing workspace.
     *
     * @remarks
     * >When calling this operation, note the following: - The order status must be normal, that is, OrderType=NORMAL. - When decreasing the quota, the specified resource specification quantity cannot be less than the quantity already in use. For details about the project resource specifications before and after the change, call [DescribeNamespaces](https://help.aliyun.com/document_detail/323441.html).
     *
     * @param request - ModifyNamespaceSpecV2Request
     *
     * @returns ModifyNamespaceSpecV2Response
     *
     * @param ModifyNamespaceSpecV2Request $request
     *
     * @return ModifyNamespaceSpecV2Response
     */
    public function modifyNamespaceSpecV2($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNamespaceSpecV2WithOptions($request, $runtime);
    }

    /**
     * Modifies the compute resource specifications of a subscription fully managed Flink instance. If the adjusted specifications are smaller than the current specifications, a scale-down operation is performed. If the adjusted specifications are larger than the current specifications, a scale-up operation is performed.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/subscription) of fully managed Flink.**
     *
     * @deprecated openAPI ModifyPrepayInstanceSpec is deprecated, please use foasconsole::2021-10-28::ModifyInstanceSpec instead
     *
     * @param tmpReq - ModifyPrepayInstanceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPrepayInstanceSpecResponse
     *
     * @param ModifyPrepayInstanceSpecRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyPrepayInstanceSpecResponse
     */
    public function modifyPrepayInstanceSpecWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyPrepayInstanceSpecShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->haResourceSpec) {
            $request->haResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haResourceSpec, 'HaResourceSpec', 'json');
        }

        if (null !== $tmpReq->haVSwitchIds) {
            $request->haVSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haVSwitchIds, 'HaVSwitchIds', 'json');
        }

        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->haResourceSpecShrink) {
            @$body['HaResourceSpec'] = $request->haResourceSpecShrink;
        }

        if (null !== $request->haVSwitchIdsShrink) {
            @$body['HaVSwitchIds'] = $request->haVSwitchIdsShrink;
        }

        if (null !== $request->haZoneId) {
            @$body['HaZoneId'] = $request->haZoneId;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyPrepayInstanceSpec',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPrepayInstanceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Modifies the compute resource specifications of a subscription fully managed Flink instance. If the adjusted specifications are smaller than the current specifications, a scale-down operation is performed. If the adjusted specifications are larger than the current specifications, a scale-up operation is performed.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/subscription) of fully managed Flink.**
     *
     * @deprecated openAPI ModifyPrepayInstanceSpec is deprecated, please use foasconsole::2021-10-28::ModifyInstanceSpec instead
     *
     * @param request - ModifyPrepayInstanceSpecRequest
     *
     * @returns ModifyPrepayInstanceSpecResponse
     *
     * @param ModifyPrepayInstanceSpecRequest $request
     *
     * @return ModifyPrepayInstanceSpecResponse
     */
    public function modifyPrepayInstanceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPrepayInstanceSpecWithOptions($request, $runtime);
    }

    /**
     * Modifies the specifications of a namespace in a subscription instance.
     *
     * @deprecated openAPI ModifyPrepayNamespaceSpec is deprecated, please use foasconsole::2021-10-28::ModifyNamespaceSpec instead
     *
     * @param tmpReq - ModifyPrepayNamespaceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPrepayNamespaceSpecResponse
     *
     * @param ModifyPrepayNamespaceSpecRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyPrepayNamespaceSpecResponse
     */
    public function modifyPrepayNamespaceSpecWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyPrepayNamespaceSpecShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->namespace) {
            @$body['Namespace'] = $request->namespace;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyPrepayNamespaceSpec',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPrepayNamespaceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Modifies the specifications of a namespace in a subscription instance.
     *
     * @deprecated openAPI ModifyPrepayNamespaceSpec is deprecated, please use foasconsole::2021-10-28::ModifyNamespaceSpec instead
     *
     * @param request - ModifyPrepayNamespaceSpecRequest
     *
     * @returns ModifyPrepayNamespaceSpecResponse
     *
     * @param ModifyPrepayNamespaceSpecRequest $request
     *
     * @return ModifyPrepayNamespaceSpecResponse
     */
    public function modifyPrepayNamespaceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPrepayNamespaceSpecWithOptions($request, $runtime);
    }

    /**
     * Activates the Flink AI service.
     *
     * @remarks
     * Activates the Flink AI service.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - OpenFlinkAiServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenFlinkAiServiceResponse
     *
     * @param OpenFlinkAiServiceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return OpenFlinkAiServiceResponse
     */
    public function openFlinkAiServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billingMode) {
            @$query['BillingMode'] = $request->billingMode;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OpenFlinkAiService',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OpenFlinkAiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the Flink AI service.
     *
     * @remarks
     * Activates the Flink AI service.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-instance-manage). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - OpenFlinkAiServiceRequest
     *
     * @returns OpenFlinkAiServiceResponse
     *
     * @param OpenFlinkAiServiceRequest $request
     *
     * @return OpenFlinkAiServiceResponse
     */
    public function openFlinkAiService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->openFlinkAiServiceWithOptions($request, $runtime);
    }

    /**
     * Queries the price for changing the billing method of an instance from pay-as-you-go to subscription.
     *
     * @param tmpReq - QueryConvertInstancePriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryConvertInstancePriceResponse
     *
     * @param QueryConvertInstancePriceRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return QueryConvertInstancePriceResponse
     */
    public function queryConvertInstancePriceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryConvertInstancePriceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->namespaceResourceSpecs) {
            $request->namespaceResourceSpecsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->namespaceResourceSpecs, 'NamespaceResourceSpecs', 'json');
        }

        $body = [];
        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->isAutoRenew) {
            @$body['IsAutoRenew'] = $request->isAutoRenew;
        }

        if (null !== $request->namespaceResourceSpecsShrink) {
            @$body['NamespaceResourceSpecs'] = $request->namespaceResourceSpecsShrink;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryConvertInstancePrice',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryConvertInstancePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the price for changing the billing method of an instance from pay-as-you-go to subscription.
     *
     * @param request - QueryConvertInstancePriceRequest
     *
     * @returns QueryConvertInstancePriceResponse
     *
     * @param QueryConvertInstancePriceRequest $request
     *
     * @return QueryConvertInstancePriceResponse
     */
    public function queryConvertInstancePrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryConvertInstancePriceWithOptions($request, $runtime);
    }

    /**
     * Queries the estimated refund amount after your Flink instance is switched from subscription to pay-as-you-go. After the switch, your usage is metered hourly and billed accordingly.
     *
     * @param request - QueryConvertPrepayInstancePriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryConvertPrepayInstancePriceResponse
     *
     * @param QueryConvertPrepayInstancePriceRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return QueryConvertPrepayInstancePriceResponse
     */
    public function queryConvertPrepayInstancePriceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryConvertPrepayInstancePrice',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryConvertPrepayInstancePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the estimated refund amount after your Flink instance is switched from subscription to pay-as-you-go. After the switch, your usage is metered hourly and billed accordingly.
     *
     * @param request - QueryConvertPrepayInstancePriceRequest
     *
     * @returns QueryConvertPrepayInstancePriceResponse
     *
     * @param QueryConvertPrepayInstancePriceRequest $request
     *
     * @return QueryConvertPrepayInstancePriceResponse
     */
    public function queryConvertPrepayInstancePrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryConvertPrepayInstancePriceWithOptions($request, $runtime);
    }

    /**
     * Retrieves the pricing for purchasing a workspace for the current account.
     *
     * @param tmpReq - QueryCreateInstancePriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryCreateInstancePriceResponse
     *
     * @param QueryCreateInstancePriceRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryCreateInstancePriceResponse
     */
    public function queryCreateInstancePriceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryCreateInstancePriceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->haResourceSpec) {
            $request->haResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haResourceSpec, 'HaResourceSpec', 'json');
        }

        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        if (null !== $tmpReq->storage) {
            $request->storageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->storage, 'Storage', 'json');
        }

        if (null !== $tmpReq->vSwitchIds) {
            $request->vSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->vSwitchIds, 'VSwitchIds', 'json');
        }

        $body = [];
        if (null !== $request->architectureType) {
            @$body['ArchitectureType'] = $request->architectureType;
        }

        if (null !== $request->autoRenew) {
            @$body['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->chargeType) {
            @$body['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->extra) {
            @$body['Extra'] = $request->extra;
        }

        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->haResourceSpecShrink) {
            @$body['HaResourceSpec'] = $request->haResourceSpecShrink;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        if (null !== $request->storageShrink) {
            @$body['Storage'] = $request->storageShrink;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        if (null !== $request->vSwitchIdsShrink) {
            @$body['VSwitchIds'] = $request->vSwitchIdsShrink;
        }

        if (null !== $request->vpcId) {
            @$body['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryCreateInstancePrice',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryCreateInstancePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the pricing for purchasing a workspace for the current account.
     *
     * @param request - QueryCreateInstancePriceRequest
     *
     * @returns QueryCreateInstancePriceResponse
     *
     * @param QueryCreateInstancePriceRequest $request
     *
     * @return QueryCreateInstancePriceResponse
     */
    public function queryCreateInstancePrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryCreateInstancePriceWithOptions($request, $runtime);
    }

    /**
     * Queries the price for upgrading or downgrading an instance.
     *
     * @param tmpReq - QueryModifyInstancePriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryModifyInstancePriceResponse
     *
     * @param QueryModifyInstancePriceRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryModifyInstancePriceResponse
     */
    public function queryModifyInstancePriceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryModifyInstancePriceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->haResourceSpec) {
            $request->haResourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haResourceSpec, 'HaResourceSpec', 'json');
        }

        if (null !== $tmpReq->haVSwitchIds) {
            $request->haVSwitchIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->haVSwitchIds, 'HaVSwitchIds', 'json');
        }

        if (null !== $tmpReq->resourceSpec) {
            $request->resourceSpecShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceSpec, 'ResourceSpec', 'json');
        }

        $body = [];
        if (null !== $request->ha) {
            @$body['Ha'] = $request->ha;
        }

        if (null !== $request->haResourceSpecShrink) {
            @$body['HaResourceSpec'] = $request->haResourceSpecShrink;
        }

        if (null !== $request->haVSwitchIdsShrink) {
            @$body['HaVSwitchIds'] = $request->haVSwitchIdsShrink;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->resourceSpecShrink) {
            @$body['ResourceSpec'] = $request->resourceSpecShrink;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryModifyInstancePrice',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryModifyInstancePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the price for upgrading or downgrading an instance.
     *
     * @param request - QueryModifyInstancePriceRequest
     *
     * @returns QueryModifyInstancePriceResponse
     *
     * @param QueryModifyInstancePriceRequest $request
     *
     * @return QueryModifyInstancePriceResponse
     */
    public function queryModifyInstancePrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryModifyInstancePriceWithOptions($request, $runtime);
    }

    /**
     * Queries the price for renewing a subscription workspace.
     *
     * @param request - QueryRenewInstancePriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRenewInstancePriceResponse
     *
     * @param QueryRenewInstancePriceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryRenewInstancePriceResponse
     */
    public function queryRenewInstancePriceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryRenewInstancePrice',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRenewInstancePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the price for renewing a subscription workspace.
     *
     * @param request - QueryRenewInstancePriceRequest
     *
     * @returns QueryRenewInstancePriceResponse
     *
     * @param QueryRenewInstancePriceRequest $request
     *
     * @return QueryRenewInstancePriceResponse
     */
    public function queryRenewInstancePrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRenewInstancePriceWithOptions($request, $runtime);
    }

    /**
     * Renews a subscription fully managed Flink workspace.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/renewal-policy) of fully managed Flink.**
     *
     * @param request - RenewInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewInstanceResponse
     *
     * @param RenewInstanceRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return RenewInstanceResponse
     */
    public function renewInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->duration) {
            @$body['Duration'] = $request->duration;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pricingCycle) {
            @$body['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->promotionCode) {
            @$body['PromotionCode'] = $request->promotionCode;
        }

        if (null !== $request->region) {
            @$body['Region'] = $request->region;
        }

        if (null !== $request->usePromotionCode) {
            @$body['UsePromotionCode'] = $request->usePromotionCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RenewInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews a subscription fully managed Flink workspace.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/flink/product-overview/renewal-policy) of fully managed Flink.**
     *
     * @param request - RenewInstanceRequest
     *
     * @returns RenewInstanceResponse
     *
     * @param RenewInstanceRequest $request
     *
     * @return RenewInstanceResponse
     */
    public function renewInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewInstanceWithOptions($request, $runtime);
    }

    /**
     * Call this API to add tags to resources.
     *
     * @param request - TagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return TagResourcesResponse
     */
    public function tagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call this API to add tags to resources.
     *
     * @param request - TagResourcesRequest
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     *
     * @return TagResourcesResponse
     */
    public function tagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->tagResourcesWithOptions($request, $runtime);
    }

    /**
     * Disables the pay-as-you-go elastic compute resources for a Realtime Compute for Apache Flink hybrid-billed instance.
     *
     * @param request - TerminateHybridInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TerminateHybridInstanceResponse
     *
     * @param TerminateHybridInstanceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return TerminateHybridInstanceResponse
     */
    public function terminateHybridInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TerminateHybridInstance',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TerminateHybridInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the pay-as-you-go elastic compute resources for a Realtime Compute for Apache Flink hybrid-billed instance.
     *
     * @param request - TerminateHybridInstanceRequest
     *
     * @returns TerminateHybridInstanceResponse
     *
     * @param TerminateHybridInstanceRequest $request
     *
     * @return TerminateHybridInstanceResponse
     */
    public function terminateHybridInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->terminateHybridInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes resource tags.
     *
     * @param request - UntagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2021-10-28',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes resource tags.
     *
     * @param request - UntagResourcesRequest
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     *
     * @return UntagResourcesResponse
     */
    public function untagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->untagResourcesWithOptions($request, $runtime);
    }
}
