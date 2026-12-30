<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models;

use AlibabaCloud\Dara\Model;

class ProcessApprovalRequest extends Model
{
    /**
     * @var string
     */
    public $approvalReqId;

    /**
     * @var string
     */
    public $decision;

    /**
     * @var string
     */
    public $postApprovalExecutionMode;
    protected $_name = [
        'approvalReqId' => 'ApprovalReqId',
        'decision' => 'Decision',
        'postApprovalExecutionMode' => 'PostApprovalExecutionMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->approvalReqId) {
            $res['ApprovalReqId'] = $this->approvalReqId;
        }

        if (null !== $this->decision) {
            $res['Decision'] = $this->decision;
        }

        if (null !== $this->postApprovalExecutionMode) {
            $res['PostApprovalExecutionMode'] = $this->postApprovalExecutionMode;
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
        if (isset($map['ApprovalReqId'])) {
            $model->approvalReqId = $map['ApprovalReqId'];
        }

        if (isset($map['Decision'])) {
            $model->decision = $map['Decision'];
        }

        if (isset($map['PostApprovalExecutionMode'])) {
            $model->postApprovalExecutionMode = $map['PostApprovalExecutionMode'];
        }

        return $model;
    }
}
