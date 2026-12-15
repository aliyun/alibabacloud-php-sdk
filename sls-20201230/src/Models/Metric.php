<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class Metric extends Model
{
    /**
     * @var string
     */
    public $aggregator;

    /**
     * @var string
     */
    public $dataFormat;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $generator;

    /**
     * @var bool
     */
    public $goldenMetric;

    /**
     * @var int[]
     */
    public $intervalUs;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $queryMode;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $unit;
    protected $_name = [
        'aggregator' => 'aggregator',
        'dataFormat' => 'data_format',
        'description' => 'description',
        'displayName' => 'display_name',
        'generator' => 'generator',
        'goldenMetric' => 'golden_metric',
        'intervalUs' => 'interval_us',
        'name' => 'name',
        'queryMode' => 'query_mode',
        'type' => 'type',
        'unit' => 'unit',
    ];

    public function validate()
    {
        if (\is_array($this->intervalUs)) {
            Model::validateArray($this->intervalUs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aggregator) {
            $res['aggregator'] = $this->aggregator;
        }

        if (null !== $this->dataFormat) {
            $res['data_format'] = $this->dataFormat;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['display_name'] = $this->displayName;
        }

        if (null !== $this->generator) {
            $res['generator'] = $this->generator;
        }

        if (null !== $this->goldenMetric) {
            $res['golden_metric'] = $this->goldenMetric;
        }

        if (null !== $this->intervalUs) {
            if (\is_array($this->intervalUs)) {
                $res['interval_us'] = [];
                $n1 = 0;
                foreach ($this->intervalUs as $item1) {
                    $res['interval_us'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->queryMode) {
            $res['query_mode'] = $this->queryMode;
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
        if (isset($map['aggregator'])) {
            $model->aggregator = $map['aggregator'];
        }

        if (isset($map['data_format'])) {
            $model->dataFormat = $map['data_format'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['display_name'])) {
            $model->displayName = $map['display_name'];
        }

        if (isset($map['generator'])) {
            $model->generator = $map['generator'];
        }

        if (isset($map['golden_metric'])) {
            $model->goldenMetric = $map['golden_metric'];
        }

        if (isset($map['interval_us'])) {
            if (!empty($map['interval_us'])) {
                $model->intervalUs = [];
                $n1 = 0;
                foreach ($map['interval_us'] as $item1) {
                    $model->intervalUs[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['query_mode'])) {
            $model->queryMode = $map['query_mode'];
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
