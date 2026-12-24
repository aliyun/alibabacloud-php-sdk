<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models\ListApprovalsResponseBody;

use AlibabaCloud\Dara\Model;

class approvals extends Model
{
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
    public $clientAgentName;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $expiredAt;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $requesterPrincipalId;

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
        'agentScene' => 'AgentScene',
        'approvalReqId' => 'ApprovalReqId',
        'clientAgentName' => 'ClientAgentName',
        'createdAt' => 'CreatedAt',
        'expiredAt' => 'ExpiredAt',
        'regionId' => 'RegionId',
        'requesterPrincipalId' => 'RequesterPrincipalId',
        'requesterPrincipalType' => 'RequesterPrincipalType',
        'riskSummary' => 'RiskSummary',
        'serverAgentName' => 'ServerAgentName',
        'status' => 'Status',
        'title' => 'Title',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentScene) {
            $res['AgentScene'] = $this->agentScene;
        }

        if (null !== $this->approvalReqId) {
            $res['ApprovalReqId'] = $this->approvalReqId;
        }

        if (null !== $this->clientAgentName) {
            $res['ClientAgentName'] = $this->clientAgentName;
        }

        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->expiredAt) {
            $res['ExpiredAt'] = $this->expiredAt;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requesterPrincipalId) {
            $res['RequesterPrincipalId'] = $this->requesterPrincipalId;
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
        if (isset($map['AgentScene'])) {
            $model->agentScene = $map['AgentScene'];
        }

        if (isset($map['ApprovalReqId'])) {
            $model->approvalReqId = $map['ApprovalReqId'];
        }

        if (isset($map['ClientAgentName'])) {
            $model->clientAgentName = $map['ClientAgentName'];
        }

        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['ExpiredAt'])) {
            $model->expiredAt = $map['ExpiredAt'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequesterPrincipalId'])) {
            $model->requesterPrincipalId = $map['RequesterPrincipalId'];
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
