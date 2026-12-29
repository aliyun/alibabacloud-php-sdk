<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaCancelShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $hotelBookingShrink;
    protected $_name = [
        'hotelBookingShrink' => 'hotelBooking',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hotelBookingShrink) {
            $res['hotelBooking'] = $this->hotelBookingShrink;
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
            $model->hotelBookingShrink = $map['hotelBooking'];
        }

        return $model;
    }
}
