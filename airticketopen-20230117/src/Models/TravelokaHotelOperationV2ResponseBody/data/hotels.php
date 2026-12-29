<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms;

class hotels extends Model
{
    /**
     * @var property
     */
    public $property;

    /**
     * @var string
     */
    public $providerId;

    /**
     * @var rooms[]
     */
    public $rooms;
    protected $_name = [
        'property' => 'property',
        'providerId' => 'providerId',
        'rooms' => 'rooms',
    ];

    public function validate()
    {
        if (null !== $this->property) {
            $this->property->validate();
        }
        if (\is_array($this->rooms)) {
            Model::validateArray($this->rooms);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->property) {
            $res['property'] = null !== $this->property ? $this->property->toArray($noStream) : $this->property;
        }

        if (null !== $this->providerId) {
            $res['providerId'] = $this->providerId;
        }

        if (null !== $this->rooms) {
            if (\is_array($this->rooms)) {
                $res['rooms'] = [];
                $n1 = 0;
                foreach ($this->rooms as $item1) {
                    $res['rooms'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['property'])) {
            $model->property = property::fromMap($map['property']);
        }

        if (isset($map['providerId'])) {
            $model->providerId = $map['providerId'];
        }

        if (isset($map['rooms'])) {
            if (!empty($map['rooms'])) {
                $model->rooms = [];
                $n1 = 0;
                foreach ($map['rooms'] as $item1) {
                    $model->rooms[$n1] = rooms::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
