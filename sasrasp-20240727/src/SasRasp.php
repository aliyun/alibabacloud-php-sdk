<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeAttackProtectionCountRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeAttackProtectionCountResponse;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeAttacksRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeAttacksResponse;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSaeMsgByPodListRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSaeMsgByPodListResponse;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasApplicationsRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasApplicationsResponse;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasAttachRecordsRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasAttachRecordsResponse;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasEcsAttachMsgRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasEcsAttachMsgResponse;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasInstancesRequest;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasInstancesResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class SasRasp extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'SasRasp';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('sasrasp', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Queries the attack prevention counters.
     *
     * @param request - DescribeAttackProtectionCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAttackProtectionCountResponse
     *
     * @param DescribeAttackProtectionCountRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeAttackProtectionCountResponse
     */
    public function describeAttackProtectionCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->endTimestamp) {
            @$query['EndTimestamp'] = $request->endTimestamp;
        }

        if (null !== $request->startTimestamp) {
            @$query['StartTimestamp'] = $request->startTimestamp;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAttackProtectionCount',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAttackProtectionCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the attack prevention counters.
     *
     * @param request - DescribeAttackProtectionCountRequest
     *
     * @returns DescribeAttackProtectionCountResponse
     *
     * @param DescribeAttackProtectionCountRequest $request
     *
     * @return DescribeAttackProtectionCountResponse
     */
    public function describeAttackProtectionCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAttackProtectionCountWithOptions($request, $runtime);
    }

    /**
     * Queries the details of attack information on the attack alert page.
     *
     * @param request - DescribeAttacksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAttacksResponse
     *
     * @param DescribeAttacksRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeAttacksResponse
     */
    public function describeAttacksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->attackHostId) {
            @$query['AttackHostId'] = $request->attackHostId;
        }

        if (null !== $request->attackType) {
            @$query['AttackType'] = $request->attackType;
        }

        if (null !== $request->attackUrl) {
            @$query['AttackUrl'] = $request->attackUrl;
        }

        if (null !== $request->endTimestamp) {
            @$query['EndTimestamp'] = $request->endTimestamp;
        }

        if (null !== $request->handleStatus) {
            @$query['HandleStatus'] = $request->handleStatus;
        }

        if (null !== $request->handlerType) {
            @$query['HandlerType'] = $request->handlerType;
        }

        if (null !== $request->hostname) {
            @$query['Hostname'] = $request->hostname;
        }

        if (null !== $request->ip) {
            @$query['Ip'] = $request->ip;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->pid) {
            @$query['Pid'] = $request->pid;
        }

        if (null !== $request->raspType) {
            @$query['RaspType'] = $request->raspType;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->remote) {
            @$query['Remote'] = $request->remote;
        }

        if (null !== $request->severity) {
            @$query['Severity'] = $request->severity;
        }

        if (null !== $request->startTimestamp) {
            @$query['StartTimestamp'] = $request->startTimestamp;
        }

        if (null !== $request->unionId) {
            @$query['UnionId'] = $request->unionId;
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeAttacks',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAttacksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of attack information on the attack alert page.
     *
     * @param request - DescribeAttacksRequest
     *
     * @returns DescribeAttacksResponse
     *
     * @param DescribeAttacksRequest $request
     *
     * @return DescribeAttacksResponse
     */
    public function describeAttacks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAttacksWithOptions($request, $runtime);
    }

    /**
     * Queries the Runtime Application Self-Protection (RASP) accessed state of pods in a Serverless App DPI engine (SAE) application based on a list of pod IDs.
     *
     * @param request - DescribeSaeMsgByPodListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSaeMsgByPodListResponse
     *
     * @param DescribeSaeMsgByPodListRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeSaeMsgByPodListResponse
     */
    public function describeSaeMsgByPodListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->podIdList) {
            @$query['PodIdList'] = $request->podIdList;
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeSaeMsgByPodList',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSaeMsgByPodListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Runtime Application Self-Protection (RASP) accessed state of pods in a Serverless App DPI engine (SAE) application based on a list of pod IDs.
     *
     * @param request - DescribeSaeMsgByPodListRequest
     *
     * @returns DescribeSaeMsgByPodListResponse
     *
     * @param DescribeSaeMsgByPodListRequest $request
     *
     * @return DescribeSaeMsgByPodListResponse
     */
    public function describeSaeMsgByPodList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSaeMsgByPodListWithOptions($request, $runtime);
    }

    /**
     * Queries the application group information of SAS RASP.
     *
     * @param request - DescribeSasApplicationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSasApplicationsResponse
     *
     * @param DescribeSasApplicationsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeSasApplicationsResponse
     */
    public function describeSasApplicationsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationName) {
            @$query['ApplicationName'] = $request->applicationName;
        }

        if (null !== $request->excludeHasIpTask) {
            @$query['ExcludeHasIpTask'] = $request->excludeHasIpTask;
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

        if (null !== $request->protectionMode) {
            @$query['ProtectionMode'] = $request->protectionMode;
        }

        if (null !== $request->protectionSwitch) {
            @$query['ProtectionSwitch'] = $request->protectionSwitch;
        }

        if (null !== $request->raspType) {
            @$query['RaspType'] = $request->raspType;
        }

        if (null !== $request->sortField) {
            @$query['SortField'] = $request->sortField;
        }

        if (null !== $request->sortOrder) {
            @$query['SortOrder'] = $request->sortOrder;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSasApplications',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSasApplicationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the application group information of SAS RASP.
     *
     * @param request - DescribeSasApplicationsRequest
     *
     * @returns DescribeSasApplicationsResponse
     *
     * @param DescribeSasApplicationsRequest $request
     *
     * @return DescribeSasApplicationsResponse
     */
    public function describeSasApplications($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSasApplicationsWithOptions($request, $runtime);
    }

    /**
     * Queries the RASP probe access records for a specified application by paging.
     *
     * @param request - DescribeSasAttachRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSasAttachRecordsResponse
     *
     * @param DescribeSasAttachRecordsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeSasAttachRecordsResponse
     */
    public function describeSasAttachRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->attachRegionId) {
            @$query['AttachRegionId'] = $request->attachRegionId;
        }

        if (null !== $request->attachState) {
            @$query['AttachState'] = $request->attachState;
        }

        if (null !== $request->attachSwitch) {
            @$query['AttachSwitch'] = $request->attachSwitch;
        }

        if (null !== $request->ecsUuID) {
            @$query['EcsUuID'] = $request->ecsUuID;
        }

        if (null !== $request->hostIdList) {
            @$query['HostIdList'] = $request->hostIdList;
        }

        if (null !== $request->installState) {
            @$query['InstallState'] = $request->installState;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->internetIp) {
            @$query['InternetIp'] = $request->internetIp;
        }

        if (null !== $request->intranetIp) {
            @$query['IntranetIp'] = $request->intranetIp;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->saeAppId) {
            @$query['SaeAppId'] = $request->saeAppId;
        }

        if (null !== $request->vendorName) {
            @$query['VendorName'] = $request->vendorName;
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeSasAttachRecords',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSasAttachRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the RASP probe access records for a specified application by paging.
     *
     * @param request - DescribeSasAttachRecordsRequest
     *
     * @returns DescribeSasAttachRecordsResponse
     *
     * @param DescribeSasAttachRecordsRequest $request
     *
     * @return DescribeSasAttachRecordsResponse
     */
    public function describeSasAttachRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSasAttachRecordsWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query to retrieve the runtime application self-protection (RASP) onboarding details of a specified ECS asset.
     *
     * @param request - DescribeSasEcsAttachMsgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSasEcsAttachMsgResponse
     *
     * @param DescribeSasEcsAttachMsgRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeSasEcsAttachMsgResponse
     */
    public function describeSasEcsAttachMsgWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ecsUuID) {
            @$query['EcsUuID'] = $request->ecsUuID;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $body = [];
        if (null !== $request->lang) {
            @$body['Lang'] = $request->lang;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeSasEcsAttachMsg',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSasEcsAttachMsgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve the runtime application self-protection (RASP) onboarding details of a specified ECS asset.
     *
     * @param request - DescribeSasEcsAttachMsgRequest
     *
     * @returns DescribeSasEcsAttachMsgResponse
     *
     * @param DescribeSasEcsAttachMsgRequest $request
     *
     * @return DescribeSasEcsAttachMsgResponse
     */
    public function describeSasEcsAttachMsg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSasEcsAttachMsgWithOptions($request, $runtime);
    }

    /**
     * Queries application protection instances and their associated applications, hosts, and RASP agent information by paging.
     *
     * @param request - DescribeSasInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSasInstancesResponse
     *
     * @param DescribeSasInstancesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeSasInstancesResponse
     */
    public function describeSasInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessMethod) {
            @$query['AccessMethod'] = $request->accessMethod;
        }

        if (null !== $request->agentVersion) {
            @$query['AgentVersion'] = $request->agentVersion;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->circuitSwitch) {
            @$query['CircuitSwitch'] = $request->circuitSwitch;
        }

        if (null !== $request->hostIdList) {
            @$query['HostIdList'] = $request->hostIdList;
        }

        if (null !== $request->hostName) {
            @$query['HostName'] = $request->hostName;
        }

        if (null !== $request->hostname) {
            @$query['Hostname'] = $request->hostname;
        }

        if (null !== $request->ip) {
            @$query['Ip'] = $request->ip;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->raspType) {
            @$query['RaspType'] = $request->raspType;
        }

        if (null !== $request->saleValidity) {
            @$query['SaleValidity'] = $request->saleValidity;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSasInstances',
            'version' => '2024-07-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSasInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries application protection instances and their associated applications, hosts, and RASP agent information by paging.
     *
     * @param request - DescribeSasInstancesRequest
     *
     * @returns DescribeSasInstancesResponse
     *
     * @param DescribeSasInstancesRequest $request
     *
     * @return DescribeSasInstancesResponse
     */
    public function describeSasInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSasInstancesWithOptions($request, $runtime);
    }
}
