<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityTrendByProjectResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var float[]
     */
    public $data;

    /**
     * @var bool
     */
    public $isAccumulate;

    /**
     * @var string[]
     */
    public $projects;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $unit;
    protected $_name = [
        'data' => 'data',
        'isAccumulate' => 'isAccumulate',
        'projects' => 'projects',
        'type' => 'type',
        'unit' => 'unit',
    ];

    public function validate()
    {
        if (\is_array($this->data)) {
            Model::validateArray($this->data);
        }
        if (\is_array($this->projects)) {
            Model::validateArray($this->projects);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->data) {
            if (\is_array($this->data)) {
                $res['data'] = [];
                foreach ($this->data as $key1 => $value1) {
                    $res['data'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->isAccumulate) {
            $res['isAccumulate'] = $this->isAccumulate;
        }

        if (null !== $this->projects) {
            if (\is_array($this->projects)) {
                $res['projects'] = [];
                $n1 = 0;
                foreach ($this->projects as $item1) {
                    $res['projects'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->unit) {
            $res['unit'] = $this->unit;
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
        if (isset($map['data'])) {
            if (!empty($map['data'])) {
                $model->data = [];
                foreach ($map['data'] as $key1 => $value1) {
                    $model->data[$key1] = $value1;
                }
            }
        }

        if (isset($map['isAccumulate'])) {
            $model->isAccumulate = $map['isAccumulate'];
        }

        if (isset($map['projects'])) {
            if (!empty($map['projects'])) {
                $model->projects = [];
                $n1 = 0;
                foreach ($map['projects'] as $item1) {
                    $model->projects[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['unit'])) {
            $model->unit = $map['unit'];
        }

        return $model;
    }
}
