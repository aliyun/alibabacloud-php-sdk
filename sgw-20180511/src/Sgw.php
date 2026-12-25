<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Sgw\V20180511\Models\AddSharesToExpressSyncRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\AddSharesToExpressSyncResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateExpressSyncRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateExpressSyncResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayBlockVolumeRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayBlockVolumeResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayCacheDiskRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayCacheDiskResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayFileShareRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayFileShareResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayFileShareShrinkRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayLoggingRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayLoggingResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewayResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewaySMBUserRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateGatewaySMBUserResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateStorageBundleRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\CreateStorageBundleResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteExpressSyncRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteExpressSyncResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayBlockVolumesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayBlockVolumesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayCacheDiskRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayCacheDiskResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayFileSharesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayFileSharesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayLoggingRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayLoggingResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewayResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewaySMBUserRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteGatewaySMBUserResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteStorageBundleRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeleteStorageBundleResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeployGatewayRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DeployGatewayResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeAccountConfigRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeAccountConfigResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncSharesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncSharesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncsRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeExpressSyncsResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayADInfoRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayADInfoResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayBlockVolumesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayBlockVolumesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCachesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCachesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCategoriesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCategoriesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayClassesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayClassesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayDNSRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayDNSResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayFileSharesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayFileSharesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayFileStatusRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayFileStatusResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayImagesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayImagesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayLocationsRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayLocationsResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayLoggingRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayLoggingResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayModificationClassesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayModificationClassesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayNFSClientsRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayNFSClientsResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBClientsRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBClientsResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBSecurityStrategyRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBSecurityStrategyResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBUsersRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBUsersResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaysRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaysResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayTypesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayTypesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeStorageBundleRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeStorageBundleResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeStorageBundlesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeStorageBundlesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeTasksRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeTasksResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DisableGatewayLoggingRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DisableGatewayLoggingResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\EnableGatewayLoggingRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\EnableGatewayLoggingResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ExpandCacheDiskRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ExpandCacheDiskResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ExpandGatewayFileShareRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ExpandGatewayFileShareResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ExpandGatewayNetworkBandwidthRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ExpandGatewayNetworkBandwidthResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ListAlertEventsRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ListAlertEventsResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyGatewayClassRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyGatewayClassResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyGatewayFileShareWatermarkRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyGatewayFileShareWatermarkResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyGatewayRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyGatewayResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyStorageBundleRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\ModifyStorageBundleResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\OpenSgwServiceResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\RemoveSharesFromExpressSyncRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\RemoveSharesFromExpressSyncResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\RestartFileSharesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\RestartFileSharesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\SetGatewayADInfoRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\SetGatewayADInfoResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\SetGatewayDNSRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\SetGatewayDNSResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\SetGatewaySMBSecurityStrategyRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\SetGatewaySMBSecurityStrategyResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\TriggerGatewayRemoteSyncRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\TriggerGatewayRemoteSyncResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UpdateGatewayBlockVolumeRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UpdateGatewayBlockVolumeResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UpdateGatewayFileShareRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UpdateGatewayFileShareResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UpgradeGatewayRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UpgradeGatewayResponse;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UploadGatewayLogRequest;
use AlibabaCloud\SDK\Sgw\V20180511\Models\UploadGatewayLogResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Sgw extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'sgw';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-qingdao' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-beijing' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-chengdu' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-zhangjiakou' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-huhehaote' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-hangzhou' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-shenzhen' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-hongkong' => 'sgw.cn-shanghai.aliyuncs.com',
            'us-east-1' => 'sgw.us-west-1.aliyuncs.com',
            'cn-guangzhou' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-heyuan' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-wulanchabu' => 'sgw.cn-shanghai.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'sgw.cn-shanghai-finance-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('sgw', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds one or more shares to an express synchronization group.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - Make sure that you have created an express synchronization group. If not, you can call CreateExpressSync to create an express synchronization group. The bucket of the synchronization group must be the same as the bucket of the share.
     * - If the share name you specify is empty, the request is ignored.
     *
     * @param request - AddSharesToExpressSyncRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddSharesToExpressSyncResponse
     *
     * @param AddSharesToExpressSyncRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return AddSharesToExpressSyncResponse
     */
    public function addSharesToExpressSyncWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expressSyncId) {
            @$query['ExpressSyncId'] = $request->expressSyncId;
        }

        if (null !== $request->gatewayShares) {
            @$query['GatewayShares'] = $request->gatewayShares;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddSharesToExpressSync',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddSharesToExpressSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds one or more shares to an express synchronization group.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - Make sure that you have created an express synchronization group. If not, you can call CreateExpressSync to create an express synchronization group. The bucket of the synchronization group must be the same as the bucket of the share.
     * - If the share name you specify is empty, the request is ignored.
     *
     * @param request - AddSharesToExpressSyncRequest
     *
     * @returns AddSharesToExpressSyncResponse
     *
     * @param AddSharesToExpressSyncRequest $request
     *
     * @return AddSharesToExpressSyncResponse
     */
    public function addSharesToExpressSync($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addSharesToExpressSyncWithOptions($request, $runtime);
    }

    /**
     * Creates an express synchronization group.
     *
     * @remarks
     * ### Operation description
     * When you invoke this operation, take note of the following items:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/mns/product-overview/pricing-1) of Simple Message Queue (formerly MNS) before you invoke this operation. The fees for Simple Message Queue (formerly MNS) consist of topic and queue fees, and are billed on a daily basis. Each express synchronization group is billed as one topic, and each share added to the synchronization group is billed as one queue.<props="intl">- Make sure that you fully understand the billing methods and pricing of Simple Message Queue (formerly MNS) before you invoke this operation. The fees for Simple Message Queue (formerly MNS) consist of topic and queue fees, and are billed on a daily basis. Each express synchronization group is billed as one topic, and each share added to the synchronization group is billed as one queue.
     * - The express synchronization feature relies on Simple Message Queue (formerly MNS). Therefore, using express synchronization incurs fees for the corresponding service.
     * - By using the express synchronization feature, you can add one or more shares connected to the same OSS bucket to a synchronization group. Any changes made to the data in the bucket are synchronized to the local clients of all shares in the synchronization group. This eliminates the need to perform reverse synchronization for each share individually, improving the efficiency and accuracy of data synchronization.
     * - Currently, only standard, enhanced, and compute-optimized instance cloud storage gateways support the express synchronization feature.
     * - Confirm that you have created a file gateway and added a cache. If not, create a file gateway and add a cache.
     * - Confirm that you have created an OSS bucket and configured an NFS or SMB share between the file gateway and the OSS bucket.
     * - You can invoke the DescribeSharesBucketInfoForExpressSync operation to query the information about buckets that can be added to an express synchronization group.
     * - Confirm that you have activated Simple Message Queue (formerly MNS) and completed the authorization.
     *
     * @param request - CreateExpressSyncRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateExpressSyncResponse
     *
     * @param CreateExpressSyncRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateExpressSyncResponse
     */
    public function createExpressSyncWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketPrefix) {
            @$query['BucketPrefix'] = $request->bucketPrefix;
        }

        if (null !== $request->bucketRegion) {
            @$query['BucketRegion'] = $request->bucketRegion;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateExpressSync',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateExpressSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an express synchronization group.
     *
     * @remarks
     * ### Operation description
     * When you invoke this operation, take note of the following items:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/help/en/mns/product-overview/pricing-1) of Simple Message Queue (formerly MNS) before you invoke this operation. The fees for Simple Message Queue (formerly MNS) consist of topic and queue fees, and are billed on a daily basis. Each express synchronization group is billed as one topic, and each share added to the synchronization group is billed as one queue.<props="intl">- Make sure that you fully understand the billing methods and pricing of Simple Message Queue (formerly MNS) before you invoke this operation. The fees for Simple Message Queue (formerly MNS) consist of topic and queue fees, and are billed on a daily basis. Each express synchronization group is billed as one topic, and each share added to the synchronization group is billed as one queue.
     * - The express synchronization feature relies on Simple Message Queue (formerly MNS). Therefore, using express synchronization incurs fees for the corresponding service.
     * - By using the express synchronization feature, you can add one or more shares connected to the same OSS bucket to a synchronization group. Any changes made to the data in the bucket are synchronized to the local clients of all shares in the synchronization group. This eliminates the need to perform reverse synchronization for each share individually, improving the efficiency and accuracy of data synchronization.
     * - Currently, only standard, enhanced, and compute-optimized instance cloud storage gateways support the express synchronization feature.
     * - Confirm that you have created a file gateway and added a cache. If not, create a file gateway and add a cache.
     * - Confirm that you have created an OSS bucket and configured an NFS or SMB share between the file gateway and the OSS bucket.
     * - You can invoke the DescribeSharesBucketInfoForExpressSync operation to query the information about buckets that can be added to an express synchronization group.
     * - Confirm that you have activated Simple Message Queue (formerly MNS) and completed the authorization.
     *
     * @param request - CreateExpressSyncRequest
     *
     * @returns CreateExpressSyncResponse
     *
     * @param CreateExpressSyncRequest $request
     *
     * @return CreateExpressSyncResponse
     */
    public function createExpressSync($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createExpressSyncWithOptions($request, $runtime);
    }

    /**
     * Creates a subscription or pay-as-you-go gateway.
     *
     * @remarks
     * ### Operation description
     * When you invoke this operation, take note of the following items:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway before you invoke this operation.<props="intl">- Make sure that you fully understand the billing methods and pricing of Cloud Storage Gateway before you invoke this operation.
     * - You have registered an Alibaba Cloud account and completed real-name verification.
     * - You have activated Cloud Storage Gateway.
     * - You have an active VPC and vSwitch in the region where you want to create a cloud gateway.
     * - You have an active Elastic Computing Service in the region where you want to create a cloud gateway, and the server belongs to the VPC that you created.
     * - Before you create a gateway, make sure that you have created a gateway cluster. If you have not created a gateway cluster, you can invoke the [CreateStorageBundle](https://help.aliyun.com/document_detail/170260.html) operation to create one.
     * - If the billing method of your gateway is subscription, you must use the purchase URL returned in the response to purchase the gateway after you invoke this operation.
     *
     * @param request - CreateGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayResponse
     *
     * @param CreateGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateGatewayResponse
     */
    public function createGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->gatewayClass) {
            @$query['GatewayClass'] = $request->gatewayClass;
        }

        if (null !== $request->location) {
            @$query['Location'] = $request->location;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->postPaid) {
            @$query['PostPaid'] = $request->postPaid;
        }

        if (null !== $request->publicNetworkBandwidth) {
            @$query['PublicNetworkBandwidth'] = $request->publicNetworkBandwidth;
        }

        if (null !== $request->releaseAfterExpiration) {
            @$query['ReleaseAfterExpiration'] = $request->releaseAfterExpiration;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->secondaryVSwitchId) {
            @$query['SecondaryVSwitchId'] = $request->secondaryVSwitchId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->storageBundleId) {
            @$query['StorageBundleId'] = $request->storageBundleId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->untrustedEnvId) {
            @$query['UntrustedEnvId'] = $request->untrustedEnvId;
        }

        if (null !== $request->untrustedEnvInstanceType) {
            @$query['UntrustedEnvInstanceType'] = $request->untrustedEnvInstanceType;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGateway',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a subscription or pay-as-you-go gateway.
     *
     * @remarks
     * ### Operation description
     * When you invoke this operation, take note of the following items:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway before you invoke this operation.<props="intl">- Make sure that you fully understand the billing methods and pricing of Cloud Storage Gateway before you invoke this operation.
     * - You have registered an Alibaba Cloud account and completed real-name verification.
     * - You have activated Cloud Storage Gateway.
     * - You have an active VPC and vSwitch in the region where you want to create a cloud gateway.
     * - You have an active Elastic Computing Service in the region where you want to create a cloud gateway, and the server belongs to the VPC that you created.
     * - Before you create a gateway, make sure that you have created a gateway cluster. If you have not created a gateway cluster, you can invoke the [CreateStorageBundle](https://help.aliyun.com/document_detail/170260.html) operation to create one.
     * - If the billing method of your gateway is subscription, you must use the purchase URL returned in the response to purchase the gateway after you invoke this operation.
     *
     * @param request - CreateGatewayRequest
     *
     * @returns CreateGatewayResponse
     *
     * @param CreateGatewayRequest $request
     *
     * @return CreateGatewayResponse
     */
    public function createGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayWithOptions($request, $runtime);
    }

    /**
     * Creates a block volume (iSCSI) under a block gateway.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - A block gateway is created and deployed. If you use the cache mode, the gateway must have an unused cache disk. If you use the write-through mode, a cache disk is not required.
     * - You have an Object Storage Service (OSS) bucket.
     *
     * @param request - CreateGatewayBlockVolumeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayBlockVolumeResponse
     *
     * @param CreateGatewayBlockVolumeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateGatewayBlockVolumeResponse
     */
    public function createGatewayBlockVolumeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cacheMode) {
            @$query['CacheMode'] = $request->cacheMode;
        }

        if (null !== $request->chapEnabled) {
            @$query['ChapEnabled'] = $request->chapEnabled;
        }

        if (null !== $request->chapInPassword) {
            @$query['ChapInPassword'] = $request->chapInPassword;
        }

        if (null !== $request->chapInUser) {
            @$query['ChapInUser'] = $request->chapInUser;
        }

        if (null !== $request->chunkSize) {
            @$query['ChunkSize'] = $request->chunkSize;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->localFilePath) {
            @$query['LocalFilePath'] = $request->localFilePath;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossBucketRegionId) {
            @$query['OssBucketRegionId'] = $request->ossBucketRegionId;
        }

        if (null !== $request->ossBucketSsl) {
            @$query['OssBucketSsl'] = $request->ossBucketSsl;
        }

        if (null !== $request->ossEndpoint) {
            @$query['OssEndpoint'] = $request->ossEndpoint;
        }

        if (null !== $request->recovery) {
            @$query['Recovery'] = $request->recovery;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->size) {
            @$query['Size'] = $request->size;
        }

        if (null !== $request->volumeProtocol) {
            @$query['VolumeProtocol'] = $request->volumeProtocol;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayBlockVolume',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayBlockVolumeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a block volume (iSCSI) under a block gateway.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - A block gateway is created and deployed. If you use the cache mode, the gateway must have an unused cache disk. If you use the write-through mode, a cache disk is not required.
     * - You have an Object Storage Service (OSS) bucket.
     *
     * @param request - CreateGatewayBlockVolumeRequest
     *
     * @returns CreateGatewayBlockVolumeResponse
     *
     * @param CreateGatewayBlockVolumeRequest $request
     *
     * @return CreateGatewayBlockVolumeResponse
     */
    public function createGatewayBlockVolume($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayBlockVolumeWithOptions($request, $runtime);
    }

    /**
     * Creates a cache disk for a gateway.
     *
     * @remarks
     * ### Operation description
     * When you call this operation, note the following items:
     * - This operation is valid only for online gateways.
     * - If the gateway uses the subscription billing method, this operation returns a buyURL. The cache disk is automatically created after you complete the payment.
     * - If the gateway uses the pay-as-you-go billing method, this operation returns the ID of the task that creates the cache disk.
     *
     * @param request - CreateGatewayCacheDiskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayCacheDiskResponse
     *
     * @param CreateGatewayCacheDiskRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateGatewayCacheDiskResponse
     */
    public function createGatewayCacheDiskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cacheDiskCategory) {
            @$query['CacheDiskCategory'] = $request->cacheDiskCategory;
        }

        if (null !== $request->cacheDiskSizeInGB) {
            @$query['CacheDiskSizeInGB'] = $request->cacheDiskSizeInGB;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->performanceLevel) {
            @$query['PerformanceLevel'] = $request->performanceLevel;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayCacheDisk',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayCacheDiskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cache disk for a gateway.
     *
     * @remarks
     * ### Operation description
     * When you call this operation, note the following items:
     * - This operation is valid only for online gateways.
     * - If the gateway uses the subscription billing method, this operation returns a buyURL. The cache disk is automatically created after you complete the payment.
     * - If the gateway uses the pay-as-you-go billing method, this operation returns the ID of the task that creates the cache disk.
     *
     * @param request - CreateGatewayCacheDiskRequest
     *
     * @returns CreateGatewayCacheDiskResponse
     *
     * @param CreateGatewayCacheDiskRequest $request
     *
     * @return CreateGatewayCacheDiskResponse
     */
    public function createGatewayCacheDisk($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayCacheDiskWithOptions($request, $runtime);
    }

    /**
     * Creates a file share on a file gateway.
     *
     * @remarks
     * When you call this operation, take note of the following items:
     * - A file gateway is deployed and has an unused cache disk.
     * - You have an Object Storage Service (OSS) bucket.
     *
     * @param tmpReq - CreateGatewayFileShareRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayFileShareResponse
     *
     * @param CreateGatewayFileShareRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return CreateGatewayFileShareResponse
     */
    public function createGatewayFileShareWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateGatewayFileShareShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bucketInfos) {
            $request->bucketInfosShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bucketInfos, 'BucketInfos', 'json');
        }

        $query = [];
        if (null !== $request->accessBasedEnumeration) {
            @$query['AccessBasedEnumeration'] = $request->accessBasedEnumeration;
        }

        if (null !== $request->backendLimit) {
            @$query['BackendLimit'] = $request->backendLimit;
        }

        if (null !== $request->bindIPAddr) {
            @$query['BindIPAddr'] = $request->bindIPAddr;
        }

        if (null !== $request->browsable) {
            @$query['Browsable'] = $request->browsable;
        }

        if (null !== $request->bucketInfosShrink) {
            @$query['BucketInfos'] = $request->bucketInfosShrink;
        }

        if (null !== $request->bucketStub) {
            @$query['BucketStub'] = $request->bucketStub;
        }

        if (null !== $request->bypassCacheRead) {
            @$query['BypassCacheRead'] = $request->bypassCacheRead;
        }

        if (null !== $request->cacheMode) {
            @$query['CacheMode'] = $request->cacheMode;
        }

        if (null !== $request->clientSideCmk) {
            @$query['ClientSideCmk'] = $request->clientSideCmk;
        }

        if (null !== $request->clientSideEncryption) {
            @$query['ClientSideEncryption'] = $request->clientSideEncryption;
        }

        if (null !== $request->directIO) {
            @$query['DirectIO'] = $request->directIO;
        }

        if (null !== $request->downloadLimit) {
            @$query['DownloadLimit'] = $request->downloadLimit;
        }

        if (null !== $request->fastReclaim) {
            @$query['FastReclaim'] = $request->fastReclaim;
        }

        if (null !== $request->frontendLimit) {
            @$query['FrontendLimit'] = $request->frontendLimit;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->ignoreDelete) {
            @$query['IgnoreDelete'] = $request->ignoreDelete;
        }

        if (null !== $request->inPlace) {
            @$query['InPlace'] = $request->inPlace;
        }

        if (null !== $request->kmsRotatePeriod) {
            @$query['KmsRotatePeriod'] = $request->kmsRotatePeriod;
        }

        if (null !== $request->lagPeriod) {
            @$query['LagPeriod'] = $request->lagPeriod;
        }

        if (null !== $request->localFilePath) {
            @$query['LocalFilePath'] = $request->localFilePath;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nfsV4Optimization) {
            @$query['NfsV4Optimization'] = $request->nfsV4Optimization;
        }

        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossBucketRegionId) {
            @$query['OssBucketRegionId'] = $request->ossBucketRegionId;
        }

        if (null !== $request->ossBucketSsl) {
            @$query['OssBucketSsl'] = $request->ossBucketSsl;
        }

        if (null !== $request->ossEndpoint) {
            @$query['OssEndpoint'] = $request->ossEndpoint;
        }

        if (null !== $request->partialSyncPaths) {
            @$query['PartialSyncPaths'] = $request->partialSyncPaths;
        }

        if (null !== $request->pathPrefix) {
            @$query['PathPrefix'] = $request->pathPrefix;
        }

        if (null !== $request->pollingInterval) {
            @$query['PollingInterval'] = $request->pollingInterval;
        }

        if (null !== $request->readOnlyClientList) {
            @$query['ReadOnlyClientList'] = $request->readOnlyClientList;
        }

        if (null !== $request->readOnlyUserList) {
            @$query['ReadOnlyUserList'] = $request->readOnlyUserList;
        }

        if (null !== $request->readWriteClientList) {
            @$query['ReadWriteClientList'] = $request->readWriteClientList;
        }

        if (null !== $request->readWriteUserList) {
            @$query['ReadWriteUserList'] = $request->readWriteUserList;
        }

        if (null !== $request->remoteSync) {
            @$query['RemoteSync'] = $request->remoteSync;
        }

        if (null !== $request->remoteSyncDownload) {
            @$query['RemoteSyncDownload'] = $request->remoteSyncDownload;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverSideAlgorithm) {
            @$query['ServerSideAlgorithm'] = $request->serverSideAlgorithm;
        }

        if (null !== $request->serverSideCmk) {
            @$query['ServerSideCmk'] = $request->serverSideCmk;
        }

        if (null !== $request->serverSideEncryption) {
            @$query['ServerSideEncryption'] = $request->serverSideEncryption;
        }

        if (null !== $request->shareProtocol) {
            @$query['ShareProtocol'] = $request->shareProtocol;
        }

        if (null !== $request->squash) {
            @$query['Squash'] = $request->squash;
        }

        if (null !== $request->supportArchive) {
            @$query['SupportArchive'] = $request->supportArchive;
        }

        if (null !== $request->transferAcceleration) {
            @$query['TransferAcceleration'] = $request->transferAcceleration;
        }

        if (null !== $request->windowsAcl) {
            @$query['WindowsAcl'] = $request->windowsAcl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayFileShare',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayFileShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a file share on a file gateway.
     *
     * @remarks
     * When you call this operation, take note of the following items:
     * - A file gateway is deployed and has an unused cache disk.
     * - You have an Object Storage Service (OSS) bucket.
     *
     * @param request - CreateGatewayFileShareRequest
     *
     * @returns CreateGatewayFileShareResponse
     *
     * @param CreateGatewayFileShareRequest $request
     *
     * @return CreateGatewayFileShareResponse
     */
    public function createGatewayFileShare($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayFileShareWithOptions($request, $runtime);
    }

    /**
     * Creates gateway log monitoring.
     *
     * @param request - CreateGatewayLoggingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewayLoggingResponse
     *
     * @param CreateGatewayLoggingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateGatewayLoggingResponse
     */
    public function createGatewayLoggingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->slsLogstore) {
            @$query['SlsLogstore'] = $request->slsLogstore;
        }

        if (null !== $request->slsProject) {
            @$query['SlsProject'] = $request->slsProject;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewayLogging',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewayLoggingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates gateway log monitoring.
     *
     * @param request - CreateGatewayLoggingRequest
     *
     * @returns CreateGatewayLoggingResponse
     *
     * @param CreateGatewayLoggingRequest $request
     *
     * @return CreateGatewayLoggingResponse
     */
    public function createGatewayLogging($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewayLoggingWithOptions($request, $runtime);
    }

    /**
     * Adds an SMB user to a file gateway.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - If your Cloud Storage Gateway is connected to an AD server, this operation fails. In this case, you can create an SMB user on the AD server.
     *
     * @param request - CreateGatewaySMBUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGatewaySMBUserResponse
     *
     * @param CreateGatewaySMBUserRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateGatewaySMBUserResponse
     */
    public function createGatewaySMBUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGatewaySMBUser',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGatewaySMBUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an SMB user to a file gateway.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - If your Cloud Storage Gateway is connected to an AD server, this operation fails. In this case, you can create an SMB user on the AD server.
     *
     * @param request - CreateGatewaySMBUserRequest
     *
     * @returns CreateGatewaySMBUserResponse
     *
     * @param CreateGatewaySMBUserRequest $request
     *
     * @return CreateGatewaySMBUserResponse
     */
    public function createGatewaySMBUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGatewaySMBUserWithOptions($request, $runtime);
    }

    /**
     * Creates a gateway cluster.
     *
     * @param request - CreateStorageBundleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateStorageBundleResponse
     *
     * @param CreateStorageBundleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateStorageBundleResponse
     */
    public function createStorageBundleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backendBucketRegionId) {
            @$query['BackendBucketRegionId'] = $request->backendBucketRegionId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateStorageBundle',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateStorageBundleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a gateway cluster.
     *
     * @param request - CreateStorageBundleRequest
     *
     * @returns CreateStorageBundleResponse
     *
     * @param CreateStorageBundleRequest $request
     *
     * @return CreateStorageBundleResponse
     */
    public function createStorageBundle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createStorageBundleWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified express synchronization group.
     *
     * @param request - DeleteExpressSyncRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExpressSyncResponse
     *
     * @param DeleteExpressSyncRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteExpressSyncResponse
     */
    public function deleteExpressSyncWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expressSyncId) {
            @$query['ExpressSyncId'] = $request->expressSyncId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteExpressSync',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteExpressSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified express synchronization group.
     *
     * @param request - DeleteExpressSyncRequest
     *
     * @returns DeleteExpressSyncResponse
     *
     * @param DeleteExpressSyncRequest $request
     *
     * @return DeleteExpressSyncResponse
     */
    public function deleteExpressSync($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteExpressSyncWithOptions($request, $runtime);
    }

    /**
     * Deletes a pay-as-you-go gateway from its associated cluster.
     *
     * @remarks
     * ### Operation description
     * Take note of the following when you invoke this operation:
     * - You can delete only pay-as-you-go gateways.
     * - You can delete only gateways that are in the initialization (Initialized), Activated, Running, Unknown, Failed, or Stopped state.
     * - If you have deleted the instance in the Cloud Storage Gateway console but the instance is still displayed in the Resource Management console, this may be caused by cached information or synchronization delays. Wait a moment for the system to automatically update the status. If the status is not updated after a long time, try refreshing the page or wait for automatic synchronization.
     * >Warning: Deleting a gateway causes a break in your business and data synchronization. Proceed with caution.
     *
     * @param request - DeleteGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayResponse
     *
     * @param DeleteGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteGatewayResponse
     */
    public function deleteGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->reasonDetail) {
            @$query['ReasonDetail'] = $request->reasonDetail;
        }

        if (null !== $request->reasonType) {
            @$query['ReasonType'] = $request->reasonType;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGateway',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a pay-as-you-go gateway from its associated cluster.
     *
     * @remarks
     * ### Operation description
     * Take note of the following when you invoke this operation:
     * - You can delete only pay-as-you-go gateways.
     * - You can delete only gateways that are in the initialization (Initialized), Activated, Running, Unknown, Failed, or Stopped state.
     * - If you have deleted the instance in the Cloud Storage Gateway console but the instance is still displayed in the Resource Management console, this may be caused by cached information or synchronization delays. Wait a moment for the system to automatically update the status. If the status is not updated after a long time, try refreshing the page or wait for automatic synchronization.
     * >Warning: Deleting a gateway causes a break in your business and data synchronization. Proceed with caution.
     *
     * @param request - DeleteGatewayRequest
     *
     * @returns DeleteGatewayResponse
     *
     * @param DeleteGatewayRequest $request
     *
     * @return DeleteGatewayResponse
     */
    public function deleteGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified block volume of a block gateway.
     *
     * @param request - DeleteGatewayBlockVolumesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayBlockVolumesResponse
     *
     * @param DeleteGatewayBlockVolumesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteGatewayBlockVolumesResponse
     */
    public function deleteGatewayBlockVolumesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->isSourceDeletion) {
            @$query['IsSourceDeletion'] = $request->isSourceDeletion;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayBlockVolumes',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayBlockVolumesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified block volume of a block gateway.
     *
     * @param request - DeleteGatewayBlockVolumesRequest
     *
     * @returns DeleteGatewayBlockVolumesResponse
     *
     * @param DeleteGatewayBlockVolumesRequest $request
     *
     * @return DeleteGatewayBlockVolumesResponse
     */
    public function deleteGatewayBlockVolumes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayBlockVolumesWithOptions($request, $runtime);
    }

    /**
     * Deletes a cache disk from a file gateway.
     *
     * @remarks
     * When you call this operation, take note of the following items:
     * - This operation is valid only for online gateways.
     * - You can delete only pay-as-you-go cache disks.
     *
     * @param request - DeleteGatewayCacheDiskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayCacheDiskResponse
     *
     * @param DeleteGatewayCacheDiskRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteGatewayCacheDiskResponse
     */
    public function deleteGatewayCacheDiskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cacheId) {
            @$query['CacheId'] = $request->cacheId;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->localFilePath) {
            @$query['LocalFilePath'] = $request->localFilePath;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayCacheDisk',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayCacheDiskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a cache disk from a file gateway.
     *
     * @remarks
     * When you call this operation, take note of the following items:
     * - This operation is valid only for online gateways.
     * - You can delete only pay-as-you-go cache disks.
     *
     * @param request - DeleteGatewayCacheDiskRequest
     *
     * @returns DeleteGatewayCacheDiskResponse
     *
     * @param DeleteGatewayCacheDiskRequest $request
     *
     * @return DeleteGatewayCacheDiskResponse
     */
    public function deleteGatewayCacheDisk($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayCacheDiskWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more file shares from a file gateway.
     *
     * @remarks
     * ### Description
     * >Warning:
     * - Deleting a file share interrupts services and data synchronization. Use this operation with caution.
     * - Before you delete a Network File System (NFS) share, unmount it from the client. If you delete the share or the gateway before you unmount it, the mount target cannot be unmounted. Subsequent operations on the mount directory will freeze or become unresponsive.
     * - Deleting a file share does not stop billing for the gateway. If you no longer need the gateway, call the [DeleteGateway](https://help.aliyun.com/zh/csg/developer-reference/api-sgw-2018-05-11-deletegateway?spm=a2c4g.11186623.help-menu-53923.d_5_1_3_1_3.15947491Vl7Ja9\\&scm=20140722.H_2874297._.OR_help-T_cn~zh-V_1) operation to delete the gateway and avoid further charges.
     *
     * @param request - DeleteGatewayFileSharesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayFileSharesResponse
     *
     * @param DeleteGatewayFileSharesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteGatewayFileSharesResponse
     */
    public function deleteGatewayFileSharesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->force) {
            @$query['Force'] = $request->force;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayFileShares',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayFileSharesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more file shares from a file gateway.
     *
     * @remarks
     * ### Description
     * >Warning:
     * - Deleting a file share interrupts services and data synchronization. Use this operation with caution.
     * - Before you delete a Network File System (NFS) share, unmount it from the client. If you delete the share or the gateway before you unmount it, the mount target cannot be unmounted. Subsequent operations on the mount directory will freeze or become unresponsive.
     * - Deleting a file share does not stop billing for the gateway. If you no longer need the gateway, call the [DeleteGateway](https://help.aliyun.com/zh/csg/developer-reference/api-sgw-2018-05-11-deletegateway?spm=a2c4g.11186623.help-menu-53923.d_5_1_3_1_3.15947491Vl7Ja9\\&scm=20140722.H_2874297._.OR_help-T_cn~zh-V_1) operation to delete the gateway and avoid further charges.
     *
     * @param request - DeleteGatewayFileSharesRequest
     *
     * @returns DeleteGatewayFileSharesResponse
     *
     * @param DeleteGatewayFileSharesRequest $request
     *
     * @return DeleteGatewayFileSharesResponse
     */
    public function deleteGatewayFileShares($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayFileSharesWithOptions($request, $runtime);
    }

    /**
     * Deletes gateway log monitoring.
     *
     * @remarks
     * ### Operation description
     * Take note of the following items when you call this operation:
     * - If you no longer need the log monitoring feature, you can call this operation to delete the specified log monitoring.
     * - Make sure that you have created a Cloud Storage Gateway and created gateway log monitoring.
     *  - You can delete gateway log monitoring only when its status is Enabled or Disabled.
     *  <props="china">- You can call the [DescribeGatewayLogging](https://www.alibabacloud.com/help/en/csg/developer-reference/api-describegatewaylogging) operation to query the status of gateway log monitoring.<props="intl">- You can call the [DescribeGatewayLogging](https://www.alibabacloud.com/help/zh/csg/developer-reference/api-describegatewaylogging?spm=a2c63.p38356.0.0.19107582L1BU5t) operation to query the status of gateway log monitoring.
     *
     * @param request - DeleteGatewayLoggingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewayLoggingResponse
     *
     * @param DeleteGatewayLoggingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteGatewayLoggingResponse
     */
    public function deleteGatewayLoggingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewayLogging',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewayLoggingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes gateway log monitoring.
     *
     * @remarks
     * ### Operation description
     * Take note of the following items when you call this operation:
     * - If you no longer need the log monitoring feature, you can call this operation to delete the specified log monitoring.
     * - Make sure that you have created a Cloud Storage Gateway and created gateway log monitoring.
     *  - You can delete gateway log monitoring only when its status is Enabled or Disabled.
     *  <props="china">- You can call the [DescribeGatewayLogging](https://www.alibabacloud.com/help/en/csg/developer-reference/api-describegatewaylogging) operation to query the status of gateway log monitoring.<props="intl">- You can call the [DescribeGatewayLogging](https://www.alibabacloud.com/help/zh/csg/developer-reference/api-describegatewaylogging?spm=a2c63.p38356.0.0.19107582L1BU5t) operation to query the status of gateway log monitoring.
     *
     * @param request - DeleteGatewayLoggingRequest
     *
     * @returns DeleteGatewayLoggingResponse
     *
     * @param DeleteGatewayLoggingRequest $request
     *
     * @return DeleteGatewayLoggingResponse
     */
    public function deleteGatewayLogging($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewayLoggingWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified SMB user from a file gateway.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - Make sure that you have created a Cloud Storage Gateway. If you have not created one, you can call the CreateGateway operation to create a Cloud Storage Gateway.
     *
     * - If your Cloud Storage Gateway is connected to an AD server, this operation will fail. In this case, you can delete the SMB user on the AD server.
     *
     * @param request - DeleteGatewaySMBUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGatewaySMBUserResponse
     *
     * @param DeleteGatewaySMBUserRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteGatewaySMBUserResponse
     */
    public function deleteGatewaySMBUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGatewaySMBUser',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGatewaySMBUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified SMB user from a file gateway.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - Make sure that you have created a Cloud Storage Gateway. If you have not created one, you can call the CreateGateway operation to create a Cloud Storage Gateway.
     *
     * - If your Cloud Storage Gateway is connected to an AD server, this operation will fail. In this case, you can delete the SMB user on the AD server.
     *
     * @param request - DeleteGatewaySMBUserRequest
     *
     * @returns DeleteGatewaySMBUserResponse
     *
     * @param DeleteGatewaySMBUserRequest $request
     *
     * @return DeleteGatewaySMBUserResponse
     */
    public function deleteGatewaySMBUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGatewaySMBUserWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified gateway cluster. If the gateway cluster contains online or offline cloud storage gateways, delete all gateways before deleting the gateway cluster.
     *
     * @param request - DeleteStorageBundleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteStorageBundleResponse
     *
     * @param DeleteStorageBundleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteStorageBundleResponse
     */
    public function deleteStorageBundleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->storageBundleId) {
            @$query['StorageBundleId'] = $request->storageBundleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteStorageBundle',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteStorageBundleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified gateway cluster. If the gateway cluster contains online or offline cloud storage gateways, delete all gateways before deleting the gateway cluster.
     *
     * @param request - DeleteStorageBundleRequest
     *
     * @returns DeleteStorageBundleResponse
     *
     * @param DeleteStorageBundleRequest $request
     *
     * @return DeleteStorageBundleResponse
     */
    public function deleteStorageBundle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteStorageBundleWithOptions($request, $runtime);
    }

    /**
     * You can call the DeployGateway operation to deploy a pay-as-you-go gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - This operation supports only pay-as-you-go cloud-based file gateways.
     * - You can deploy only cloud-based file gateways that are in the Initialized status.
     * - After the gateway is deployed, you can call the DescribeGateway operation to query the status of the gateway. The gateway is successfully deployed if its status is Running.
     *
     * @param request - DeployGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeployGatewayResponse
     *
     * @param DeployGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeployGatewayResponse
     */
    public function deployGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayClass) {
            @$query['GatewayClass'] = $request->gatewayClass;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeployGateway',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeployGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the DeployGateway operation to deploy a pay-as-you-go gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - This operation supports only pay-as-you-go cloud-based file gateways.
     * - You can deploy only cloud-based file gateways that are in the Initialized status.
     * - After the gateway is deployed, you can call the DescribeGateway operation to query the status of the gateway. The gateway is successfully deployed if its status is Running.
     *
     * @param request - DeployGatewayRequest
     *
     * @returns DeployGatewayResponse
     *
     * @param DeployGatewayRequest $request
     *
     * @return DeployGatewayResponse
     */
    public function deployGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deployGatewayWithOptions($request, $runtime);
    }

    /**
     * Queries the account configuration information.
     *
     * @param request - DescribeAccountConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAccountConfigResponse
     *
     * @param DescribeAccountConfigRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeAccountConfigResponse
     */
    public function describeAccountConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAccountConfig',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAccountConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the account configuration information.
     *
     * @param request - DescribeAccountConfigRequest
     *
     * @returns DescribeAccountConfigResponse
     *
     * @param DescribeAccountConfigRequest $request
     *
     * @return DescribeAccountConfigResponse
     */
    public function describeAccountConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAccountConfigWithOptions($request, $runtime);
    }

    /**
     * Queries for shares that are associated with an express synchronization group or can be added to the group. The returned information includes details such as the gateway name, cluster ID, and share name.
     *
     * @param request - DescribeExpressSyncSharesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeExpressSyncSharesResponse
     *
     * @param DescribeExpressSyncSharesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeExpressSyncSharesResponse
     */
    public function describeExpressSyncSharesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expressSyncIds) {
            @$query['ExpressSyncIds'] = $request->expressSyncIds;
        }

        if (null !== $request->isExternal) {
            @$query['IsExternal'] = $request->isExternal;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeExpressSyncShares',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeExpressSyncSharesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries for shares that are associated with an express synchronization group or can be added to the group. The returned information includes details such as the gateway name, cluster ID, and share name.
     *
     * @param request - DescribeExpressSyncSharesRequest
     *
     * @returns DescribeExpressSyncSharesResponse
     *
     * @param DescribeExpressSyncSharesRequest $request
     *
     * @return DescribeExpressSyncSharesResponse
     */
    public function describeExpressSyncShares($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeExpressSyncSharesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of express synchronization groups, including the express synchronization group name, express synchronization group ID, and bucket name.
     *
     * @param request - DescribeExpressSyncsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeExpressSyncsResponse
     *
     * @param DescribeExpressSyncsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeExpressSyncsResponse
     */
    public function describeExpressSyncsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['BucketName'] = $request->bucketName;
        }

        if (null !== $request->bucketPrefix) {
            @$query['BucketPrefix'] = $request->bucketPrefix;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeExpressSyncs',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeExpressSyncsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of express synchronization groups, including the express synchronization group name, express synchronization group ID, and bucket name.
     *
     * @param request - DescribeExpressSyncsRequest
     *
     * @returns DescribeExpressSyncsResponse
     *
     * @param DescribeExpressSyncsRequest $request
     *
     * @return DescribeExpressSyncsResponse
     */
    public function describeExpressSyncs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeExpressSyncsWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information of a specified gateway, including details such as the gateway status and type.
     *
     * @remarks
     * ### Operation description
     * Take note of the following items when you call this operation:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway before calling this operation.
     * <props="intl">- Make sure that you fully understand the billing methods and pricing of Cloud Storage Gateway before calling this operation.
     * - If you need to purchase a gateway, you can use the purchase URL or renewal URL returned by this operation to purchase or renew the gateway.
     *
     * @param request - DescribeGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayResponse
     *
     * @param DescribeGatewayRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeGatewayResponse
     */
    public function describeGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGateway',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of a specified gateway, including details such as the gateway status and type.
     *
     * @remarks
     * ### Operation description
     * Take note of the following items when you call this operation:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway before calling this operation.
     * <props="intl">- Make sure that you fully understand the billing methods and pricing of Cloud Storage Gateway before calling this operation.
     * - If you need to purchase a gateway, you can use the purchase URL or renewal URL returned by this operation to purchase or renew the gateway.
     *
     * @param request - DescribeGatewayRequest
     *
     * @returns DescribeGatewayResponse
     *
     * @param DescribeGatewayRequest $request
     *
     * @return DescribeGatewayResponse
     */
    public function describeGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayWithOptions($request, $runtime);
    }

    /**
     * Retrieves the AD server information configured on the gateway.
     *
     * @param request - DescribeGatewayADInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayADInfoResponse
     *
     * @param DescribeGatewayADInfoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeGatewayADInfoResponse
     */
    public function describeGatewayADInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayADInfo',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayADInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the AD server information configured on the gateway.
     *
     * @param request - DescribeGatewayADInfoRequest
     *
     * @returns DescribeGatewayADInfoResponse
     *
     * @param DescribeGatewayADInfoRequest $request
     *
     * @return DescribeGatewayADInfoResponse
     */
    public function describeGatewayADInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayADInfoWithOptions($request, $runtime);
    }

    /**
     * Queries details about iSCSI gateway volumes, such as operation status, data transfer, address, capacity, port, CHAP, OSS Bucket SSL, LUN ID, and volume status.
     *
     * @remarks
     *
     * @param request - DescribeGatewayBlockVolumesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayBlockVolumesResponse
     *
     * @param DescribeGatewayBlockVolumesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeGatewayBlockVolumesResponse
     */
    public function describeGatewayBlockVolumesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->refresh) {
            @$query['Refresh'] = $request->refresh;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayBlockVolumes',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayBlockVolumesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries details about iSCSI gateway volumes, such as operation status, data transfer, address, capacity, port, CHAP, OSS Bucket SSL, LUN ID, and volume status.
     *
     * @remarks
     *
     * @param request - DescribeGatewayBlockVolumesRequest
     *
     * @returns DescribeGatewayBlockVolumesResponse
     *
     * @param DescribeGatewayBlockVolumesRequest $request
     *
     * @return DescribeGatewayBlockVolumesResponse
     */
    public function describeGatewayBlockVolumes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayBlockVolumesWithOptions($request, $runtime);
    }

    /**
     * Queries information about cache disks, such as size and type.
     *
     * @remarks
     * ### Description
     * Before you call this operation, note the following:
     * <props="china">
     * - Make sure that you understand the billing methods and [prices](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5\\&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway.
     * <props="intl">
     * - Make sure that you understand the billing methods and prices of Cloud Storage Gateway.
     * - You can use the renewal link that is returned by this operation to renew your gateway.
     *
     * @param request - DescribeGatewayCachesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayCachesResponse
     *
     * @param DescribeGatewayCachesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeGatewayCachesResponse
     */
    public function describeGatewayCachesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayCaches',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayCachesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about cache disks, such as size and type.
     *
     * @remarks
     * ### Description
     * Before you call this operation, note the following:
     * <props="china">
     * - Make sure that you understand the billing methods and [prices](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5\\&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway.
     * <props="intl">
     * - Make sure that you understand the billing methods and prices of Cloud Storage Gateway.
     * - You can use the renewal link that is returned by this operation to renew your gateway.
     *
     * @param request - DescribeGatewayCachesRequest
     *
     * @returns DescribeGatewayCachesResponse
     *
     * @param DescribeGatewayCachesRequest $request
     *
     * @return DescribeGatewayCachesResponse
     */
    public function describeGatewayCaches($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayCachesWithOptions($request, $runtime);
    }

    /**
     * Queries the available gateway categories.
     *
     * @param request - DescribeGatewayCategoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayCategoriesResponse
     *
     * @param DescribeGatewayCategoriesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeGatewayCategoriesResponse
     */
    public function describeGatewayCategoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayLocation) {
            @$query['GatewayLocation'] = $request->gatewayLocation;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayCategories',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayCategoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the available gateway categories.
     *
     * @param request - DescribeGatewayCategoriesRequest
     *
     * @returns DescribeGatewayCategoriesResponse
     *
     * @param DescribeGatewayCategoriesRequest $request
     *
     * @return DescribeGatewayCategoriesResponse
     */
    public function describeGatewayCategories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayCategoriesWithOptions($request, $runtime);
    }

    /**
     * Queries available gateway editions.
     *
     * @param request - DescribeGatewayClassesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayClassesResponse
     *
     * @param DescribeGatewayClassesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeGatewayClassesResponse
     */
    public function describeGatewayClassesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayClasses',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayClassesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries available gateway editions.
     *
     * @param request - DescribeGatewayClassesRequest
     *
     * @returns DescribeGatewayClassesResponse
     *
     * @param DescribeGatewayClassesRequest $request
     *
     * @return DescribeGatewayClassesResponse
     */
    public function describeGatewayClasses($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayClassesWithOptions($request, $runtime);
    }

    /**
     * You can call the DescribeGatewayDNS operation to query the DNS servers that are configured on a gateway.
     *
     * @param request - DescribeGatewayDNSRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayDNSResponse
     *
     * @param DescribeGatewayDNSRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeGatewayDNSResponse
     */
    public function describeGatewayDNSWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayDNS',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayDNSResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the DescribeGatewayDNS operation to query the DNS servers that are configured on a gateway.
     *
     * @param request - DescribeGatewayDNSRequest
     *
     * @returns DescribeGatewayDNSResponse
     *
     * @param DescribeGatewayDNSRequest $request
     *
     * @return DescribeGatewayDNSResponse
     */
    public function describeGatewayDNS($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayDNSWithOptions($request, $runtime);
    }

    /**
     * Retrieves the configuration information of file shares on a file gateway.
     *
     * @param request - DescribeGatewayFileSharesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayFileSharesResponse
     *
     * @param DescribeGatewayFileSharesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeGatewayFileSharesResponse
     */
    public function describeGatewayFileSharesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->refresh) {
            @$query['Refresh'] = $request->refresh;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayFileShares',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayFileSharesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration information of file shares on a file gateway.
     *
     * @param request - DescribeGatewayFileSharesRequest
     *
     * @returns DescribeGatewayFileSharesResponse
     *
     * @param DescribeGatewayFileSharesRequest $request
     *
     * @return DescribeGatewayFileSharesResponse
     */
    public function describeGatewayFileShares($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayFileSharesWithOptions($request, $runtime);
    }

    /**
     * Queries the status of a single file in a file gateway\\"s file share.
     *
     * @param request - DescribeGatewayFileStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayFileStatusResponse
     *
     * @param DescribeGatewayFileStatusRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeGatewayFileStatusResponse
     */
    public function describeGatewayFileStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayFileStatus',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayFileStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of a single file in a file gateway\\"s file share.
     *
     * @param request - DescribeGatewayFileStatusRequest
     *
     * @returns DescribeGatewayFileStatusResponse
     *
     * @param DescribeGatewayFileStatusRequest $request
     *
     * @return DescribeGatewayFileStatusResponse
     */
    public function describeGatewayFileStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayFileStatusWithOptions($request, $runtime);
    }

    /**
     * Queries information about on-premises gateway images, including the names and descriptions of the images.
     *
     * @param request - DescribeGatewayImagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayImagesResponse
     *
     * @param DescribeGatewayImagesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeGatewayImagesResponse
     */
    public function describeGatewayImagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayImages',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayImagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about on-premises gateway images, including the names and descriptions of the images.
     *
     * @param request - DescribeGatewayImagesRequest
     *
     * @returns DescribeGatewayImagesResponse
     *
     * @param DescribeGatewayImagesRequest $request
     *
     * @return DescribeGatewayImagesResponse
     */
    public function describeGatewayImages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayImagesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of gateway locations.
     *
     * @param request - DescribeGatewayLocationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayLocationsResponse
     *
     * @param DescribeGatewayLocationsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeGatewayLocationsResponse
     */
    public function describeGatewayLocationsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayLocations',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayLocationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of gateway locations.
     *
     * @param request - DescribeGatewayLocationsRequest
     *
     * @returns DescribeGatewayLocationsResponse
     *
     * @param DescribeGatewayLocationsRequest $request
     *
     * @return DescribeGatewayLocationsResponse
     */
    public function describeGatewayLocations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayLocationsWithOptions($request, $runtime);
    }

    /**
     * Queries the logging configurations of a gateway, including the logging status, Simple Log Service (SLS) project name, and Logstore name.
     *
     * @param request - DescribeGatewayLoggingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayLoggingResponse
     *
     * @param DescribeGatewayLoggingRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeGatewayLoggingResponse
     */
    public function describeGatewayLoggingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayLogging',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayLoggingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the logging configurations of a gateway, including the logging status, Simple Log Service (SLS) project name, and Logstore name.
     *
     * @param request - DescribeGatewayLoggingRequest
     *
     * @returns DescribeGatewayLoggingResponse
     *
     * @param DescribeGatewayLoggingRequest $request
     *
     * @return DescribeGatewayLoggingResponse
     */
    public function describeGatewayLogging($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayLoggingWithOptions($request, $runtime);
    }

    /**
     * Queries the upgradable specifications of an online gateway.
     *
     * @param request - DescribeGatewayModificationClassesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayModificationClassesResponse
     *
     * @param DescribeGatewayModificationClassesRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeGatewayModificationClassesResponse
     */
    public function describeGatewayModificationClassesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayModificationClasses',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayModificationClassesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the upgradable specifications of an online gateway.
     *
     * @param request - DescribeGatewayModificationClassesRequest
     *
     * @returns DescribeGatewayModificationClassesResponse
     *
     * @param DescribeGatewayModificationClassesRequest $request
     *
     * @return DescribeGatewayModificationClassesResponse
     */
    public function describeGatewayModificationClasses($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayModificationClassesWithOptions($request, $runtime);
    }

    /**
     * Queries the NFS clients for a file gateway.
     *
     * @param request - DescribeGatewayNFSClientsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayNFSClientsResponse
     *
     * @param DescribeGatewayNFSClientsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeGatewayNFSClientsResponse
     */
    public function describeGatewayNFSClientsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayNFSClients',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayNFSClientsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the NFS clients for a file gateway.
     *
     * @param request - DescribeGatewayNFSClientsRequest
     *
     * @returns DescribeGatewayNFSClientsResponse
     *
     * @param DescribeGatewayNFSClientsRequest $request
     *
     * @return DescribeGatewayNFSClientsResponse
     */
    public function describeGatewayNFSClients($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayNFSClientsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of SMB-mounted clients in a file gateway.
     *
     * @param request - DescribeGatewaySMBClientsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewaySMBClientsResponse
     *
     * @param DescribeGatewaySMBClientsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeGatewaySMBClientsResponse
     */
    public function describeGatewaySMBClientsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewaySMBClients',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewaySMBClientsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of SMB-mounted clients in a file gateway.
     *
     * @param request - DescribeGatewaySMBClientsRequest
     *
     * @returns DescribeGatewaySMBClientsResponse
     *
     * @param DescribeGatewaySMBClientsRequest $request
     *
     * @return DescribeGatewaySMBClientsResponse
     */
    public function describeGatewaySMBClients($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewaySMBClientsWithOptions($request, $runtime);
    }

    /**
     * Queries the SMB security level configuration of a gateway.
     *
     * @param request - DescribeGatewaySMBSecurityStrategyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewaySMBSecurityStrategyResponse
     *
     * @param DescribeGatewaySMBSecurityStrategyRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeGatewaySMBSecurityStrategyResponse
     */
    public function describeGatewaySMBSecurityStrategyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewaySMBSecurityStrategy',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewaySMBSecurityStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SMB security level configuration of a gateway.
     *
     * @param request - DescribeGatewaySMBSecurityStrategyRequest
     *
     * @returns DescribeGatewaySMBSecurityStrategyResponse
     *
     * @param DescribeGatewaySMBSecurityStrategyRequest $request
     *
     * @return DescribeGatewaySMBSecurityStrategyResponse
     */
    public function describeGatewaySMBSecurityStrategy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewaySMBSecurityStrategyWithOptions($request, $runtime);
    }

    /**
     * Queries the list of SMB usernames on a file gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - If you have added an Active Directory (AD) server to your Cloud Storage Gateway, this operation returns the list of SMB users on the server.
     *
     * @param request - DescribeGatewaySMBUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewaySMBUsersResponse
     *
     * @param DescribeGatewaySMBUsersRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeGatewaySMBUsersResponse
     */
    public function describeGatewaySMBUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewaySMBUsers',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewaySMBUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of SMB usernames on a file gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - If you have added an Active Directory (AD) server to your Cloud Storage Gateway, this operation returns the list of SMB users on the server.
     *
     * @param request - DescribeGatewaySMBUsersRequest
     *
     * @returns DescribeGatewaySMBUsersResponse
     *
     * @param DescribeGatewaySMBUsersRequest $request
     *
     * @return DescribeGatewaySMBUsersResponse
     */
    public function describeGatewaySMBUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewaySMBUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the available gateway types for a specified location.
     *
     * @param request - DescribeGatewayTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewayTypesResponse
     *
     * @param DescribeGatewayTypesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeGatewayTypesResponse
     */
    public function describeGatewayTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayLocation) {
            @$query['GatewayLocation'] = $request->gatewayLocation;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGatewayTypes',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewayTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the available gateway types for a specified location.
     *
     * @param request - DescribeGatewayTypesRequest
     *
     * @returns DescribeGatewayTypesResponse
     *
     * @param DescribeGatewayTypesRequest $request
     *
     * @return DescribeGatewayTypesResponse
     */
    public function describeGatewayTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewayTypesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of gateways, including the gateway IDs and gateway names.
     *
     * @param request - DescribeGatewaysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGatewaysResponse
     *
     * @param DescribeGatewaysRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeGatewaysResponse
     */
    public function describeGatewaysWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->storageBundleId) {
            @$query['StorageBundleId'] = $request->storageBundleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGateways',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGatewaysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of gateways, including the gateway IDs and gateway names.
     *
     * @param request - DescribeGatewaysRequest
     *
     * @returns DescribeGatewaysResponse
     *
     * @param DescribeGatewaysRequest $request
     *
     * @return DescribeGatewaysResponse
     */
    public function describeGateways($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGatewaysWithOptions($request, $runtime);
    }

    /**
     * You can call the DescribeRegions operation to query the valid regions for gateways.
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
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2018-05-11',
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
     * You can call the DescribeRegions operation to query the valid regions for gateways.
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
     * Queries information about a gateway cluster, including its region, timestamp, name, and description.
     *
     * @param request - DescribeStorageBundleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeStorageBundleResponse
     *
     * @param DescribeStorageBundleRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeStorageBundleResponse
     */
    public function describeStorageBundleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->storageBundleId) {
            @$query['StorageBundleId'] = $request->storageBundleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeStorageBundle',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeStorageBundleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about a gateway cluster, including its region, timestamp, name, and description.
     *
     * @param request - DescribeStorageBundleRequest
     *
     * @returns DescribeStorageBundleResponse
     *
     * @param DescribeStorageBundleRequest $request
     *
     * @return DescribeStorageBundleResponse
     */
    public function describeStorageBundle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeStorageBundleWithOptions($request, $runtime);
    }

    /**
     * Queries information about storage bundles, including their names, descriptions, and creation time.
     *
     * @param request - DescribeStorageBundlesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeStorageBundlesResponse
     *
     * @param DescribeStorageBundlesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeStorageBundlesResponse
     */
    public function describeStorageBundlesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backendBucketRegionId) {
            @$query['BackendBucketRegionId'] = $request->backendBucketRegionId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeStorageBundles',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeStorageBundlesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about storage bundles, including their names, descriptions, and creation time.
     *
     * @param request - DescribeStorageBundlesRequest
     *
     * @returns DescribeStorageBundlesResponse
     *
     * @param DescribeStorageBundlesRequest $request
     *
     * @return DescribeStorageBundlesResponse
     */
    public function describeStorageBundles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeStorageBundlesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a specified task, including the task progress and name.
     *
     * @param request - DescribeTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTasksResponse
     *
     * @param DescribeTasksRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeTasksResponse
     */
    public function describeTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->targetId) {
            @$query['TargetId'] = $request->targetId;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTasks',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified task, including the task progress and name.
     *
     * @param request - DescribeTasksRequest
     *
     * @returns DescribeTasksResponse
     *
     * @param DescribeTasksRequest $request
     *
     * @return DescribeTasksResponse
     */
    public function describeTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTasksWithOptions($request, $runtime);
    }

    /**
     * Disables the log monitoring feature for a gateway.
     *
     * @remarks
     * ### Description
     * Before you call this operation, note the following:
     * - You can call this operation to temporarily disable the log monitoring feature for a gateway.
     * - Make sure that you have created a Cloud Storage Gateway and enabled the log monitoring feature for it. The status of the log monitoring feature must be Enabled.
     * - You can call the DescribeGatewayLogging operation to query the status of the log monitoring feature for a gateway.
     *
     * @param request - DisableGatewayLoggingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableGatewayLoggingResponse
     *
     * @param DisableGatewayLoggingRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DisableGatewayLoggingResponse
     */
    public function disableGatewayLoggingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableGatewayLogging',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableGatewayLoggingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the log monitoring feature for a gateway.
     *
     * @remarks
     * ### Description
     * Before you call this operation, note the following:
     * - You can call this operation to temporarily disable the log monitoring feature for a gateway.
     * - Make sure that you have created a Cloud Storage Gateway and enabled the log monitoring feature for it. The status of the log monitoring feature must be Enabled.
     * - You can call the DescribeGatewayLogging operation to query the status of the log monitoring feature for a gateway.
     *
     * @param request - DisableGatewayLoggingRequest
     *
     * @returns DisableGatewayLoggingResponse
     *
     * @param DisableGatewayLoggingRequest $request
     *
     * @return DisableGatewayLoggingResponse
     */
    public function disableGatewayLogging($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableGatewayLoggingWithOptions($request, $runtime);
    }

    /**
     * Enables log monitoring for a gateway.
     *
     * @remarks
     * ### Description
     * Before you call this operation, note the following:
     * - You can call this operation to enable the log monitoring feature for a specified gateway.
     * - Make sure that a Cloud Storage Gateway is created and that the log monitoring feature for the gateway is in the Disabled state.
     * - You can call the DescribeGatewayLogging operation to query the status of gateway log monitoring.
     *
     * @param request - EnableGatewayLoggingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableGatewayLoggingResponse
     *
     * @param EnableGatewayLoggingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return EnableGatewayLoggingResponse
     */
    public function enableGatewayLoggingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableGatewayLogging',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableGatewayLoggingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables log monitoring for a gateway.
     *
     * @remarks
     * ### Description
     * Before you call this operation, note the following:
     * - You can call this operation to enable the log monitoring feature for a specified gateway.
     * - Make sure that a Cloud Storage Gateway is created and that the log monitoring feature for the gateway is in the Disabled state.
     * - You can call the DescribeGatewayLogging operation to query the status of gateway log monitoring.
     *
     * @param request - EnableGatewayLoggingRequest
     *
     * @returns EnableGatewayLoggingResponse
     *
     * @param EnableGatewayLoggingRequest $request
     *
     * @return EnableGatewayLoggingResponse
     */
    public function enableGatewayLogging($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableGatewayLoggingWithOptions($request, $runtime);
    }

    /**
     * Expands the cache disk of a Cloud Storage Gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * <props="china">Before you call this operation, make sure that you are familiar with the billing and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5\\&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway. <props="intl">Before you call this operation, make sure that you are familiar with the billing and pricing of Cloud Storage Gateway.
     * - Make sure that a cache disk is created. You can use the purchase URL returned by this operation to complete the payment and expand the cache disk.
     * - The maximum cache disk capacity is 4 TB for a Basic gateway, 8 TB for a Medium gateway, and 32 TB for an Enhanced or Performance gateway.
     * - Cloud Storage Gateway lets you scale out cache disks, but you cannot scale them in.
     *
     * @param request - ExpandCacheDiskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExpandCacheDiskResponse
     *
     * @param ExpandCacheDiskRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ExpandCacheDiskResponse
     */
    public function expandCacheDiskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->localFilePath) {
            @$query['LocalFilePath'] = $request->localFilePath;
        }

        if (null !== $request->newSizeInGB) {
            @$query['NewSizeInGB'] = $request->newSizeInGB;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExpandCacheDisk',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExpandCacheDiskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Expands the cache disk of a Cloud Storage Gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * <props="china">Before you call this operation, make sure that you are familiar with the billing and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5\\&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway. <props="intl">Before you call this operation, make sure that you are familiar with the billing and pricing of Cloud Storage Gateway.
     * - Make sure that a cache disk is created. You can use the purchase URL returned by this operation to complete the payment and expand the cache disk.
     * - The maximum cache disk capacity is 4 TB for a Basic gateway, 8 TB for a Medium gateway, and 32 TB for an Enhanced or Performance gateway.
     * - Cloud Storage Gateway lets you scale out cache disks, but you cannot scale them in.
     *
     * @param request - ExpandCacheDiskRequest
     *
     * @returns ExpandCacheDiskResponse
     *
     * @param ExpandCacheDiskRequest $request
     *
     * @return ExpandCacheDiskResponse
     */
    public function expandCacheDisk($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->expandCacheDiskWithOptions($request, $runtime);
    }

    /**
     * Increases the capacity of a share for an on-premises gateway.
     *
     * @remarks
     * Before you call this operation, take note of the following information:
     * In the virtual environment where the on-premises gateway is installed, you must first increase the capacity of the cache disk that corresponds to the share.
     *
     * @param request - ExpandGatewayFileShareRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExpandGatewayFileShareResponse
     *
     * @param ExpandGatewayFileShareRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ExpandGatewayFileShareResponse
     */
    public function expandGatewayFileShareWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExpandGatewayFileShare',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExpandGatewayFileShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Increases the capacity of a share for an on-premises gateway.
     *
     * @remarks
     * Before you call this operation, take note of the following information:
     * In the virtual environment where the on-premises gateway is installed, you must first increase the capacity of the cache disk that corresponds to the share.
     *
     * @param request - ExpandGatewayFileShareRequest
     *
     * @returns ExpandGatewayFileShareResponse
     *
     * @param ExpandGatewayFileShareRequest $request
     *
     * @return ExpandGatewayFileShareResponse
     */
    public function expandGatewayFileShare($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->expandGatewayFileShareWithOptions($request, $runtime);
    }

    /**
     * Expands the public bandwidth of a gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * If the gateway and the target OSS bucket are in different regions, you must call this operation to expand the public bandwidth for cross-region mounting.
     *
     * @param request - ExpandGatewayNetworkBandwidthRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExpandGatewayNetworkBandwidthResponse
     *
     * @param ExpandGatewayNetworkBandwidthRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ExpandGatewayNetworkBandwidthResponse
     */
    public function expandGatewayNetworkBandwidthWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->newNetworkBandwidth) {
            @$query['NewNetworkBandwidth'] = $request->newNetworkBandwidth;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExpandGatewayNetworkBandwidth',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExpandGatewayNetworkBandwidthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Expands the public bandwidth of a gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * If the gateway and the target OSS bucket are in different regions, you must call this operation to expand the public bandwidth for cross-region mounting.
     *
     * @param request - ExpandGatewayNetworkBandwidthRequest
     *
     * @returns ExpandGatewayNetworkBandwidthResponse
     *
     * @param ExpandGatewayNetworkBandwidthRequest $request
     *
     * @return ExpandGatewayNetworkBandwidthResponse
     */
    public function expandGatewayNetworkBandwidth($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->expandGatewayNetworkBandwidthWithOptions($request, $runtime);
    }

    /**
     * Lists gateway alert events.
     *
     * @param request - ListAlertEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertEventsResponse
     *
     * @param ListAlertEventsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListAlertEventsResponse
     */
    public function listAlertEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->firstTriggerTimestampEndTime) {
            @$query['FirstTriggerTimestampEndTime'] = $request->firstTriggerTimestampEndTime;
        }

        if (null !== $request->firstTriggerTimestampStartTime) {
            @$query['FirstTriggerTimestampStartTime'] = $request->firstTriggerTimestampStartTime;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->gatewayRegionId) {
            @$query['GatewayRegionId'] = $request->gatewayRegionId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->shareIndexId) {
            @$query['ShareIndexId'] = $request->shareIndexId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertEvents',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAlertEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists gateway alert events.
     *
     * @param request - ListAlertEventsRequest
     *
     * @returns ListAlertEventsResponse
     *
     * @param ListAlertEventsRequest $request
     *
     * @return ListAlertEventsResponse
     */
    public function listAlertEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAlertEventsWithOptions($request, $runtime);
    }

    /**
     * Lists the tags attached to one or more gateways.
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

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2018-05-11',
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
     * Lists the tags attached to one or more gateways.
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
     * Modifies a specified gateway\\"s basic information, including its name and description.
     *
     * @param request - ModifyGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGatewayResponse
     *
     * @param ModifyGatewayRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ModifyGatewayResponse
     */
    public function modifyGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyGateway',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a specified gateway\\"s basic information, including its name and description.
     *
     * @param request - ModifyGatewayRequest
     *
     * @returns ModifyGatewayResponse
     *
     * @param ModifyGatewayRequest $request
     *
     * @return ModifyGatewayResponse
     */
    public function modifyGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGatewayWithOptions($request, $runtime);
    }

    /**
     * Upgrades the specifications of an online gateway.
     *
     * @remarks
     * ### Operation description
     * When you call this operation, note the following:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway before you call this operation.
     * <props="intl">- Make sure that you fully understand the billing methods of Cloud Storage Gateway before you call this operation.
     * - If your gateway uses the subscription billing method, you must use the purchase link returned in the response to complete the purchase and upgrade the gateway specifications.
     * - You can call the DescribeGatewayModificationClasses operation to query the specifications to which a specified online gateway can be upgraded.
     * - You can only upgrade an online gateway to a supported higher specification. You cannot downgrade an online gateway.
     *
     * @param request - ModifyGatewayClassRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGatewayClassResponse
     *
     * @param ModifyGatewayClassRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyGatewayClassResponse
     */
    public function modifyGatewayClassWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayClass) {
            @$query['GatewayClass'] = $request->gatewayClass;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyGatewayClass',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGatewayClassResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the specifications of an online gateway.
     *
     * @remarks
     * ### Operation description
     * When you call this operation, note the following:
     * <props="china">- Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?spm=5176.144914.752642.btn2.1fea7d70I6QIr5&aly_as=C81M1m5N#/hcs_sgw/detail) of Cloud Storage Gateway before you call this operation.
     * <props="intl">- Make sure that you fully understand the billing methods of Cloud Storage Gateway before you call this operation.
     * - If your gateway uses the subscription billing method, you must use the purchase link returned in the response to complete the purchase and upgrade the gateway specifications.
     * - You can call the DescribeGatewayModificationClasses operation to query the specifications to which a specified online gateway can be upgraded.
     * - You can only upgrade an online gateway to a supported higher specification. You cannot downgrade an online gateway.
     *
     * @param request - ModifyGatewayClassRequest
     *
     * @returns ModifyGatewayClassResponse
     *
     * @param ModifyGatewayClassRequest $request
     *
     * @return ModifyGatewayClassResponse
     */
    public function modifyGatewayClass($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGatewayClassWithOptions($request, $runtime);
    }

    /**
     * Modifies the watermark for a gateway file share.
     *
     * @param request - ModifyGatewayFileShareWatermarkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGatewayFileShareWatermarkResponse
     *
     * @param ModifyGatewayFileShareWatermarkRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ModifyGatewayFileShareWatermarkResponse
     */
    public function modifyGatewayFileShareWatermarkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->watermark) {
            @$query['Watermark'] = $request->watermark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyGatewayFileShareWatermark',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGatewayFileShareWatermarkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the watermark for a gateway file share.
     *
     * @param request - ModifyGatewayFileShareWatermarkRequest
     *
     * @returns ModifyGatewayFileShareWatermarkResponse
     *
     * @param ModifyGatewayFileShareWatermarkRequest $request
     *
     * @return ModifyGatewayFileShareWatermarkResponse
     */
    public function modifyGatewayFileShareWatermark($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGatewayFileShareWatermarkWithOptions($request, $runtime);
    }

    /**
     * Modifies the basic information of a specified gateway cluster, such as its name and description.
     *
     * @param request - ModifyStorageBundleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyStorageBundleResponse
     *
     * @param ModifyStorageBundleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ModifyStorageBundleResponse
     */
    public function modifyStorageBundleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->storageBundleId) {
            @$query['StorageBundleId'] = $request->storageBundleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyStorageBundle',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyStorageBundleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic information of a specified gateway cluster, such as its name and description.
     *
     * @param request - ModifyStorageBundleRequest
     *
     * @returns ModifyStorageBundleResponse
     *
     * @param ModifyStorageBundleRequest $request
     *
     * @return ModifyStorageBundleResponse
     */
    public function modifyStorageBundle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyStorageBundleWithOptions($request, $runtime);
    }

    /**
     * Activates the gateway service. The service must be activated before you can use the product.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenSgwServiceResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return OpenSgwServiceResponse
     */
    public function openSgwServiceWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'OpenSgwService',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OpenSgwServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the gateway service. The service must be activated before you can use the product.
     *
     * @returns OpenSgwServiceResponse
     *
     * @return OpenSgwServiceResponse
     */
    public function openSgwService()
    {
        $runtime = new RuntimeOptions([]);

        return $this->openSgwServiceWithOptions($runtime);
    }

    /**
     * You can call the RemoveSharesFromExpressSync operation to delete multiple shares from an express synchronization group.
     *
     * @param request - RemoveSharesFromExpressSyncRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveSharesFromExpressSyncResponse
     *
     * @param RemoveSharesFromExpressSyncRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return RemoveSharesFromExpressSyncResponse
     */
    public function removeSharesFromExpressSyncWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expressSyncId) {
            @$query['ExpressSyncId'] = $request->expressSyncId;
        }

        if (null !== $request->gatewayShares) {
            @$query['GatewayShares'] = $request->gatewayShares;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveSharesFromExpressSync',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveSharesFromExpressSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the RemoveSharesFromExpressSync operation to delete multiple shares from an express synchronization group.
     *
     * @param request - RemoveSharesFromExpressSyncRequest
     *
     * @returns RemoveSharesFromExpressSyncResponse
     *
     * @param RemoveSharesFromExpressSyncRequest $request
     *
     * @return RemoveSharesFromExpressSyncResponse
     */
    public function removeSharesFromExpressSync($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeSharesFromExpressSyncWithOptions($request, $runtime);
    }

    /**
     * Invokes RestartFileShares to restart file sharing on a Cloud Storage Gateway.
     *
     * @remarks
     * ### Operation description
     * >Warning: Restarting a file share causes temporary service interruptions. Proceed with caution.
     *
     * @param request - RestartFileSharesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartFileSharesResponse
     *
     * @param RestartFileSharesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RestartFileSharesResponse
     */
    public function restartFileSharesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->shareProtocol) {
            @$query['ShareProtocol'] = $request->shareProtocol;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RestartFileShares',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestartFileSharesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes RestartFileShares to restart file sharing on a Cloud Storage Gateway.
     *
     * @remarks
     * ### Operation description
     * >Warning: Restarting a file share causes temporary service interruptions. Proceed with caution.
     *
     * @param request - RestartFileSharesRequest
     *
     * @returns RestartFileSharesResponse
     *
     * @param RestartFileSharesRequest $request
     *
     * @return RestartFileSharesResponse
     */
    public function restartFileShares($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restartFileSharesWithOptions($request, $runtime);
    }

    /**
     * Sets or purges the AD server information for a gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - If you want to add an AD server, ensure that the AD server information is valid and the gateway can access the AD server using its DNS. You can call the SetGatewayDNS operation to set the DNS for the Cloud Storage Gateway.
     * - If you add AD server information and information for another AD server already exists, the new information overwrites the existing information.
     * - To purge the AD server information, set the IsEnabled parameter to false.
     *
     * @param request - SetGatewayADInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetGatewayADInfoResponse
     *
     * @param SetGatewayADInfoRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return SetGatewayADInfoResponse
     */
    public function setGatewayADInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->isEnabled) {
            @$query['IsEnabled'] = $request->isEnabled;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverIp) {
            @$query['ServerIp'] = $request->serverIp;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetGatewayADInfo',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetGatewayADInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets or purges the AD server information for a gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - If you want to add an AD server, ensure that the AD server information is valid and the gateway can access the AD server using its DNS. You can call the SetGatewayDNS operation to set the DNS for the Cloud Storage Gateway.
     * - If you add AD server information and information for another AD server already exists, the new information overwrites the existing information.
     * - To purge the AD server information, set the IsEnabled parameter to false.
     *
     * @param request - SetGatewayADInfoRequest
     *
     * @returns SetGatewayADInfoResponse
     *
     * @param SetGatewayADInfoRequest $request
     *
     * @return SetGatewayADInfoResponse
     */
    public function setGatewayADInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setGatewayADInfoWithOptions($request, $runtime);
    }

    /**
     * Adds DNS server information to a file gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * - If the Cloud Storage Gateway has existing DNS server information, it is overwritten by the information that you specify.
     * - Ensure that the DNS server information that you specify is valid.
     *
     * @param request - SetGatewayDNSRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetGatewayDNSResponse
     *
     * @param SetGatewayDNSRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return SetGatewayDNSResponse
     */
    public function setGatewayDNSWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dnsServer) {
            @$query['DnsServer'] = $request->dnsServer;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetGatewayDNS',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetGatewayDNSResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds DNS server information to a file gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * - If the Cloud Storage Gateway has existing DNS server information, it is overwritten by the information that you specify.
     * - Ensure that the DNS server information that you specify is valid.
     *
     * @param request - SetGatewayDNSRequest
     *
     * @returns SetGatewayDNSResponse
     *
     * @param SetGatewayDNSRequest $request
     *
     * @return SetGatewayDNSResponse
     */
    public function setGatewayDNS($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setGatewayDNSWithOptions($request, $runtime);
    }

    /**
     * Configures the SMB security level.
     *
     * @param request - SetGatewaySMBSecurityStrategyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetGatewaySMBSecurityStrategyResponse
     *
     * @param SetGatewaySMBSecurityStrategyRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return SetGatewaySMBSecurityStrategyResponse
     */
    public function setGatewaySMBSecurityStrategyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityStrategy) {
            @$query['SecurityStrategy'] = $request->securityStrategy;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->smbEncryptStrategy) {
            @$query['SmbEncryptStrategy'] = $request->smbEncryptStrategy;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetGatewaySMBSecurityStrategy',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetGatewaySMBSecurityStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the SMB security level.
     *
     * @param request - SetGatewaySMBSecurityStrategyRequest
     *
     * @returns SetGatewaySMBSecurityStrategyResponse
     *
     * @param SetGatewaySMBSecurityStrategyRequest $request
     *
     * @return SetGatewaySMBSecurityStrategyResponse
     */
    public function setGatewaySMBSecurityStrategy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setGatewaySMBSecurityStrategyWithOptions($request, $runtime);
    }

    /**
     * Creates tags and attaches the tags to resources.
     *
     * @remarks
     * If you have a large number of instances, you can create multiple tags and add these tags to the instances. Then, you can query instances by tag.
     * *   A tag consists of a key and a value. Each key must be unique in a region within an Alibaba Cloud account. Different keys can be mapped to the same value.
     * *   If you specify a tag that does not exist, the tag is automatically created and added to the specified gateway.
     * *   If the key of the tag that you want to add to a gateway is the same as the key of an existing tag that is added to the gateway, the tag that you want to add overwrites the existing tag.
     * *   You can attach up to 20 tags to each gateway.
     * *   You can attach tags to up to 50 gateways in an API request.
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

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2018-05-11',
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
     * Creates tags and attaches the tags to resources.
     *
     * @remarks
     * If you have a large number of instances, you can create multiple tags and add these tags to the instances. Then, you can query instances by tag.
     * *   A tag consists of a key and a value. Each key must be unique in a region within an Alibaba Cloud account. Different keys can be mapped to the same value.
     * *   If you specify a tag that does not exist, the tag is automatically created and added to the specified gateway.
     * *   If the key of the tag that you want to add to a gateway is the same as the key of an existing tag that is added to the gateway, the tag that you want to add overwrites the existing tag.
     * *   You can attach up to 20 tags to each gateway.
     * *   You can attach tags to up to 50 gateways in an API request.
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
     * Actively triggers a file gateway to perform a reverse synchronization on the specified path.
     *
     * @param request - TriggerGatewayRemoteSyncRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TriggerGatewayRemoteSyncResponse
     *
     * @param TriggerGatewayRemoteSyncRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return TriggerGatewayRemoteSyncResponse
     */
    public function triggerGatewayRemoteSyncWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->path) {
            @$query['Path'] = $request->path;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TriggerGatewayRemoteSync',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TriggerGatewayRemoteSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Actively triggers a file gateway to perform a reverse synchronization on the specified path.
     *
     * @param request - TriggerGatewayRemoteSyncRequest
     *
     * @returns TriggerGatewayRemoteSyncResponse
     *
     * @param TriggerGatewayRemoteSyncRequest $request
     *
     * @return TriggerGatewayRemoteSyncResponse
     */
    public function triggerGatewayRemoteSync($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->triggerGatewayRemoteSyncWithOptions($request, $runtime);
    }

    /**
     * Detaches tags from a specified gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - You can detach a maximum of 20 tags at a time.
     * - After a tag is detached from an instance, the tag is automatically deleted if it is not attached to any other instances.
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

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2018-05-11',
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
     * Detaches tags from a specified gateway.
     *
     * @remarks
     * When you call this operation, note the following:
     * - You can detach a maximum of 20 tags at a time.
     * - After a tag is detached from an instance, the tag is automatically deleted if it is not attached to any other instances.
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

    /**
     * Updates the configuration of a block volume on an iSCSI gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * - You have created and deployed an iSCSI gateway and configured a block volume.
     * - This operation updates all exposed parameters of the block volume. If you do not want to update a specific parameter, you must specify its initial value in the request. Otherwise, the parameter is reset to its default value.
     *
     * @param request - UpdateGatewayBlockVolumeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGatewayBlockVolumeResponse
     *
     * @param UpdateGatewayBlockVolumeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateGatewayBlockVolumeResponse
     */
    public function updateGatewayBlockVolumeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chapEnabled) {
            @$query['ChapEnabled'] = $request->chapEnabled;
        }

        if (null !== $request->chapInPassword) {
            @$query['ChapInPassword'] = $request->chapInPassword;
        }

        if (null !== $request->chapInUser) {
            @$query['ChapInUser'] = $request->chapInUser;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->size) {
            @$query['Size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateGatewayBlockVolume',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateGatewayBlockVolumeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a block volume on an iSCSI gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * - You have created and deployed an iSCSI gateway and configured a block volume.
     * - This operation updates all exposed parameters of the block volume. If you do not want to update a specific parameter, you must specify its initial value in the request. Otherwise, the parameter is reset to its default value.
     *
     * @param request - UpdateGatewayBlockVolumeRequest
     *
     * @returns UpdateGatewayBlockVolumeResponse
     *
     * @param UpdateGatewayBlockVolumeRequest $request
     *
     * @return UpdateGatewayBlockVolumeResponse
     */
    public function updateGatewayBlockVolume($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateGatewayBlockVolumeWithOptions($request, $runtime);
    }

    /**
     * This operation updates the configuration of a file share for a file gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * - You have created and deployed a file gateway, and configured a file share.
     * - This operation updates all exposed parameters of the specified file share. If you do not want to change the value of a specific parameter, set it to its current value. Otherwise, it is reset to its default value.
     *
     * @param request - UpdateGatewayFileShareRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGatewayFileShareResponse
     *
     * @param UpdateGatewayFileShareRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateGatewayFileShareResponse
     */
    public function updateGatewayFileShareWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessBasedEnumeration) {
            @$query['AccessBasedEnumeration'] = $request->accessBasedEnumeration;
        }

        if (null !== $request->backendLimit) {
            @$query['BackendLimit'] = $request->backendLimit;
        }

        if (null !== $request->browsable) {
            @$query['Browsable'] = $request->browsable;
        }

        if (null !== $request->bypassCacheRead) {
            @$query['BypassCacheRead'] = $request->bypassCacheRead;
        }

        if (null !== $request->cacheMode) {
            @$query['CacheMode'] = $request->cacheMode;
        }

        if (null !== $request->clientSideCmk) {
            @$query['ClientSideCmk'] = $request->clientSideCmk;
        }

        if (null !== $request->clientSideEncryption) {
            @$query['ClientSideEncryption'] = $request->clientSideEncryption;
        }

        if (null !== $request->directIO) {
            @$query['DirectIO'] = $request->directIO;
        }

        if (null !== $request->downloadLimit) {
            @$query['DownloadLimit'] = $request->downloadLimit;
        }

        if (null !== $request->fastReclaim) {
            @$query['FastReclaim'] = $request->fastReclaim;
        }

        if (null !== $request->frontendLimit) {
            @$query['FrontendLimit'] = $request->frontendLimit;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->ignoreDelete) {
            @$query['IgnoreDelete'] = $request->ignoreDelete;
        }

        if (null !== $request->inPlace) {
            @$query['InPlace'] = $request->inPlace;
        }

        if (null !== $request->indexId) {
            @$query['IndexId'] = $request->indexId;
        }

        if (null !== $request->kmsRotatePeriod) {
            @$query['KmsRotatePeriod'] = $request->kmsRotatePeriod;
        }

        if (null !== $request->lagPeriod) {
            @$query['LagPeriod'] = $request->lagPeriod;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nfsV4Optimization) {
            @$query['NfsV4Optimization'] = $request->nfsV4Optimization;
        }

        if (null !== $request->pollingInterval) {
            @$query['PollingInterval'] = $request->pollingInterval;
        }

        if (null !== $request->readOnlyClientList) {
            @$query['ReadOnlyClientList'] = $request->readOnlyClientList;
        }

        if (null !== $request->readOnlyUserList) {
            @$query['ReadOnlyUserList'] = $request->readOnlyUserList;
        }

        if (null !== $request->readWriteClientList) {
            @$query['ReadWriteClientList'] = $request->readWriteClientList;
        }

        if (null !== $request->readWriteUserList) {
            @$query['ReadWriteUserList'] = $request->readWriteUserList;
        }

        if (null !== $request->remoteSync) {
            @$query['RemoteSync'] = $request->remoteSync;
        }

        if (null !== $request->remoteSyncDownload) {
            @$query['RemoteSyncDownload'] = $request->remoteSyncDownload;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverSideAlgorithm) {
            @$query['ServerSideAlgorithm'] = $request->serverSideAlgorithm;
        }

        if (null !== $request->serverSideCmk) {
            @$query['ServerSideCmk'] = $request->serverSideCmk;
        }

        if (null !== $request->serverSideEncryption) {
            @$query['ServerSideEncryption'] = $request->serverSideEncryption;
        }

        if (null !== $request->squash) {
            @$query['Squash'] = $request->squash;
        }

        if (null !== $request->transferAcceleration) {
            @$query['TransferAcceleration'] = $request->transferAcceleration;
        }

        if (null !== $request->windowsAcl) {
            @$query['WindowsAcl'] = $request->windowsAcl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateGatewayFileShare',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateGatewayFileShareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This operation updates the configuration of a file share for a file gateway.
     *
     * @remarks
     * Before you call this operation, note the following:
     * - You have created and deployed a file gateway, and configured a file share.
     * - This operation updates all exposed parameters of the specified file share. If you do not want to change the value of a specific parameter, set it to its current value. Otherwise, it is reset to its default value.
     *
     * @param request - UpdateGatewayFileShareRequest
     *
     * @returns UpdateGatewayFileShareResponse
     *
     * @param UpdateGatewayFileShareRequest $request
     *
     * @return UpdateGatewayFileShareResponse
     */
    public function updateGatewayFileShare($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateGatewayFileShareWithOptions($request, $runtime);
    }

    /**
     * Updates a gateway.
     *
     * @remarks
     * ### [](#)Usage notes
     * When you call this operation, take note of the following items:
     * *   You can update a gateway that is only in the Running or Activated state.
     * *   During the update process, the gateway cannot respond to other requests.
     * **
     * **Warning** Updating gateways will cause temporary business interruptions. Exercise caution when performing this operation.
     *
     * @param request - UpgradeGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeGatewayResponse
     *
     * @param UpgradeGatewayRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpgradeGatewayResponse
     */
    public function upgradeGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpgradeGateway',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpgradeGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a gateway.
     *
     * @remarks
     * ### [](#)Usage notes
     * When you call this operation, take note of the following items:
     * *   You can update a gateway that is only in the Running or Activated state.
     * *   During the update process, the gateway cannot respond to other requests.
     * **
     * **Warning** Updating gateways will cause temporary business interruptions. Exercise caution when performing this operation.
     *
     * @param request - UpgradeGatewayRequest
     *
     * @returns UpgradeGatewayResponse
     *
     * @param UpgradeGatewayRequest $request
     *
     * @return UpgradeGatewayResponse
     */
    public function upgradeGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upgradeGatewayWithOptions($request, $runtime);
    }

    /**
     * Uploads gateway support information.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - You can call this operation only when the gateway is in the Running or Activated state.
     *
     * @param request - UploadGatewayLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadGatewayLogResponse
     *
     * @param UploadGatewayLogRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return UploadGatewayLogResponse
     */
    public function uploadGatewayLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadGatewayLog',
            'version' => '2018-05-11',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadGatewayLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads gateway support information.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - You can call this operation only when the gateway is in the Running or Activated state.
     *
     * @param request - UploadGatewayLogRequest
     *
     * @returns UploadGatewayLogResponse
     *
     * @param UploadGatewayLogRequest $request
     *
     * @return UploadGatewayLogResponse
     */
    public function uploadGatewayLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadGatewayLogWithOptions($request, $runtime);
    }
}
