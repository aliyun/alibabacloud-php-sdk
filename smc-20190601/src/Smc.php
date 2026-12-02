<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Smc\V20190601;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Smc\V20190601\Models\AssociateSourceServersRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\AssociateSourceServersResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateAccessTokenRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateAccessTokenResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateCrossZoneMigrationJobRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateCrossZoneMigrationJobResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateReplicationJobRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateReplicationJobResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateWorkgroupRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\CreateWorkgroupResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\CutOverReplicationJobRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\CutOverReplicationJobResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteAccessTokenRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteAccessTokenResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteReplicationJobRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteReplicationJobResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteSourceServerRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteSourceServerResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteWorkgroupRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DeleteWorkgroupResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeReplicationJobsRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeReplicationJobsResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeSourceServersRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeSourceServersResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeWorkgroupsRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeWorkgroupsResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DisableAccessTokenRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DisableAccessTokenResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\DisassociateSourceServersRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\DisassociateSourceServersResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\ListAccessTokensRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\ListAccessTokensResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\ModifyReplicationJobAttributeRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\ModifyReplicationJobAttributeResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\ModifySourceServerAttributeRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\ModifySourceServerAttributeResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\ModifyWorkgroupAttributeRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\ModifyWorkgroupAttributeResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\StartReplicationJobRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\StartReplicationJobResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\StopReplicationJobRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\StopReplicationJobResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Smc\V20190601\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Smc\V20190601\Models\UntagResourcesResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Smc extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'smc';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('smc', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Associates a migration source with a workgroup.
     *
     * @remarks
     * A migration source can be associated with only one workgroup.
     *
     * @param request - AssociateSourceServersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AssociateSourceServersResponse
     *
     * @param AssociateSourceServersRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return AssociateSourceServersResponse
     */
    public function associateSourceServersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->workgroupId) {
            @$query['WorkgroupId'] = $request->workgroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AssociateSourceServers',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AssociateSourceServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates a migration source with a workgroup.
     *
     * @remarks
     * A migration source can be associated with only one workgroup.
     *
     * @param request - AssociateSourceServersRequest
     *
     * @returns AssociateSourceServersResponse
     *
     * @param AssociateSourceServersRequest $request
     *
     * @return AssociateSourceServersResponse
     */
    public function associateSourceServers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->associateSourceServersWithOptions($request, $runtime);
    }

    /**
     * Creates an activation code.
     *
     * @remarks
     * If you need an activation code to import a migration source, call this operation to create one.
     *
     * @param request - CreateAccessTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAccessTokenResponse
     *
     * @param CreateAccessTokenRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateAccessTokenResponse
     */
    public function createAccessTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->count) {
            @$query['Count'] = $request->count;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->timeToLiveInDays) {
            @$query['TimeToLiveInDays'] = $request->timeToLiveInDays;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAccessToken',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAccessTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an activation code.
     *
     * @remarks
     * If you need an activation code to import a migration source, call this operation to create one.
     *
     * @param request - CreateAccessTokenRequest
     *
     * @returns CreateAccessTokenResponse
     *
     * @param CreateAccessTokenRequest $request
     *
     * @return CreateAccessTokenResponse
     */
    public function createAccessToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAccessTokenWithOptions($request, $runtime);
    }

    /**
     * Server Migration Center (SMC) lets you migrate an Alibaba Cloud Elastic Compute Service (ECS) instance to a different zone within the same region and change its instance type, including the vCPU and memory, within the same instance family. This feature helps you meet business requirements for instance migration and specification changes. Call this operation to create a cross-zone migration job.
     *
     * @remarks
     * For more information about the limits and effects of cross-zone migration, see [Cross-zone migration](https://help.aliyun.com/document_detail/476797.html).
     *
     * @param request - CreateCrossZoneMigrationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCrossZoneMigrationJobResponse
     *
     * @param CreateCrossZoneMigrationJobRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateCrossZoneMigrationJobResponse
     */
    public function createCrossZoneMigrationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->disk) {
            @$query['Disk'] = $request->disk;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->targetInstanceType) {
            @$query['TargetInstanceType'] = $request->targetInstanceType;
        }

        if (null !== $request->targetVSwitchId) {
            @$query['TargetVSwitchId'] = $request->targetVSwitchId;
        }

        if (null !== $request->targetZoneId) {
            @$query['TargetZoneId'] = $request->targetZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCrossZoneMigrationJob',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCrossZoneMigrationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Server Migration Center (SMC) lets you migrate an Alibaba Cloud Elastic Compute Service (ECS) instance to a different zone within the same region and change its instance type, including the vCPU and memory, within the same instance family. This feature helps you meet business requirements for instance migration and specification changes. Call this operation to create a cross-zone migration job.
     *
     * @remarks
     * For more information about the limits and effects of cross-zone migration, see [Cross-zone migration](https://help.aliyun.com/document_detail/476797.html).
     *
     * @param request - CreateCrossZoneMigrationJobRequest
     *
     * @returns CreateCrossZoneMigrationJobResponse
     *
     * @param CreateCrossZoneMigrationJobRequest $request
     *
     * @return CreateCrossZoneMigrationJobResponse
     */
    public function createCrossZoneMigrationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCrossZoneMigrationJobWithOptions($request, $runtime);
    }

    /**
     * Creates a migration task for a migration source.
     *
     * @remarks
     * ## Operation description
     * - You can only create a migration task for a migration source that is in the Available state.
     * - Each migration source can be associated with only one migration task that is not in the Finished state. Unfinished states include Ready, Running, Stopped, Waiting, InError, and Expired.
     * - Each Alibaba Cloud account can create up to 1,000 migration tasks.
     * - If the migration target type is Image, you must specify the ImageName, SystemDiskSize, and DataDisk parameters.
     * - If you migrate data over a VPC internal network, the VSwitchId parameter is required and the VpcId parameter is optional.
     * - The migration target of a migration source can be a Docker container image, which enables low-cost migration of containerized applications.
     *
     * @param request - CreateReplicationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateReplicationJobResponse
     *
     * @param CreateReplicationJobRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateReplicationJobResponse
     */
    public function createReplicationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->containerNamespace) {
            @$query['ContainerNamespace'] = $request->containerNamespace;
        }

        if (null !== $request->containerRepository) {
            @$query['ContainerRepository'] = $request->containerRepository;
        }

        if (null !== $request->containerTag) {
            @$query['ContainerTag'] = $request->containerTag;
        }

        if (null !== $request->dataDisk) {
            @$query['DataDisk'] = $request->dataDisk;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->disks) {
            @$query['Disks'] = $request->disks;
        }

        if (null !== $request->frequency) {
            @$query['Frequency'] = $request->frequency;
        }

        if (null !== $request->imageName) {
            @$query['ImageName'] = $request->imageName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceRamRole) {
            @$query['InstanceRamRole'] = $request->instanceRamRole;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->launchParameters) {
            @$query['LaunchParameters'] = $request->launchParameters;
        }

        if (null !== $request->launchTemplateId) {
            @$query['LaunchTemplateId'] = $request->launchTemplateId;
        }

        if (null !== $request->launchTemplateVersion) {
            @$query['LaunchTemplateVersion'] = $request->launchTemplateVersion;
        }

        if (null !== $request->licenseType) {
            @$query['LicenseType'] = $request->licenseType;
        }

        if (null !== $request->maxNumberOfImageToKeep) {
            @$query['MaxNumberOfImageToKeep'] = $request->maxNumberOfImageToKeep;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->netMode) {
            @$query['NetMode'] = $request->netMode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replicationParameters) {
            @$query['ReplicationParameters'] = $request->replicationParameters;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->runOnce) {
            @$query['RunOnce'] = $request->runOnce;
        }

        if (null !== $request->scheduledStartTime) {
            @$query['ScheduledStartTime'] = $request->scheduledStartTime;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->systemDiskPart) {
            @$query['SystemDiskPart'] = $request->systemDiskPart;
        }

        if (null !== $request->systemDiskSize) {
            @$query['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->validTime) {
            @$query['ValidTime'] = $request->validTime;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateReplicationJob',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateReplicationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a migration task for a migration source.
     *
     * @remarks
     * ## Operation description
     * - You can only create a migration task for a migration source that is in the Available state.
     * - Each migration source can be associated with only one migration task that is not in the Finished state. Unfinished states include Ready, Running, Stopped, Waiting, InError, and Expired.
     * - Each Alibaba Cloud account can create up to 1,000 migration tasks.
     * - If the migration target type is Image, you must specify the ImageName, SystemDiskSize, and DataDisk parameters.
     * - If you migrate data over a VPC internal network, the VSwitchId parameter is required and the VpcId parameter is optional.
     * - The migration target of a migration source can be a Docker container image, which enables low-cost migration of containerized applications.
     *
     * @param request - CreateReplicationJobRequest
     *
     * @returns CreateReplicationJobResponse
     *
     * @param CreateReplicationJobRequest $request
     *
     * @return CreateReplicationJobResponse
     */
    public function createReplicationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createReplicationJobWithOptions($request, $runtime);
    }

    /**
     * Creates a workgroup to manage the lifecycle of multiple migration tasks simultaneously, which is suitable for scenarios that require batch server migration.
     *
     * @remarks
     * - Each Alibaba Cloud account can create up to 50 workgroups.
     * - A workgroup can be associated with up to 50 migration sources.
     * - A migration source can be associated with only one workgroup.
     *
     * @param request - CreateWorkgroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkgroupResponse
     *
     * @param CreateWorkgroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateWorkgroupResponse
     */
    public function createWorkgroupWithOptions($request, $runtime)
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

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWorkgroup',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateWorkgroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workgroup to manage the lifecycle of multiple migration tasks simultaneously, which is suitable for scenarios that require batch server migration.
     *
     * @remarks
     * - Each Alibaba Cloud account can create up to 50 workgroups.
     * - A workgroup can be associated with up to 50 migration sources.
     * - A migration source can be associated with only one workgroup.
     *
     * @param request - CreateWorkgroupRequest
     *
     * @returns CreateWorkgroupResponse
     *
     * @param CreateWorkgroupRequest $request
     *
     * @return CreateWorkgroupResponse
     */
    public function createWorkgroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createWorkgroupWithOptions($request, $runtime);
    }

    /**
     * Stops the periodic execution of a specified incremental migration job and completes the migration.
     *
     * @remarks
     * ## Description
     * - The incremental migration job must be in the Waiting state.
     * - When you call this operation, the incremental migration job stops running periodically. The SyncData parameter determines the next action. If SyncData is `false`, no more data is migrated. If `SyncData` is `true`, a final full data migration is performed. The job is then completed after the intermediate resources are automatically released.
     *
     * @param request - CutOverReplicationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CutOverReplicationJobResponse
     *
     * @param CutOverReplicationJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CutOverReplicationJobResponse
     */
    public function cutOverReplicationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->syncData) {
            @$query['SyncData'] = $request->syncData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CutOverReplicationJob',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CutOverReplicationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the periodic execution of a specified incremental migration job and completes the migration.
     *
     * @remarks
     * ## Description
     * - The incremental migration job must be in the Waiting state.
     * - When you call this operation, the incremental migration job stops running periodically. The SyncData parameter determines the next action. If SyncData is `false`, no more data is migrated. If `SyncData` is `true`, a final full data migration is performed. The job is then completed after the intermediate resources are automatically released.
     *
     * @param request - CutOverReplicationJobRequest
     *
     * @returns CutOverReplicationJobResponse
     *
     * @param CutOverReplicationJobRequest $request
     *
     * @return CutOverReplicationJobResponse
     */
    public function cutOverReplicationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cutOverReplicationJobWithOptions($request, $runtime);
    }

    /**
     * Deletes an activation code.
     *
     * @remarks
     * You can delete an activation code when it is no longer needed for importing migration sources or has expired.
     *
     * @param request - DeleteAccessTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAccessTokenResponse
     *
     * @param DeleteAccessTokenRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteAccessTokenResponse
     */
    public function deleteAccessTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessTokenId) {
            @$query['AccessTokenId'] = $request->accessTokenId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAccessToken',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAccessTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an activation code.
     *
     * @remarks
     * You can delete an activation code when it is no longer needed for importing migration sources or has expired.
     *
     * @param request - DeleteAccessTokenRequest
     *
     * @returns DeleteAccessTokenResponse
     *
     * @param DeleteAccessTokenRequest $request
     *
     * @return DeleteAccessTokenResponse
     */
    public function deleteAccessToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAccessTokenWithOptions($request, $runtime);
    }

    /**
     * Deletes a migration task.
     *
     * @remarks
     * ## Operation description
     * - Deleted migration nodes cannot be recovered.
     * - After a migration node is deleted, automatic release of created related resources, such as intermediate instances, is triggered.
     *
     * @param request - DeleteReplicationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteReplicationJobResponse
     *
     * @param DeleteReplicationJobRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteReplicationJobResponse
     */
    public function deleteReplicationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteReplicationJob',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteReplicationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a migration task.
     *
     * @remarks
     * ## Operation description
     * - Deleted migration nodes cannot be recovered.
     * - After a migration node is deleted, automatic release of created related resources, such as intermediate instances, is triggered.
     *
     * @param request - DeleteReplicationJobRequest
     *
     * @returns DeleteReplicationJobResponse
     *
     * @param DeleteReplicationJobRequest $request
     *
     * @return DeleteReplicationJobResponse
     */
    public function deleteReplicationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteReplicationJobWithOptions($request, $runtime);
    }

    /**
     * Deletes a migration source.
     *
     * @remarks
     * ## Operation description
     * - You cannot delete a migration source if it is associated with a migration task in the Running state.
     * - If a migration source is associated with a migration task in a state other than Running, you must set `Force=true` to delete the migration source.
     *
     * @param request - DeleteSourceServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSourceServerResponse
     *
     * @param DeleteSourceServerRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteSourceServerResponse
     */
    public function deleteSourceServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->force) {
            @$query['Force'] = $request->force;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSourceServer',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSourceServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a migration source.
     *
     * @remarks
     * ## Operation description
     * - You cannot delete a migration source if it is associated with a migration task in the Running state.
     * - If a migration source is associated with a migration task in a state other than Running, you must set `Force=true` to delete the migration source.
     *
     * @param request - DeleteSourceServerRequest
     *
     * @returns DeleteSourceServerResponse
     *
     * @param DeleteSourceServerRequest $request
     *
     * @return DeleteSourceServerResponse
     */
    public function deleteSourceServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSourceServerWithOptions($request, $runtime);
    }

    /**
     * Deletes a workgroup if it is no longer needed.
     *
     * @remarks
     * Before deleting a workgroup, you must delete or dissociate the migration sources in the workgroup. Otherwise, the workgroup cannot be deleted. For more information, see [Delete a migration source](https://help.aliyun.com/document_detail/2402124.html).
     *
     * @param request - DeleteWorkgroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkgroupResponse
     *
     * @param DeleteWorkgroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteWorkgroupResponse
     */
    public function deleteWorkgroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->workgroupId) {
            @$query['WorkgroupId'] = $request->workgroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkgroup',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWorkgroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a workgroup if it is no longer needed.
     *
     * @remarks
     * Before deleting a workgroup, you must delete or dissociate the migration sources in the workgroup. Otherwise, the workgroup cannot be deleted. For more information, see [Delete a migration source](https://help.aliyun.com/document_detail/2402124.html).
     *
     * @param request - DeleteWorkgroupRequest
     *
     * @returns DeleteWorkgroupResponse
     *
     * @param DeleteWorkgroupRequest $request
     *
     * @return DeleteWorkgroupResponse
     */
    public function deleteWorkgroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWorkgroupWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more migration tasks.
     *
     * @remarks
     * ## Operation description
     * - Request parameters act as filters and are connected by logical AND operators. If a parameter is left empty, the filter does not take effect.
     * - The migration destination of a migration source can be a Docker container image, which enables low-cost migration of containerized applications. For more information about Docker container images, see [Container Registry](https://help.aliyun.com/document_detail/60744.html).
     *
     * @param request - DescribeReplicationJobsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeReplicationJobsResponse
     *
     * @param DescribeReplicationJobsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeReplicationJobsResponse
     */
    public function describeReplicationJobsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessStatus) {
            @$query['BusinessStatus'] = $request->businessStatus;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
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

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeReplicationJobs',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeReplicationJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of one or more migration tasks.
     *
     * @remarks
     * ## Operation description
     * - Request parameters act as filters and are connected by logical AND operators. If a parameter is left empty, the filter does not take effect.
     * - The migration destination of a migration source can be a Docker container image, which enables low-cost migration of containerized applications. For more information about Docker container images, see [Container Registry](https://help.aliyun.com/document_detail/60744.html).
     *
     * @param request - DescribeReplicationJobsRequest
     *
     * @returns DescribeReplicationJobsResponse
     *
     * @param DescribeReplicationJobsRequest $request
     *
     * @return DescribeReplicationJobsResponse
     */
    public function describeReplicationJobs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeReplicationJobsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of one or more migration sources.
     *
     * @remarks
     * ## Operation description
     * Request parameters act as filters and are connected by the logical AND operator. If a parameter is left empty, the filter does not take effect.
     *
     * @param request - DescribeSourceServersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSourceServersResponse
     *
     * @param DescribeSourceServersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeSourceServersResponse
     */
    public function describeSourceServersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->relatedJobType) {
            @$query['RelatedJobType'] = $request->relatedJobType;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->workgroupId) {
            @$query['WorkgroupId'] = $request->workgroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSourceServers',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSourceServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of one or more migration sources.
     *
     * @remarks
     * ## Operation description
     * Request parameters act as filters and are connected by the logical AND operator. If a parameter is left empty, the filter does not take effect.
     *
     * @param request - DescribeSourceServersRequest
     *
     * @returns DescribeSourceServersResponse
     *
     * @param DescribeSourceServersRequest $request
     *
     * @return DescribeSourceServersResponse
     */
    public function describeSourceServers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSourceServersWithOptions($request, $runtime);
    }

    /**
     * Queries the details of workgroups, including the workgroup names, descriptions, and alert information.
     *
     * @param request - DescribeWorkgroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeWorkgroupsResponse
     *
     * @param DescribeWorkgroupsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeWorkgroupsResponse
     */
    public function describeWorkgroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->workgroupId) {
            @$query['WorkgroupId'] = $request->workgroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeWorkgroups',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeWorkgroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of workgroups, including the workgroup names, descriptions, and alert information.
     *
     * @param request - DescribeWorkgroupsRequest
     *
     * @returns DescribeWorkgroupsResponse
     *
     * @param DescribeWorkgroupsRequest $request
     *
     * @return DescribeWorkgroupsResponse
     */
    public function describeWorkgroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeWorkgroupsWithOptions($request, $runtime);
    }

    /**
     * You can call the DisableAccessToken operation to disable an activation code.
     *
     * @remarks
     * If you suspect that an activation code is compromised, call this operation to disable it. A disabled activation code cannot be used to register new migration sources. Existing migration sources are not affected.
     *
     * @param request - DisableAccessTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableAccessTokenResponse
     *
     * @param DisableAccessTokenRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DisableAccessTokenResponse
     */
    public function disableAccessTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessTokenId) {
            @$query['AccessTokenId'] = $request->accessTokenId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableAccessToken',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableAccessTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the DisableAccessToken operation to disable an activation code.
     *
     * @remarks
     * If you suspect that an activation code is compromised, call this operation to disable it. A disabled activation code cannot be used to register new migration sources. Existing migration sources are not affected.
     *
     * @param request - DisableAccessTokenRequest
     *
     * @returns DisableAccessTokenResponse
     *
     * @param DisableAccessTokenRequest $request
     *
     * @return DisableAccessTokenResponse
     */
    public function disableAccessToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableAccessTokenWithOptions($request, $runtime);
    }

    /**
     * Dissociates a migration source from a workgroup if the migration source no longer requires batch migration through the workgroup or if the workgroup needs to be deleted.
     *
     * @param request - DisassociateSourceServersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisassociateSourceServersResponse
     *
     * @param DisassociateSourceServersRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DisassociateSourceServersResponse
     */
    public function disassociateSourceServersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->workgroupId) {
            @$query['WorkgroupId'] = $request->workgroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisassociateSourceServers',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisassociateSourceServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates a migration source from a workgroup if the migration source no longer requires batch migration through the workgroup or if the workgroup needs to be deleted.
     *
     * @param request - DisassociateSourceServersRequest
     *
     * @returns DisassociateSourceServersResponse
     *
     * @param DisassociateSourceServersRequest $request
     *
     * @return DisassociateSourceServersResponse
     */
    public function disassociateSourceServers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disassociateSourceServersWithOptions($request, $runtime);
    }

    /**
     * Queries the created activation codes and their usage.
     *
     * @remarks
     * Queries the created activation codes and their usage.
     * The status of an activation code can be activated, unactivated, or expired.
     *
     * @param request - ListAccessTokensRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAccessTokensResponse
     *
     * @param ListAccessTokensRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListAccessTokensResponse
     */
    public function listAccessTokensWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessTokenId) {
            @$query['AccessTokenId'] = $request->accessTokenId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAccessTokens',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAccessTokensResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the created activation codes and their usage.
     *
     * @remarks
     * Queries the created activation codes and their usage.
     * The status of an activation code can be activated, unactivated, or expired.
     *
     * @param request - ListAccessTokensRequest
     *
     * @returns ListAccessTokensResponse
     *
     * @param ListAccessTokensRequest $request
     *
     * @return ListAccessTokensResponse
     */
    public function listAccessTokens($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAccessTokensWithOptions($request, $runtime);
    }

    /**
     * Queries the tags bound to one or more Server Migration Center (SMC) resources, including migration sources and migration tasks.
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

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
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
            'version' => '2019-06-01',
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
     * Queries the tags bound to one or more Server Migration Center (SMC) resources, including migration sources and migration tasks.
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
     * Modifies the attributes of a migration task.
     *
     * @remarks
     * ## Operation description
     * Before you modify a migration task, read the following precautions:
     * - You can modify the `Name` and `Description` parameters throughout the lifecycle of the migration task.
     * - You can modify the `Frequency` and `MaxNumberOfImageToKeep` parameters only before the migration task is executed or when the task is in the `Waiting` state.
     * - You can modify other parameters only before the migration task is executed.
     *
     * @param request - ModifyReplicationJobAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyReplicationJobAttributeResponse
     *
     * @param ModifyReplicationJobAttributeRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ModifyReplicationJobAttributeResponse
     */
    public function modifyReplicationJobAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->containerNamespace) {
            @$query['ContainerNamespace'] = $request->containerNamespace;
        }

        if (null !== $request->containerRepository) {
            @$query['ContainerRepository'] = $request->containerRepository;
        }

        if (null !== $request->containerTag) {
            @$query['ContainerTag'] = $request->containerTag;
        }

        if (null !== $request->dataDisk) {
            @$query['DataDisk'] = $request->dataDisk;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->frequency) {
            @$query['Frequency'] = $request->frequency;
        }

        if (null !== $request->imageName) {
            @$query['ImageName'] = $request->imageName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceRamRole) {
            @$query['InstanceRamRole'] = $request->instanceRamRole;
        }

        if (null !== $request->instanceType) {
            @$query['InstanceType'] = $request->instanceType;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->launchParameters) {
            @$query['LaunchParameters'] = $request->launchParameters;
        }

        if (null !== $request->launchTemplateId) {
            @$query['LaunchTemplateId'] = $request->launchTemplateId;
        }

        if (null !== $request->launchTemplateVersion) {
            @$query['LaunchTemplateVersion'] = $request->launchTemplateVersion;
        }

        if (null !== $request->maxNumberOfImageToKeep) {
            @$query['MaxNumberOfImageToKeep'] = $request->maxNumberOfImageToKeep;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->netMode) {
            @$query['NetMode'] = $request->netMode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->replicationParameters) {
            @$query['ReplicationParameters'] = $request->replicationParameters;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->scheduledStartTime) {
            @$query['ScheduledStartTime'] = $request->scheduledStartTime;
        }

        if (null !== $request->systemDiskPart) {
            @$query['SystemDiskPart'] = $request->systemDiskPart;
        }

        if (null !== $request->systemDiskSize) {
            @$query['SystemDiskSize'] = $request->systemDiskSize;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->validTime) {
            @$query['ValidTime'] = $request->validTime;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyReplicationJobAttribute',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyReplicationJobAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of a migration task.
     *
     * @remarks
     * ## Operation description
     * Before you modify a migration task, read the following precautions:
     * - You can modify the `Name` and `Description` parameters throughout the lifecycle of the migration task.
     * - You can modify the `Frequency` and `MaxNumberOfImageToKeep` parameters only before the migration task is executed or when the task is in the `Waiting` state.
     * - You can modify other parameters only before the migration task is executed.
     *
     * @param request - ModifyReplicationJobAttributeRequest
     *
     * @returns ModifyReplicationJobAttributeResponse
     *
     * @param ModifyReplicationJobAttributeRequest $request
     *
     * @return ModifyReplicationJobAttributeResponse
     */
    public function modifyReplicationJobAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyReplicationJobAttributeWithOptions($request, $runtime);
    }

    /**
     * The ModifySourceServerAttribute operation modifies the name and description of a migration source.
     *
     * @remarks
     * ## Description
     * You can modify the name and description of a migration source regardless of its status.
     *
     * @param request - ModifySourceServerAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySourceServerAttributeResponse
     *
     * @param ModifySourceServerAttributeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifySourceServerAttributeResponse
     */
    public function modifySourceServerAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySourceServerAttribute',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySourceServerAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * The ModifySourceServerAttribute operation modifies the name and description of a migration source.
     *
     * @remarks
     * ## Description
     * You can modify the name and description of a migration source regardless of its status.
     *
     * @param request - ModifySourceServerAttributeRequest
     *
     * @returns ModifySourceServerAttributeResponse
     *
     * @param ModifySourceServerAttributeRequest $request
     *
     * @return ModifySourceServerAttributeResponse
     */
    public function modifySourceServerAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySourceServerAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies the name and description of a workgroup.
     *
     * @param request - ModifyWorkgroupAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyWorkgroupAttributeResponse
     *
     * @param ModifyWorkgroupAttributeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyWorkgroupAttributeResponse
     */
    public function modifyWorkgroupAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->workgroupId) {
            @$query['WorkgroupId'] = $request->workgroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyWorkgroupAttribute',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyWorkgroupAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the name and description of a workgroup.
     *
     * @param request - ModifyWorkgroupAttributeRequest
     *
     * @returns ModifyWorkgroupAttributeResponse
     *
     * @param ModifyWorkgroupAttributeRequest $request
     *
     * @return ModifyWorkgroupAttributeResponse
     */
    public function modifyWorkgroupAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyWorkgroupAttributeWithOptions($request, $runtime);
    }

    /**
     * Starts a migration task.
     *
     * @remarks
     * ## Operation description
     * You can call this API operation to start a migration task only when the task is in the **Ready**, **Stopped**, or **InError** state.
     *
     * @param request - StartReplicationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartReplicationJobResponse
     *
     * @param StartReplicationJobRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return StartReplicationJobResponse
     */
    public function startReplicationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartReplicationJob',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartReplicationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a migration task.
     *
     * @remarks
     * ## Operation description
     * You can call this API operation to start a migration task only when the task is in the **Ready**, **Stopped**, or **InError** state.
     *
     * @param request - StartReplicationJobRequest
     *
     * @returns StartReplicationJobResponse
     *
     * @param StartReplicationJobRequest $request
     *
     * @return StartReplicationJobResponse
     */
    public function startReplicationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startReplicationJobWithOptions($request, $runtime);
    }

    /**
     * Stops a migration task.
     *
     * @remarks
     * ## Operation description
     * You can use this API operation to stop a migration task only when it is in the Running and Syncing state.
     *
     * @param request - StopReplicationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopReplicationJobResponse
     *
     * @param StopReplicationJobRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return StopReplicationJobResponse
     */
    public function stopReplicationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopReplicationJob',
            'version' => '2019-06-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopReplicationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a migration task.
     *
     * @remarks
     * ## Operation description
     * You can use this API operation to stop a migration task only when it is in the Running and Syncing state.
     *
     * @param request - StopReplicationJobRequest
     *
     * @returns StopReplicationJobResponse
     *
     * @param StopReplicationJobRequest $request
     *
     * @return StopReplicationJobResponse
     */
    public function stopReplicationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopReplicationJobWithOptions($request, $runtime);
    }

    /**
     * Creates and attaches tags to a list of specified Server Migration Center (SMC) resources, including migration sources and migration tasks.
     *
     * @remarks
     * ## Operation description
     * You can attach up to 20 tags to each SMC resource.
     * Before attaching tags, Alibaba Cloud checks the number of existing tags on the resource. If the limit is exceeded, an error message is returned.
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
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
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
            'version' => '2019-06-01',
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
     * Creates and attaches tags to a list of specified Server Migration Center (SMC) resources, including migration sources and migration tasks.
     *
     * @remarks
     * ## Operation description
     * You can attach up to 20 tags to each SMC resource.
     * Before attaching tags, Alibaba Cloud checks the number of existing tags on the resource. If the limit is exceeded, an error message is returned.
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
     * Detaches and deletes tags from the specified Server Migration Center (SMC) resources, including migration sources and migration tasks.
     *
     * @remarks
     * If tags are no longer in use, you can use this operation to detach and delete tags from migration sources and migration tasks.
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

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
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
            'version' => '2019-06-01',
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
     * Detaches and deletes tags from the specified Server Migration Center (SMC) resources, including migration sources and migration tasks.
     *
     * @remarks
     * If tags are no longer in use, you can use this operation to detach and delete tags from migration sources and migration tasks.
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
