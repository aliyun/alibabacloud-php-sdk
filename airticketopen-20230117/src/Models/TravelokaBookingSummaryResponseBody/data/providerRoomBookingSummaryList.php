<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\cancellationPolicy;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\mealPlan;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\sellingRate;

class providerRoomBookingSummaryList extends Model
{
    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var cancellationPolicy
     */
    public $cancellationPolicy;

    /**
     * @var mealPlan
     */
    public $mealPlan;

    /**
     * @var int
     */
    public $numAdults;

    /**
     * @var int
     */
    public $numChildren;

    /**
     * @var string
     */
    public $providerHotelRoomId;

    /**
     * @var bool
     */
    public $refundable;

    /**
     * @var string
     */
    public $roomBookingId;

    /**
     * @var sellingRate
     */
    public $sellingRate;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'availabilityToken' => 'availabilityToken',
        'cancellationPolicy' => 'cancellationPolicy',
        'mealPlan' => 'mealPlan',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
        'providerHotelRoomId' => 'providerHotelRoomId',
        'refundable' => 'refundable',
        'roomBookingId' => 'roomBookingId',
        'sellingRate' => 'sellingRate',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->cancellationPolicy) {
            $this->cancellationPolicy->validate();
        }
        if (null !== $this->mealPlan) {
            $this->mealPlan->validate();
        }
        if (null !== $this->sellingRate) {
            $this->sellingRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->cancellationPolicy) {
            $res['cancellationPolicy'] = null !== $this->cancellationPolicy ? $this->cancellationPolicy->toArray($noStream) : $this->cancellationPolicy;
        }

        if (null !== $this->mealPlan) {
            $res['mealPlan'] = null !== $this->mealPlan ? $this->mealPlan->toArray($noStream) : $this->mealPlan;
        }

        if (null !== $this->numAdults) {
            $res['numAdults'] = $this->numAdults;
        }

        if (null !== $this->numChildren) {
            $res['numChildren'] = $this->numChildren;
        }

        if (null !== $this->providerHotelRoomId) {
            $res['providerHotelRoomId'] = $this->providerHotelRoomId;
        }

        if (null !== $this->refundable) {
            $res['refundable'] = $this->refundable;
        }

        if (null !== $this->roomBookingId) {
            $res['roomBookingId'] = $this->roomBookingId;
        }

        if (null !== $this->sellingRate) {
            $res['sellingRate'] = null !== $this->sellingRate ? $this->sellingRate->toArray($noStream) : $this->sellingRate;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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

        if (isset($map['cancellationPolicy'])) {
            $model->cancellationPolicy = cancellationPolicy::fromMap($map['cancellationPolicy']);
        }

        if (isset($map['mealPlan'])) {
            $model->mealPlan = mealPlan::fromMap($map['mealPlan']);
        }

        if (isset($map['numAdults'])) {
            $model->numAdults = $map['numAdults'];
        }

        if (isset($map['numChildren'])) {
            $model->numChildren = $map['numChildren'];
        }

        if (isset($map['providerHotelRoomId'])) {
            $model->providerHotelRoomId = $map['providerHotelRoomId'];
        }

        if (isset($map['refundable'])) {
            $model->refundable = $map['refundable'];
        }

        if (isset($map['roomBookingId'])) {
            $model->roomBookingId = $map['roomBookingId'];
        }

        if (isset($map['sellingRate'])) {
            $model->sellingRate = sellingRate::fromMap($map['sellingRate']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
