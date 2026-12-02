<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPlansResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPlansResponseBody\recoveryPlans\recoveryPlan;

class recoveryPlans extends Model
{
    /**
     * @var recoveryPlan[]
     */
    public $recoveryPlan;
    protected $_name = [
        'recoveryPlan' => 'recoveryPlan',
    ];

    public function validate()
    {
        if (\is_array($this->recoveryPlan)) {
            Model::validateArray($this->recoveryPlan);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->recoveryPlan) {
            if (\is_array($this->recoveryPlan)) {
                $res['recoveryPlan'] = [];
                $n1 = 0;
                foreach ($this->recoveryPlan as $item1) {
                    $res['recoveryPlan'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['recoveryPlan'])) {
            if (!empty($map['recoveryPlan'])) {
                $model->recoveryPlan = [];
                $n1 = 0;
                foreach ($map['recoveryPlan'] as $item1) {
                    $model->recoveryPlan[$n1] = recoveryPlan::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
