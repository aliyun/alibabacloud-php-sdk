<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Privatelink\V20200415;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AddUserToVpcEndpointServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AddUserToVpcEndpointServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AddZoneToVpcEndpointRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AddZoneToVpcEndpointResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AttachResourceToVpcEndpointServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AttachResourceToVpcEndpointServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AttachSecurityGroupToVpcEndpointRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\AttachSecurityGroupToVpcEndpointResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\CheckProductOpenResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\CreateVpcEndpointRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\CreateVpcEndpointResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\CreateVpcEndpointServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\CreateVpcEndpointServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DeleteVpcEndpointRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DeleteVpcEndpointResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DeleteVpcEndpointServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DeleteVpcEndpointServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DescribeZonesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DescribeZonesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DetachResourceFromVpcEndpointServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DetachResourceFromVpcEndpointServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DetachSecurityGroupFromVpcEndpointRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DetachSecurityGroupFromVpcEndpointResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DisableVpcEndpointConnectionRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DisableVpcEndpointConnectionResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DisableVpcEndpointZoneConnectionRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\DisableVpcEndpointZoneConnectionResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\EnableVpcEndpointConnectionRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\EnableVpcEndpointConnectionResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\EnableVpcEndpointZoneConnectionRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\EnableVpcEndpointZoneConnectionResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\GetVpcEndpointAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\GetVpcEndpointAttributeResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\GetVpcEndpointServiceAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\GetVpcEndpointServiceAttributeResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointConnectionsRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointConnectionsResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointSecurityGroupsRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointSecurityGroupsResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServiceResourcesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServiceResourcesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServicesByEndUserRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServicesByEndUserResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServicesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServicesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServiceUsersRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointServiceUsersResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointsRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointsResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointZonesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\ListVpcEndpointZonesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\OpenPrivateLinkServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\OpenPrivateLinkServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\RemoveUserFromVpcEndpointServiceRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\RemoveUserFromVpcEndpointServiceResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\RemoveZoneFromVpcEndpointRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\RemoveZoneFromVpcEndpointResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointAttributeResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointConnectionAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointConnectionAttributeResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointServiceAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointServiceAttributeResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointServiceResourceAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointServiceResourceAttributeResponse;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointZoneConnectionResourceAttributeRequest;
use AlibabaCloud\SDK\Privatelink\V20200415\Models\UpdateVpcEndpointZoneConnectionResourceAttributeResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Privatelink extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Privatelink';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('privatelink', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds an account to the service whitelist of an endpoint service.
     *
     * @remarks
     * - Before adding an account to the service whitelist, ensure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **AddUserToVpcEndpointService** operation does not support concurrent additions of accounts to the service whitelist within the same Alibaba Cloud account.
     *
     * @param request - AddUserToVpcEndpointServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToVpcEndpointServiceResponse
     *
     * @param AddUserToVpcEndpointServiceRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return AddUserToVpcEndpointServiceResponse
     */
    public function addUserToVpcEndpointServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->userARN) {
            @$query['UserARN'] = $request->userARN;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddUserToVpcEndpointService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUserToVpcEndpointServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an account to the service whitelist of an endpoint service.
     *
     * @remarks
     * - Before adding an account to the service whitelist, ensure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **AddUserToVpcEndpointService** operation does not support concurrent additions of accounts to the service whitelist within the same Alibaba Cloud account.
     *
     * @param request - AddUserToVpcEndpointServiceRequest
     *
     * @returns AddUserToVpcEndpointServiceResponse
     *
     * @param AddUserToVpcEndpointServiceRequest $request
     *
     * @return AddUserToVpcEndpointServiceResponse
     */
    public function addUserToVpcEndpointService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUserToVpcEndpointServiceWithOptions($request, $runtime);
    }

    /**
     * Adds a zone to an endpoint.
     *
     * @remarks
     * - **AddZoneToVpcEndpoint** is an asynchronous operation. After you send a request, the system returns a request ID, but the endpoint zone has not been added yet. The system adds the zone in the background. You can call [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) to query the status of the endpoint zone:
     *     - If the endpoint zone is in the **Creating** state, the endpoint zone is being added.
     *     - If you can find the zone in the endpoint, the endpoint zone has been added.
     * - **AddZoneToVpcEndpoint** does not support concurrently adding zones to the same endpoint instance.
     *
     * @param request - AddZoneToVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddZoneToVpcEndpointResponse
     *
     * @param AddZoneToVpcEndpointRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return AddZoneToVpcEndpointResponse
     */
    public function addZoneToVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->ipv6Address) {
            @$query['Ipv6Address'] = $request->ipv6Address;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        if (null !== $request->ip) {
            @$query['ip'] = $request->ip;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddZoneToVpcEndpoint',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddZoneToVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a zone to an endpoint.
     *
     * @remarks
     * - **AddZoneToVpcEndpoint** is an asynchronous operation. After you send a request, the system returns a request ID, but the endpoint zone has not been added yet. The system adds the zone in the background. You can call [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) to query the status of the endpoint zone:
     *     - If the endpoint zone is in the **Creating** state, the endpoint zone is being added.
     *     - If you can find the zone in the endpoint, the endpoint zone has been added.
     * - **AddZoneToVpcEndpoint** does not support concurrently adding zones to the same endpoint instance.
     *
     * @param request - AddZoneToVpcEndpointRequest
     *
     * @returns AddZoneToVpcEndpointResponse
     *
     * @param AddZoneToVpcEndpointRequest $request
     *
     * @return AddZoneToVpcEndpointResponse
     */
    public function addZoneToVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addZoneToVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Adds a service resource to an endpoint service by calling the AttachResourceToVpcEndpointService operation.
     *
     * @remarks
     * - Before you add a service resource to an endpoint service, make sure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **AttachResourceToVpcEndpointService** operation does not support concurrently adding service resources to the same endpoint service instance.
     *
     * @param request - AttachResourceToVpcEndpointServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachResourceToVpcEndpointServiceResponse
     *
     * @param AttachResourceToVpcEndpointServiceRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return AttachResourceToVpcEndpointServiceResponse
     */
    public function attachResourceToVpcEndpointServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachResourceToVpcEndpointService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachResourceToVpcEndpointServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a service resource to an endpoint service by calling the AttachResourceToVpcEndpointService operation.
     *
     * @remarks
     * - Before you add a service resource to an endpoint service, make sure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **AttachResourceToVpcEndpointService** operation does not support concurrently adding service resources to the same endpoint service instance.
     *
     * @param request - AttachResourceToVpcEndpointServiceRequest
     *
     * @returns AttachResourceToVpcEndpointServiceResponse
     *
     * @param AttachResourceToVpcEndpointServiceRequest $request
     *
     * @return AttachResourceToVpcEndpointServiceResponse
     */
    public function attachResourceToVpcEndpointService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachResourceToVpcEndpointServiceWithOptions($request, $runtime);
    }

    /**
     * Calls the AttachSecurityGroupToVpcEndpoint operation to add an endpoint to a security group.
     *
     * @remarks
     * - **AttachSecurityGroupToVpcEndpoint** is an asynchronous operation. After you send a request, the system returns a request ID, but the operation is still being performed in the background. You can call [ListVpcEndpoints](https://help.aliyun.com/document_detail/183558.html) to query the status of the endpoint:
     *     - If the endpoint is in the **Pending** state, the endpoint is being added.
     *     - If the endpoint is in the **Active** state, the endpoint is added.
     * - **AttachSecurityGroupToVpcEndpoint** does not support concurrently adding the same endpoint instance to a security group.
     *
     * @param request - AttachSecurityGroupToVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachSecurityGroupToVpcEndpointResponse
     *
     * @param AttachSecurityGroupToVpcEndpointRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return AttachSecurityGroupToVpcEndpointResponse
     */
    public function attachSecurityGroupToVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityGroupId) {
            @$query['SecurityGroupId'] = $request->securityGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AttachSecurityGroupToVpcEndpoint',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachSecurityGroupToVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the AttachSecurityGroupToVpcEndpoint operation to add an endpoint to a security group.
     *
     * @remarks
     * - **AttachSecurityGroupToVpcEndpoint** is an asynchronous operation. After you send a request, the system returns a request ID, but the operation is still being performed in the background. You can call [ListVpcEndpoints](https://help.aliyun.com/document_detail/183558.html) to query the status of the endpoint:
     *     - If the endpoint is in the **Pending** state, the endpoint is being added.
     *     - If the endpoint is in the **Active** state, the endpoint is added.
     * - **AttachSecurityGroupToVpcEndpoint** does not support concurrently adding the same endpoint instance to a security group.
     *
     * @param request - AttachSecurityGroupToVpcEndpointRequest
     *
     * @returns AttachSecurityGroupToVpcEndpointResponse
     *
     * @param AttachSecurityGroupToVpcEndpointRequest $request
     *
     * @return AttachSecurityGroupToVpcEndpointResponse
     */
    public function attachSecurityGroupToVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachSecurityGroupToVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Changes the resource group.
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

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2020-04-15',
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
     * Changes the resource group.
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
     * Calls the CheckProductOpen operation to query whether PrivateLink is activated.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckProductOpenResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return CheckProductOpenResponse
     */
    public function checkProductOpenWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'CheckProductOpen',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckProductOpenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the CheckProductOpen operation to query whether PrivateLink is activated.
     *
     * @returns CheckProductOpenResponse
     *
     * @return CheckProductOpenResponse
     */
    public function checkProductOpen()
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkProductOpenWithOptions($runtime);
    }

    /**
     * Creates an endpoint.
     *
     * @remarks
     * The **CreateVpcEndpoint** operation is asynchronous. The system returns an instance ID, but the endpoint is not yet created and background tasks are still running. You can call the [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/469349.html) operation to query the creation status of the endpoint:
     * - When the endpoint is in the **Creating** state, the endpoint is being created.
     * - When the endpoint is in the **Active** state, the endpoint is created.
     *
     * @param request - CreateVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVpcEndpointResponse
     *
     * @param CreateVpcEndpointRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateVpcEndpointResponse
     */
    public function createVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addressIpVersion) {
            @$query['AddressIpVersion'] = $request->addressIpVersion;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->crossRegionBandwidth) {
            @$query['CrossRegionBandwidth'] = $request->crossRegionBandwidth;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointDescription) {
            @$query['EndpointDescription'] = $request->endpointDescription;
        }

        if (null !== $request->endpointName) {
            @$query['EndpointName'] = $request->endpointName;
        }

        if (null !== $request->endpointType) {
            @$query['EndpointType'] = $request->endpointType;
        }

        if (null !== $request->linkType) {
            @$query['LinkType'] = $request->linkType;
        }

        if (null !== $request->policyDocument) {
            @$query['PolicyDocument'] = $request->policyDocument;
        }

        if (null !== $request->protectedEnabled) {
            @$query['ProtectedEnabled'] = $request->protectedEnabled;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceConfigurationId) {
            @$query['ResourceConfigurationId'] = $request->resourceConfigurationId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->securityGroupId) {
            @$query['SecurityGroupId'] = $request->securityGroupId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->serviceRegionId) {
            @$query['ServiceRegionId'] = $request->serviceRegionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->zone) {
            @$query['Zone'] = $request->zone;
        }

        if (null !== $request->zoneAffinityEnabled) {
            @$query['ZoneAffinityEnabled'] = $request->zoneAffinityEnabled;
        }

        if (null !== $request->zonePrivateIpAddressCount) {
            @$query['ZonePrivateIpAddressCount'] = $request->zonePrivateIpAddressCount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateVpcEndpoint',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an endpoint.
     *
     * @remarks
     * The **CreateVpcEndpoint** operation is asynchronous. The system returns an instance ID, but the endpoint is not yet created and background tasks are still running. You can call the [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/469349.html) operation to query the creation status of the endpoint:
     * - When the endpoint is in the **Creating** state, the endpoint is being created.
     * - When the endpoint is in the **Active** state, the endpoint is created.
     *
     * @param request - CreateVpcEndpointRequest
     *
     * @returns CreateVpcEndpointResponse
     *
     * @param CreateVpcEndpointRequest $request
     *
     * @return CreateVpcEndpointResponse
     */
    public function createVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Calls the CreateVpcEndpointService operation to create an endpoint service.
     *
     * @remarks
     * - Before you create an endpoint service, make sure that you have created a load balancing resource that supports PrivateLink. For more information, see [Create a load balancer instance](https://help.aliyun.com/document_detail/174064.html).
     * - **CreateVpcEndpointService** is an asynchronous operation. After a request is sent, the system returns an instance ID while the endpoint service is being created as a background node. You can invoke [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/183542.html) to query the creation status of the endpoint service:
     *      - If the endpoint service is in the **Creating** state, the endpoint service is being created.
     *      - If the endpoint service is in the **Active** state, the endpoint service is created.
     *
     * @param request - CreateVpcEndpointServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVpcEndpointServiceResponse
     *
     * @param CreateVpcEndpointServiceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateVpcEndpointServiceResponse
     */
    public function createVpcEndpointServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addressIpVersion) {
            @$query['AddressIpVersion'] = $request->addressIpVersion;
        }

        if (null !== $request->autoAcceptEnabled) {
            @$query['AutoAcceptEnabled'] = $request->autoAcceptEnabled;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->payer) {
            @$query['Payer'] = $request->payer;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resource) {
            @$query['Resource'] = $request->resource;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->serviceDescription) {
            @$query['ServiceDescription'] = $request->serviceDescription;
        }

        if (null !== $request->serviceResourceType) {
            @$query['ServiceResourceType'] = $request->serviceResourceType;
        }

        if (null !== $request->serviceSupportIPv6) {
            @$query['ServiceSupportIPv6'] = $request->serviceSupportIPv6;
        }

        if (null !== $request->supportedRegionList) {
            @$query['SupportedRegionList'] = $request->supportedRegionList;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->zoneAffinityEnabled) {
            @$query['ZoneAffinityEnabled'] = $request->zoneAffinityEnabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateVpcEndpointService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVpcEndpointServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the CreateVpcEndpointService operation to create an endpoint service.
     *
     * @remarks
     * - Before you create an endpoint service, make sure that you have created a load balancing resource that supports PrivateLink. For more information, see [Create a load balancer instance](https://help.aliyun.com/document_detail/174064.html).
     * - **CreateVpcEndpointService** is an asynchronous operation. After a request is sent, the system returns an instance ID while the endpoint service is being created as a background node. You can invoke [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/183542.html) to query the creation status of the endpoint service:
     *      - If the endpoint service is in the **Creating** state, the endpoint service is being created.
     *      - If the endpoint service is in the **Active** state, the endpoint service is created.
     *
     * @param request - CreateVpcEndpointServiceRequest
     *
     * @returns CreateVpcEndpointServiceResponse
     *
     * @param CreateVpcEndpointServiceRequest $request
     *
     * @return CreateVpcEndpointServiceResponse
     */
    public function createVpcEndpointService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVpcEndpointServiceWithOptions($request, $runtime);
    }

    /**
     * Deletes an endpoint.
     *
     * @remarks
     * - Before deleting an endpoint, delete the zones that have been added to the endpoint.
     * - **DeleteVpcEndpoint** is an asynchronous operation. After you send a request, the system returns a request ID, but the endpoint is not yet deleted. The deletion task continues to run in the background. You can call [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/469349.html) to query the deletion status of the endpoint:
     *   - If the endpoint is in the **Deleting** state, the endpoint is being deleted.
     *   - If the specified endpoint cannot be found, the endpoint is deleted.
     *
     * @param request - DeleteVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVpcEndpointResponse
     *
     * @param DeleteVpcEndpointRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteVpcEndpointResponse
     */
    public function deleteVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteVpcEndpoint',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an endpoint.
     *
     * @remarks
     * - Before deleting an endpoint, delete the zones that have been added to the endpoint.
     * - **DeleteVpcEndpoint** is an asynchronous operation. After you send a request, the system returns a request ID, but the endpoint is not yet deleted. The deletion task continues to run in the background. You can call [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/469349.html) to query the deletion status of the endpoint:
     *   - If the endpoint is in the **Deleting** state, the endpoint is being deleted.
     *   - If the specified endpoint cannot be found, the endpoint is deleted.
     *
     * @param request - DeleteVpcEndpointRequest
     *
     * @returns DeleteVpcEndpointResponse
     *
     * @param DeleteVpcEndpointRequest $request
     *
     * @return DeleteVpcEndpointResponse
     */
    public function deleteVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Deletes an endpoint service.
     *
     * @remarks
     * - Before you delete an endpoint service, disconnect endpoint connections and remove service resources.
     * - **DeleteVpcEndpointService** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/183542.html) to query the deletion status of the endpoint service:
     *     - If the endpoint service is in the **Deleting** state, the endpoint service is being deleted.
     *   - If the endpoint service cannot be found, the endpoint service is deleted.
     * - **DeleteVpcEndpointService** does not support concurrent deletion of endpoint services within the same Alibaba Cloud account.
     *
     * @param request - DeleteVpcEndpointServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVpcEndpointServiceResponse
     *
     * @param DeleteVpcEndpointServiceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteVpcEndpointServiceResponse
     */
    public function deleteVpcEndpointServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteVpcEndpointService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVpcEndpointServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an endpoint service.
     *
     * @remarks
     * - Before you delete an endpoint service, disconnect endpoint connections and remove service resources.
     * - **DeleteVpcEndpointService** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/183542.html) to query the deletion status of the endpoint service:
     *     - If the endpoint service is in the **Deleting** state, the endpoint service is being deleted.
     *   - If the endpoint service cannot be found, the endpoint service is deleted.
     * - **DeleteVpcEndpointService** does not support concurrent deletion of endpoint services within the same Alibaba Cloud account.
     *
     * @param request - DeleteVpcEndpointServiceRequest
     *
     * @returns DeleteVpcEndpointServiceResponse
     *
     * @param DeleteVpcEndpointServiceRequest $request
     *
     * @return DeleteVpcEndpointServiceResponse
     */
    public function deleteVpcEndpointService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVpcEndpointServiceWithOptions($request, $runtime);
    }

    /**
     * Queries the regions supported by PrivateLink.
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceResourceType) {
            @$query['ServiceResourceType'] = $request->serviceResourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2020-04-15',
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
     * Queries the regions supported by PrivateLink.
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
     * Queries the list of zones supported by PrivateLink in a specified region. In cross-region scenarios, the zones supported on the endpoint side and the endpoint service side are independent of each other. This operation allows you to query the supported zones for the endpoint side and the endpoint service side separately.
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
        if (null !== $request->crossRegion) {
            @$query['CrossRegion'] = $request->crossRegion;
        }

        if (null !== $request->crossRegionSide) {
            @$query['CrossRegionSide'] = $request->crossRegionSide;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceResourceType) {
            @$query['ServiceResourceType'] = $request->serviceResourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeZones',
            'version' => '2020-04-15',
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
     * Queries the list of zones supported by PrivateLink in a specified region. In cross-region scenarios, the zones supported on the endpoint side and the endpoint service side are independent of each other. This operation allows you to query the supported zones for the endpoint side and the endpoint service side separately.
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
     * Calls the DetachResourceFromVpcEndpointService operation to remove a service resource from an endpoint service.
     *
     * @remarks
     * - Before you remove a service resource from an endpoint service, make sure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **DetachResourceFromVpcEndpointService** operation does not support concurrent removal of service resources from the same endpoint service instance.
     *
     * @param request - DetachResourceFromVpcEndpointServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachResourceFromVpcEndpointServiceResponse
     *
     * @param DetachResourceFromVpcEndpointServiceRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DetachResourceFromVpcEndpointServiceResponse
     */
    public function detachResourceFromVpcEndpointServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachResourceFromVpcEndpointService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachResourceFromVpcEndpointServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DetachResourceFromVpcEndpointService operation to remove a service resource from an endpoint service.
     *
     * @remarks
     * - Before you remove a service resource from an endpoint service, make sure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **DetachResourceFromVpcEndpointService** operation does not support concurrent removal of service resources from the same endpoint service instance.
     *
     * @param request - DetachResourceFromVpcEndpointServiceRequest
     *
     * @returns DetachResourceFromVpcEndpointServiceResponse
     *
     * @param DetachResourceFromVpcEndpointServiceRequest $request
     *
     * @return DetachResourceFromVpcEndpointServiceResponse
     */
    public function detachResourceFromVpcEndpointService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachResourceFromVpcEndpointServiceWithOptions($request, $runtime);
    }

    /**
     * Removes an endpoint from a security group by calling the DetachSecurityGroupFromVpcEndpoint operation.
     *
     * @remarks
     * - **DetachSecurityGroupFromVpcEndpoint** is an asynchronous operation. After a request is sent, the system returns a request ID, but the endpoint has not yet been removed from the security group. The removal task continues in the background. You can call [ListVpcEndpoints](https://help.aliyun.com/document_detail/183558.html) to query the removal status of the endpoint:
     *
     *     - If the endpoint is in the **Pending** state, the endpoint is being removed.
     *     - If the endpoint cannot be found in the security group, the endpoint has been removed.
     * - **DetachSecurityGroupFromVpcEndpoint** does not support concurrently removing the same endpoint instance from a security group.
     *
     * @param request - DetachSecurityGroupFromVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachSecurityGroupFromVpcEndpointResponse
     *
     * @param DetachSecurityGroupFromVpcEndpointRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DetachSecurityGroupFromVpcEndpointResponse
     */
    public function detachSecurityGroupFromVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->securityGroupId) {
            @$query['SecurityGroupId'] = $request->securityGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DetachSecurityGroupFromVpcEndpoint',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachSecurityGroupFromVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an endpoint from a security group by calling the DetachSecurityGroupFromVpcEndpoint operation.
     *
     * @remarks
     * - **DetachSecurityGroupFromVpcEndpoint** is an asynchronous operation. After a request is sent, the system returns a request ID, but the endpoint has not yet been removed from the security group. The removal task continues in the background. You can call [ListVpcEndpoints](https://help.aliyun.com/document_detail/183558.html) to query the removal status of the endpoint:
     *
     *     - If the endpoint is in the **Pending** state, the endpoint is being removed.
     *     - If the endpoint cannot be found in the security group, the endpoint has been removed.
     * - **DetachSecurityGroupFromVpcEndpoint** does not support concurrently removing the same endpoint instance from a security group.
     *
     * @param request - DetachSecurityGroupFromVpcEndpointRequest
     *
     * @returns DetachSecurityGroupFromVpcEndpointResponse
     *
     * @param DetachSecurityGroupFromVpcEndpointRequest $request
     *
     * @return DetachSecurityGroupFromVpcEndpointResponse
     */
    public function detachSecurityGroupFromVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachSecurityGroupFromVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Rejects a connection request from an endpoint.
     *
     * @remarks
     * - **DisableVpcEndpointConnection** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call the [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/183568.html) operation to query the state of the endpoint connection.
     *   - If the endpoint connection is in the **Disconnecting** state, the endpoint is being disconnected from the endpoint service.
     *   - If the endpoint connection is in the **Disconnected** state, the endpoint is disconnected from the endpoint service.
     * - You cannot repeatedly call the **DisableVpcEndpointConnection** operation to allow an endpoint service to reject a connection request from an endpoint within a specified period of time.
     *
     * @param request - DisableVpcEndpointConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableVpcEndpointConnectionResponse
     *
     * @param DisableVpcEndpointConnectionRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DisableVpcEndpointConnectionResponse
     */
    public function disableVpcEndpointConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableVpcEndpointConnection',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableVpcEndpointConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rejects a connection request from an endpoint.
     *
     * @remarks
     * - **DisableVpcEndpointConnection** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call the [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/183568.html) operation to query the state of the endpoint connection.
     *   - If the endpoint connection is in the **Disconnecting** state, the endpoint is being disconnected from the endpoint service.
     *   - If the endpoint connection is in the **Disconnected** state, the endpoint is disconnected from the endpoint service.
     * - You cannot repeatedly call the **DisableVpcEndpointConnection** operation to allow an endpoint service to reject a connection request from an endpoint within a specified period of time.
     *
     * @param request - DisableVpcEndpointConnectionRequest
     *
     * @returns DisableVpcEndpointConnectionResponse
     *
     * @param DisableVpcEndpointConnectionRequest $request
     *
     * @return DisableVpcEndpointConnectionResponse
     */
    public function disableVpcEndpointConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableVpcEndpointConnectionWithOptions($request, $runtime);
    }

    /**
     * Calls the DisableVpcEndpointZoneConnection operation to disconnect an endpoint zone connection.
     *
     * @remarks
     * - You can call this operation only when the endpoint connection is in the **Connected** state and the endpoint zone is in the **Connected** or **Migrated** state.
     * - **DisableVpcEndpointZoneConnection** is an asynchronous operation. After a request is sent, the system returns a request ID, but the disconnection of the endpoint zone connection is not yet complete and the task continues to run in the background. You can call [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) to query the connection status of the endpoint zone:
     *     - If the endpoint zone is in the **Disconnecting** state, the connection is being disconnected.
     *     - If the endpoint zone is in the **Disconnected** state, the connection is disconnected.
     * - **DisableVpcEndpointZoneConnection** does not support concurrent disconnection requests for the same endpoint instance in the same zone.
     *
     * @param request - DisableVpcEndpointZoneConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableVpcEndpointZoneConnectionResponse
     *
     * @param DisableVpcEndpointZoneConnectionRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DisableVpcEndpointZoneConnectionResponse
     */
    public function disableVpcEndpointZoneConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replacedResource) {
            @$query['ReplacedResource'] = $request->replacedResource;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableVpcEndpointZoneConnection',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableVpcEndpointZoneConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DisableVpcEndpointZoneConnection operation to disconnect an endpoint zone connection.
     *
     * @remarks
     * - You can call this operation only when the endpoint connection is in the **Connected** state and the endpoint zone is in the **Connected** or **Migrated** state.
     * - **DisableVpcEndpointZoneConnection** is an asynchronous operation. After a request is sent, the system returns a request ID, but the disconnection of the endpoint zone connection is not yet complete and the task continues to run in the background. You can call [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) to query the connection status of the endpoint zone:
     *     - If the endpoint zone is in the **Disconnecting** state, the connection is being disconnected.
     *     - If the endpoint zone is in the **Disconnected** state, the connection is disconnected.
     * - **DisableVpcEndpointZoneConnection** does not support concurrent disconnection requests for the same endpoint instance in the same zone.
     *
     * @param request - DisableVpcEndpointZoneConnectionRequest
     *
     * @returns DisableVpcEndpointZoneConnectionResponse
     *
     * @param DisableVpcEndpointZoneConnectionRequest $request
     *
     * @return DisableVpcEndpointZoneConnectionResponse
     */
    public function disableVpcEndpointZoneConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableVpcEndpointZoneConnectionWithOptions($request, $runtime);
    }

    /**
     * Accepts an endpoint connection request for an endpoint service by calling the EnableVpcEndpointConnection operation.
     *
     * @remarks
     * - **EnableVpcEndpointConnection** is an asynchronous operation. After a request is sent, the system returns a request ID, but the endpoint service connection is not yet established and the connection node is still running in the background. You can invoke the [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/183568.html) operation to query the endpoint service connection status:
     *     - If the connection is in the **Connecting** state, the endpoint service connection is being established.
     *     - If the connection is in the **Connected** state, the endpoint service connection is established.
     * - **EnableVpcEndpointConnection** does not support concurrent requests to accept endpoint connections within the same Alibaba Cloud account.
     *
     * @param request - EnableVpcEndpointConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableVpcEndpointConnectionResponse
     *
     * @param EnableVpcEndpointConnectionRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return EnableVpcEndpointConnectionResponse
     */
    public function enableVpcEndpointConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->trafficControlMode) {
            @$query['TrafficControlMode'] = $request->trafficControlMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableVpcEndpointConnection',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableVpcEndpointConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Accepts an endpoint connection request for an endpoint service by calling the EnableVpcEndpointConnection operation.
     *
     * @remarks
     * - **EnableVpcEndpointConnection** is an asynchronous operation. After a request is sent, the system returns a request ID, but the endpoint service connection is not yet established and the connection node is still running in the background. You can invoke the [GetVpcEndpointAttribute](https://help.aliyun.com/document_detail/183568.html) operation to query the endpoint service connection status:
     *     - If the connection is in the **Connecting** state, the endpoint service connection is being established.
     *     - If the connection is in the **Connected** state, the endpoint service connection is established.
     * - **EnableVpcEndpointConnection** does not support concurrent requests to accept endpoint connections within the same Alibaba Cloud account.
     *
     * @param request - EnableVpcEndpointConnectionRequest
     *
     * @returns EnableVpcEndpointConnectionResponse
     *
     * @param EnableVpcEndpointConnectionRequest $request
     *
     * @return EnableVpcEndpointConnectionResponse
     */
    public function enableVpcEndpointConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableVpcEndpointConnectionWithOptions($request, $runtime);
    }

    /**
     * Allows connections to endpoint zones.
     *
     * @remarks
     * - You can call this operation only when the state of the endpoint is **Connected** and the state of the associated zone is **Disconnected**.
     * - **EnableVpcEndpointZoneConnection** is an asynchronous operation. After you send a request, the system returns a request ID and runs the task in the background. You can call the [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) operation to check whether the endpoint service accepts a connection request from the endpoint in the associated zone.
     *   - If the zone is in the **Connecting** state, the endpoint service is accepting the connection request from the endpoint.
     *   - If the zone is in the **Connected** state, the endpoint service has accepted the connection request from the endpoint.
     * - You cannot repeatedly call the **EnableVpcEndpointZoneConnection** operation to allow an endpoint service to accept a connection request from an endpoint in the associated zone within a specified period of time.
     *
     * @param request - EnableVpcEndpointZoneConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableVpcEndpointZoneConnectionResponse
     *
     * @param EnableVpcEndpointZoneConnectionRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return EnableVpcEndpointZoneConnectionResponse
     */
    public function enableVpcEndpointZoneConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableVpcEndpointZoneConnection',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableVpcEndpointZoneConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Allows connections to endpoint zones.
     *
     * @remarks
     * - You can call this operation only when the state of the endpoint is **Connected** and the state of the associated zone is **Disconnected**.
     * - **EnableVpcEndpointZoneConnection** is an asynchronous operation. After you send a request, the system returns a request ID and runs the task in the background. You can call the [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) operation to check whether the endpoint service accepts a connection request from the endpoint in the associated zone.
     *   - If the zone is in the **Connecting** state, the endpoint service is accepting the connection request from the endpoint.
     *   - If the zone is in the **Connected** state, the endpoint service has accepted the connection request from the endpoint.
     * - You cannot repeatedly call the **EnableVpcEndpointZoneConnection** operation to allow an endpoint service to accept a connection request from an endpoint in the associated zone within a specified period of time.
     *
     * @param request - EnableVpcEndpointZoneConnectionRequest
     *
     * @returns EnableVpcEndpointZoneConnectionResponse
     *
     * @param EnableVpcEndpointZoneConnectionRequest $request
     *
     * @return EnableVpcEndpointZoneConnectionResponse
     */
    public function enableVpcEndpointZoneConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableVpcEndpointZoneConnectionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the attributes of an endpoint.
     *
     * @param request - GetVpcEndpointAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVpcEndpointAttributeResponse
     *
     * @param GetVpcEndpointAttributeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetVpcEndpointAttributeResponse
     */
    public function getVpcEndpointAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVpcEndpointAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVpcEndpointAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the attributes of an endpoint.
     *
     * @param request - GetVpcEndpointAttributeRequest
     *
     * @returns GetVpcEndpointAttributeResponse
     *
     * @param GetVpcEndpointAttributeRequest $request
     *
     * @return GetVpcEndpointAttributeResponse
     */
    public function getVpcEndpointAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVpcEndpointAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the attributes of an endpoint service that belongs to the current account.
     *
     * @param request - GetVpcEndpointServiceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVpcEndpointServiceAttributeResponse
     *
     * @param GetVpcEndpointServiceAttributeRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetVpcEndpointServiceAttributeResponse
     */
    public function getVpcEndpointServiceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVpcEndpointServiceAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVpcEndpointServiceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the attributes of an endpoint service that belongs to the current account.
     *
     * @param request - GetVpcEndpointServiceAttributeRequest
     *
     * @returns GetVpcEndpointServiceAttributeResponse
     *
     * @param GetVpcEndpointServiceAttributeRequest $request
     *
     * @return GetVpcEndpointServiceAttributeResponse
     */
    public function getVpcEndpointServiceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVpcEndpointServiceAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the tags that are bound to resources.
     *
     * @remarks
     * - Specify at least **ResourceId.N** or **Tag.N** (**Tag.N.Key** and **Tag.N.Value**) in the request to determine the objects to query.
     * - **Tag.N** is a tag of a resource and consists of a key-value pair. If you specify only **Tag.N.Key**, all tag values associated with the tag key are returned. If you specify only **Tag.N.Value**, an error is returned.
     * - If you specify both **Tag.N** and **ResourceId.N** to filter tags, **ResourceId.N** must match all specified tag key-value pairs.
     * - If you specify multiple tag key-value pairs, the resources that contain all specified key-value pairs are returned.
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
            'version' => '2020-04-15',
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
     * Queries the tags that are bound to resources.
     *
     * @remarks
     * - Specify at least **ResourceId.N** or **Tag.N** (**Tag.N.Key** and **Tag.N.Value**) in the request to determine the objects to query.
     * - **Tag.N** is a tag of a resource and consists of a key-value pair. If you specify only **Tag.N.Key**, all tag values associated with the tag key are returned. If you specify only **Tag.N.Value**, an error is returned.
     * - If you specify both **Tag.N** and **ResourceId.N** to filter tags, **ResourceId.N** must match all specified tag key-value pairs.
     * - If you specify multiple tag key-value pairs, the resources that contain all specified key-value pairs are returned.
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
     * Queries endpoint connections by calling the ListVpcEndpointConnections operation.
     *
     * @param request - ListVpcEndpointConnectionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointConnectionsResponse
     *
     * @param ListVpcEndpointConnectionsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListVpcEndpointConnectionsResponse
     */
    public function listVpcEndpointConnectionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectionStatus) {
            @$query['ConnectionStatus'] = $request->connectionStatus;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->endpointOwnerId) {
            @$query['EndpointOwnerId'] = $request->endpointOwnerId;
        }

        if (null !== $request->eniId) {
            @$query['EniId'] = $request->eniId;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->replacedResourceId) {
            @$query['ReplacedResourceId'] = $request->replacedResourceId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointConnections',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointConnectionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries endpoint connections by calling the ListVpcEndpointConnections operation.
     *
     * @param request - ListVpcEndpointConnectionsRequest
     *
     * @returns ListVpcEndpointConnectionsResponse
     *
     * @param ListVpcEndpointConnectionsRequest $request
     *
     * @return ListVpcEndpointConnectionsResponse
     */
    public function listVpcEndpointConnections($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointConnectionsWithOptions($request, $runtime);
    }

    /**
     * Calls the ListVpcEndpointSecurityGroups operation to query the security groups that are associated with an endpoint.
     *
     * @param request - ListVpcEndpointSecurityGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointSecurityGroupsResponse
     *
     * @param ListVpcEndpointSecurityGroupsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListVpcEndpointSecurityGroupsResponse
     */
    public function listVpcEndpointSecurityGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointSecurityGroups',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointSecurityGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ListVpcEndpointSecurityGroups operation to query the security groups that are associated with an endpoint.
     *
     * @param request - ListVpcEndpointSecurityGroupsRequest
     *
     * @returns ListVpcEndpointSecurityGroupsResponse
     *
     * @param ListVpcEndpointSecurityGroupsRequest $request
     *
     * @return ListVpcEndpointSecurityGroupsResponse
     */
    public function listVpcEndpointSecurityGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointSecurityGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the service resources that are added to an endpoint service.
     *
     * @param request - ListVpcEndpointServiceResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointServiceResourcesResponse
     *
     * @param ListVpcEndpointServiceResourcesRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ListVpcEndpointServiceResourcesResponse
     */
    public function listVpcEndpointServiceResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointServiceResources',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointServiceResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the service resources that are added to an endpoint service.
     *
     * @param request - ListVpcEndpointServiceResourcesRequest
     *
     * @returns ListVpcEndpointServiceResourcesResponse
     *
     * @param ListVpcEndpointServiceResourcesRequest $request
     *
     * @return ListVpcEndpointServiceResourcesResponse
     */
    public function listVpcEndpointServiceResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointServiceResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries the service whitelist of an endpoint service.
     *
     * @param request - ListVpcEndpointServiceUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointServiceUsersResponse
     *
     * @param ListVpcEndpointServiceUsersRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListVpcEndpointServiceUsersResponse
     */
    public function listVpcEndpointServiceUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->userARN) {
            @$query['UserARN'] = $request->userARN;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->userListType) {
            @$query['UserListType'] = $request->userListType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointServiceUsers',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointServiceUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the service whitelist of an endpoint service.
     *
     * @param request - ListVpcEndpointServiceUsersRequest
     *
     * @returns ListVpcEndpointServiceUsersResponse
     *
     * @param ListVpcEndpointServiceUsersRequest $request
     *
     * @return ListVpcEndpointServiceUsersResponse
     */
    public function listVpcEndpointServiceUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointServiceUsersWithOptions($request, $runtime);
    }

    /**
     * Queries the endpoint services that belong to the current account.
     *
     * @param request - ListVpcEndpointServicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointServicesResponse
     *
     * @param ListVpcEndpointServicesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListVpcEndpointServicesResponse
     */
    public function listVpcEndpointServicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addressIpVersion) {
            @$query['AddressIpVersion'] = $request->addressIpVersion;
        }

        if (null !== $request->autoAcceptEnabled) {
            @$query['AutoAcceptEnabled'] = $request->autoAcceptEnabled;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->serviceBusinessStatus) {
            @$query['ServiceBusinessStatus'] = $request->serviceBusinessStatus;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->serviceResourceType) {
            @$query['ServiceResourceType'] = $request->serviceResourceType;
        }

        if (null !== $request->serviceStatus) {
            @$query['ServiceStatus'] = $request->serviceStatus;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->zoneAffinityEnabled) {
            @$query['ZoneAffinityEnabled'] = $request->zoneAffinityEnabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointServices',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the endpoint services that belong to the current account.
     *
     * @param request - ListVpcEndpointServicesRequest
     *
     * @returns ListVpcEndpointServicesResponse
     *
     * @param ListVpcEndpointServicesRequest $request
     *
     * @return ListVpcEndpointServicesResponse
     */
    public function listVpcEndpointServices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointServicesWithOptions($request, $runtime);
    }

    /**
     * Calls the ListVpcEndpointServicesByEndUser operation to query the endpoint service information in the authorization whitelist of the current account, including services under the current account and other accounts. This covers services that you can use to create an endpoint for association, and services that are already associated with created endpoints.
     *
     * @param request - ListVpcEndpointServicesByEndUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointServicesByEndUserResponse
     *
     * @param ListVpcEndpointServicesByEndUserRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ListVpcEndpointServicesByEndUserResponse
     */
    public function listVpcEndpointServicesByEndUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->serviceRegionId) {
            @$query['ServiceRegionId'] = $request->serviceRegionId;
        }

        if (null !== $request->serviceType) {
            @$query['ServiceType'] = $request->serviceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointServicesByEndUser',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointServicesByEndUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ListVpcEndpointServicesByEndUser operation to query the endpoint service information in the authorization whitelist of the current account, including services under the current account and other accounts. This covers services that you can use to create an endpoint for association, and services that are already associated with created endpoints.
     *
     * @param request - ListVpcEndpointServicesByEndUserRequest
     *
     * @returns ListVpcEndpointServicesByEndUserResponse
     *
     * @param ListVpcEndpointServicesByEndUserRequest $request
     *
     * @return ListVpcEndpointServicesByEndUserResponse
     */
    public function listVpcEndpointServicesByEndUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointServicesByEndUserWithOptions($request, $runtime);
    }

    /**
     * Call the ListVpcEndpointZones operation to query the zones of an endpoint.
     *
     * @param request - ListVpcEndpointZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointZonesResponse
     *
     * @param ListVpcEndpointZonesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListVpcEndpointZonesResponse
     */
    public function listVpcEndpointZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpointZones',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call the ListVpcEndpointZones operation to query the zones of an endpoint.
     *
     * @param request - ListVpcEndpointZonesRequest
     *
     * @returns ListVpcEndpointZonesResponse
     *
     * @param ListVpcEndpointZonesRequest $request
     *
     * @return ListVpcEndpointZonesResponse
     */
    public function listVpcEndpointZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointZonesWithOptions($request, $runtime);
    }

    /**
     * Queries endpoints.
     *
     * @param request - ListVpcEndpointsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVpcEndpointsResponse
     *
     * @param ListVpcEndpointsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListVpcEndpointsResponse
     */
    public function listVpcEndpointsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addressIpVersion) {
            @$query['AddressIpVersion'] = $request->addressIpVersion;
        }

        if (null !== $request->connectionStatus) {
            @$query['ConnectionStatus'] = $request->connectionStatus;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->endpointName) {
            @$query['EndpointName'] = $request->endpointName;
        }

        if (null !== $request->endpointStatus) {
            @$query['EndpointStatus'] = $request->endpointStatus;
        }

        if (null !== $request->endpointType) {
            @$query['EndpointType'] = $request->endpointType;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceConfigurationId) {
            @$query['ResourceConfigurationId'] = $request->resourceConfigurationId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->serviceName) {
            @$query['ServiceName'] = $request->serviceName;
        }

        if (null !== $request->serviceRegionId) {
            @$query['ServiceRegionId'] = $request->serviceRegionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVpcEndpoints',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVpcEndpointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries endpoints.
     *
     * @param request - ListVpcEndpointsRequest
     *
     * @returns ListVpcEndpointsResponse
     *
     * @param ListVpcEndpointsRequest $request
     *
     * @return ListVpcEndpointsResponse
     */
    public function listVpcEndpoints($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVpcEndpointsWithOptions($request, $runtime);
    }

    /**
     * Enables the PrivateLink service.
     *
     * @remarks
     * This operation is used only to enable PrivateLink for the first time. Before you call this operation, call CheckProductOpen to query the activation status. If Success is true, the service is already enabled and you do not need to call this operation again. If you call this operation for an account that has already enabled the service, the OrderOpend error is returned.
     *
     * @param request - OpenPrivateLinkServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenPrivateLinkServiceResponse
     *
     * @param OpenPrivateLinkServiceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return OpenPrivateLinkServiceResponse
     */
    public function openPrivateLinkServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OpenPrivateLinkService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OpenPrivateLinkServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the PrivateLink service.
     *
     * @remarks
     * This operation is used only to enable PrivateLink for the first time. Before you call this operation, call CheckProductOpen to query the activation status. If Success is true, the service is already enabled and you do not need to call this operation again. If you call this operation for an account that has already enabled the service, the OrderOpend error is returned.
     *
     * @param request - OpenPrivateLinkServiceRequest
     *
     * @returns OpenPrivateLinkServiceResponse
     *
     * @param OpenPrivateLinkServiceRequest $request
     *
     * @return OpenPrivateLinkServiceResponse
     */
    public function openPrivateLinkService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->openPrivateLinkServiceWithOptions($request, $runtime);
    }

    /**
     * Removes a user account from the service whitelist of an endpoint service.
     *
     * @remarks
     * - Before removing a user from the service whitelist, make sure that the endpoint service is in the **Active** state. You can invoke the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **RemoveUserFromVpcEndpointService** operation does not support concurrent requests to remove users from the service whitelist of the same endpoint service.
     *
     * @param request - RemoveUserFromVpcEndpointServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserFromVpcEndpointServiceResponse
     *
     * @param RemoveUserFromVpcEndpointServiceRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return RemoveUserFromVpcEndpointServiceResponse
     */
    public function removeUserFromVpcEndpointServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->userARN) {
            @$query['UserARN'] = $request->userARN;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserFromVpcEndpointService',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserFromVpcEndpointServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a user account from the service whitelist of an endpoint service.
     *
     * @remarks
     * - Before removing a user from the service whitelist, make sure that the endpoint service is in the **Active** state. You can invoke the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **RemoveUserFromVpcEndpointService** operation does not support concurrent requests to remove users from the service whitelist of the same endpoint service.
     *
     * @param request - RemoveUserFromVpcEndpointServiceRequest
     *
     * @returns RemoveUserFromVpcEndpointServiceResponse
     *
     * @param RemoveUserFromVpcEndpointServiceRequest $request
     *
     * @return RemoveUserFromVpcEndpointServiceResponse
     */
    public function removeUserFromVpcEndpointService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserFromVpcEndpointServiceWithOptions($request, $runtime);
    }

    /**
     * Deletes a zone of an endpoint.
     *
     * @remarks
     * - **RemoveZoneFromVpcEndpoint** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call the [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) operation to check whether the zone of the endpoint is deleted.
     *   - If the zone of the endpoint is in the **Deleting** state, the zone is being deleted.
     *   - If the zone cannot be queried, the zone is deleted.
     * - You cannot repeatedly call the **RemoveZoneFromVpcEndpoint** operation to delete a zone of an endpoint within a specified period of time.
     *
     * @param request - RemoveZoneFromVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveZoneFromVpcEndpointResponse
     *
     * @param RemoveZoneFromVpcEndpointRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return RemoveZoneFromVpcEndpointResponse
     */
    public function removeZoneFromVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveZoneFromVpcEndpoint',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveZoneFromVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a zone of an endpoint.
     *
     * @remarks
     * - **RemoveZoneFromVpcEndpoint** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call the [ListVpcEndpointZones](https://help.aliyun.com/document_detail/183560.html) operation to check whether the zone of the endpoint is deleted.
     *   - If the zone of the endpoint is in the **Deleting** state, the zone is being deleted.
     *   - If the zone cannot be queried, the zone is deleted.
     * - You cannot repeatedly call the **RemoveZoneFromVpcEndpoint** operation to delete a zone of an endpoint within a specified period of time.
     *
     * @param request - RemoveZoneFromVpcEndpointRequest
     *
     * @returns RemoveZoneFromVpcEndpointResponse
     *
     * @param RemoveZoneFromVpcEndpointRequest $request
     *
     * @return RemoveZoneFromVpcEndpointResponse
     */
    public function removeZoneFromVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeZoneFromVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Adds tags to resources. You can call this API operation to add tags to one or more endpoints or endpoint services.
     *
     * @remarks
     * > You can add up to 20 tags to an instance. Before you add tags to a resource, Alibaba Cloud checks the number of existing tags of the resource. If the maximum number is reached, an error message is returned.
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
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $bodyFlat = [];
        if (null !== $request->resourceId) {
            @$bodyFlat['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$bodyFlat['Tag'] = $request->tag;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2020-04-15',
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
     * Adds tags to resources. You can call this API operation to add tags to one or more endpoints or endpoint services.
     *
     * @remarks
     * > You can add up to 20 tags to an instance. Before you add tags to a resource, Alibaba Cloud checks the number of existing tags of the resource. If the maximum number is reached, an error message is returned.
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
     * Removes tags from one or more endpoints or endpoint services at a time.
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
        $body = [];
        if (null !== $request->all) {
            @$body['All'] = $request->all;
        }

        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        $bodyFlat = [];
        if (null !== $request->resourceId) {
            @$bodyFlat['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKey) {
            @$bodyFlat['TagKey'] = $request->tagKey;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2020-04-15',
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
     * Removes tags from one or more endpoints or endpoint services at a time.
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
     * Updates the attributes of an endpoint.
     *
     * @remarks
     * The **UpdateVpcEndpointAttribute** operation does not support concurrent updates to endpoint attributes within the same Alibaba Cloud account.
     *
     * @param request - UpdateVpcEndpointAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVpcEndpointAttributeResponse
     *
     * @param UpdateVpcEndpointAttributeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateVpcEndpointAttributeResponse
     */
    public function updateVpcEndpointAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addressIpVersion) {
            @$query['AddressIpVersion'] = $request->addressIpVersion;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->crossRegionBandwidth) {
            @$query['CrossRegionBandwidth'] = $request->crossRegionBandwidth;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointDescription) {
            @$query['EndpointDescription'] = $request->endpointDescription;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->endpointName) {
            @$query['EndpointName'] = $request->endpointName;
        }

        if (null !== $request->linkType) {
            @$query['LinkType'] = $request->linkType;
        }

        if (null !== $request->policyDocument) {
            @$query['PolicyDocument'] = $request->policyDocument;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resetPolicy) {
            @$query['ResetPolicy'] = $request->resetPolicy;
        }

        if (null !== $request->zoneAffinityEnabled) {
            @$query['ZoneAffinityEnabled'] = $request->zoneAffinityEnabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateVpcEndpointAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateVpcEndpointAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of an endpoint.
     *
     * @remarks
     * The **UpdateVpcEndpointAttribute** operation does not support concurrent updates to endpoint attributes within the same Alibaba Cloud account.
     *
     * @param request - UpdateVpcEndpointAttributeRequest
     *
     * @returns UpdateVpcEndpointAttributeResponse
     *
     * @param UpdateVpcEndpointAttributeRequest $request
     *
     * @return UpdateVpcEndpointAttributeResponse
     */
    public function updateVpcEndpointAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateVpcEndpointAttributeWithOptions($request, $runtime);
    }

    /**
     * Calls the UpdateVpcEndpointConnectionAttribute operation to modify the attributes of an endpoint connection.
     *
     * @remarks
     * The **UpdateVpcEndpointConnectionAttribute** operation does not support concurrent modifications of the endpoint connection bandwidth within the same Alibaba Cloud account (primary account).
     *
     * @param request - UpdateVpcEndpointConnectionAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVpcEndpointConnectionAttributeResponse
     *
     * @param UpdateVpcEndpointConnectionAttributeRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return UpdateVpcEndpointConnectionAttributeResponse
     */
    public function updateVpcEndpointConnectionAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bandwidth) {
            @$query['Bandwidth'] = $request->bandwidth;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->trafficControlMode) {
            @$query['TrafficControlMode'] = $request->trafficControlMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateVpcEndpointConnectionAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateVpcEndpointConnectionAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the UpdateVpcEndpointConnectionAttribute operation to modify the attributes of an endpoint connection.
     *
     * @remarks
     * The **UpdateVpcEndpointConnectionAttribute** operation does not support concurrent modifications of the endpoint connection bandwidth within the same Alibaba Cloud account (primary account).
     *
     * @param request - UpdateVpcEndpointConnectionAttributeRequest
     *
     * @returns UpdateVpcEndpointConnectionAttributeResponse
     *
     * @param UpdateVpcEndpointConnectionAttributeRequest $request
     *
     * @return UpdateVpcEndpointConnectionAttributeResponse
     */
    public function updateVpcEndpointConnectionAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateVpcEndpointConnectionAttributeWithOptions($request, $runtime);
    }

    /**
     * Calls the UpdateVpcEndpointServiceAttribute operation to modify the attributes of an endpoint service.
     *
     * @remarks
     * - Before you modify the attributes of an endpoint service, make sure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **UpdateVpcEndpointServiceAttribute** operation does not support concurrent modification of endpoint service attributes within the same Alibaba Cloud account.
     *
     * @param request - UpdateVpcEndpointServiceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVpcEndpointServiceAttributeResponse
     *
     * @param UpdateVpcEndpointServiceAttributeRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return UpdateVpcEndpointServiceAttributeResponse
     */
    public function updateVpcEndpointServiceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addSupportedRegionSet) {
            @$query['AddSupportedRegionSet'] = $request->addSupportedRegionSet;
        }

        if (null !== $request->addressIpVersion) {
            @$query['AddressIpVersion'] = $request->addressIpVersion;
        }

        if (null !== $request->autoAcceptEnabled) {
            @$query['AutoAcceptEnabled'] = $request->autoAcceptEnabled;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->connectBandwidth) {
            @$query['ConnectBandwidth'] = $request->connectBandwidth;
        }

        if (null !== $request->deleteSupportedRegionSet) {
            @$query['DeleteSupportedRegionSet'] = $request->deleteSupportedRegionSet;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->serviceDescription) {
            @$query['ServiceDescription'] = $request->serviceDescription;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->serviceSupportIPv6) {
            @$query['ServiceSupportIPv6'] = $request->serviceSupportIPv6;
        }

        if (null !== $request->zoneAffinityEnabled) {
            @$query['ZoneAffinityEnabled'] = $request->zoneAffinityEnabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateVpcEndpointServiceAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateVpcEndpointServiceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the UpdateVpcEndpointServiceAttribute operation to modify the attributes of an endpoint service.
     *
     * @remarks
     * - Before you modify the attributes of an endpoint service, make sure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the endpoint service status.
     * - The **UpdateVpcEndpointServiceAttribute** operation does not support concurrent modification of endpoint service attributes within the same Alibaba Cloud account.
     *
     * @param request - UpdateVpcEndpointServiceAttributeRequest
     *
     * @returns UpdateVpcEndpointServiceAttributeResponse
     *
     * @param UpdateVpcEndpointServiceAttributeRequest $request
     *
     * @return UpdateVpcEndpointServiceAttributeResponse
     */
    public function updateVpcEndpointServiceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateVpcEndpointServiceAttributeWithOptions($request, $runtime);
    }

    /**
     * The UpdateVpcEndpointServiceResourceAttribute operation enables or disables automatic allocation for a service resource of an endpoint service.
     *
     * @remarks
     * - Before you modify the properties of a service resource, ensure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the status of the endpoint service.
     * - The **UpdateVpcEndpointServiceResourceAttribute** operation does not support concurrent modifications to the properties of service resources that belong to the same endpoint service.
     *
     * @param request - UpdateVpcEndpointServiceResourceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVpcEndpointServiceResourceAttributeResponse
     *
     * @param UpdateVpcEndpointServiceResourceAttributeRequest $request
     * @param RuntimeOptions                                   $runtime
     *
     * @return UpdateVpcEndpointServiceResourceAttributeResponse
     */
    public function updateVpcEndpointServiceResourceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoAllocatedEnabled) {
            @$query['AutoAllocatedEnabled'] = $request->autoAllocatedEnabled;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateVpcEndpointServiceResourceAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateVpcEndpointServiceResourceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * The UpdateVpcEndpointServiceResourceAttribute operation enables or disables automatic allocation for a service resource of an endpoint service.
     *
     * @remarks
     * - Before you modify the properties of a service resource, ensure that the endpoint service is in the **Active** state. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to query the status of the endpoint service.
     * - The **UpdateVpcEndpointServiceResourceAttribute** operation does not support concurrent modifications to the properties of service resources that belong to the same endpoint service.
     *
     * @param request - UpdateVpcEndpointServiceResourceAttributeRequest
     *
     * @returns UpdateVpcEndpointServiceResourceAttributeResponse
     *
     * @param UpdateVpcEndpointServiceResourceAttributeRequest $request
     *
     * @return UpdateVpcEndpointServiceResourceAttributeResponse
     */
    public function updateVpcEndpointServiceResourceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateVpcEndpointServiceResourceAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies a service resource of a zone to which an endpoint connection belongs.
     *
     * @remarks
     * ### Prerequisites
     * By default, the feature of modifying a service resource of a zone to which an endpoint connection belongs is unavailable. To use this feature, log on to the [Quota Center console](https://quotas.console.aliyun.com/white-list-products/privatelink/quotas). Click Whitelist Quotas in the left-side navigation pane and click PrivateLink in the Networking section. On the page that appears, search for `privatelink_whitelist/svc_res_mgt_uat` and click Apply in the Actions column.
     * ### Usage notes
     * - If the endpoint connection is in the **Disconnected** state, you can manually allocate the service resource in the zone.
     * - If the endpoint connection is in the **Connected** state, you can manually migrate the service resource in the zone. In this case, the connection might be interrupted.
     * - **UpdateVpcEndpointZoneConnectionResourceAttribute** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to check whether the service resource is modified.
     *   - If the endpoint service is in the **Pending** state, the service resource is being modified.
     *   - If the endpoint service is in the **Active** state, the service resource is modified.
     * - You cannot repeatedly call the **UpdateVpcEndpointZoneConnectionResourceAttribute** operation to modify a service resource in the zone to which an endpoint connection belongs within a specified period of time.
     *
     * @param request - UpdateVpcEndpointZoneConnectionResourceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVpcEndpointZoneConnectionResourceAttributeResponse
     *
     * @param UpdateVpcEndpointZoneConnectionResourceAttributeRequest $request
     * @param RuntimeOptions                                          $runtime
     *
     * @return UpdateVpcEndpointZoneConnectionResourceAttributeResponse
     */
    public function updateVpcEndpointZoneConnectionResourceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceAllocateMode) {
            @$query['ResourceAllocateMode'] = $request->resourceAllocateMode;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceReplaceMode) {
            @$query['ResourceReplaceMode'] = $request->resourceReplaceMode;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->serviceId) {
            @$query['ServiceId'] = $request->serviceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateVpcEndpointZoneConnectionResourceAttribute',
            'version' => '2020-04-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateVpcEndpointZoneConnectionResourceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a service resource of a zone to which an endpoint connection belongs.
     *
     * @remarks
     * ### Prerequisites
     * By default, the feature of modifying a service resource of a zone to which an endpoint connection belongs is unavailable. To use this feature, log on to the [Quota Center console](https://quotas.console.aliyun.com/white-list-products/privatelink/quotas). Click Whitelist Quotas in the left-side navigation pane and click PrivateLink in the Networking section. On the page that appears, search for `privatelink_whitelist/svc_res_mgt_uat` and click Apply in the Actions column.
     * ### Usage notes
     * - If the endpoint connection is in the **Disconnected** state, you can manually allocate the service resource in the zone.
     * - If the endpoint connection is in the **Connected** state, you can manually migrate the service resource in the zone. In this case, the connection might be interrupted.
     * - **UpdateVpcEndpointZoneConnectionResourceAttribute** is an asynchronous operation. After a request is sent, the system returns a request ID and runs the task in the background. You can call the [GetVpcEndpointServiceAttribute](https://help.aliyun.com/document_detail/469330.html) operation to check whether the service resource is modified.
     *   - If the endpoint service is in the **Pending** state, the service resource is being modified.
     *   - If the endpoint service is in the **Active** state, the service resource is modified.
     * - You cannot repeatedly call the **UpdateVpcEndpointZoneConnectionResourceAttribute** operation to modify a service resource in the zone to which an endpoint connection belongs within a specified period of time.
     *
     * @param request - UpdateVpcEndpointZoneConnectionResourceAttributeRequest
     *
     * @returns UpdateVpcEndpointZoneConnectionResourceAttributeResponse
     *
     * @param UpdateVpcEndpointZoneConnectionResourceAttributeRequest $request
     *
     * @return UpdateVpcEndpointZoneConnectionResourceAttributeResponse
     */
    public function updateVpcEndpointZoneConnectionResourceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateVpcEndpointZoneConnectionResourceAttributeWithOptions($request, $runtime);
    }
}
