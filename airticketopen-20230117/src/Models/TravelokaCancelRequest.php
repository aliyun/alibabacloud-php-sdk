<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaCancelRequest\hotelBooking;

class TravelokaCancelRequest extends Model
{
    /**
     * @var hotelBooking
     */
    public $hotelBooking;
    protected $_name = [
        'hotelBooking' => 'hotelBooking',
    ];

    public function validate()
    {
        if (null !== $this->hotelBooking) {
            $this->hotelBooking->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hotelBooking) {
            $res['hotelBooking'] = null !== $this->hotelBooking ? $this->hotelBooking->toArray($noStream) : $this->hotelBooking;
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
        if (isset($map['hotelBooking'])) {
            $model->hotelBooking = hotelBooking::fromMap($map['hotelBooking']);
        }

        return $model;
    }
}
