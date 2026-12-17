<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class ListOptimizeRunsRequest extends Model
{
    /**
     * @var string[]
     */
    public $filters;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $windowStartTimeBegin;

    /**
     * @var int
     */
    public $windowStartTimeEnd;
    protected $_name = [
        'filters' => 'filters',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'status' => 'status',
        'windowStartTimeBegin' => 'windowStartTimeBegin',
        'windowStartTimeEnd' => 'windowStartTimeEnd',
    ];

    public function validate()
    {
        if (\is_array($this->filters)) {
            Model::validateArray($this->filters);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->filters) {
            if (\is_array($this->filters)) {
                $res['filters'] = [];
                foreach ($this->filters as $key1 => $value1) {
                    $res['filters'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->windowStartTimeBegin) {
            $res['windowStartTimeBegin'] = $this->windowStartTimeBegin;
        }

        if (null !== $this->windowStartTimeEnd) {
            $res['windowStartTimeEnd'] = $this->windowStartTimeEnd;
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
        if (isset($map['filters'])) {
            if (!empty($map['filters'])) {
                $model->filters = [];
                foreach ($map['filters'] as $key1 => $value1) {
                    $model->filters[$key1] = $value1;
                }
            }
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['windowStartTimeBegin'])) {
            $model->windowStartTimeBegin = $map['windowStartTimeBegin'];
        }

        if (isset($map['windowStartTimeEnd'])) {
            $model->windowStartTimeEnd = $map['windowStartTimeEnd'];
        }

        return $model;
    }
}
