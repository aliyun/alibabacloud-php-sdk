<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponseBody\assignedApproverInfo;

use AlibabaCloud\Dara\Model;

class approvers extends Model
{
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
    protected $_name = [
        'approverPrincipalId' => 'ApproverPrincipalId',
        'approverPrincipalName' => 'ApproverPrincipalName',
        'approverPrincipalType' => 'ApproverPrincipalType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->approverPrincipalId) {
            $res['ApproverPrincipalId'] = $this->approverPrincipalId;
        }

        if (null !== $this->approverPrincipalName) {
            $res['ApproverPrincipalName'] = $this->approverPrincipalName;
        }

        if (null !== $this->approverPrincipalType) {
            $res['ApproverPrincipalType'] = $this->approverPrincipalType;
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
        if (isset($map['ApproverPrincipalId'])) {
            $model->approverPrincipalId = $map['ApproverPrincipalId'];
        }

        if (isset($map['ApproverPrincipalName'])) {
            $model->approverPrincipalName = $map['ApproverPrincipalName'];
        }

        if (isset($map['ApproverPrincipalType'])) {
            $model->approverPrincipalType = $map['ApproverPrincipalType'];
        }

        return $model;
    }
}
