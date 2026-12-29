<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;

class propertyCategorization extends Model
{
    /**
     * @var string
     */
    public $propertyType;

    /**
     * @var float
     */
    public $starRating;
    protected $_name = [
        'propertyType' => 'propertyType',
        'starRating' => 'starRating',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->propertyType) {
            $res['propertyType'] = $this->propertyType;
        }

        if (null !== $this->starRating) {
            $res['starRating'] = $this->starRating;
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
        if (isset($map['propertyType'])) {
            $model->propertyType = $map['propertyType'];
        }

        if (isset($map['starRating'])) {
            $model->starRating = $map['starRating'];
        }

        return $model;
    }
}
