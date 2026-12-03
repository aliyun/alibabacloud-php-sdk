<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSpeedResponseBody\data\detail;

use AlibabaCloud\Dara\Model;

class value extends Model
{
    /**
     * @var int
     */
    public $readSize;

    /**
     * @var int
     */
    public $size;

    /**
     * @var string
     */
    public $time;
    protected $_name = [
        'readSize' => 'readSize',
        'size' => 'size',
        'time' => 'time',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->readSize) {
            $res['readSize'] = $this->readSize;
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->time) {
            $res['time'] = $this->time;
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
        if (isset($map['readSize'])) {
            $model->readSize = $map['readSize'];
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['time'])) {
            $model->time = $map['time'];
        }

        return $model;
    }
}
