<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayQuotaRuleSubjectUsageResponseBody\data\periodCredit;

use AlibabaCloud\Dara\Model;

class packageBalance extends Model
{
    /**
     * @var string
     */
    public $configuredQuota;

    /**
     * @var string
     */
    public $overage;

    /**
     * @var string
     */
    public $quota;

    /**
     * @var string
     */
    public $remaining;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $used;
    protected $_name = [
        'configuredQuota' => 'configuredQuota',
        'overage' => 'overage',
        'quota' => 'quota',
        'remaining' => 'remaining',
        'startTime' => 'startTime',
        'status' => 'status',
        'used' => 'used',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->configuredQuota) {
            $res['configuredQuota'] = $this->configuredQuota;
        }

        if (null !== $this->overage) {
            $res['overage'] = $this->overage;
        }

        if (null !== $this->quota) {
            $res['quota'] = $this->quota;
        }

        if (null !== $this->remaining) {
            $res['remaining'] = $this->remaining;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->used) {
            $res['used'] = $this->used;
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
        if (isset($map['configuredQuota'])) {
            $model->configuredQuota = $map['configuredQuota'];
        }

        if (isset($map['overage'])) {
            $model->overage = $map['overage'];
        }

        if (isset($map['quota'])) {
            $model->quota = $map['quota'];
        }

        if (isset($map['remaining'])) {
            $model->remaining = $map['remaining'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['used'])) {
            $model->used = $map['used'];
        }

        return $model;
    }
}
