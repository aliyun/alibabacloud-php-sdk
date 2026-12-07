<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models;

use AlibabaCloud\Dara\Model;

class GetApprovalRequest extends Model
{
    /**
     * @var string
     */
    public $approvalReqId;
    protected $_name = [
        'approvalReqId' => 'ApprovalReqId',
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

        return $model;
    }
}
