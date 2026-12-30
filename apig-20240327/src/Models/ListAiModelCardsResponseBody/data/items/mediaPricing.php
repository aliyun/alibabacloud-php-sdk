<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelCardsResponseBody\data\items;

use AlibabaCloud\Dara\Model;

class mediaPricing extends Model
{
    /**
     * @var int[]
     */
    public $divisors;

    /**
     * @var string
     */
    public $kind;

    /**
     * @var string[]
     */
    public $labels;

    /**
     * @var string[]
     */
    public $metrics;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $note;

    /**
     * @var string[]
     */
    public $sources;

    /**
     * @var string[]
     */
    public $tiers;

    /**
     * @var string[]
     */
    public $units;
    protected $_name = [
        'divisors' => 'divisors',
        'kind' => 'kind',
        'labels' => 'labels',
        'metrics' => 'metrics',
        'mode' => 'mode',
        'note' => 'note',
        'sources' => 'sources',
        'tiers' => 'tiers',
        'units' => 'units',
    ];

    public function validate()
    {
        if (\is_array($this->divisors)) {
            Model::validateArray($this->divisors);
        }
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
        if (\is_array($this->metrics)) {
            Model::validateArray($this->metrics);
        }
        if (\is_array($this->sources)) {
            Model::validateArray($this->sources);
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
        if (null !== $this->divisors) {
            if (\is_array($this->divisors)) {
                $res['divisors'] = [];
                foreach ($this->divisors as $key1 => $value1) {
                    $res['divisors'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->kind) {
            $res['kind'] = $this->kind;
        }

        if (null !== $this->labels) {
            if (\is_array($this->labels)) {
                $res['labels'] = [];
                foreach ($this->labels as $key1 => $value1) {
                    $res['labels'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->metrics) {
            if (\is_array($this->metrics)) {
                $res['metrics'] = [];
                foreach ($this->metrics as $key1 => $value1) {
                    $res['metrics'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
        }

        if (null !== $this->note) {
            $res['note'] = $this->note;
        }

        if (null !== $this->sources) {
            if (\is_array($this->sources)) {
                $res['sources'] = [];
                foreach ($this->sources as $key1 => $value1) {
                    $res['sources'][$key1] = $value1;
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
        if (isset($map['divisors'])) {
            if (!empty($map['divisors'])) {
                $model->divisors = [];
                foreach ($map['divisors'] as $key1 => $value1) {
                    $model->divisors[$key1] = $value1;
                }
            }
        }

        if (isset($map['kind'])) {
            $model->kind = $map['kind'];
        }

        if (isset($map['labels'])) {
            if (!empty($map['labels'])) {
                $model->labels = [];
                foreach ($map['labels'] as $key1 => $value1) {
                    $model->labels[$key1] = $value1;
                }
            }
        }

        if (isset($map['metrics'])) {
            if (!empty($map['metrics'])) {
                $model->metrics = [];
                foreach ($map['metrics'] as $key1 => $value1) {
                    $model->metrics[$key1] = $value1;
                }
            }
        }

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        if (isset($map['note'])) {
            $model->note = $map['note'];
        }

        if (isset($map['sources'])) {
            if (!empty($map['sources'])) {
                $model->sources = [];
                foreach ($map['sources'] as $key1 => $value1) {
                    $model->sources[$key1] = $value1;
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
