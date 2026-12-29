<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec\roomSpecs\sellingRate;

class roomSpecs extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var bool
     */
    public $breakfastIncluded;

    /**
     * @var string
     */
    public $providerHotelRoomId;

    /**
     * @var bool
     */
    public $refundable;

    /**
     * @var sellingRate
     */
    public $sellingRate;

    /**
     * @var bool
     */
    public $wifiIncluded;
    protected $_name = [
        'tracerId' => 'TracerId',
        'availabilityToken' => 'availabilityToken',
        'breakfastIncluded' => 'breakfastIncluded',
        'providerHotelRoomId' => 'providerHotelRoomId',
        'refundable' => 'refundable',
        'sellingRate' => 'sellingRate',
        'wifiIncluded' => 'wifiIncluded',
    ];

    public function validate()
    {
        if (null !== $this->sellingRate) {
            $this->sellingRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->breakfastIncluded) {
            $res['breakfastIncluded'] = $this->breakfastIncluded;
        }

        if (null !== $this->providerHotelRoomId) {
            $res['providerHotelRoomId'] = $this->providerHotelRoomId;
        }

        if (null !== $this->refundable) {
            $res['refundable'] = $this->refundable;
        }

        if (null !== $this->sellingRate) {
            $res['sellingRate'] = null !== $this->sellingRate ? $this->sellingRate->toArray($noStream) : $this->sellingRate;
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['availabilityToken'])) {
            $model->availabilityToken = $map['availabilityToken'];
        }

        if (isset($map['breakfastIncluded'])) {
            $model->breakfastIncluded = $map['breakfastIncluded'];
        }

        if (isset($map['providerHotelRoomId'])) {
            $model->providerHotelRoomId = $map['providerHotelRoomId'];
        }

        if (isset($map['refundable'])) {
            $model->refundable = $map['refundable'];
        }

        if (isset($map['sellingRate'])) {
            $model->sellingRate = sellingRate::fromMap($map['sellingRate']);
        }

        if (isset($map['wifiIncluded'])) {
            $model->wifiIncluded = $map['wifiIncluded'];
        }

        return $model;
    }
}
