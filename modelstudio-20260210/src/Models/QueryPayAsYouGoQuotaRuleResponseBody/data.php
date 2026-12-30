<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210\Models\QueryPayAsYouGoQuotaRuleResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $accSubObjType;

    /**
     * @var string
     */
    public $accSubObjValue;

    /**
     * @var string
     */
    public $alertStatus;

    /**
     * @var float
     */
    public $alertThresholdAmount;

    /**
     * @var float
     */
    public $currentAmount;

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
        'accSubObjValue' => 'accSubObjValue',
        'alertStatus' => 'alertStatus',
        'alertThresholdAmount' => 'alertThresholdAmount',
        'currentAmount' => 'currentAmount',
        'status' => 'status',
        'thresholdAmount' => 'thresholdAmount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accSubObjType) {
            $res['accSubObjType'] = $this->accSubObjType;
        }

        if (null !== $this->accSubObjValue) {
            $res['accSubObjValue'] = $this->accSubObjValue;
        }

        if (null !== $this->alertStatus) {
            $res['alertStatus'] = $this->alertStatus;
        }

        if (null !== $this->alertThresholdAmount) {
            $res['alertThresholdAmount'] = $this->alertThresholdAmount;
        }

        if (null !== $this->currentAmount) {
            $res['currentAmount'] = $this->currentAmount;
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

        if (isset($map['accSubObjValue'])) {
            $model->accSubObjValue = $map['accSubObjValue'];
        }

        if (isset($map['alertStatus'])) {
            $model->alertStatus = $map['alertStatus'];
        }

        if (isset($map['alertThresholdAmount'])) {
            $model->alertThresholdAmount = $map['alertThresholdAmount'];
        }

        if (isset($map['currentAmount'])) {
            $model->currentAmount = $map['currentAmount'];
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
