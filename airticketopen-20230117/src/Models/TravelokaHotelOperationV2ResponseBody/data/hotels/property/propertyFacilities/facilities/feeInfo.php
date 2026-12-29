<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyFacilities\facilities;

use AlibabaCloud\Dara\Model;

class feeInfo extends Model
{
    /**
     * @var bool
     */
    public $isFree;
    protected $_name = [
        'isFree' => 'isFree',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->isFree) {
            $res['isFree'] = $this->isFree;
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
        if (isset($map['isFree'])) {
            $model->isFree = $map['isFree'];
        }

        return $model;
    }
}
