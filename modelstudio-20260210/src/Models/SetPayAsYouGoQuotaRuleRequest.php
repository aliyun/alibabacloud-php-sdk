<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210\Models;

use AlibabaCloud\Dara\Model;

class SetPayAsYouGoQuotaRuleRequest extends Model
{
    /**
     * @var string
     */
    public $accSubObjType;

    /**
     * @var string[]
     */
    public $accSubObjValues;

    /**
     * @var string
     */
    public $alertStatus;

    /**
     * @var float
     */
    public $alertThresholdAmount;

    /**
     * @var string
     */
    public $status;

    /**
     * @var float
     */
    public $thresholdAmount;
    protected $_name = [
        'accSubObjType' => 'accSubObjType',
        'accSubObjValues' => 'accSubObjValues',
        'alertStatus' => 'alertStatus',
        'alertThresholdAmount' => 'alertThresholdAmount',
        'status' => 'status',
        'thresholdAmount' => 'thresholdAmount',
    ];

    public function validate()
    {
        if (\is_array($this->accSubObjValues)) {
            Model::validateArray($this->accSubObjValues);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accSubObjType) {
            $res['accSubObjType'] = $this->accSubObjType;
        }

        if (null !== $this->accSubObjValues) {
            if (\is_array($this->accSubObjValues)) {
                $res['accSubObjValues'] = [];
                $n1 = 0;
                foreach ($this->accSubObjValues as $item1) {
                    $res['accSubObjValues'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->alertStatus) {
            $res['alertStatus'] = $this->alertStatus;
        }

        if (null !== $this->alertThresholdAmount) {
            $res['alertThresholdAmount'] = $this->alertThresholdAmount;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->thresholdAmount) {
            $res['thresholdAmount'] = $this->thresholdAmount;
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
        if (isset($map['accSubObjType'])) {
            $model->accSubObjType = $map['accSubObjType'];
        }

        if (isset($map['accSubObjValues'])) {
            if (!empty($map['accSubObjValues'])) {
                $model->accSubObjValues = [];
                $n1 = 0;
                foreach ($map['accSubObjValues'] as $item1) {
                    $model->accSubObjValues[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['alertStatus'])) {
            $model->alertStatus = $map['alertStatus'];
        }

        if (isset($map['alertThresholdAmount'])) {
            $model->alertThresholdAmount = $map['alertThresholdAmount'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['thresholdAmount'])) {
            $model->thresholdAmount = $map['thresholdAmount'];
        }

        return $model;
    }
}
