<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;

class propertyStatistics extends Model
{
    /**
     * @var int
     */
    public $builtYear;

    /**
     * @var int
     */
    public $lastRenovatedYear;

    /**
     * @var int
     */
    public $numFloors;

    /**
     * @var int
     */
    public $numRooms;
    protected $_name = [
        'builtYear' => 'builtYear',
        'lastRenovatedYear' => 'lastRenovatedYear',
        'numFloors' => 'numFloors',
        'numRooms' => 'numRooms',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->builtYear) {
            $res['builtYear'] = $this->builtYear;
        }

        if (null !== $this->lastRenovatedYear) {
            $res['lastRenovatedYear'] = $this->lastRenovatedYear;
        }

        if (null !== $this->numFloors) {
            $res['numFloors'] = $this->numFloors;
        }

        if (null !== $this->numRooms) {
            $res['numRooms'] = $this->numRooms;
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
        if (isset($map['builtYear'])) {
            $model->builtYear = $map['builtYear'];
        }

        if (isset($map['lastRenovatedYear'])) {
            $model->lastRenovatedYear = $map['lastRenovatedYear'];
        }

        if (isset($map['numFloors'])) {
            $model->numFloors = $map['numFloors'];
        }

        if (isset($map['numRooms'])) {
            $model->numRooms = $map['numRooms'];
        }

        return $model;
    }
}
