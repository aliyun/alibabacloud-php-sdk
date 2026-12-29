<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ebs\V20210730;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Ebs\V20210730\Models\AddDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\AddDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ApplyLensServiceResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\BindEnterpriseSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\BindEnterpriseSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CancelLensServiceResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ClearPairDrillRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ClearPairDrillResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ClearReplicaGroupDrillRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ClearReplicaGroupDrillResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateAppRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateAppResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDedicatedBlockStorageClusterRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDedicatedBlockStorageClusterResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiagnoseReportRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiagnoseReportResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskPoolRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskPoolResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateEnterpriseSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateEnterpriseSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateEnterpriseSnapshotPolicyShrinkRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteAppRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteAppResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteDiskPoolRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteDiskPoolResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteEnterpriseSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DeleteEnterpriseSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeAppsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeAppsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDedicatedBlockStorageClusterDisksRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDedicatedBlockStorageClusterDisksResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDedicatedBlockStorageClustersRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDedicatedBlockStorageClustersResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiagnoseReportRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiagnoseReportResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskMonitorDataRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskMonitorDataResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskReplicaGroupsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskReplicaGroupsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskReplicaPairProgressRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskReplicaPairProgressResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskReplicaPairsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeDiskReplicaPairsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeEnterpriseSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeEnterpriseSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeEventsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeEventsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeLensMonitorDisksRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeLensMonitorDisksResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeLensServiceStatusResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeMetricDataRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeMetricDataResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeMetricDataShrinkRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribePairDrillsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribePairDrillsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeReplicaGroupDrillsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeReplicaGroupDrillsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeSolutionInstanceConfigurationRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeSolutionInstanceConfigurationResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeUserTagKeysRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeUserTagKeysResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeUserTagValuesRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\DescribeUserTagValuesResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\FailoverDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\FailoverDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\FailoverDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\FailoverDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\GetDiskPoolRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\GetDiskPoolResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\GetReportRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\GetReportResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListDiskPoolsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListDiskPoolsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListReplicaEdgeSupportedRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListReplicaEdgeSupportedResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListReportsRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListReportsResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyAppRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyAppResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDedicatedBlockStorageClusterAttributeRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDedicatedBlockStorageClusterAttributeResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDiskPoolAttributeRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDiskPoolAttributeResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ModifyDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\QueryDedicatedBlockStorageClusterDiskThroughputStatusRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\QueryDedicatedBlockStorageClusterDiskThroughputStatusResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\QueryDedicatedBlockStorageClusterInventoryDataRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\QueryDedicatedBlockStorageClusterInventoryDataResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\RemoveDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\RemoveDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ReprotectDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ReprotectDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ReprotectDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\ReprotectDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\SetDedicatedBlockStorageClusterDiskThroughputRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\SetDedicatedBlockStorageClusterDiskThroughputResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartPairDrillRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartPairDrillResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartReplicaGroupDrillRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StartReplicaGroupDrillResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StopDiskReplicaGroupRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StopDiskReplicaGroupResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StopDiskReplicaPairRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\StopDiskReplicaPairResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UnbindEnterpriseSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UnbindEnterpriseSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateDiskPoolRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateDiskPoolResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateEnterpriseSnapshotPolicyRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateEnterpriseSnapshotPolicyResponse;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateEnterpriseSnapshotPolicyShrinkRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateSolutionInstanceAttributeRequest;
use AlibabaCloud\SDK\Ebs\V20210730\Models\UpdateSolutionInstanceAttributeResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Ebs extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'ebs';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ebs', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds a replication pair to a consistency replication group. You can specify parameters such as ReplicaGroupId, ReplicaPairId, and ClientToken to manage replication pairs in batches by using the consistency replication group.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the consistency replication group feature, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - You can add a replication pair to a consistency replication group only if the data replication direction of the replication pair is the same as that of the consistency replication group. Specifically, the production region, production zone, disaster recovery region, and disaster recovery zone must be identical.
     * - Both the replication pair to be added and the consistency replication group must be in the **Created** (`created`) or **Stopped** (`stopped`) state.
     * - A single consistency replication group supports a maximum of 17 replication pairs.
     * - After a replication pair is added to a consistency replication group, the original recovery point objective (RPO) of the replication pair becomes invalid, and the replication pair operates based on the RPO of the consistency replication group.
     *
     * @param request - AddDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDiskReplicaPairResponse
     *
     * @param AddDiskReplicaPairRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return AddDiskReplicaPairResponse
     */
    public function addDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a replication pair to a consistency replication group. You can specify parameters such as ReplicaGroupId, ReplicaPairId, and ClientToken to manage replication pairs in batches by using the consistency replication group.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the consistency replication group feature, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - You can add a replication pair to a consistency replication group only if the data replication direction of the replication pair is the same as that of the consistency replication group. Specifically, the production region, production zone, disaster recovery region, and disaster recovery zone must be identical.
     * - Both the replication pair to be added and the consistency replication group must be in the **Created** (`created`) or **Stopped** (`stopped`) state.
     * - A single consistency replication group supports a maximum of 17 replication pairs.
     * - After a replication pair is added to a consistency replication group, the original recovery point objective (RPO) of the replication pair becomes invalid, and the replication pair operates based on the RPO of the consistency replication group.
     *
     * @param request - AddDiskReplicaPairRequest
     *
     * @returns AddDiskReplicaPairResponse
     *
     * @param AddDiskReplicaPairRequest $request
     *
     * @return AddDiskReplicaPairResponse
     */
    public function addDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Activates EBS Lens (CloudLens for EBS).
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyLensServiceResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ApplyLensServiceResponse
     */
    public function applyLensServiceWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ApplyLensService',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyLensServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates EBS Lens (CloudLens for EBS).
     *
     * @returns ApplyLensServiceResponse
     *
     * @return ApplyLensServiceResponse
     */
    public function applyLensService()
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyLensServiceWithOptions($runtime);
    }

    /**
     * Binds cloud disks to an enterprise snapshot policy.
     *
     * @param request - BindEnterpriseSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindEnterpriseSnapshotPolicyResponse
     *
     * @param BindEnterpriseSnapshotPolicyRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return BindEnterpriseSnapshotPolicyResponse
     */
    public function bindEnterpriseSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diskTargets) {
            @$query['DiskTargets'] = $request->diskTargets;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindEnterpriseSnapshotPolicy',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindEnterpriseSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds cloud disks to an enterprise snapshot policy.
     *
     * @param request - BindEnterpriseSnapshotPolicyRequest
     *
     * @returns BindEnterpriseSnapshotPolicyResponse
     *
     * @param BindEnterpriseSnapshotPolicyRequest $request
     *
     * @return BindEnterpriseSnapshotPolicyResponse
     */
    public function bindEnterpriseSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindEnterpriseSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Cancels EBS Lens.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelLensServiceResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return CancelLensServiceResponse
     */
    public function cancelLensServiceWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'CancelLensService',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelLensServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels EBS Lens.
     *
     * @returns CancelLensServiceResponse
     *
     * @return CancelLensServiceResponse
     */
    public function cancelLensService()
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelLensServiceWithOptions($runtime);
    }

    /**
     * Modifies the resource group of an EBS resource.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->newResourceGroupId) {
            @$query['NewResourceGroupId'] = $request->newResourceGroupId;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2021-07-30',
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
     * Modifies the resource group of an EBS resource.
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
     * Cleans up disaster recovery drills previously started on the secondary disk of a replication pair and attempts to delete the automatically created drill cloud disks.
     *
     * @remarks
     * ## Operation description
     * This operation cleans up disaster recovery drills started on the secondary disk of a replication pair and attempts to delete the automatically created drill cloud disks.
     * Before you call this operation, prepare an asynchronous replication pair with replication started:
     * 1. Create a primary disk and a secondary disk. Asynchronous replication currently supports only ESSD cloud disks. You can call the CreateDisk operation of ECS to create cloud disks. The secondary disk must reside in a different region from the primary disk.
     * 2. Call CreateDiskReplicaPair to create an asynchronous replication relationship by specifying the primary disk, the secondary disk, and their regions and active zones.
     * 3. Call StartDiskReplicaPair to start asynchronous replication.
     * 4. Call StartPairDrill to start a disaster recovery drill on the secondary disk and obtain the drill ID (DrillId) from the response.
     * After you call this operation, you can call DescribePairDrills to query the drill status.
     *
     * @param request - ClearPairDrillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ClearPairDrillResponse
     *
     * @param ClearPairDrillRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ClearPairDrillResponse
     */
    public function clearPairDrillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->drillId) {
            @$query['DrillId'] = $request->drillId;
        }

        if (null !== $request->pairId) {
            @$query['PairId'] = $request->pairId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ClearPairDrill',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ClearPairDrillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cleans up disaster recovery drills previously started on the secondary disk of a replication pair and attempts to delete the automatically created drill cloud disks.
     *
     * @remarks
     * ## Operation description
     * This operation cleans up disaster recovery drills started on the secondary disk of a replication pair and attempts to delete the automatically created drill cloud disks.
     * Before you call this operation, prepare an asynchronous replication pair with replication started:
     * 1. Create a primary disk and a secondary disk. Asynchronous replication currently supports only ESSD cloud disks. You can call the CreateDisk operation of ECS to create cloud disks. The secondary disk must reside in a different region from the primary disk.
     * 2. Call CreateDiskReplicaPair to create an asynchronous replication relationship by specifying the primary disk, the secondary disk, and their regions and active zones.
     * 3. Call StartDiskReplicaPair to start asynchronous replication.
     * 4. Call StartPairDrill to start a disaster recovery drill on the secondary disk and obtain the drill ID (DrillId) from the response.
     * After you call this operation, you can call DescribePairDrills to query the drill status.
     *
     * @param request - ClearPairDrillRequest
     *
     * @returns ClearPairDrillResponse
     *
     * @param ClearPairDrillRequest $request
     *
     * @return ClearPairDrillResponse
     */
    public function clearPairDrill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->clearPairDrillWithOptions($request, $runtime);
    }

    /**
     * Cleans up disaster recovery drills previously started for the secondary cloud disks of a replication group and attempts to delete the drill cloud disks resulting from automatic creation.
     *
     * @remarks
     * ## Operation description
     * This operation cleans up disaster recovery drills started for the secondary cloud disks of a consistent replication group and attempts to delete the cloud disks resulting from automatic creation for the drills.
     * Before invoking this operation, prepare a consistent replication group with replication started:
     * 1. Create a primary cloud disk and a secondary cloud disk. Asynchronous replication currently supports only ESSD cloud disks. You can invoke the CreateDisk operation of ECS to create cloud disks. The secondary cloud disk must reside in a different region from the primary cloud disk.
     * 2. Invoke CreateDiskReplicaPair to create an asynchronous replication relationship.
     * 3. Invoke CreateDiskReplicaGroup to create a consistent replication group.
     * 4. Invoke AddDiskReplicaPair to add the asynchronous replication relationship to the consistent replication group. Both the replication pair and the consistent replication group must be in the Created or Stopped state, and the data replication direction must be the same.
     * 5. Invoke StartDiskReplicaGroup to start asynchronous replication for the replication pairs in the replication group.
     * 6. Invoke StartReplicaGroupDrill to start disaster recovery drills for the consistent replication group and obtain the drill ID (DrillId) from the response.
     * You can invoke DescribeDiskReplicaGroups to query the replication group ID and invoke DescribeReplicaGroupDrills to query the drill ID.
     *
     * @param request - ClearReplicaGroupDrillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ClearReplicaGroupDrillResponse
     *
     * @param ClearReplicaGroupDrillRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ClearReplicaGroupDrillResponse
     */
    public function clearReplicaGroupDrillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->drillId) {
            @$query['DrillId'] = $request->drillId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ClearReplicaGroupDrill',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ClearReplicaGroupDrillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cleans up disaster recovery drills previously started for the secondary cloud disks of a replication group and attempts to delete the drill cloud disks resulting from automatic creation.
     *
     * @remarks
     * ## Operation description
     * This operation cleans up disaster recovery drills started for the secondary cloud disks of a consistent replication group and attempts to delete the cloud disks resulting from automatic creation for the drills.
     * Before invoking this operation, prepare a consistent replication group with replication started:
     * 1. Create a primary cloud disk and a secondary cloud disk. Asynchronous replication currently supports only ESSD cloud disks. You can invoke the CreateDisk operation of ECS to create cloud disks. The secondary cloud disk must reside in a different region from the primary cloud disk.
     * 2. Invoke CreateDiskReplicaPair to create an asynchronous replication relationship.
     * 3. Invoke CreateDiskReplicaGroup to create a consistent replication group.
     * 4. Invoke AddDiskReplicaPair to add the asynchronous replication relationship to the consistent replication group. Both the replication pair and the consistent replication group must be in the Created or Stopped state, and the data replication direction must be the same.
     * 5. Invoke StartDiskReplicaGroup to start asynchronous replication for the replication pairs in the replication group.
     * 6. Invoke StartReplicaGroupDrill to start disaster recovery drills for the consistent replication group and obtain the drill ID (DrillId) from the response.
     * You can invoke DescribeDiskReplicaGroups to query the replication group ID and invoke DescribeReplicaGroupDrills to query the drill ID.
     *
     * @param request - ClearReplicaGroupDrillRequest
     *
     * @returns ClearReplicaGroupDrillResponse
     *
     * @param ClearReplicaGroupDrillRequest $request
     *
     * @return ClearReplicaGroupDrillResponse
     */
    public function clearReplicaGroupDrill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->clearReplicaGroupDrillWithOptions($request, $runtime);
    }

    /**
     * Creates an app.
     *
     * @param request - CreateAppRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppResponse
     *
     * @param CreateAppRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return CreateAppResponse
     */
    public function createAppWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->appTags) {
            @$query['AppTags'] = $request->appTags;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->owner) {
            @$query['Owner'] = $request->owner;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reportSendEnabled) {
            @$query['ReportSendEnabled'] = $request->reportSendEnabled;
        }

        if (null !== $request->subscribePeriod) {
            @$query['SubscribePeriod'] = $request->subscribePeriod;
        }

        if (null !== $request->subscribeStatus) {
            @$query['SubscribeStatus'] = $request->subscribeStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateApp',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an app.
     *
     * @param request - CreateAppRequest
     *
     * @returns CreateAppResponse
     *
     * @param CreateAppRequest $request
     *
     * @return CreateAppResponse
     */
    public function createApp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppWithOptions($request, $runtime);
    }

    /**
     * Creates a dedicated block storage cluster.
     *
     * @remarks
     * ## Operation description
     * - A dedicated block storage cluster is a block storage service that is physically isolated from other public cloud block storage clusters. The owner has exclusive access to all resources in the cluster.<props="china">For more information, see [What is a dedicated block storage cluster?](https://help.aliyun.com/document_detail/208883.html).
     * - Cloud disks created in a dedicated block storage cluster can only be mounted to ECS instances in the same zone. Before you create a dedicated block storage cluster, plan the region and zone to which the resources belong.
     * - Dedicated block storage clusters are divided into basic and premium types. When you create a cluster, select the appropriate cluster performance type based on your actual needs.
     * - Creating a dedicated block storage cluster incurs fees.<props="china">For more information, see [Billing](https://help.aliyun.com/document_detail/208884.html).
     *
     * @param request - CreateDedicatedBlockStorageClusterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDedicatedBlockStorageClusterResponse
     *
     * @param CreateDedicatedBlockStorageClusterRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return CreateDedicatedBlockStorageClusterResponse
     */
    public function createDedicatedBlockStorageClusterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->azone) {
            @$query['Azone'] = $request->azone;
        }

        if (null !== $request->capacity) {
            @$query['Capacity'] = $request->capacity;
        }

        if (null !== $request->dbscId) {
            @$query['DbscId'] = $request->dbscId;
        }

        if (null !== $request->dbscName) {
            @$query['DbscName'] = $request->dbscName;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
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

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDedicatedBlockStorageCluster',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDedicatedBlockStorageClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dedicated block storage cluster.
     *
     * @remarks
     * ## Operation description
     * - A dedicated block storage cluster is a block storage service that is physically isolated from other public cloud block storage clusters. The owner has exclusive access to all resources in the cluster.<props="china">For more information, see [What is a dedicated block storage cluster?](https://help.aliyun.com/document_detail/208883.html).
     * - Cloud disks created in a dedicated block storage cluster can only be mounted to ECS instances in the same zone. Before you create a dedicated block storage cluster, plan the region and zone to which the resources belong.
     * - Dedicated block storage clusters are divided into basic and premium types. When you create a cluster, select the appropriate cluster performance type based on your actual needs.
     * - Creating a dedicated block storage cluster incurs fees.<props="china">For more information, see [Billing](https://help.aliyun.com/document_detail/208884.html).
     *
     * @param request - CreateDedicatedBlockStorageClusterRequest
     *
     * @returns CreateDedicatedBlockStorageClusterResponse
     *
     * @param CreateDedicatedBlockStorageClusterRequest $request
     *
     * @return CreateDedicatedBlockStorageClusterResponse
     */
    public function createDedicatedBlockStorageCluster($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDedicatedBlockStorageClusterWithOptions($request, $runtime);
    }

    /**
     * Triggers a diagnostic task.
     *
     * @remarks
     * ## Operation description
     * This operation creates a performance diagnostics report (DiagnoseType set to Performance) for an existing cloud disk.
     * The diagnostic target is specified by ResourceType and ResourceId: set ResourceType to Disk and pass the cloud disk ID to ResourceId. You can create a cloud disk by calling the CreateDisk operation of ECS, and query the cloud disk ID by calling the DescribeDisks operation of ECS.
     * ResourceId and ResourceType must be specified at the same time. If you specify only DiagnoseType and the region ID without specifying these two parameters, the operation returns InvalidParameter.Conflict. You can query the generated diagnostic report by calling the DescribeDiagnoseReport operation.
     *
     * @param request - CreateDiagnoseReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDiagnoseReportResponse
     *
     * @param CreateDiagnoseReportRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateDiagnoseReportResponse
     */
    public function createDiagnoseReportWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diagnoseType) {
            @$query['DiagnoseType'] = $request->diagnoseType;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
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

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDiagnoseReport',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDiagnoseReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers a diagnostic task.
     *
     * @remarks
     * ## Operation description
     * This operation creates a performance diagnostics report (DiagnoseType set to Performance) for an existing cloud disk.
     * The diagnostic target is specified by ResourceType and ResourceId: set ResourceType to Disk and pass the cloud disk ID to ResourceId. You can create a cloud disk by calling the CreateDisk operation of ECS, and query the cloud disk ID by calling the DescribeDisks operation of ECS.
     * ResourceId and ResourceType must be specified at the same time. If you specify only DiagnoseType and the region ID without specifying these two parameters, the operation returns InvalidParameter.Conflict. You can query the generated diagnostic report by calling the DescribeDiagnoseReport operation.
     *
     * @param request - CreateDiagnoseReportRequest
     *
     * @returns CreateDiagnoseReportResponse
     *
     * @param CreateDiagnoseReportRequest $request
     *
     * @return CreateDiagnoseReportResponse
     */
    public function createDiagnoseReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDiagnoseReportWithOptions($request, $runtime);
    }

    /**
     * Creates a disk pool.
     *
     * @param request - CreateDiskPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDiskPoolResponse
     *
     * @param CreateDiskPoolRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateDiskPoolResponse
     */
    public function createDiskPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $body = [];
        if (null !== $request->capacityGb) {
            @$body['CapacityGb'] = $request->capacityGb;
        }

        if (null !== $request->diskPoolName) {
            @$body['DiskPoolName'] = $request->diskPoolName;
        }

        if (null !== $request->enableAutoExpand) {
            @$body['EnableAutoExpand'] = $request->enableAutoExpand;
        }

        if (null !== $request->expandTargetThreshold) {
            @$body['ExpandTargetThreshold'] = $request->expandTargetThreshold;
        }

        if (null !== $request->expandTriggerFreeThreshold) {
            @$body['ExpandTriggerFreeThreshold'] = $request->expandTriggerFreeThreshold;
        }

        if (null !== $request->paymentType) {
            @$body['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->type) {
            @$body['Type'] = $request->type;
        }

        if (null !== $request->zoneId) {
            @$body['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDiskPool',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDiskPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a disk pool.
     *
     * @param request - CreateDiskPoolRequest
     *
     * @returns CreateDiskPoolResponse
     *
     * @param CreateDiskPoolRequest $request
     *
     * @return CreateDiskPoolResponse
     */
    public function createDiskPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDiskPoolWithOptions($request, $runtime);
    }

    /**
     * Creates a consistent replication group.
     *
     * @remarks
     * ## Operation description
     * Consistent replication groups allow you to centrally manage and operate asynchronous replication across multiple cloud disks in disaster recovery scenarios for business systems. They also ensure that data on multiple cloud disks within the same replication group can be restored to the same point in time, providing instance-level or multi-instance-level disaster recovery protection.
     * When you create a consistent replication group, take note of the following items:
     * - For the regions where consistent replication groups are supported, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - Consistent replication groups support asynchronous disaster recovery across zones within the same region or across regions.
     * - You can add a replication pair to a consistent replication group only if the data replication direction of the replication pair is the same as that of the consistent replication group. This means the production region, production zone, disaster recovery region, and disaster recovery zone must be identical.
     * - After a replication pair is added to a consistent replication group, the original recovery point objective (RPO) of the replication pair becomes invalid, and replication is performed based on the RPO of the consistent replication group.
     *
     * @param request - CreateDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDiskReplicaGroupResponse
     *
     * @param CreateDiskReplicaGroupRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDiskReplicaGroupResponse
     */
    public function createDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->destinationRegionId) {
            @$query['DestinationRegionId'] = $request->destinationRegionId;
        }

        if (null !== $request->destinationZoneId) {
            @$query['DestinationZoneId'] = $request->destinationZoneId;
        }

        if (null !== $request->enableRtc) {
            @$query['EnableRtc'] = $request->enableRtc;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->RPO) {
            @$query['RPO'] = $request->RPO;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->sourceZoneId) {
            @$query['SourceZoneId'] = $request->sourceZoneId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a consistent replication group.
     *
     * @remarks
     * ## Operation description
     * Consistent replication groups allow you to centrally manage and operate asynchronous replication across multiple cloud disks in disaster recovery scenarios for business systems. They also ensure that data on multiple cloud disks within the same replication group can be restored to the same point in time, providing instance-level or multi-instance-level disaster recovery protection.
     * When you create a consistent replication group, take note of the following items:
     * - For the regions where consistent replication groups are supported, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - Consistent replication groups support asynchronous disaster recovery across zones within the same region or across regions.
     * - You can add a replication pair to a consistent replication group only if the data replication direction of the replication pair is the same as that of the consistent replication group. This means the production region, production zone, disaster recovery region, and disaster recovery zone must be identical.
     * - After a replication pair is added to a consistent replication group, the original recovery point objective (RPO) of the replication pair becomes invalid, and replication is performed based on the RPO of the consistent replication group.
     *
     * @param request - CreateDiskReplicaGroupRequest
     *
     * @returns CreateDiskReplicaGroupResponse
     *
     * @param CreateDiskReplicaGroupRequest $request
     *
     * @return CreateDiskReplicaGroupResponse
     */
    public function createDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Creates an asynchronous replication relationship for cloud disks.
     *
     * @remarks
     * ## Operation description
     * <props="china">Asynchronous replication for cloud disks is a feature that implements cross-region data protection based on the data replication capability of block storage. This feature allows you to asynchronously replicate data from one cloud disk to another cloud disk in a different region to implement cross-region disaster recovery and backup for stored data. You can use this feature to build disaster recovery capabilities for critical workloads, protect database data, and improve business continuity. For more information about the precautions and billing of this feature, see [Asynchronous replication overview](https://help.aliyun.com/document_detail/314563.html). In addition, the asynchronous replication feature charges bandwidth fees based on the subscription billing method and also supports charging traffic fees to the payer based on the pay-as-you-go billing method.
     * <props="intl">Asynchronous replication for cloud disks is a feature that implements cross-region data protection based on the data replication capability of block storage. This feature allows you to asynchronously replicate data from one cloud disk to another cloud disk in a different region to implement cross-region disaster recovery and backup for stored data. You can use this feature to build disaster recovery capabilities for critical workloads, protect database data, and improve business continuity. In addition, the asynchronous replication feature charges bandwidth fees based on the subscription billing method.
     * Currently, the asynchronous replication feature supports only Enhanced SSDs (ESSDs), and cloud disk features are subject to certain limits.
     * Before you create an asynchronous replication relationship, take note of the following items:
     * - The source cloud disk (primary disk in the replication relationship) that requires disaster recovery is prepared, and the destination cloud disk (secondary disk in the replication relationship) is created. You can call the [CreateDisk](https://help.aliyun.com/document_detail/25513.html) operation to create a cloud disk.
     * - The region of the secondary disk must be different from that of the primary disk. For more information about the regions supported by the asynchronous replication feature, see [Asynchronous replication overview](https://help.aliyun.com/document_detail/314563.html).
     * - Calling this operation only creates an asynchronous replication relationship between the primary and secondary disks. After the relationship is created, you must call the [StartDiskReplicaPair](https://help.aliyun.com/document_detail/354205.html) operation to activate the asynchronous replication feature. This enables cross-region asynchronous replication of data from the primary disk to the secondary disk on a periodic basis.
     *
     * @param request - CreateDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDiskReplicaPairResponse
     *
     * @param CreateDiskReplicaPairRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateDiskReplicaPairResponse
     */
    public function createDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->destinationDiskId) {
            @$query['DestinationDiskId'] = $request->destinationDiskId;
        }

        if (null !== $request->destinationRegionId) {
            @$query['DestinationRegionId'] = $request->destinationRegionId;
        }

        if (null !== $request->destinationZoneId) {
            @$query['DestinationZoneId'] = $request->destinationZoneId;
        }

        if (null !== $request->diskId) {
            @$query['DiskId'] = $request->diskId;
        }

        if (null !== $request->enableRtc) {
            @$query['EnableRtc'] = $request->enableRtc;
        }

        if (null !== $request->pairName) {
            @$query['PairName'] = $request->pairName;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->periodUnit) {
            @$query['PeriodUnit'] = $request->periodUnit;
        }

        if (null !== $request->RPO) {
            @$query['RPO'] = $request->RPO;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->sourceZoneId) {
            @$query['SourceZoneId'] = $request->sourceZoneId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an asynchronous replication relationship for cloud disks.
     *
     * @remarks
     * ## Operation description
     * <props="china">Asynchronous replication for cloud disks is a feature that implements cross-region data protection based on the data replication capability of block storage. This feature allows you to asynchronously replicate data from one cloud disk to another cloud disk in a different region to implement cross-region disaster recovery and backup for stored data. You can use this feature to build disaster recovery capabilities for critical workloads, protect database data, and improve business continuity. For more information about the precautions and billing of this feature, see [Asynchronous replication overview](https://help.aliyun.com/document_detail/314563.html). In addition, the asynchronous replication feature charges bandwidth fees based on the subscription billing method and also supports charging traffic fees to the payer based on the pay-as-you-go billing method.
     * <props="intl">Asynchronous replication for cloud disks is a feature that implements cross-region data protection based on the data replication capability of block storage. This feature allows you to asynchronously replicate data from one cloud disk to another cloud disk in a different region to implement cross-region disaster recovery and backup for stored data. You can use this feature to build disaster recovery capabilities for critical workloads, protect database data, and improve business continuity. In addition, the asynchronous replication feature charges bandwidth fees based on the subscription billing method.
     * Currently, the asynchronous replication feature supports only Enhanced SSDs (ESSDs), and cloud disk features are subject to certain limits.
     * Before you create an asynchronous replication relationship, take note of the following items:
     * - The source cloud disk (primary disk in the replication relationship) that requires disaster recovery is prepared, and the destination cloud disk (secondary disk in the replication relationship) is created. You can call the [CreateDisk](https://help.aliyun.com/document_detail/25513.html) operation to create a cloud disk.
     * - The region of the secondary disk must be different from that of the primary disk. For more information about the regions supported by the asynchronous replication feature, see [Asynchronous replication overview](https://help.aliyun.com/document_detail/314563.html).
     * - Calling this operation only creates an asynchronous replication relationship between the primary and secondary disks. After the relationship is created, you must call the [StartDiskReplicaPair](https://help.aliyun.com/document_detail/354205.html) operation to activate the asynchronous replication feature. This enables cross-region asynchronous replication of data from the primary disk to the secondary disk on a periodic basis.
     *
     * @param request - CreateDiskReplicaPairRequest
     *
     * @returns CreateDiskReplicaPairResponse
     *
     * @param CreateDiskReplicaPairRequest $request
     *
     * @return CreateDiskReplicaPairResponse
     */
    public function createDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Creates an enterprise-level snapshot policy.
     *
     * @param tmpReq - CreateEnterpriseSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEnterpriseSnapshotPolicyResponse
     *
     * @param CreateEnterpriseSnapshotPolicyRequest $tmpReq
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateEnterpriseSnapshotPolicyResponse
     */
    public function createEnterpriseSnapshotPolicyWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateEnterpriseSnapshotPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->crossRegionCopyInfo) {
            $request->crossRegionCopyInfoShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->crossRegionCopyInfo, 'CrossRegionCopyInfo', 'json');
        }

        if (null !== $tmpReq->retainRule) {
            $request->retainRuleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->retainRule, 'RetainRule', 'json');
        }

        if (null !== $tmpReq->schedule) {
            $request->scheduleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->schedule, 'Schedule', 'json');
        }

        if (null !== $tmpReq->specialRetainRules) {
            $request->specialRetainRulesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->specialRetainRules, 'SpecialRetainRules', 'json');
        }

        if (null !== $tmpReq->storageRule) {
            $request->storageRuleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->storageRule, 'StorageRule', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->crossRegionCopyInfoShrink) {
            @$query['CrossRegionCopyInfo'] = $request->crossRegionCopyInfoShrink;
        }

        if (null !== $request->desc) {
            @$query['Desc'] = $request->desc;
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

        if (null !== $request->retainRuleShrink) {
            @$query['RetainRule'] = $request->retainRuleShrink;
        }

        if (null !== $request->scheduleShrink) {
            @$query['Schedule'] = $request->scheduleShrink;
        }

        if (null !== $request->specialRetainRulesShrink) {
            @$query['SpecialRetainRules'] = $request->specialRetainRulesShrink;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->storageRuleShrink) {
            @$query['StorageRule'] = $request->storageRuleShrink;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateEnterpriseSnapshotPolicy',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEnterpriseSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an enterprise-level snapshot policy.
     *
     * @param request - CreateEnterpriseSnapshotPolicyRequest
     *
     * @returns CreateEnterpriseSnapshotPolicyResponse
     *
     * @param CreateEnterpriseSnapshotPolicyRequest $request
     *
     * @return CreateEnterpriseSnapshotPolicyResponse
     */
    public function createEnterpriseSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEnterpriseSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes an application.
     *
     * @param request - DeleteAppRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppResponse
     *
     * @param DeleteAppRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return DeleteAppResponse
     */
    public function deleteAppWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->owner) {
            @$query['Owner'] = $request->owner;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteApp',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an application.
     *
     * @param request - DeleteAppRequest
     *
     * @returns DeleteAppResponse
     *
     * @param DeleteAppRequest $request
     *
     * @return DeleteAppResponse
     */
    public function deleteApp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppWithOptions($request, $runtime);
    }

    /**
     * Releases a DiskPool instance.
     *
     * @param request - DeleteDiskPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDiskPoolResponse
     *
     * @param DeleteDiskPoolRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteDiskPoolResponse
     */
    public function deleteDiskPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->diskPoolId) {
            @$body['DiskPoolId'] = $request->diskPoolId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDiskPool',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDiskPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a DiskPool instance.
     *
     * @param request - DeleteDiskPoolRequest
     *
     * @returns DeleteDiskPoolResponse
     *
     * @param DeleteDiskPoolRequest $request
     *
     * @return DeleteDiskPoolResponse
     */
    public function deleteDiskPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDiskPoolWithOptions($request, $runtime);
    }

    /**
     * Deletes a consistency replication group.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the consistency replication group feature, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - Before deleting a consistency replication group, ensure that all replication pairs are removed from the group.
     * - The consistency replication group must be in the **Created** (`created`), **Creation Failed** (`create_failed`), **Stopped** (`stopped`), **Failover Completed** (`failovered`), **Deleting** (`deleting`), **Deletion Failed** (`delete_failed`), or **Invalid** (`invalid`) state.
     *
     * @param request - DeleteDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDiskReplicaGroupResponse
     *
     * @param DeleteDiskReplicaGroupRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDiskReplicaGroupResponse
     */
    public function deleteDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a consistency replication group.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the consistency replication group feature, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - Before deleting a consistency replication group, ensure that all replication pairs are removed from the group.
     * - The consistency replication group must be in the **Created** (`created`), **Creation Failed** (`create_failed`), **Stopped** (`stopped`), **Failover Completed** (`failovered`), **Deleting** (`deleting`), **Deletion Failed** (`delete_failed`), or **Invalid** (`invalid`) state.
     *
     * @param request - DeleteDiskReplicaGroupRequest
     *
     * @returns DeleteDiskReplicaGroupResponse
     *
     * @param DeleteDiskReplicaGroupRequest $request
     *
     * @return DeleteDiskReplicaGroupResponse
     */
    public function deleteDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes an asynchronous replication relationship.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the asynchronous replication feature, see [Overview of cloud disk asynchronous replication](https://help.aliyun.com/document_detail/314563.html).
     * - You can delete an asynchronous replication relationship only when it is in the **Stopped** (`stopped`), **Invalid** (`invalid`), or **Failovered** (`failovered`) state. Deleting an asynchronous replication relationship removes only the relationship. The cloud disk resources corresponding to the primary and secondary disks are retained.
     * - You must perform the deletion operation in the region where the primary disk resides. After the asynchronous replication relationship is deleted, the restrictions on the primary and secondary disks are lifted. For example, you can perform operations such as mounting, reading, writing, and resizing on the secondary disk.
     *
     * @param request - DeleteDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDiskReplicaPairResponse
     *
     * @param DeleteDiskReplicaPairRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteDiskReplicaPairResponse
     */
    public function deleteDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an asynchronous replication relationship.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the asynchronous replication feature, see [Overview of cloud disk asynchronous replication](https://help.aliyun.com/document_detail/314563.html).
     * - You can delete an asynchronous replication relationship only when it is in the **Stopped** (`stopped`), **Invalid** (`invalid`), or **Failovered** (`failovered`) state. Deleting an asynchronous replication relationship removes only the relationship. The cloud disk resources corresponding to the primary and secondary disks are retained.
     * - You must perform the deletion operation in the region where the primary disk resides. After the asynchronous replication relationship is deleted, the restrictions on the primary and secondary disks are lifted. For example, you can perform operations such as mounting, reading, writing, and resizing on the secondary disk.
     *
     * @param request - DeleteDiskReplicaPairRequest
     *
     * @returns DeleteDiskReplicaPairResponse
     *
     * @param DeleteDiskReplicaPairRequest $request
     *
     * @return DeleteDiskReplicaPairResponse
     */
    public function deleteDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Deletes an enterprise snapshot policy.
     *
     * @param request - DeleteEnterpriseSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEnterpriseSnapshotPolicyResponse
     *
     * @param DeleteEnterpriseSnapshotPolicyRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteEnterpriseSnapshotPolicyResponse
     */
    public function deleteEnterpriseSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEnterpriseSnapshotPolicy',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEnterpriseSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an enterprise snapshot policy.
     *
     * @param request - DeleteEnterpriseSnapshotPolicyRequest
     *
     * @returns DeleteEnterpriseSnapshotPolicyResponse
     *
     * @param DeleteEnterpriseSnapshotPolicyRequest $request
     *
     * @return DeleteEnterpriseSnapshotPolicyResponse
     */
    public function deleteEnterpriseSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEnterpriseSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries application information.
     *
     * @remarks
     * ## Operation description
     * Queries the tag keys and values of the cloud disks and snapshots contained in user-defined applications. You can use filterTagKey to narrow the query scope.
     *
     * @param request - DescribeAppsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAppsResponse
     *
     * @param DescribeAppsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeAppsResponse
     */
    public function describeAppsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appIds) {
            @$query['AppIds'] = $request->appIds;
        }

        if (null !== $request->appNames) {
            @$query['AppNames'] = $request->appNames;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->owner) {
            @$query['Owner'] = $request->owner;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeApps',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAppsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries application information.
     *
     * @remarks
     * ## Operation description
     * Queries the tag keys and values of the cloud disks and snapshots contained in user-defined applications. You can use filterTagKey to narrow the query scope.
     *
     * @param request - DescribeAppsRequest
     *
     * @returns DescribeAppsResponse
     *
     * @param DescribeAppsRequest $request
     *
     * @return DescribeAppsResponse
     */
    public function describeApps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAppsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more cloud disks in a dedicated block storage cluster.
     *
     * @remarks
     * - You can use one of the following methods to view the returned data:
     *     - Method 1: Set the query token by using `NextToken`. The value is the `NextToken` parameter value returned from the previous call to DescribeDisks. Then, set the maximum number of entries per page by using `MaxResults`.
     *     - Method 2: Set the number of entries per page by using `PageSize`, and then set the page number by using `PageNumber`.
     *   You can use only one of the preceding methods. Use Method 1 when a large number of entries are returned. If `NextToken` is specified, the `PageSize` and `PageNumber` request parameters become invalid, and the `TotalCount` value in the response is invalid.
     * - A cloud disk with the multi-attach feature enabled can be attached to multiple instances. You can view all attachment information of the cloud disk based on the `Attachment` list in the response.
     * When you invoke API operations by using Cloud Assistant CLI, request parameter values of different data types must meet format requirements. For more information, see [CLI parameter formats](https://help.aliyun.com/document_detail/110340.html).
     *
     * @param request - DescribeDedicatedBlockStorageClusterDisksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDedicatedBlockStorageClusterDisksResponse
     *
     * @param DescribeDedicatedBlockStorageClusterDisksRequest $request
     * @param RuntimeOptions                                   $runtime
     *
     * @return DescribeDedicatedBlockStorageClusterDisksResponse
     */
    public function describeDedicatedBlockStorageClusterDisksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dbscId) {
            @$query['DbscId'] = $request->dbscId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDedicatedBlockStorageClusterDisks',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDedicatedBlockStorageClusterDisksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of one or more cloud disks in a dedicated block storage cluster.
     *
     * @remarks
     * - You can use one of the following methods to view the returned data:
     *     - Method 1: Set the query token by using `NextToken`. The value is the `NextToken` parameter value returned from the previous call to DescribeDisks. Then, set the maximum number of entries per page by using `MaxResults`.
     *     - Method 2: Set the number of entries per page by using `PageSize`, and then set the page number by using `PageNumber`.
     *   You can use only one of the preceding methods. Use Method 1 when a large number of entries are returned. If `NextToken` is specified, the `PageSize` and `PageNumber` request parameters become invalid, and the `TotalCount` value in the response is invalid.
     * - A cloud disk with the multi-attach feature enabled can be attached to multiple instances. You can view all attachment information of the cloud disk based on the `Attachment` list in the response.
     * When you invoke API operations by using Cloud Assistant CLI, request parameter values of different data types must meet format requirements. For more information, see [CLI parameter formats](https://help.aliyun.com/document_detail/110340.html).
     *
     * @param request - DescribeDedicatedBlockStorageClusterDisksRequest
     *
     * @returns DescribeDedicatedBlockStorageClusterDisksResponse
     *
     * @param DescribeDedicatedBlockStorageClusterDisksRequest $request
     *
     * @return DescribeDedicatedBlockStorageClusterDisksResponse
     */
    public function describeDedicatedBlockStorageClusterDisks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDedicatedBlockStorageClusterDisksWithOptions($request, $runtime);
    }

    /**
     * Queries dedicated block storage clusters.
     *
     * @remarks
     * ## Operation description
     * > The dedicated block storage cluster feature is currently supported in the China (Heyuan), Indonesia (Jakarta), and China (Shenzhen) regions.
     * - Request parameters act as filters and use the logical AND operator. If a parameter is empty, the filter does not take effect.
     * - When performing a paging query, we recommend that you use the MaxResults and NextToken parameters. Instructions: When querying the first page of a paging query, you only need to configure the Settings for MaxResults to limit the number of returned entries. The NextToken value in the response serves as the token for querying subsequent pages. When querying subsequent pages, set the NextToken parameter to the NextToken value obtained from the previous response, and configure the Settings for MaxResults to limit the number of returned entries.
     *
     * @param request - DescribeDedicatedBlockStorageClustersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDedicatedBlockStorageClustersResponse
     *
     * @param DescribeDedicatedBlockStorageClustersRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeDedicatedBlockStorageClustersResponse
     */
    public function describeDedicatedBlockStorageClustersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dedicatedBlockStorageClusterId) {
            @$query['DedicatedBlockStorageClusterId'] = $request->dedicatedBlockStorageClusterId;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $body = [];
        if (null !== $request->azoneId) {
            @$body['AzoneId'] = $request->azoneId;
        }

        if (null !== $request->category) {
            @$body['Category'] = $request->category;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeDedicatedBlockStorageClusters',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDedicatedBlockStorageClustersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries dedicated block storage clusters.
     *
     * @remarks
     * ## Operation description
     * > The dedicated block storage cluster feature is currently supported in the China (Heyuan), Indonesia (Jakarta), and China (Shenzhen) regions.
     * - Request parameters act as filters and use the logical AND operator. If a parameter is empty, the filter does not take effect.
     * - When performing a paging query, we recommend that you use the MaxResults and NextToken parameters. Instructions: When querying the first page of a paging query, you only need to configure the Settings for MaxResults to limit the number of returned entries. The NextToken value in the response serves as the token for querying subsequent pages. When querying subsequent pages, set the NextToken parameter to the NextToken value obtained from the previous response, and configure the Settings for MaxResults to limit the number of returned entries.
     *
     * @param request - DescribeDedicatedBlockStorageClustersRequest
     *
     * @returns DescribeDedicatedBlockStorageClustersResponse
     *
     * @param DescribeDedicatedBlockStorageClustersRequest $request
     *
     * @return DescribeDedicatedBlockStorageClustersResponse
     */
    public function describeDedicatedBlockStorageClusters($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDedicatedBlockStorageClustersWithOptions($request, $runtime);
    }

    /**
     * Queries diagnostic reports.
     *
     * @param request - DescribeDiagnoseReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDiagnoseReportResponse
     *
     * @param DescribeDiagnoseReportRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeDiagnoseReportResponse
     */
    public function describeDiagnoseReportWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diagnoseType) {
            @$query['DiagnoseType'] = $request->diagnoseType;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reportIds) {
            @$query['ReportIds'] = $request->reportIds;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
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
            'action' => 'DescribeDiagnoseReport',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDiagnoseReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries diagnostic reports.
     *
     * @param request - DescribeDiagnoseReportRequest
     *
     * @returns DescribeDiagnoseReportResponse
     *
     * @param DescribeDiagnoseReportRequest $request
     *
     * @return DescribeDiagnoseReportResponse
     */
    public function describeDiagnoseReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDiagnoseReportWithOptions($request, $runtime);
    }

    /**
     * Queries the second-level monitoring data of a single cloud disk.
     *
     * @remarks
     * ## Operation description
     * - A single query returns a maximum of 400 data entries. The value of `(EndTime - StartTime) / Period` cannot exceed 400.
     * - A single query can retrieve monitoring data from the last three days. The time specified by `StartTime` cannot be more than three days earlier than the current time.
     *
     * @param request - DescribeDiskMonitorDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDiskMonitorDataResponse
     *
     * @param DescribeDiskMonitorDataRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeDiskMonitorDataResponse
     */
    public function describeDiskMonitorDataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->diskId) {
            @$query['DiskId'] = $request->diskId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDiskMonitorData',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDiskMonitorDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the second-level monitoring data of a single cloud disk.
     *
     * @remarks
     * ## Operation description
     * - A single query returns a maximum of 400 data entries. The value of `(EndTime - StartTime) / Period` cannot exceed 400.
     * - A single query can retrieve monitoring data from the last three days. The time specified by `StartTime` cannot be more than three days earlier than the current time.
     *
     * @param request - DescribeDiskMonitorDataRequest
     *
     * @returns DescribeDiskMonitorDataResponse
     *
     * @param DescribeDiskMonitorDataRequest $request
     *
     * @return DescribeDiskMonitorDataResponse
     */
    public function describeDiskMonitorData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDiskMonitorDataWithOptions($request, $runtime);
    }

    /**
     * Queries information about one or more replication pair-consistent groups in a specified region.
     *
     * @remarks
     * ## Description
     * To perform a paged query, you can use the MaxResults and NextToken parameters.
     * When you query the first page, set `MaxResults` to specify the number of entries to return. The `NextToken` value in the response is the token used to query subsequent pages. To query a subsequent page, set `NextToken` to the value from the previous response and set MaxResults to specify the number of entries for the current page.
     *
     * @param request - DescribeDiskReplicaGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDiskReplicaGroupsResponse
     *
     * @param DescribeDiskReplicaGroupsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeDiskReplicaGroupsResponse
     */
    public function describeDiskReplicaGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->site) {
            @$query['Site'] = $request->site;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDiskReplicaGroups',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDiskReplicaGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about one or more replication pair-consistent groups in a specified region.
     *
     * @remarks
     * ## Description
     * To perform a paged query, you can use the MaxResults and NextToken parameters.
     * When you query the first page, set `MaxResults` to specify the number of entries to return. The `NextToken` value in the response is the token used to query subsequent pages. To query a subsequent page, set `NextToken` to the value from the previous response and set MaxResults to specify the number of entries for the current page.
     *
     * @param request - DescribeDiskReplicaGroupsRequest
     *
     * @returns DescribeDiskReplicaGroupsResponse
     *
     * @param DescribeDiskReplicaGroupsRequest $request
     *
     * @return DescribeDiskReplicaGroupsResponse
     */
    public function describeDiskReplicaGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDiskReplicaGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the replication progress of a replication pair.
     *
     * @param request - DescribeDiskReplicaPairProgressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDiskReplicaPairProgressResponse
     *
     * @param DescribeDiskReplicaPairProgressRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeDiskReplicaPairProgressResponse
     */
    public function describeDiskReplicaPairProgressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDiskReplicaPairProgress',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDiskReplicaPairProgressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the replication progress of a replication pair.
     *
     * @param request - DescribeDiskReplicaPairProgressRequest
     *
     * @returns DescribeDiskReplicaPairProgressResponse
     *
     * @param DescribeDiskReplicaPairProgressRequest $request
     *
     * @return DescribeDiskReplicaPairProgressResponse
     */
    public function describeDiskReplicaPairProgress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDiskReplicaPairProgressWithOptions($request, $runtime);
    }

    /**
     * Queries information about one or more replication pairs in a specified region.
     *
     * @remarks
     * ## Description
     * - For information about the regions that support asynchronous replication, see [Overview of asynchronous replication for disks](https://help.aliyun.com/document_detail/314563.html).
     * - If the primary or secondary disk of an asynchronous replication pair is in the specified region, the query returns information about that replication pair.
     * - To perform a paged query, use the MaxResults and NextToken parameters. For the first page, set MaxResults to limit the number of entries returned. The `NextToken` value in the response is the token for the next page. For subsequent pages, set `NextToken` to the value from the previous response and set `MaxResults` to limit the number of entries.
     *
     * @param request - DescribeDiskReplicaPairsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDiskReplicaPairsResponse
     *
     * @param DescribeDiskReplicaPairsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeDiskReplicaPairsResponse
     */
    public function describeDiskReplicaPairsWithOptions($request, $runtime)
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

        if (null !== $request->pairIds) {
            @$query['PairIds'] = $request->pairIds;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->site) {
            @$query['Site'] = $request->site;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDiskReplicaPairs',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDiskReplicaPairsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about one or more replication pairs in a specified region.
     *
     * @remarks
     * ## Description
     * - For information about the regions that support asynchronous replication, see [Overview of asynchronous replication for disks](https://help.aliyun.com/document_detail/314563.html).
     * - If the primary or secondary disk of an asynchronous replication pair is in the specified region, the query returns information about that replication pair.
     * - To perform a paged query, use the MaxResults and NextToken parameters. For the first page, set MaxResults to limit the number of entries returned. The `NextToken` value in the response is the token for the next page. For subsequent pages, set `NextToken` to the value from the previous response and set `MaxResults` to limit the number of entries.
     *
     * @param request - DescribeDiskReplicaPairsRequest
     *
     * @returns DescribeDiskReplicaPairsResponse
     *
     * @param DescribeDiskReplicaPairsRequest $request
     *
     * @return DescribeDiskReplicaPairsResponse
     */
    public function describeDiskReplicaPairs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDiskReplicaPairsWithOptions($request, $runtime);
    }

    /**
     * Queries enterprise snapshot policies by specifying parameters such as PolicyIds, ResourceGroupId, and Tag.
     *
     * @param request - DescribeEnterpriseSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEnterpriseSnapshotPolicyResponse
     *
     * @param DescribeEnterpriseSnapshotPolicyRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeEnterpriseSnapshotPolicyResponse
     */
    public function describeEnterpriseSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diskIds) {
            @$query['DiskIds'] = $request->diskIds;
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

        if (null !== $request->policyIds) {
            @$query['PolicyIds'] = $request->policyIds;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEnterpriseSnapshotPolicy',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEnterpriseSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries enterprise snapshot policies by specifying parameters such as PolicyIds, ResourceGroupId, and Tag.
     *
     * @param request - DescribeEnterpriseSnapshotPolicyRequest
     *
     * @returns DescribeEnterpriseSnapshotPolicyResponse
     *
     * @param DescribeEnterpriseSnapshotPolicyRequest $request
     *
     * @return DescribeEnterpriseSnapshotPolicyResponse
     */
    public function describeEnterpriseSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEnterpriseSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries risk events for cloud disks.
     *
     * @param request - DescribeEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEventsResponse
     *
     * @param DescribeEventsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeEventsResponse
     */
    public function describeEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventLevel) {
            @$query['EventLevel'] = $request->eventLevel;
        }

        if (null !== $request->eventName) {
            @$query['EventName'] = $request->eventName;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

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
            'action' => 'DescribeEvents',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries risk events for cloud disks.
     *
     * @param request - DescribeEventsRequest
     *
     * @returns DescribeEventsResponse
     *
     * @param DescribeEventsRequest $request
     *
     * @return DescribeEventsResponse
     */
    public function describeEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEventsWithOptions($request, $runtime);
    }

    /**
     * Queries one or more block storage cloud disks that you have created.
     *
     * @param request - DescribeLensMonitorDisksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLensMonitorDisksResponse
     *
     * @param DescribeLensMonitorDisksRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeLensMonitorDisksResponse
     */
    public function describeLensMonitorDisksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->diskCategory) {
            @$query['DiskCategory'] = $request->diskCategory;
        }

        if (null !== $request->diskIdPattern) {
            @$query['DiskIdPattern'] = $request->diskIdPattern;
        }

        if (null !== $request->diskIds) {
            @$query['DiskIds'] = $request->diskIds;
        }

        if (null !== $request->ecsInstanceId) {
            @$query['EcsInstanceId'] = $request->ecsInstanceId;
        }

        if (null !== $request->lensTags) {
            @$query['LensTags'] = $request->lensTags;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLensMonitorDisks',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLensMonitorDisksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries one or more block storage cloud disks that you have created.
     *
     * @param request - DescribeLensMonitorDisksRequest
     *
     * @returns DescribeLensMonitorDisksResponse
     *
     * @param DescribeLensMonitorDisksRequest $request
     *
     * @return DescribeLensMonitorDisksResponse
     */
    public function describeLensMonitorDisks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLensMonitorDisksWithOptions($request, $runtime);
    }

    /**
     * Queries the status of the EBS Lens service activated by the user.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLensServiceStatusResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return DescribeLensServiceStatusResponse
     */
    public function describeLensServiceStatusWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeLensServiceStatus',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLensServiceStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of the EBS Lens service activated by the user.
     *
     * @returns DescribeLensServiceStatusResponse
     *
     * @return DescribeLensServiceStatusResponse
     */
    public function describeLensServiceStatus()
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLensServiceStatusWithOptions($runtime);
    }

    /**
     * Queries resource monitoring metrics.
     *
     * @param tmpReq - DescribeMetricDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricDataResponse
     *
     * @param DescribeMetricDataRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMetricDataResponse
     */
    public function describeMetricDataWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeMetricDataShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->groupByLabels) {
            $request->groupByLabelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->groupByLabels, 'GroupByLabels', 'simple');
        }

        $query = [];
        if (null !== $request->aggreOps) {
            @$query['AggreOps'] = $request->aggreOps;
        }

        if (null !== $request->aggreOverLineOps) {
            @$query['AggreOverLineOps'] = $request->aggreOverLineOps;
        }

        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupByLabelsShrink) {
            @$query['GroupByLabels'] = $request->groupByLabelsShrink;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricData',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries resource monitoring metrics.
     *
     * @param request - DescribeMetricDataRequest
     *
     * @returns DescribeMetricDataResponse
     *
     * @param DescribeMetricDataRequest $request
     *
     * @return DescribeMetricDataResponse
     */
    public function describeMetricData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricDataWithOptions($request, $runtime);
    }

    /**
     * Queries the disaster recovery drills initiated for a replication pair when the disk in the current region serves as the secondary disk.
     *
     * @param request - DescribePairDrillsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePairDrillsResponse
     *
     * @param DescribePairDrillsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribePairDrillsResponse
     */
    public function describePairDrillsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->drillId) {
            @$query['DrillId'] = $request->drillId;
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

        if (null !== $request->pairId) {
            @$query['PairId'] = $request->pairId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePairDrills',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePairDrillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the disaster recovery drills initiated for a replication pair when the disk in the current region serves as the secondary disk.
     *
     * @param request - DescribePairDrillsRequest
     *
     * @returns DescribePairDrillsResponse
     *
     * @param DescribePairDrillsRequest $request
     *
     * @return DescribePairDrillsResponse
     */
    public function describePairDrills($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePairDrillsWithOptions($request, $runtime);
    }

    /**
     * Queries the regions supported by Elastic Block Storage (EBS) features, including asynchronous replication, EBS Lens, and dedicated block storage clusters.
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
        if (null !== $request->acceptLanguage) {
            @$query['AcceptLanguage'] = $request->acceptLanguage;
        }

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
            'version' => '2021-07-30',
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
     * Queries the regions supported by Elastic Block Storage (EBS) features, including asynchronous replication, EBS Lens, and dedicated block storage clusters.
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
     * Queries the disaster recovery drills that were performed on the replication pair-consistent group whose secondary disk resides in a specific region.
     *
     * @param request - DescribeReplicaGroupDrillsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeReplicaGroupDrillsResponse
     *
     * @param DescribeReplicaGroupDrillsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeReplicaGroupDrillsResponse
     */
    public function describeReplicaGroupDrillsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->drillId) {
            @$query['DrillId'] = $request->drillId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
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

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeReplicaGroupDrills',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeReplicaGroupDrillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the disaster recovery drills that were performed on the replication pair-consistent group whose secondary disk resides in a specific region.
     *
     * @param request - DescribeReplicaGroupDrillsRequest
     *
     * @returns DescribeReplicaGroupDrillsResponse
     *
     * @param DescribeReplicaGroupDrillsRequest $request
     *
     * @return DescribeReplicaGroupDrillsResponse
     */
    public function describeReplicaGroupDrills($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeReplicaGroupDrillsWithOptions($request, $runtime);
    }

    /**
     * Queries the default configurations of Solutions.
     *
     * @param request - DescribeSolutionInstanceConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSolutionInstanceConfigurationResponse
     *
     * @param DescribeSolutionInstanceConfigurationRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeSolutionInstanceConfigurationResponse
     */
    public function describeSolutionInstanceConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->parameters) {
            @$query['Parameters'] = $request->parameters;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->solutionId) {
            @$query['SolutionId'] = $request->solutionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSolutionInstanceConfiguration',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSolutionInstanceConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the default configurations of Solutions.
     *
     * @param request - DescribeSolutionInstanceConfigurationRequest
     *
     * @returns DescribeSolutionInstanceConfigurationResponse
     *
     * @param DescribeSolutionInstanceConfigurationRequest $request
     *
     * @return DescribeSolutionInstanceConfigurationResponse
     */
    public function describeSolutionInstanceConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSolutionInstanceConfigurationWithOptions($request, $runtime);
    }

    /**
     * Centralized Role: Query User Disk Snapshot tagKeys.
     *
     * @remarks
     * ## Interface Description
     * Query the tag key-value pairs of user\\"s cloud disk and snapshot. The search scope can be narrowed down by using filterTagKey.
     *
     * @param request - DescribeUserTagKeysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserTagKeysResponse
     *
     * @param DescribeUserTagKeysRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeUserTagKeysResponse
     */
    public function describeUserTagKeysWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->tagFilterKey) {
            @$body['TagFilterKey'] = $request->tagFilterKey;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeUserTagKeys',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserTagKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Centralized Role: Query User Disk Snapshot tagKeys.
     *
     * @remarks
     * ## Interface Description
     * Query the tag key-value pairs of user\\"s cloud disk and snapshot. The search scope can be narrowed down by using filterTagKey.
     *
     * @param request - DescribeUserTagKeysRequest
     *
     * @returns DescribeUserTagKeysResponse
     *
     * @param DescribeUserTagKeysRequest $request
     *
     * @return DescribeUserTagKeysResponse
     */
    public function describeUserTagKeys($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserTagKeysWithOptions($request, $runtime);
    }

    /**
     * Centralized Role: Query User Disk and Snapshot tagValues.
     *
     * @remarks
     * ## Interface Description
     * > The dedicated block storage cluster feature is currently supported in the following regions: South China 2 (Heyuan), Indonesia (Jakarta), and South China 1 (Shenzhen).
     * - The request parameters act as a filter, with a logical AND relationship. If any parameter is empty, the filter does not take effect.
     * - For paginated queries, it is recommended to use the MaxResults and NextToken parameters. Usage instructions: When querying the first page, set only MaxResults to limit the number of returned entries. The NextToken in the response will serve as the token for querying subsequent pages. When querying subsequent pages, set the NextToken parameter to the value obtained from the previous response, and set MaxResults to limit the number of returned entries.
     *
     * @param request - DescribeUserTagValuesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUserTagValuesResponse
     *
     * @param DescribeUserTagValuesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeUserTagValuesResponse
     */
    public function describeUserTagValuesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->tagFilterValue) {
            @$body['TagFilterValue'] = $request->tagFilterValue;
        }

        if (null !== $request->tagKey) {
            @$body['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeUserTagValues',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUserTagValuesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Centralized Role: Query User Disk and Snapshot tagValues.
     *
     * @remarks
     * ## Interface Description
     * > The dedicated block storage cluster feature is currently supported in the following regions: South China 2 (Heyuan), Indonesia (Jakarta), and South China 1 (Shenzhen).
     * - The request parameters act as a filter, with a logical AND relationship. If any parameter is empty, the filter does not take effect.
     * - For paginated queries, it is recommended to use the MaxResults and NextToken parameters. Usage instructions: When querying the first page, set only MaxResults to limit the number of returned entries. The NextToken in the response will serve as the token for querying subsequent pages. When querying subsequent pages, set the NextToken parameter to the value obtained from the previous response, and set MaxResults to limit the number of returned entries.
     *
     * @param request - DescribeUserTagValuesRequest
     *
     * @returns DescribeUserTagValuesResponse
     *
     * @param DescribeUserTagValuesRequest $request
     *
     * @return DescribeUserTagValuesResponse
     */
    public function describeUserTagValues($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUserTagValuesWithOptions($request, $runtime);
    }

    /**
     * Enables the failover feature for replication pairs in a replication pair-consistent group. When the primary disks of specific replication pairs in a replication pair-consistent group fail, you can call this operation to enable the read and write permissions on the secondary disks.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which the replication pair-consistent group feature is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair-consistent group must be in the **One-time Syncing** (`manual_syncing`), **Syncing** (`syncing`), **Normal** (`normal`), **Stopping** (`stopping`), **Stop Failed** (`stop_failed`), **Stopped** (`stopped`), **In Failover** (`failovering`), **Failover Failed** (`failover_failed`), or **Failovered** (`failovered`) state.
     * *   After a failover is performed, the replication pair-consistent group enters the **Failovered** (`failovered`) state.
     * *   Before you perform a failover, make sure that the first full data synchronization is completed between the primary site and secondary site.
     *
     * @param request - FailoverDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FailoverDiskReplicaGroupResponse
     *
     * @param FailoverDiskReplicaGroupRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return FailoverDiskReplicaGroupResponse
     */
    public function failoverDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FailoverDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FailoverDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the failover feature for replication pairs in a replication pair-consistent group. When the primary disks of specific replication pairs in a replication pair-consistent group fail, you can call this operation to enable the read and write permissions on the secondary disks.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which the replication pair-consistent group feature is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair-consistent group must be in the **One-time Syncing** (`manual_syncing`), **Syncing** (`syncing`), **Normal** (`normal`), **Stopping** (`stopping`), **Stop Failed** (`stop_failed`), **Stopped** (`stopped`), **In Failover** (`failovering`), **Failover Failed** (`failover_failed`), or **Failovered** (`failovered`) state.
     * *   After a failover is performed, the replication pair-consistent group enters the **Failovered** (`failovered`) state.
     * *   Before you perform a failover, make sure that the first full data synchronization is completed between the primary site and secondary site.
     *
     * @param request - FailoverDiskReplicaGroupRequest
     *
     * @returns FailoverDiskReplicaGroupResponse
     *
     * @param FailoverDiskReplicaGroupRequest $request
     *
     * @return FailoverDiskReplicaGroupResponse
     */
    public function failoverDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->failoverDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Enables the failover feature for replication pairs.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair for which you want to enable failover cannot be in the **Invalid** (`invalid`) or **Deleted** (`deleted`) state.
     * *   After a failover is performed, the replication pair enters the **Failovered** (`failovered`) state.
     *
     * @param request - FailoverDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FailoverDiskReplicaPairResponse
     *
     * @param FailoverDiskReplicaPairRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return FailoverDiskReplicaPairResponse
     */
    public function failoverDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FailoverDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FailoverDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the failover feature for replication pairs.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair for which you want to enable failover cannot be in the **Invalid** (`invalid`) or **Deleted** (`deleted`) state.
     * *   After a failover is performed, the replication pair enters the **Failovered** (`failovered`) state.
     *
     * @param request - FailoverDiskReplicaPairRequest
     *
     * @returns FailoverDiskReplicaPairResponse
     *
     * @param FailoverDiskReplicaPairRequest $request
     *
     * @return FailoverDiskReplicaPairResponse
     */
    public function failoverDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->failoverDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Retrieves the information of a disk pool.
     *
     * @param request - GetDiskPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDiskPoolResponse
     *
     * @param GetDiskPoolRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetDiskPoolResponse
     */
    public function getDiskPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->diskPoolId) {
            @$body['DiskPoolId'] = $request->diskPoolId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDiskPool',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDiskPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information of a disk pool.
     *
     * @param request - GetDiskPoolRequest
     *
     * @returns GetDiskPoolResponse
     *
     * @param GetDiskPoolRequest $request
     *
     * @return GetDiskPoolResponse
     */
    public function getDiskPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDiskPoolWithOptions($request, $runtime);
    }

    /**
     * Retrieves a user usage report by report ID using the centralized role.
     *
     * @param request - GetReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetReportResponse
     *
     * @param GetReportRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return GetReportResponse
     */
    public function getReportWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->reportType) {
            @$query['ReportType'] = $request->reportType;
        }

        $body = [];
        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->reportId) {
            @$body['ReportId'] = $request->reportId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetReport',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a user usage report by report ID using the centralized role.
     *
     * @param request - GetReportRequest
     *
     * @returns GetReportResponse
     *
     * @param GetReportRequest $request
     *
     * @return GetReportResponse
     */
    public function getReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getReportWithOptions($request, $runtime);
    }

    /**
     * Queries a list of DiskPool instances.
     *
     * @param request - ListDiskPoolsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDiskPoolsResponse
     *
     * @param ListDiskPoolsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListDiskPoolsResponse
     */
    public function listDiskPoolsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diskPoolIds) {
            @$query['DiskPoolIds'] = $request->diskPoolIds;
        }

        if (null !== $request->diskPoolName) {
            @$query['DiskPoolName'] = $request->diskPoolName;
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

        $body = [];
        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        if (null !== $request->zoneId) {
            @$body['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDiskPools',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDiskPoolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of DiskPool instances.
     *
     * @param request - ListDiskPoolsRequest
     *
     * @returns ListDiskPoolsResponse
     *
     * @param ListDiskPoolsRequest $request
     *
     * @return ListDiskPoolsResponse
     */
    public function listDiskPools($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDiskPoolsWithOptions($request, $runtime);
    }

    /**
     * Queries the destination regions and zones supported for asynchronous replication in a specified zone.
     *
     * @param request - ListReplicaEdgeSupportedRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListReplicaEdgeSupportedResponse
     *
     * @param ListReplicaEdgeSupportedRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListReplicaEdgeSupportedResponse
     */
    public function listReplicaEdgeSupportedWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->azone) {
            @$query['Azone'] = $request->azone;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListReplicaEdgeSupported',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListReplicaEdgeSupportedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the destination regions and zones supported for asynchronous replication in a specified zone.
     *
     * @param request - ListReplicaEdgeSupportedRequest
     *
     * @returns ListReplicaEdgeSupportedResponse
     *
     * @param ListReplicaEdgeSupportedRequest $request
     *
     * @return ListReplicaEdgeSupportedResponse
     */
    public function listReplicaEdgeSupported($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listReplicaEdgeSupportedWithOptions($request, $runtime);
    }

    /**
     * Queries the historical report list for a specified application using a centralized role.
     *
     * @param request - ListReportsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListReportsResponse
     *
     * @param ListReportsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListReportsResponse
     */
    public function listReportsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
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

        $body = [];
        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListReports',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListReportsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical report list for a specified application using a centralized role.
     *
     * @param request - ListReportsRequest
     *
     * @returns ListReportsResponse
     *
     * @param ListReportsRequest $request
     *
     * @return ListReportsResponse
     */
    public function listReports($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listReportsWithOptions($request, $runtime);
    }

    /**
     * Queries the tag information bound to one or more Elastic Block Storage (EBS) resources, or queries the resource IDs and tag information in a specified non-default resource group.
     *
     * @remarks
     * ## Operation description
     * Specify at least one of the following parameters in the request to identify the resources to query:
     * - `ResourceId.N`
     * - `Tag.N` (`Tag.N.Key` and `Tag.N.Value`)
     * If you specify both `Tag.N` and `ResourceId.N`, the response includes only the EBS resources that meet both conditions.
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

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
            'version' => '2021-07-30',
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
     * Queries the tag information bound to one or more Elastic Block Storage (EBS) resources, or queries the resource IDs and tag information in a specified non-default resource group.
     *
     * @remarks
     * ## Operation description
     * Specify at least one of the following parameters in the request to identify the resources to query:
     * - `ResourceId.N`
     * - `Tag.N` (`Tag.N.Key` and `Tag.N.Value`)
     * If you specify both `Tag.N` and `ResourceId.N`, the response includes only the EBS resources that meet both conditions.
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
     * Modifies an application.
     *
     * @param request - ModifyAppRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAppResponse
     *
     * @param ModifyAppRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return ModifyAppResponse
     */
    public function modifyAppWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->appName) {
            @$query['AppName'] = $request->appName;
        }

        if (null !== $request->appTags) {
            @$query['AppTags'] = $request->appTags;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->owner) {
            @$query['Owner'] = $request->owner;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reportSendEnabled) {
            @$query['ReportSendEnabled'] = $request->reportSendEnabled;
        }

        if (null !== $request->subscribePeriod) {
            @$query['SubscribePeriod'] = $request->subscribePeriod;
        }

        if (null !== $request->subscribeStatus) {
            @$query['SubscribeStatus'] = $request->subscribeStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyApp',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAppResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an application.
     *
     * @param request - ModifyAppRequest
     *
     * @returns ModifyAppResponse
     *
     * @param ModifyAppRequest $request
     *
     * @return ModifyAppResponse
     */
    public function modifyApp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAppWithOptions($request, $runtime);
    }

    /**
     * Modifies the information of a dedicated elastic block storage cluster.
     *
     * @remarks
     * You can call this operation to modify the information of a dedicated block storage cluster. The information includes the name and description of the cluster.
     *
     * @param request - ModifyDedicatedBlockStorageClusterAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDedicatedBlockStorageClusterAttributeResponse
     *
     * @param ModifyDedicatedBlockStorageClusterAttributeRequest $request
     * @param RuntimeOptions                                     $runtime
     *
     * @return ModifyDedicatedBlockStorageClusterAttributeResponse
     */
    public function modifyDedicatedBlockStorageClusterAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dbscId) {
            @$query['DbscId'] = $request->dbscId;
        }

        if (null !== $request->dbscName) {
            @$query['DbscName'] = $request->dbscName;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDedicatedBlockStorageClusterAttribute',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDedicatedBlockStorageClusterAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the information of a dedicated elastic block storage cluster.
     *
     * @remarks
     * You can call this operation to modify the information of a dedicated block storage cluster. The information includes the name and description of the cluster.
     *
     * @param request - ModifyDedicatedBlockStorageClusterAttributeRequest
     *
     * @returns ModifyDedicatedBlockStorageClusterAttributeResponse
     *
     * @param ModifyDedicatedBlockStorageClusterAttributeRequest $request
     *
     * @return ModifyDedicatedBlockStorageClusterAttributeResponse
     */
    public function modifyDedicatedBlockStorageClusterAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDedicatedBlockStorageClusterAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration of a disk pool.
     *
     * @param request - ModifyDiskPoolAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDiskPoolAttributeResponse
     *
     * @param ModifyDiskPoolAttributeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyDiskPoolAttributeResponse
     */
    public function modifyDiskPoolAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->diskPoolId) {
            @$body['DiskPoolId'] = $request->diskPoolId;
        }

        if (null !== $request->diskPoolName) {
            @$body['DiskPoolName'] = $request->diskPoolName;
        }

        if (null !== $request->enableAutoExpand) {
            @$body['EnableAutoExpand'] = $request->enableAutoExpand;
        }

        if (null !== $request->expandTargetThreshold) {
            @$body['ExpandTargetThreshold'] = $request->expandTargetThreshold;
        }

        if (null !== $request->expandTriggerFreeThreshold) {
            @$body['ExpandTriggerFreeThreshold'] = $request->expandTriggerFreeThreshold;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ModifyDiskPoolAttribute',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDiskPoolAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration of a disk pool.
     *
     * @param request - ModifyDiskPoolAttributeRequest
     *
     * @returns ModifyDiskPoolAttributeResponse
     *
     * @param ModifyDiskPoolAttributeRequest $request
     *
     * @return ModifyDiskPoolAttributeResponse
     */
    public function modifyDiskPoolAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDiskPoolAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies the name, description, or recovery point objective (RPO) of a replication group.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the replication group feature, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - The replication group must be in the **Created** (`created`) or **Stopped** (`stopped`) state.
     *
     * @param request - ModifyDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDiskReplicaGroupResponse
     *
     * @param ModifyDiskReplicaGroupRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyDiskReplicaGroupResponse
     */
    public function modifyDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->enableRtc) {
            @$query['EnableRtc'] = $request->enableRtc;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->RPO) {
            @$query['RPO'] = $request->RPO;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the name, description, or recovery point objective (RPO) of a replication group.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the replication group feature, see [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - The replication group must be in the **Created** (`created`) or **Stopped** (`stopped`) state.
     *
     * @param request - ModifyDiskReplicaGroupRequest
     *
     * @returns ModifyDiskReplicaGroupResponse
     *
     * @param ModifyDiskReplicaGroupRequest $request
     *
     * @return ModifyDiskReplicaGroupResponse
     */
    public function modifyDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies an async replication pair.
     *
     * @remarks
     * ## Description
     * - For information about the regions that support the asynchronous replication feature, see [Overview of asynchronous replication](https://help.aliyun.com/document_detail/314563.html).
     * - You can modify the name or description of a replication pair only when the pair is in the **Created** (`created`) or **Stopped** (`stopped`) state.
     *
     * @param request - ModifyDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDiskReplicaPairResponse
     *
     * @param ModifyDiskReplicaPairRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyDiskReplicaPairResponse
     */
    public function modifyDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->enableRtc) {
            @$query['EnableRtc'] = $request->enableRtc;
        }

        if (null !== $request->pairName) {
            @$query['PairName'] = $request->pairName;
        }

        if (null !== $request->RPO) {
            @$query['RPO'] = $request->RPO;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an async replication pair.
     *
     * @remarks
     * ## Description
     * - For information about the regions that support the asynchronous replication feature, see [Overview of asynchronous replication](https://help.aliyun.com/document_detail/314563.html).
     * - You can modify the name or description of a replication pair only when the pair is in the **Created** (`created`) or **Stopped** (`stopped`) state.
     *
     * @param request - ModifyDiskReplicaPairRequest
     *
     * @returns ModifyDiskReplicaPairResponse
     *
     * @param ModifyDiskReplicaPairRequest $request
     *
     * @return ModifyDiskReplicaPairResponse
     */
    public function modifyDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Query the throughput status of a dedicated block storage cluster disk which has been set through the SetDedicatedBlockStorageClusterDiskThroughput API.
     *
     * @param request - QueryDedicatedBlockStorageClusterDiskThroughputStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDedicatedBlockStorageClusterDiskThroughputStatusResponse
     *
     * @param QueryDedicatedBlockStorageClusterDiskThroughputStatusRequest $request
     * @param RuntimeOptions                                               $runtime
     *
     * @return QueryDedicatedBlockStorageClusterDiskThroughputStatusResponse
     */
    public function queryDedicatedBlockStorageClusterDiskThroughputStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->qosRequestId) {
            @$body['QosRequestId'] = $request->qosRequestId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryDedicatedBlockStorageClusterDiskThroughputStatus',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryDedicatedBlockStorageClusterDiskThroughputStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Query the throughput status of a dedicated block storage cluster disk which has been set through the SetDedicatedBlockStorageClusterDiskThroughput API.
     *
     * @param request - QueryDedicatedBlockStorageClusterDiskThroughputStatusRequest
     *
     * @returns QueryDedicatedBlockStorageClusterDiskThroughputStatusResponse
     *
     * @param QueryDedicatedBlockStorageClusterDiskThroughputStatusRequest $request
     *
     * @return QueryDedicatedBlockStorageClusterDiskThroughputStatusResponse
     */
    public function queryDedicatedBlockStorageClusterDiskThroughputStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryDedicatedBlockStorageClusterDiskThroughputStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the capacity trend data of a dedicated block storage cluster within a specified time range, including the available capacity and total capacity.
     *
     * @remarks
     * Period is the interval between returned data points. If Period is set to 60 (minute interval), a maximum of 1,440 data points are returned. If Period is set to 3600 (hour interval), a maximum of 744 data points are returned. If Period is set to 86400 (day interval), a maximum of 366 data points are returned.
     *
     * @param request - QueryDedicatedBlockStorageClusterInventoryDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDedicatedBlockStorageClusterInventoryDataResponse
     *
     * @param QueryDedicatedBlockStorageClusterInventoryDataRequest $request
     * @param RuntimeOptions                                        $runtime
     *
     * @return QueryDedicatedBlockStorageClusterInventoryDataResponse
     */
    public function queryDedicatedBlockStorageClusterInventoryDataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->dbscId) {
            @$body['DbscId'] = $request->dbscId;
        }

        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->period) {
            @$body['Period'] = $request->period;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryDedicatedBlockStorageClusterInventoryData',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryDedicatedBlockStorageClusterInventoryDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the capacity trend data of a dedicated block storage cluster within a specified time range, including the available capacity and total capacity.
     *
     * @remarks
     * Period is the interval between returned data points. If Period is set to 60 (minute interval), a maximum of 1,440 data points are returned. If Period is set to 3600 (hour interval), a maximum of 744 data points are returned. If Period is set to 86400 (day interval), a maximum of 366 data points are returned.
     *
     * @param request - QueryDedicatedBlockStorageClusterInventoryDataRequest
     *
     * @returns QueryDedicatedBlockStorageClusterInventoryDataResponse
     *
     * @param QueryDedicatedBlockStorageClusterInventoryDataRequest $request
     *
     * @return QueryDedicatedBlockStorageClusterInventoryDataResponse
     */
    public function queryDedicatedBlockStorageClusterInventoryData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryDedicatedBlockStorageClusterInventoryDataWithOptions($request, $runtime);
    }

    /**
     * Removes a replication pair from a replication pair-consistent group. After a replication pair is removed from a replication pair-consistent group, the pair is disassociated from the group but is not deleted.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which the replication pair-consistent group feature is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair-consistent group from which you want to remove a replication pair must be in the **Created** (`created`), **Stopped** (`stopped`), or **Invalid** (`invalid`) state.
     *
     * @param request - RemoveDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveDiskReplicaPairResponse
     *
     * @param RemoveDiskReplicaPairRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return RemoveDiskReplicaPairResponse
     */
    public function removeDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a replication pair from a replication pair-consistent group. After a replication pair is removed from a replication pair-consistent group, the pair is disassociated from the group but is not deleted.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which the replication pair-consistent group feature is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair-consistent group from which you want to remove a replication pair must be in the **Created** (`created`), **Stopped** (`stopped`), or **Invalid** (`invalid`) state.
     *
     * @param request - RemoveDiskReplicaPairRequest
     *
     * @returns RemoveDiskReplicaPairResponse
     *
     * @param RemoveDiskReplicaPairRequest $request
     *
     * @return RemoveDiskReplicaPairResponse
     */
    public function removeDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Enables reverse replication for replication pairs in a consistent replication group. After you enable reverse replication, you can replicate data from cloud disks at the original disaster recovery site to cloud disks at the original production site. During reverse replication, the original site information in the consistent replication group remains unchanged, but the primary and secondary roles are reversed.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the consistent replication group feature, refer to [Overview of cloud disk asynchronous replication](https://help.aliyun.com/document_detail/314563.html).
     * - The consistent replication group must be in the **Fault switch completed** (`failovered`) state. You can invoke the `FailoverDiskReplicaGroup` operation to enable the fault switch feature.
     * - If the consistent replication group is not in the `failovered` state, you must complete the following prerequisite operations in order before you invoke this operation:
     *   1. Invoke the ECS CreateDisk operation to create a primary cloud disk and a secondary cloud disk. Asynchronous replication currently supports only ESSD standard SSDs, and the secondary cloud disk must reside in a different region from the primary cloud disk.
     *   2. Invoke the CreateDiskReplicaPair operation to create an asynchronous replication relationship for the two cloud disks.
     *   3. Invoke the AddDiskReplicaPair operation to add the replication pair to the consistent replication group. Both the replication pair and the consistent replication group must be in the **Created** (`created`) or **Stopped** (`stopped`) state, and the data replication direction must be the same.
     *   4. Invoke the StartDiskReplicaGroup operation to start asynchronous replication and wait for the initial data synchronization to complete.
     *   5. Invoke the FailoverDiskReplicaGroup operation to execute a fault switch and transition the consistent replication group to the **Fault switch completed** (`failovered`) state.
     *   You can check the Status field returned by [DescribeDiskReplicaGroups](https://help.aliyun.com/document_detail/426614.html) to confirm whether the current state has reached `failovered`.
     * - Before reverse replication, the primary cloud disk at the production site must be uninstalled from its associated ECS instance, meaning it must be in the unmounted state. You can invoke the [DetachDisk](https://help.aliyun.com/document_detail/25516.html) operation to uninstall the cloud disk.
     * - After you enable the reverse replication feature, you must invoke the `StartDiskReplicaGroup` operation again to start asynchronous replication before data can be replicated from cloud disks at the original disaster recovery site to cloud disks at the original production site.
     * - By changing the Settings of the ReverseReplicate parameter to false, you can cancel the **Fault switch completed** (`failovered`) state and restore the original replication direction.
     *
     * @param request - ReprotectDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReprotectDiskReplicaGroupResponse
     *
     * @param ReprotectDiskReplicaGroupRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ReprotectDiskReplicaGroupResponse
     */
    public function reprotectDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        if (null !== $request->reverseReplicate) {
            @$query['ReverseReplicate'] = $request->reverseReplicate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReprotectDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReprotectDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables reverse replication for replication pairs in a consistent replication group. After you enable reverse replication, you can replicate data from cloud disks at the original disaster recovery site to cloud disks at the original production site. During reverse replication, the original site information in the consistent replication group remains unchanged, but the primary and secondary roles are reversed.
     *
     * @remarks
     * ## Operation description
     * - For the regions supported by the consistent replication group feature, refer to [Overview of cloud disk asynchronous replication](https://help.aliyun.com/document_detail/314563.html).
     * - The consistent replication group must be in the **Fault switch completed** (`failovered`) state. You can invoke the `FailoverDiskReplicaGroup` operation to enable the fault switch feature.
     * - If the consistent replication group is not in the `failovered` state, you must complete the following prerequisite operations in order before you invoke this operation:
     *   1. Invoke the ECS CreateDisk operation to create a primary cloud disk and a secondary cloud disk. Asynchronous replication currently supports only ESSD standard SSDs, and the secondary cloud disk must reside in a different region from the primary cloud disk.
     *   2. Invoke the CreateDiskReplicaPair operation to create an asynchronous replication relationship for the two cloud disks.
     *   3. Invoke the AddDiskReplicaPair operation to add the replication pair to the consistent replication group. Both the replication pair and the consistent replication group must be in the **Created** (`created`) or **Stopped** (`stopped`) state, and the data replication direction must be the same.
     *   4. Invoke the StartDiskReplicaGroup operation to start asynchronous replication and wait for the initial data synchronization to complete.
     *   5. Invoke the FailoverDiskReplicaGroup operation to execute a fault switch and transition the consistent replication group to the **Fault switch completed** (`failovered`) state.
     *   You can check the Status field returned by [DescribeDiskReplicaGroups](https://help.aliyun.com/document_detail/426614.html) to confirm whether the current state has reached `failovered`.
     * - Before reverse replication, the primary cloud disk at the production site must be uninstalled from its associated ECS instance, meaning it must be in the unmounted state. You can invoke the [DetachDisk](https://help.aliyun.com/document_detail/25516.html) operation to uninstall the cloud disk.
     * - After you enable the reverse replication feature, you must invoke the `StartDiskReplicaGroup` operation again to start asynchronous replication before data can be replicated from cloud disks at the original disaster recovery site to cloud disks at the original production site.
     * - By changing the Settings of the ReverseReplicate parameter to false, you can cancel the **Fault switch completed** (`failovered`) state and restore the original replication direction.
     *
     * @param request - ReprotectDiskReplicaGroupRequest
     *
     * @returns ReprotectDiskReplicaGroupResponse
     *
     * @param ReprotectDiskReplicaGroupRequest $request
     *
     * @return ReprotectDiskReplicaGroupResponse
     */
    public function reprotectDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reprotectDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Enables the reverse replication feature for a replication pair.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair for which you want to enable reverse replication must be in the **Failovered** (`failovered`) state. You can call the [FailoverDiskReplicaPair](https://help.aliyun.com/document_detail/354358.html) operation to enable failover.
     * *   The primary disk must be detached from its associated Elastic Compute Service (ECS) instance and is in the Unattached state. You can call the [DetachDisk](https://help.aliyun.com/document_detail/25516.html) operation to detach the disk.
     * *   After you enable reverse replication, you must call the [StartDiskReplicaPair](https://help.aliyun.com/document_detail/354205.html) operation again to activate the replication pair before data can be replicated from the original secondary disk to the original primary disk.
     * *   You can set the ReverseReplicate parameter to false to cancel the **Failovered** (`failovered`) state and restore the original replication direction.
     *
     * @param request - ReprotectDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReprotectDiskReplicaPairResponse
     *
     * @param ReprotectDiskReplicaPairRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ReprotectDiskReplicaPairResponse
     */
    public function reprotectDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        if (null !== $request->reverseReplicate) {
            @$query['ReverseReplicate'] = $request->reverseReplicate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReprotectDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReprotectDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the reverse replication feature for a replication pair.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair for which you want to enable reverse replication must be in the **Failovered** (`failovered`) state. You can call the [FailoverDiskReplicaPair](https://help.aliyun.com/document_detail/354358.html) operation to enable failover.
     * *   The primary disk must be detached from its associated Elastic Compute Service (ECS) instance and is in the Unattached state. You can call the [DetachDisk](https://help.aliyun.com/document_detail/25516.html) operation to detach the disk.
     * *   After you enable reverse replication, you must call the [StartDiskReplicaPair](https://help.aliyun.com/document_detail/354205.html) operation again to activate the replication pair before data can be replicated from the original secondary disk to the original primary disk.
     * *   You can set the ReverseReplicate parameter to false to cancel the **Failovered** (`failovered`) state and restore the original replication direction.
     *
     * @param request - ReprotectDiskReplicaPairRequest
     *
     * @returns ReprotectDiskReplicaPairResponse
     *
     * @param ReprotectDiskReplicaPairRequest $request
     *
     * @return ReprotectDiskReplicaPairResponse
     */
    public function reprotectDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reprotectDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * In the elastic type dedicated block storage cluster, you can easily achieve the specified throughput (Bps) for the target disk. You only need to set the cloud disk ID and the target throughput, simplifying the process of configuring.
     *
     * @remarks
     * 接口限制：
     * - 吞吐下限：取值范围：60
     * ~ 单盘最大吞吐量；更多信息，请参见[云盘性能](https://help.aliyun.com/document_detail/25382.html)。
     * - 吞吐上限：受限于[AutoPL云盘](https://help.aliyun.com/document_detail/368372.html)规格限制。
     * - 云盘限制：规格AutoPL，是running状态的弹性型专属存储集群下的云盘，云盘状态需要是 In_use（使用中）或者Available（待挂载）。
     *
     * @param request - SetDedicatedBlockStorageClusterDiskThroughputRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDedicatedBlockStorageClusterDiskThroughputResponse
     *
     * @param SetDedicatedBlockStorageClusterDiskThroughputRequest $request
     * @param RuntimeOptions                                       $runtime
     *
     * @return SetDedicatedBlockStorageClusterDiskThroughputResponse
     */
    public function setDedicatedBlockStorageClusterDiskThroughputWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->bps) {
            @$body['Bps'] = $request->bps;
        }

        if (null !== $request->diskId) {
            @$body['DiskId'] = $request->diskId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetDedicatedBlockStorageClusterDiskThroughput',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDedicatedBlockStorageClusterDiskThroughputResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * In the elastic type dedicated block storage cluster, you can easily achieve the specified throughput (Bps) for the target disk. You only need to set the cloud disk ID and the target throughput, simplifying the process of configuring.
     *
     * @remarks
     * 接口限制：
     * - 吞吐下限：取值范围：60
     * ~ 单盘最大吞吐量；更多信息，请参见[云盘性能](https://help.aliyun.com/document_detail/25382.html)。
     * - 吞吐上限：受限于[AutoPL云盘](https://help.aliyun.com/document_detail/368372.html)规格限制。
     * - 云盘限制：规格AutoPL，是running状态的弹性型专属存储集群下的云盘，云盘状态需要是 In_use（使用中）或者Available（待挂载）。
     *
     * @param request - SetDedicatedBlockStorageClusterDiskThroughputRequest
     *
     * @returns SetDedicatedBlockStorageClusterDiskThroughputResponse
     *
     * @param SetDedicatedBlockStorageClusterDiskThroughputRequest $request
     *
     * @return SetDedicatedBlockStorageClusterDiskThroughputResponse
     */
    public function setDedicatedBlockStorageClusterDiskThroughput($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDedicatedBlockStorageClusterDiskThroughputWithOptions($request, $runtime);
    }

    /**
     * Starts the asynchronous replication feature for replication pairs in a replication pair-consistent group. During the initial synchronization, the system performs a full synchronization and then performs incremental synchronization at intervals that guarantee the recovery point objective (RPO).
     *
     * @remarks
     * ## Operation description
     * - For the regions where the replication pair-consistent group feature is supported, refer to [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - When you use automatic synchronization (that is, the `OneShot` setting is `false`), the replication pair-consistent group must be in the **Created** (`created`), **Synchronizing** (`syncing`), **Normal** (`normal`), or **Stopped** (`stopped`) state.
     * - When you use single synchronization (that is, the `OneShot` setting is `true`), the replication pair-consistent group must be in the **Created** (`created`), **Manual synchronizing** (`manual_syncing`), or **Stopped** (`stopped`) state. The interval between two single synchronization operations must be greater than half of the RPO.
     * - After a replication pair-consistent group is started, the system automatically performs the first asynchronous replication operation. During this operation, the replication pair-consistent group is in the **Initial synchronizing** (`initial_syncing`) state, and the system performs data replication to copy all data from the primary cloud disk to the secondary cloud disk.
     *
     * @param request - StartDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartDiskReplicaGroupResponse
     *
     * @param StartDiskReplicaGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return StartDiskReplicaGroupResponse
     */
    public function startDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->oneShot) {
            @$query['OneShot'] = $request->oneShot;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts the asynchronous replication feature for replication pairs in a replication pair-consistent group. During the initial synchronization, the system performs a full synchronization and then performs incremental synchronization at intervals that guarantee the recovery point objective (RPO).
     *
     * @remarks
     * ## Operation description
     * - For the regions where the replication pair-consistent group feature is supported, refer to [Overview of asynchronous replication for cloud disks](https://help.aliyun.com/document_detail/314563.html).
     * - When you use automatic synchronization (that is, the `OneShot` setting is `false`), the replication pair-consistent group must be in the **Created** (`created`), **Synchronizing** (`syncing`), **Normal** (`normal`), or **Stopped** (`stopped`) state.
     * - When you use single synchronization (that is, the `OneShot` setting is `true`), the replication pair-consistent group must be in the **Created** (`created`), **Manual synchronizing** (`manual_syncing`), or **Stopped** (`stopped`) state. The interval between two single synchronization operations must be greater than half of the RPO.
     * - After a replication pair-consistent group is started, the system automatically performs the first asynchronous replication operation. During this operation, the replication pair-consistent group is in the **Initial synchronizing** (`initial_syncing`) state, and the system performs data replication to copy all data from the primary cloud disk to the secondary cloud disk.
     *
     * @param request - StartDiskReplicaGroupRequest
     *
     * @returns StartDiskReplicaGroupResponse
     *
     * @param StartDiskReplicaGroupRequest $request
     *
     * @return StartDiskReplicaGroupResponse
     */
    public function startDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Activates the async replication feature for a specific replication pair.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   Only replication pairs that are in the **Created** (`created`) or **Stopped** (`stopped`) state can be activated.
     * *   After a replication pair is activated, it enters the **Initial Syncing** (`initial_syncing`) state and the system performs the first asynchronous replication to replicate all data from the primary disk to the secondary disk.
     *
     * @param request - StartDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartDiskReplicaPairResponse
     *
     * @param StartDiskReplicaPairRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return StartDiskReplicaPairResponse
     */
    public function startDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->oneShot) {
            @$query['OneShot'] = $request->oneShot;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the async replication feature for a specific replication pair.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   Only replication pairs that are in the **Created** (`created`) or **Stopped** (`stopped`) state can be activated.
     * *   After a replication pair is activated, it enters the **Initial Syncing** (`initial_syncing`) state and the system performs the first asynchronous replication to replicate all data from the primary disk to the secondary disk.
     *
     * @param request - StartDiskReplicaPairRequest
     *
     * @returns StartDiskReplicaPairResponse
     *
     * @param StartDiskReplicaPairRequest $request
     *
     * @return StartDiskReplicaPairResponse
     */
    public function startDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Starts a disaster recovery drill to ensure the continued replication and clone the data from the last recovery point of the secondary disk to a new disk. This helps you test the completeness and correctness of applications that are deployed on the disaster recovery site on a regular basis.
     *
     * @remarks
     * After the disaster recovery drill is complete on the secondary disk, a pay-as-you-go drill disk that has the same capacity and category as the secondary disk is created in the zone where the secondary disk resides. The drill disk contains last-recovery-point data that can be used to test the completeness and correctness of applications.
     *
     * @param request - StartPairDrillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartPairDrillResponse
     *
     * @param StartPairDrillRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return StartPairDrillResponse
     */
    public function startPairDrillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->pairId) {
            @$query['PairId'] = $request->pairId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartPairDrill',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartPairDrillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a disaster recovery drill to ensure the continued replication and clone the data from the last recovery point of the secondary disk to a new disk. This helps you test the completeness and correctness of applications that are deployed on the disaster recovery site on a regular basis.
     *
     * @remarks
     * After the disaster recovery drill is complete on the secondary disk, a pay-as-you-go drill disk that has the same capacity and category as the secondary disk is created in the zone where the secondary disk resides. The drill disk contains last-recovery-point data that can be used to test the completeness and correctness of applications.
     *
     * @param request - StartPairDrillRequest
     *
     * @returns StartPairDrillResponse
     *
     * @param StartPairDrillRequest $request
     *
     * @return StartPairDrillResponse
     */
    public function startPairDrill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startPairDrillWithOptions($request, $runtime);
    }

    /**
     * Starts a disaster recovery drill in a replication pair-consistent group to ensure the continued replication and restores data from the latest recovery point of secondary disks to new disks. This helps test the completeness and correctness of applications that are deployed on the disaster recovery site on a regular basis.
     *
     * @remarks
     * After the disaster recovery drill is complete on secondary disks, a pay-as-you-go drill disk is created in the zone where the secondary disk of each replication pair resides. The latest-recovery-point data is restored to the drill disks to test the completeness and correctness of applications.
     *
     * @param request - StartReplicaGroupDrillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartReplicaGroupDrillResponse
     *
     * @param StartReplicaGroupDrillRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return StartReplicaGroupDrillResponse
     */
    public function startReplicaGroupDrillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartReplicaGroupDrill',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartReplicaGroupDrillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a disaster recovery drill in a replication pair-consistent group to ensure the continued replication and restores data from the latest recovery point of secondary disks to new disks. This helps test the completeness and correctness of applications that are deployed on the disaster recovery site on a regular basis.
     *
     * @remarks
     * After the disaster recovery drill is complete on secondary disks, a pay-as-you-go drill disk is created in the zone where the secondary disk of each replication pair resides. The latest-recovery-point data is restored to the drill disks to test the completeness and correctness of applications.
     *
     * @param request - StartReplicaGroupDrillRequest
     *
     * @returns StartReplicaGroupDrillResponse
     *
     * @param StartReplicaGroupDrillRequest $request
     *
     * @return StartReplicaGroupDrillResponse
     */
    public function startReplicaGroupDrill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startReplicaGroupDrillWithOptions($request, $runtime);
    }

    /**
     * Stops a replication pair-consistent group. This operation stops all replication pairs in the replication pair-consistent group.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which the replication pair-consistent group feature is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair-consistent group that you want to stop must be in the **One-time Syncing** (`manual_syncing`), **Syncing** (`syncing`), **Normal** (`normal`), **Stopping** (`stopping`), **Stop Failed** (`stop_failed`), or **Stopped** (`stopped`) state.
     * *   When a replication pair-consistent group is stopped, it enters the **Stopped** (`stopped`) state. If a replication pair-consistent group cannot be stopped, the state of the group remains unchanged or changes to **Stop Failed** (`stop_failed`). In this case, try again later.
     *
     * @param request - StopDiskReplicaGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDiskReplicaGroupResponse
     *
     * @param StopDiskReplicaGroupRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return StopDiskReplicaGroupResponse
     */
    public function stopDiskReplicaGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaGroupId) {
            @$query['ReplicaGroupId'] = $request->replicaGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDiskReplicaGroup',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDiskReplicaGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a replication pair-consistent group. This operation stops all replication pairs in the replication pair-consistent group.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which the replication pair-consistent group feature is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   The replication pair-consistent group that you want to stop must be in the **One-time Syncing** (`manual_syncing`), **Syncing** (`syncing`), **Normal** (`normal`), **Stopping** (`stopping`), **Stop Failed** (`stop_failed`), or **Stopped** (`stopped`) state.
     * *   When a replication pair-consistent group is stopped, it enters the **Stopped** (`stopped`) state. If a replication pair-consistent group cannot be stopped, the state of the group remains unchanged or changes to **Stop Failed** (`stop_failed`). In this case, try again later.
     *
     * @param request - StopDiskReplicaGroupRequest
     *
     * @returns StopDiskReplicaGroupResponse
     *
     * @param StopDiskReplicaGroupRequest $request
     *
     * @return StopDiskReplicaGroupResponse
     */
    public function stopDiskReplicaGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDiskReplicaGroupWithOptions($request, $runtime);
    }

    /**
     * Stops a replication pair.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   Only replication pairs that are in the **Initial Syncing** (`initial_syncing`), **Syncing** (`syncing`), **One-time Syncing** (`manual_syncing`), or **Normal** (`normal`) state can be stopped. When a replication pair is stopped, it enters the Stopped (`stopped`) state. The secondary disk rolls back to the point in time when the last async replication was complete and drops all the data that is being replicated from the primary disk.
     *
     * @param request - StopDiskReplicaPairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDiskReplicaPairResponse
     *
     * @param StopDiskReplicaPairRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return StopDiskReplicaPairResponse
     */
    public function stopDiskReplicaPairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicaPairId) {
            @$query['ReplicaPairId'] = $request->replicaPairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDiskReplicaPair',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDiskReplicaPairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a replication pair.
     *
     * @remarks
     * ## [](#)Usage notes
     * *   For information about the regions in which async replication is available, see [Overview](https://help.aliyun.com/document_detail/314563.html).
     * *   Only replication pairs that are in the **Initial Syncing** (`initial_syncing`), **Syncing** (`syncing`), **One-time Syncing** (`manual_syncing`), or **Normal** (`normal`) state can be stopped. When a replication pair is stopped, it enters the Stopped (`stopped`) state. The secondary disk rolls back to the point in time when the last async replication was complete and drops all the data that is being replicated from the primary disk.
     *
     * @param request - StopDiskReplicaPairRequest
     *
     * @returns StopDiskReplicaPairResponse
     *
     * @param StopDiskReplicaPairRequest $request
     *
     * @return StopDiskReplicaPairResponse
     */
    public function stopDiskReplicaPair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDiskReplicaPairWithOptions($request, $runtime);
    }

    /**
     * Binds tags to the specified Elastic Block Storage (EBS) resources.
     *
     * @remarks
     * ## Operation description
     * Before binding tags, Alibaba Cloud verifies the number of existing tags on the resource. If the limit is exceeded, an error message is returned. For more information, see [Limits](https://help.aliyun.com/document_detail/25412.html).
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
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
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
            'action' => 'TagResources',
            'version' => '2021-07-30',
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
     * Binds tags to the specified Elastic Block Storage (EBS) resources.
     *
     * @remarks
     * ## Operation description
     * Before binding tags, Alibaba Cloud verifies the number of existing tags on the resource. If the limit is exceeded, an error message is returned. For more information, see [Limits](https://help.aliyun.com/document_detail/25412.html).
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
     * Unbind disks from a enterprise-level snapshot policy.
     *
     * @param request - UnbindEnterpriseSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindEnterpriseSnapshotPolicyResponse
     *
     * @param UnbindEnterpriseSnapshotPolicyRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return UnbindEnterpriseSnapshotPolicyResponse
     */
    public function unbindEnterpriseSnapshotPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diskTargets) {
            @$query['DiskTargets'] = $request->diskTargets;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindEnterpriseSnapshotPolicy',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindEnterpriseSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbind disks from a enterprise-level snapshot policy.
     *
     * @param request - UnbindEnterpriseSnapshotPolicyRequest
     *
     * @returns UnbindEnterpriseSnapshotPolicyResponse
     *
     * @param UnbindEnterpriseSnapshotPolicyRequest $request
     *
     * @return UnbindEnterpriseSnapshotPolicyResponse
     */
    public function unbindEnterpriseSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindEnterpriseSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Removes tags from the specified Elastic Block Storage (EBS) resources.
     *
     * @remarks
     * ## Operation description
     * - You can remove up to 20 tags at a time.
     * - If a tag is not bound to any instances after it is removed, the tag is deleted.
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

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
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
            'version' => '2021-07-30',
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
     * Removes tags from the specified Elastic Block Storage (EBS) resources.
     *
     * @remarks
     * ## Operation description
     * - You can remove up to 20 tags at a time.
     * - If a tag is not bound to any instances after it is removed, the tag is deleted.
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
     * Updates the attributes of a DiskPool instance and triggers a specification change order. Currently, only capacity changes are supported.
     *
     * @param request - UpdateDiskPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDiskPoolResponse
     *
     * @param UpdateDiskPoolRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateDiskPoolResponse
     */
    public function updateDiskPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->capacityGb) {
            @$query['CapacityGb'] = $request->capacityGb;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->diskPoolId) {
            @$query['DiskPoolId'] = $request->diskPoolId;
        }

        if (null !== $request->modifyType) {
            @$query['ModifyType'] = $request->modifyType;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDiskPool',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDiskPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a DiskPool instance and triggers a specification change order. Currently, only capacity changes are supported.
     *
     * @param request - UpdateDiskPoolRequest
     *
     * @returns UpdateDiskPoolResponse
     *
     * @param UpdateDiskPoolRequest $request
     *
     * @return UpdateDiskPoolResponse
     */
    public function updateDiskPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDiskPoolWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration of an enterprise-level snapshot policy.
     *
     * @param tmpReq - UpdateEnterpriseSnapshotPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEnterpriseSnapshotPolicyResponse
     *
     * @param UpdateEnterpriseSnapshotPolicyRequest $tmpReq
     * @param RuntimeOptions                        $runtime
     *
     * @return UpdateEnterpriseSnapshotPolicyResponse
     */
    public function updateEnterpriseSnapshotPolicyWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateEnterpriseSnapshotPolicyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->crossRegionCopyInfo) {
            $request->crossRegionCopyInfoShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->crossRegionCopyInfo, 'CrossRegionCopyInfo', 'json');
        }

        if (null !== $tmpReq->retainRule) {
            $request->retainRuleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->retainRule, 'RetainRule', 'json');
        }

        if (null !== $tmpReq->schedule) {
            $request->scheduleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->schedule, 'Schedule', 'json');
        }

        if (null !== $tmpReq->specialRetainRules) {
            $request->specialRetainRulesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->specialRetainRules, 'SpecialRetainRules', 'json');
        }

        if (null !== $tmpReq->storageRule) {
            $request->storageRuleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->storageRule, 'StorageRule', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->crossRegionCopyInfoShrink) {
            @$query['CrossRegionCopyInfo'] = $request->crossRegionCopyInfoShrink;
        }

        if (null !== $request->desc) {
            @$query['Desc'] = $request->desc;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->retainRuleShrink) {
            @$query['RetainRule'] = $request->retainRuleShrink;
        }

        if (null !== $request->scheduleShrink) {
            @$query['Schedule'] = $request->scheduleShrink;
        }

        if (null !== $request->specialRetainRulesShrink) {
            @$query['SpecialRetainRules'] = $request->specialRetainRulesShrink;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->storageRuleShrink) {
            @$query['StorageRule'] = $request->storageRuleShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateEnterpriseSnapshotPolicy',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateEnterpriseSnapshotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration of an enterprise-level snapshot policy.
     *
     * @param request - UpdateEnterpriseSnapshotPolicyRequest
     *
     * @returns UpdateEnterpriseSnapshotPolicyResponse
     *
     * @param UpdateEnterpriseSnapshotPolicyRequest $request
     *
     * @return UpdateEnterpriseSnapshotPolicyResponse
     */
    public function updateEnterpriseSnapshotPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateEnterpriseSnapshotPolicyWithOptions($request, $runtime);
    }

    /**
     * Updates the attributes of a solution instance.
     *
     * @param request - UpdateSolutionInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSolutionInstanceAttributeResponse
     *
     * @param UpdateSolutionInstanceAttributeRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return UpdateSolutionInstanceAttributeResponse
     */
    public function updateSolutionInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->solutionInstanceId) {
            @$query['SolutionInstanceId'] = $request->solutionInstanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateSolutionInstanceAttribute',
            'version' => '2021-07-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSolutionInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a solution instance.
     *
     * @param request - UpdateSolutionInstanceAttributeRequest
     *
     * @returns UpdateSolutionInstanceAttributeResponse
     *
     * @param UpdateSolutionInstanceAttributeRequest $request
     *
     * @return UpdateSolutionInstanceAttributeResponse
     */
    public function updateSolutionInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSolutionInstanceAttributeWithOptions($request, $runtime);
    }
}
