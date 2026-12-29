<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;

class propertyCheckInOut extends Model
{
    /**
     * @var string
     */
    public $checkInTime;

    /**
     * @var string
     */
    public $checkOutTime;
    protected $_name = [
        'checkInTime' => 'checkInTime',
        'checkOutTime' => 'checkOutTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkInTime) {
            $res['checkInTime'] = $this->checkInTime;
        }

        if (null !== $this->checkOutTime) {
            $res['checkOutTime'] = $this->checkOutTime;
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
        if (isset($map['checkInTime'])) {
            $model->checkInTime = $map['checkInTime'];
        }

        if (isset($map['checkOutTime'])) {
            $model->checkOutTime = $map['checkOutTime'];
        }

        return $model;
    }
}
