<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\GetAgentUsageEntitlementResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $deductedCredits;

    /**
     * @var string[]
     */
    public $instanceIds;

    /**
     * @var string
     */
    public $period;

    /**
     * @var string
     */
    public $plan;

    /**
     * @var bool
     */
    public $postpayAvailable;

    /**
     * @var string
     */
    public $remainingCredits;

    /**
     * @var string
     */
    public $resetDate;

    /**
     * @var string
     */
    public $timezone;

    /**
     * @var string
     */
    public $totalCredits;
    protected $_name = [
        'deductedCredits' => 'DeductedCredits',
        'instanceIds' => 'InstanceIds',
        'period' => 'Period',
        'plan' => 'Plan',
        'postpayAvailable' => 'PostpayAvailable',
        'remainingCredits' => 'RemainingCredits',
        'resetDate' => 'ResetDate',
        'timezone' => 'Timezone',
        'totalCredits' => 'TotalCredits',
    ];

    public function validate()
    {
        if (\is_array($this->instanceIds)) {
            Model::validateArray($this->instanceIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deductedCredits) {
            $res['DeductedCredits'] = $this->deductedCredits;
        }

        if (null !== $this->instanceIds) {
            if (\is_array($this->instanceIds)) {
                $res['InstanceIds'] = [];
                $n1 = 0;
                foreach ($this->instanceIds as $item1) {
                    $res['InstanceIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->period) {
            $res['Period'] = $this->period;
        }

        if (null !== $this->plan) {
            $res['Plan'] = $this->plan;
        }

        if (null !== $this->postpayAvailable) {
            $res['PostpayAvailable'] = $this->postpayAvailable;
        }

        if (null !== $this->remainingCredits) {
            $res['RemainingCredits'] = $this->remainingCredits;
        }

        if (null !== $this->resetDate) {
            $res['ResetDate'] = $this->resetDate;
        }

        if (null !== $this->timezone) {
            $res['Timezone'] = $this->timezone;
        }

        if (null !== $this->totalCredits) {
            $res['TotalCredits'] = $this->totalCredits;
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
        if (isset($map['DeductedCredits'])) {
            $model->deductedCredits = $map['DeductedCredits'];
        }

        if (isset($map['InstanceIds'])) {
            if (!empty($map['InstanceIds'])) {
                $model->instanceIds = [];
                $n1 = 0;
                foreach ($map['InstanceIds'] as $item1) {
                    $model->instanceIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Period'])) {
            $model->period = $map['Period'];
        }

        if (isset($map['Plan'])) {
            $model->plan = $map['Plan'];
        }

        if (isset($map['PostpayAvailable'])) {
            $model->postpayAvailable = $map['PostpayAvailable'];
        }

        if (isset($map['RemainingCredits'])) {
            $model->remainingCredits = $map['RemainingCredits'];
        }

        if (isset($map['ResetDate'])) {
            $model->resetDate = $map['ResetDate'];
        }

        if (isset($map['Timezone'])) {
            $model->timezone = $map['Timezone'];
        }

        if (isset($map['TotalCredits'])) {
            $model->totalCredits = $map['TotalCredits'];
        }

        return $model;
    }
}
