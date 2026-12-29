<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaCancelRequest;

use AlibabaCloud\Dara\Model;

class hotelBooking extends Model
{
    /**
     * @var string[]
     */
    public $hotelRoomBookingIds;

    /**
     * @var string
     */
    public $issuanceId;

    /**
     * @var string
     */
    public $uniqueId;
    protected $_name = [
        'hotelRoomBookingIds' => 'hotelRoomBookingIds',
        'issuanceId' => 'issuanceId',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        if (\is_array($this->hotelRoomBookingIds)) {
            Model::validateArray($this->hotelRoomBookingIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hotelRoomBookingIds) {
            if (\is_array($this->hotelRoomBookingIds)) {
                $res['hotelRoomBookingIds'] = [];
                $n1 = 0;
                foreach ($this->hotelRoomBookingIds as $item1) {
                    $res['hotelRoomBookingIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->issuanceId) {
            $res['issuanceId'] = $this->issuanceId;
        }

        if (null !== $this->uniqueId) {
            $res['uniqueId'] = $this->uniqueId;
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
        if (isset($map['hotelRoomBookingIds'])) {
            if (!empty($map['hotelRoomBookingIds'])) {
                $model->hotelRoomBookingIds = [];
                $n1 = 0;
                foreach ($map['hotelRoomBookingIds'] as $item1) {
                    $model->hotelRoomBookingIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['issuanceId'])) {
            $model->issuanceId = $map['issuanceId'];
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        return $model;
    }
}
