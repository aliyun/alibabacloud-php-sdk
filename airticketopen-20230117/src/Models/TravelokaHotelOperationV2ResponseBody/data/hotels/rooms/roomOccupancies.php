<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms;

use AlibabaCloud\Dara\Model;

class roomOccupancies extends Model
{
    /**
     * @var int
     */
    public $maxAdultOccupancy;

    /**
     * @var int
     */
    public $maxChildOccupancy;

    /**
     * @var int
     */
    public $maxOccupancy;
    protected $_name = [
        'maxAdultOccupancy' => 'maxAdultOccupancy',
        'maxChildOccupancy' => 'maxChildOccupancy',
        'maxOccupancy' => 'maxOccupancy',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxAdultOccupancy) {
            $res['maxAdultOccupancy'] = $this->maxAdultOccupancy;
        }

        if (null !== $this->maxChildOccupancy) {
            $res['maxChildOccupancy'] = $this->maxChildOccupancy;
        }

        if (null !== $this->maxOccupancy) {
            $res['maxOccupancy'] = $this->maxOccupancy;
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
        if (isset($map['maxAdultOccupancy'])) {
            $model->maxAdultOccupancy = $map['maxAdultOccupancy'];
        }

        if (isset($map['maxChildOccupancy'])) {
            $model->maxChildOccupancy = $map['maxChildOccupancy'];
        }

        if (isset($map['maxOccupancy'])) {
            $model->maxOccupancy = $map['maxOccupancy'];
        }

        return $model;
    }
}
