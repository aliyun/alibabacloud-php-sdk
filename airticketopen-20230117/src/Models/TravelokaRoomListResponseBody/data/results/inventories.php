<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\inventories\cancellationPolicy;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\inventories\mealPlan;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\inventories\providerOriginalRate;

class inventories extends Model
{
    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var bool
     */
    public $breakfastIncluded;

    /**
     * @var cancellationPolicy
     */
    public $cancellationPolicy;

    /**
     * @var float
     */
    public $commissionRate;

    /**
     * @var string
     */
    public $currency;

    /**
     * @var mealPlan
     */
    public $mealPlan;

    /**
     * @var int
     */
    public $numChargedRooms;

    /**
     * @var providerOriginalRate
     */
    public $providerOriginalRate;

    /**
     * @var string
     */
    public $rateType;

    /**
     * @var bool
     */
    public $refundable;

    /**
     * @var bool
     */
    public $wifiIncluded;
    protected $_name = [
        'availabilityToken' => 'availabilityToken',
        'breakfastIncluded' => 'breakfastIncluded',
        'cancellationPolicy' => 'cancellationPolicy',
        'commissionRate' => 'commissionRate',
        'currency' => 'currency',
        'mealPlan' => 'mealPlan',
        'numChargedRooms' => 'numChargedRooms',
        'providerOriginalRate' => 'providerOriginalRate',
        'rateType' => 'rateType',
        'refundable' => 'refundable',
        'wifiIncluded' => 'wifiIncluded',
    ];

    public function validate()
    {
        if (null !== $this->cancellationPolicy) {
            $this->cancellationPolicy->validate();
        }
        if (null !== $this->mealPlan) {
            $this->mealPlan->validate();
        }
        if (null !== $this->providerOriginalRate) {
            $this->providerOriginalRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->breakfastIncluded) {
            $res['breakfastIncluded'] = $this->breakfastIncluded;
        }

        if (null !== $this->cancellationPolicy) {
            $res['cancellationPolicy'] = null !== $this->cancellationPolicy ? $this->cancellationPolicy->toArray($noStream) : $this->cancellationPolicy;
        }

        if (null !== $this->commissionRate) {
            $res['commissionRate'] = $this->commissionRate;
        }

        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->mealPlan) {
            $res['mealPlan'] = null !== $this->mealPlan ? $this->mealPlan->toArray($noStream) : $this->mealPlan;
        }

        if (null !== $this->numChargedRooms) {
            $res['numChargedRooms'] = $this->numChargedRooms;
        }

        if (null !== $this->providerOriginalRate) {
            $res['providerOriginalRate'] = null !== $this->providerOriginalRate ? $this->providerOriginalRate->toArray($noStream) : $this->providerOriginalRate;
        }

        if (null !== $this->rateType) {
            $res['rateType'] = $this->rateType;
        }

        if (null !== $this->refundable) {
            $res['refundable'] = $this->refundable;
        }

        if (null !== $this->wifiIncluded) {
            $res['wifiIncluded'] = $this->wifiIncluded;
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

        if (isset($map['breakfastIncluded'])) {
            $model->breakfastIncluded = $map['breakfastIncluded'];
        }

        if (isset($map['cancellationPolicy'])) {
            $model->cancellationPolicy = cancellationPolicy::fromMap($map['cancellationPolicy']);
        }

        if (isset($map['commissionRate'])) {
            $model->commissionRate = $map['commissionRate'];
        }

        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['mealPlan'])) {
            $model->mealPlan = mealPlan::fromMap($map['mealPlan']);
        }

        if (isset($map['numChargedRooms'])) {
            $model->numChargedRooms = $map['numChargedRooms'];
        }

        if (isset($map['providerOriginalRate'])) {
            $model->providerOriginalRate = providerOriginalRate::fromMap($map['providerOriginalRate']);
        }

        if (isset($map['rateType'])) {
            $model->rateType = $map['rateType'];
        }

        if (isset($map['refundable'])) {
            $model->refundable = $map['refundable'];
        }

        if (isset($map['wifiIncluded'])) {
            $model->wifiIncluded = $map['wifiIncluded'];
        }

        return $model;
    }
}
