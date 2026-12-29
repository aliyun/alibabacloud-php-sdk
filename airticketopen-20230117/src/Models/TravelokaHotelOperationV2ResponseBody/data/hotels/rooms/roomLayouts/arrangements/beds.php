<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomLayouts\arrangements;

use AlibabaCloud\Dara\Model;

class beds extends Model
{
    /**
     * @var string
     */
    public $bedType;

    /**
     * @var int
     */
    public $numBeds;
    protected $_name = [
        'bedType' => 'bedType',
        'numBeds' => 'numBeds',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bedType) {
            $res['bedType'] = $this->bedType;
        }

        if (null !== $this->numBeds) {
            $res['numBeds'] = $this->numBeds;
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
        if (isset($map['bedType'])) {
            $model->bedType = $map['bedType'];
        }

        if (isset($map['numBeds'])) {
            $model->numBeds = $map['numBeds'];
        }

        return $model;
    }
}
