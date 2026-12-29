<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ListGatewayQuotaRuleSubjectPackageOperationsResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $afterQuota;

    /**
     * @var string
     */
    public $beforeQuota;

    /**
     * @var string
     */
    public $delta;

    /**
     * @var string
     */
    public $operationId;

    /**
     * @var int
     */
    public $operationTime;

    /**
     * @var string
     */
    public $operationType;

    /**
     * @var string
     */
    public $operator;

    /**
     * @var string
     */
    public $periodType;

    /**
     * @var string
     */
    public $previousPeriodType;

    /**
     * @var int
     */
    public $previousWindowEnd;

    /**
     * @var int
     */
    public $previousWindowStart;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var string
     */
    public $resetReason;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $windowEnd;

    /**
     * @var int
     */
    public $windowStart;
    protected $_name = [
        'afterQuota' => 'afterQuota',
        'beforeQuota' => 'beforeQuota',
        'delta' => 'delta',
        'operationId' => 'operationId',
        'operationTime' => 'operationTime',
        'operationType' => 'operationType',
        'operator' => 'operator',
        'periodType' => 'periodType',
        'previousPeriodType' => 'previousPeriodType',
        'previousWindowEnd' => 'previousWindowEnd',
        'previousWindowStart' => 'previousWindowStart',
        'remark' => 'remark',
        'resetReason' => 'resetReason',
        'status' => 'status',
        'windowEnd' => 'windowEnd',
        'windowStart' => 'windowStart',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->afterQuota) {
            $res['afterQuota'] = $this->afterQuota;
        }

        if (null !== $this->beforeQuota) {
            $res['beforeQuota'] = $this->beforeQuota;
        }

        if (null !== $this->delta) {
            $res['delta'] = $this->delta;
        }

        if (null !== $this->operationId) {
            $res['operationId'] = $this->operationId;
        }

        if (null !== $this->operationTime) {
            $res['operationTime'] = $this->operationTime;
        }

        if (null !== $this->operationType) {
            $res['operationType'] = $this->operationType;
        }

        if (null !== $this->operator) {
            $res['operator'] = $this->operator;
        }

        if (null !== $this->periodType) {
            $res['periodType'] = $this->periodType;
        }

        if (null !== $this->previousPeriodType) {
            $res['previousPeriodType'] = $this->previousPeriodType;
        }

        if (null !== $this->previousWindowEnd) {
            $res['previousWindowEnd'] = $this->previousWindowEnd;
        }

        if (null !== $this->previousWindowStart) {
            $res['previousWindowStart'] = $this->previousWindowStart;
        }

        if (null !== $this->remark) {
            $res['remark'] = $this->remark;
        }

        if (null !== $this->resetReason) {
            $res['resetReason'] = $this->resetReason;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->windowEnd) {
            $res['windowEnd'] = $this->windowEnd;
        }

        if (null !== $this->windowStart) {
            $res['windowStart'] = $this->windowStart;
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
        if (isset($map['afterQuota'])) {
            $model->afterQuota = $map['afterQuota'];
        }

        if (isset($map['beforeQuota'])) {
            $model->beforeQuota = $map['beforeQuota'];
        }

        if (isset($map['delta'])) {
            $model->delta = $map['delta'];
        }

        if (isset($map['operationId'])) {
            $model->operationId = $map['operationId'];
        }

        if (isset($map['operationTime'])) {
            $model->operationTime = $map['operationTime'];
        }

        if (isset($map['operationType'])) {
            $model->operationType = $map['operationType'];
        }

        if (isset($map['operator'])) {
            $model->operator = $map['operator'];
        }

        if (isset($map['periodType'])) {
            $model->periodType = $map['periodType'];
        }

        if (isset($map['previousPeriodType'])) {
            $model->previousPeriodType = $map['previousPeriodType'];
        }

        if (isset($map['previousWindowEnd'])) {
            $model->previousWindowEnd = $map['previousWindowEnd'];
        }

        if (isset($map['previousWindowStart'])) {
            $model->previousWindowStart = $map['previousWindowStart'];
        }

        if (isset($map['remark'])) {
            $model->remark = $map['remark'];
        }

        if (isset($map['resetReason'])) {
            $model->resetReason = $map['resetReason'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['windowEnd'])) {
            $model->windowEnd = $map['windowEnd'];
        }

        if (isset($map['windowStart'])) {
            $model->windowStart = $map['windowStart'];
        }

        return $model;
    }
}
