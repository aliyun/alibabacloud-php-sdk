<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Hdr\V20170925\Models\AddProtectionEntitiesIntoGroupRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\AddProtectionEntitiesIntoGroupResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ChangeRecoveryPointRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ChangeRecoveryPointResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CommitFailoverRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CommitFailoverResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateDrSitePairRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateDrSitePairResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateNetworkMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateNetworkMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateProtectionGroupRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateProtectionGroupResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateRecoveryPlanRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateRecoveryPlanResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateSecurityGroupMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateSecurityGroupMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateSitePairRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateSitePairResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateZoneMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\CreateZoneMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteDrSitePairRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteDrSitePairResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteNetworkMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteNetworkMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteProtectionGroupRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteProtectionGroupResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteRecoveryPlanRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteRecoveryPlanResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteSecurityGroupMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteSecurityGroupMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteSitePairRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteSitePairResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteZoneMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DeleteZoneMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeAvailableInstanceTypesRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeAvailableInstanceTypesResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeInfrastructuresRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeInfrastructuresResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeNetworkMappingsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeNetworkMappingsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionGroupsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionGroupsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPlanRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPlanResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPlansRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPlansResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPointsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPointsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeServerRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeServerResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeServersRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeServersResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairSecurityGroupMappingsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairSecurityGroupMappingsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairStatisticsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairStatisticsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSiteRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSiteResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSummaryResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeTaskRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeTaskResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeTasksRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeTasksResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeZoneMappingsRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeZoneMappingsResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DisableReplicationRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DisableReplicationResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\EnableReplicationRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\EnableReplicationResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\FailbackRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\FailbackResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ForcedFailoverRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ForcedFailoverResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\RegisterServersRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\RegisterServersResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\RemoveProtectionEntitiesFromGroupRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\RemoveProtectionEntitiesFromGroupResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ReversedDisableReplicationRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ReversedDisableReplicationResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ReversedEnableReplicationRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ReversedEnableReplicationResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ReversedRegisterServerRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\ReversedRegisterServerResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\TestCleanupRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\TestCleanupResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\TestFailoverRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\TestFailoverResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\TriggerReversedRegisterRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\TriggerReversedRegisterResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UnregisterServerRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UnregisterServerResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateDrSitePairRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateDrSitePairResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateNetworkMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateNetworkMappingResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateProtectionGroupRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateProtectionGroupResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateRecoveryPlanRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateRecoveryPlanResponse;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateSecurityGroupMappingRequest;
use AlibabaCloud\SDK\Hdr\V20170925\Models\UpdateSecurityGroupMappingResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Hdr extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'hdr';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('hdr', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds instances to a protection group.
     *
     * @param request - AddProtectionEntitiesIntoGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddProtectionEntitiesIntoGroupResponse
     *
     * @param AddProtectionEntitiesIntoGroupRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return AddProtectionEntitiesIntoGroupResponse
     */
    public function addProtectionEntitiesIntoGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentPort) {
            @$body['AgentPort'] = $request->agentPort;
        }

        if (null !== $request->deletionProtection) {
            @$body['DeletionProtection'] = $request->deletionProtection;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceIds) {
            @$body['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->storageSetId) {
            @$body['StorageSetId'] = $request->storageSetId;
        }

        if (null !== $request->storageSetPartitionNumber) {
            @$body['StorageSetPartitionNumber'] = $request->storageSetPartitionNumber;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddProtectionEntitiesIntoGroup',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddProtectionEntitiesIntoGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds instances to a protection group.
     *
     * @param request - AddProtectionEntitiesIntoGroupRequest
     *
     * @returns AddProtectionEntitiesIntoGroupResponse
     *
     * @param AddProtectionEntitiesIntoGroupRequest $request
     *
     * @return AddProtectionEntitiesIntoGroupResponse
     */
    public function addProtectionEntitiesIntoGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addProtectionEntitiesIntoGroupWithOptions($request, $runtime);
    }

    /**
     * Replaces the recovery point.
     *
     * @param request - ChangeRecoveryPointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeRecoveryPointResponse
     *
     * @param ChangeRecoveryPointRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ChangeRecoveryPointResponse
     */
    public function changeRecoveryPointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipAddressId) {
            @$query['EipAddressId'] = $request->eipAddressId;
        }

        if (null !== $request->recoveryCpu) {
            @$query['RecoveryCpu'] = $request->recoveryCpu;
        }

        if (null !== $request->recoveryEssdPerformanceLevel) {
            @$query['RecoveryEssdPerformanceLevel'] = $request->recoveryEssdPerformanceLevel;
        }

        if (null !== $request->recoveryInstanceName) {
            @$query['RecoveryInstanceName'] = $request->recoveryInstanceName;
        }

        if (null !== $request->recoveryInstanceType) {
            @$query['RecoveryInstanceType'] = $request->recoveryInstanceType;
        }

        if (null !== $request->recoveryIpAddress) {
            @$query['RecoveryIpAddress'] = $request->recoveryIpAddress;
        }

        if (null !== $request->recoveryMemory) {
            @$query['RecoveryMemory'] = $request->recoveryMemory;
        }

        if (null !== $request->recoveryNetwork) {
            @$query['RecoveryNetwork'] = $request->recoveryNetwork;
        }

        if (null !== $request->recoveryPointId) {
            @$query['RecoveryPointId'] = $request->recoveryPointId;
        }

        if (null !== $request->recoveryPointTime) {
            @$query['RecoveryPointTime'] = $request->recoveryPointTime;
        }

        if (null !== $request->recoveryPostScriptContent) {
            @$query['RecoveryPostScriptContent'] = $request->recoveryPostScriptContent;
        }

        if (null !== $request->recoveryPostScriptType) {
            @$query['RecoveryPostScriptType'] = $request->recoveryPostScriptType;
        }

        if (null !== $request->recoveryReserveIp) {
            @$query['RecoveryReserveIp'] = $request->recoveryReserveIp;
        }

        if (null !== $request->recoveryUseDhcp) {
            @$query['RecoveryUseDhcp'] = $request->recoveryUseDhcp;
        }

        if (null !== $request->recoveryUseEssd) {
            @$query['RecoveryUseEssd'] = $request->recoveryUseEssd;
        }

        if (null !== $request->recoveryUseSsd) {
            @$query['RecoveryUseSsd'] = $request->recoveryUseSsd;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeRecoveryPoint',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeRecoveryPointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Replaces the recovery point.
     *
     * @param request - ChangeRecoveryPointRequest
     *
     * @returns ChangeRecoveryPointResponse
     *
     * @param ChangeRecoveryPointRequest $request
     *
     * @return ChangeRecoveryPointResponse
     */
    public function changeRecoveryPoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeRecoveryPointWithOptions($request, $runtime);
    }

    /**
     * Confirms a failover.
     *
     * @param request - CommitFailoverRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CommitFailoverResponse
     *
     * @param CommitFailoverRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CommitFailoverResponse
     */
    public function commitFailoverWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CommitFailover',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CommitFailoverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Confirms a failover.
     *
     * @param request - CommitFailoverRequest
     *
     * @returns CommitFailoverResponse
     *
     * @param CommitFailoverRequest $request
     *
     * @return CommitFailoverResponse
     */
    public function commitFailover($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->commitFailoverWithOptions($request, $runtime);
    }

    /**
     * Creates a site pair.
     *
     * @param request - CreateDrSitePairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDrSitePairResponse
     *
     * @param CreateDrSitePairRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDrSitePairResponse
     */
    public function createDrSitePairWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoCreateDrVpc) {
            @$body['AutoCreateDrVpc'] = $request->autoCreateDrVpc;
        }

        if (null !== $request->primarySiteCloudId) {
            @$body['PrimarySiteCloudId'] = $request->primarySiteCloudId;
        }

        if (null !== $request->primarySiteName) {
            @$body['PrimarySiteName'] = $request->primarySiteName;
        }

        if (null !== $request->primarySiteRegionId) {
            @$body['PrimarySiteRegionId'] = $request->primarySiteRegionId;
        }

        if (null !== $request->primarySiteType) {
            @$body['PrimarySiteType'] = $request->primarySiteType;
        }

        if (null !== $request->primarySiteVpcId) {
            @$body['PrimarySiteVpcId'] = $request->primarySiteVpcId;
        }

        if (null !== $request->primarySiteZoneId) {
            @$body['PrimarySiteZoneId'] = $request->primarySiteZoneId;
        }

        if (null !== $request->replicationType) {
            @$body['ReplicationType'] = $request->replicationType;
        }

        if (null !== $request->secondarySiteCloudId) {
            @$body['SecondarySiteCloudId'] = $request->secondarySiteCloudId;
        }

        if (null !== $request->secondarySiteName) {
            @$body['SecondarySiteName'] = $request->secondarySiteName;
        }

        if (null !== $request->secondarySiteRegionId) {
            @$body['SecondarySiteRegionId'] = $request->secondarySiteRegionId;
        }

        if (null !== $request->secondarySiteType) {
            @$body['SecondarySiteType'] = $request->secondarySiteType;
        }

        if (null !== $request->secondarySiteVpcId) {
            @$body['SecondarySiteVpcId'] = $request->secondarySiteVpcId;
        }

        if (null !== $request->secondarySiteZoneId) {
            @$body['SecondarySiteZoneId'] = $request->secondarySiteZoneId;
        }

        if (null !== $request->sitePairType) {
            @$body['SitePairType'] = $request->sitePairType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDrSitePair',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDrSitePairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a site pair.
     *
     * @param request - CreateDrSitePairRequest
     *
     * @returns CreateDrSitePairResponse
     *
     * @param CreateDrSitePairRequest $request
     *
     * @return CreateDrSitePairResponse
     */
    public function createDrSitePair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDrSitePairWithOptions($request, $runtime);
    }

    /**
     * Creates a network mapping.
     *
     * @param request - CreateNetworkMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkMappingResponse
     *
     * @param CreateNetworkMappingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateNetworkMappingResponse
     */
    public function createNetworkMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->primaryInfrastructureId) {
            @$body['PrimaryInfrastructureId'] = $request->primaryInfrastructureId;
        }

        if (null !== $request->primaryNetworkId) {
            @$body['PrimaryNetworkId'] = $request->primaryNetworkId;
        }

        if (null !== $request->secondaryInfrastructureId) {
            @$body['SecondaryInfrastructureId'] = $request->secondaryInfrastructureId;
        }

        if (null !== $request->secondaryNetworkId) {
            @$body['SecondaryNetworkId'] = $request->secondaryNetworkId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        if (null !== $request->zoneMappingId) {
            @$body['ZoneMappingId'] = $request->zoneMappingId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetworkMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a network mapping.
     *
     * @param request - CreateNetworkMappingRequest
     *
     * @returns CreateNetworkMappingResponse
     *
     * @param CreateNetworkMappingRequest $request
     *
     * @return CreateNetworkMappingResponse
     */
    public function createNetworkMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetworkMappingWithOptions($request, $runtime);
    }

    /**
     * Create a protection group.
     *
     * @param request - CreateProtectionGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateProtectionGroupResponse
     *
     * @param CreateProtectionGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateProtectionGroupResponse
     */
    public function createProtectionGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->drStorageSetId) {
            @$body['DrStorageSetId'] = $request->drStorageSetId;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->primaryInfrastructureId) {
            @$body['PrimaryInfrastructureId'] = $request->primaryInfrastructureId;
        }

        if (null !== $request->primaryZoneId) {
            @$body['PrimaryZoneId'] = $request->primaryZoneId;
        }

        if (null !== $request->productStorageSetId) {
            @$body['ProductStorageSetId'] = $request->productStorageSetId;
        }

        if (null !== $request->replicaBandwidth) {
            @$body['ReplicaBandwidth'] = $request->replicaBandwidth;
        }

        if (null !== $request->rpo) {
            @$body['Rpo'] = $request->rpo;
        }

        if (null !== $request->secondaryInfrastructureId) {
            @$body['SecondaryInfrastructureId'] = $request->secondaryInfrastructureId;
        }

        if (null !== $request->secondaryZoneId) {
            @$body['SecondaryZoneId'] = $request->secondaryZoneId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateProtectionGroup',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateProtectionGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Create a protection group.
     *
     * @param request - CreateProtectionGroupRequest
     *
     * @returns CreateProtectionGroupResponse
     *
     * @param CreateProtectionGroupRequest $request
     *
     * @return CreateProtectionGroupResponse
     */
    public function createProtectionGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createProtectionGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a recovery plan.
     *
     * @param request - CreateRecoveryPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRecoveryPlanResponse
     *
     * @param CreateRecoveryPlanRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateRecoveryPlanResponse
     */
    public function createRecoveryPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRecoveryPlan',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRecoveryPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a recovery plan.
     *
     * @param request - CreateRecoveryPlanRequest
     *
     * @returns CreateRecoveryPlanResponse
     *
     * @param CreateRecoveryPlanRequest $request
     *
     * @return CreateRecoveryPlanResponse
     */
    public function createRecoveryPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRecoveryPlanWithOptions($request, $runtime);
    }

    /**
     * Creates a security group mapping.
     *
     * @param request - CreateSecurityGroupMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSecurityGroupMappingResponse
     *
     * @param CreateSecurityGroupMappingRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateSecurityGroupMappingResponse
     */
    public function createSecurityGroupMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoCreateSecurityGroup) {
            @$body['AutoCreateSecurityGroup'] = $request->autoCreateSecurityGroup;
        }

        if (null !== $request->autoSyncRule) {
            @$body['AutoSyncRule'] = $request->autoSyncRule;
        }

        if (null !== $request->createSecurityGroupName) {
            @$body['CreateSecurityGroupName'] = $request->createSecurityGroupName;
        }

        if (null !== $request->primaryInfrastructureId) {
            @$body['PrimaryInfrastructureId'] = $request->primaryInfrastructureId;
        }

        if (null !== $request->primarySecurityGroupId) {
            @$body['PrimarySecurityGroupId'] = $request->primarySecurityGroupId;
        }

        if (null !== $request->secondaryInfrastructureId) {
            @$body['SecondaryInfrastructureId'] = $request->secondaryInfrastructureId;
        }

        if (null !== $request->secondarySecurityGroupId) {
            @$body['SecondarySecurityGroupId'] = $request->secondarySecurityGroupId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        if (null !== $request->zoneMappingId) {
            @$body['ZoneMappingId'] = $request->zoneMappingId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSecurityGroupMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSecurityGroupMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a security group mapping.
     *
     * @param request - CreateSecurityGroupMappingRequest
     *
     * @returns CreateSecurityGroupMappingResponse
     *
     * @param CreateSecurityGroupMappingRequest $request
     *
     * @return CreateSecurityGroupMappingResponse
     */
    public function createSecurityGroupMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSecurityGroupMappingWithOptions($request, $runtime);
    }

    /**
     * Creates a disaster recovery site pair.
     *
     * @param request - CreateSitePairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSitePairResponse
     *
     * @param CreateSitePairRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateSitePairResponse
     */
    public function createSitePairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->primarySiteName) {
            @$query['PrimarySiteName'] = $request->primarySiteName;
        }

        if (null !== $request->primarySiteRegionId) {
            @$query['PrimarySiteRegionId'] = $request->primarySiteRegionId;
        }

        if (null !== $request->primarySiteType) {
            @$query['PrimarySiteType'] = $request->primarySiteType;
        }

        if (null !== $request->primarySiteVpcId) {
            @$query['PrimarySiteVpcId'] = $request->primarySiteVpcId;
        }

        if (null !== $request->primarySiteZoneId) {
            @$query['PrimarySiteZoneId'] = $request->primarySiteZoneId;
        }

        if (null !== $request->secondarySiteName) {
            @$query['SecondarySiteName'] = $request->secondarySiteName;
        }

        if (null !== $request->secondarySiteRegionId) {
            @$query['SecondarySiteRegionId'] = $request->secondarySiteRegionId;
        }

        if (null !== $request->secondarySiteType) {
            @$query['SecondarySiteType'] = $request->secondarySiteType;
        }

        if (null !== $request->secondarySiteVpcId) {
            @$query['SecondarySiteVpcId'] = $request->secondarySiteVpcId;
        }

        if (null !== $request->secondarySiteZoneId) {
            @$query['SecondarySiteZoneId'] = $request->secondarySiteZoneId;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->sitePairType) {
            @$query['SitePairType'] = $request->sitePairType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSitePair',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSitePairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a disaster recovery site pair.
     *
     * @param request - CreateSitePairRequest
     *
     * @returns CreateSitePairResponse
     *
     * @param CreateSitePairRequest $request
     *
     * @return CreateSitePairResponse
     */
    public function createSitePair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSitePairWithOptions($request, $runtime);
    }

    /**
     * Creates a zone mapping.
     *
     * @param request - CreateZoneMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateZoneMappingResponse
     *
     * @param CreateZoneMappingRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateZoneMappingResponse
     */
    public function createZoneMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->primaryZoneId) {
            @$body['PrimaryZoneId'] = $request->primaryZoneId;
        }

        if (null !== $request->secondaryZoneId) {
            @$body['SecondaryZoneId'] = $request->secondaryZoneId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateZoneMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateZoneMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a zone mapping.
     *
     * @param request - CreateZoneMappingRequest
     *
     * @returns CreateZoneMappingResponse
     *
     * @param CreateZoneMappingRequest $request
     *
     * @return CreateZoneMappingResponse
     */
    public function createZoneMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createZoneMappingWithOptions($request, $runtime);
    }

    /**
     * Deletes a site pair.
     *
     * @param request - DeleteDrSitePairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDrSitePairResponse
     *
     * @param DeleteDrSitePairRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteDrSitePairResponse
     */
    public function deleteDrSitePairWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDrSitePair',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDrSitePairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a site pair.
     *
     * @param request - DeleteDrSitePairRequest
     *
     * @returns DeleteDrSitePairResponse
     *
     * @param DeleteDrSitePairRequest $request
     *
     * @return DeleteDrSitePairResponse
     */
    public function deleteDrSitePair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDrSitePairWithOptions($request, $runtime);
    }

    /**
     * Deletes a network mapping.
     *
     * @param request - DeleteNetworkMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNetworkMappingResponse
     *
     * @param DeleteNetworkMappingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteNetworkMappingResponse
     */
    public function deleteNetworkMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->networkMappingId) {
            @$body['NetworkMappingId'] = $request->networkMappingId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNetworkMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNetworkMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a network mapping.
     *
     * @param request - DeleteNetworkMappingRequest
     *
     * @returns DeleteNetworkMappingResponse
     *
     * @param DeleteNetworkMappingRequest $request
     *
     * @return DeleteNetworkMappingResponse
     */
    public function deleteNetworkMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNetworkMappingWithOptions($request, $runtime);
    }

    /**
     * Deletes a protection group.
     *
     * @param request - DeleteProtectionGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteProtectionGroupResponse
     *
     * @param DeleteProtectionGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteProtectionGroupResponse
     */
    public function deleteProtectionGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteProtectionGroup',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteProtectionGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a protection group.
     *
     * @param request - DeleteProtectionGroupRequest
     *
     * @returns DeleteProtectionGroupResponse
     *
     * @param DeleteProtectionGroupRequest $request
     *
     * @return DeleteProtectionGroupResponse
     */
    public function deleteProtectionGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteProtectionGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified recovery plan based on the recovery plan ID.
     *
     * @param request - DeleteRecoveryPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRecoveryPlanResponse
     *
     * @param DeleteRecoveryPlanRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteRecoveryPlanResponse
     */
    public function deleteRecoveryPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->recoveryPlanId) {
            @$query['RecoveryPlanId'] = $request->recoveryPlanId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRecoveryPlan',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRecoveryPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified recovery plan based on the recovery plan ID.
     *
     * @param request - DeleteRecoveryPlanRequest
     *
     * @returns DeleteRecoveryPlanResponse
     *
     * @param DeleteRecoveryPlanRequest $request
     *
     * @return DeleteRecoveryPlanResponse
     */
    public function deleteRecoveryPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRecoveryPlanWithOptions($request, $runtime);
    }

    /**
     * Deletes a security group mapping.
     *
     * @param request - DeleteSecurityGroupMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSecurityGroupMappingResponse
     *
     * @param DeleteSecurityGroupMappingRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteSecurityGroupMappingResponse
     */
    public function deleteSecurityGroupMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->securityGroupMappingId) {
            @$body['SecurityGroupMappingId'] = $request->securityGroupMappingId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteSecurityGroupMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSecurityGroupMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a security group mapping.
     *
     * @param request - DeleteSecurityGroupMappingRequest
     *
     * @returns DeleteSecurityGroupMappingResponse
     *
     * @param DeleteSecurityGroupMappingRequest $request
     *
     * @return DeleteSecurityGroupMappingResponse
     */
    public function deleteSecurityGroupMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSecurityGroupMappingWithOptions($request, $runtime);
    }

    /**
     * Deletes a site pair.
     *
     * @param request - DeleteSitePairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSitePairResponse
     *
     * @param DeleteSitePairRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteSitePairResponse
     */
    public function deleteSitePairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSitePair',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSitePairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a site pair.
     *
     * @param request - DeleteSitePairRequest
     *
     * @returns DeleteSitePairResponse
     *
     * @param DeleteSitePairRequest $request
     *
     * @return DeleteSitePairResponse
     */
    public function deleteSitePair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSitePairWithOptions($request, $runtime);
    }

    /**
     * Deletes a zone mapping.
     *
     * @param request - DeleteZoneMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteZoneMappingResponse
     *
     * @param DeleteZoneMappingRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteZoneMappingResponse
     */
    public function deleteZoneMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->zoneMappingId) {
            @$body['ZoneMappingId'] = $request->zoneMappingId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteZoneMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteZoneMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a zone mapping.
     *
     * @param request - DeleteZoneMappingRequest
     *
     * @returns DeleteZoneMappingResponse
     *
     * @param DeleteZoneMappingRequest $request
     *
     * @return DeleteZoneMappingResponse
     */
    public function deleteZoneMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteZoneMappingWithOptions($request, $runtime);
    }

    /**
     * Queries the available instance types for scenarios such as disaster recovery drills, failover, and failback.
     *
     * @param request - DescribeAvailableInstanceTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAvailableInstanceTypesResponse
     *
     * @param DescribeAvailableInstanceTypesRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeAvailableInstanceTypesResponse
     */
    public function describeAvailableInstanceTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chargeType) {
            @$query['ChargeType'] = $request->chargeType;
        }

        if (null !== $request->diskType) {
            @$query['DiskType'] = $request->diskType;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->ioOptimized) {
            @$query['IoOptimized'] = $request->ioOptimized;
        }

        if (null !== $request->network) {
            @$query['Network'] = $request->network;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->userClient) {
            @$query['UserClient'] = $request->userClient;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAvailableInstanceTypes',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAvailableInstanceTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the available instance types for scenarios such as disaster recovery drills, failover, and failback.
     *
     * @param request - DescribeAvailableInstanceTypesRequest
     *
     * @returns DescribeAvailableInstanceTypesResponse
     *
     * @param DescribeAvailableInstanceTypesRequest $request
     *
     * @return DescribeAvailableInstanceTypesResponse
     */
    public function describeAvailableInstanceTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAvailableInstanceTypesWithOptions($request, $runtime);
    }

    /**
     * Queries the disaster recovery site pairs.
     *
     * @param request - DescribeDrSitePairsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDrSitePairsResponse
     *
     * @param DescribeDrSitePairsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeDrSitePairsResponse
     */
    public function describeDrSitePairsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sitePairIds) {
            @$body['SitePairIds'] = $request->sitePairIds;
        }

        if (null !== $request->sitePairType) {
            @$body['SitePairType'] = $request->sitePairType;
        }

        if (null !== $request->statistics) {
            @$body['Statistics'] = $request->statistics;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeDrSitePairs',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDrSitePairsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the disaster recovery site pairs.
     *
     * @param request - DescribeDrSitePairsRequest
     *
     * @returns DescribeDrSitePairsResponse
     *
     * @param DescribeDrSitePairsRequest $request
     *
     * @return DescribeDrSitePairsResponse
     */
    public function describeDrSitePairs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDrSitePairsWithOptions($request, $runtime);
    }

    /**
     * Queries the site infrastructure information. Hybrid Disaster Recovery supports IDC-to-cloud disaster recovery, cross-region disaster recovery, and cross-zone disaster recovery. The infrastructure used by sites varies across scenarios. For example, the source site for IDC-to-cloud disaster recovery may use physical servers or vCenter as the infrastructure, whereas cross-region and cross-zone disaster recovery primarily use Alibaba Cloud as the infrastructure.
     *
     * @param request - DescribeInfrastructuresRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInfrastructuresResponse
     *
     * @param DescribeInfrastructuresRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeInfrastructuresResponse
     */
    public function describeInfrastructuresWithOptions($request, $runtime)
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

        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeInfrastructures',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInfrastructuresResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the site infrastructure information. Hybrid Disaster Recovery supports IDC-to-cloud disaster recovery, cross-region disaster recovery, and cross-zone disaster recovery. The infrastructure used by sites varies across scenarios. For example, the source site for IDC-to-cloud disaster recovery may use physical servers or vCenter as the infrastructure, whereas cross-region and cross-zone disaster recovery primarily use Alibaba Cloud as the infrastructure.
     *
     * @param request - DescribeInfrastructuresRequest
     *
     * @returns DescribeInfrastructuresResponse
     *
     * @param DescribeInfrastructuresRequest $request
     *
     * @return DescribeInfrastructuresResponse
     */
    public function describeInfrastructures($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInfrastructuresWithOptions($request, $runtime);
    }

    /**
     * Queries the network mappings.
     *
     * @param request - DescribeNetworkMappingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNetworkMappingsResponse
     *
     * @param DescribeNetworkMappingsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeNetworkMappingsResponse
     */
    public function describeNetworkMappingsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->networkMappingId) {
            @$body['NetworkMappingId'] = $request->networkMappingId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        if (null !== $request->zoneMappingId) {
            @$body['ZoneMappingId'] = $request->zoneMappingId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeNetworkMappings',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNetworkMappingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the network mappings.
     *
     * @param request - DescribeNetworkMappingsRequest
     *
     * @returns DescribeNetworkMappingsResponse
     *
     * @param DescribeNetworkMappingsRequest $request
     *
     * @return DescribeNetworkMappingsResponse
     */
    public function describeNetworkMappings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNetworkMappingsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of protected instances.
     *
     * @deprecated openAPI DescribeProtectionEntities is deprecated, please use hdr::2017-09-25::DescribeProtectionInstances instead
     *
     * @param request - DescribeProtectionEntitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProtectionEntitiesResponse
     *
     * @param DescribeProtectionEntitiesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeProtectionEntitiesResponse
     */
    public function describeProtectionEntitiesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$body['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceName) {
            @$body['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->protectionInstanceId) {
            @$body['ProtectionInstanceId'] = $request->protectionInstanceId;
        }

        if (null !== $request->statuses) {
            @$body['Statuses'] = $request->statuses;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeProtectionEntities',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeProtectionEntitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries a list of protected instances.
     *
     * @deprecated openAPI DescribeProtectionEntities is deprecated, please use hdr::2017-09-25::DescribeProtectionInstances instead
     *
     * @param request - DescribeProtectionEntitiesRequest
     *
     * @returns DescribeProtectionEntitiesResponse
     *
     * @param DescribeProtectionEntitiesRequest $request
     *
     * @return DescribeProtectionEntitiesResponse
     */
    public function describeProtectionEntities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeProtectionEntitiesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of protection groups.
     *
     * @param request - DescribeProtectionGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProtectionGroupsResponse
     *
     * @param DescribeProtectionGroupsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeProtectionGroupsResponse
     */
    public function describeProtectionGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->directions) {
            @$body['Directions'] = $request->directions;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$body['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->remoteCloudId) {
            @$body['RemoteCloudId'] = $request->remoteCloudId;
        }

        if (null !== $request->replicationTypes) {
            @$body['ReplicationTypes'] = $request->replicationTypes;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->sitePairTypes) {
            @$body['SitePairTypes'] = $request->sitePairTypes;
        }

        if (null !== $request->statuses) {
            @$body['Statuses'] = $request->statuses;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeProtectionGroups',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeProtectionGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of protection groups.
     *
     * @param request - DescribeProtectionGroupsRequest
     *
     * @returns DescribeProtectionGroupsResponse
     *
     * @param DescribeProtectionGroupsRequest $request
     *
     * @return DescribeProtectionGroupsResponse
     */
    public function describeProtectionGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeProtectionGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a recovery plan.
     *
     * @param request - DescribeRecoveryPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRecoveryPlanResponse
     *
     * @param DescribeRecoveryPlanRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeRecoveryPlanResponse
     */
    public function describeRecoveryPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->recoveryPlanId) {
            @$query['RecoveryPlanId'] = $request->recoveryPlanId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRecoveryPlan',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRecoveryPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a recovery plan.
     *
     * @param request - DescribeRecoveryPlanRequest
     *
     * @returns DescribeRecoveryPlanResponse
     *
     * @param DescribeRecoveryPlanRequest $request
     *
     * @return DescribeRecoveryPlanResponse
     */
    public function describeRecoveryPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRecoveryPlanWithOptions($request, $runtime);
    }

    /**
     * Queries the recovery plans in a site pair.
     *
     * @param request - DescribeRecoveryPlansRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRecoveryPlansResponse
     *
     * @param DescribeRecoveryPlansRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeRecoveryPlansResponse
     */
    public function describeRecoveryPlansWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRecoveryPlans',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRecoveryPlansResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the recovery plans in a site pair.
     *
     * @param request - DescribeRecoveryPlansRequest
     *
     * @returns DescribeRecoveryPlansResponse
     *
     * @param DescribeRecoveryPlansRequest $request
     *
     * @return DescribeRecoveryPlansResponse
     */
    public function describeRecoveryPlans($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRecoveryPlansWithOptions($request, $runtime);
    }

    /**
     * Queries available recovery points.
     *
     * @param request - DescribeRecoveryPointsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRecoveryPointsResponse
     *
     * @param DescribeRecoveryPointsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeRecoveryPointsResponse
     */
    public function describeRecoveryPointsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRecoveryPoints',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRecoveryPointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries available recovery points.
     *
     * @param request - DescribeRecoveryPointsRequest
     *
     * @returns DescribeRecoveryPointsResponse
     *
     * @param DescribeRecoveryPointsRequest $request
     *
     * @return DescribeRecoveryPointsResponse
     */
    public function describeRecoveryPoints($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRecoveryPointsWithOptions($request, $runtime);
    }

    /**
     * Queries protected servers.
     *
     * @param request - DescribeServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServerResponse
     *
     * @param DescribeServerRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeServerResponse
     */
    public function describeServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeServer',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries protected servers.
     *
     * @param request - DescribeServerRequest
     *
     * @returns DescribeServerResponse
     *
     * @param DescribeServerRequest $request
     *
     * @return DescribeServerResponse
     */
    public function describeServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeServerWithOptions($request, $runtime);
    }

    /**
     * Queries protected servers.
     *
     * @param request - DescribeServersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeServersResponse
     *
     * @param DescribeServersRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeServersResponse
     */
    public function describeServersWithOptions($request, $runtime)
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

        if (null !== $request->serverIds) {
            @$query['ServerIds'] = $request->serverIds;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeServers',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries protected servers.
     *
     * @param request - DescribeServersRequest
     *
     * @returns DescribeServersResponse
     *
     * @param DescribeServersRequest $request
     *
     * @return DescribeServersResponse
     */
    public function describeServers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeServersWithOptions($request, $runtime);
    }

    /**
     * Queries the site information.
     *
     * @param request - DescribeSiteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteResponse
     *
     * @param DescribeSiteRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeSiteResponse
     */
    public function describeSiteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSite',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the site information.
     *
     * @param request - DescribeSiteRequest
     *
     * @returns DescribeSiteResponse
     *
     * @param DescribeSiteRequest $request
     *
     * @return DescribeSiteResponse
     */
    public function describeSite($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteWithOptions($request, $runtime);
    }

    /**
     * Queries site pair information.
     *
     * @param request - DescribeSitePairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSitePairResponse
     *
     * @param DescribeSitePairRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeSitePairResponse
     */
    public function describeSitePairWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSitePair',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSitePairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries site pair information.
     *
     * @param request - DescribeSitePairRequest
     *
     * @returns DescribeSitePairResponse
     *
     * @param DescribeSitePairRequest $request
     *
     * @return DescribeSitePairResponse
     */
    public function describeSitePair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSitePairWithOptions($request, $runtime);
    }

    /**
     * Queries the security group mappings of a site pair.
     *
     * @param request - DescribeSitePairSecurityGroupMappingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSitePairSecurityGroupMappingsResponse
     *
     * @param DescribeSitePairSecurityGroupMappingsRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeSitePairSecurityGroupMappingsResponse
     */
    public function describeSitePairSecurityGroupMappingsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->securityGroupMappingId) {
            @$body['SecurityGroupMappingId'] = $request->securityGroupMappingId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeSitePairSecurityGroupMappings',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSitePairSecurityGroupMappingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the security group mappings of a site pair.
     *
     * @param request - DescribeSitePairSecurityGroupMappingsRequest
     *
     * @returns DescribeSitePairSecurityGroupMappingsResponse
     *
     * @param DescribeSitePairSecurityGroupMappingsRequest $request
     *
     * @return DescribeSitePairSecurityGroupMappingsResponse
     */
    public function describeSitePairSecurityGroupMappings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSitePairSecurityGroupMappingsWithOptions($request, $runtime);
    }

    /**
     * Query performance statistics for a site.
     *
     * @param request - DescribeSitePairStatisticsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSitePairStatisticsResponse
     *
     * @param DescribeSitePairStatisticsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeSitePairStatisticsResponse
     */
    public function describeSitePairStatisticsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSitePairStatistics',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSitePairStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Query performance statistics for a site.
     *
     * @param request - DescribeSitePairStatisticsRequest
     *
     * @returns DescribeSitePairStatisticsResponse
     *
     * @param DescribeSitePairStatisticsRequest $request
     *
     * @return DescribeSitePairStatisticsResponse
     */
    public function describeSitePairStatistics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSitePairStatisticsWithOptions($request, $runtime);
    }

    /**
     * Query site pair information.
     *
     * @param request - DescribeSitePairsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSitePairsResponse
     *
     * @param DescribeSitePairsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeSitePairsResponse
     */
    public function describeSitePairsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sitePairType) {
            @$query['SitePairType'] = $request->sitePairType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSitePairs',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSitePairsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Query site pair information.
     *
     * @param request - DescribeSitePairsRequest
     *
     * @returns DescribeSitePairsResponse
     *
     * @param DescribeSitePairsRequest $request
     *
     * @return DescribeSitePairsResponse
     */
    public function describeSitePairs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSitePairsWithOptions($request, $runtime);
    }

    /**
     * Queries the overview information.
     *
     * @param request - DescribeSummaryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSummaryResponse
     *
     * @param DescribeSummaryRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeSummaryResponse
     */
    public function describeSummaryWithOptions($request, $runtime)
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
            'action' => 'DescribeSummary',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the overview information.
     *
     * @param request - DescribeSummaryRequest
     *
     * @returns DescribeSummaryResponse
     *
     * @param DescribeSummaryRequest $request
     *
     * @return DescribeSummaryResponse
     */
    public function describeSummary($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSummaryWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a specified task by task ID.
     *
     * @param request - DescribeTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTaskResponse
     *
     * @param DescribeTaskRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeTaskResponse
     */
    public function describeTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTask',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified task by task ID.
     *
     * @param request - DescribeTaskRequest
     *
     * @returns DescribeTaskResponse
     *
     * @param DescribeTaskRequest $request
     *
     * @return DescribeTaskResponse
     */
    public function describeTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTaskWithOptions($request, $runtime);
    }

    /**
     * Lists tasks.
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

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTasks',
            'version' => '2017-09-25',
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
     * Lists tasks.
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
     * Queries the list of zone mappings.
     *
     * @param request - DescribeZoneMappingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeZoneMappingsResponse
     *
     * @param DescribeZoneMappingsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeZoneMappingsResponse
     */
    public function describeZoneMappingsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        if (null !== $request->zoneMappingId) {
            @$body['ZoneMappingId'] = $request->zoneMappingId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeZoneMappings',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeZoneMappingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of zone mappings.
     *
     * @param request - DescribeZoneMappingsRequest
     *
     * @returns DescribeZoneMappingsResponse
     *
     * @param DescribeZoneMappingsRequest $request
     *
     * @return DescribeZoneMappingsResponse
     */
    public function describeZoneMappings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeZoneMappingsWithOptions($request, $runtime);
    }

    /**
     * Stop replication.
     *
     * @param request - DisableReplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableReplicationResponse
     *
     * @param DisableReplicationRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DisableReplicationResponse
     */
    public function disableReplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableReplication',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stop replication.
     *
     * @param request - DisableReplicationRequest
     *
     * @returns DisableReplicationResponse
     *
     * @param DisableReplicationRequest $request
     *
     * @return DisableReplicationResponse
     */
    public function disableReplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableReplicationWithOptions($request, $runtime);
    }

    /**
     * Starts replication.
     *
     * @param request - EnableReplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableReplicationResponse
     *
     * @param EnableReplicationRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return EnableReplicationResponse
     */
    public function enableReplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->crashConsistentPointPolicy) {
            @$query['CrashConsistentPointPolicy'] = $request->crashConsistentPointPolicy;
        }

        if (null !== $request->recoveryNetwork) {
            @$query['RecoveryNetwork'] = $request->recoveryNetwork;
        }

        if (null !== $request->replicationNetwork) {
            @$query['ReplicationNetwork'] = $request->replicationNetwork;
        }

        if (null !== $request->replicationUseEssd) {
            @$query['ReplicationUseEssd'] = $request->replicationUseEssd;
        }

        if (null !== $request->replicationUseSsd) {
            @$query['ReplicationUseSsd'] = $request->replicationUseSsd;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableReplication',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts replication.
     *
     * @param request - EnableReplicationRequest
     *
     * @returns EnableReplicationResponse
     *
     * @param EnableReplicationRequest $request
     *
     * @return EnableReplicationResponse
     */
    public function enableReplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableReplicationWithOptions($request, $runtime);
    }

    /**
     * Failback.
     *
     * @param request - FailbackRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FailbackResponse
     *
     * @param FailbackRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return FailbackResponse
     */
    public function failbackWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->recoveryCpu) {
            @$query['RecoveryCpu'] = $request->recoveryCpu;
        }

        if (null !== $request->recoveryInfrastructureId) {
            @$query['RecoveryInfrastructureId'] = $request->recoveryInfrastructureId;
        }

        if (null !== $request->recoveryInstanceName) {
            @$query['RecoveryInstanceName'] = $request->recoveryInstanceName;
        }

        if (null !== $request->recoveryInstanceType) {
            @$query['RecoveryInstanceType'] = $request->recoveryInstanceType;
        }

        if (null !== $request->recoveryIpAddress) {
            @$query['RecoveryIpAddress'] = $request->recoveryIpAddress;
        }

        if (null !== $request->recoveryMemory) {
            @$query['RecoveryMemory'] = $request->recoveryMemory;
        }

        if (null !== $request->recoveryNetwork) {
            @$query['RecoveryNetwork'] = $request->recoveryNetwork;
        }

        if (null !== $request->recoveryPointId) {
            @$query['RecoveryPointId'] = $request->recoveryPointId;
        }

        if (null !== $request->recoveryPostScriptContent) {
            @$query['RecoveryPostScriptContent'] = $request->recoveryPostScriptContent;
        }

        if (null !== $request->recoveryPostScriptType) {
            @$query['RecoveryPostScriptType'] = $request->recoveryPostScriptType;
        }

        if (null !== $request->recoveryReserveIp) {
            @$query['RecoveryReserveIp'] = $request->recoveryReserveIp;
        }

        if (null !== $request->recoveryUseDhcp) {
            @$query['RecoveryUseDhcp'] = $request->recoveryUseDhcp;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'Failback',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FailbackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Failback.
     *
     * @param request - FailbackRequest
     *
     * @returns FailbackResponse
     *
     * @param FailbackRequest $request
     *
     * @return FailbackResponse
     */
    public function failback($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->failbackWithOptions($request, $runtime);
    }

    /**
     * Performs a forced failover.
     *
     * @param request - ForcedFailoverRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ForcedFailoverResponse
     *
     * @param ForcedFailoverRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ForcedFailoverResponse
     */
    public function forcedFailoverWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipAddressId) {
            @$query['EipAddressId'] = $request->eipAddressId;
        }

        if (null !== $request->recoveryCpu) {
            @$query['RecoveryCpu'] = $request->recoveryCpu;
        }

        if (null !== $request->recoveryEssdPerformanceLevel) {
            @$query['RecoveryEssdPerformanceLevel'] = $request->recoveryEssdPerformanceLevel;
        }

        if (null !== $request->recoveryInstanceName) {
            @$query['RecoveryInstanceName'] = $request->recoveryInstanceName;
        }

        if (null !== $request->recoveryInstanceType) {
            @$query['RecoveryInstanceType'] = $request->recoveryInstanceType;
        }

        if (null !== $request->recoveryIpAddress) {
            @$query['RecoveryIpAddress'] = $request->recoveryIpAddress;
        }

        if (null !== $request->recoveryMemory) {
            @$query['RecoveryMemory'] = $request->recoveryMemory;
        }

        if (null !== $request->recoveryNetwork) {
            @$query['RecoveryNetwork'] = $request->recoveryNetwork;
        }

        if (null !== $request->recoveryPointId) {
            @$query['RecoveryPointId'] = $request->recoveryPointId;
        }

        if (null !== $request->recoveryPointTime) {
            @$query['RecoveryPointTime'] = $request->recoveryPointTime;
        }

        if (null !== $request->recoveryPostScriptContent) {
            @$query['RecoveryPostScriptContent'] = $request->recoveryPostScriptContent;
        }

        if (null !== $request->recoveryPostScriptType) {
            @$query['RecoveryPostScriptType'] = $request->recoveryPostScriptType;
        }

        if (null !== $request->recoveryReserveIp) {
            @$query['RecoveryReserveIp'] = $request->recoveryReserveIp;
        }

        if (null !== $request->recoveryUseDhcp) {
            @$query['RecoveryUseDhcp'] = $request->recoveryUseDhcp;
        }

        if (null !== $request->recoveryUseEssd) {
            @$query['RecoveryUseEssd'] = $request->recoveryUseEssd;
        }

        if (null !== $request->recoveryUseSsd) {
            @$query['RecoveryUseSsd'] = $request->recoveryUseSsd;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ForcedFailover',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ForcedFailoverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a forced failover.
     *
     * @param request - ForcedFailoverRequest
     *
     * @returns ForcedFailoverResponse
     *
     * @param ForcedFailoverRequest $request
     *
     * @return ForcedFailoverResponse
     */
    public function forcedFailover($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->forcedFailoverWithOptions($request, $runtime);
    }

    /**
     * Add servers to protection.
     *
     * @param request - RegisterServersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RegisterServersResponse
     *
     * @param RegisterServersRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RegisterServersResponse
     */
    public function registerServersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentPort) {
            @$query['AgentPort'] = $request->agentPort;
        }

        if (null !== $request->serverInstancesInfo) {
            @$query['ServerInstancesInfo'] = $request->serverInstancesInfo;
        }

        if (null !== $request->sitePairId) {
            @$query['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RegisterServers',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RegisterServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Add servers to protection.
     *
     * @param request - RegisterServersRequest
     *
     * @returns RegisterServersResponse
     *
     * @param RegisterServersRequest $request
     *
     * @return RegisterServersResponse
     */
    public function registerServers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->registerServersWithOptions($request, $runtime);
    }

    /**
     * Removes protected instances from a protection group.
     *
     * @param request - RemoveProtectionEntitiesFromGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveProtectionEntitiesFromGroupResponse
     *
     * @param RemoveProtectionEntitiesFromGroupRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return RemoveProtectionEntitiesFromGroupResponse
     */
    public function removeProtectionEntitiesFromGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->deletionProtection) {
            @$body['DeletionProtection'] = $request->deletionProtection;
        }

        if (null !== $request->entityIds) {
            @$body['EntityIds'] = $request->entityIds;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveProtectionEntitiesFromGroup',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveProtectionEntitiesFromGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes protected instances from a protection group.
     *
     * @param request - RemoveProtectionEntitiesFromGroupRequest
     *
     * @returns RemoveProtectionEntitiesFromGroupResponse
     *
     * @param RemoveProtectionEntitiesFromGroupRequest $request
     *
     * @return RemoveProtectionEntitiesFromGroupResponse
     */
    public function removeProtectionEntitiesFromGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeProtectionEntitiesFromGroupWithOptions($request, $runtime);
    }

    /**
     * Stops reverse replication.
     *
     * @param request - ReversedDisableReplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReversedDisableReplicationResponse
     *
     * @param ReversedDisableReplicationRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ReversedDisableReplicationResponse
     */
    public function reversedDisableReplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReversedDisableReplication',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReversedDisableReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops reverse replication.
     *
     * @param request - ReversedDisableReplicationRequest
     *
     * @returns ReversedDisableReplicationResponse
     *
     * @param ReversedDisableReplicationRequest $request
     *
     * @return ReversedDisableReplicationResponse
     */
    public function reversedDisableReplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reversedDisableReplicationWithOptions($request, $runtime);
    }

    /**
     * Start reverse replication.
     *
     * @param request - ReversedEnableReplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReversedEnableReplicationResponse
     *
     * @param ReversedEnableReplicationRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ReversedEnableReplicationResponse
     */
    public function reversedEnableReplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appConsistentPointPolicy) {
            @$query['AppConsistentPointPolicy'] = $request->appConsistentPointPolicy;
        }

        if (null !== $request->crashConsistentPointPolicy) {
            @$query['CrashConsistentPointPolicy'] = $request->crashConsistentPointPolicy;
        }

        if (null !== $request->recoveryNetwork) {
            @$query['RecoveryNetwork'] = $request->recoveryNetwork;
        }

        if (null !== $request->replicationComputeResource) {
            @$query['ReplicationComputeResource'] = $request->replicationComputeResource;
        }

        if (null !== $request->replicationDatastore) {
            @$query['ReplicationDatastore'] = $request->replicationDatastore;
        }

        if (null !== $request->replicationDns) {
            @$query['ReplicationDns'] = $request->replicationDns;
        }

        if (null !== $request->replicationGateway) {
            @$query['ReplicationGateway'] = $request->replicationGateway;
        }

        if (null !== $request->replicationInfrastructureId) {
            @$query['ReplicationInfrastructureId'] = $request->replicationInfrastructureId;
        }

        if (null !== $request->replicationIpAddress) {
            @$query['ReplicationIpAddress'] = $request->replicationIpAddress;
        }

        if (null !== $request->replicationLocation) {
            @$query['ReplicationLocation'] = $request->replicationLocation;
        }

        if (null !== $request->replicationNetMask) {
            @$query['ReplicationNetMask'] = $request->replicationNetMask;
        }

        if (null !== $request->replicationNetwork) {
            @$query['ReplicationNetwork'] = $request->replicationNetwork;
        }

        if (null !== $request->replicationUseDhcp) {
            @$query['ReplicationUseDhcp'] = $request->replicationUseDhcp;
        }

        if (null !== $request->replicationUseOriginalInstance) {
            @$query['ReplicationUseOriginalInstance'] = $request->replicationUseOriginalInstance;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        if (null !== $request->shadowInstanceType) {
            @$query['ShadowInstanceType'] = $request->shadowInstanceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReversedEnableReplication',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReversedEnableReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Start reverse replication.
     *
     * @param request - ReversedEnableReplicationRequest
     *
     * @returns ReversedEnableReplicationResponse
     *
     * @param ReversedEnableReplicationRequest $request
     *
     * @return ReversedEnableReplicationResponse
     */
    public function reversedEnableReplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reversedEnableReplicationWithOptions($request, $runtime);
    }

    /**
     * Reverse-registers a protected instance. This operation registers a protected instance that has completed a failover from the destination site back to the source site to prepare for reverse replication and failback.
     *
     * @param request - ReversedRegisterServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReversedRegisterServerResponse
     *
     * @param ReversedRegisterServerRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ReversedRegisterServerResponse
     */
    public function reversedRegisterServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentVersion) {
            @$query['AgentVersion'] = $request->agentVersion;
        }

        if (null !== $request->bootMode) {
            @$query['BootMode'] = $request->bootMode;
        }

        if (null !== $request->cpu) {
            @$query['Cpu'] = $request->cpu;
        }

        if (null !== $request->disks) {
            @$query['Disks'] = $request->disks;
        }

        if (null !== $request->gatewayId) {
            @$query['GatewayId'] = $request->gatewayId;
        }

        if (null !== $request->hostname) {
            @$query['Hostname'] = $request->hostname;
        }

        if (null !== $request->ipAddress) {
            @$query['IpAddress'] = $request->ipAddress;
        }

        if (null !== $request->memory) {
            @$query['Memory'] = $request->memory;
        }

        if (null !== $request->osDetail) {
            @$query['OsDetail'] = $request->osDetail;
        }

        if (null !== $request->osType) {
            @$query['OsType'] = $request->osType;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        if (null !== $request->userUid) {
            @$query['UserUid'] = $request->userUid;
        }

        if (null !== $request->volumes) {
            @$query['Volumes'] = $request->volumes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReversedRegisterServer',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReversedRegisterServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reverse-registers a protected instance. This operation registers a protected instance that has completed a failover from the destination site back to the source site to prepare for reverse replication and failback.
     *
     * @param request - ReversedRegisterServerRequest
     *
     * @returns ReversedRegisterServerResponse
     *
     * @param ReversedRegisterServerRequest $request
     *
     * @return ReversedRegisterServerResponse
     */
    public function reversedRegisterServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reversedRegisterServerWithOptions($request, $runtime);
    }

    /**
     * Cleans up the disaster recovery drills environment.
     *
     * @param request - TestCleanupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TestCleanupResponse
     *
     * @param TestCleanupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return TestCleanupResponse
     */
    public function testCleanupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TestCleanup',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TestCleanupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cleans up the disaster recovery drills environment.
     *
     * @param request - TestCleanupRequest
     *
     * @returns TestCleanupResponse
     *
     * @param TestCleanupRequest $request
     *
     * @return TestCleanupResponse
     */
    public function testCleanup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->testCleanupWithOptions($request, $runtime);
    }

    /**
     * Performs a disaster recovery drill.
     *
     * @param request - TestFailoverRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TestFailoverResponse
     *
     * @param TestFailoverRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return TestFailoverResponse
     */
    public function testFailoverWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eipAddressId) {
            @$query['EipAddressId'] = $request->eipAddressId;
        }

        if (null !== $request->recoveryCpu) {
            @$query['RecoveryCpu'] = $request->recoveryCpu;
        }

        if (null !== $request->recoveryEssdPerformanceLevel) {
            @$query['RecoveryEssdPerformanceLevel'] = $request->recoveryEssdPerformanceLevel;
        }

        if (null !== $request->recoveryInstanceName) {
            @$query['RecoveryInstanceName'] = $request->recoveryInstanceName;
        }

        if (null !== $request->recoveryInstanceType) {
            @$query['RecoveryInstanceType'] = $request->recoveryInstanceType;
        }

        if (null !== $request->recoveryIpAddress) {
            @$query['RecoveryIpAddress'] = $request->recoveryIpAddress;
        }

        if (null !== $request->recoveryMemory) {
            @$query['RecoveryMemory'] = $request->recoveryMemory;
        }

        if (null !== $request->recoveryNetwork) {
            @$query['RecoveryNetwork'] = $request->recoveryNetwork;
        }

        if (null !== $request->recoveryPointId) {
            @$query['RecoveryPointId'] = $request->recoveryPointId;
        }

        if (null !== $request->recoveryPointTime) {
            @$query['RecoveryPointTime'] = $request->recoveryPointTime;
        }

        if (null !== $request->recoveryPostScriptContent) {
            @$query['RecoveryPostScriptContent'] = $request->recoveryPostScriptContent;
        }

        if (null !== $request->recoveryPostScriptType) {
            @$query['RecoveryPostScriptType'] = $request->recoveryPostScriptType;
        }

        if (null !== $request->recoveryReserveIp) {
            @$query['RecoveryReserveIp'] = $request->recoveryReserveIp;
        }

        if (null !== $request->recoveryUseDhcp) {
            @$query['RecoveryUseDhcp'] = $request->recoveryUseDhcp;
        }

        if (null !== $request->recoveryUseEssd) {
            @$query['RecoveryUseEssd'] = $request->recoveryUseEssd;
        }

        if (null !== $request->recoveryUseSsd) {
            @$query['RecoveryUseSsd'] = $request->recoveryUseSsd;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TestFailover',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TestFailoverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a disaster recovery drill.
     *
     * @param request - TestFailoverRequest
     *
     * @returns TestFailoverResponse
     *
     * @param TestFailoverRequest $request
     *
     * @return TestFailoverResponse
     */
    public function testFailover($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->testFailoverWithOptions($request, $runtime);
    }

    /**
     * Reverse register the instance that completed failover. This operation registers the instance from the destination site back to the source site to prepare the system for reverse replication and failback.
     *
     * @param request - TriggerReversedRegisterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TriggerReversedRegisterResponse
     *
     * @param TriggerReversedRegisterRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return TriggerReversedRegisterResponse
     */
    public function triggerReversedRegisterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TriggerReversedRegister',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TriggerReversedRegisterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reverse register the instance that completed failover. This operation registers the instance from the destination site back to the source site to prepare the system for reverse replication and failback.
     *
     * @param request - TriggerReversedRegisterRequest
     *
     * @returns TriggerReversedRegisterResponse
     *
     * @param TriggerReversedRegisterRequest $request
     *
     * @return TriggerReversedRegisterResponse
     */
    public function triggerReversedRegister($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->triggerReversedRegisterWithOptions($request, $runtime);
    }

    /**
     * Removes a protected server from the backup service.
     *
     * @param request - UnregisterServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnregisterServerResponse
     *
     * @param UnregisterServerRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return UnregisterServerResponse
     */
    public function unregisterServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        if (null !== $request->serverId) {
            @$query['ServerId'] = $request->serverId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnregisterServer',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnregisterServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a protected server from the backup service.
     *
     * @param request - UnregisterServerRequest
     *
     * @returns UnregisterServerResponse
     *
     * @param UnregisterServerRequest $request
     *
     * @return UnregisterServerResponse
     */
    public function unregisterServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unregisterServerWithOptions($request, $runtime);
    }

    /**
     * Updates the site pair information.
     *
     * @param request - UpdateDrSitePairRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDrSitePairResponse
     *
     * @param UpdateDrSitePairRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateDrSitePairResponse
     */
    public function updateDrSitePairWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->primarySiteName) {
            @$body['PrimarySiteName'] = $request->primarySiteName;
        }

        if (null !== $request->secondarySiteName) {
            @$body['SecondarySiteName'] = $request->secondarySiteName;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDrSitePair',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDrSitePairResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the site pair information.
     *
     * @param request - UpdateDrSitePairRequest
     *
     * @returns UpdateDrSitePairResponse
     *
     * @param UpdateDrSitePairRequest $request
     *
     * @return UpdateDrSitePairResponse
     */
    public function updateDrSitePair($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDrSitePairWithOptions($request, $runtime);
    }

    /**
     * Updates a network mapping.
     *
     * @param request - UpdateNetworkMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNetworkMappingResponse
     *
     * @param UpdateNetworkMappingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateNetworkMappingResponse
     */
    public function updateNetworkMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->drInfrastructureId) {
            @$body['DrInfrastructureId'] = $request->drInfrastructureId;
        }

        if (null !== $request->networkMappingId) {
            @$body['NetworkMappingId'] = $request->networkMappingId;
        }

        if (null !== $request->primaryNetworkId) {
            @$body['PrimaryNetworkId'] = $request->primaryNetworkId;
        }

        if (null !== $request->productInfrastructureId) {
            @$body['ProductInfrastructureId'] = $request->productInfrastructureId;
        }

        if (null !== $request->secondaryNetworkId) {
            @$body['SecondaryNetworkId'] = $request->secondaryNetworkId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateNetworkMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNetworkMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a network mapping.
     *
     * @param request - UpdateNetworkMappingRequest
     *
     * @returns UpdateNetworkMappingResponse
     *
     * @param UpdateNetworkMappingRequest $request
     *
     * @return UpdateNetworkMappingResponse
     */
    public function updateNetworkMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNetworkMappingWithOptions($request, $runtime);
    }

    /**
     * Updates the information of a protection group.
     *
     * @param request - UpdateProtectionGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProtectionGroupResponse
     *
     * @param UpdateProtectionGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateProtectionGroupResponse
     */
    public function updateProtectionGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->drStorageSetId) {
            @$body['DrStorageSetId'] = $request->drStorageSetId;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->productStorageSetId) {
            @$body['ProductStorageSetId'] = $request->productStorageSetId;
        }

        if (null !== $request->replicaBandwidth) {
            @$body['ReplicaBandwidth'] = $request->replicaBandwidth;
        }

        if (null !== $request->rpo) {
            @$body['Rpo'] = $request->rpo;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateProtectionGroup',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateProtectionGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a protection group.
     *
     * @param request - UpdateProtectionGroupRequest
     *
     * @returns UpdateProtectionGroupResponse
     *
     * @param UpdateProtectionGroupRequest $request
     *
     * @return UpdateProtectionGroupResponse
     */
    public function updateProtectionGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateProtectionGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the content of a recovery plan.
     *
     * @param request - UpdateRecoveryPlanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRecoveryPlanResponse
     *
     * @param UpdateRecoveryPlanRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateRecoveryPlanResponse
     */
    public function updateRecoveryPlanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->recoveryPlanId) {
            @$query['RecoveryPlanId'] = $request->recoveryPlanId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateRecoveryPlan',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateRecoveryPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the content of a recovery plan.
     *
     * @param request - UpdateRecoveryPlanRequest
     *
     * @returns UpdateRecoveryPlanResponse
     *
     * @param UpdateRecoveryPlanRequest $request
     *
     * @return UpdateRecoveryPlanResponse
     */
    public function updateRecoveryPlan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateRecoveryPlanWithOptions($request, $runtime);
    }

    /**
     * Updates the security group mapping.
     *
     * @param request - UpdateSecurityGroupMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSecurityGroupMappingResponse
     *
     * @param UpdateSecurityGroupMappingRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateSecurityGroupMappingResponse
     */
    public function updateSecurityGroupMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoCreateSecurityGroup) {
            @$body['AutoCreateSecurityGroup'] = $request->autoCreateSecurityGroup;
        }

        if (null !== $request->autoSyncRule) {
            @$body['AutoSyncRule'] = $request->autoSyncRule;
        }

        if (null !== $request->createSecurityGroupName) {
            @$body['CreateSecurityGroupName'] = $request->createSecurityGroupName;
        }

        if (null !== $request->drInfrastructureId) {
            @$body['DrInfrastructureId'] = $request->drInfrastructureId;
        }

        if (null !== $request->primarySecurityGroupId) {
            @$body['PrimarySecurityGroupId'] = $request->primarySecurityGroupId;
        }

        if (null !== $request->productInfrastructureId) {
            @$body['ProductInfrastructureId'] = $request->productInfrastructureId;
        }

        if (null !== $request->secondarySecurityGroupId) {
            @$body['SecondarySecurityGroupId'] = $request->secondarySecurityGroupId;
        }

        if (null !== $request->securityGroupMappingId) {
            @$body['SecurityGroupMappingId'] = $request->securityGroupMappingId;
        }

        if (null !== $request->sitePairId) {
            @$body['SitePairId'] = $request->sitePairId;
        }

        if (null !== $request->siteScopeType) {
            @$body['SiteScopeType'] = $request->siteScopeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSecurityGroupMapping',
            'version' => '2017-09-25',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSecurityGroupMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the security group mapping.
     *
     * @param request - UpdateSecurityGroupMappingRequest
     *
     * @returns UpdateSecurityGroupMappingResponse
     *
     * @param UpdateSecurityGroupMappingRequest $request
     *
     * @return UpdateSecurityGroupMappingResponse
     */
    public function updateSecurityGroupMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSecurityGroupMappingWithOptions($request, $runtime);
    }
}
