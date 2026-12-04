<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wss\V20211221;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Wss\V20211221\Models\CreateMultiOrderRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\CreateMultiOrderResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\CreateMultiOrderShrinkRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeAICallDetailsRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeAICallDetailsResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeCreditPackageAgentsRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeCreditPackageAgentsResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeCreditUsageInfoRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeCreditUsageInfoResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeDeductionStatisticRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeDeductionStatisticResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeDeliveryAddressResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeGroupsRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeGroupsResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeInstanceAutoRenewalAttributeRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeInstanceAutoRenewalAttributeResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeInstancesRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeInstancesResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeMultiPriceRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeMultiPriceResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribePackageDeductionsRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribePackageDeductionsResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeRunIdDeductionsRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\DescribeRunIdDeductionsResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\ModifyInstancePropertiesRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\ModifyInstancePropertiesResponse;
use AlibabaCloud\SDK\Wss\V20211221\Models\SetAgentCreditQuotaRequest;
use AlibabaCloud\SDK\Wss\V20211221\Models\SetAgentCreditQuotaResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Wss extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'wss';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('wss', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Places, renews, or modifies orders for specific products such as the monthly duration package of Wuying Workspace Enterprise Edition.
     *
     * @remarks
     * <props="china">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?#/gws/detail/gws) of Wuying Workspace.
     * <props="intl">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/zh/product/cloud-desktop?#J_8623712560) of Wuying Workspace.
     * If automatic payment is not specified, this operation does not process the payment. You must use the order ID returned by this operation to construct a payment URL and complete the payment. The order takes effect and resources are provisioned only after the payment is completed.
     *
     * @param tmpReq - CreateMultiOrderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMultiOrderResponse
     *
     * @param CreateMultiOrderRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return CreateMultiOrderResponse
     */
    public function createMultiOrderWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateMultiOrderShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->properties) {
            $request->propertiesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->properties, 'Properties', 'json');
        }

        $query = [];
        if (null !== $request->channelCookie) {
            @$query['ChannelCookie'] = $request->channelCookie;
        }

        if (null !== $request->orderItems) {
            @$query['OrderItems'] = $request->orderItems;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->propertiesShrink) {
            @$query['Properties'] = $request->propertiesShrink;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMultiOrder',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMultiOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Places, renews, or modifies orders for specific products such as the monthly duration package of Wuying Workspace Enterprise Edition.
     *
     * @remarks
     * <props="china">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?#/gws/detail/gws) of Wuying Workspace.
     * <props="intl">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.alibabacloud.com/zh/product/cloud-desktop?#J_8623712560) of Wuying Workspace.
     * If automatic payment is not specified, this operation does not process the payment. You must use the order ID returned by this operation to construct a payment URL and complete the payment. The order takes effect and resources are provisioned only after the payment is completed.
     *
     * @param request - CreateMultiOrderRequest
     *
     * @returns CreateMultiOrderResponse
     *
     * @param CreateMultiOrderRequest $request
     *
     * @return CreateMultiOrderResponse
     */
    public function createMultiOrder($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMultiOrderWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query for AI model invocation records that meet specified conditions.
     *
     * @remarks
     * ## Request description
     * - This operation performs a paging query for AI model invocation details of a specified business edition, region, and time range under the current Alibaba Cloud account.
     * - You can filter the results by model invocation request ID, requested model, and user ID.
     * - Paging query results are returned in descending order of invocation time.
     * - By default, the operation queries data from 00:00:00 of the current day in UTC+8 to the current time. The query time range cannot exceed 30 days and cannot be earlier than three calendar months before the current time.
     * - The caller can only query data of the primary account to which the current caller identity belongs. You cannot specify other accounts.
     * - The product of `PageNumber` and `PageSize` cannot exceed 1,000,000.
     * - If `BizType` is not specified, the default value is Enterprise Edition.
     * - If `GatewayRegion` is not specified, the default value is Shanghai for the China site and Singapore for the international site.
     *
     * @param request - DescribeAICallDetailsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAICallDetailsResponse
     *
     * @param DescribeAICallDetailsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeAICallDetailsResponse
     */
    public function describeAICallDetailsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->gatewayRegion) {
            @$query['GatewayRegion'] = $request->gatewayRegion;
        }

        if (null !== $request->modelId) {
            @$query['ModelId'] = $request->modelId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchRequestId) {
            @$query['SearchRequestId'] = $request->searchRequestId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->wyIds) {
            @$query['WyIds'] = $request->wyIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAICallDetails',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAICallDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for AI model invocation records that meet specified conditions.
     *
     * @remarks
     * ## Request description
     * - This operation performs a paging query for AI model invocation details of a specified business edition, region, and time range under the current Alibaba Cloud account.
     * - You can filter the results by model invocation request ID, requested model, and user ID.
     * - Paging query results are returned in descending order of invocation time.
     * - By default, the operation queries data from 00:00:00 of the current day in UTC+8 to the current time. The query time range cannot exceed 30 days and cannot be earlier than three calendar months before the current time.
     * - The caller can only query data of the primary account to which the current caller identity belongs. You cannot specify other accounts.
     * - The product of `PageNumber` and `PageSize` cannot exceed 1,000,000.
     * - If `BizType` is not specified, the default value is Enterprise Edition.
     * - If `GatewayRegion` is not specified, the default value is Shanghai for the China site and Singapore for the international site.
     *
     * @param request - DescribeAICallDetailsRequest
     *
     * @returns DescribeAICallDetailsResponse
     *
     * @param DescribeAICallDetailsRequest $request
     *
     * @return DescribeAICallDetailsResponse
     */
    public function describeAICallDetails($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAICallDetailsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of agents and usage summary information for the current user.
     *
     * @remarks
     * ## Request description
     * - **Paging support**: Paging is implemented by using the `NextToken` and `MaxResults` parameters. For the first request, set `NextToken` to an empty string.
     * - **Filter conditions**: You can use the `AgentType` and `AgentIds` parameters to filter the returned list of agents.
     * - **Status filtering**: You can use the `Status` parameter to filter agents by status. Valid values: 0 (deleted) and 1 (active).
     * - **Sorting**: By default, the results are sorted in ascending order by `id`.
     * - **Additional parameters for the anonymous version**: The `FillInstance` parameter is used to automatically populate the bound JVS_COPILOT AgentId for the current logged-on user.
     *
     * @param request - DescribeCreditPackageAgentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCreditPackageAgentsResponse
     *
     * @param DescribeCreditPackageAgentsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeCreditPackageAgentsResponse
     */
    public function describeCreditPackageAgentsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentIds) {
            @$query['AgentIds'] = $request->agentIds;
        }

        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCreditPackageAgents',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCreditPackageAgentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of agents and usage summary information for the current user.
     *
     * @remarks
     * ## Request description
     * - **Paging support**: Paging is implemented by using the `NextToken` and `MaxResults` parameters. For the first request, set `NextToken` to an empty string.
     * - **Filter conditions**: You can use the `AgentType` and `AgentIds` parameters to filter the returned list of agents.
     * - **Status filtering**: You can use the `Status` parameter to filter agents by status. Valid values: 0 (deleted) and 1 (active).
     * - **Sorting**: By default, the results are sorted in ascending order by `id`.
     * - **Additional parameters for the anonymous version**: The `FillInstance` parameter is used to automatically populate the bound JVS_COPILOT AgentId for the current logged-on user.
     *
     * @param request - DescribeCreditPackageAgentsRequest
     *
     * @returns DescribeCreditPackageAgentsResponse
     *
     * @param DescribeCreditPackageAgentsRequest $request
     *
     * @return DescribeCreditPackageAgentsResponse
     */
    public function describeCreditPackageAgents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCreditPackageAgentsWithOptions($request, $runtime);
    }

    /**
     * Queries the credit usage of users, credit packages, or agents by specified dimension.
     *
     * @remarks
     * ## Request description
     * This API queries credit usage details based on the dimension specified by `UsageType` (User, CreditPackage, Agent, or EndUser). The response includes the total amount, remaining amount, and used amount of the current credit package, hourly consumption samples, alert thresholds, and periodic quotas.
     * - **User**: The user dimension. Returns the total used amount and remaining amount of all active credit packages for the current user.
     * - **CreditPackage**: The credit package dimension. Returns the total amount, remaining amount, and consumption samples of the specified credit package instance.
     * - **Agent**: The agent dimension. Returns the cumulative used amount, current period used amount, quota, and alerts for the specified agent.
     * - **EndUser**: The Wuying user dimension. Returns the shared credit usage, pay-as-you-go credit usage, and total credit usage for the current period of the Wuying user.
     * **Note**:
     * - The `InstanceIds` parameter can be omitted when `UsageType=User`. Pass the credit package instance ID when `UsageType=CreditPackage`, the `AgentId` when `UsageType=Agent`, and the `WyId` when `UsageType=EndUser`.
     * - Anonymous requests support the `FillInstance` parameter. If `InstanceIds` is not explicitly passed and `FillInstance=true`, the server automatically fills in the bound `JVS_COPILOT` AgentId based on the currently logged-in `wyId`.
     * - Time window constants: The statistical window for `dayUsedCredit` is `now - ONE_DAY_MILLIS`, and the statistical window for `weekUsedCredit` is `now - ONE_WEEK_MILLIS`.
     * - The consumption samples in `currentCreditConsumeList` are aggregated by hour and may have an asynchronous synchronization delay of up to 5 minutes.
     *
     * @param request - DescribeCreditUsageInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCreditUsageInfoResponse
     *
     * @param DescribeCreditUsageInfoRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeCreditUsageInfoResponse
     */
    public function describeCreditUsageInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->sceneType) {
            @$query['SceneType'] = $request->sceneType;
        }

        if (null !== $request->usageType) {
            @$query['UsageType'] = $request->usageType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCreditUsageInfo',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCreditUsageInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the credit usage of users, credit packages, or agents by specified dimension.
     *
     * @remarks
     * ## Request description
     * This API queries credit usage details based on the dimension specified by `UsageType` (User, CreditPackage, Agent, or EndUser). The response includes the total amount, remaining amount, and used amount of the current credit package, hourly consumption samples, alert thresholds, and periodic quotas.
     * - **User**: The user dimension. Returns the total used amount and remaining amount of all active credit packages for the current user.
     * - **CreditPackage**: The credit package dimension. Returns the total amount, remaining amount, and consumption samples of the specified credit package instance.
     * - **Agent**: The agent dimension. Returns the cumulative used amount, current period used amount, quota, and alerts for the specified agent.
     * - **EndUser**: The Wuying user dimension. Returns the shared credit usage, pay-as-you-go credit usage, and total credit usage for the current period of the Wuying user.
     * **Note**:
     * - The `InstanceIds` parameter can be omitted when `UsageType=User`. Pass the credit package instance ID when `UsageType=CreditPackage`, the `AgentId` when `UsageType=Agent`, and the `WyId` when `UsageType=EndUser`.
     * - Anonymous requests support the `FillInstance` parameter. If `InstanceIds` is not explicitly passed and `FillInstance=true`, the server automatically fills in the bound `JVS_COPILOT` AgentId based on the currently logged-in `wyId`.
     * - Time window constants: The statistical window for `dayUsedCredit` is `now - ONE_DAY_MILLIS`, and the statistical window for `weekUsedCredit` is `now - ONE_WEEK_MILLIS`.
     * - The consumption samples in `currentCreditConsumeList` are aggregated by hour and may have an asynchronous synchronization delay of up to 5 minutes.
     *
     * @param request - DescribeCreditUsageInfoRequest
     *
     * @returns DescribeCreditUsageInfoResponse
     *
     * @param DescribeCreditUsageInfoRequest $request
     *
     * @return DescribeCreditUsageInfoResponse
     */
    public function describeCreditUsageInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCreditUsageInfoWithOptions($request, $runtime);
    }

    /**
     * Retrieves statistics on resource deductions and usage under specified conditions.
     *
     * @remarks
     * ## Request description
     * - This operation supports the GET and POST methods.
     * - The periods parameter is in JSON array format. Each element is a PeriodParam object that contains the periodUnit and baseTime fields.
     * - The resourceTypes parameter is in JSON array format and contains multiple resource type strings.
     * - The startTime and endTime parameters are in timestamp format and specify the time range for the query.
     * - The pagination parameters include nextToken, maxResults, pageNo, and pageSize, which are used to control the number of returned results and pagination.
     * - If the resourceTypes parameter contains invalid values or the JSON parsing of the periods parameter fails, a SalesClientException is thrown.
     *
     * @param request - DescribeDeductionStatisticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDeductionStatisticResponse
     *
     * @param DescribeDeductionStatisticRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDeductionStatisticResponse
     */
    public function describeDeductionStatisticWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->periods) {
            @$query['Periods'] = $request->periods;
        }

        if (null !== $request->resourceTypes) {
            @$query['ResourceTypes'] = $request->resourceTypes;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDeductionStatistic',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDeductionStatisticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves statistics on resource deductions and usage under specified conditions.
     *
     * @remarks
     * ## Request description
     * - This operation supports the GET and POST methods.
     * - The periods parameter is in JSON array format. Each element is a PeriodParam object that contains the periodUnit and baseTime fields.
     * - The resourceTypes parameter is in JSON array format and contains multiple resource type strings.
     * - The startTime and endTime parameters are in timestamp format and specify the time range for the query.
     * - The pagination parameters include nextToken, maxResults, pageNo, and pageSize, which are used to control the number of returned results and pagination.
     * - If the resourceTypes parameter contains invalid values or the JSON parsing of the periods parameter fails, a SalesClientException is thrown.
     *
     * @param request - DescribeDeductionStatisticRequest
     *
     * @returns DescribeDeductionStatisticResponse
     *
     * @param DescribeDeductionStatisticRequest $request
     *
     * @return DescribeDeductionStatisticResponse
     */
    public function describeDeductionStatistic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDeductionStatisticWithOptions($request, $runtime);
    }

    /**
     * Queries logistics address information.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDeliveryAddressResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return DescribeDeliveryAddressResponse
     */
    public function describeDeliveryAddressWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeDeliveryAddress',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDeliveryAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries logistics address information.
     *
     * @returns DescribeDeliveryAddressResponse
     *
     * @return DescribeDeliveryAddressResponse
     */
    public function describeDeliveryAddress()
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDeliveryAddressWithOptions($runtime);
    }

    /**
     * Queries the information about deduction groups.
     *
     * @remarks
     * <props="china">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?#/gws/detail/gws) of Wuying.
     *
     * @param request - DescribeGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGroupsResponse
     *
     * @param DescribeGroupsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DescribeGroupsResponse
     */
    public function describeGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupResourceTypes) {
            @$query['GroupResourceTypes'] = $request->groupResourceTypes;
        }

        if (null !== $request->groupType) {
            @$query['GroupType'] = $request->groupType;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->states) {
            @$query['States'] = $request->states;
        }

        if (null !== $request->timeUsingPeriod) {
            @$query['TimeUsingPeriod'] = $request->timeUsingPeriod;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGroups',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about deduction groups.
     *
     * @remarks
     * <props="china">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?#/gws/detail/gws) of Wuying.
     *
     * @param request - DescribeGroupsRequest
     *
     * @returns DescribeGroupsResponse
     *
     * @param DescribeGroupsRequest $request
     *
     * @return DescribeGroupsResponse
     */
    public function describeGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the renewal methods.
     *
     * @remarks
     * Filters instances by resource type, instance, and region, and performs a paging query for the auto-renewal status.
     *
     * @param request - DescribeInstanceAutoRenewalAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInstanceAutoRenewalAttributeResponse
     *
     * @param DescribeInstanceAutoRenewalAttributeRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DescribeInstanceAutoRenewalAttributeResponse
     */
    public function describeInstanceAutoRenewalAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoRenewal) {
            @$query['AutoRenewal'] = $request->autoRenewal;
        }

        if (null !== $request->instanceIdList) {
            @$query['InstanceIdList'] = $request->instanceIdList;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->resourceTypeList) {
            @$query['ResourceTypeList'] = $request->resourceTypeList;
        }

        if (null !== $request->searchRegionId) {
            @$query['SearchRegionId'] = $request->searchRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeInstanceAutoRenewalAttribute',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInstanceAutoRenewalAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the renewal methods.
     *
     * @remarks
     * Filters instances by resource type, instance, and region, and performs a paging query for the auto-renewal status.
     *
     * @param request - DescribeInstanceAutoRenewalAttributeRequest
     *
     * @returns DescribeInstanceAutoRenewalAttributeResponse
     *
     * @param DescribeInstanceAutoRenewalAttributeRequest $request
     *
     * @return DescribeInstanceAutoRenewalAttributeResponse
     */
    public function describeInstanceAutoRenewalAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInstanceAutoRenewalAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries sold instances and their quotas and property by page based on the resource type, instance ID, business resource ID, and status.
     *
     * @remarks
     * Queries sold instances and their quotas and property by page based on the resource type, instance ID, business resource ID, and status.
     *
     * @param request - DescribeInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInstancesResponse
     *
     * @param DescribeInstancesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeInstancesResponse
     */
    public function describeInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->noResourceId) {
            @$query['NoResourceId'] = $request->noResourceId;
        }

        if (null !== $request->propertyKeyList) {
            @$query['PropertyKeyList'] = $request->propertyKeyList;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->stateList) {
            @$query['StateList'] = $request->stateList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeInstances',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries sold instances and their quotas and property by page based on the resource type, instance ID, business resource ID, and status.
     *
     * @remarks
     * Queries sold instances and their quotas and property by page based on the resource type, instance ID, business resource ID, and status.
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
     * Queries the prices of Wuying Workspace products for order types such as new purchases, renewals, configuration changes, and unsubscriptions.
     *
     * @remarks
     * <props="china">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?#/gws/detail/gws) of Wuying Workspace.
     *
     * @param request - DescribeMultiPriceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMultiPriceResponse
     *
     * @param DescribeMultiPriceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMultiPriceResponse
     */
    public function describeMultiPriceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderItems) {
            @$query['OrderItems'] = $request->orderItems;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->packageCode) {
            @$query['PackageCode'] = $request->packageCode;
        }

        if (null !== $request->resellerOwnerUid) {
            @$query['ResellerOwnerUid'] = $request->resellerOwnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMultiPrice',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMultiPriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the prices of Wuying Workspace products for order types such as new purchases, renewals, configuration changes, and unsubscriptions.
     *
     * @remarks
     * <props="china">Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product?#/gws/detail/gws) of Wuying Workspace.
     *
     * @param request - DescribeMultiPriceRequest
     *
     * @returns DescribeMultiPriceResponse
     *
     * @param DescribeMultiPriceRequest $request
     *
     * @return DescribeMultiPriceResponse
     */
    public function describeMultiPrice($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMultiPriceWithOptions($request, $runtime);
    }

    /**
     * Queries the deduction details of core-hour packages.
     *
     * @param request - DescribePackageDeductionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribePackageDeductionsResponse
     *
     * @param DescribePackageDeductionsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribePackageDeductionsResponse
     */
    public function describePackageDeductionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->agentTypes) {
            @$query['AgentTypes'] = $request->agentTypes;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->consumeWyId) {
            @$query['ConsumeWyId'] = $request->consumeWyId;
        }

        if (null !== $request->consumeWyIds) {
            @$query['ConsumeWyIds'] = $request->consumeWyIds;
        }

        if (null !== $request->deductionRequestId) {
            @$query['DeductionRequestId'] = $request->deductionRequestId;
        }

        if (null !== $request->deductionTypes) {
            @$query['DeductionTypes'] = $request->deductionTypes;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupResourceTypes) {
            @$query['GroupResourceTypes'] = $request->groupResourceTypes;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceIdType) {
            @$query['InstanceIdType'] = $request->instanceIdType;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->packageIds) {
            @$query['PackageIds'] = $request->packageIds;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->resourceTypes) {
            @$query['ResourceTypes'] = $request->resourceTypes;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->runIdList) {
            @$query['RunIdList'] = $request->runIdList;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->wyId) {
            @$query['WyId'] = $request->wyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribePackageDeductions',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribePackageDeductionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the deduction details of core-hour packages.
     *
     * @param request - DescribePackageDeductionsRequest
     *
     * @returns DescribePackageDeductionsResponse
     *
     * @param DescribePackageDeductionsRequest $request
     *
     * @return DescribePackageDeductionsResponse
     */
    public function describePackageDeductions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describePackageDeductionsWithOptions($request, $runtime);
    }

    /**
     * Queries AI credit deductions.
     *
     * @remarks
     * ## Request description
     * - This operation supports the GET and POST methods.
     * - The `periods` parameter is in JSON array format. Each element is a `PeriodParam` object that contains the `periodUnit` and `baseTime` fields.
     * - The `resourceTypes` parameter is in JSON array format and contains multiple resource type strings.
     * - The `startTime` and `endTime` parameters are in timestamp format and specify the time range for the query.
     * - The pagination parameters include `nextToken`, `maxResults`, `pageNo`, and `pageSize`, which are used to control the number of returned results and pagination.
     * - If the `resourceTypes` parameter contains invalid values or the JSON parsing of the `periods` parameter fails, a `SalesClientException` is thrown.
     *
     * @param request - DescribeRunIdDeductionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRunIdDeductionsResponse
     *
     * @param DescribeRunIdDeductionsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeRunIdDeductionsResponse
     */
    public function describeRunIdDeductionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->agentTypes) {
            @$query['AgentTypes'] = $request->agentTypes;
        }

        if (null !== $request->aliUid) {
            @$query['AliUid'] = $request->aliUid;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->consumeWyId) {
            @$query['ConsumeWyId'] = $request->consumeWyId;
        }

        if (null !== $request->consumeWyIds) {
            @$query['ConsumeWyIds'] = $request->consumeWyIds;
        }

        if (null !== $request->deductionRequestId) {
            @$query['DeductionRequestId'] = $request->deductionRequestId;
        }

        if (null !== $request->deductionTypes) {
            @$query['DeductionTypes'] = $request->deductionTypes;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupByFields) {
            @$query['GroupByFields'] = $request->groupByFields;
        }

        if (null !== $request->groupResourceTypes) {
            @$query['GroupResourceTypes'] = $request->groupResourceTypes;
        }

        if (null !== $request->groupSeparator) {
            @$query['GroupSeparator'] = $request->groupSeparator;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceIdType) {
            @$query['InstanceIdType'] = $request->instanceIdType;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->packageIds) {
            @$query['PackageIds'] = $request->packageIds;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->resourceTypes) {
            @$query['ResourceTypes'] = $request->resourceTypes;
        }

        if (null !== $request->runId) {
            @$query['RunId'] = $request->runId;
        }

        if (null !== $request->runIdList) {
            @$query['RunIdList'] = $request->runIdList;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->wyId) {
            @$query['WyId'] = $request->wyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRunIdDeductions',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRunIdDeductionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries AI credit deductions.
     *
     * @remarks
     * ## Request description
     * - This operation supports the GET and POST methods.
     * - The `periods` parameter is in JSON array format. Each element is a `PeriodParam` object that contains the `periodUnit` and `baseTime` fields.
     * - The `resourceTypes` parameter is in JSON array format and contains multiple resource type strings.
     * - The `startTime` and `endTime` parameters are in timestamp format and specify the time range for the query.
     * - The pagination parameters include `nextToken`, `maxResults`, `pageNo`, and `pageSize`, which are used to control the number of returned results and pagination.
     * - If the `resourceTypes` parameter contains invalid values or the JSON parsing of the `periods` parameter fails, a `SalesClientException` is thrown.
     *
     * @param request - DescribeRunIdDeductionsRequest
     *
     * @returns DescribeRunIdDeductionsResponse
     *
     * @param DescribeRunIdDeductionsRequest $request
     *
     * @return DescribeRunIdDeductionsResponse
     */
    public function describeRunIdDeductions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRunIdDeductionsWithOptions($request, $runtime);
    }

    /**
     * Modifies the attributes of an instance.
     *
     * @param request - ModifyInstancePropertiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyInstancePropertiesResponse
     *
     * @param ModifyInstancePropertiesRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyInstancePropertiesResponse
     */
    public function modifyInstancePropertiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->properties) {
            @$query['Properties'] = $request->properties;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->value) {
            @$query['Value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyInstanceProperties',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyInstancePropertiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of an instance.
     *
     * @param request - ModifyInstancePropertiesRequest
     *
     * @returns ModifyInstancePropertiesResponse
     *
     * @param ModifyInstancePropertiesRequest $request
     *
     * @return ModifyInstancePropertiesResponse
     */
    public function modifyInstanceProperties($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyInstancePropertiesWithOptions($request, $runtime);
    }

    /**
     * Sets the credit quota for specified agents.
     *
     * @remarks
     * ## Request description
     * You can use this API to set the credit quota for agents of a specific type. Batch configuration for multiple agents is supported.
     * ### Precautions
     * - The AgentType parameter specifies the type of agent for which you want to set the quota, such as JVSClaw or OpenClaw.
     * - The AgentIds parameter is an array that can contain up to 100 agent IDs.
     * - The CreditQuota parameter specifies the credit quota for each agent.
     * ### Examples
     *
     * @param request - SetAgentCreditQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetAgentCreditQuotaResponse
     *
     * @param SetAgentCreditQuotaRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return SetAgentCreditQuotaResponse
     */
    public function setAgentCreditQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentIds) {
            @$query['AgentIds'] = $request->agentIds;
        }

        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->creditQuota) {
            @$query['CreditQuota'] = $request->creditQuota;
        }

        if (null !== $request->sceneType) {
            @$query['SceneType'] = $request->sceneType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetAgentCreditQuota',
            'version' => '2021-12-21',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetAgentCreditQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the credit quota for specified agents.
     *
     * @remarks
     * ## Request description
     * You can use this API to set the credit quota for agents of a specific type. Batch configuration for multiple agents is supported.
     * ### Precautions
     * - The AgentType parameter specifies the type of agent for which you want to set the quota, such as JVSClaw or OpenClaw.
     * - The AgentIds parameter is an array that can contain up to 100 agent IDs.
     * - The CreditQuota parameter specifies the credit quota for each agent.
     * ### Examples
     *
     * @param request - SetAgentCreditQuotaRequest
     *
     * @returns SetAgentCreditQuotaResponse
     *
     * @param SetAgentCreditQuotaRequest $request
     *
     * @return SetAgentCreditQuotaResponse
     */
    public function setAgentCreditQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setAgentCreditQuotaWithOptions($request, $runtime);
    }
}
