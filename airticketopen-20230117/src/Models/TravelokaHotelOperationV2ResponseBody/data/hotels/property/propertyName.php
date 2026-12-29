<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;

class propertyName extends Model
{
    /**
     * @var string
     */
    public $formerName;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'formerName' => 'formerName',
        'name' => 'name',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->formerName) {
            $res['formerName'] = $this->formerName;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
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
        if (isset($map['formerName'])) {
            $model->formerName = $map['formerName'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        return $model;
    }
}
