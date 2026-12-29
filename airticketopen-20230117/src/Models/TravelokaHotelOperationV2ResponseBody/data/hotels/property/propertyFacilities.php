<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyFacilities\facilities;

class propertyFacilities extends Model
{
    /**
     * @var facilities[]
     */
    public $facilities;
    protected $_name = [
        'facilities' => 'facilities',
    ];

    public function validate()
    {
        if (\is_array($this->facilities)) {
            Model::validateArray($this->facilities);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->facilities) {
            if (\is_array($this->facilities)) {
                $res['facilities'] = [];
                $n1 = 0;
                foreach ($this->facilities as $item1) {
                    $res['facilities'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['facilities'])) {
            if (!empty($map['facilities'])) {
                $model->facilities = [];
                $n1 = 0;
                foreach ($map['facilities'] as $item1) {
                    $model->facilities[$n1] = facilities::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
