<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetAutoMvUtilityTrendByProjectRequest extends Model
{
    /**
     * @var string
     */
    public $from;

    /**
     * @var bool
     */
    public $isAccumulate;

    /**
     * @var string
     */
    public $to;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'from' => 'from',
        'isAccumulate' => 'isAccumulate',
        'to' => 'to',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->from) {
            $res['from'] = $this->from;
        }

        if (null !== $this->isAccumulate) {
            $res['isAccumulate'] = $this->isAccumulate;
        }

        if (null !== $this->to) {
            $res['to'] = $this->to;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['from'])) {
            $model->from = $map['from'];
        }

        if (isset($map['isAccumulate'])) {
            $model->isAccumulate = $map['isAccumulate'];
        }

        if (isset($map['to'])) {
            $model->to = $map['to'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
