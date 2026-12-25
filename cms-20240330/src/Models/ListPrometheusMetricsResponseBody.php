<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusMetricsResponseBody\prometheusMetrics;

class ListPrometheusMetricsResponseBody extends Model
{
    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var prometheusMetrics[]
     */
    public $prometheusMetrics;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'maxResults' => 'maxResults',
        'prometheusMetrics' => 'prometheusMetrics',
        'requestId' => 'requestId',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->prometheusMetrics)) {
            Model::validateArray($this->prometheusMetrics);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->prometheusMetrics) {
            if (\is_array($this->prometheusMetrics)) {
                $res['prometheusMetrics'] = [];
                $n1 = 0;
                foreach ($this->prometheusMetrics as $item1) {
                    $res['prometheusMetrics'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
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
        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['prometheusMetrics'])) {
            if (!empty($map['prometheusMetrics'])) {
                $model->prometheusMetrics = [];
                $n1 = 0;
                foreach ($map['prometheusMetrics'] as $item1) {
                    $model->prometheusMetrics[$n1] = prometheusMetrics::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
