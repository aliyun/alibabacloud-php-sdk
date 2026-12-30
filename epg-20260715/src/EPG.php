<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EPG\V20260715;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\EPG\V20260715\Models\AddIpAddressesToEgressProxyIpPoolRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\AddIpAddressesToEgressProxyIpPoolResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\AttachEgressProxyRuleGroupsToConfigurationRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\AttachEgressProxyRuleGroupsToConfigurationResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyConfigurationRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyConfigurationResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyGatewayRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyGatewayResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyIpPoolRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyIpPoolResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyRuleGroupRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyRuleGroupResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyRulesRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\CreateEgressProxyRulesResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyConfigurationRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyConfigurationResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyGatewayRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyGatewayResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyIpPoolRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyIpPoolResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyRuleGroupRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyRuleGroupResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyRulesRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DeleteEgressProxyRulesResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DescribeZonesRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DescribeZonesResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\DetachEgressProxyRuleGroupsFromConfigurationRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\DetachEgressProxyRuleGroupsFromConfigurationResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyConfigurationAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyConfigurationAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyGatewayAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyGatewayAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyIpPoolAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyIpPoolAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyRuleGroupAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyRuleGroupAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyConfigurationsRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyConfigurationsResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyGatewaysRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyGatewaysResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyIpPoolsRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyIpPoolsResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyRuleGroupsRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyRuleGroupsResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\MoveResourceGroupRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\MoveResourceGroupResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\RemoveIpAddressesFromEgressProxyIpPoolRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\RemoveIpAddressesFromEgressProxyIpPoolResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\TagResourcesRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\TagResourcesResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyConfigurationAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyConfigurationAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyGatewayAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyGatewayAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyIpPoolAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyIpPoolAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRuleGroupAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRuleGroupAttributeResponse;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRulesAttributeRequest;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRulesAttributeResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class EPG extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'EPG';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('epg', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/epg-20260715')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/epg-20260715') ?: 'u';
                    }
                } catch (\Exception $e) {
                }
            }
            if (!isset($this->_endpoint) || !$this->_endpoint) {
                $this->_attributeMap->key['endpointSource'] = 'u';
            } elseif ($this->_endpoint !== $_endpointSource) {
                $this->_attributeMap->key['endpointSource'] = 'l';
            } else {
                $this->_attributeMap->key['endpointSource'] = 'p';
            }
        }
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
     * Adds IP addresses to an egress proxy IP address pool.
     *
     * @remarks
     * When you call this operation to add IP addresses to an egress proxy IP address pool, note the following:
     * - You can add IP addresses only when the egress proxy IP address pool is in the **Available** state.
     * - The type of the IP addresses to be added must match the address type (AddressType) of the IP address pool:
     *     - If the IP address pool uses private addresses (Intranet), you can add private IPv4 addresses in a vSwitch by specifying PrivateIpv4Address, or automatically allocate private IPv4 addresses by specifying IpCount.
     *     - If the IP address pool uses public addresses (Internet), you can add elastic IP addresses (EIPs) by specifying EipAllocationId.
     * - The IP addresses to be added must not duplicate existing IP addresses in the IP address pool, and must be unique within the same request.
     * - The **AddIpAddressesToEgressProxyIpPool** operation is asynchronous. After the operation is called, the IP addresses are not immediately added, and the system continues to process the addition task in the background. You can call **GetEgressProxyIpPoolAttribute** to query the status of the egress proxy IP address pool:
     *     - If the egress proxy IP address pool is in the **Configuring** state, the configuration change is in progress.
     *     - If the egress proxy IP address pool is in the **Available** state, the IP addresses are added.
     *
     * @param request - AddIpAddressesToEgressProxyIpPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddIpAddressesToEgressProxyIpPoolResponse
     *
     * @param AddIpAddressesToEgressProxyIpPoolRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return AddIpAddressesToEgressProxyIpPoolResponse
     */
    public function addIpAddressesToEgressProxyIpPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        $bodyFlat = [];
        if (null !== $request->zoneMappings) {
            @$bodyFlat['ZoneMappings'] = $request->zoneMappings;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddIpAddressesToEgressProxyIpPool',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddIpAddressesToEgressProxyIpPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds IP addresses to an egress proxy IP address pool.
     *
     * @remarks
     * When you call this operation to add IP addresses to an egress proxy IP address pool, note the following:
     * - You can add IP addresses only when the egress proxy IP address pool is in the **Available** state.
     * - The type of the IP addresses to be added must match the address type (AddressType) of the IP address pool:
     *     - If the IP address pool uses private addresses (Intranet), you can add private IPv4 addresses in a vSwitch by specifying PrivateIpv4Address, or automatically allocate private IPv4 addresses by specifying IpCount.
     *     - If the IP address pool uses public addresses (Internet), you can add elastic IP addresses (EIPs) by specifying EipAllocationId.
     * - The IP addresses to be added must not duplicate existing IP addresses in the IP address pool, and must be unique within the same request.
     * - The **AddIpAddressesToEgressProxyIpPool** operation is asynchronous. After the operation is called, the IP addresses are not immediately added, and the system continues to process the addition task in the background. You can call **GetEgressProxyIpPoolAttribute** to query the status of the egress proxy IP address pool:
     *     - If the egress proxy IP address pool is in the **Configuring** state, the configuration change is in progress.
     *     - If the egress proxy IP address pool is in the **Available** state, the IP addresses are added.
     *
     * @param request - AddIpAddressesToEgressProxyIpPoolRequest
     *
     * @returns AddIpAddressesToEgressProxyIpPoolResponse
     *
     * @param AddIpAddressesToEgressProxyIpPoolRequest $request
     *
     * @return AddIpAddressesToEgressProxyIpPoolResponse
     */
    public function addIpAddressesToEgressProxyIpPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addIpAddressesToEgressProxyIpPoolWithOptions($request, $runtime);
    }

    /**
     * Attaches egress rule groups to an egress configuration.
     *
     * @remarks
     * When you call this operation to attach egress rule groups to an egress proxy configuration, note the following items:
     * - This operation attaches one or more egress rule groups to a specified egress configuration and specifies the priority of each egress rule group in the egress configuration.
     * - The **AttachEgressProxyRuleGroupsToConfiguration** operation is asynchronous. After the request is sent, the system returns a response, but the egress rule groups are not yet attached. The attachment task is still running in the background. You can call GetEgressProxyConfigurationAttribute to query the status of the egress configuration:
     *     - If the egress configuration is in the **Configuring** state, the configuration is being updated.
     *     - If the egress configuration is in the **Available** state, the attachment is successful.
     *
     * @param request - AttachEgressProxyRuleGroupsToConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AttachEgressProxyRuleGroupsToConfigurationResponse
     *
     * @param AttachEgressProxyRuleGroupsToConfigurationRequest $request
     * @param RuntimeOptions                                    $runtime
     *
     * @return AttachEgressProxyRuleGroupsToConfigurationResponse
     */
    public function attachEgressProxyRuleGroupsToConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyConfigurationId) {
            @$body['EgressProxyConfigurationId'] = $request->egressProxyConfigurationId;
        }

        $bodyFlat = [];
        if (null !== $request->egressProxyRuleGroups) {
            @$bodyFlat['EgressProxyRuleGroups'] = $request->egressProxyRuleGroups;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AttachEgressProxyRuleGroupsToConfiguration',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AttachEgressProxyRuleGroupsToConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Attaches egress rule groups to an egress configuration.
     *
     * @remarks
     * When you call this operation to attach egress rule groups to an egress proxy configuration, note the following items:
     * - This operation attaches one or more egress rule groups to a specified egress configuration and specifies the priority of each egress rule group in the egress configuration.
     * - The **AttachEgressProxyRuleGroupsToConfiguration** operation is asynchronous. After the request is sent, the system returns a response, but the egress rule groups are not yet attached. The attachment task is still running in the background. You can call GetEgressProxyConfigurationAttribute to query the status of the egress configuration:
     *     - If the egress configuration is in the **Configuring** state, the configuration is being updated.
     *     - If the egress configuration is in the **Available** state, the attachment is successful.
     *
     * @param request - AttachEgressProxyRuleGroupsToConfigurationRequest
     *
     * @returns AttachEgressProxyRuleGroupsToConfigurationResponse
     *
     * @param AttachEgressProxyRuleGroupsToConfigurationRequest $request
     *
     * @return AttachEgressProxyRuleGroupsToConfigurationResponse
     */
    public function attachEgressProxyRuleGroupsToConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->attachEgressProxyRuleGroupsToConfigurationWithOptions($request, $runtime);
    }

    /**
     * Creates an egress proxy configuration.
     *
     * @remarks
     * Take note of the following when you call this operation to create an egress proxy configuration:
     * - The **CreateEgressProxyConfiguration** operation is asynchronous. The system returns the ID of the egress proxy configuration, but the configuration is not yet created. The creation task is still running in the background. You can call GetEgressProxyConfigurationAttribute to query the status of the egress proxy configuration:
     *     - If the egress proxy configuration is in the **Provisioning** state, the configuration is being created.
     *     - If the egress proxy configuration is in the **Available** state, the configuration is created.
     *
     * @param request - CreateEgressProxyConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEgressProxyConfigurationResponse
     *
     * @param CreateEgressProxyConfigurationRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateEgressProxyConfigurationResponse
     */
    public function createEgressProxyConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $bodyFlat = [];
        if (null !== $request->defaultRulePhaseActions) {
            @$bodyFlat['DefaultRulePhaseActions'] = $request->defaultRulePhaseActions;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyConfigurationName) {
            @$body['EgressProxyConfigurationName'] = $request->egressProxyConfigurationName;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'CreateEgressProxyConfiguration',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEgressProxyConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an egress proxy configuration.
     *
     * @remarks
     * Take note of the following when you call this operation to create an egress proxy configuration:
     * - The **CreateEgressProxyConfiguration** operation is asynchronous. The system returns the ID of the egress proxy configuration, but the configuration is not yet created. The creation task is still running in the background. You can call GetEgressProxyConfigurationAttribute to query the status of the egress proxy configuration:
     *     - If the egress proxy configuration is in the **Provisioning** state, the configuration is being created.
     *     - If the egress proxy configuration is in the **Available** state, the configuration is created.
     *
     * @param request - CreateEgressProxyConfigurationRequest
     *
     * @returns CreateEgressProxyConfigurationResponse
     *
     * @param CreateEgressProxyConfigurationRequest $request
     *
     * @return CreateEgressProxyConfigurationResponse
     */
    public function createEgressProxyConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEgressProxyConfigurationWithOptions($request, $runtime);
    }

    /**
     * Creates an egress proxy gateway instance.
     *
     * @remarks
     * The **CreateEgressProxyGateway** operation is asynchronous. After you call this operation, the system returns an instance ID, but the egress proxy gateway instance is not yet created and the creation task is still running in the background. You can call GetEgressProxyGatewayAttribute to query the creation status of the egress proxy gateway instance:
     * - When the egress proxy gateway instance is in the **Provisioning** state, the instance is being created.
     * - When the egress proxy gateway instance is in the **Active** state, the instance is created.
     *
     * @param request - CreateEgressProxyGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEgressProxyGatewayResponse
     *
     * @param CreateEgressProxyGatewayRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateEgressProxyGatewayResponse
     */
    public function createEgressProxyGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyConfigurationId) {
            @$body['EgressProxyConfigurationId'] = $request->egressProxyConfigurationId;
        }

        if (null !== $request->egressProxyGatewayName) {
            @$body['EgressProxyGatewayName'] = $request->egressProxyGatewayName;
        }

        $bodyFlat = [];
        if (null !== $request->listenerProperties) {
            @$bodyFlat['ListenerProperties'] = $request->listenerProperties;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tag) {
            @$bodyFlat['Tag'] = $request->tag;
        }

        if (null !== $request->tlsInterceptProperties) {
            @$bodyFlat['TlsInterceptProperties'] = $request->tlsInterceptProperties;
        }

        if (null !== $request->vpcId) {
            @$body['VpcId'] = $request->vpcId;
        }

        if (null !== $request->zoneMappings) {
            @$bodyFlat['ZoneMappings'] = $request->zoneMappings;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEgressProxyGateway',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEgressProxyGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an egress proxy gateway instance.
     *
     * @remarks
     * The **CreateEgressProxyGateway** operation is asynchronous. After you call this operation, the system returns an instance ID, but the egress proxy gateway instance is not yet created and the creation task is still running in the background. You can call GetEgressProxyGatewayAttribute to query the creation status of the egress proxy gateway instance:
     * - When the egress proxy gateway instance is in the **Provisioning** state, the instance is being created.
     * - When the egress proxy gateway instance is in the **Active** state, the instance is created.
     *
     * @param request - CreateEgressProxyGatewayRequest
     *
     * @returns CreateEgressProxyGatewayResponse
     *
     * @param CreateEgressProxyGatewayRequest $request
     *
     * @return CreateEgressProxyGatewayResponse
     */
    public function createEgressProxyGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEgressProxyGatewayWithOptions($request, $runtime);
    }

    /**
     * Creates an egress proxy IP pool under a specified egress proxy gateway.
     *
     * @remarks
     * When you call this operation to create an egress proxy IP pool under a specified egress proxy gateway, take note of the following items:
     * - The address type (AddressType) of the egress proxy IP pool cannot be modified after creation. If the value is set to private network address (Intranet), only private network IPv4 addresses in a vSwitch are supported. If the value is set to public IP address (Internet), only elastic IP addresses (EIPs) are supported.
     * - If the scheduling algorithm (Scheduler) is set to ConsistentHash, you must specify a hash factor (HashFactor). If the hash factor is set to HttpHeader, you must also specify the corresponding HTTP request header name.
     * - The **CreateEgressProxyIpPool** operation is asynchronous. After you call this operation, the system returns an egress proxy IP pool ID, but the IP pool is not yet created and the creation task is still running in the background. You can call **GetEgressProxyIpPoolAttribute** to query the creation status of the egress proxy IP pool:
     *     - If the egress proxy IP pool is in the **Provisioning** state, the IP pool is being created.
     *     - If the egress proxy IP pool is in the **Available** state, the IP pool is created.
     *
     * @param request - CreateEgressProxyIpPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEgressProxyIpPoolResponse
     *
     * @param CreateEgressProxyIpPoolRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateEgressProxyIpPoolResponse
     */
    public function createEgressProxyIpPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->addressType) {
            @$body['AddressType'] = $request->addressType;
        }

        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyGatewayId) {
            @$body['EgressProxyGatewayId'] = $request->egressProxyGatewayId;
        }

        if (null !== $request->egressProxyIpPoolName) {
            @$body['EgressProxyIpPoolName'] = $request->egressProxyIpPoolName;
        }

        if (null !== $request->hashFactor) {
            @$body['HashFactor'] = $request->hashFactor;
        }

        if (null !== $request->hashHeaderName) {
            @$body['HashHeaderName'] = $request->hashHeaderName;
        }

        if (null !== $request->scheduler) {
            @$body['Scheduler'] = $request->scheduler;
        }

        $bodyFlat = [];
        if (null !== $request->tag) {
            @$bodyFlat['Tag'] = $request->tag;
        }

        if (null !== $request->zoneMappings) {
            @$bodyFlat['ZoneMappings'] = $request->zoneMappings;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEgressProxyIpPool',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEgressProxyIpPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an egress proxy IP pool under a specified egress proxy gateway.
     *
     * @remarks
     * When you call this operation to create an egress proxy IP pool under a specified egress proxy gateway, take note of the following items:
     * - The address type (AddressType) of the egress proxy IP pool cannot be modified after creation. If the value is set to private network address (Intranet), only private network IPv4 addresses in a vSwitch are supported. If the value is set to public IP address (Internet), only elastic IP addresses (EIPs) are supported.
     * - If the scheduling algorithm (Scheduler) is set to ConsistentHash, you must specify a hash factor (HashFactor). If the hash factor is set to HttpHeader, you must also specify the corresponding HTTP request header name.
     * - The **CreateEgressProxyIpPool** operation is asynchronous. After you call this operation, the system returns an egress proxy IP pool ID, but the IP pool is not yet created and the creation task is still running in the background. You can call **GetEgressProxyIpPoolAttribute** to query the creation status of the egress proxy IP pool:
     *     - If the egress proxy IP pool is in the **Provisioning** state, the IP pool is being created.
     *     - If the egress proxy IP pool is in the **Available** state, the IP pool is created.
     *
     * @param request - CreateEgressProxyIpPoolRequest
     *
     * @returns CreateEgressProxyIpPoolResponse
     *
     * @param CreateEgressProxyIpPoolRequest $request
     *
     * @return CreateEgressProxyIpPoolResponse
     */
    public function createEgressProxyIpPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEgressProxyIpPoolWithOptions($request, $runtime);
    }

    /**
     * Creates an egress rule group.
     *
     * @remarks
     * When you call this operation to create an egress rule group, take note of the following items:
     * - You can create egress rules in batches by effective phase (PreDns, PreRequest, and PostResponse) while creating the rule group.
     * - Within the same effective phase of a rule group, the priority of rules cannot be duplicated. The priority value ranges from 1 to 1000. A smaller value indicates a higher priority.
     * - This operation is asynchronous. The system returns the ID of the created egress rule group, but the rule group is not yet created. The creation task is still running in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Provisioning** state, the rule group is being created.
     *     - If the egress rule group is in the **Available** state, the rule group is created.
     *
     * @param request - CreateEgressProxyRuleGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEgressProxyRuleGroupResponse
     *
     * @param CreateEgressProxyRuleGroupRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateEgressProxyRuleGroupResponse
     */
    public function createEgressProxyRuleGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        if (null !== $request->egressProxyRuleGroupName) {
            @$body['EgressProxyRuleGroupName'] = $request->egressProxyRuleGroupName;
        }

        $bodyFlat = [];
        if (null !== $request->egressProxyRules) {
            @$bodyFlat['EgressProxyRules'] = $request->egressProxyRules;
        }

        if (null !== $request->forwardPolicy) {
            @$bodyFlat['ForwardPolicy'] = $request->forwardPolicy;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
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
            'action' => 'CreateEgressProxyRuleGroup',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEgressProxyRuleGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an egress rule group.
     *
     * @remarks
     * When you call this operation to create an egress rule group, take note of the following items:
     * - You can create egress rules in batches by effective phase (PreDns, PreRequest, and PostResponse) while creating the rule group.
     * - Within the same effective phase of a rule group, the priority of rules cannot be duplicated. The priority value ranges from 1 to 1000. A smaller value indicates a higher priority.
     * - This operation is asynchronous. The system returns the ID of the created egress rule group, but the rule group is not yet created. The creation task is still running in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Provisioning** state, the rule group is being created.
     *     - If the egress rule group is in the **Available** state, the rule group is created.
     *
     * @param request - CreateEgressProxyRuleGroupRequest
     *
     * @returns CreateEgressProxyRuleGroupResponse
     *
     * @param CreateEgressProxyRuleGroupRequest $request
     *
     * @return CreateEgressProxyRuleGroupResponse
     */
    public function createEgressProxyRuleGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEgressProxyRuleGroupWithOptions($request, $runtime);
    }

    /**
     * Creates multiple egress proxy rules.
     *
     * @remarks
     * When you call this operation to create multiple egress proxy rules in a specified egress rule group, note the following items:
     * - Egress rules are created in groups based on the effective phase (PreDns, PreRequest, and PostResponse).
     * - Within the same effective phase of the same egress rule group, rule priorities cannot be duplicated.
     * - Valid values for the priority range from 1 to 1000. A smaller value indicates a higher priority.
     * - This operation is asynchronous. The system returns the IDs of the created egress rules, but the rules are not yet created. The creation task is still running in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Provisioning** state, the rules are being created.
     *     - If the egress rule group is in the **Available** state, the rules are created.
     *
     * @param request - CreateEgressProxyRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEgressProxyRulesResponse
     *
     * @param CreateEgressProxyRulesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateEgressProxyRulesResponse
     */
    public function createEgressProxyRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyRuleGroupId) {
            @$body['EgressProxyRuleGroupId'] = $request->egressProxyRuleGroupId;
        }

        $bodyFlat = [];
        if (null !== $request->egressProxyRules) {
            @$bodyFlat['EgressProxyRules'] = $request->egressProxyRules;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEgressProxyRules',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateEgressProxyRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates multiple egress proxy rules.
     *
     * @remarks
     * When you call this operation to create multiple egress proxy rules in a specified egress rule group, note the following items:
     * - Egress rules are created in groups based on the effective phase (PreDns, PreRequest, and PostResponse).
     * - Within the same effective phase of the same egress rule group, rule priorities cannot be duplicated.
     * - Valid values for the priority range from 1 to 1000. A smaller value indicates a higher priority.
     * - This operation is asynchronous. The system returns the IDs of the created egress rules, but the rules are not yet created. The creation task is still running in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Provisioning** state, the rules are being created.
     *     - If the egress rule group is in the **Available** state, the rules are created.
     *
     * @param request - CreateEgressProxyRulesRequest
     *
     * @returns CreateEgressProxyRulesResponse
     *
     * @param CreateEgressProxyRulesRequest $request
     *
     * @return CreateEgressProxyRulesResponse
     */
    public function createEgressProxyRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createEgressProxyRulesWithOptions($request, $runtime);
    }

    /**
     * Deletes an egress configuration.
     *
     * @param request - DeleteEgressProxyConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEgressProxyConfigurationResponse
     *
     * @param DeleteEgressProxyConfigurationRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteEgressProxyConfigurationResponse
     */
    public function deleteEgressProxyConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyConfigurationId) {
            @$body['EgressProxyConfigurationId'] = $request->egressProxyConfigurationId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteEgressProxyConfiguration',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEgressProxyConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an egress configuration.
     *
     * @param request - DeleteEgressProxyConfigurationRequest
     *
     * @returns DeleteEgressProxyConfigurationResponse
     *
     * @param DeleteEgressProxyConfigurationRequest $request
     *
     * @return DeleteEgressProxyConfigurationResponse
     */
    public function deleteEgressProxyConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEgressProxyConfigurationWithOptions($request, $runtime);
    }

    /**
     * Deletes an egress proxy gateway instance.
     *
     * @remarks
     * ## Request description
     * - `EgressProxyGatewayId` is a required parameter used to specify the instance ID of the egress proxy gateway to delete.
     * - `ClientToken` is an optional parameter used to ensure the idempotence of the request.
     *
     * @param request - DeleteEgressProxyGatewayRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEgressProxyGatewayResponse
     *
     * @param DeleteEgressProxyGatewayRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteEgressProxyGatewayResponse
     */
    public function deleteEgressProxyGatewayWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyGatewayId) {
            @$body['EgressProxyGatewayId'] = $request->egressProxyGatewayId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteEgressProxyGateway',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEgressProxyGatewayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an egress proxy gateway instance.
     *
     * @remarks
     * ## Request description
     * - `EgressProxyGatewayId` is a required parameter used to specify the instance ID of the egress proxy gateway to delete.
     * - `ClientToken` is an optional parameter used to ensure the idempotence of the request.
     *
     * @param request - DeleteEgressProxyGatewayRequest
     *
     * @returns DeleteEgressProxyGatewayResponse
     *
     * @param DeleteEgressProxyGatewayRequest $request
     *
     * @return DeleteEgressProxyGatewayResponse
     */
    public function deleteEgressProxyGateway($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEgressProxyGatewayWithOptions($request, $runtime);
    }

    /**
     * Deletes an egress proxy IP address pool.
     *
     * @remarks
     * ## Request description
     * - **EgressProxyIpPoolId** is a required parameter. You must specify the ID of the egress proxy IP address pool to delete.
     * - **ClientToken** is an optional parameter used to ensure the idempotence of the request.
     * - **DryRun** is an optional parameter. Default value: `false`. If you set this parameter to `true`, the system only prechecks the request without actually performing the delete operation.
     *
     * @param request - DeleteEgressProxyIpPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEgressProxyIpPoolResponse
     *
     * @param DeleteEgressProxyIpPoolRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteEgressProxyIpPoolResponse
     */
    public function deleteEgressProxyIpPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteEgressProxyIpPool',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEgressProxyIpPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an egress proxy IP address pool.
     *
     * @remarks
     * ## Request description
     * - **EgressProxyIpPoolId** is a required parameter. You must specify the ID of the egress proxy IP address pool to delete.
     * - **ClientToken** is an optional parameter used to ensure the idempotence of the request.
     * - **DryRun** is an optional parameter. Default value: `false`. If you set this parameter to `true`, the system only prechecks the request without actually performing the delete operation.
     *
     * @param request - DeleteEgressProxyIpPoolRequest
     *
     * @returns DeleteEgressProxyIpPoolResponse
     *
     * @param DeleteEgressProxyIpPoolRequest $request
     *
     * @return DeleteEgressProxyIpPoolResponse
     */
    public function deleteEgressProxyIpPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEgressProxyIpPoolWithOptions($request, $runtime);
    }

    /**
     * Deletes an egress rule group.
     *
     * @param request - DeleteEgressProxyRuleGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEgressProxyRuleGroupResponse
     *
     * @param DeleteEgressProxyRuleGroupRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteEgressProxyRuleGroupResponse
     */
    public function deleteEgressProxyRuleGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyRuleGroupId) {
            @$body['EgressProxyRuleGroupId'] = $request->egressProxyRuleGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteEgressProxyRuleGroup',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEgressProxyRuleGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an egress rule group.
     *
     * @param request - DeleteEgressProxyRuleGroupRequest
     *
     * @returns DeleteEgressProxyRuleGroupResponse
     *
     * @param DeleteEgressProxyRuleGroupRequest $request
     *
     * @return DeleteEgressProxyRuleGroupResponse
     */
    public function deleteEgressProxyRuleGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEgressProxyRuleGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes egress proxy rules in batches.
     *
     * @param request - DeleteEgressProxyRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEgressProxyRulesResponse
     *
     * @param DeleteEgressProxyRulesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteEgressProxyRulesResponse
     */
    public function deleteEgressProxyRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyRuleGroupId) {
            @$body['EgressProxyRuleGroupId'] = $request->egressProxyRuleGroupId;
        }

        $bodyFlat = [];
        if (null !== $request->egressProxyRuleIds) {
            @$bodyFlat['EgressProxyRuleIds'] = $request->egressProxyRuleIds;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteEgressProxyRules',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEgressProxyRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes egress proxy rules in batches.
     *
     * @param request - DeleteEgressProxyRulesRequest
     *
     * @returns DeleteEgressProxyRulesResponse
     *
     * @param DeleteEgressProxyRulesRequest $request
     *
     * @return DeleteEgressProxyRulesResponse
     */
    public function deleteEgressProxyRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEgressProxyRulesWithOptions($request, $runtime);
    }

    /**
     * Queries the available regions.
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
        $body = [];
        if (null !== $request->acceptLanguage) {
            @$body['AcceptLanguage'] = $request->acceptLanguage;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2026-07-15',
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
     * Queries the available regions.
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
     * Queries zones.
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
        $body = [];
        if (null !== $request->acceptLanguage) {
            @$body['AcceptLanguage'] = $request->acceptLanguage;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeZones',
            'version' => '2026-07-15',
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
     * Queries zones.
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
     * Disassociates egress proxy rule groups from an egress proxy configuration.
     *
     * @remarks
     * When you call this operation to disassociate egress proxy rule groups from an egress proxy configuration, take note of the following items:
     * - This operation disassociates one or more egress proxy rule groups from a specified egress proxy configuration. After the disassociation, these egress proxy rule groups no longer take effect in the egress proxy configuration.
     * - The **DetachEgressProxyRuleGroupsFromConfiguration** operation is asynchronous. After you send a request, the system returns a response, but the egress proxy rule groups are not immediately disassociated. The disassociation task is still running in the background. You can call the GetEgressProxyConfigurationAttribute operation to query the status of the egress proxy configuration:
     *     - If the egress proxy configuration is in the **Configuring** state, the configuration is being updated.
     *     - If the egress proxy configuration is in the **Available** state, the disassociation is successful.
     *
     * @param request - DetachEgressProxyRuleGroupsFromConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DetachEgressProxyRuleGroupsFromConfigurationResponse
     *
     * @param DetachEgressProxyRuleGroupsFromConfigurationRequest $request
     * @param RuntimeOptions                                      $runtime
     *
     * @return DetachEgressProxyRuleGroupsFromConfigurationResponse
     */
    public function detachEgressProxyRuleGroupsFromConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyConfigurationId) {
            @$body['EgressProxyConfigurationId'] = $request->egressProxyConfigurationId;
        }

        $bodyFlat = [];
        if (null !== $request->egressProxyRuleGroupIds) {
            @$bodyFlat['EgressProxyRuleGroupIds'] = $request->egressProxyRuleGroupIds;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DetachEgressProxyRuleGroupsFromConfiguration',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DetachEgressProxyRuleGroupsFromConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates egress proxy rule groups from an egress proxy configuration.
     *
     * @remarks
     * When you call this operation to disassociate egress proxy rule groups from an egress proxy configuration, take note of the following items:
     * - This operation disassociates one or more egress proxy rule groups from a specified egress proxy configuration. After the disassociation, these egress proxy rule groups no longer take effect in the egress proxy configuration.
     * - The **DetachEgressProxyRuleGroupsFromConfiguration** operation is asynchronous. After you send a request, the system returns a response, but the egress proxy rule groups are not immediately disassociated. The disassociation task is still running in the background. You can call the GetEgressProxyConfigurationAttribute operation to query the status of the egress proxy configuration:
     *     - If the egress proxy configuration is in the **Configuring** state, the configuration is being updated.
     *     - If the egress proxy configuration is in the **Available** state, the disassociation is successful.
     *
     * @param request - DetachEgressProxyRuleGroupsFromConfigurationRequest
     *
     * @returns DetachEgressProxyRuleGroupsFromConfigurationResponse
     *
     * @param DetachEgressProxyRuleGroupsFromConfigurationRequest $request
     *
     * @return DetachEgressProxyRuleGroupsFromConfigurationResponse
     */
    public function detachEgressProxyRuleGroupsFromConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->detachEgressProxyRuleGroupsFromConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an egress proxy configuration.
     *
     * @remarks
     * *GetEgressProxyConfigurationAttribute** is a synchronous API operation. After you call this operation, it returns the details of the specified egress proxy configuration in real time.
     * You can determine the current status of the egress proxy configuration based on the returned **Status** parameter. For example, **Provisioning** indicates that the configuration is being created, and **Available** indicates that the configuration is created and available.
     *
     * @param request - GetEgressProxyConfigurationAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEgressProxyConfigurationAttributeResponse
     *
     * @param GetEgressProxyConfigurationAttributeRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return GetEgressProxyConfigurationAttributeResponse
     */
    public function getEgressProxyConfigurationAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->egressProxyConfigurationId) {
            @$body['EgressProxyConfigurationId'] = $request->egressProxyConfigurationId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetEgressProxyConfigurationAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetEgressProxyConfigurationAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an egress proxy configuration.
     *
     * @remarks
     * *GetEgressProxyConfigurationAttribute** is a synchronous API operation. After you call this operation, it returns the details of the specified egress proxy configuration in real time.
     * You can determine the current status of the egress proxy configuration based on the returned **Status** parameter. For example, **Provisioning** indicates that the configuration is being created, and **Available** indicates that the configuration is created and available.
     *
     * @param request - GetEgressProxyConfigurationAttributeRequest
     *
     * @returns GetEgressProxyConfigurationAttributeResponse
     *
     * @param GetEgressProxyConfigurationAttributeRequest $request
     *
     * @return GetEgressProxyConfigurationAttributeResponse
     */
    public function getEgressProxyConfigurationAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getEgressProxyConfigurationAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an egress proxy gateway instance.
     *
     * @remarks
     * *GetEgressProxyGatewayAttribute** is a synchronous operation that returns the current attributes of the egress proxy gateway in real time.
     * You can determine the current status of the egress proxy gateway based on the returned **Status** value. For example, **Provisioning** indicates that the gateway is being created, **Active** indicates that the gateway is running, **Configuring** indicates that the gateway configuration is being changed, and **Inactive** indicates that the gateway is stopped.
     *
     * @param request - GetEgressProxyGatewayAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEgressProxyGatewayAttributeResponse
     *
     * @param GetEgressProxyGatewayAttributeRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetEgressProxyGatewayAttributeResponse
     */
    public function getEgressProxyGatewayAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->egressProxyGatewayId) {
            @$body['EgressProxyGatewayId'] = $request->egressProxyGatewayId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetEgressProxyGatewayAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetEgressProxyGatewayAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an egress proxy gateway instance.
     *
     * @remarks
     * *GetEgressProxyGatewayAttribute** is a synchronous operation that returns the current attributes of the egress proxy gateway in real time.
     * You can determine the current status of the egress proxy gateway based on the returned **Status** value. For example, **Provisioning** indicates that the gateway is being created, **Active** indicates that the gateway is running, **Configuring** indicates that the gateway configuration is being changed, and **Inactive** indicates that the gateway is stopped.
     *
     * @param request - GetEgressProxyGatewayAttributeRequest
     *
     * @returns GetEgressProxyGatewayAttributeResponse
     *
     * @param GetEgressProxyGatewayAttributeRequest $request
     *
     * @return GetEgressProxyGatewayAttributeResponse
     */
    public function getEgressProxyGatewayAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getEgressProxyGatewayAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an egress proxy IP pool.
     *
     * @remarks
     * *GetEgressProxyIpPoolAttribute** is a synchronous API operation that returns the current attribute information of the egress proxy IP pool in real time after it is called.
     * You can determine the current status of the egress proxy IP pool based on the returned **Status** parameter. For example, **Provisioning** indicates that the pool is being created, **Available** indicates that the pool is available, and **Configuring** indicates that the pool is being reconfigured.
     *
     * @param request - GetEgressProxyIpPoolAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEgressProxyIpPoolAttributeResponse
     *
     * @param GetEgressProxyIpPoolAttributeRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return GetEgressProxyIpPoolAttributeResponse
     */
    public function getEgressProxyIpPoolAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetEgressProxyIpPoolAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetEgressProxyIpPoolAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an egress proxy IP pool.
     *
     * @remarks
     * *GetEgressProxyIpPoolAttribute** is a synchronous API operation that returns the current attribute information of the egress proxy IP pool in real time after it is called.
     * You can determine the current status of the egress proxy IP pool based on the returned **Status** parameter. For example, **Provisioning** indicates that the pool is being created, **Available** indicates that the pool is available, and **Configuring** indicates that the pool is being reconfigured.
     *
     * @param request - GetEgressProxyIpPoolAttributeRequest
     *
     * @returns GetEgressProxyIpPoolAttributeResponse
     *
     * @param GetEgressProxyIpPoolAttributeRequest $request
     *
     * @return GetEgressProxyIpPoolAttributeResponse
     */
    public function getEgressProxyIpPoolAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getEgressProxyIpPoolAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an egress proxy rule group.
     *
     * @remarks
     * *GetEgressProxyRuleGroupAttribute** is a synchronous operation that returns the current attributes of an egress proxy rule group in real time.
     * The list of egress rules is grouped by effective stage. Rules within the same stage are sorted in ascending order of priority.
     *
     * @param request - GetEgressProxyRuleGroupAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEgressProxyRuleGroupAttributeResponse
     *
     * @param GetEgressProxyRuleGroupAttributeRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return GetEgressProxyRuleGroupAttributeResponse
     */
    public function getEgressProxyRuleGroupAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->egressProxyRuleGroupId) {
            @$body['EgressProxyRuleGroupId'] = $request->egressProxyRuleGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetEgressProxyRuleGroupAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetEgressProxyRuleGroupAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an egress proxy rule group.
     *
     * @remarks
     * *GetEgressProxyRuleGroupAttribute** is a synchronous operation that returns the current attributes of an egress proxy rule group in real time.
     * The list of egress rules is grouped by effective stage. Rules within the same stage are sorted in ascending order of priority.
     *
     * @param request - GetEgressProxyRuleGroupAttributeRequest
     *
     * @returns GetEgressProxyRuleGroupAttributeResponse
     *
     * @param GetEgressProxyRuleGroupAttributeRequest $request
     *
     * @return GetEgressProxyRuleGroupAttributeResponse
     */
    public function getEgressProxyRuleGroupAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getEgressProxyRuleGroupAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries egress proxy configurations.
     *
     * @remarks
     * *ListEgressProxyConfigurations** is a synchronous operation that returns a list of egress proxy configurations that meet the specified conditions in real time. The results are paginated by using **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data has been returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** parameter in the next call to continue the query.
     *
     * @param request - ListEgressProxyConfigurationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEgressProxyConfigurationsResponse
     *
     * @param ListEgressProxyConfigurationsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListEgressProxyConfigurationsResponse
     */
    public function listEgressProxyConfigurationsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->egressProxyConfigurationIds) {
            @$bodyFlat['EgressProxyConfigurationIds'] = $request->egressProxyConfigurationIds;
        }

        if (null !== $request->egressProxyConfigurationNames) {
            @$bodyFlat['EgressProxyConfigurationNames'] = $request->egressProxyConfigurationNames;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->skip) {
            @$body['Skip'] = $request->skip;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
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
            'action' => 'ListEgressProxyConfigurations',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEgressProxyConfigurationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries egress proxy configurations.
     *
     * @remarks
     * *ListEgressProxyConfigurations** is a synchronous operation that returns a list of egress proxy configurations that meet the specified conditions in real time. The results are paginated by using **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data has been returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** parameter in the next call to continue the query.
     *
     * @param request - ListEgressProxyConfigurationsRequest
     *
     * @returns ListEgressProxyConfigurationsResponse
     *
     * @param ListEgressProxyConfigurationsRequest $request
     *
     * @return ListEgressProxyConfigurationsResponse
     */
    public function listEgressProxyConfigurations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEgressProxyConfigurationsWithOptions($request, $runtime);
    }

    /**
     * Queries egress proxy gateway instances.
     *
     * @remarks
     * You can invoke this API operation to perform a paged query on egress proxy gateway instances in a specified region and return the basic information of each instance.
     * You can perform a filtered query based on conditional parameters such as the egress proxy gateway instance ID, name, VPC, status, associated egress proxy configuration, resource group, or label.
     * **ListEgressProxyGateways** is a synchronization operation. After you invoke the operation, it returns a list of egress proxy gateway instances that meet the specified conditions in real-time. The results support paging through **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data is returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** parameter the next time you invoke the operation to continue the paged query.
     *
     * @param request - ListEgressProxyGatewaysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEgressProxyGatewaysResponse
     *
     * @param ListEgressProxyGatewaysRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListEgressProxyGatewaysResponse
     */
    public function listEgressProxyGatewaysWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->egressProxyConfigurationIds) {
            @$bodyFlat['EgressProxyConfigurationIds'] = $request->egressProxyConfigurationIds;
        }

        if (null !== $request->egressProxyGatewayIds) {
            @$bodyFlat['EgressProxyGatewayIds'] = $request->egressProxyGatewayIds;
        }

        if (null !== $request->egressProxyGatewayNames) {
            @$bodyFlat['EgressProxyGatewayNames'] = $request->egressProxyGatewayNames;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->skip) {
            @$body['Skip'] = $request->skip;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        if (null !== $request->tag) {
            @$bodyFlat['Tag'] = $request->tag;
        }

        if (null !== $request->vpcIds) {
            @$bodyFlat['VpcIds'] = $request->vpcIds;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListEgressProxyGateways',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEgressProxyGatewaysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries egress proxy gateway instances.
     *
     * @remarks
     * You can invoke this API operation to perform a paged query on egress proxy gateway instances in a specified region and return the basic information of each instance.
     * You can perform a filtered query based on conditional parameters such as the egress proxy gateway instance ID, name, VPC, status, associated egress proxy configuration, resource group, or label.
     * **ListEgressProxyGateways** is a synchronization operation. After you invoke the operation, it returns a list of egress proxy gateway instances that meet the specified conditions in real-time. The results support paging through **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data is returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** parameter the next time you invoke the operation to continue the paged query.
     *
     * @param request - ListEgressProxyGatewaysRequest
     *
     * @returns ListEgressProxyGatewaysResponse
     *
     * @param ListEgressProxyGatewaysRequest $request
     *
     * @return ListEgressProxyGatewaysResponse
     */
    public function listEgressProxyGateways($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEgressProxyGatewaysWithOptions($request, $runtime);
    }

    /**
     * Queries egress proxy IP pools.
     *
     * @remarks
     * Invokes this API operation to perform a paged query of egress proxy IP pools.
     * You can filter the query results by egress proxy gateway ID, egress proxy IP pool ID, egress proxy IP pool name, status, or tag.
     * **ListEgressProxyIpPools** is a synchronous API operation that returns a list of egress proxy IP pools that meet the specified conditions in real time after you invoke it. The response is paginated by using **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data has been returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** parameter in the next invocation to continue the paged query.
     *
     * @param request - ListEgressProxyIpPoolsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEgressProxyIpPoolsResponse
     *
     * @param ListEgressProxyIpPoolsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListEgressProxyIpPoolsResponse
     */
    public function listEgressProxyIpPoolsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->egressProxyGatewayIds) {
            @$bodyFlat['EgressProxyGatewayIds'] = $request->egressProxyGatewayIds;
        }

        if (null !== $request->egressProxyIpPoolIds) {
            @$bodyFlat['EgressProxyIpPoolIds'] = $request->egressProxyIpPoolIds;
        }

        if (null !== $request->egressProxyIpPoolNames) {
            @$bodyFlat['EgressProxyIpPoolNames'] = $request->egressProxyIpPoolNames;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->skip) {
            @$body['Skip'] = $request->skip;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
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
            'action' => 'ListEgressProxyIpPools',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEgressProxyIpPoolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries egress proxy IP pools.
     *
     * @remarks
     * Invokes this API operation to perform a paged query of egress proxy IP pools.
     * You can filter the query results by egress proxy gateway ID, egress proxy IP pool ID, egress proxy IP pool name, status, or tag.
     * **ListEgressProxyIpPools** is a synchronous API operation that returns a list of egress proxy IP pools that meet the specified conditions in real time after you invoke it. The response is paginated by using **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data has been returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** parameter in the next invocation to continue the paged query.
     *
     * @param request - ListEgressProxyIpPoolsRequest
     *
     * @returns ListEgressProxyIpPoolsResponse
     *
     * @param ListEgressProxyIpPoolsRequest $request
     *
     * @return ListEgressProxyIpPoolsResponse
     */
    public function listEgressProxyIpPools($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEgressProxyIpPoolsWithOptions($request, $runtime);
    }

    /**
     * Queries egress proxy rule groups.
     *
     * @remarks
     * Calls this API operation to query egress proxy rule groups in a specified region by page.
     * You can filter the query results by egress proxy rule group ID, name, status, resource group, or tag.
     * **ListEgressProxyRuleGroups** is a synchronous API operation that returns the list of egress proxy rule groups that meet the conditions in real time. The returned results are paginated by using **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data has been returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** for the next call to continue the query.
     *
     * @param request - ListEgressProxyRuleGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEgressProxyRuleGroupsResponse
     *
     * @param ListEgressProxyRuleGroupsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListEgressProxyRuleGroupsResponse
     */
    public function listEgressProxyRuleGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->egressProxyRuleGroupIds) {
            @$bodyFlat['EgressProxyRuleGroupIds'] = $request->egressProxyRuleGroupIds;
        }

        if (null !== $request->egressProxyRuleGroupNames) {
            @$bodyFlat['EgressProxyRuleGroupNames'] = $request->egressProxyRuleGroupNames;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->skip) {
            @$body['Skip'] = $request->skip;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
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
            'action' => 'ListEgressProxyRuleGroups',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEgressProxyRuleGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries egress proxy rule groups.
     *
     * @remarks
     * Calls this API operation to query egress proxy rule groups in a specified region by page.
     * You can filter the query results by egress proxy rule group ID, name, status, resource group, or tag.
     * **ListEgressProxyRuleGroups** is a synchronous API operation that returns the list of egress proxy rule groups that meet the conditions in real time. The returned results are paginated by using **MaxResults** and **NextToken**:
     * - If **NextToken** is empty, all data has been returned.
     * - If **NextToken** has a value, you can use it as the **NextToken** for the next call to continue the query.
     *
     * @param request - ListEgressProxyRuleGroupsRequest
     *
     * @returns ListEgressProxyRuleGroupsResponse
     *
     * @param ListEgressProxyRuleGroupsRequest $request
     *
     * @return ListEgressProxyRuleGroupsResponse
     */
    public function listEgressProxyRuleGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEgressProxyRuleGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the tags associated with the specified resources.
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
        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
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
            'action' => 'ListTagResources',
            'version' => '2026-07-15',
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
     * Queries the tags associated with the specified resources.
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
     * Modifies the resource group of a resource.
     *
     * @remarks
     * Moves a resource to another resource group. After the resource is moved, it belongs to the new resource group. For valid values of ResourceType, see the parameter description.
     *
     * @param request - MoveResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveResourceGroupResponse
     *
     * @param MoveResourceGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return MoveResourceGroupResponse
     */
    public function moveResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->newResourceGroupId) {
            @$body['NewResourceGroupId'] = $request->newResourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$body['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'MoveResourceGroup',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource group of a resource.
     *
     * @remarks
     * Moves a resource to another resource group. After the resource is moved, it belongs to the new resource group. For valid values of ResourceType, see the parameter description.
     *
     * @param request - MoveResourceGroupRequest
     *
     * @returns MoveResourceGroupResponse
     *
     * @param MoveResourceGroupRequest $request
     *
     * @return MoveResourceGroupResponse
     */
    public function moveResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Removes IP addresses from an egress proxy IP address pool.
     *
     * @remarks
     * When you call this operation to remove IP addresses from an egress proxy IP address pool, take note of the following items:
     * - You can remove IP addresses only when the egress proxy IP address pool is in the **Available** state.
     * - The type of the addresses to be removed must match the address type (AddressType) of the IPAM pool:
     *     - If the IPAM pool uses private endpoints (Intranet), specify the private network IPv4 addresses to be removed by using PrivateIpv4Address.
     *     - If the IPAM pool uses public IP addresses (Internet), specify the elastic IP addresses (EIPs) to be removed by using EipAllocationId.
     * - The addresses to be removed must already exist in the IP address pool. You cannot specify the same address multiple times in a single request.
     * - At least one IP address must be retained in each zone. You cannot remove all addresses in a zone.
     * - The **RemoveIpAddressesFromEgressProxyIpPool** operation is asynchronous. After the operation is called, the addresses are not immediately removed, and the removal task is still running in the background. You can call **GetEgressProxyIpPoolAttribute** to query the status of the egress proxy IP address pool:
     *     - If the egress proxy IP address pool is in the **Configuring** state, the configuration is being changed.
     *     - If the egress proxy IP address pool is in the **Available** state, the addresses are removed.
     *
     * @param request - RemoveIpAddressesFromEgressProxyIpPoolRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveIpAddressesFromEgressProxyIpPoolResponse
     *
     * @param RemoveIpAddressesFromEgressProxyIpPoolRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return RemoveIpAddressesFromEgressProxyIpPoolResponse
     */
    public function removeIpAddressesFromEgressProxyIpPoolWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        $bodyFlat = [];
        if (null !== $request->zoneMappings) {
            @$bodyFlat['ZoneMappings'] = $request->zoneMappings;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RemoveIpAddressesFromEgressProxyIpPool',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveIpAddressesFromEgressProxyIpPoolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes IP addresses from an egress proxy IP address pool.
     *
     * @remarks
     * When you call this operation to remove IP addresses from an egress proxy IP address pool, take note of the following items:
     * - You can remove IP addresses only when the egress proxy IP address pool is in the **Available** state.
     * - The type of the addresses to be removed must match the address type (AddressType) of the IPAM pool:
     *     - If the IPAM pool uses private endpoints (Intranet), specify the private network IPv4 addresses to be removed by using PrivateIpv4Address.
     *     - If the IPAM pool uses public IP addresses (Internet), specify the elastic IP addresses (EIPs) to be removed by using EipAllocationId.
     * - The addresses to be removed must already exist in the IP address pool. You cannot specify the same address multiple times in a single request.
     * - At least one IP address must be retained in each zone. You cannot remove all addresses in a zone.
     * - The **RemoveIpAddressesFromEgressProxyIpPool** operation is asynchronous. After the operation is called, the addresses are not immediately removed, and the removal task is still running in the background. You can call **GetEgressProxyIpPoolAttribute** to query the status of the egress proxy IP address pool:
     *     - If the egress proxy IP address pool is in the **Configuring** state, the configuration is being changed.
     *     - If the egress proxy IP address pool is in the **Available** state, the addresses are removed.
     *
     * @param request - RemoveIpAddressesFromEgressProxyIpPoolRequest
     *
     * @returns RemoveIpAddressesFromEgressProxyIpPoolResponse
     *
     * @param RemoveIpAddressesFromEgressProxyIpPoolRequest $request
     *
     * @return RemoveIpAddressesFromEgressProxyIpPoolResponse
     */
    public function removeIpAddressesFromEgressProxyIpPool($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeIpAddressesFromEgressProxyIpPoolWithOptions($request, $runtime);
    }

    /**
     * Creates and attaches tags to the specified resources.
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
            'version' => '2026-07-15',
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
     * Creates and attaches tags to the specified resources.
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
     * Removes tags from the specified resources.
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
            'version' => '2026-07-15',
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
     * Removes tags from the specified resources.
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
     * Updates the attributes of an egress proxy configuration.
     *
     * @remarks
     * When you call this operation to update an egress proxy configuration, note the following items:
     * - The **UpdateEgressProxyConfigurationAttribute** operation is asynchronous. After the system returns a response, the configuration attributes are not yet updated, and the update task is still running in the background. You can call GetEgressProxyConfigurationAttribute to query the status of the egress proxy configuration:
     *     - If the egress proxy configuration is in the **Configuring** state, the configuration is being updated.
     *     - If the egress proxy configuration is in the **Available** state, the configuration is updated.
     *
     * @param request - UpdateEgressProxyConfigurationAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEgressProxyConfigurationAttributeResponse
     *
     * @param UpdateEgressProxyConfigurationAttributeRequest $request
     * @param RuntimeOptions                                 $runtime
     *
     * @return UpdateEgressProxyConfigurationAttributeResponse
     */
    public function updateEgressProxyConfigurationAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $bodyFlat = [];
        if (null !== $request->defaultRulePhaseActions) {
            @$bodyFlat['DefaultRulePhaseActions'] = $request->defaultRulePhaseActions;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyConfigurationId) {
            @$body['EgressProxyConfigurationId'] = $request->egressProxyConfigurationId;
        }

        if (null !== $request->egressProxyConfigurationName) {
            @$body['EgressProxyConfigurationName'] = $request->egressProxyConfigurationName;
        }

        if (null !== $request->egressProxyRuleGroups) {
            @$bodyFlat['EgressProxyRuleGroups'] = $request->egressProxyRuleGroups;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEgressProxyConfigurationAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateEgressProxyConfigurationAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of an egress proxy configuration.
     *
     * @remarks
     * When you call this operation to update an egress proxy configuration, note the following items:
     * - The **UpdateEgressProxyConfigurationAttribute** operation is asynchronous. After the system returns a response, the configuration attributes are not yet updated, and the update task is still running in the background. You can call GetEgressProxyConfigurationAttribute to query the status of the egress proxy configuration:
     *     - If the egress proxy configuration is in the **Configuring** state, the configuration is being updated.
     *     - If the egress proxy configuration is in the **Available** state, the configuration is updated.
     *
     * @param request - UpdateEgressProxyConfigurationAttributeRequest
     *
     * @returns UpdateEgressProxyConfigurationAttributeResponse
     *
     * @param UpdateEgressProxyConfigurationAttributeRequest $request
     *
     * @return UpdateEgressProxyConfigurationAttributeResponse
     */
    public function updateEgressProxyConfigurationAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateEgressProxyConfigurationAttributeWithOptions($request, $runtime);
    }

    /**
     * Modifies the attributes of an egress proxy gateway instance.
     *
     * @remarks
     * The **UpdateEgressProxyGatewayAttribute** operation is asynchronous. After you call this operation, the system returns a request ID, but the attributes of the egress proxy gateway instance are not immediately modified. The modification task is still running in the background. You can call **GetEgressProxyGatewayAttribute** to query the status of the egress proxy gateway instance:
     * - If the egress proxy gateway instance is in the **Configuring** state, the attributes are being modified.
     * - If the egress proxy gateway instance is in the **Active** state, the attributes are modified.
     *
     * @param request - UpdateEgressProxyGatewayAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEgressProxyGatewayAttributeResponse
     *
     * @param UpdateEgressProxyGatewayAttributeRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return UpdateEgressProxyGatewayAttributeResponse
     */
    public function updateEgressProxyGatewayAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->addListenerProperties) {
            @$bodyFlat['AddListenerProperties'] = $request->addListenerProperties;
        }

        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->defaultEgressProxyIpPoolId) {
            @$body['DefaultEgressProxyIpPoolId'] = $request->defaultEgressProxyIpPoolId;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyGatewayId) {
            @$body['EgressProxyGatewayId'] = $request->egressProxyGatewayId;
        }

        if (null !== $request->egressProxyGatewayName) {
            @$body['EgressProxyGatewayName'] = $request->egressProxyGatewayName;
        }

        if (null !== $request->removeListenerProperties) {
            @$bodyFlat['RemoveListenerProperties'] = $request->removeListenerProperties;
        }

        if (null !== $request->tlsInterceptProperties) {
            @$bodyFlat['TlsInterceptProperties'] = $request->tlsInterceptProperties;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEgressProxyGatewayAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateEgressProxyGatewayAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of an egress proxy gateway instance.
     *
     * @remarks
     * The **UpdateEgressProxyGatewayAttribute** operation is asynchronous. After you call this operation, the system returns a request ID, but the attributes of the egress proxy gateway instance are not immediately modified. The modification task is still running in the background. You can call **GetEgressProxyGatewayAttribute** to query the status of the egress proxy gateway instance:
     * - If the egress proxy gateway instance is in the **Configuring** state, the attributes are being modified.
     * - If the egress proxy gateway instance is in the **Active** state, the attributes are modified.
     *
     * @param request - UpdateEgressProxyGatewayAttributeRequest
     *
     * @returns UpdateEgressProxyGatewayAttributeResponse
     *
     * @param UpdateEgressProxyGatewayAttributeRequest $request
     *
     * @return UpdateEgressProxyGatewayAttributeResponse
     */
    public function updateEgressProxyGatewayAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateEgressProxyGatewayAttributeWithOptions($request, $runtime);
    }

    /**
     * Updates the attributes of an egress proxy IP address pool.
     *
     * @remarks
     * The **UpdateEgressProxyIpPoolAttribute** operation is asynchronous. After the operation is called, the attributes of the egress proxy IP address pool are not immediately updated, and the backend update task is still in progress. You can call **GetEgressProxyIpPoolAttribute** to query the status of the egress proxy IP address pool:
     * - If the egress proxy IP address pool is in the **Configuring** state, the attributes are being updated.
     * - If the egress proxy IP address pool is in the **Available** state, the attributes are updated.
     *
     * @param request - UpdateEgressProxyIpPoolAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEgressProxyIpPoolAttributeResponse
     *
     * @param UpdateEgressProxyIpPoolAttributeRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return UpdateEgressProxyIpPoolAttributeResponse
     */
    public function updateEgressProxyIpPoolAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        if (null !== $request->egressProxyIpPoolName) {
            @$body['EgressProxyIpPoolName'] = $request->egressProxyIpPoolName;
        }

        if (null !== $request->hashFactor) {
            @$body['HashFactor'] = $request->hashFactor;
        }

        if (null !== $request->hashHeaderName) {
            @$body['HashHeaderName'] = $request->hashHeaderName;
        }

        if (null !== $request->scheduler) {
            @$body['Scheduler'] = $request->scheduler;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEgressProxyIpPoolAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateEgressProxyIpPoolAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of an egress proxy IP address pool.
     *
     * @remarks
     * The **UpdateEgressProxyIpPoolAttribute** operation is asynchronous. After the operation is called, the attributes of the egress proxy IP address pool are not immediately updated, and the backend update task is still in progress. You can call **GetEgressProxyIpPoolAttribute** to query the status of the egress proxy IP address pool:
     * - If the egress proxy IP address pool is in the **Configuring** state, the attributes are being updated.
     * - If the egress proxy IP address pool is in the **Available** state, the attributes are updated.
     *
     * @param request - UpdateEgressProxyIpPoolAttributeRequest
     *
     * @returns UpdateEgressProxyIpPoolAttributeResponse
     *
     * @param UpdateEgressProxyIpPoolAttributeRequest $request
     *
     * @return UpdateEgressProxyIpPoolAttributeResponse
     */
    public function updateEgressProxyIpPoolAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateEgressProxyIpPoolAttributeWithOptions($request, $runtime);
    }

    /**
     * Updates the attributes of an egress rule group.
     *
     * @remarks
     * When you call this operation to update the attributes of an egress rule group, take note of the following items:
     * - The **UpdateEgressProxyRuleGroupAttribute** operation is asynchronous. After you send the request, the system returns a request ID, but the attributes of the egress rule group are not immediately updated. The update task is still running in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Configuring** state, the rule group is being updated.
     *     - If the egress rule group is in the **Available** state, the rule group is updated.
     *
     * @param request - UpdateEgressProxyRuleGroupAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEgressProxyRuleGroupAttributeResponse
     *
     * @param UpdateEgressProxyRuleGroupAttributeRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return UpdateEgressProxyRuleGroupAttributeResponse
     */
    public function updateEgressProxyRuleGroupAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyIpPoolId) {
            @$body['EgressProxyIpPoolId'] = $request->egressProxyIpPoolId;
        }

        if (null !== $request->egressProxyRuleGroupId) {
            @$body['EgressProxyRuleGroupId'] = $request->egressProxyRuleGroupId;
        }

        if (null !== $request->egressProxyRuleGroupName) {
            @$body['EgressProxyRuleGroupName'] = $request->egressProxyRuleGroupName;
        }

        $bodyFlat = [];
        if (null !== $request->forwardPolicy) {
            @$bodyFlat['ForwardPolicy'] = $request->forwardPolicy;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEgressProxyRuleGroupAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateEgressProxyRuleGroupAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of an egress rule group.
     *
     * @remarks
     * When you call this operation to update the attributes of an egress rule group, take note of the following items:
     * - The **UpdateEgressProxyRuleGroupAttribute** operation is asynchronous. After you send the request, the system returns a request ID, but the attributes of the egress rule group are not immediately updated. The update task is still running in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Configuring** state, the rule group is being updated.
     *     - If the egress rule group is in the **Available** state, the rule group is updated.
     *
     * @param request - UpdateEgressProxyRuleGroupAttributeRequest
     *
     * @returns UpdateEgressProxyRuleGroupAttributeResponse
     *
     * @param UpdateEgressProxyRuleGroupAttributeRequest $request
     *
     * @return UpdateEgressProxyRuleGroupAttributeResponse
     */
    public function updateEgressProxyRuleGroupAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateEgressProxyRuleGroupAttributeWithOptions($request, $runtime);
    }

    /**
     * Updates the attributes of egress proxy rules in batches.
     *
     * @remarks
     * When you call this operation to batch update the attributes of existing egress rules in a specified egress rule group, note the following items:
     * - When you modify matching conditions, use AddConditions to add conditions and RemoveConditions to remove conditions.
     * - When you modify the priority (Priority), the priorities of rules in the same effective stage of the same egress rule group must be unique. Valid values: 1 to 1000. A smaller value indicates a higher priority.
     * - This operation is asynchronous. After the system returns a request ID, the modification task continues to run in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Configuring** state, the rules are being modified.
     *     - If the egress rule group is in the **Available** state, the rules are successfully modified.
     *
     * @param request - UpdateEgressProxyRulesAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEgressProxyRulesAttributeResponse
     *
     * @param UpdateEgressProxyRulesAttributeRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return UpdateEgressProxyRulesAttributeResponse
     */
    public function updateEgressProxyRulesAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->egressProxyRuleGroupId) {
            @$body['EgressProxyRuleGroupId'] = $request->egressProxyRuleGroupId;
        }

        $bodyFlat = [];
        if (null !== $request->egressProxyRules) {
            @$bodyFlat['EgressProxyRules'] = $request->egressProxyRules;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEgressProxyRulesAttribute',
            'version' => '2026-07-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateEgressProxyRulesAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of egress proxy rules in batches.
     *
     * @remarks
     * When you call this operation to batch update the attributes of existing egress rules in a specified egress rule group, note the following items:
     * - When you modify matching conditions, use AddConditions to add conditions and RemoveConditions to remove conditions.
     * - When you modify the priority (Priority), the priorities of rules in the same effective stage of the same egress rule group must be unique. Valid values: 1 to 1000. A smaller value indicates a higher priority.
     * - This operation is asynchronous. After the system returns a request ID, the modification task continues to run in the background. You can call GetEgressProxyRuleGroupAttribute to query the status of the egress rule group:
     *     - If the egress rule group is in the **Configuring** state, the rules are being modified.
     *     - If the egress rule group is in the **Available** state, the rules are successfully modified.
     *
     * @param request - UpdateEgressProxyRulesAttributeRequest
     *
     * @returns UpdateEgressProxyRulesAttributeResponse
     *
     * @param UpdateEgressProxyRulesAttributeRequest $request
     *
     * @return UpdateEgressProxyRulesAttributeResponse
     */
    public function updateEgressProxyRulesAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateEgressProxyRulesAttributeWithOptions($request, $runtime);
    }
}
