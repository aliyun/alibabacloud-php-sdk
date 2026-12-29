<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results\hotelInventory\providerOriginalRate;

class hotelInventory extends Model
{
    /**
     * @var string
     */
    public $currency;

    /**
     * @var string
     */
    public $hotelRoomName;

    /**
     * @var int
     */
    public $maxExtraBeds;

    /**
     * @var int
     */
    public $numChargedRooms;

    /**
     * @var providerOriginalRate
     */
    public $providerOriginalRate;
    protected $_name = [
        'currency' => 'currency',
        'hotelRoomName' => 'hotelRoomName',
        'maxExtraBeds' => 'maxExtraBeds',
        'numChargedRooms' => 'numChargedRooms',
        'providerOriginalRate' => 'providerOriginalRate',
    ];

    public function validate()
    {
        if (null !== $this->providerOriginalRate) {
            $this->providerOriginalRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->hotelRoomName) {
            $res['hotelRoomName'] = $this->hotelRoomName;
        }

        if (null !== $this->maxExtraBeds) {
            $res['maxExtraBeds'] = $this->maxExtraBeds;
        }

        if (null !== $this->numChargedRooms) {
            $res['numChargedRooms'] = $this->numChargedRooms;
        }

        if (null !== $this->providerOriginalRate) {
            $res['providerOriginalRate'] = null !== $this->providerOriginalRate ? $this->providerOriginalRate->toArray($noStream) : $this->providerOriginalRate;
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
        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['hotelRoomName'])) {
            $model->hotelRoomName = $map['hotelRoomName'];
        }

        if (isset($map['maxExtraBeds'])) {
            $model->maxExtraBeds = $map['maxExtraBeds'];
        }

        if (isset($map['numChargedRooms'])) {
            $model->numChargedRooms = $map['numChargedRooms'];
        }

        if (isset($map['providerOriginalRate'])) {
            $model->providerOriginalRate = providerOriginalRate::fromMap($map['providerOriginalRate']);
        }

        return $model;
    }
}
