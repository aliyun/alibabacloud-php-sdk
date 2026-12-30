<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayQuotaRuleSubjectUsageResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayQuotaRuleSubjectUsageResponseBody\data\periodCredit\base;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayQuotaRuleSubjectUsageResponseBody\data\periodCredit\packageBalance;

class periodCredit extends Model
{
    /**
     * @var string
     */
    public $available;

    /**
     * @var base
     */
    public $base;

    /**
     * @var bool
     */
    public $canRecharge;

    /**
     * @var packageBalance
     */
    public $packageBalance;

    /**
     * @var bool
     */
    public $pendingRecharge;

    /**
     * @var string
     */
    public $periodType;

    /**
     * @var string
     */
    public $rechargeContext;

    /**
     * @var string
     */
    public $timezone;

    /**
     * @var string
     */
    public $totalUsed;

    /**
     * @var string
     */
    public $usageStatus;

    /**
     * @var string
     */
    public $windowAlignment;

    /**
     * @var int
     */
    public $windowEnd;

    /**
     * @var int
     */
    public $windowStart;
    protected $_name = [
        'available' => 'available',
        'base' => 'base',
        'canRecharge' => 'canRecharge',
        'packageBalance' => 'packageBalance',
        'pendingRecharge' => 'pendingRecharge',
        'periodType' => 'periodType',
        'rechargeContext' => 'rechargeContext',
        'timezone' => 'timezone',
        'totalUsed' => 'totalUsed',
        'usageStatus' => 'usageStatus',
        'windowAlignment' => 'windowAlignment',
        'windowEnd' => 'windowEnd',
        'windowStart' => 'windowStart',
    ];

    public function validate()
    {
        if (null !== $this->base) {
            $this->base->validate();
        }
        if (null !== $this->packageBalance) {
            $this->packageBalance->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->available) {
            $res['available'] = $this->available;
        }

        if (null !== $this->base) {
            $res['base'] = null !== $this->base ? $this->base->toArray($noStream) : $this->base;
        }

        if (null !== $this->canRecharge) {
            $res['canRecharge'] = $this->canRecharge;
        }

        if (null !== $this->packageBalance) {
            $res['packageBalance'] = null !== $this->packageBalance ? $this->packageBalance->toArray($noStream) : $this->packageBalance;
        }

        if (null !== $this->pendingRecharge) {
            $res['pendingRecharge'] = $this->pendingRecharge;
        }

        if (null !== $this->periodType) {
            $res['periodType'] = $this->periodType;
        }

        if (null !== $this->rechargeContext) {
            $res['rechargeContext'] = $this->rechargeContext;
        }

        if (null !== $this->timezone) {
            $res['timezone'] = $this->timezone;
        }

        if (null !== $this->totalUsed) {
            $res['totalUsed'] = $this->totalUsed;
        }

        if (null !== $this->usageStatus) {
            $res['usageStatus'] = $this->usageStatus;
        }

        if (null !== $this->windowAlignment) {
            $res['windowAlignment'] = $this->windowAlignment;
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
        if (isset($map['available'])) {
            $model->available = $map['available'];
        }

        if (isset($map['base'])) {
            $model->base = base::fromMap($map['base']);
        }

        if (isset($map['canRecharge'])) {
            $model->canRecharge = $map['canRecharge'];
        }

        if (isset($map['packageBalance'])) {
            $model->packageBalance = packageBalance::fromMap($map['packageBalance']);
        }

        if (isset($map['pendingRecharge'])) {
            $model->pendingRecharge = $map['pendingRecharge'];
        }

        if (isset($map['periodType'])) {
            $model->periodType = $map['periodType'];
        }

        if (isset($map['rechargeContext'])) {
            $model->rechargeContext = $map['rechargeContext'];
        }

        if (isset($map['timezone'])) {
            $model->timezone = $map['timezone'];
        }

        if (isset($map['totalUsed'])) {
            $model->totalUsed = $map['totalUsed'];
        }

        if (isset($map['usageStatus'])) {
            $model->usageStatus = $map['usageStatus'];
        }

        if (isset($map['windowAlignment'])) {
            $model->windowAlignment = $map['windowAlignment'];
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
