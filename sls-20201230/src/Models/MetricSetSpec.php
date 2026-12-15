<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sls\V20201230\Models\MetricSetSpec\labels;

class MetricSetSpec extends Model
{
    /**
     * @var labels
     */
    public $labels;

    /**
     * @var Metric[]
     */
    public $metrics;

    /**
     * @var bool
     */
    public $needsProcessing;

    /**
     * @var string
     */
    public $queryType;
    protected $_name = [
        'labels' => 'labels',
        'metrics' => 'metrics',
        'needsProcessing' => 'needs_processing',
        'queryType' => 'query_type',
    ];

    public function validate()
    {
        if (null !== $this->labels) {
            $this->labels->validate();
        }
        if (\is_array($this->metrics)) {
            Model::validateArray($this->metrics);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->labels) {
            $res['labels'] = null !== $this->labels ? $this->labels->toArray($noStream) : $this->labels;
        }

        if (null !== $this->metrics) {
            if (\is_array($this->metrics)) {
                $res['metrics'] = [];
                $n1 = 0;
                foreach ($this->metrics as $item1) {
                    $res['metrics'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->needsProcessing) {
            $res['needs_processing'] = $this->needsProcessing;
        }

        if (null !== $this->queryType) {
            $res['query_type'] = $this->queryType;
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
            $model->labels = labels::fromMap($map['labels']);
        }

        if (isset($map['metrics'])) {
            if (!empty($map['metrics'])) {
                $model->metrics = [];
                $n1 = 0;
                foreach ($map['metrics'] as $item1) {
                    $model->metrics[$n1] = Metric::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['needs_processing'])) {
            $model->needsProcessing = $map['needs_processing'];
        }

        if (isset($map['query_type'])) {
            $model->queryType = $map['query_type'];
        }

        return $model;
    }
}
