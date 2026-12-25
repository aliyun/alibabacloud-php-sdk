<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ObserveGroupGoldenMetricPoint extends Model
{
    /**
     * @var int
     */
    public $covered;

    /**
     * @var int
     */
    public $members;

    /**
     * @var int
     */
    public $time;

    /**
     * @var float
     */
    public $value;
    protected $_name = [
        'covered' => 'covered',
        'members' => 'members',
        'time' => 'time',
        'value' => 'value',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->covered) {
            $res['covered'] = $this->covered;
        }

        if (null !== $this->members) {
            $res['members'] = $this->members;
        }

        if (null !== $this->time) {
            $res['time'] = $this->time;
        }

        if (null !== $this->value) {
            $res['value'] = $this->value;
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
        if (isset($map['covered'])) {
            $model->covered = $map['covered'];
        }

        if (isset($map['members'])) {
            $model->members = $map['members'];
        }

        if (isset($map['time'])) {
            $model->time = $map['time'];
        }

        if (isset($map['value'])) {
            $model->value = $map['value'];
        }

        return $model;
    }
}
