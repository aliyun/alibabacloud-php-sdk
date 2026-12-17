<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteCreateRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteCreateResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteEditRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteEditResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteListDetailRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteListDetailResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\CustomerNoteListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetBillDetailFileListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetBillDetailFileListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCommissionDetailFileListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCommissionDetailFileListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerBasicDetailRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerBasicDetailResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerInvitationListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerInvitationListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerListShrinkRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerOrderListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerOrderListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerOrderListShrinkRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerReportListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerReportListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetIntlCommissionDetailFileListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetIntlCommissionDetailFileListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetReleasedCustomerListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetReleasedCustomerListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetRenewalRateListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetRenewalRateListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetSubPartnerListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetSubPartnerListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetSubPartnerOrderListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetSubPartnerOrderListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\GetSubPartnerOrderListShrinkRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceDetailRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceDetailResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceFeedbackRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceFeedbackResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceListShrinkRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceProcessRecordsRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceProcessRecordsResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsDetailRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsDetailResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsProcessRecordsRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsProcessRecordsResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsReportRecordsRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsReportRecordsResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsSubmitFeedbackRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\LeadsSubmitFeedbackResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\OutboundQueryRecordListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\OutboundQueryRecordListResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\VisitDetailRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\VisitDetailResponse;
use AlibabaCloud\SDK\Agency\V20250227\Models\VisitListRequest;
use AlibabaCloud\SDK\Agency\V20250227\Models\VisitListResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Agency extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Agency';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-1' => 'agency.aliyuncs.com',
            'ap-northeast-2-pop' => 'agency.aliyuncs.com',
            'ap-south-1' => 'agency.aliyuncs.com',
            'ap-southeast-2' => 'agency.aliyuncs.com',
            'ap-southeast-3' => 'agency.aliyuncs.com',
            'ap-southeast-5' => 'agency.aliyuncs.com',
            'cn-beijing' => 'agency.aliyuncs.com',
            'cn-beijing-finance-1' => 'agency.aliyuncs.com',
            'cn-beijing-finance-pop' => 'agency.aliyuncs.com',
            'cn-beijing-gov-1' => 'agency.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'agency.aliyuncs.com',
            'cn-chengdu' => 'agency.aliyuncs.com',
            'cn-edge-1' => 'agency.aliyuncs.com',
            'cn-fujian' => 'agency.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'agency.aliyuncs.com',
            'cn-hangzhou' => 'agency.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'agency.aliyuncs.com',
            'cn-hangzhou-finance' => 'agency.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'agency.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'agency.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'agency.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'agency.aliyuncs.com',
            'cn-hangzhou-test-306' => 'agency.aliyuncs.com',
            'cn-hongkong' => 'agency.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'agency.aliyuncs.com',
            'cn-huhehaote' => 'agency.aliyuncs.com',
            'cn-huhehaote-nebula-1' => 'agency.aliyuncs.com',
            'cn-north-2-gov-1' => 'agency.aliyuncs.com',
            'cn-qingdao' => 'agency.aliyuncs.com',
            'cn-qingdao-nebula' => 'agency.aliyuncs.com',
            'cn-shanghai' => 'agency.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'agency.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'agency.aliyuncs.com',
            'cn-shanghai-finance-1' => 'agency.aliyuncs.com',
            'cn-shanghai-inner' => 'agency.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'agency.aliyuncs.com',
            'cn-shenzhen' => 'agency.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'agency.aliyuncs.com',
            'cn-shenzhen-inner' => 'agency.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'agency.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'agency.aliyuncs.com',
            'cn-wuhan' => 'agency.aliyuncs.com',
            'cn-wulanchabu' => 'agency.aliyuncs.com',
            'cn-yushanfang' => 'agency.aliyuncs.com',
            'cn-zhangbei' => 'agency.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'agency.aliyuncs.com',
            'cn-zhangjiakou' => 'agency.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'agency.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'agency.aliyuncs.com',
            'eu-central-1' => 'agency.aliyuncs.com',
            'eu-west-1' => 'agency.aliyuncs.com',
            'eu-west-1-oxs' => 'agency.aliyuncs.com',
            'me-east-1' => 'agency.aliyuncs.com',
            'rus-west-1-pop' => 'agency.aliyuncs.com',
            'us-east-1' => 'agency.aliyuncs.com',
            'us-west-1' => 'agency.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('agency', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Creates a customer note.
     *
     * @param request - CustomerNoteCreateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CustomerNoteCreateResponse
     *
     * @param CustomerNoteCreateRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CustomerNoteCreateResponse
     */
    public function customerNoteCreateWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contactInformation) {
            @$body['ContactInformation'] = $request->contactInformation;
        }

        if (null !== $request->contactName) {
            @$body['ContactName'] = $request->contactName;
        }

        if (null !== $request->customerName) {
            @$body['CustomerName'] = $request->customerName;
        }

        if (null !== $request->customerUid) {
            @$body['CustomerUid'] = $request->customerUid;
        }

        if (null !== $request->noteContent) {
            @$body['NoteContent'] = $request->noteContent;
        }

        if (null !== $request->touchDate) {
            @$body['TouchDate'] = $request->touchDate;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CustomerNoteCreate',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CustomerNoteCreateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a customer note.
     *
     * @param request - CustomerNoteCreateRequest
     *
     * @returns CustomerNoteCreateResponse
     *
     * @param CustomerNoteCreateRequest $request
     *
     * @return CustomerNoteCreateResponse
     */
    public function customerNoteCreate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->customerNoteCreateWithOptions($request, $runtime);
    }

    /**
     * Updates a customer note.
     *
     * @param request - CustomerNoteEditRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CustomerNoteEditResponse
     *
     * @param CustomerNoteEditRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CustomerNoteEditResponse
     */
    public function customerNoteEditWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contactInformation) {
            @$body['ContactInformation'] = $request->contactInformation;
        }

        if (null !== $request->contactName) {
            @$body['ContactName'] = $request->contactName;
        }

        if (null !== $request->noteContent) {
            @$body['NoteContent'] = $request->noteContent;
        }

        if (null !== $request->noteId) {
            @$body['NoteId'] = $request->noteId;
        }

        if (null !== $request->touchDate) {
            @$body['TouchDate'] = $request->touchDate;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CustomerNoteEdit',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CustomerNoteEditResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a customer note.
     *
     * @param request - CustomerNoteEditRequest
     *
     * @returns CustomerNoteEditResponse
     *
     * @param CustomerNoteEditRequest $request
     *
     * @return CustomerNoteEditResponse
     */
    public function customerNoteEdit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->customerNoteEditWithOptions($request, $runtime);
    }

    /**
     * Queries the list of customer notes by using paging.
     *
     * @param request - CustomerNoteListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CustomerNoteListResponse
     *
     * @param CustomerNoteListRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CustomerNoteListResponse
     */
    public function customerNoteListWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customerUid) {
            @$body['CustomerUid'] = $request->customerUid;
        }

        if (null !== $request->pageNum) {
            @$body['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CustomerNoteList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CustomerNoteListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of customer notes by using paging.
     *
     * @param request - CustomerNoteListRequest
     *
     * @returns CustomerNoteListResponse
     *
     * @param CustomerNoteListRequest $request
     *
     * @return CustomerNoteListResponse
     */
    public function customerNoteList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->customerNoteListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a customer note.
     *
     * @param request - CustomerNoteListDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CustomerNoteListDetailResponse
     *
     * @param CustomerNoteListDetailRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CustomerNoteListDetailResponse
     */
    public function customerNoteListDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->noteId) {
            @$body['NoteId'] = $request->noteId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CustomerNoteListDetail',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CustomerNoteListDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a customer note.
     *
     * @param request - CustomerNoteListDetailRequest
     *
     * @returns CustomerNoteListDetailResponse
     *
     * @param CustomerNoteListDetailRequest $request
     *
     * @return CustomerNoteListDetailResponse
     */
    public function customerNoteListDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->customerNoteListDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the bill export file for a specific billing cycle of a domestic partner and pushes the file to the OSS bucket specified by the partner.
     *
     * @remarks
     * 1. You must call this operation by using an Alibaba Cloud account (Alibaba Cloud UID).
     * 2. The caller must be a valid ecosystem distribution partner.
     * 3. If you call this operation multiple times for the same billing cycle within the minimum interval (8 hours by default), the system returns the previously generated file and does not export it again.
     * 4. If a generated file is matched for a historical billing cycle (3 months by default), the system reuses the file and does not export it again.
     * 5. Billing cycle range: Only billing cycles within a specific number of recent months (12 months by default) are supported.
     *
     * @param request - GetBillDetailFileListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetBillDetailFileListResponse
     *
     * @param GetBillDetailFileListRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetBillDetailFileListResponse
     */
    public function getBillDetailFileListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billMonth) {
            @$query['BillMonth'] = $request->billMonth;
        }

        if (null !== $request->ossAccessKeyId) {
            @$query['OssAccessKeyId'] = $request->ossAccessKeyId;
        }

        if (null !== $request->ossAccessKeySecret) {
            @$query['OssAccessKeySecret'] = $request->ossAccessKeySecret;
        }

        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossEndpoint) {
            @$query['OssEndpoint'] = $request->ossEndpoint;
        }

        if (null !== $request->ossRegion) {
            @$query['OssRegion'] = $request->ossRegion;
        }

        if (null !== $request->ossSecurityToken) {
            @$query['OssSecurityToken'] = $request->ossSecurityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetBillDetailFileList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetBillDetailFileListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the bill export file for a specific billing cycle of a domestic partner and pushes the file to the OSS bucket specified by the partner.
     *
     * @remarks
     * 1. You must call this operation by using an Alibaba Cloud account (Alibaba Cloud UID).
     * 2. The caller must be a valid ecosystem distribution partner.
     * 3. If you call this operation multiple times for the same billing cycle within the minimum interval (8 hours by default), the system returns the previously generated file and does not export it again.
     * 4. If a generated file is matched for a historical billing cycle (3 months by default), the system reuses the file and does not export it again.
     * 5. Billing cycle range: Only billing cycles within a specific number of recent months (12 months by default) are supported.
     *
     * @param request - GetBillDetailFileListRequest
     *
     * @returns GetBillDetailFileListResponse
     *
     * @param GetBillDetailFileListRequest $request
     *
     * @return GetBillDetailFileListResponse
     */
    public function getBillDetailFileList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getBillDetailFileListWithOptions($request, $runtime);
    }

    /**
     * Queries the commission details of a partner.
     *
     * @param request - GetCommissionDetailFileListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCommissionDetailFileListResponse
     *
     * @param GetCommissionDetailFileListRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetCommissionDetailFileListResponse
     */
    public function getCommissionDetailFileListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billMonth) {
            @$query['BillMonth'] = $request->billMonth;
        }

        if (null !== $request->ossAccessKeyId) {
            @$query['OssAccessKeyId'] = $request->ossAccessKeyId;
        }

        if (null !== $request->ossAccessKeySecret) {
            @$query['OssAccessKeySecret'] = $request->ossAccessKeySecret;
        }

        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossEndpoint) {
            @$query['OssEndpoint'] = $request->ossEndpoint;
        }

        if (null !== $request->ossRegion) {
            @$query['OssRegion'] = $request->ossRegion;
        }

        if (null !== $request->ossSecurityToken) {
            @$query['OssSecurityToken'] = $request->ossSecurityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCommissionDetailFileList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCommissionDetailFileListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the commission details of a partner.
     *
     * @param request - GetCommissionDetailFileListRequest
     *
     * @returns GetCommissionDetailFileListResponse
     *
     * @param GetCommissionDetailFileListRequest $request
     *
     * @return GetCommissionDetailFileListResponse
     */
    public function getCommissionDetailFileList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCommissionDetailFileListWithOptions($request, $runtime);
    }

    /**
     * Queries the basic details of a customer (basic information block).
     *
     * @param request - GetCustomerBasicDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomerBasicDetailResponse
     *
     * @param GetCustomerBasicDetailRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetCustomerBasicDetailResponse
     */
    public function getCustomerBasicDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessRelationType) {
            @$query['BusinessRelationType'] = $request->businessRelationType;
        }

        if (null !== $request->customerPk) {
            @$query['CustomerPk'] = $request->customerPk;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomerBasicDetail',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomerBasicDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic details of a customer (basic information block).
     *
     * @param request - GetCustomerBasicDetailRequest
     *
     * @returns GetCustomerBasicDetailResponse
     *
     * @param GetCustomerBasicDetailRequest $request
     *
     * @return GetCustomerBasicDetailResponse
     */
    public function getCustomerBasicDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomerBasicDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the customer invitations for a registration record.
     *
     * @param request - GetCustomerInvitationListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomerInvitationListResponse
     *
     * @param GetCustomerInvitationListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetCustomerInvitationListResponse
     */
    public function getCustomerInvitationListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->recordId) {
            @$query['RecordId'] = $request->recordId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomerInvitationList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomerInvitationListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the customer invitations for a registration record.
     *
     * @param request - GetCustomerInvitationListRequest
     *
     * @returns GetCustomerInvitationListResponse
     *
     * @param GetCustomerInvitationListRequest $request
     *
     * @return GetCustomerInvitationListResponse
     */
    public function getCustomerInvitationList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomerInvitationListWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query to retrieve the customers associated with a partner.
     *
     * @param tmpReq - GetCustomerListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomerListResponse
     *
     * @param GetCustomerListRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return GetCustomerListResponse
     */
    public function getCustomerListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetCustomerListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->globalConsumptionTag) {
            $request->globalConsumptionTagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->globalConsumptionTag, 'GlobalConsumptionTag', 'json');
        }

        if (null !== $tmpReq->maasConsumptionTag) {
            $request->maasConsumptionTagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->maasConsumptionTag, 'MaasConsumptionTag', 'json');
        }

        $query = [];
        if (null !== $request->businessRelationType) {
            @$query['BusinessRelationType'] = $request->businessRelationType;
        }

        if (null !== $request->cashBalanceMax) {
            @$query['CashBalanceMax'] = $request->cashBalanceMax;
        }

        if (null !== $request->cashBalanceMin) {
            @$query['CashBalanceMin'] = $request->cashBalanceMin;
        }

        if (null !== $request->customerAccount) {
            @$query['CustomerAccount'] = $request->customerAccount;
        }

        if (null !== $request->customerClassification) {
            @$query['CustomerClassification'] = $request->customerClassification;
        }

        if (null !== $request->customerPk) {
            @$query['CustomerPk'] = $request->customerPk;
        }

        if (null !== $request->customerRebateType) {
            @$query['CustomerRebateType'] = $request->customerRebateType;
        }

        if (null !== $request->globalConsumptionTagShrink) {
            @$query['GlobalConsumptionTag'] = $request->globalConsumptionTagShrink;
        }

        if (null !== $request->isNewCustomer) {
            @$query['IsNewCustomer'] = $request->isNewCustomer;
        }

        if (null !== $request->maasConsumptionTagShrink) {
            @$query['MaasConsumptionTag'] = $request->maasConsumptionTagShrink;
        }

        if (null !== $request->maasLibraryType) {
            @$query['MaasLibraryType'] = $request->maasLibraryType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->paymentNotificationStatus) {
            @$query['PaymentNotificationStatus'] = $request->paymentNotificationStatus;
        }

        if (null !== $request->pendingInvoiceAmountMax) {
            @$query['PendingInvoiceAmountMax'] = $request->pendingInvoiceAmountMax;
        }

        if (null !== $request->pendingInvoiceAmountMin) {
            @$query['PendingInvoiceAmountMin'] = $request->pendingInvoiceAmountMin;
        }

        if (null !== $request->planReleaseDateEnd) {
            @$query['PlanReleaseDateEnd'] = $request->planReleaseDateEnd;
        }

        if (null !== $request->planReleaseDateStart) {
            @$query['PlanReleaseDateStart'] = $request->planReleaseDateStart;
        }

        if (null !== $request->planReleaseReason) {
            @$query['PlanReleaseReason'] = $request->planReleaseReason;
        }

        if (null !== $request->realName) {
            @$query['RealName'] = $request->realName;
        }

        if (null !== $request->reportType) {
            @$query['ReportType'] = $request->reportType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomerList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomerListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve the customers associated with a partner.
     *
     * @param request - GetCustomerListRequest
     *
     * @returns GetCustomerListResponse
     *
     * @param GetCustomerListRequest $request
     *
     * @return GetCustomerListResponse
     */
    public function getCustomerList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomerListWithOptions($request, $runtime);
    }

    /**
     * Queries partner customer acquisition orders.
     *
     * @param tmpReq - GetCustomerOrderListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomerOrderListResponse
     *
     * @param GetCustomerOrderListRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetCustomerOrderListResponse
     */
    public function getCustomerOrderListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetCustomerOrderListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->orderTypeList) {
            $request->orderTypeListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderTypeList, 'OrderTypeList', 'json');
        }

        $query = [];
        if (null !== $request->customerAccount) {
            @$query['CustomerAccount'] = $request->customerAccount;
        }

        if (null !== $request->customerUid) {
            @$query['CustomerUid'] = $request->customerUid;
        }

        if (null !== $request->orderCreateAfter) {
            @$query['OrderCreateAfter'] = $request->orderCreateAfter;
        }

        if (null !== $request->orderCreateBefore) {
            @$query['OrderCreateBefore'] = $request->orderCreateBefore;
        }

        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        if (null !== $request->orderPayAfter) {
            @$query['OrderPayAfter'] = $request->orderPayAfter;
        }

        if (null !== $request->orderPayBefore) {
            @$query['OrderPayBefore'] = $request->orderPayBefore;
        }

        if (null !== $request->orderStatus) {
            @$query['OrderStatus'] = $request->orderStatus;
        }

        if (null !== $request->orderTypeListShrink) {
            @$query['OrderTypeList'] = $request->orderTypeListShrink;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->payAmountAfter) {
            @$query['PayAmountAfter'] = $request->payAmountAfter;
        }

        if (null !== $request->payAmountBefore) {
            @$query['PayAmountBefore'] = $request->payAmountBefore;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->productName) {
            @$query['ProductName'] = $request->productName;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->ramAccountForCustomerManager) {
            @$query['RamAccountForCustomerManager'] = $request->ramAccountForCustomerManager;
        }

        if (null !== $request->rebateType) {
            @$query['RebateType'] = $request->rebateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomerOrderList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomerOrderListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries partner customer acquisition orders.
     *
     * @param request - GetCustomerOrderListRequest
     *
     * @returns GetCustomerOrderListResponse
     *
     * @param GetCustomerOrderListRequest $request
     *
     * @return GetCustomerOrderListResponse
     */
    public function getCustomerOrderList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomerOrderListWithOptions($request, $runtime);
    }

    /**
     * Queries a list of customer registration records by using paging.
     *
     * @param request - GetCustomerReportListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomerReportListResponse
     *
     * @param GetCustomerReportListRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetCustomerReportListResponse
     */
    public function getCustomerReportListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applyType) {
            @$query['ApplyType'] = $request->applyType;
        }

        if (null !== $request->businessRelationType) {
            @$query['BusinessRelationType'] = $request->businessRelationType;
        }

        if (null !== $request->customerAccount) {
            @$query['CustomerAccount'] = $request->customerAccount;
        }

        if (null !== $request->customerPk) {
            @$query['CustomerPk'] = $request->customerPk;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->reportInvalidTimeEnd) {
            @$query['ReportInvalidTimeEnd'] = $request->reportInvalidTimeEnd;
        }

        if (null !== $request->reportInvalidTimeStart) {
            @$query['ReportInvalidTimeStart'] = $request->reportInvalidTimeStart;
        }

        if (null !== $request->reportName) {
            @$query['ReportName'] = $request->reportName;
        }

        if (null !== $request->reportStatus) {
            @$query['ReportStatus'] = $request->reportStatus;
        }

        if (null !== $request->reportTimeEnd) {
            @$query['ReportTimeEnd'] = $request->reportTimeEnd;
        }

        if (null !== $request->reportTimeStart) {
            @$query['ReportTimeStart'] = $request->reportTimeStart;
        }

        if (null !== $request->sceneType) {
            @$query['SceneType'] = $request->sceneType;
        }

        if (null !== $request->submittedByAccount) {
            @$query['SubmittedByAccount'] = $request->submittedByAccount;
        }

        if (null !== $request->submittedByName) {
            @$query['SubmittedByName'] = $request->submittedByName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomerReportList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomerReportListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of customer registration records by using paging.
     *
     * @param request - GetCustomerReportListRequest
     *
     * @returns GetCustomerReportListResponse
     *
     * @param GetCustomerReportListRequest $request
     *
     * @return GetCustomerReportListResponse
     */
    public function getCustomerReportList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomerReportListWithOptions($request, $runtime);
    }

    /**
     * Downloads the commission details of international partners.
     *
     * @remarks
     * Ensure that the current caller account is a T1 distribution partner.
     * <notice>Available only on the international site.</notice>
     *
     * @param request - GetIntlCommissionDetailFileListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIntlCommissionDetailFileListResponse
     *
     * @param GetIntlCommissionDetailFileListRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return GetIntlCommissionDetailFileListResponse
     */
    public function getIntlCommissionDetailFileListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billMonth) {
            @$query['BillMonth'] = $request->billMonth;
        }

        if (null !== $request->ossAccessKeyId) {
            @$query['OssAccessKeyId'] = $request->ossAccessKeyId;
        }

        if (null !== $request->ossAccessKeySecret) {
            @$query['OssAccessKeySecret'] = $request->ossAccessKeySecret;
        }

        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossEndpoint) {
            @$query['OssEndpoint'] = $request->ossEndpoint;
        }

        if (null !== $request->ossRegion) {
            @$query['OssRegion'] = $request->ossRegion;
        }

        if (null !== $request->ossSecurityToken) {
            @$query['OssSecurityToken'] = $request->ossSecurityToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIntlCommissionDetailFileList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIntlCommissionDetailFileListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Downloads the commission details of international partners.
     *
     * @remarks
     * Ensure that the current caller account is a T1 distribution partner.
     * <notice>Available only on the international site.</notice>
     *
     * @param request - GetIntlCommissionDetailFileListRequest
     *
     * @returns GetIntlCommissionDetailFileListResponse
     *
     * @param GetIntlCommissionDetailFileListRequest $request
     *
     * @return GetIntlCommissionDetailFileListResponse
     */
    public function getIntlCommissionDetailFileList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIntlCommissionDetailFileListWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query to retrieve the list of released customers for a partner.
     *
     * @param request - GetReleasedCustomerListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetReleasedCustomerListResponse
     *
     * @param GetReleasedCustomerListRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetReleasedCustomerListResponse
     */
    public function getReleasedCustomerListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actualReleaseDateEnd) {
            @$query['ActualReleaseDateEnd'] = $request->actualReleaseDateEnd;
        }

        if (null !== $request->actualReleaseDateStart) {
            @$query['ActualReleaseDateStart'] = $request->actualReleaseDateStart;
        }

        if (null !== $request->actualReleaseReason) {
            @$query['ActualReleaseReason'] = $request->actualReleaseReason;
        }

        if (null !== $request->businessRelationType) {
            @$query['BusinessRelationType'] = $request->businessRelationType;
        }

        if (null !== $request->cashBalanceMax) {
            @$query['CashBalanceMax'] = $request->cashBalanceMax;
        }

        if (null !== $request->cashBalanceMin) {
            @$query['CashBalanceMin'] = $request->cashBalanceMin;
        }

        if (null !== $request->customerAccount) {
            @$query['CustomerAccount'] = $request->customerAccount;
        }

        if (null !== $request->customerClassification) {
            @$query['CustomerClassification'] = $request->customerClassification;
        }

        if (null !== $request->customerPk) {
            @$query['CustomerPk'] = $request->customerPk;
        }

        if (null !== $request->customerRebateType) {
            @$query['CustomerRebateType'] = $request->customerRebateType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->paymentNotificationStatus) {
            @$query['PaymentNotificationStatus'] = $request->paymentNotificationStatus;
        }

        if (null !== $request->pendingInvoiceAmountMax) {
            @$query['PendingInvoiceAmountMax'] = $request->pendingInvoiceAmountMax;
        }

        if (null !== $request->pendingInvoiceAmountMin) {
            @$query['PendingInvoiceAmountMin'] = $request->pendingInvoiceAmountMin;
        }

        if (null !== $request->realName) {
            @$query['RealName'] = $request->realName;
        }

        if (null !== $request->reportType) {
            @$query['ReportType'] = $request->reportType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetReleasedCustomerList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetReleasedCustomerListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve the list of released customers for a partner.
     *
     * @param request - GetReleasedCustomerListRequest
     *
     * @returns GetReleasedCustomerListResponse
     *
     * @param GetReleasedCustomerListRequest $request
     *
     * @return GetReleasedCustomerListResponse
     */
    public function getReleasedCustomerList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getReleasedCustomerListWithOptions($request, $runtime);
    }

    /**
     * Queries the partner renewal rate.
     *
     * @param request - GetRenewalRateListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRenewalRateListResponse
     *
     * @param GetRenewalRateListRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetRenewalRateListResponse
     */
    public function getRenewalRateListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fiscalYearAndQuarter) {
            @$query['FiscalYearAndQuarter'] = $request->fiscalYearAndQuarter;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRenewalRateList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetRenewalRateListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the partner renewal rate.
     *
     * @param request - GetRenewalRateListRequest
     *
     * @returns GetRenewalRateListResponse
     *
     * @param GetRenewalRateListRequest $request
     *
     * @return GetRenewalRateListResponse
     */
    public function getRenewalRateList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getRenewalRateListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of secondary distributors.
     *
     * @param request - GetSubPartnerListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubPartnerListResponse
     *
     * @param GetSubPartnerListRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetSubPartnerListResponse
     */
    public function getSubPartnerListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->subPartnerCompanyName) {
            @$query['SubPartnerCompanyName'] = $request->subPartnerCompanyName;
        }

        if (null !== $request->subPartnerPid) {
            @$query['SubPartnerPid'] = $request->subPartnerPid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSubPartnerList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSubPartnerListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of secondary distributors.
     *
     * @param request - GetSubPartnerListRequest
     *
     * @returns GetSubPartnerListResponse
     *
     * @param GetSubPartnerListRequest $request
     *
     * @return GetSubPartnerListResponse
     */
    public function getSubPartnerList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSubPartnerListWithOptions($request, $runtime);
    }

    /**
     * Queries channel expansion orders.
     *
     * @param tmpReq - GetSubPartnerOrderListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubPartnerOrderListResponse
     *
     * @param GetSubPartnerOrderListRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return GetSubPartnerOrderListResponse
     */
    public function getSubPartnerOrderListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetSubPartnerOrderListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->orderTypeList) {
            $request->orderTypeListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderTypeList, 'OrderTypeList', 'json');
        }

        $query = [];
        if (null !== $request->orderCreateAfter) {
            @$query['OrderCreateAfter'] = $request->orderCreateAfter;
        }

        if (null !== $request->orderCreateBefore) {
            @$query['OrderCreateBefore'] = $request->orderCreateBefore;
        }

        if (null !== $request->orderId) {
            @$query['OrderId'] = $request->orderId;
        }

        if (null !== $request->orderPayAfter) {
            @$query['OrderPayAfter'] = $request->orderPayAfter;
        }

        if (null !== $request->orderPayBefore) {
            @$query['OrderPayBefore'] = $request->orderPayBefore;
        }

        if (null !== $request->orderStatus) {
            @$query['OrderStatus'] = $request->orderStatus;
        }

        if (null !== $request->orderTypeListShrink) {
            @$query['OrderTypeList'] = $request->orderTypeListShrink;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->payAmountAfter) {
            @$query['PayAmountAfter'] = $request->payAmountAfter;
        }

        if (null !== $request->payAmountBefore) {
            @$query['PayAmountBefore'] = $request->payAmountBefore;
        }

        if (null !== $request->payType) {
            @$query['PayType'] = $request->payType;
        }

        if (null !== $request->productCode) {
            @$query['ProductCode'] = $request->productCode;
        }

        if (null !== $request->productName) {
            @$query['ProductName'] = $request->productName;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->subPartnerName) {
            @$query['SubPartnerName'] = $request->subPartnerName;
        }

        if (null !== $request->subPartnerUid) {
            @$query['SubPartnerUid'] = $request->subPartnerUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSubPartnerOrderList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSubPartnerOrderListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries channel expansion orders.
     *
     * @param request - GetSubPartnerOrderListRequest
     *
     * @returns GetSubPartnerOrderListResponse
     *
     * @param GetSubPartnerOrderListRequest $request
     *
     * @return GetSubPartnerOrderListResponse
     */
    public function getSubPartnerOrderList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSubPartnerOrderListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an intelligence group by group ID. The group ID is grouped by customer UID and can be queried from the intelligence list API.
     *
     * @param request - IntelligenceDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns IntelligenceDetailResponse
     *
     * @param IntelligenceDetailRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return IntelligenceDetailResponse
     */
    public function intelligenceDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'IntelligenceDetail',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return IntelligenceDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an intelligence group by group ID. The group ID is grouped by customer UID and can be queried from the intelligence list API.
     *
     * @param request - IntelligenceDetailRequest
     *
     * @returns IntelligenceDetailResponse
     *
     * @param IntelligenceDetailRequest $request
     *
     * @return IntelligenceDetailResponse
     */
    public function intelligenceDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->intelligenceDetailWithOptions($request, $runtime);
    }

    /**
     * Submits batch feedback for intelligence groups.
     *
     * @param request - IntelligenceFeedbackRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns IntelligenceFeedbackResponse
     *
     * @param IntelligenceFeedbackRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return IntelligenceFeedbackResponse
     */
    public function intelligenceFeedbackWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->feedbackInfo) {
            @$body['FeedbackInfo'] = $request->feedbackInfo;
        }

        if (null !== $request->feedbackJson) {
            @$body['FeedbackJson'] = $request->feedbackJson;
        }

        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        if (null !== $request->opportunityId) {
            @$body['OpportunityId'] = $request->opportunityId;
        }

        if (null !== $request->opportunityName) {
            @$body['OpportunityName'] = $request->opportunityName;
        }

        if (null !== $request->targetStatus) {
            @$body['TargetStatus'] = $request->targetStatus;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'IntelligenceFeedback',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return IntelligenceFeedbackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits batch feedback for intelligence groups.
     *
     * @param request - IntelligenceFeedbackRequest
     *
     * @returns IntelligenceFeedbackResponse
     *
     * @param IntelligenceFeedbackRequest $request
     *
     * @return IntelligenceFeedbackResponse
     */
    public function intelligenceFeedback($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->intelligenceFeedbackWithOptions($request, $runtime);
    }

    /**
     * Queries the intelligence records grouped by customer.
     *
     * @param tmpReq - IntelligenceListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns IntelligenceListResponse
     *
     * @param IntelligenceListRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return IntelligenceListResponse
     */
    public function intelligenceListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new IntelligenceListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->intelligenceStatusList) {
            $request->intelligenceStatusListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->intelligenceStatusList, 'IntelligenceStatusList', 'json');
        }

        $body = [];
        if (null !== $request->accountName) {
            @$body['AccountName'] = $request->accountName;
        }

        if (null !== $request->businessRelationType) {
            @$body['BusinessRelationType'] = $request->businessRelationType;
        }

        if (null !== $request->customerName) {
            @$body['CustomerName'] = $request->customerName;
        }

        if (null !== $request->employeeAccountName) {
            @$body['EmployeeAccountName'] = $request->employeeAccountName;
        }

        if (null !== $request->followDaysMax) {
            @$body['FollowDaysMax'] = $request->followDaysMax;
        }

        if (null !== $request->followDaysMin) {
            @$body['FollowDaysMin'] = $request->followDaysMin;
        }

        if (null !== $request->gmtCreateEnd) {
            @$body['GmtCreateEnd'] = $request->gmtCreateEnd;
        }

        if (null !== $request->gmtCreateStart) {
            @$body['GmtCreateStart'] = $request->gmtCreateStart;
        }

        if (null !== $request->intelligenceName) {
            @$body['IntelligenceName'] = $request->intelligenceName;
        }

        if (null !== $request->intelligenceStatusListShrink) {
            @$body['IntelligenceStatusList'] = $request->intelligenceStatusListShrink;
        }

        if (null !== $request->orderDirection) {
            @$body['OrderDirection'] = $request->orderDirection;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'IntelligenceList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return IntelligenceListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the intelligence records grouped by customer.
     *
     * @param request - IntelligenceListRequest
     *
     * @returns IntelligenceListResponse
     *
     * @param IntelligenceListRequest $request
     *
     * @return IntelligenceListResponse
     */
    public function intelligenceList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->intelligenceListWithOptions($request, $runtime);
    }

    /**
     * Queries the processing records of a lead group by group ID. The records are sorted in descending order of feedback time.
     *
     * @param request - IntelligenceProcessRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns IntelligenceProcessRecordsResponse
     *
     * @param IntelligenceProcessRecordsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return IntelligenceProcessRecordsResponse
     */
    public function intelligenceProcessRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupId) {
            @$body['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'IntelligenceProcessRecords',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return IntelligenceProcessRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the processing records of a lead group by group ID. The records are sorted in descending order of feedback time.
     *
     * @param request - IntelligenceProcessRecordsRequest
     *
     * @returns IntelligenceProcessRecordsResponse
     *
     * @param IntelligenceProcessRecordsRequest $request
     *
     * @return IntelligenceProcessRecordsResponse
     */
    public function intelligenceProcessRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->intelligenceProcessRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a lead based on the lead ID.
     *
     * @param request - LeadsDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LeadsDetailResponse
     *
     * @param LeadsDetailRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return LeadsDetailResponse
     */
    public function leadsDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->leadsId) {
            @$body['LeadsId'] = $request->leadsId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LeadsDetail',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LeadsDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a lead based on the lead ID.
     *
     * @param request - LeadsDetailRequest
     *
     * @returns LeadsDetailResponse
     *
     * @param LeadsDetailRequest $request
     *
     * @return LeadsDetailResponse
     */
    public function leadsDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->leadsDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the leads list with pagination. A master account can query all leads under the partner, while an employee account can only query leads assigned to that employee.
     *
     * @param request - LeadsListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LeadsListResponse
     *
     * @param LeadsListRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return LeadsListResponse
     */
    public function leadsListWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->assignedEmpId) {
            @$body['AssignedEmpId'] = $request->assignedEmpId;
        }

        if (null !== $request->businessRelationType) {
            @$body['BusinessRelationType'] = $request->businessRelationType;
        }

        if (null !== $request->customerName) {
            @$body['CustomerName'] = $request->customerName;
        }

        if (null !== $request->gmtCreateEnd) {
            @$body['GmtCreateEnd'] = $request->gmtCreateEnd;
        }

        if (null !== $request->gmtCreateStart) {
            @$body['GmtCreateStart'] = $request->gmtCreateStart;
        }

        if (null !== $request->gmtProtectionEndEnd) {
            @$body['GmtProtectionEndEnd'] = $request->gmtProtectionEndEnd;
        }

        if (null !== $request->gmtProtectionEndStart) {
            @$body['GmtProtectionEndStart'] = $request->gmtProtectionEndStart;
        }

        if (null !== $request->leadsName) {
            @$body['LeadsName'] = $request->leadsName;
        }

        if (null !== $request->leadsStatus) {
            @$body['LeadsStatus'] = $request->leadsStatus;
        }

        if (null !== $request->leadsTag) {
            @$body['LeadsTag'] = $request->leadsTag;
        }

        if (null !== $request->orderDirection) {
            @$body['OrderDirection'] = $request->orderDirection;
        }

        if (null !== $request->orderField) {
            @$body['OrderField'] = $request->orderField;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LeadsList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LeadsListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the leads list with pagination. A master account can query all leads under the partner, while an employee account can only query leads assigned to that employee.
     *
     * @param request - LeadsListRequest
     *
     * @returns LeadsListResponse
     *
     * @param LeadsListRequest $request
     *
     * @return LeadsListResponse
     */
    public function leadsList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->leadsListWithOptions($request, $runtime);
    }

    /**
     * Queries the feedback records for a lead by lead ID, sorted in descending order by time.
     *
     * @param request - LeadsProcessRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LeadsProcessRecordsResponse
     *
     * @param LeadsProcessRecordsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return LeadsProcessRecordsResponse
     */
    public function leadsProcessRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->leadsId) {
            @$body['LeadsId'] = $request->leadsId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LeadsProcessRecords',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LeadsProcessRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the feedback records for a lead by lead ID, sorted in descending order by time.
     *
     * @param request - LeadsProcessRecordsRequest
     *
     * @returns LeadsProcessRecordsResponse
     *
     * @param LeadsProcessRecordsRequest $request
     *
     * @return LeadsProcessRecordsResponse
     */
    public function leadsProcessRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->leadsProcessRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the registration records of a lead customer based on the lead ID.
     *
     * @param request - LeadsReportRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LeadsReportRecordsResponse
     *
     * @param LeadsReportRecordsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return LeadsReportRecordsResponse
     */
    public function leadsReportRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->leadsId) {
            @$body['LeadsId'] = $request->leadsId;
        }

        if (null !== $request->pageNo) {
            @$body['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LeadsReportRecords',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LeadsReportRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the registration records of a lead customer based on the lead ID.
     *
     * @param request - LeadsReportRecordsRequest
     *
     * @returns LeadsReportRecordsResponse
     *
     * @param LeadsReportRecordsRequest $request
     *
     * @return LeadsReportRecordsResponse
     */
    public function leadsReportRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->leadsReportRecordsWithOptions($request, $runtime);
    }

    /**
     * Submits lead feedback information.
     *
     * @param request - LeadsSubmitFeedbackRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LeadsSubmitFeedbackResponse
     *
     * @param LeadsSubmitFeedbackRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return LeadsSubmitFeedbackResponse
     */
    public function leadsSubmitFeedbackWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->feedbackInfo) {
            @$body['FeedbackInfo'] = $request->feedbackInfo;
        }

        if (null !== $request->feedbackJson) {
            @$body['FeedbackJson'] = $request->feedbackJson;
        }

        if (null !== $request->leadsId) {
            @$body['LeadsId'] = $request->leadsId;
        }

        if (null !== $request->leadsStatus) {
            @$body['LeadsStatus'] = $request->leadsStatus;
        }

        if (null !== $request->noIntentionReason) {
            @$body['NoIntentionReason'] = $request->noIntentionReason;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LeadsSubmitFeedback',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LeadsSubmitFeedbackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits lead feedback information.
     *
     * @param request - LeadsSubmitFeedbackRequest
     *
     * @returns LeadsSubmitFeedbackResponse
     *
     * @param LeadsSubmitFeedbackRequest $request
     *
     * @return LeadsSubmitFeedbackResponse
     */
    public function leadsSubmitFeedback($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->leadsSubmitFeedbackWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query on outbound call records and returns information such as call records, call statuses, recording playback URLs, and automatic speech recognition (ASR) transcriptions. Data visibility is controlled based on the caller identity: the primary account can view all partner records, department administrators can view records of their department and sub-departments, and regular employees can view only their own records.
     *
     * @param request - OutboundQueryRecordListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OutboundQueryRecordListResponse
     *
     * @param OutboundQueryRecordListRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return OutboundQueryRecordListResponse
     */
    public function outboundQueryRecordListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callStatus) {
            @$query['CallStatus'] = $request->callStatus;
        }

        if (null !== $request->callTimeEnd) {
            @$query['CallTimeEnd'] = $request->callTimeEnd;
        }

        if (null !== $request->callTimeStart) {
            @$query['CallTimeStart'] = $request->callTimeStart;
        }

        if (null !== $request->callerName) {
            @$query['CallerName'] = $request->callerName;
        }

        if (null !== $request->customerName) {
            @$query['CustomerName'] = $request->customerName;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->leadName) {
            @$query['LeadName'] = $request->leadName;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->phoneLast4) {
            @$query['PhoneLast4'] = $request->phoneLast4;
        }

        if (null !== $request->sortField) {
            @$query['SortField'] = $request->sortField;
        }

        if (null !== $request->sortOrder) {
            @$query['SortOrder'] = $request->sortOrder;
        }

        $body = [];
        if (null !== $request->viewPartnerUid) {
            @$body['ViewPartnerUid'] = $request->viewPartnerUid;
        }

        if (null !== $request->viewRamUid) {
            @$body['ViewRamUid'] = $request->viewRamUid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'OutboundQueryRecordList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OutboundQueryRecordListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on outbound call records and returns information such as call records, call statuses, recording playback URLs, and automatic speech recognition (ASR) transcriptions. Data visibility is controlled based on the caller identity: the primary account can view all partner records, department administrators can view records of their department and sub-departments, and regular employees can view only their own records.
     *
     * @param request - OutboundQueryRecordListRequest
     *
     * @returns OutboundQueryRecordListResponse
     *
     * @param OutboundQueryRecordListRequest $request
     *
     * @return OutboundQueryRecordListResponse
     */
    public function outboundQueryRecordList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->outboundQueryRecordListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a visit.
     *
     * @param request - VisitDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VisitDetailResponse
     *
     * @param VisitDetailRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return VisitDetailResponse
     */
    public function visitDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->visitId) {
            @$body['VisitId'] = $request->visitId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'VisitDetail',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VisitDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a visit.
     *
     * @param request - VisitDetailRequest
     *
     * @returns VisitDetailResponse
     *
     * @param VisitDetailRequest $request
     *
     * @return VisitDetailResponse
     */
    public function visitDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->visitDetailWithOptions($request, $runtime);
    }

    /**
     * Performs a paged query on the visit list with paging support.
     *
     * @param request - VisitListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VisitListResponse
     *
     * @param VisitListRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return VisitListResponse
     */
    public function visitListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creatorName) {
            @$query['CreatorName'] = $request->creatorName;
        }

        $body = [];
        if (null !== $request->customerName) {
            @$body['CustomerName'] = $request->customerName;
        }

        if (null !== $request->customerUid) {
            @$body['CustomerUid'] = $request->customerUid;
        }

        if (null !== $request->pageNum) {
            @$body['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        if (null !== $request->visitBeginDate) {
            @$body['VisitBeginDate'] = $request->visitBeginDate;
        }

        if (null !== $request->visitEndDate) {
            @$body['VisitEndDate'] = $request->visitEndDate;
        }

        if (null !== $request->visitId) {
            @$body['VisitId'] = $request->visitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'VisitList',
            'version' => '2025-02-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VisitListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on the visit list with paging support.
     *
     * @param request - VisitListRequest
     *
     * @returns VisitListResponse
     *
     * @param VisitListRequest $request
     *
     * @return VisitListResponse
     */
    public function visitList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->visitListWithOptions($request, $runtime);
    }
}
