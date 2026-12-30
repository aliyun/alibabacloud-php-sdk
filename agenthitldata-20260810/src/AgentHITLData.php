<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalRequest;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponse;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\ListApprovalsRequest;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\ListApprovalsResponse;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\ProcessApprovalRequest;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\ProcessApprovalResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class AgentHITLData extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'AgentHITLData';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = '';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('agenthitldata', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/agenthitldata-20260810')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/agenthitldata-20260810') ?: 'u';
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
     * Queries the details of an approval request based on the approval request ID, including the action plan, risk summary, approval status, assigned approvers, and actual processing records. You can obtain the approval request ID by calling ListApprovals.
     *
     * @param request - GetApprovalRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApprovalResponse
     *
     * @param GetApprovalRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetApprovalResponse
     */
    public function getApprovalWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->approvalReqId) {
            @$query['ApprovalReqId'] = $request->approvalReqId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApproval',
            'version' => '2026-08-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApprovalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an approval request based on the approval request ID, including the action plan, risk summary, approval status, assigned approvers, and actual processing records. You can obtain the approval request ID by calling ListApprovals.
     *
     * @param request - GetApprovalRequest
     *
     * @returns GetApprovalResponse
     *
     * @param GetApprovalRequest $request
     *
     * @return GetApprovalResponse
     */
    public function getApproval($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApprovalWithOptions($request, $runtime);
    }

    /**
     * Queries approval summaries by view with paging and supports filtering by approval status. You can invoke GetApprovalDetail with the returned approval ID to view the operation plan and approver information.
     *
     * @param request - ListApprovalsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApprovalsResponse
     *
     * @param ListApprovalsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListApprovalsResponse
     */
    public function listApprovalsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->statusFilter) {
            @$query['StatusFilter'] = $request->statusFilter;
        }

        if (null !== $request->viewType) {
            @$query['ViewType'] = $request->viewType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApprovals',
            'version' => '2026-08-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApprovalsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries approval summaries by view with paging and supports filtering by approval status. You can invoke GetApprovalDetail with the returned approval ID to view the operation plan and approver information.
     *
     * @param request - ListApprovalsRequest
     *
     * @returns ListApprovalsResponse
     *
     * @param ListApprovalsRequest $request
     *
     * @return ListApprovalsResponse
     */
    public function listApprovals($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApprovalsWithOptions($request, $runtime);
    }

    /**
     * Approves, rejects, or recalls a pending approval ticket and returns the processed status. You can use GetApprovalDetail to view the operation plan, current status, and designated approvers.
     *
     * @param request - ProcessApprovalRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ProcessApprovalResponse
     *
     * @param ProcessApprovalRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ProcessApprovalResponse
     */
    public function processApprovalWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->approvalReqId) {
            @$query['ApprovalReqId'] = $request->approvalReqId;
        }

        if (null !== $request->decision) {
            @$query['Decision'] = $request->decision;
        }

        if (null !== $request->postApprovalExecutionMode) {
            @$query['PostApprovalExecutionMode'] = $request->postApprovalExecutionMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ProcessApproval',
            'version' => '2026-08-10',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ProcessApprovalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Approves, rejects, or recalls a pending approval ticket and returns the processed status. You can use GetApprovalDetail to view the operation plan, current status, and designated approvers.
     *
     * @param request - ProcessApprovalRequest
     *
     * @returns ProcessApprovalResponse
     *
     * @param ProcessApprovalRequest $request
     *
     * @return ProcessApprovalResponse
     */
    public function processApproval($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->processApprovalWithOptions($request, $runtime);
    }
}
