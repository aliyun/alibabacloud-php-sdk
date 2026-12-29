<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking\rooms\guestInfo;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking\rooms\perRoomBookedRate;

class rooms extends Model
{
    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var guestInfo
     */
    public $guestInfo;

    /**
     * @var string
     */
    public $hotelRoomBookingId;

    /**
     * @var perRoomBookedRate
     */
    public $perRoomBookedRate;

    /**
     * @var string
     */
    public $providerHotelRoomId;
    protected $_name = [
        'availabilityToken' => 'availabilityToken',
        'guestInfo' => 'guestInfo',
        'hotelRoomBookingId' => 'hotelRoomBookingId',
        'perRoomBookedRate' => 'perRoomBookedRate',
        'providerHotelRoomId' => 'providerHotelRoomId',
    ];

    public function validate()
    {
        if (null !== $this->guestInfo) {
            $this->guestInfo->validate();
        }
        if (null !== $this->perRoomBookedRate) {
            $this->perRoomBookedRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->guestInfo) {
            $res['guestInfo'] = null !== $this->guestInfo ? $this->guestInfo->toArray($noStream) : $this->guestInfo;
        }

        if (null !== $this->hotelRoomBookingId) {
            $res['hotelRoomBookingId'] = $this->hotelRoomBookingId;
        }

        if (null !== $this->perRoomBookedRate) {
            $res['perRoomBookedRate'] = null !== $this->perRoomBookedRate ? $this->perRoomBookedRate->toArray($noStream) : $this->perRoomBookedRate;
        }

        if (null !== $this->providerHotelRoomId) {
            $res['providerHotelRoomId'] = $this->providerHotelRoomId;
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

        if (isset($map['guestInfo'])) {
            $model->guestInfo = guestInfo::fromMap($map['guestInfo']);
        }

        if (isset($map['hotelRoomBookingId'])) {
            $model->hotelRoomBookingId = $map['hotelRoomBookingId'];
        }

        if (isset($map['perRoomBookedRate'])) {
            $model->perRoomBookedRate = perRoomBookedRate::fromMap($map['perRoomBookedRate']);
        }

        if (isset($map['providerHotelRoomId'])) {
            $model->providerHotelRoomId = $map['providerHotelRoomId'];
        }

        return $model;
    }
}
