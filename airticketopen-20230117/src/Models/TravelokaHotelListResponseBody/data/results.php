<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results\hotelInventory;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results\rooms;

class results extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var hotelInventory
     */
    public $hotelInventory;

    /**
     * @var string
     */
    public $providerHotelId;

    /**
     * @var rooms[]
     */
    public $rooms;
    protected $_name = [
        'tracerId' => 'TracerId',
        'hotelInventory' => 'hotelInventory',
        'providerHotelId' => 'providerHotelId',
        'rooms' => 'rooms',
    ];

    public function validate()
    {
        if (null !== $this->hotelInventory) {
            $this->hotelInventory->validate();
        }
        if (\is_array($this->rooms)) {
            Model::validateArray($this->rooms);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->hotelInventory) {
            $res['hotelInventory'] = null !== $this->hotelInventory ? $this->hotelInventory->toArray($noStream) : $this->hotelInventory;
        }

        if (null !== $this->providerHotelId) {
            $res['providerHotelId'] = $this->providerHotelId;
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['hotelInventory'])) {
            $model->hotelInventory = hotelInventory::fromMap($map['hotelInventory']);
        }

        if (isset($map['providerHotelId'])) {
            $model->providerHotelId = $map['providerHotelId'];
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
