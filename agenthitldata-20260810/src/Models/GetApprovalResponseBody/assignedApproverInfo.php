<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentHITLData\V20260810\Models\GetApprovalResponseBody\assignedApproverInfo\approvers;

class assignedApproverInfo extends Model
{
    /**
     * @var approvers[]
     */
    public $approvers;
    protected $_name = [
        'approvers' => 'Approvers',
    ];

    public function validate()
    {
        if (\is_array($this->approvers)) {
            Model::validateArray($this->approvers);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->approvers) {
            if (\is_array($this->approvers)) {
                $res['Approvers'] = [];
                $n1 = 0;
                foreach ($this->approvers as $item1) {
                    $res['Approvers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Approvers'])) {
            if (!empty($map['Approvers'])) {
                $model->approvers = [];
                $n1 = 0;
                foreach ($map['Approvers'] as $item1) {
                    $model->approvers[$n1] = approvers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
