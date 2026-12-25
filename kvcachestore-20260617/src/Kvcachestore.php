<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Kvcachestore\V20260617;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\AddPoolEndpointServiceWhitelistUidsRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\AddPoolEndpointServiceWhitelistUidsResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\AttachKVCacheStoreRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\AttachKVCacheStoreResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\CreateEndpointRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\CreateEndpointResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\CreateKVCacheStoreRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\CreateKVCacheStoreResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\CreatePoolRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\CreatePoolResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DeleteEndpointRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DeleteEndpointResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DeleteKVCacheStoreRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DeleteKVCacheStoreResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DeletePoolRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DeletePoolResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DescribeZonesRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DescribeZonesResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DetachKVCacheStoreRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\DetachKVCacheStoreResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetKVCacheStoreRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetKVCacheStoreResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetObservabilityConfigRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetObservabilityConfigResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetPoolRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetPoolResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoreAttachInfoRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoreAttachInfoResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoreAvailableHpnZonesRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoreAvailableHpnZonesResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoreAvailableVscsRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoreAvailableVscsResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoresRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListKVCacheStoresResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListPoolsRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\ListPoolsResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\UpdateKVCacheStoreRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\UpdateKVCacheStoreResponse;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\UpdatePoolRequest;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\UpdatePoolResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Kvcachestore extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Kvcachestore';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('kvcachestore', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds user accounts to the endpoint whitelist of a pool.
     *
     * @param request - AddPoolEndpointServiceWhitelistUidsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddPoolEndpointServiceWhitelistUidsResponse
     *
     * @param AddPoolEndpointServiceWhitelistUidsRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return AddPoolEndpointServiceWhitelistUidsResponse
     */
    public function addPoolEndpointServiceWhitelistUidsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endpointServiceWhitelistUids) {
            @$query['EndpointServiceWhitelistUids'] = $request->endpointServiceWhitelistUids;
        }

        if (null !== $request->poolId) {
            @$query['PoolId'] = $request->poolId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddPoolEndpointServiceWhitelistUids',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddPoolEndpointServiceWhitelistUidsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds user accounts to the endpoint whitelist of a pool.
     *
     * @param request - AddPoolEndpointServiceWhitelistUidsRequest
     *
     * @returns AddPoolEndpointServiceWhitelistUidsResponse
     *
     * @param AddPoolEndpointServiceWhitelistUidsRequest $request
     *
     * @return AddPoolEndpointServiceWhitelistUidsResponse
     */
    public function addPoolEndpointServiceWhitelistUids($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addPoolEndpointServiceWhitelistUidsWithOptions($request, $runtime);
    }

    /**
     * Mounts multiple KVCache instances to the virtualization side in batches.
     *
     * @remarks
     * This operation is asynchronous. A return value of Attaching indicates that the request is accepted. Call ListKVCacheStoreAttachInfo to query the mount records. When the record status changes to Attached, the mounting is complete.
     * * The KVCacheStore must be in the Available or InUse state before it can be mounted.
     *
     * @param request - AttachKVCacheStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachKVCacheStoreResponse
     *
     * @param AttachKVCacheStoreRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return AttachKVCacheStoreResponse
     */
    public function attachKVCacheStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->arns) {
            @$query['Arns'] = $request->arns;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachKVCacheStore',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachKVCacheStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Mounts multiple KVCache instances to the virtualization side in batches.
     *
     * @remarks
     * This operation is asynchronous. A return value of Attaching indicates that the request is accepted. Call ListKVCacheStoreAttachInfo to query the mount records. When the record status changes to Attached, the mounting is complete.
     * * The KVCacheStore must be in the Available or InUse state before it can be mounted.
     *
     * @param request - AttachKVCacheStoreRequest
     *
     * @returns AttachKVCacheStoreResponse
     *
     * @param AttachKVCacheStoreRequest $request
     *
     * @return AttachKVCacheStoreResponse
     */
    public function attachKVCacheStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachKVCacheStoreWithOptions($request, $runtime);
    }

    /**
     * Creates a G3 pool access point.
     *
     * @param request - CreateEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEndpointResponse
     *
     * @param CreateEndpointRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateEndpointResponse
     */
    public function createEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->arns) {
            @$query['Arns'] = $request->arns;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->poolId) {
            @$query['PoolId'] = $request->poolId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityGroupIds) {
            @$query['SecurityGroupIds'] = $request->securityGroupIds;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateEndpoint',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a G3 pool access point.
     *
     * @param request - CreateEndpointRequest
     *
     * @returns CreateEndpointResponse
     *
     * @param CreateEndpointRequest $request
     *
     * @return CreateEndpointResponse
     */
    public function createEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEndpointWithOptions($request, $runtime);
    }

    /**
     * Creates a KVCacheInstance.
     *
     * @remarks
     * This operation is asynchronous. After a successful response is returned, the KVCacheStore enters the Creating state. You can call the GetKVCacheStore or ListKVCacheStores operation to query the status of the KVCacheStore. The KVCacheStore becomes available after its status changes to Available.
     * * Use ClientToken to ensure request idempotence in case of network exceptions. If you make repeated calls with the same ClientToken and request parameters, the same KVCacheStore ID and order ID are returned. If the request parameters change, an IdempotentParameterMismatch error is returned.
     * * Creating a KVCacheStore synchronously generates an order. The operation returns an OrderId. You can view the order in the Expenses and Costs console. For more information, see View and manage orders.
     *
     * @param request - CreateKVCacheStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateKVCacheStoreResponse
     *
     * @param CreateKVCacheStoreRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateKVCacheStoreResponse
     */
    public function createKVCacheStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->capacity) {
            @$query['Capacity'] = $request->capacity;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->hpnZone) {
            @$query['HpnZone'] = $request->hpnZone;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateKVCacheStore',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateKVCacheStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a KVCacheInstance.
     *
     * @remarks
     * This operation is asynchronous. After a successful response is returned, the KVCacheStore enters the Creating state. You can call the GetKVCacheStore or ListKVCacheStores operation to query the status of the KVCacheStore. The KVCacheStore becomes available after its status changes to Available.
     * * Use ClientToken to ensure request idempotence in case of network exceptions. If you make repeated calls with the same ClientToken and request parameters, the same KVCacheStore ID and order ID are returned. If the request parameters change, an IdempotentParameterMismatch error is returned.
     * * Creating a KVCacheStore synchronously generates an order. The operation returns an OrderId. You can view the order in the Expenses and Costs console. For more information, see View and manage orders.
     *
     * @param request - CreateKVCacheStoreRequest
     *
     * @returns CreateKVCacheStoreResponse
     *
     * @param CreateKVCacheStoreRequest $request
     *
     * @return CreateKVCacheStoreResponse
     */
    public function createKVCacheStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createKVCacheStoreWithOptions($request, $runtime);
    }

    /**
     * Creates a G3 distributed cache pool.
     *
     * @param request - CreatePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePoolResponse
     *
     * @param CreatePoolRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return CreatePoolResponse
     */
    public function createPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->endpointServiceWhitelistUids) {
            @$query['EndpointServiceWhitelistUids'] = $request->endpointServiceWhitelistUids;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePool',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a G3 distributed cache pool.
     *
     * @param request - CreatePoolRequest
     *
     * @returns CreatePoolResponse
     *
     * @param CreatePoolRequest $request
     *
     * @return CreatePoolResponse
     */
    public function createPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPoolWithOptions($request, $runtime);
    }

    /**
     * Deletes a G3 pool endpoint.
     *
     * @param request - DeleteEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEndpointResponse
     *
     * @param DeleteEndpointRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteEndpointResponse
     */
    public function deleteEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->poolId) {
            @$query['PoolId'] = $request->poolId;
        }

        if (null !== $request->privatelinkEndpointId) {
            @$query['PrivatelinkEndpointId'] = $request->privatelinkEndpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEndpoint',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a G3 pool endpoint.
     *
     * @param request - DeleteEndpointRequest
     *
     * @returns DeleteEndpointResponse
     *
     * @param DeleteEndpointRequest $request
     *
     * @return DeleteEndpointResponse
     */
    public function deleteEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEndpointWithOptions($request, $runtime);
    }

    /**
     * Deletes a KVCacheInstance instance.
     *
     * @remarks
     * The delete operation is irreversible. Data in the KVCacheStore will be cleared and cannot be recovered. Proceed with caution.
     * * Billing stops after the deletion process starts.
     * * The KVCacheStore to be deleted cannot be in the Creating state.
     * * The KVCacheStore to be deleted cannot have mount records in the Attaching or Attached state.
     *
     * @param request - DeleteKVCacheStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteKVCacheStoreResponse
     *
     * @param DeleteKVCacheStoreRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteKVCacheStoreResponse
     */
    public function deleteKVCacheStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kvcsId) {
            @$query['KvcsId'] = $request->kvcsId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteKVCacheStore',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteKVCacheStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a KVCacheInstance instance.
     *
     * @remarks
     * The delete operation is irreversible. Data in the KVCacheStore will be cleared and cannot be recovered. Proceed with caution.
     * * Billing stops after the deletion process starts.
     * * The KVCacheStore to be deleted cannot be in the Creating state.
     * * The KVCacheStore to be deleted cannot have mount records in the Attaching or Attached state.
     *
     * @param request - DeleteKVCacheStoreRequest
     *
     * @returns DeleteKVCacheStoreResponse
     *
     * @param DeleteKVCacheStoreRequest $request
     *
     * @return DeleteKVCacheStoreResponse
     */
    public function deleteKVCacheStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteKVCacheStoreWithOptions($request, $runtime);
    }

    /**
     * Delete G3 Pool.
     *
     * @param request - DeletePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePoolResponse
     *
     * @param DeletePoolRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeletePoolResponse
     */
    public function deletePoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->poolId) {
            @$query['PoolId'] = $request->poolId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePool',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete G3 Pool.
     *
     * @param request - DeletePoolRequest
     *
     * @returns DeletePoolResponse
     *
     * @param DeletePoolRequest $request
     *
     * @return DeletePoolResponse
     */
    public function deletePool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePoolWithOptions($request, $runtime);
    }

    /**
     * Queries the regions where KVCacheStore is enabled.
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
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2026-06-17',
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
     * Queries the regions where KVCacheStore is enabled.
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
     * Queries the available zones for KVCacheStore in a specified region.
     *
     * @param request - DescribeZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeZonesResponse
     *
     * @param DescribeZonesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeZonesResponse
     */
    public function describeZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeZones',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the available zones for KVCacheStore in a specified region.
     *
     * @param request - DescribeZonesRequest
     *
     * @returns DescribeZonesResponse
     *
     * @param DescribeZonesRequest $request
     *
     * @return DescribeZonesResponse
     */
    public function describeZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeZonesWithOptions($request, $runtime);
    }

    /**
     * Detaches multiple KVCache instances from the virtualization side.
     *
     * @remarks
     * This operation is asynchronous. A return value of Detaching indicates that the request is accepted. Call ListKVCacheStoreAttachInfo to query the mount records. If no record is found for the specified KvcsId and VscId, the detach operation is complete.
     *
     * @param request - DetachKVCacheStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachKVCacheStoreResponse
     *
     * @param DetachKVCacheStoreRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DetachKVCacheStoreResponse
     */
    public function detachKVCacheStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachKVCacheStore',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachKVCacheStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Detaches multiple KVCache instances from the virtualization side.
     *
     * @remarks
     * This operation is asynchronous. A return value of Detaching indicates that the request is accepted. Call ListKVCacheStoreAttachInfo to query the mount records. If no record is found for the specified KvcsId and VscId, the detach operation is complete.
     *
     * @param request - DetachKVCacheStoreRequest
     *
     * @returns DetachKVCacheStoreResponse
     *
     * @param DetachKVCacheStoreRequest $request
     *
     * @return DetachKVCacheStoreResponse
     */
    public function detachKVCacheStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachKVCacheStoreWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a KvCacheStore instance.
     *
     * @param request - GetKVCacheStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetKVCacheStoreResponse
     *
     * @param GetKVCacheStoreRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetKVCacheStoreResponse
     */
    public function getKVCacheStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kvcsId) {
            @$query['KvcsId'] = $request->kvcsId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetKVCacheStore',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetKVCacheStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a KvCacheStore instance.
     *
     * @param request - GetKVCacheStoreRequest
     *
     * @returns GetKVCacheStoreResponse
     *
     * @param GetKVCacheStoreRequest $request
     *
     * @return GetKVCacheStoreResponse
     */
    public function getKVCacheStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getKVCacheStoreWithOptions($request, $runtime);
    }

    /**
     * 查询用户的可观测配置.
     *
     * @param request - GetObservabilityConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetObservabilityConfigResponse
     *
     * @param GetObservabilityConfigRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetObservabilityConfigResponse
     */
    public function getObservabilityConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetObservabilityConfig',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetObservabilityConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询用户的可观测配置.
     *
     * @param request - GetObservabilityConfigRequest
     *
     * @returns GetObservabilityConfigResponse
     *
     * @param GetObservabilityConfigRequest $request
     *
     * @return GetObservabilityConfigResponse
     */
    public function getObservabilityConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getObservabilityConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a G3 pool.
     *
     * @param request - GetPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPoolResponse
     *
     * @param GetPoolRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return GetPoolResponse
     */
    public function getPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->poolId) {
            @$query['PoolId'] = $request->poolId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPool',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a G3 pool.
     *
     * @param request - GetPoolRequest
     *
     * @returns GetPoolResponse
     *
     * @param GetPoolRequest $request
     *
     * @return GetPoolResponse
     */
    public function getPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPoolWithOptions($request, $runtime);
    }

    /**
     * Queries the mount information of KVCache instances in batches.
     *
     * @remarks
     * This operation has no status restrictions on KVCacheStore. If the KVCacheStore is in the Creating state, an empty list is returned.
     * * A KVCacheStore can be mounted to multiple VSCs. Multiple mount records may be returned for each KVCacheStore.
     * * This operation supports batch queries. You can query up to 100 KVCacheStores in a single call.
     * * This operation supports page number-based pagination (PageNumber and PageSize) and cursor-based pagination (NextToken and MaxResults). If both sets of pagination parameters are provided, cursor-based pagination takes precedence.
     *
     * @param request - ListKVCacheStoreAttachInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKVCacheStoreAttachInfoResponse
     *
     * @param ListKVCacheStoreAttachInfoRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListKVCacheStoreAttachInfoResponse
     */
    public function listKVCacheStoreAttachInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->kvcsIds) {
            @$query['KvcsIds'] = $request->kvcsIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vscId) {
            @$query['VscId'] = $request->vscId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKVCacheStoreAttachInfo',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKVCacheStoreAttachInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the mount information of KVCache instances in batches.
     *
     * @remarks
     * This operation has no status restrictions on KVCacheStore. If the KVCacheStore is in the Creating state, an empty list is returned.
     * * A KVCacheStore can be mounted to multiple VSCs. Multiple mount records may be returned for each KVCacheStore.
     * * This operation supports batch queries. You can query up to 100 KVCacheStores in a single call.
     * * This operation supports page number-based pagination (PageNumber and PageSize) and cursor-based pagination (NextToken and MaxResults). If both sets of pagination parameters are provided, cursor-based pagination takes precedence.
     *
     * @param request - ListKVCacheStoreAttachInfoRequest
     *
     * @returns ListKVCacheStoreAttachInfoResponse
     *
     * @param ListKVCacheStoreAttachInfoRequest $request
     *
     * @return ListKVCacheStoreAttachInfoResponse
     */
    public function listKVCacheStoreAttachInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKVCacheStoreAttachInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the list of available HpnZones for a specified KVCacheStore instance.
     *
     * @remarks
     * This operation queries available HpnZones for a KVCacheStore instance. Use this operation to query optional HPN cluster IDs before you scale out or migrate a KVCacheStore instance.
     *
     * @param request - ListKVCacheStoreAvailableHpnZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKVCacheStoreAvailableHpnZonesResponse
     *
     * @param ListKVCacheStoreAvailableHpnZonesRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return ListKVCacheStoreAvailableHpnZonesResponse
     */
    public function listKVCacheStoreAvailableHpnZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kvcsIds) {
            @$query['KvcsIds'] = $request->kvcsIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKVCacheStoreAvailableHpnZones',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKVCacheStoreAvailableHpnZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of available HpnZones for a specified KVCacheStore instance.
     *
     * @remarks
     * This operation queries available HpnZones for a KVCacheStore instance. Use this operation to query optional HPN cluster IDs before you scale out or migrate a KVCacheStore instance.
     *
     * @param request - ListKVCacheStoreAvailableHpnZonesRequest
     *
     * @returns ListKVCacheStoreAvailableHpnZonesResponse
     *
     * @param ListKVCacheStoreAvailableHpnZonesRequest $request
     *
     * @return ListKVCacheStoreAvailableHpnZonesResponse
     */
    public function listKVCacheStoreAvailableHpnZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKVCacheStoreAvailableHpnZonesWithOptions($request, $runtime);
    }

    /**
     * Queries the available VSC resources associated with a specified KVCacheStore instance.
     *
     * @param request - ListKVCacheStoreAvailableVscsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKVCacheStoreAvailableVscsResponse
     *
     * @param ListKVCacheStoreAvailableVscsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListKVCacheStoreAvailableVscsResponse
     */
    public function listKVCacheStoreAvailableVscsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->arns) {
            @$query['Arns'] = $request->arns;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->kvcsId) {
            @$query['KvcsId'] = $request->kvcsId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKVCacheStoreAvailableVscs',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKVCacheStoreAvailableVscsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the available VSC resources associated with a specified KVCacheStore instance.
     *
     * @param request - ListKVCacheStoreAvailableVscsRequest
     *
     * @returns ListKVCacheStoreAvailableVscsResponse
     *
     * @param ListKVCacheStoreAvailableVscsRequest $request
     *
     * @return ListKVCacheStoreAvailableVscsResponse
     */
    public function listKVCacheStoreAvailableVscs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKVCacheStoreAvailableVscsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of KVCache instances.
     *
     * @remarks
     * Supports two pagination methods: page number pagination (PageNumber + PageSize) and cursor pagination (NextToken + MaxResults). If both are provided, page number pagination takes precedence.
     *
     * @param request - ListKVCacheStoresRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKVCacheStoresResponse
     *
     * @param ListKVCacheStoresRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListKVCacheStoresResponse
     */
    public function listKVCacheStoresWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kvcsIds) {
            @$query['KvcsIds'] = $request->kvcsIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKVCacheStores',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKVCacheStoresResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of KVCache instances.
     *
     * @remarks
     * Supports two pagination methods: page number pagination (PageNumber + PageSize) and cursor pagination (NextToken + MaxResults). If both are provided, page number pagination takes precedence.
     *
     * @param request - ListKVCacheStoresRequest
     *
     * @returns ListKVCacheStoresResponse
     *
     * @param ListKVCacheStoresRequest $request
     *
     * @return ListKVCacheStoresResponse
     */
    public function listKVCacheStores($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKVCacheStoresWithOptions($request, $runtime);
    }

    /**
     * Queries the list of G3 pools.
     *
     * @param request - ListPoolsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPoolsResponse
     *
     * @param ListPoolsRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return ListPoolsResponse
     */
    public function listPoolsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPools',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPoolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of G3 pools.
     *
     * @param request - ListPoolsRequest
     *
     * @returns ListPoolsResponse
     *
     * @param ListPoolsRequest $request
     *
     * @return ListPoolsResponse
     */
    public function listPools($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPoolsWithOptions($request, $runtime);
    }

    /**
     * Modifies the attributes of a KVCacheStore.
     *
     * @remarks
     * You can modify the Name, Description, and Capacity. The cluster ID (HpnZone) cannot be modified after creation.
     * * Modifying the Capacity triggers a specification change order, and the API returns an OrderId. Modifying only the Name or Description does not generate an order.
     *
     * @param request - UpdateKVCacheStoreRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateKVCacheStoreResponse
     *
     * @param UpdateKVCacheStoreRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateKVCacheStoreResponse
     */
    public function updateKVCacheStoreWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->capacity) {
            @$query['Capacity'] = $request->capacity;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->kvcsId) {
            @$query['KvcsId'] = $request->kvcsId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateKVCacheStore',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateKVCacheStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of a KVCacheStore.
     *
     * @remarks
     * You can modify the Name, Description, and Capacity. The cluster ID (HpnZone) cannot be modified after creation.
     * * Modifying the Capacity triggers a specification change order, and the API returns an OrderId. Modifying only the Name or Description does not generate an order.
     *
     * @param request - UpdateKVCacheStoreRequest
     *
     * @returns UpdateKVCacheStoreResponse
     *
     * @param UpdateKVCacheStoreRequest $request
     *
     * @return UpdateKVCacheStoreResponse
     */
    public function updateKVCacheStore($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateKVCacheStoreWithOptions($request, $runtime);
    }

    /**
     * Modifies the attributes of a G3 pool.
     *
     * @param request - UpdatePoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePoolResponse
     *
     * @param UpdatePoolRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return UpdatePoolResponse
     */
    public function updatePoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->poolId) {
            @$query['PoolId'] = $request->poolId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePool',
            'version' => '2026-06-17',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of a G3 pool.
     *
     * @param request - UpdatePoolRequest
     *
     * @returns UpdatePoolResponse
     *
     * @param UpdatePoolRequest $request
     *
     * @return UpdatePoolResponse
     */
    public function updatePool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePoolWithOptions($request, $runtime);
    }
}
