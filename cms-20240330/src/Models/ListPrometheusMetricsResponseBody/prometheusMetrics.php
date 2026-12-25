<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusMetricsResponseBody;

use AlibabaCloud\Dara\Model;

class prometheusMetrics extends Model
{
    /**
     * @var string
     */
    public $count;

    /**
     * @var string
     */
    public $feeType;

    /**
     * @var string
     */
    public $job;

    /**
     * @var string
     */
    public $metric;

    /**
     * @var string
     */
    public $percent;
    protected $_name = [
        'count' => 'count',
        'feeType' => 'feeType',
        'job' => 'job',
        'metric' => 'metric',
        'percent' => 'percent',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->count) {
            $res['count'] = $this->count;
        }

        if (null !== $this->feeType) {
            $res['feeType'] = $this->feeType;
        }

        if (null !== $this->job) {
            $res['job'] = $this->job;
        }

        if (null !== $this->metric) {
            $res['metric'] = $this->metric;
        }

        if (null !== $this->percent) {
            $res['percent'] = $this->percent;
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
        if (isset($map['count'])) {
            $model->count = $map['count'];
        }

        if (isset($map['feeType'])) {
            $model->feeType = $map['feeType'];
        }

        if (isset($map['job'])) {
            $model->job = $map['job'];
        }

        if (isset($map['metric'])) {
            $model->metric = $map['metric'];
        }

        if (isset($map['percent'])) {
            $model->percent = $map['percent'];
        }

        return $model;
    }
}
