<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms;

use AlibabaCloud\Dara\Model;

class roomSize extends Model
{
    /**
     * @var float
     */
    public $size;

    /**
     * @var string
     */
    public $unitOfMeasurement;
    protected $_name = [
        'size' => 'size',
        'unitOfMeasurement' => 'unitOfMeasurement',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->unitOfMeasurement) {
            $res['unitOfMeasurement'] = $this->unitOfMeasurement;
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
        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['unitOfMeasurement'])) {
            $model->unitOfMeasurement = $map['unitOfMeasurement'];
        }

        return $model;
    }
}
