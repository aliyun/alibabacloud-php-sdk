<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\AccountFlowListHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\AccountFlowListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\AccountFlowListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\AncillarySuggestHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\AncillarySuggestRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\AncillarySuggestResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ApplyRefundRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ApplyRefundResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BatchGetHotelDetailRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BatchGetHotelDetailResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BatchGetHotelDetailShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BookHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BookRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BookResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\BookShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelOrRefundRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelOrRefundResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CancelResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeApplyHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeApplyRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeApplyResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeApplyShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeCancelHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeCancelRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeCancelResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeConfirmHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeConfirmRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeConfirmResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailListOfBuyerHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailListOfBuyerRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailListOfBuyerResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailListOfOrderNumHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailListOfOrderNumRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailListOfOrderNumResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ChangeDetailResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CollectFlightLowestPriceHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CollectFlightLowestPriceRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CollectFlightLowestPriceResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CollectFlightLowestPriceShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CreateAndPayRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CreateAndPayResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CreateAndPayShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CreateOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CreateOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\CreateOrderShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\EnrichHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\EnrichRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\EnrichResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\EnrichShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\FileUploadHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\FileUploadRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\FileUploadResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\FlightChangeOfOrderHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\FlightChangeOfOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\FlightChangeOfOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GetTokenRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GetTokenResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelApplyRefundRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelApplyRefundResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelBatchGetHotelDetailRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelBatchGetHotelDetailResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelBatchGetHotelDetailShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCancelOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCancelOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCancelOrRefundRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCancelOrRefundResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCreateAndPayRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCreateAndPayResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCreateAndPayShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCreateOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCreateOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelCreateOrderShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelPayRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelPayResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryAvailabilityRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryAvailabilityResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryAvailabilityShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryCalendarAvailabilityRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryCalendarAvailabilityResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryCalendarAvailabilityShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelQueryOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelSearchCityPageRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelSearchCityPageResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelSearchHotelListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelSearchHotelListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelValidatePriceRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelValidatePriceResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\GlobalHotelValidatePriceShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\LuggageDirectHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\LuggageDirectRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\LuggageDirectResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\LuggageDirectShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\OrderDetailHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\OrderDetailRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\OrderDetailResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\OrderListHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\OrderListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\OrderListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\PayRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\PayResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\PricingHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\PricingRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\PricingResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryAvailabilityRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryAvailabilityResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryAvailabilityShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryCalendarAvailabilityRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryCalendarAvailabilityResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryCalendarAvailabilityShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\QueryOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundApplyHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundApplyRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundApplyResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundApplyShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundDetailHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundDetailListHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundDetailListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundDetailListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundDetailRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\RefundDetailResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchCityPageRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchCityPageResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchHotelListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchHotelListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\SearchShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\StandardSearchHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\StandardSearchRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\StandardSearchResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\StandardSearchShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketApplyRefundRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketApplyRefundResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCancelOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCancelOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCheckRefundRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCheckRefundResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCreateOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCreateOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketCreateOrderShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketingCheckHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketingCheckRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketingCheckResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketingHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketingRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketingResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketPageQueryProductRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketPageQueryProductResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketPageQueryScenicRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketPageQueryScenicResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketPayOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketPayOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryPriceStockRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryPriceStockResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryProductRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryProductResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryRefundOrderRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryRefundOrderResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryScenicRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryScenicResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryShelfRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TicketQueryShelfResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TransitVisaHeaders;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TransitVisaRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TransitVisaResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TransitVisaShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBulkRoomListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBulkRoomListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBulkRoomListShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaCancelRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaCancelResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaCancelShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2Request;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2Response;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueCheckRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueCheckResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListShrinkRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ValidatePriceRequest;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ValidatePriceResponse;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\ValidatePriceShrinkRequest;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class AirticketOpen extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'airticketOpen';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('airticketopen', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Queries the account fund flow list.
     *
     * @param request - AccountFlowListRequest
     * @param headers - AccountFlowListHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AccountFlowListResponse
     *
     * @param AccountFlowListRequest $request
     * @param AccountFlowListHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return AccountFlowListResponse
     */
    public function accountFlowListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dayNum) {
            @$query['day_num'] = $request->dayNum;
        }

        if (null !== $request->pageIndex) {
            @$query['page_index'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['page_size'] = $request->pageSize;
        }

        if (null !== $request->utcBeginTime) {
            @$query['utc_begin_time'] = $request->utcBeginTime;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AccountFlowList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/account/flow-list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AccountFlowListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the account fund flow list.
     *
     * @param request - AccountFlowListRequest
     *
     * @returns AccountFlowListResponse
     *
     * @param AccountFlowListRequest $request
     *
     * @return AccountFlowListResponse
     */
    public function accountFlowList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new AccountFlowListHeaders([]);

        return $this->accountFlowListWithOptions($request, $headers, $runtime);
    }

    /**
     * Recommends ancillary products.
     *
     * @param request - AncillarySuggestRequest
     * @param headers - AncillarySuggestHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AncillarySuggestResponse
     *
     * @param AncillarySuggestRequest $request
     * @param AncillarySuggestHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return AncillarySuggestResponse
     */
    public function ancillarySuggestWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->solutionId) {
            @$body['solution_id'] = $request->solutionId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AncillarySuggest',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/ancillary/action-suggest',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AncillarySuggestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Recommends ancillary products.
     *
     * @param request - AncillarySuggestRequest
     *
     * @returns AncillarySuggestResponse
     *
     * @param AncillarySuggestRequest $request
     *
     * @return AncillarySuggestResponse
     */
    public function ancillarySuggest($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new AncillarySuggestHeaders([]);

        return $this->ancillarySuggestWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a booking order.
     *
     * @param tmpReq - BookRequest
     * @param headers - BookHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BookResponse
     *
     * @param BookRequest    $tmpReq
     * @param BookHeaders    $headers
     * @param RuntimeOptions $runtime
     *
     * @return BookResponse
     */
    public function bookWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new BookShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'contact', 'json');
        }

        if (null !== $tmpReq->passengerAncillaryPurchaseMapList) {
            $request->passengerAncillaryPurchaseMapListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->passengerAncillaryPurchaseMapList, 'passenger_ancillary_purchase_map_list', 'json');
        }

        if (null !== $tmpReq->passengerList) {
            $request->passengerListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->passengerList, 'passenger_list', 'json');
        }

        $body = [];
        if (null !== $request->contactShrink) {
            @$body['contact'] = $request->contactShrink;
        }

        if (null !== $request->outOrderNum) {
            @$body['out_order_num'] = $request->outOrderNum;
        }

        if (null !== $request->passengerAncillaryPurchaseMapListShrink) {
            @$body['passenger_ancillary_purchase_map_list'] = $request->passengerAncillaryPurchaseMapListShrink;
        }

        if (null !== $request->passengerListShrink) {
            @$body['passenger_list'] = $request->passengerListShrink;
        }

        if (null !== $request->solutionId) {
            @$body['solution_id'] = $request->solutionId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Book',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-book',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BookResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a booking order.
     *
     * @param request - BookRequest
     *
     * @returns BookResponse
     *
     * @param BookRequest $request
     *
     * @return BookResponse
     */
    public function book($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new BookHeaders([]);

        return $this->bookWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels an unpaid order.
     *
     * @param request - CancelRequest
     * @param headers - CancelHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelResponse
     *
     * @param CancelRequest  $request
     * @param CancelHeaders  $headers
     * @param RuntimeOptions $runtime
     *
     * @return CancelResponse
     */
    public function cancelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->orderNum) {
            @$body['order_num'] = $request->orderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Cancel',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels an unpaid order.
     *
     * @param request - CancelRequest
     *
     * @returns CancelResponse
     *
     * @param CancelRequest $request
     *
     * @return CancelResponse
     */
    public function cancel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CancelHeaders([]);

        return $this->cancelWithOptions($request, $headers, $runtime);
    }

    /**
     * Submits a change application.
     *
     * @param tmpReq - ChangeApplyRequest
     * @param headers - ChangeApplyHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeApplyResponse
     *
     * @param ChangeApplyRequest $tmpReq
     * @param ChangeApplyHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ChangeApplyResponse
     */
    public function changeApplyWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ChangeApplyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->changePassengerList) {
            $request->changePassengerListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->changePassengerList, 'change_passenger_list', 'json');
        }

        if (null !== $tmpReq->changedJourneys) {
            $request->changedJourneysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->changedJourneys, 'changed_journeys', 'json');
        }

        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'contact', 'json');
        }

        $body = [];
        if (null !== $request->changePassengerListShrink) {
            @$body['change_passenger_list'] = $request->changePassengerListShrink;
        }

        if (null !== $request->changedJourneysShrink) {
            @$body['changed_journeys'] = $request->changedJourneysShrink;
        }

        if (null !== $request->contactShrink) {
            @$body['contact'] = $request->contactShrink;
        }

        if (null !== $request->orderNum) {
            @$body['order_num'] = $request->orderNum;
        }

        if (null !== $request->remark) {
            @$body['remark'] = $request->remark;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeApply',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/change/action-apply',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeApplyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a change application.
     *
     * @param request - ChangeApplyRequest
     *
     * @returns ChangeApplyResponse
     *
     * @param ChangeApplyRequest $request
     *
     * @return ChangeApplyResponse
     */
    public function changeApply($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChangeApplyHeaders([]);

        return $this->changeApplyWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels a change order.
     *
     * @param request - ChangeCancelRequest
     * @param headers - ChangeCancelHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeCancelResponse
     *
     * @param ChangeCancelRequest $request
     * @param ChangeCancelHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ChangeCancelResponse
     */
    public function changeCancelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->changeOrderNum) {
            @$body['change_order_num'] = $request->changeOrderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeCancel',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/change/action-cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeCancelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a change order.
     *
     * @param request - ChangeCancelRequest
     *
     * @returns ChangeCancelResponse
     *
     * @param ChangeCancelRequest $request
     *
     * @return ChangeCancelResponse
     */
    public function changeCancel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChangeCancelHeaders([]);

        return $this->changeCancelWithOptions($request, $headers, $runtime);
    }

    /**
     * Confirms a change order.
     *
     * @param request - ChangeConfirmRequest
     * @param headers - ChangeConfirmHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeConfirmResponse
     *
     * @param ChangeConfirmRequest $request
     * @param ChangeConfirmHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ChangeConfirmResponse
     */
    public function changeConfirmWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->changeOrderNum) {
            @$body['change_order_num'] = $request->changeOrderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeConfirm',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/change/action-confirm',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeConfirmResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Confirms a change order.
     *
     * @param request - ChangeConfirmRequest
     *
     * @returns ChangeConfirmResponse
     *
     * @param ChangeConfirmRequest $request
     *
     * @return ChangeConfirmResponse
     */
    public function changeConfirm($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChangeConfirmHeaders([]);

        return $this->changeConfirmWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a flight change order.
     *
     * @param request - ChangeDetailRequest
     * @param headers - ChangeDetailHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeDetailResponse
     *
     * @param ChangeDetailRequest $request
     * @param ChangeDetailHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ChangeDetailResponse
     */
    public function changeDetailWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->changeOrderNum) {
            @$query['change_order_num'] = $request->changeOrderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeDetail',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/change/detail',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChangeDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a flight change order.
     *
     * @param request - ChangeDetailRequest
     *
     * @returns ChangeDetailResponse
     *
     * @param ChangeDetailRequest $request
     *
     * @return ChangeDetailResponse
     */
    public function changeDetail($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChangeDetailHeaders([]);

        return $this->changeDetailWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query with paging parameters to retrieve a list of brief change order information for a buyer account.
     *
     * @param request - ChangeDetailListOfBuyerRequest
     * @param headers - ChangeDetailListOfBuyerHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeDetailListOfBuyerResponse
     *
     * @param ChangeDetailListOfBuyerRequest $request
     * @param ChangeDetailListOfBuyerHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ChangeDetailListOfBuyerResponse
     */
    public function changeDetailListOfBuyerWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageIndex) {
            @$query['page_index'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['page_size'] = $request->pageSize;
        }

        if (null !== $request->utcCreateBegin) {
            @$query['utc_create_begin'] = $request->utcCreateBegin;
        }

        if (null !== $request->utcCreateEnd) {
            @$query['utc_create_end'] = $request->utcCreateEnd;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeDetailListOfBuyer',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/change/buyer/detail-list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChangeDetailListOfBuyerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query with paging parameters to retrieve a list of brief change order information for a buyer account.
     *
     * @param request - ChangeDetailListOfBuyerRequest
     *
     * @returns ChangeDetailListOfBuyerResponse
     *
     * @param ChangeDetailListOfBuyerRequest $request
     *
     * @return ChangeDetailListOfBuyerResponse
     */
    public function changeDetailListOfBuyer($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChangeDetailListOfBuyerHeaders([]);

        return $this->changeDetailListOfBuyerWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of change orders by the original order number.
     *
     * @param request - ChangeDetailListOfOrderNumRequest
     * @param headers - ChangeDetailListOfOrderNumHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeDetailListOfOrderNumResponse
     *
     * @param ChangeDetailListOfOrderNumRequest $request
     * @param ChangeDetailListOfOrderNumHeaders $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return ChangeDetailListOfOrderNumResponse
     */
    public function changeDetailListOfOrderNumWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderNum) {
            @$query['order_num'] = $request->orderNum;
        }

        if (null !== $request->pageIndex) {
            @$query['page_index'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['page_size'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeDetailListOfOrderNum',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/change/order-num/detail-list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChangeDetailListOfOrderNumResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of change orders by the original order number.
     *
     * @param request - ChangeDetailListOfOrderNumRequest
     *
     * @returns ChangeDetailListOfOrderNumResponse
     *
     * @param ChangeDetailListOfOrderNumRequest $request
     *
     * @return ChangeDetailListOfOrderNumResponse
     */
    public function changeDetailListOfOrderNum($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChangeDetailListOfOrderNumHeaders([]);

        return $this->changeDetailListOfOrderNumWithOptions($request, $headers, $runtime);
    }

    /**
     * Collects lowest-price flight information.
     *
     * @remarks
     * The data collection for low-cost flight information.
     *
     * @param tmpReq - CollectFlightLowestPriceRequest
     * @param headers - CollectFlightLowestPriceHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CollectFlightLowestPriceResponse
     *
     * @param CollectFlightLowestPriceRequest $tmpReq
     * @param CollectFlightLowestPriceHeaders $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CollectFlightLowestPriceResponse
     */
    public function collectFlightLowestPriceWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CollectFlightLowestPriceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->lowestPriceFlightInfoList) {
            $request->lowestPriceFlightInfoListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->lowestPriceFlightInfoList, 'lowest_price_flight_info_list', 'json');
        }

        $body = [];
        if (null !== $request->lowestPriceFlightInfoListShrink) {
            @$body['lowest_price_flight_info_list'] = $request->lowestPriceFlightInfoListShrink;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CollectFlightLowestPrice',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/data-collect/flight-lowest-price',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CollectFlightLowestPriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Collects lowest-price flight information.
     *
     * @remarks
     * The data collection for low-cost flight information.
     *
     * @param request - CollectFlightLowestPriceRequest
     *
     * @returns CollectFlightLowestPriceResponse
     *
     * @param CollectFlightLowestPriceRequest $request
     *
     * @return CollectFlightLowestPriceResponse
     */
    public function collectFlightLowestPrice($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CollectFlightLowestPriceHeaders([]);

        return $this->collectFlightLowestPriceWithOptions($request, $headers, $runtime);
    }

    /**
     * Find richer quote information for the itinerary, including free baggage allowance, refund and change rules, and baggage through-check rules.
     *
     * @remarks
     * In the input parameters, choose either solution_id or journey_param_list. solution_id must be obtained from the Search API.
     *
     * @param tmpReq - EnrichRequest
     * @param headers - EnrichHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnrichResponse
     *
     * @param EnrichRequest  $tmpReq
     * @param EnrichHeaders  $headers
     * @param RuntimeOptions $runtime
     *
     * @return EnrichResponse
     */
    public function enrichWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new EnrichShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->journeyParamList) {
            $request->journeyParamListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->journeyParamList, 'journey_param_list', 'json');
        }

        $body = [];
        if (null !== $request->adults) {
            @$body['adults'] = $request->adults;
        }

        if (null !== $request->cabinClass) {
            @$body['cabin_class'] = $request->cabinClass;
        }

        if (null !== $request->children) {
            @$body['children'] = $request->children;
        }

        if (null !== $request->infants) {
            @$body['infants'] = $request->infants;
        }

        if (null !== $request->journeyParamListShrink) {
            @$body['journey_param_list'] = $request->journeyParamListShrink;
        }

        if (null !== $request->solutionId) {
            @$body['solution_id'] = $request->solutionId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Enrich',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-enrich',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnrichResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Find richer quote information for the itinerary, including free baggage allowance, refund and change rules, and baggage through-check rules.
     *
     * @remarks
     * In the input parameters, choose either solution_id or journey_param_list. solution_id must be obtained from the Search API.
     *
     * @param request - EnrichRequest
     *
     * @returns EnrichResponse
     *
     * @param EnrichRequest $request
     *
     * @return EnrichResponse
     */
    public function enrich($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new EnrichHeaders([]);

        return $this->enrichWithOptions($request, $headers, $runtime);
    }

    /**
     * Uploads a file as an attachment image. The file size is limited to 300 KB or less.
     *
     * @param request - FileUploadRequest
     * @param headers - FileUploadHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FileUploadResponse
     *
     * @param FileUploadRequest $request
     * @param FileUploadHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return FileUploadResponse
     */
    public function fileUploadWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->fileContent) {
            @$body['file_content'] = $request->fileContent;
        }

        if (null !== $request->orderNum) {
            @$body['order_num'] = $request->orderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'FileUpload',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/attachment/action-upload',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FileUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a file as an attachment image. The file size is limited to 300 KB or less.
     *
     * @param request - FileUploadRequest
     *
     * @returns FileUploadResponse
     *
     * @param FileUploadRequest $request
     *
     * @return FileUploadResponse
     */
    public function fileUpload($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FileUploadHeaders([]);

        return $this->fileUploadWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries flight change information by order number.
     *
     * @param request - FlightChangeOfOrderRequest
     * @param headers - FlightChangeOfOrderHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FlightChangeOfOrderResponse
     *
     * @param FlightChangeOfOrderRequest $request
     * @param FlightChangeOfOrderHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return FlightChangeOfOrderResponse
     */
    public function flightChangeOfOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderNum) {
            @$query['order_num'] = $request->orderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FlightChangeOfOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/flightchange/of-order',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FlightChangeOfOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries flight change information by order number.
     *
     * @param request - FlightChangeOfOrderRequest
     *
     * @returns FlightChangeOfOrderResponse
     *
     * @param FlightChangeOfOrderRequest $request
     *
     * @return FlightChangeOfOrderResponse
     */
    public function flightChangeOfOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FlightChangeOfOrderHeaders([]);

        return $this->flightChangeOfOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Obtains a token for API calls. The token is valid for 2 hours.
     *
     * @param request - GetTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTokenResponse
     *
     * @param GetTokenRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetTokenResponse
     */
    public function getTokenWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['app_key'] = $request->appKey;
        }

        if (null !== $request->appSecret) {
            @$query['app_secret'] = $request->appSecret;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetToken',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/token',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains a token for API calls. The token is valid for 2 hours.
     *
     * @param request - GetTokenRequest
     *
     * @returns GetTokenResponse
     *
     * @param GetTokenRequest $request
     *
     * @return GetTokenResponse
     */
    public function getToken($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTokenWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries luggage through-check information for an itinerary.
     *
     * @remarks
     * Queries baggage through-check information for an itinerary. The operation takes itinerary details as input and returns whether the itinerary supports baggage through-check. Baggage through-check applies to transit and stopover scenarios.
     *
     * @param tmpReq - LuggageDirectRequest
     * @param headers - LuggageDirectHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LuggageDirectResponse
     *
     * @param LuggageDirectRequest $tmpReq
     * @param LuggageDirectHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return LuggageDirectResponse
     */
    public function luggageDirectWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new LuggageDirectShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->flightSegmentParamList) {
            $request->flightSegmentParamListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->flightSegmentParamList, 'flight_segment_param_list', 'json');
        }

        $query = [];
        if (null !== $request->flightSegmentParamListShrink) {
            @$query['flight_segment_param_list'] = $request->flightSegmentParamListShrink;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'LuggageDirect',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/flight-data/luggage-direct',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return LuggageDirectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries luggage through-check information for an itinerary.
     *
     * @remarks
     * Queries baggage through-check information for an itinerary. The operation takes itinerary details as input and returns whether the itinerary supports baggage through-check. Baggage through-check applies to transit and stopover scenarios.
     *
     * @param request - LuggageDirectRequest
     *
     * @returns LuggageDirectResponse
     *
     * @param LuggageDirectRequest $request
     *
     * @return LuggageDirectResponse
     */
    public function luggageDirect($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new LuggageDirectHeaders([]);

        return $this->luggageDirectWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries order details.
     *
     * @param request - OrderDetailRequest
     * @param headers - OrderDetailHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OrderDetailResponse
     *
     * @param OrderDetailRequest $request
     * @param OrderDetailHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return OrderDetailResponse
     */
    public function orderDetailWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderNum) {
            @$query['order_num'] = $request->orderNum;
        }

        if (null !== $request->outOrderNum) {
            @$query['out_order_num'] = $request->outOrderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OrderDetail',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/order-detail',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OrderDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries order details.
     *
     * @param request - OrderDetailRequest
     *
     * @returns OrderDetailResponse
     *
     * @param OrderDetailRequest $request
     *
     * @return OrderDetailResponse
     */
    public function orderDetail($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new OrderDetailHeaders([]);

        return $this->orderDetailWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the order list.
     *
     * @param request - OrderListRequest
     * @param headers - OrderListHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OrderListResponse
     *
     * @param OrderListRequest $request
     * @param OrderListHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return OrderListResponse
     */
    public function orderListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bookTimeEnd) {
            @$query['book_time_end'] = $request->bookTimeEnd;
        }

        if (null !== $request->bookTimeStart) {
            @$query['book_time_start'] = $request->bookTimeStart;
        }

        if (null !== $request->pageIndex) {
            @$query['page_index'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['page_size'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OrderList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/order-list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OrderListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the order list.
     *
     * @param request - OrderListRequest
     *
     * @returns OrderListResponse
     *
     * @param OrderListRequest $request
     *
     * @return OrderListResponse
     */
    public function orderList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new OrderListHeaders([]);

        return $this->orderListWithOptions($request, $headers, $runtime);
    }

    /**
     * Verifies seat availability and pricing. If the price has changed, the developer can proceed with Book at the updated price. If the price has not changed, the order is placed at the original price.
     *
     * @param request - PricingRequest
     * @param headers - PricingHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PricingResponse
     *
     * @param PricingRequest $request
     * @param PricingHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return PricingResponse
     */
    public function pricingWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->solutionId) {
            @$body['solution_id'] = $request->solutionId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Pricing',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-pricing',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PricingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies seat availability and pricing. If the price has changed, the developer can proceed with Book at the updated price. If the price has not changed, the order is placed at the original price.
     *
     * @param request - PricingRequest
     *
     * @returns PricingResponse
     *
     * @param PricingRequest $request
     *
     * @return PricingResponse
     */
    public function pricing($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PricingHeaders([]);

        return $this->pricingWithOptions($request, $headers, $runtime);
    }

    /**
     * Submits a refund application for an air ticket.
     *
     * @param tmpReq - RefundApplyRequest
     * @param headers - RefundApplyHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefundApplyResponse
     *
     * @param RefundApplyRequest $tmpReq
     * @param RefundApplyHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return RefundApplyResponse
     */
    public function refundApplyWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new RefundApplyShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->refundJourneys) {
            $request->refundJourneysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->refundJourneys, 'refund_journeys', 'json');
        }

        if (null !== $tmpReq->refundPassengerList) {
            $request->refundPassengerListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->refundPassengerList, 'refund_passenger_list', 'json');
        }

        if (null !== $tmpReq->refundType) {
            $request->refundTypeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->refundType, 'refund_type', 'json');
        }

        $body = [];
        if (null !== $request->orderNum) {
            @$body['order_num'] = $request->orderNum;
        }

        if (null !== $request->refundJourneysShrink) {
            @$body['refund_journeys'] = $request->refundJourneysShrink;
        }

        if (null !== $request->refundPassengerListShrink) {
            @$body['refund_passenger_list'] = $request->refundPassengerListShrink;
        }

        if (null !== $request->refundTypeShrink) {
            @$body['refund_type'] = $request->refundTypeShrink;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RefundApply',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/refund/action-apply',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefundApplyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a refund application for an air ticket.
     *
     * @param request - RefundApplyRequest
     *
     * @returns RefundApplyResponse
     *
     * @param RefundApplyRequest $request
     *
     * @return RefundApplyResponse
     */
    public function refundApply($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RefundApplyHeaders([]);

        return $this->refundApplyWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a refund order.
     *
     * @param request - RefundDetailRequest
     * @param headers - RefundDetailHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefundDetailResponse
     *
     * @param RefundDetailRequest $request
     * @param RefundDetailHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return RefundDetailResponse
     */
    public function refundDetailWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->refundOrderNum) {
            @$query['refund_order_num'] = $request->refundOrderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefundDetail',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/refund/detail',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RefundDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a refund order.
     *
     * @param request - RefundDetailRequest
     *
     * @returns RefundDetailResponse
     *
     * @param RefundDetailRequest $request
     *
     * @return RefundDetailResponse
     */
    public function refundDetail($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RefundDetailHeaders([]);

        return $this->refundDetailWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of refund orders.
     *
     * @param request - RefundDetailListRequest
     * @param headers - RefundDetailListHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefundDetailListResponse
     *
     * @param RefundDetailListRequest $request
     * @param RefundDetailListHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return RefundDetailListResponse
     */
    public function refundDetailListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->orderNum) {
            @$query['order_num'] = $request->orderNum;
        }

        if (null !== $request->pageIndex) {
            @$query['page_index'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['page_size'] = $request->pageSize;
        }

        if (null !== $request->refundCreateBeginTime) {
            @$query['refund_create_begin_time'] = $request->refundCreateBeginTime;
        }

        if (null !== $request->refundCreateEndTime) {
            @$query['refund_create_end_time'] = $request->refundCreateEndTime;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefundDetailList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/refund/detail-list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RefundDetailListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of refund orders.
     *
     * @param request - RefundDetailListRequest
     *
     * @returns RefundDetailListResponse
     *
     * @param RefundDetailListRequest $request
     *
     * @return RefundDetailListResponse
     */
    public function refundDetailList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RefundDetailListHeaders([]);

        return $this->refundDetailListWithOptions($request, $headers, $runtime);
    }

    /**
     * Searches for flight quotes and returns the lowest price across multiple flights. Note that the response of this operation does not include refund and change rules, free baggage allowance, or baggage through-check rules.
     *
     * @param tmpReq - SearchRequest
     * @param headers - SearchHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchResponse
     *
     * @param SearchRequest  $tmpReq
     * @param SearchHeaders  $headers
     * @param RuntimeOptions $runtime
     *
     * @return SearchResponse
     */
    public function searchWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new SearchShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->airLegs) {
            $request->airLegsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->airLegs, 'air_legs', 'json');
        }

        if (null !== $tmpReq->searchControlOptions) {
            $request->searchControlOptionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->searchControlOptions, 'search_control_options', 'json');
        }

        $body = [];
        if (null !== $request->adults) {
            @$body['adults'] = $request->adults;
        }

        if (null !== $request->airLegsShrink) {
            @$body['air_legs'] = $request->airLegsShrink;
        }

        if (null !== $request->cabinClass) {
            @$body['cabin_class'] = $request->cabinClass;
        }

        if (null !== $request->children) {
            @$body['children'] = $request->children;
        }

        if (null !== $request->infants) {
            @$body['infants'] = $request->infants;
        }

        if (null !== $request->searchControlOptionsShrink) {
            @$body['search_control_options'] = $request->searchControlOptionsShrink;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Search',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-search',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches for flight quotes and returns the lowest price across multiple flights. Note that the response of this operation does not include refund and change rules, free baggage allowance, or baggage through-check rules.
     *
     * @param request - SearchRequest
     *
     * @returns SearchResponse
     *
     * @param SearchRequest $request
     *
     * @return SearchResponse
     */
    public function search($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new SearchHeaders([]);

        return $this->searchWithOptions($request, $headers, $runtime);
    }

    /**
     * Search and quote prices, currently providing the lowest price across multiple flights. Note that this API response includes refund/change rules, free baggage allowance, and baggage through-check rules.
     *
     * @param tmpReq - StandardSearchRequest
     * @param headers - StandardSearchHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StandardSearchResponse
     *
     * @param StandardSearchRequest $tmpReq
     * @param StandardSearchHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return StandardSearchResponse
     */
    public function standardSearchWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new StandardSearchShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->airLegs) {
            $request->airLegsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->airLegs, 'air_legs', 'json');
        }

        if (null !== $tmpReq->searchControlOptions) {
            $request->searchControlOptionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->searchControlOptions, 'search_control_options', 'json');
        }

        $body = [];
        if (null !== $request->adults) {
            @$body['adults'] = $request->adults;
        }

        if (null !== $request->airLegsShrink) {
            @$body['air_legs'] = $request->airLegsShrink;
        }

        if (null !== $request->cabinClass) {
            @$body['cabin_class'] = $request->cabinClass;
        }

        if (null !== $request->children) {
            @$body['children'] = $request->children;
        }

        if (null !== $request->infants) {
            @$body['infants'] = $request->infants;
        }

        if (null !== $request->searchControlOptionsShrink) {
            @$body['search_control_options'] = $request->searchControlOptionsShrink;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StandardSearch',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-standardsearch',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StandardSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Search and quote prices, currently providing the lowest price across multiple flights. Note that this API response includes refund/change rules, free baggage allowance, and baggage through-check rules.
     *
     * @param request - StandardSearchRequest
     *
     * @returns StandardSearchResponse
     *
     * @param StandardSearchRequest $request
     *
     * @return StandardSearchResponse
     */
    public function standardSearch($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StandardSearchHeaders([]);

        return $this->standardSearchWithOptions($request, $headers, $runtime);
    }

    /**
     * Requests a refund.
     *
     * @param request - TicketApplyRefundRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketApplyRefundResponse
     *
     * @param TicketApplyRefundRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TicketApplyRefundResponse
     */
    public function ticketApplyRefundWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        if (null !== $request->refundReason) {
            @$body['RefundReason'] = $request->refundReason;
        }

        if (null !== $request->refundRemark) {
            @$body['RefundRemark'] = $request->refundRemark;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketApplyRefund',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketApplyRefund',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketApplyRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Requests a refund.
     *
     * @param request - TicketApplyRefundRequest
     *
     * @returns TicketApplyRefundResponse
     *
     * @param TicketApplyRefundRequest $request
     *
     * @return TicketApplyRefundResponse
     */
    public function ticketApplyRefund($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketApplyRefundWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels an order.
     *
     * @param request - TicketCancelOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketCancelOrderResponse
     *
     * @param TicketCancelOrderRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TicketCancelOrderResponse
     */
    public function ticketCancelOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketCancelOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketCancelOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketCancelOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels an order.
     *
     * @param request - TicketCancelOrderRequest
     *
     * @returns TicketCancelOrderResponse
     *
     * @param TicketCancelOrderRequest $request
     *
     * @return TicketCancelOrderResponse
     */
    public function ticketCancelOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketCancelOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Checks refund eligibility.
     *
     * @param request - TicketCheckRefundRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketCheckRefundResponse
     *
     * @param TicketCheckRefundRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TicketCheckRefundResponse
     */
    public function ticketCheckRefundWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        if (null !== $request->refundReason) {
            @$body['RefundReason'] = $request->refundReason;
        }

        if (null !== $request->refundRemark) {
            @$body['RefundRemark'] = $request->refundRemark;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketCheckRefund',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketCheckRefund',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketCheckRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks refund eligibility.
     *
     * @param request - TicketCheckRefundRequest
     *
     * @returns TicketCheckRefundResponse
     *
     * @param TicketCheckRefundRequest $request
     *
     * @return TicketCheckRefundResponse
     */
    public function ticketCheckRefund($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketCheckRefundWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an order.
     *
     * @param tmpReq - TicketCreateOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketCreateOrderResponse
     *
     * @param TicketCreateOrderRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TicketCreateOrderResponse
     */
    public function ticketCreateOrderWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TicketCreateOrderShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'Contact', 'json');
        }

        if (null !== $tmpReq->orderProduct) {
            $request->orderProductShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderProduct, 'OrderProduct', 'json');
        }

        if (null !== $tmpReq->totalDistributionPrice) {
            $request->totalDistributionPriceShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->totalDistributionPrice, 'TotalDistributionPrice', 'json');
        }

        if (null !== $tmpReq->travelers) {
            $request->travelersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->travelers, 'Travelers', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->contactShrink) {
            @$body['Contact'] = $request->contactShrink;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        if (null !== $request->orderProductShrink) {
            @$body['OrderProduct'] = $request->orderProductShrink;
        }

        if (null !== $request->quantity) {
            @$body['Quantity'] = $request->quantity;
        }

        if (null !== $request->totalDistributionPriceShrink) {
            @$body['TotalDistributionPrice'] = $request->totalDistributionPriceShrink;
        }

        if (null !== $request->travelersShrink) {
            @$body['Travelers'] = $request->travelersShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketCreateOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketCreateOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketCreateOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an order.
     *
     * @param request - TicketCreateOrderRequest
     *
     * @returns TicketCreateOrderResponse
     *
     * @param TicketCreateOrderRequest $request
     *
     * @return TicketCreateOrderResponse
     */
    public function ticketCreateOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketCreateOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query of ticket products.
     *
     * @param request - TicketPageQueryProductRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketPageQueryProductResponse
     *
     * @param TicketPageQueryProductRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return TicketPageQueryProductResponse
     */
    public function ticketPageQueryProductWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->scenicId) {
            @$body['ScenicId'] = $request->scenicId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketPageQueryProduct',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketPageQueryProduct',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketPageQueryProductResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query of ticket products.
     *
     * @param request - TicketPageQueryProductRequest
     *
     * @returns TicketPageQueryProductResponse
     *
     * @param TicketPageQueryProductRequest $request
     *
     * @return TicketPageQueryProductResponse
     */
    public function ticketPageQueryProduct($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketPageQueryProductWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries scenic spots with paging.
     *
     * @param request - TicketPageQueryScenicRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketPageQueryScenicResponse
     *
     * @param TicketPageQueryScenicRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return TicketPageQueryScenicResponse
     */
    public function ticketPageQueryScenicWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketPageQueryScenic',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketPageQueryScenic',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketPageQueryScenicResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries scenic spots with paging.
     *
     * @param request - TicketPageQueryScenicRequest
     *
     * @returns TicketPageQueryScenicResponse
     *
     * @param TicketPageQueryScenicRequest $request
     *
     * @return TicketPageQueryScenicResponse
     */
    public function ticketPageQueryScenic($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketPageQueryScenicWithOptions($request, $headers, $runtime);
    }

    /**
     * Pays an order.
     *
     * @param request - TicketPayOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketPayOrderResponse
     *
     * @param TicketPayOrderRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return TicketPayOrderResponse
     */
    public function ticketPayOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketPayOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketPayOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketPayOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pays an order.
     *
     * @param request - TicketPayOrderRequest
     *
     * @returns TicketPayOrderResponse
     *
     * @param TicketPayOrderRequest $request
     *
     * @return TicketPayOrderResponse
     */
    public function ticketPayOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketPayOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries an order.
     *
     * @param request - TicketQueryOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketQueryOrderResponse
     *
     * @param TicketQueryOrderRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return TicketQueryOrderResponse
     */
    public function ticketQueryOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketQueryOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketQueryOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketQueryOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an order.
     *
     * @param request - TicketQueryOrderRequest
     *
     * @returns TicketQueryOrderResponse
     *
     * @param TicketQueryOrderRequest $request
     *
     * @return TicketQueryOrderResponse
     */
    public function ticketQueryOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketQueryOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the ticket pricing inventory.
     *
     * @param request - TicketQueryPriceStockRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketQueryPriceStockResponse
     *
     * @param TicketQueryPriceStockRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return TicketQueryPriceStockResponse
     */
    public function ticketQueryPriceStockWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->endDate) {
            @$body['EndDate'] = $request->endDate;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        if (null !== $request->startDate) {
            @$body['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketQueryPriceStock',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketQueryPriceStock',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketQueryPriceStockResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the ticket pricing inventory.
     *
     * @param request - TicketQueryPriceStockRequest
     *
     * @returns TicketQueryPriceStockResponse
     *
     * @param TicketQueryPriceStockRequest $request
     *
     * @return TicketQueryPriceStockResponse
     */
    public function ticketQueryPriceStock($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketQueryPriceStockWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries ticket products.
     *
     * @param request - TicketQueryProductRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketQueryProductResponse
     *
     * @param TicketQueryProductRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return TicketQueryProductResponse
     */
    public function ticketQueryProductWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->productId) {
            @$body['ProductId'] = $request->productId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketQueryProduct',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketQueryProduct',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketQueryProductResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries ticket products.
     *
     * @param request - TicketQueryProductRequest
     *
     * @returns TicketQueryProductResponse
     *
     * @param TicketQueryProductRequest $request
     *
     * @return TicketQueryProductResponse
     */
    public function ticketQueryProduct($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketQueryProductWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries refund orders.
     *
     * @param request - TicketQueryRefundOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketQueryRefundOrderResponse
     *
     * @param TicketQueryRefundOrderRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return TicketQueryRefundOrderResponse
     */
    public function ticketQueryRefundOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->distributorOrderId) {
            @$body['DistributorOrderId'] = $request->distributorOrderId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketQueryRefundOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketQueryRefundOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketQueryRefundOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries refund orders.
     *
     * @param request - TicketQueryRefundOrderRequest
     *
     * @returns TicketQueryRefundOrderResponse
     *
     * @param TicketQueryRefundOrderRequest $request
     *
     * @return TicketQueryRefundOrderResponse
     */
    public function ticketQueryRefundOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketQueryRefundOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries scenic spots.
     *
     * @param request - TicketQueryScenicRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketQueryScenicResponse
     *
     * @param TicketQueryScenicRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TicketQueryScenicResponse
     */
    public function ticketQueryScenicWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->scenicId) {
            @$body['ScenicId'] = $request->scenicId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketQueryScenic',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketQueryScenic',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketQueryScenicResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries scenic spots.
     *
     * @param request - TicketQueryScenicRequest
     *
     * @returns TicketQueryScenicResponse
     *
     * @param TicketQueryScenicRequest $request
     *
     * @return TicketQueryScenicResponse
     */
    public function ticketQueryScenic($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketQueryScenicWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the shelves.
     *
     * @param request - TicketQueryShelfRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketQueryShelfResponse
     *
     * @param TicketQueryShelfRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return TicketQueryShelfResponse
     */
    public function ticketQueryShelfWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->scenicId) {
            @$body['ScenicId'] = $request->scenicId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketQueryShelf',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/TicketQueryShelf',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketQueryShelfResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the shelves.
     *
     * @param request - TicketQueryShelfRequest
     *
     * @returns TicketQueryShelfResponse
     *
     * @param TicketQueryShelfRequest $request
     *
     * @return TicketQueryShelfResponse
     */
    public function ticketQueryShelf($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ticketQueryShelfWithOptions($request, $headers, $runtime);
    }

    /**
     * Processes payment and issues tickets.
     *
     * @param request - TicketingRequest
     * @param headers - TicketingHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketingResponse
     *
     * @param TicketingRequest $request
     * @param TicketingHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return TicketingResponse
     */
    public function ticketingWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->orderNum) {
            @$body['order_num'] = $request->orderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Ticketing',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-ticketing',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Processes payment and issues tickets.
     *
     * @param request - TicketingRequest
     *
     * @returns TicketingResponse
     *
     * @param TicketingRequest $request
     *
     * @return TicketingResponse
     */
    public function ticketing($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new TicketingHeaders([]);

        return $this->ticketingWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a pre-ticketing check. This operation is optional.
     *
     * @remarks
     * Performs a pre-ticketing check. This operation is optional.
     *
     * @param request - TicketingCheckRequest
     * @param headers - TicketingCheckHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TicketingCheckResponse
     *
     * @param TicketingCheckRequest $request
     * @param TicketingCheckHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return TicketingCheckResponse
     */
    public function ticketingCheckWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->orderNum) {
            @$body['order_num'] = $request->orderNum;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TicketingCheck',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/trade/action-ticketing-check',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TicketingCheckResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a pre-ticketing check. This operation is optional.
     *
     * @remarks
     * Performs a pre-ticketing check. This operation is optional.
     *
     * @param request - TicketingCheckRequest
     *
     * @returns TicketingCheckResponse
     *
     * @param TicketingCheckRequest $request
     *
     * @return TicketingCheckResponse
     */
    public function ticketingCheck($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new TicketingCheckHeaders([]);

        return $this->ticketingCheckWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries transit visa requirements for a flight itinerary. You provide flight information, and the API returns whether a transit visa is required for the itinerary. Only transfer or stopover segments are valid input parameters (transfers or stopovers passing through a third country). The supported passenger type defaults to Chinese mainland travelers.
     *
     * @remarks
     * Queries transit visa requirements for a flight itinerary. You provide flight information, and the API returns whether a transit visa is required for the itinerary. Only transfer or stopover segments are valid input parameters (transfers or stopovers passing through a third country). The supported passenger type defaults to Chinese mainland travelers.
     *
     * @param tmpReq - TransitVisaRequest
     * @param headers - TransitVisaHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TransitVisaResponse
     *
     * @param TransitVisaRequest $tmpReq
     * @param TransitVisaHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return TransitVisaResponse
     */
    public function transitVisaWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TransitVisaShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->flightSegmentParamList) {
            $request->flightSegmentParamListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->flightSegmentParamList, 'flight_segment_param_list', 'json');
        }

        $query = [];
        if (null !== $request->flightSegmentParamListShrink) {
            @$query['flight_segment_param_list'] = $request->flightSegmentParamListShrink;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xAcsAirticketAccessToken) {
            @$realHeaders['x-acs-airticket-access-token'] = '' . $headers->xAcsAirticketAccessToken;
        }

        if (null !== $headers->xAcsAirticketLanguage) {
            @$realHeaders['x-acs-airticket-language'] = '' . $headers->xAcsAirticketLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TransitVisa',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/airticket/v1/flight-data/transit-visa',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TransitVisaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries transit visa requirements for a flight itinerary. You provide flight information, and the API returns whether a transit visa is required for the itinerary. Only transfer or stopover segments are valid input parameters (transfers or stopovers passing through a third country). The supported passenger type defaults to Chinese mainland travelers.
     *
     * @remarks
     * Queries transit visa requirements for a flight itinerary. You provide flight information, and the API returns whether a transit visa is required for the itinerary. Only transfer or stopover segments are valid input parameters (transfers or stopovers passing through a third country). The supported passenger type defaults to Chinese mainland travelers.
     *
     * @param request - TransitVisaRequest
     *
     * @returns TransitVisaResponse
     *
     * @param TransitVisaRequest $request
     *
     * @return TransitVisaResponse
     */
    public function transitVisa($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new TransitVisaHeaders([]);

        return $this->transitVisaWithOptions($request, $headers, $runtime);
    }

    /**
     * Applies for a refund.
     *
     * @param request - ApplyRefundRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyRefundResponse
     *
     * @param ApplyRefundRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ApplyRefundResponse
     */
    public function applyRefundWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->refundReason) {
            @$body['RefundReason'] = $request->refundReason;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'applyRefund',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/applyRefund',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for a refund.
     *
     * @param request - ApplyRefundRequest
     *
     * @returns ApplyRefundResponse
     *
     * @param ApplyRefundRequest $request
     *
     * @return ApplyRefundResponse
     */
    public function applyRefund($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->applyRefundWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of hotels in batches.
     *
     * @param tmpReq - BatchGetHotelDetailRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchGetHotelDetailResponse
     *
     * @param BatchGetHotelDetailRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return BatchGetHotelDetailResponse
     */
    public function batchGetHotelDetailWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchGetHotelDetailShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->standardHotelIds) {
            $request->standardHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->standardHotelIds, 'StandardHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->language) {
            @$body['Language'] = $request->language;
        }

        if (null !== $request->standardHotelIdsShrink) {
            @$body['StandardHotelIds'] = $request->standardHotelIdsShrink;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'batchGetHotelDetail',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/batchGetHotelDetail',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchGetHotelDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of hotels in batches.
     *
     * @param request - BatchGetHotelDetailRequest
     *
     * @returns BatchGetHotelDetailResponse
     *
     * @param BatchGetHotelDetailRequest $request
     *
     * @return BatchGetHotelDetailResponse
     */
    public function batchGetHotelDetail($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->batchGetHotelDetailWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels or refunds an order.
     *
     * @param request - CancelOrRefundRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelOrRefundResponse
     *
     * @param CancelOrRefundRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CancelOrRefundResponse
     */
    public function cancelOrRefundWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'cancelOrRefund',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/cancelOrRefund',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelOrRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels or refunds an order.
     *
     * @param request - CancelOrRefundRequest
     *
     * @returns CancelOrRefundResponse
     *
     * @param CancelOrRefundRequest $request
     *
     * @return CancelOrRefundResponse
     */
    public function cancelOrRefund($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelOrRefundWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels an order.
     *
     * @param request - CancelOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelOrderResponse
     *
     * @param CancelOrderRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CancelOrderResponse
     */
    public function cancelOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'cancelOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/cancelOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels an order.
     *
     * @param request - CancelOrderRequest
     *
     * @returns CancelOrderResponse
     *
     * @param CancelOrderRequest $request
     *
     * @return CancelOrderResponse
     */
    public function cancelOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an order and processes payment.
     *
     * @param tmpReq - CreateAndPayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAndPayResponse
     *
     * @param CreateAndPayRequest $tmpReq
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateAndPayResponse
     */
    public function createAndPayWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAndPayShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'Contact', 'json');
        }

        if (null !== $tmpReq->guests) {
            $request->guestsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->guests, 'Guests', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->contactShrink) {
            @$body['Contact'] = $request->contactShrink;
        }

        if (null !== $request->externalOrderNo) {
            @$body['ExternalOrderNo'] = $request->externalOrderNo;
        }

        if (null !== $request->guestsShrink) {
            @$body['Guests'] = $request->guestsShrink;
        }

        if (null !== $request->itemOfferId) {
            @$body['ItemOfferId'] = $request->itemOfferId;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'createAndPay',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/createAndPay',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAndPayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an order and processes payment.
     *
     * @param request - CreateAndPayRequest
     *
     * @returns CreateAndPayResponse
     *
     * @param CreateAndPayRequest $request
     *
     * @return CreateAndPayResponse
     */
    public function createAndPay($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAndPayWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an order.
     *
     * @param tmpReq - CreateOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOrderResponse
     *
     * @param CreateOrderRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateOrderResponse
     */
    public function createOrderWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateOrderShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'Contact', 'json');
        }

        if (null !== $tmpReq->guests) {
            $request->guestsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->guests, 'Guests', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->contactShrink) {
            @$body['Contact'] = $request->contactShrink;
        }

        if (null !== $request->externalOrderNo) {
            @$body['ExternalOrderNo'] = $request->externalOrderNo;
        }

        if (null !== $request->guestsShrink) {
            @$body['Guests'] = $request->guestsShrink;
        }

        if (null !== $request->itemOfferId) {
            @$body['ItemOfferId'] = $request->itemOfferId;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'createOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/createOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an order.
     *
     * @param request - CreateOrderRequest
     *
     * @returns CreateOrderResponse
     *
     * @param CreateOrderRequest $request
     *
     * @return CreateOrderResponse
     */
    public function createOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Applies for a refund.
     *
     * @param request - GlobalHotelApplyRefundRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelApplyRefundResponse
     *
     * @param GlobalHotelApplyRefundRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GlobalHotelApplyRefundResponse
     */
    public function globalHotelApplyRefundWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->refundReason) {
            @$body['RefundReason'] = $request->refundReason;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelApplyRefund',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelApplyRefund',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelApplyRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for a refund.
     *
     * @param request - GlobalHotelApplyRefundRequest
     *
     * @returns GlobalHotelApplyRefundResponse
     *
     * @param GlobalHotelApplyRefundRequest $request
     *
     * @return GlobalHotelApplyRefundResponse
     */
    public function globalHotelApplyRefund($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelApplyRefundWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries hotel details in batches.
     *
     * @param tmpReq - GlobalHotelBatchGetHotelDetailRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelBatchGetHotelDetailResponse
     *
     * @param GlobalHotelBatchGetHotelDetailRequest $tmpReq
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GlobalHotelBatchGetHotelDetailResponse
     */
    public function globalHotelBatchGetHotelDetailWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GlobalHotelBatchGetHotelDetailShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->standardHotelIds) {
            $request->standardHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->standardHotelIds, 'StandardHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->language) {
            @$body['Language'] = $request->language;
        }

        if (null !== $request->standardHotelIdsShrink) {
            @$body['StandardHotelIds'] = $request->standardHotelIdsShrink;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelBatchGetHotelDetail',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelBatchGetHotelDetail',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelBatchGetHotelDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries hotel details in batches.
     *
     * @param request - GlobalHotelBatchGetHotelDetailRequest
     *
     * @returns GlobalHotelBatchGetHotelDetailResponse
     *
     * @param GlobalHotelBatchGetHotelDetailRequest $request
     *
     * @return GlobalHotelBatchGetHotelDetailResponse
     */
    public function globalHotelBatchGetHotelDetail($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelBatchGetHotelDetailWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels or refunds an order.
     *
     * @param request - GlobalHotelCancelOrRefundRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelCancelOrRefundResponse
     *
     * @param GlobalHotelCancelOrRefundRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GlobalHotelCancelOrRefundResponse
     */
    public function globalHotelCancelOrRefundWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelCancelOrRefund',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelCancelOrRefund',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelCancelOrRefundResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels or refunds an order.
     *
     * @param request - GlobalHotelCancelOrRefundRequest
     *
     * @returns GlobalHotelCancelOrRefundResponse
     *
     * @param GlobalHotelCancelOrRefundRequest $request
     *
     * @return GlobalHotelCancelOrRefundResponse
     */
    public function globalHotelCancelOrRefund($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelCancelOrRefundWithOptions($request, $headers, $runtime);
    }

    /**
     * Cancels an order.
     *
     * @param request - GlobalHotelCancelOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelCancelOrderResponse
     *
     * @param GlobalHotelCancelOrderRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GlobalHotelCancelOrderResponse
     */
    public function globalHotelCancelOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelCancelOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelCancelOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelCancelOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels an order.
     *
     * @param request - GlobalHotelCancelOrderRequest
     *
     * @returns GlobalHotelCancelOrderResponse
     *
     * @param GlobalHotelCancelOrderRequest $request
     *
     * @return GlobalHotelCancelOrderResponse
     */
    public function globalHotelCancelOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelCancelOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an order and processes the payment.
     *
     * @param tmpReq - GlobalHotelCreateAndPayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelCreateAndPayResponse
     *
     * @param GlobalHotelCreateAndPayRequest $tmpReq
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GlobalHotelCreateAndPayResponse
     */
    public function globalHotelCreateAndPayWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GlobalHotelCreateAndPayShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'Contact', 'json');
        }

        if (null !== $tmpReq->guests) {
            $request->guestsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->guests, 'Guests', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->contactShrink) {
            @$body['Contact'] = $request->contactShrink;
        }

        if (null !== $request->externalOrderNo) {
            @$body['ExternalOrderNo'] = $request->externalOrderNo;
        }

        if (null !== $request->guestsShrink) {
            @$body['Guests'] = $request->guestsShrink;
        }

        if (null !== $request->itemOfferId) {
            @$body['ItemOfferId'] = $request->itemOfferId;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelCreateAndPay',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelCreateAndPay',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelCreateAndPayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an order and processes the payment.
     *
     * @param request - GlobalHotelCreateAndPayRequest
     *
     * @returns GlobalHotelCreateAndPayResponse
     *
     * @param GlobalHotelCreateAndPayRequest $request
     *
     * @return GlobalHotelCreateAndPayResponse
     */
    public function globalHotelCreateAndPay($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelCreateAndPayWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an order.
     *
     * @param tmpReq - GlobalHotelCreateOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelCreateOrderResponse
     *
     * @param GlobalHotelCreateOrderRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GlobalHotelCreateOrderResponse
     */
    public function globalHotelCreateOrderWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GlobalHotelCreateOrderShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'Contact', 'json');
        }

        if (null !== $tmpReq->guests) {
            $request->guestsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->guests, 'Guests', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->contactShrink) {
            @$body['Contact'] = $request->contactShrink;
        }

        if (null !== $request->externalOrderNo) {
            @$body['ExternalOrderNo'] = $request->externalOrderNo;
        }

        if (null !== $request->guestsShrink) {
            @$body['Guests'] = $request->guestsShrink;
        }

        if (null !== $request->itemOfferId) {
            @$body['ItemOfferId'] = $request->itemOfferId;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelCreateOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelCreateOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelCreateOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an order.
     *
     * @param request - GlobalHotelCreateOrderRequest
     *
     * @returns GlobalHotelCreateOrderResponse
     *
     * @param GlobalHotelCreateOrderRequest $request
     *
     * @return GlobalHotelCreateOrderResponse
     */
    public function globalHotelCreateOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelCreateOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Processes a distribution payment.
     *
     * @param request - GlobalHotelPayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelPayResponse
     *
     * @param GlobalHotelPayRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GlobalHotelPayResponse
     */
    public function globalHotelPayWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelPay',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelPay',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelPayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Processes a distribution payment.
     *
     * @param request - GlobalHotelPayRequest
     *
     * @returns GlobalHotelPayResponse
     *
     * @param GlobalHotelPayRequest $request
     *
     * @return GlobalHotelPayResponse
     */
    public function globalHotelPay($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelPayWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the availability of hotel rate plans.
     *
     * @param tmpReq - GlobalHotelQueryAvailabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelQueryAvailabilityResponse
     *
     * @param GlobalHotelQueryAvailabilityRequest $tmpReq
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return GlobalHotelQueryAvailabilityResponse
     */
    public function globalHotelQueryAvailabilityWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GlobalHotelQueryAvailabilityShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'ChildrenAges', 'json');
        }

        if (null !== $tmpReq->standardHotelIds) {
            $request->standardHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->standardHotelIds, 'StandardHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->adultCount) {
            @$body['AdultCount'] = $request->adultCount;
        }

        if (null !== $request->checkInDate) {
            @$body['CheckInDate'] = $request->checkInDate;
        }

        if (null !== $request->checkOutDate) {
            @$body['CheckOutDate'] = $request->checkOutDate;
        }

        if (null !== $request->childCount) {
            @$body['ChildCount'] = $request->childCount;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['ChildrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->standardHotelIdsShrink) {
            @$body['StandardHotelIds'] = $request->standardHotelIdsShrink;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelQueryAvailability',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelQueryAvailability',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelQueryAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the availability of hotel rate plans.
     *
     * @param request - GlobalHotelQueryAvailabilityRequest
     *
     * @returns GlobalHotelQueryAvailabilityResponse
     *
     * @param GlobalHotelQueryAvailabilityRequest $request
     *
     * @return GlobalHotelQueryAvailabilityResponse
     */
    public function globalHotelQueryAvailability($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelQueryAvailabilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries calendar-based rate availability for hotels in batch.
     *
     * @param tmpReq - GlobalHotelQueryCalendarAvailabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelQueryCalendarAvailabilityResponse
     *
     * @param GlobalHotelQueryCalendarAvailabilityRequest $tmpReq
     * @param string[]                                    $headers
     * @param RuntimeOptions                              $runtime
     *
     * @return GlobalHotelQueryCalendarAvailabilityResponse
     */
    public function globalHotelQueryCalendarAvailabilityWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GlobalHotelQueryCalendarAvailabilityShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'ChildrenAges', 'json');
        }

        if (null !== $tmpReq->standardHotelIds) {
            $request->standardHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->standardHotelIds, 'StandardHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->adultCount) {
            @$body['AdultCount'] = $request->adultCount;
        }

        if (null !== $request->checkInDateEnd) {
            @$body['CheckInDateEnd'] = $request->checkInDateEnd;
        }

        if (null !== $request->checkInDateStart) {
            @$body['CheckInDateStart'] = $request->checkInDateStart;
        }

        if (null !== $request->childCount) {
            @$body['ChildCount'] = $request->childCount;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['ChildrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->standardHotelIdsShrink) {
            @$body['StandardHotelIds'] = $request->standardHotelIdsShrink;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelQueryCalendarAvailability',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelQueryCalendarAvailability',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelQueryCalendarAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries calendar-based rate availability for hotels in batch.
     *
     * @param request - GlobalHotelQueryCalendarAvailabilityRequest
     *
     * @returns GlobalHotelQueryCalendarAvailabilityResponse
     *
     * @param GlobalHotelQueryCalendarAvailabilityRequest $request
     *
     * @return GlobalHotelQueryCalendarAvailabilityResponse
     */
    public function globalHotelQueryCalendarAvailability($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelQueryCalendarAvailabilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries an order.
     *
     * @param request - GlobalHotelQueryOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelQueryOrderResponse
     *
     * @param GlobalHotelQueryOrderRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GlobalHotelQueryOrderResponse
     */
    public function globalHotelQueryOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->externalOrderNo) {
            @$body['ExternalOrderNo'] = $request->externalOrderNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelQueryOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelQueryOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelQueryOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an order.
     *
     * @param request - GlobalHotelQueryOrderRequest
     *
     * @returns GlobalHotelQueryOrderResponse
     *
     * @param GlobalHotelQueryOrderRequest $request
     *
     * @return GlobalHotelQueryOrderResponse
     */
    public function globalHotelQueryOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelQueryOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries city administrative divisions by paging (in Chinese and English).
     *
     * @param request - GlobalHotelSearchCityPageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelSearchCityPageResponse
     *
     * @param GlobalHotelSearchCityPageRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GlobalHotelSearchCityPageResponse
     */
    public function globalHotelSearchCityPageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->count) {
            @$body['Count'] = $request->count;
        }

        if (null !== $request->countryCode) {
            @$body['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->start) {
            @$body['Start'] = $request->start;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelSearchCityPage',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelSearchCityPage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelSearchCityPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries city administrative divisions by paging (in Chinese and English).
     *
     * @param request - GlobalHotelSearchCityPageRequest
     *
     * @returns GlobalHotelSearchCityPageResponse
     *
     * @param GlobalHotelSearchCityPageRequest $request
     *
     * @return GlobalHotelSearchCityPageResponse
     */
    public function globalHotelSearchCityPage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelSearchCityPageWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve the list of hotels by city with paging support.
     *
     * @param request - GlobalHotelSearchHotelListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelSearchHotelListResponse
     *
     * @param GlobalHotelSearchHotelListRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return GlobalHotelSearchHotelListResponse
     */
    public function globalHotelSearchHotelListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->cityCode) {
            @$body['CityCode'] = $request->cityCode;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelSearchHotelList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelSearchHotelList',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelSearchHotelListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve the list of hotels by city with paging support.
     *
     * @param request - GlobalHotelSearchHotelListRequest
     *
     * @returns GlobalHotelSearchHotelListResponse
     *
     * @param GlobalHotelSearchHotelListRequest $request
     *
     * @return GlobalHotelSearchHotelListResponse
     */
    public function globalHotelSearchHotelList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelSearchHotelListWithOptions($request, $headers, $runtime);
    }

    /**
     * Validates the price of a hotel offer.
     *
     * @param tmpReq - GlobalHotelValidatePriceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GlobalHotelValidatePriceResponse
     *
     * @param GlobalHotelValidatePriceRequest $tmpReq
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GlobalHotelValidatePriceResponse
     */
    public function globalHotelValidatePriceWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GlobalHotelValidatePriceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'ChildrenAges', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->adults) {
            @$body['Adults'] = $request->adults;
        }

        if (null !== $request->children) {
            @$body['Children'] = $request->children;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['ChildrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->itemOfferKey) {
            @$body['ItemOfferKey'] = $request->itemOfferKey;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'globalHotelValidatePrice',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotelValidatePrice',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GlobalHotelValidatePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the price of a hotel offer.
     *
     * @param request - GlobalHotelValidatePriceRequest
     *
     * @returns GlobalHotelValidatePriceResponse
     *
     * @param GlobalHotelValidatePriceRequest $request
     *
     * @return GlobalHotelValidatePriceResponse
     */
    public function globalHotelValidatePrice($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->globalHotelValidatePriceWithOptions($request, $headers, $runtime);
    }

    /**
     * Processes a distribution payment.
     *
     * @param request - PayRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PayResponse
     *
     * @param PayRequest     $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return PayResponse
     */
    public function payWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'pay',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/pay',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PayResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Processes a distribution payment.
     *
     * @param request - PayRequest
     *
     * @returns PayResponse
     *
     * @param PayRequest $request
     *
     * @return PayResponse
     */
    public function pay($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->payWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries hotel rate availability.
     *
     * @param tmpReq - QueryAvailabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryAvailabilityResponse
     *
     * @param QueryAvailabilityRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return QueryAvailabilityResponse
     */
    public function queryAvailabilityWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryAvailabilityShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'ChildrenAges', 'json');
        }

        if (null !== $tmpReq->standardHotelIds) {
            $request->standardHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->standardHotelIds, 'StandardHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->adultCount) {
            @$body['AdultCount'] = $request->adultCount;
        }

        if (null !== $request->checkInDate) {
            @$body['CheckInDate'] = $request->checkInDate;
        }

        if (null !== $request->checkOutDate) {
            @$body['CheckOutDate'] = $request->checkOutDate;
        }

        if (null !== $request->childCount) {
            @$body['ChildCount'] = $request->childCount;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['ChildrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->standardHotelIdsShrink) {
            @$body['StandardHotelIds'] = $request->standardHotelIdsShrink;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'queryAvailability',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/queryAvailability',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries hotel rate availability.
     *
     * @param request - QueryAvailabilityRequest
     *
     * @returns QueryAvailabilityResponse
     *
     * @param QueryAvailabilityRequest $request
     *
     * @return QueryAvailabilityResponse
     */
    public function queryAvailability($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryAvailabilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries calendar rates in batches.
     *
     * @param tmpReq - QueryCalendarAvailabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryCalendarAvailabilityResponse
     *
     * @param QueryCalendarAvailabilityRequest $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return QueryCalendarAvailabilityResponse
     */
    public function queryCalendarAvailabilityWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryCalendarAvailabilityShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'ChildrenAges', 'json');
        }

        if (null !== $tmpReq->standardHotelIds) {
            $request->standardHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->standardHotelIds, 'StandardHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->adultCount) {
            @$body['AdultCount'] = $request->adultCount;
        }

        if (null !== $request->checkInDateEnd) {
            @$body['CheckInDateEnd'] = $request->checkInDateEnd;
        }

        if (null !== $request->checkInDateStart) {
            @$body['CheckInDateStart'] = $request->checkInDateStart;
        }

        if (null !== $request->childCount) {
            @$body['ChildCount'] = $request->childCount;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['ChildrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->standardHotelIdsShrink) {
            @$body['StandardHotelIds'] = $request->standardHotelIdsShrink;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'queryCalendarAvailability',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/queryCalendarAvailability',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryCalendarAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries calendar rates in batches.
     *
     * @param request - QueryCalendarAvailabilityRequest
     *
     * @returns QueryCalendarAvailabilityResponse
     *
     * @param QueryCalendarAvailabilityRequest $request
     *
     * @return QueryCalendarAvailabilityResponse
     */
    public function queryCalendarAvailability($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryCalendarAvailabilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries an order.
     *
     * @param request - QueryOrderRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryOrderResponse
     *
     * @param QueryOrderRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return QueryOrderResponse
     */
    public function queryOrderWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->externalOrderNo) {
            @$body['ExternalOrderNo'] = $request->externalOrderNo;
        }

        if (null !== $request->orderNo) {
            @$body['OrderNo'] = $request->orderNo;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'queryOrder',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/queryOrder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryOrderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an order.
     *
     * @param request - QueryOrderRequest
     *
     * @returns QueryOrderResponse
     *
     * @param QueryOrderRequest $request
     *
     * @return QueryOrderResponse
     */
    public function queryOrder($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryOrderWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries city administrative divisions in Chinese and English by using paging.
     *
     * @param request - SearchCityPageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchCityPageResponse
     *
     * @param SearchCityPageRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return SearchCityPageResponse
     */
    public function searchCityPageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->count) {
            @$body['Count'] = $request->count;
        }

        if (null !== $request->countryCode) {
            @$body['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->start) {
            @$body['Start'] = $request->start;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'searchCityPage',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/searchCityPage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchCityPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries city administrative divisions in Chinese and English by using paging.
     *
     * @param request - SearchCityPageRequest
     *
     * @returns SearchCityPageResponse
     *
     * @param SearchCityPageRequest $request
     *
     * @return SearchCityPageResponse
     */
    public function searchCityPage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->searchCityPageWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of hotels by city using paging.
     *
     * @param request - SearchHotelListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchHotelListResponse
     *
     * @param SearchHotelListRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return SearchHotelListResponse
     */
    public function searchHotelListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->cityCode) {
            @$body['CityCode'] = $request->cityCode;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'searchHotelList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/globalHotel/searchHotelList',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchHotelListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of hotels by city using paging.
     *
     * @param request - SearchHotelListRequest
     *
     * @returns SearchHotelListResponse
     *
     * @param SearchHotelListRequest $request
     *
     * @return SearchHotelListResponse
     */
    public function searchHotelList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->searchHotelListWithOptions($request, $headers, $runtime);
    }

    /**
     * 创建预订·验价预占.
     *
     * @param tmpReq - TravelokaBookRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaBookResponse
     *
     * @param TravelokaBookRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return TravelokaBookResponse
     */
    public function travelokaBookWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaBookShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'childrenAges', 'json');
        }

        if (null !== $tmpReq->contact) {
            $request->contactShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contact, 'contact', 'json');
        }

        if (null !== $tmpReq->guests) {
            $request->guestsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->guests, 'guests', 'json');
        }

        if (null !== $tmpReq->roomSpecs) {
            $request->roomSpecsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->roomSpecs, 'roomSpecs', 'json');
        }

        $body = [];
        if (null !== $request->checkInDate) {
            @$body['checkInDate'] = $request->checkInDate;
        }

        if (null !== $request->checkOutDate) {
            @$body['checkOutDate'] = $request->checkOutDate;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['childrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->contactShrink) {
            @$body['contact'] = $request->contactShrink;
        }

        if (null !== $request->guestsShrink) {
            @$body['guests'] = $request->guestsShrink;
        }

        if (null !== $request->numAdults) {
            @$body['numAdults'] = $request->numAdults;
        }

        if (null !== $request->numChildren) {
            @$body['numChildren'] = $request->numChildren;
        }

        if (null !== $request->numRooms) {
            @$body['numRooms'] = $request->numRooms;
        }

        if (null !== $request->providerHotelId) {
            @$body['providerHotelId'] = $request->providerHotelId;
        }

        if (null !== $request->roomSpecsShrink) {
            @$body['roomSpecs'] = $request->roomSpecsShrink;
        }

        if (null !== $request->specialRequest) {
            @$body['specialRequest'] = $request->specialRequest;
        }

        if (null !== $request->uniqueId) {
            @$body['uniqueId'] = $request->uniqueId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaBook',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/book',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaBookResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 创建预订·验价预占.
     *
     * @param request - TravelokaBookRequest
     *
     * @returns TravelokaBookResponse
     *
     * @param TravelokaBookRequest $request
     *
     * @return TravelokaBookResponse
     */
    public function travelokaBook($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaBookWithOptions($request, $headers, $runtime);
    }

    /**
     * 预订摘要
     *
     * @param request - TravelokaBookingSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaBookingSummaryResponse
     *
     * @param TravelokaBookingSummaryRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return TravelokaBookingSummaryResponse
     */
    public function travelokaBookingSummaryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->availabilityToken) {
            @$body['availabilityToken'] = $request->availabilityToken;
        }

        if (null !== $request->bookingToken) {
            @$body['bookingToken'] = $request->bookingToken;
        }

        if (null !== $request->issuanceId) {
            @$body['issuanceId'] = $request->issuanceId;
        }

        if (null !== $request->uniqueId) {
            @$body['uniqueId'] = $request->uniqueId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaBookingSummary',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/booking-summary',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaBookingSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 预订摘要
     *
     * @param request - TravelokaBookingSummaryRequest
     *
     * @returns TravelokaBookingSummaryResponse
     *
     * @param TravelokaBookingSummaryRequest $request
     *
     * @return TravelokaBookingSummaryResponse
     */
    public function travelokaBookingSummary($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaBookingSummaryWithOptions($request, $headers, $runtime);
    }

    /**
     * 批量房型搜索.
     *
     * @param tmpReq - TravelokaBulkRoomListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaBulkRoomListResponse
     *
     * @param TravelokaBulkRoomListRequest $tmpReq
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return TravelokaBulkRoomListResponse
     */
    public function travelokaBulkRoomListWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaBulkRoomListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'childrenAges', 'json');
        }

        if (null !== $tmpReq->providerHotelIds) {
            $request->providerHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->providerHotelIds, 'providerHotelIds', 'json');
        }

        if (null !== $tmpReq->rateTypes) {
            $request->rateTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->rateTypes, 'rateTypes', 'json');
        }

        $body = [];
        if (null !== $request->cache) {
            @$body['cache'] = $request->cache;
        }

        if (null !== $request->cheapestOnly) {
            @$body['cheapestOnly'] = $request->cheapestOnly;
        }

        if (null !== $request->checkInDate) {
            @$body['checkInDate'] = $request->checkInDate;
        }

        if (null !== $request->checkOutDate) {
            @$body['checkOutDate'] = $request->checkOutDate;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['childrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->currency) {
            @$body['currency'] = $request->currency;
        }

        if (null !== $request->hotelRatePlanType) {
            @$body['hotelRatePlanType'] = $request->hotelRatePlanType;
        }

        if (null !== $request->locale) {
            @$body['locale'] = $request->locale;
        }

        if (null !== $request->numAdults) {
            @$body['numAdults'] = $request->numAdults;
        }

        if (null !== $request->numChildren) {
            @$body['numChildren'] = $request->numChildren;
        }

        if (null !== $request->numRooms) {
            @$body['numRooms'] = $request->numRooms;
        }

        if (null !== $request->providerHotelIdsShrink) {
            @$body['providerHotelIds'] = $request->providerHotelIdsShrink;
        }

        if (null !== $request->rateTypesShrink) {
            @$body['rateTypes'] = $request->rateTypesShrink;
        }

        if (null !== $request->sourceMarket) {
            @$body['sourceMarket'] = $request->sourceMarket;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaBulkRoomList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/bulk-room-list',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaBulkRoomListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 批量房型搜索.
     *
     * @param request - TravelokaBulkRoomListRequest
     *
     * @returns TravelokaBulkRoomListResponse
     *
     * @param TravelokaBulkRoomListRequest $request
     *
     * @return TravelokaBulkRoomListResponse
     */
    public function travelokaBulkRoomList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaBulkRoomListWithOptions($request, $headers, $runtime);
    }

    /**
     * 取消预订.
     *
     * @param tmpReq - TravelokaCancelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaCancelResponse
     *
     * @param TravelokaCancelRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return TravelokaCancelResponse
     */
    public function travelokaCancelWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaCancelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->hotelBooking) {
            $request->hotelBookingShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->hotelBooking, 'hotelBooking', 'json');
        }

        $body = [];
        if (null !== $request->hotelBookingShrink) {
            @$body['hotelBooking'] = $request->hotelBookingShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaCancel',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaCancelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 取消预订.
     *
     * @param request - TravelokaCancelRequest
     *
     * @returns TravelokaCancelResponse
     *
     * @param TravelokaCancelRequest $request
     *
     * @return TravelokaCancelResponse
     */
    public function travelokaCancel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaCancelWithOptions($request, $headers, $runtime);
    }

    /**
     * 酒店列表搜索.
     *
     * @param tmpReq - TravelokaHotelListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaHotelListResponse
     *
     * @param TravelokaHotelListRequest $tmpReq
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return TravelokaHotelListResponse
     */
    public function travelokaHotelListWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaHotelListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'childrenAges', 'json');
        }

        if (null !== $tmpReq->providerHotelIds) {
            $request->providerHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->providerHotelIds, 'providerHotelIds', 'json');
        }

        if (null !== $tmpReq->rateTypes) {
            $request->rateTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->rateTypes, 'rateTypes', 'json');
        }

        $body = [];
        if (null !== $request->cache) {
            @$body['cache'] = $request->cache;
        }

        if (null !== $request->checkInDate) {
            @$body['checkInDate'] = $request->checkInDate;
        }

        if (null !== $request->checkOutDate) {
            @$body['checkOutDate'] = $request->checkOutDate;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['childrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->currency) {
            @$body['currency'] = $request->currency;
        }

        if (null !== $request->hotelRatePlanType) {
            @$body['hotelRatePlanType'] = $request->hotelRatePlanType;
        }

        if (null !== $request->locale) {
            @$body['locale'] = $request->locale;
        }

        if (null !== $request->numAdults) {
            @$body['numAdults'] = $request->numAdults;
        }

        if (null !== $request->numChildren) {
            @$body['numChildren'] = $request->numChildren;
        }

        if (null !== $request->numRooms) {
            @$body['numRooms'] = $request->numRooms;
        }

        if (null !== $request->providerHotelIdsShrink) {
            @$body['providerHotelIds'] = $request->providerHotelIdsShrink;
        }

        if (null !== $request->rateTypesShrink) {
            @$body['rateTypes'] = $request->rateTypesShrink;
        }

        if (null !== $request->sourceMarket) {
            @$body['sourceMarket'] = $request->sourceMarket;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaHotelList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/hotel-list',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaHotelListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 酒店列表搜索.
     *
     * @param request - TravelokaHotelListRequest
     *
     * @returns TravelokaHotelListResponse
     *
     * @param TravelokaHotelListRequest $request
     *
     * @return TravelokaHotelListResponse
     */
    public function travelokaHotelList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaHotelListWithOptions($request, $headers, $runtime);
    }

    /**
     * 静态数据导入V2.
     *
     * @param tmpReq - TravelokaHotelOperationV2Request
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaHotelOperationV2Response
     *
     * @param TravelokaHotelOperationV2Request $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return TravelokaHotelOperationV2Response
     */
    public function travelokaHotelOperationV2WithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaHotelOperationV2ShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->countryISOs) {
            $request->countryISOsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->countryISOs, 'countryISOs', 'json');
        }

        if (null !== $tmpReq->fields) {
            $request->fieldsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fields, 'fields', 'json');
        }

        if (null !== $tmpReq->providerHotelIds) {
            $request->providerHotelIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->providerHotelIds, 'providerHotelIds', 'json');
        }

        $body = [];
        if (null !== $request->countryISOsShrink) {
            @$body['countryISOs'] = $request->countryISOsShrink;
        }

        if (null !== $request->fieldsShrink) {
            @$body['fields'] = $request->fieldsShrink;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->lastUpdateTime) {
            @$body['lastUpdateTime'] = $request->lastUpdateTime;
        }

        if (null !== $request->locale) {
            @$body['locale'] = $request->locale;
        }

        if (null !== $request->providerHotelIdsShrink) {
            @$body['providerHotelIds'] = $request->providerHotelIdsShrink;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaHotelOperationV2',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/hotel-operation-v2',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaHotelOperationV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 静态数据导入V2.
     *
     * @param request - TravelokaHotelOperationV2Request
     *
     * @returns TravelokaHotelOperationV2Response
     *
     * @param TravelokaHotelOperationV2Request $request
     *
     * @return TravelokaHotelOperationV2Response
     */
    public function travelokaHotelOperationV2($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaHotelOperationV2WithOptions($request, $headers, $runtime);
    }

    /**
     * 出票确认·正式创单.
     *
     * @param tmpReq - TravelokaIssueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaIssueResponse
     *
     * @param TravelokaIssueRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return TravelokaIssueResponse
     */
    public function travelokaIssueWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaIssueShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->hotelBooking) {
            $request->hotelBookingShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->hotelBooking, 'hotelBooking', 'json');
        }

        $body = [];
        if (null !== $request->hotelBookingShrink) {
            @$body['hotelBooking'] = $request->hotelBookingShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaIssue',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/issue',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaIssueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 出票确认·正式创单.
     *
     * @param request - TravelokaIssueRequest
     *
     * @returns TravelokaIssueResponse
     *
     * @param TravelokaIssueRequest $request
     *
     * @return TravelokaIssueResponse
     */
    public function travelokaIssue($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaIssueWithOptions($request, $headers, $runtime);
    }

    /**
     * 出票状态检查.
     *
     * @param request - TravelokaIssueCheckRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaIssueCheckResponse
     *
     * @param TravelokaIssueCheckRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return TravelokaIssueCheckResponse
     */
    public function travelokaIssueCheckWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->uniqueId) {
            @$body['uniqueId'] = $request->uniqueId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaIssueCheck',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/issue-check',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaIssueCheckResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 出票状态检查.
     *
     * @param request - TravelokaIssueCheckRequest
     *
     * @returns TravelokaIssueCheckResponse
     *
     * @param TravelokaIssueCheckRequest $request
     *
     * @return TravelokaIssueCheckResponse
     */
    public function travelokaIssueCheck($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaIssueCheckWithOptions($request, $headers, $runtime);
    }

    /**
     * 房型列表搜索.
     *
     * @param tmpReq - TravelokaRoomListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TravelokaRoomListResponse
     *
     * @param TravelokaRoomListRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TravelokaRoomListResponse
     */
    public function travelokaRoomListWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new TravelokaRoomListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'childrenAges', 'json');
        }

        if (null !== $tmpReq->rateTypes) {
            $request->rateTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->rateTypes, 'rateTypes', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->availabilityToken) {
            @$body['availabilityToken'] = $request->availabilityToken;
        }

        if (null !== $request->cache) {
            @$body['cache'] = $request->cache;
        }

        if (null !== $request->checkInDate) {
            @$body['checkInDate'] = $request->checkInDate;
        }

        if (null !== $request->checkOutDate) {
            @$body['checkOutDate'] = $request->checkOutDate;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['childrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->currency) {
            @$body['currency'] = $request->currency;
        }

        if (null !== $request->locale) {
            @$body['locale'] = $request->locale;
        }

        if (null !== $request->numAdults) {
            @$body['numAdults'] = $request->numAdults;
        }

        if (null !== $request->numChildren) {
            @$body['numChildren'] = $request->numChildren;
        }

        if (null !== $request->numRooms) {
            @$body['numRooms'] = $request->numRooms;
        }

        if (null !== $request->providerHotelId) {
            @$body['providerHotelId'] = $request->providerHotelId;
        }

        if (null !== $request->providerHotelRoomId) {
            @$body['providerHotelRoomId'] = $request->providerHotelRoomId;
        }

        if (null !== $request->rateTypesShrink) {
            @$body['rateTypes'] = $request->rateTypesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'travelokaRoomList',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/traveloka/room-list',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TravelokaRoomListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 房型列表搜索.
     *
     * @param request - TravelokaRoomListRequest
     *
     * @returns TravelokaRoomListResponse
     *
     * @param TravelokaRoomListRequest $request
     *
     * @return TravelokaRoomListResponse
     */
    public function travelokaRoomList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->travelokaRoomListWithOptions($request, $headers, $runtime);
    }

    /**
     * Validates the price.
     *
     * @param tmpReq - ValidatePriceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidatePriceResponse
     *
     * @param ValidatePriceRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ValidatePriceResponse
     */
    public function validatePriceWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ValidatePriceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->childrenAges) {
            $request->childrenAgesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->childrenAges, 'ChildrenAges', 'json');
        }

        $body = [];
        if (null !== $request->accountNo) {
            @$body['AccountNo'] = $request->accountNo;
        }

        if (null !== $request->adults) {
            @$body['Adults'] = $request->adults;
        }

        if (null !== $request->children) {
            @$body['Children'] = $request->children;
        }

        if (null !== $request->childrenAgesShrink) {
            @$body['ChildrenAges'] = $request->childrenAgesShrink;
        }

        if (null !== $request->itemOfferKey) {
            @$body['ItemOfferKey'] = $request->itemOfferKey;
        }

        if (null !== $request->roomCount) {
            @$body['RoomCount'] = $request->roomCount;
        }

        if (null !== $request->tracerId) {
            @$body['TracerId'] = $request->tracerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'validatePrice',
            'version' => '2023-01-17',
            'protocol' => 'HTTPS',
            'pathname' => '/validatePrice',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ValidatePriceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the price.
     *
     * @param request - ValidatePriceRequest
     *
     * @returns ValidatePriceResponse
     *
     * @param ValidatePriceRequest $request
     *
     * @return ValidatePriceResponse
     */
    public function validatePrice($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->validatePriceWithOptions($request, $headers, $runtime);
    }
}
