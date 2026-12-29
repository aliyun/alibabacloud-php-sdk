<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\inventories;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\room;

class results extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var inventories[]
     */
    public $inventories;

    /**
     * @var room
     */
    public $room;
    protected $_name = [
        'tracerId' => 'TracerId',
        'inventories' => 'inventories',
        'room' => 'room',
    ];

    public function validate()
    {
        if (\is_array($this->inventories)) {
            Model::validateArray($this->inventories);
        }
        if (null !== $this->room) {
            $this->room->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->inventories) {
            if (\is_array($this->inventories)) {
                $res['inventories'] = [];
                $n1 = 0;
                foreach ($this->inventories as $item1) {
                    $res['inventories'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->room) {
            $res['room'] = null !== $this->room ? $this->room->toArray($noStream) : $this->room;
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

        if (isset($map['inventories'])) {
            if (!empty($map['inventories'])) {
                $model->inventories = [];
                $n1 = 0;
                foreach ($map['inventories'] as $item1) {
                    $model->inventories[$n1] = inventories::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['room'])) {
            $model->room = room::fromMap($map['room']);
        }

        return $model;
    }
}
