<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\inventories\cancellationPolicy;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\inventories\mealPlan;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\inventories\providerOriginalRate;

class inventories extends Model
{
    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var string
     */
    public $rateType;

    /**
     * @var bool
     */
    public $breakfastIncluded;

    /**
     * @var mealPlan
     */
    public $mealPlan;

    /**
     * @var bool
     */
    public $wifiIncluded;

    /**
     * @var string
     */
    public $currency;

    /**
     * @var providerOriginalRate
     */
    public $providerOriginalRate;

    /**
     * @var int
     */
    public $numChargedRooms;

    /**
     * @var bool
     */
    public $refundable;

    /**
     * @var cancellationPolicy
     */
    public $cancellationPolicy;

    /**
     * @var float
     */
    public $commissionRate;
    protected $_name = [
        'availabilityToken' => 'availabilityToken',
        'rateType' => 'rateType',
        'breakfastIncluded' => 'breakfastIncluded',
        'mealPlan' => 'mealPlan',
        'wifiIncluded' => 'wifiIncluded',
        'currency' => 'currency',
        'providerOriginalRate' => 'providerOriginalRate',
        'numChargedRooms' => 'numChargedRooms',
        'refundable' => 'refundable',
        'cancellationPolicy' => 'cancellationPolicy',
        'commissionRate' => 'commissionRate',
    ];

    public function validate()
    {
        if (null !== $this->mealPlan) {
            $this->mealPlan->validate();
        }
        if (null !== $this->providerOriginalRate) {
            $this->providerOriginalRate->validate();
        }
        if (null !== $this->cancellationPolicy) {
            $this->cancellationPolicy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->rateType) {
            $res['rateType'] = $this->rateType;
        }

        if (null !== $this->breakfastIncluded) {
            $res['breakfastIncluded'] = $this->breakfastIncluded;
        }

        if (null !== $this->mealPlan) {
            $res['mealPlan'] = null !== $this->mealPlan ? $this->mealPlan->toArray($noStream) : $this->mealPlan;
        }

        if (null !== $this->wifiIncluded) {
            $res['wifiIncluded'] = $this->wifiIncluded;
        }

        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->providerOriginalRate) {
            $res['providerOriginalRate'] = null !== $this->providerOriginalRate ? $this->providerOriginalRate->toArray($noStream) : $this->providerOriginalRate;
        }

        if (null !== $this->numChargedRooms) {
            $res['numChargedRooms'] = $this->numChargedRooms;
        }

        if (null !== $this->refundable) {
            $res['refundable'] = $this->refundable;
        }

        if (null !== $this->cancellationPolicy) {
            $res['cancellationPolicy'] = null !== $this->cancellationPolicy ? $this->cancellationPolicy->toArray($noStream) : $this->cancellationPolicy;
        }

        if (null !== $this->commissionRate) {
            $res['commissionRate'] = $this->commissionRate;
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
        if (isset($map['availabilityToken'])) {
            $model->availabilityToken = $map['availabilityToken'];
        }

        if (isset($map['rateType'])) {
            $model->rateType = $map['rateType'];
        }

        if (isset($map['breakfastIncluded'])) {
            $model->breakfastIncluded = $map['breakfastIncluded'];
        }

        if (isset($map['mealPlan'])) {
            $model->mealPlan = mealPlan::fromMap($map['mealPlan']);
        }

        if (isset($map['wifiIncluded'])) {
            $model->wifiIncluded = $map['wifiIncluded'];
        }

        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['providerOriginalRate'])) {
            $model->providerOriginalRate = providerOriginalRate::fromMap($map['providerOriginalRate']);
        }

        if (isset($map['numChargedRooms'])) {
            $model->numChargedRooms = $map['numChargedRooms'];
        }

        if (isset($map['refundable'])) {
            $model->refundable = $map['refundable'];
        }

        if (isset($map['cancellationPolicy'])) {
            $model->cancellationPolicy = cancellationPolicy::fromMap($map['cancellationPolicy']);
        }

        if (isset($map['commissionRate'])) {
            $model->commissionRate = $map['commissionRate'];
        }

        return $model;
    }
}
