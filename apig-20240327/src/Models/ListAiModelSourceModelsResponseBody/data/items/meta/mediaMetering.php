<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelSourceModelsResponseBody\data\items\meta;

use AlibabaCloud\Dara\Model;

class mediaMetering extends Model
{
    /**
     * @var string[]
     */
    public $labels;

    /**
     * @var mixed[]
     */
    public $program;

    /**
     * @var string[]
     */
    public $tiers;

    /**
     * @var string[]
     */
    public $units;
    protected $_name = [
        'labels' => 'labels',
        'program' => 'program',
        'tiers' => 'tiers',
        'units' => 'units',
    ];

    public function validate()
    {
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
        if (\is_array($this->program)) {
            Model::validateArray($this->program);
        }
        if (\is_array($this->tiers)) {
            Model::validateArray($this->tiers);
        }
        if (\is_array($this->units)) {
            Model::validateArray($this->units);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->labels) {
            if (\is_array($this->labels)) {
                $res['labels'] = [];
                foreach ($this->labels as $key1 => $value1) {
                    $res['labels'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->program) {
            if (\is_array($this->program)) {
                $res['program'] = [];
                foreach ($this->program as $key1 => $value1) {
                    $res['program'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->tiers) {
            if (\is_array($this->tiers)) {
                $res['tiers'] = [];
                $n1 = 0;
                foreach ($this->tiers as $item1) {
                    $res['tiers'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->units) {
            if (\is_array($this->units)) {
                $res['units'] = [];
                foreach ($this->units as $key1 => $value1) {
                    $res['units'][$key1] = $value1;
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
        if (isset($map['labels'])) {
            if (!empty($map['labels'])) {
                $model->labels = [];
                foreach ($map['labels'] as $key1 => $value1) {
                    $model->labels[$key1] = $value1;
                }
            }
        }

        if (isset($map['program'])) {
            if (!empty($map['program'])) {
                $model->program = [];
                foreach ($map['program'] as $key1 => $value1) {
                    $model->program[$key1] = $value1;
                }
            }
        }

        if (isset($map['tiers'])) {
            if (!empty($map['tiers'])) {
                $model->tiers = [];
                $n1 = 0;
                foreach ($map['tiers'] as $item1) {
                    $model->tiers[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['units'])) {
            if (!empty($map['units'])) {
                $model->units = [];
                foreach ($map['units'] as $key1 => $value1) {
                    $model->units[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
