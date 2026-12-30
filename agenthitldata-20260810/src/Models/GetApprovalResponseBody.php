<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponseBody\assignedApproverInfo;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponseBody\postApprovalExecution;

class GetApprovalResponseBody extends Model
{
    /**
     * @var string
     */
    public $actionPlan;

    /**
     * @var string
     */
    public $agentScene;

    /**
     * @var string
     */
    public $approvalReqId;

    /**
     * @var string
     */
    public $approvedAt;

    /**
     * @var string
     */
    public $approverPrincipalId;

    /**
     * @var string
     */
    public $approverPrincipalName;

    /**
     * @var string
     */
    public $approverPrincipalType;

    /**
     * @var assignedApproverInfo
     */
    public $assignedApproverInfo;

    /**
     * @var string
     */
    public $clientAgentName;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $expiredAt;

    /**
     * @var postApprovalExecution
     */
    public $postApprovalExecution;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $requesterPrincipalId;

    /**
     * @var string
     */
    public $requesterPrincipalName;

    /**
     * @var string
     */
    public $requesterPrincipalType;

    /**
     * @var string
     */
    public $riskSummary;

    /**
     * @var string
     */
    public $serverAgentName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'actionPlan' => 'ActionPlan',
        'agentScene' => 'AgentScene',
        'approvalReqId' => 'ApprovalReqId',
        'approvedAt' => 'ApprovedAt',
        'approverPrincipalId' => 'ApproverPrincipalId',
        'approverPrincipalName' => 'ApproverPrincipalName',
        'approverPrincipalType' => 'ApproverPrincipalType',
        'assignedApproverInfo' => 'AssignedApproverInfo',
        'clientAgentName' => 'ClientAgentName',
        'createdAt' => 'CreatedAt',
        'description' => 'Description',
        'expiredAt' => 'ExpiredAt',
        'postApprovalExecution' => 'PostApprovalExecution',
        'regionId' => 'RegionId',
        'requestId' => 'RequestId',
        'requesterPrincipalId' => 'RequesterPrincipalId',
        'requesterPrincipalName' => 'RequesterPrincipalName',
        'requesterPrincipalType' => 'RequesterPrincipalType',
        'riskSummary' => 'RiskSummary',
        'serverAgentName' => 'ServerAgentName',
        'status' => 'Status',
        'title' => 'Title',
    ];

    public function validate()
    {
        if (null !== $this->assignedApproverInfo) {
            $this->assignedApproverInfo->validate();
        }
        if (null !== $this->postApprovalExecution) {
            $this->postApprovalExecution->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionPlan) {
            $res['ActionPlan'] = $this->actionPlan;
        }

        if (null !== $this->agentScene) {
            $res['AgentScene'] = $this->agentScene;
        }

        if (null !== $this->approvalReqId) {
            $res['ApprovalReqId'] = $this->approvalReqId;
        }

        if (null !== $this->approvedAt) {
            $res['ApprovedAt'] = $this->approvedAt;
        }

        if (null !== $this->approverPrincipalId) {
            $res['ApproverPrincipalId'] = $this->approverPrincipalId;
        }

        if (null !== $this->approverPrincipalName) {
            $res['ApproverPrincipalName'] = $this->approverPrincipalName;
        }

        if (null !== $this->approverPrincipalType) {
            $res['ApproverPrincipalType'] = $this->approverPrincipalType;
        }

        if (null !== $this->assignedApproverInfo) {
            $res['AssignedApproverInfo'] = null !== $this->assignedApproverInfo ? $this->assignedApproverInfo->toArray($noStream) : $this->assignedApproverInfo;
        }

        if (null !== $this->clientAgentName) {
            $res['ClientAgentName'] = $this->clientAgentName;
        }

        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->expiredAt) {
            $res['ExpiredAt'] = $this->expiredAt;
        }

        if (null !== $this->postApprovalExecution) {
            $res['PostApprovalExecution'] = null !== $this->postApprovalExecution ? $this->postApprovalExecution->toArray($noStream) : $this->postApprovalExecution;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->requesterPrincipalId) {
            $res['RequesterPrincipalId'] = $this->requesterPrincipalId;
        }

        if (null !== $this->requesterPrincipalName) {
            $res['RequesterPrincipalName'] = $this->requesterPrincipalName;
        }

        if (null !== $this->requesterPrincipalType) {
            $res['RequesterPrincipalType'] = $this->requesterPrincipalType;
        }

        if (null !== $this->riskSummary) {
            $res['RiskSummary'] = $this->riskSummary;
        }

        if (null !== $this->serverAgentName) {
            $res['ServerAgentName'] = $this->serverAgentName;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['ActionPlan'])) {
            $model->actionPlan = $map['ActionPlan'];
        }

        if (isset($map['AgentScene'])) {
            $model->agentScene = $map['AgentScene'];
        }

        if (isset($map['ApprovalReqId'])) {
            $model->approvalReqId = $map['ApprovalReqId'];
        }

        if (isset($map['ApprovedAt'])) {
            $model->approvedAt = $map['ApprovedAt'];
        }

        if (isset($map['ApproverPrincipalId'])) {
            $model->approverPrincipalId = $map['ApproverPrincipalId'];
        }

        if (isset($map['ApproverPrincipalName'])) {
            $model->approverPrincipalName = $map['ApproverPrincipalName'];
        }

        if (isset($map['ApproverPrincipalType'])) {
            $model->approverPrincipalType = $map['ApproverPrincipalType'];
        }

        if (isset($map['AssignedApproverInfo'])) {
            $model->assignedApproverInfo = assignedApproverInfo::fromMap($map['AssignedApproverInfo']);
        }

        if (isset($map['ClientAgentName'])) {
            $model->clientAgentName = $map['ClientAgentName'];
        }

        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ExpiredAt'])) {
            $model->expiredAt = $map['ExpiredAt'];
        }

        if (isset($map['PostApprovalExecution'])) {
            $model->postApprovalExecution = postApprovalExecution::fromMap($map['PostApprovalExecution']);
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RequesterPrincipalId'])) {
            $model->requesterPrincipalId = $map['RequesterPrincipalId'];
        }

        if (isset($map['RequesterPrincipalName'])) {
            $model->requesterPrincipalName = $map['RequesterPrincipalName'];
        }

        if (isset($map['RequesterPrincipalType'])) {
            $model->requesterPrincipalType = $map['RequesterPrincipalType'];
        }

        if (isset($map['RiskSummary'])) {
            $model->riskSummary = $map['RiskSummary'];
        }

        if (isset($map['ServerAgentName'])) {
            $model->serverAgentName = $map['ServerAgentName'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
