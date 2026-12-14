<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Workorder\V20210510;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Workorder\V20210510\Models\CloseTicketRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\CloseTicketResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\CreateTicketRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\CreateTicketResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\GetMessageTagRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\GetMessageTagResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListCategoriesRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListCategoriesResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListProductsRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListProductsResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketNotesRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketNotesResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketsRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketsResponse;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ReplyTicketRequest;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ReplyTicketResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Workorder extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Workorder';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->_endpointMap = [
            'ap-northeast-1' => 'workorder.ap-northeast-1.aliyuncs.com',
            'ap-southeast-1' => 'workorder.ap-southeast-1.aliyuncs.com',
            'ap-northeast-2' => 'pai-dlc.ap-northeast-2.aliyuncs.com',
            'ap-southeast-6' => 'r-kvstore.ap-southeast-6.aliyuncs.com',
            'ap-southeast-7' => 'clickhouse.aliyuncs.com',
            'ap-southeast-8' => 'mongodb.ap-southeast-8.aliyuncs.com',
            'cn-fuzhou' => 'cs.cn-fuzhou.aliyuncs.com',
            'cn-guangzhou' => 'imm.cn-guangzhou.aliyuncs.com',
            'cn-heyuan' => 'vpc.cn-heyuan.aliyuncs.com',
            'cn-nanjing' => 'nlb.cn-nanjing.aliyuncs.com',
            'cn-wuhan-lr' => 'dts.cn-wuhan-lr.aliyuncs.com',
            'cn-wulanchabu' => 'paillmtrace.cn-wulanchabu.aliyuncs.com',
            'cn-zhengzhou-jva' => 'mse.cn-zhengzhou-jva.aliyuncs.com',
            'cn-zhongwei' => 'eflo-controller.cn-zhongwei.aliyuncs.com',
            'mq-internet-access' => 'ons-share.aliyuncs.com',
            'us-southeast-1' => 'oos.us-southeast-1.aliyuncs.com',
            'sa-east-1' => 'acc.sa-east-1.aliyuncs.com',
            'na-south-1' => 'mongodb.na-south-1.aliyuncs.com',
            'eu-west-3' => 'kms.eu-west-3.aliyuncs.com',
            'eu-west-2' => 'nas.eu-west-2.aliyuncs.com',
            'public' => 'acm.public.aliyuncs.com',
            'me-central-1' => 'mse.me-central-1.aliyuncs.com',
            'cn-wulanchabu-gic-1' => 'cs.cn-wulanchabu-gic-1.aliyuncs.com',
            'cn-heyuan-acdr-1' => 'ros.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('workorder', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * @param request - CloseTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloseTicketResponse
     *
     * @param CloseTicketRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CloseTicketResponse
     */
    public function closeTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->ticketId) {
            @$body['TicketId'] = $request->ticketId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CloseTicket',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloseTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - CloseTicketRequest
     *
     * @returns CloseTicketResponse
     *
     * @param CloseTicketRequest $request
     *
     * @return CloseTicketResponse
     */
    public function closeTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->closeTicketWithOptions($request, $runtime);
    }

    /**
     * @param request - CreateTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTicketResponse
     *
     * @param CreateTicketRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreateTicketResponse
     */
    public function createTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->categoryId) {
            @$body['CategoryId'] = $request->categoryId;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->severity) {
            @$body['Severity'] = $request->severity;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateTicket',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - CreateTicketRequest
     *
     * @returns CreateTicketResponse
     *
     * @param CreateTicketRequest $request
     *
     * @return CreateTicketResponse
     */
    public function createTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createTicketWithOptions($request, $runtime);
    }

    /**
     * @param request - GetMessageTagRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMessageTagResponse
     *
     * @param GetMessageTagRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetMessageTagResponse
     */
    public function getMessageTagWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetMessageTag',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMessageTagResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetMessageTagRequest
     *
     * @returns GetMessageTagResponse
     *
     * @param GetMessageTagRequest $request
     *
     * @return GetMessageTagResponse
     */
    public function getMessageTag($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMessageTagWithOptions($request, $runtime);
    }

    /**
     * @param request - ListCategoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCategoriesResponse
     *
     * @param ListCategoriesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListCategoriesResponse
     */
    public function listCategoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->parentId) {
            @$query['ParentId'] = $request->parentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCategories',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCategoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ListCategoriesRequest
     *
     * @returns ListCategoriesResponse
     *
     * @param ListCategoriesRequest $request
     *
     * @return ListCategoriesResponse
     */
    public function listCategories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCategoriesWithOptions($request, $runtime);
    }

    /**
     * @param request - ListProductsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProductsResponse
     *
     * @param ListProductsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListProductsResponse
     */
    public function listProductsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProducts',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListProductsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ListProductsRequest
     *
     * @returns ListProductsResponse
     *
     * @param ListProductsRequest $request
     *
     * @return ListProductsResponse
     */
    public function listProducts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listProductsWithOptions($request, $runtime);
    }

    /**
     * @param request - ListTicketNotesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTicketNotesResponse
     *
     * @param ListTicketNotesRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListTicketNotesResponse
     */
    public function listTicketNotesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ticketId) {
            @$query['TicketId'] = $request->ticketId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTicketNotes',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTicketNotesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ListTicketNotesRequest
     *
     * @returns ListTicketNotesResponse
     *
     * @param ListTicketNotesRequest $request
     *
     * @return ListTicketNotesResponse
     */
    public function listTicketNotes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTicketNotesWithOptions($request, $runtime);
    }

    /**
     * @param request - ListTicketsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTicketsResponse
     *
     * @param ListTicketsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListTicketsResponse
     */
    public function listTicketsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginDate) {
            @$query['BeginDate'] = $request->beginDate;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->statusList) {
            @$query['StatusList'] = $request->statusList;
        }

        if (null !== $request->ticketId) {
            @$query['TicketId'] = $request->ticketId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTickets',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTicketsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ListTicketsRequest
     *
     * @returns ListTicketsResponse
     *
     * @param ListTicketsRequest $request
     *
     * @return ListTicketsResponse
     */
    public function listTickets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTicketsWithOptions($request, $runtime);
    }

    /**
     * @param request - ReplyTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReplyTicketResponse
     *
     * @param ReplyTicketRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ReplyTicketResponse
     */
    public function replyTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->content) {
            @$body['Content'] = $request->content;
        }

        if (null !== $request->secContent) {
            @$body['SecContent'] = $request->secContent;
        }

        if (null !== $request->ticketId) {
            @$body['TicketId'] = $request->ticketId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReplyTicket',
            'version' => '2021-05-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReplyTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ReplyTicketRequest
     *
     * @returns ReplyTicketResponse
     *
     * @param ReplyTicketRequest $request
     *
     * @return ReplyTicketResponse
     */
    public function replyTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->replyTicketWithOptions($request, $runtime);
    }
}
