<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\inventories;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\room;

class DataResultsValue extends Model
{
    /**
     * @var room
     */
    public $room;

    /**
     * @var inventories[]
     */
    public $inventories;

    /**
     * @var string
     */
    public $tracerId;
    protected $_name = [
        'room' => 'room',
        'inventories' => 'inventories',
        'tracerId' => 'TracerId',
    ];

    public function validate()
    {
        if (null !== $this->room) {
            $this->room->validate();
        }
        if (\is_array($this->inventories)) {
            Model::validateArray($this->inventories);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->room) {
            $res['room'] = null !== $this->room ? $this->room->toArray($noStream) : $this->room;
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

        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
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
        if (isset($map['room'])) {
            $model->room = room::fromMap($map['room']);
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

        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        return $model;
    }
}
