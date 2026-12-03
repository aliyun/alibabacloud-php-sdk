<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsNetworkBandwidthResponseBody\data;

use AlibabaCloud\Dara\Model;

class detail extends Model
{
    /**
     * @var float
     */
    public $in;

    /**
     * @var float
     */
    public $out;

    /**
     * @var int
     */
    public $time;
    protected $_name = [
        'in' => 'in',
        'out' => 'out',
        'time' => 'time',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->in) {
            $res['in'] = $this->in;
        }

        if (null !== $this->out) {
            $res['out'] = $this->out;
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
        if (isset($map['in'])) {
            $model->in = $map['in'];
        }

        if (isset($map['out'])) {
            $model->out = $map['out'];
        }

        if (isset($map['time'])) {
            $model->time = $map['time'];
        }

        return $model;
    }
}
