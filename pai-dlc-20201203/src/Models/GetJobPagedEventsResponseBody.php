<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class GetJobPagedEventsResponseBody extends Model
{
    /**
     * @var string
     */
    public $endTime;

    /**
     * @var EventInfo[]
     */
    public $events;

    /**
     * @var string
     */
    public $jobId;

    /**
     * @var int
     */
    public $latestEventOffest;

    /**
     * @var int
     */
    public $maxLines;

    /**
     * @var string[]
     */
    public $pods;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $reverse;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var int
     */
    public $totalEventsCount;
    protected $_name = [
        'endTime' => 'EndTime',
        'events' => 'Events',
        'jobId' => 'JobId',
        'latestEventOffest' => 'LatestEventOffest',
        'maxLines' => 'MaxLines',
        'pods' => 'Pods',
        'requestId' => 'RequestId',
        'reverse' => 'Reverse',
        'startTime' => 'StartTime',
        'totalEventsCount' => 'TotalEventsCount',
    ];

    public function validate()
    {
        if (\is_array($this->events)) {
            Model::validateArray($this->events);
        }
        if (\is_array($this->pods)) {
            Model::validateArray($this->pods);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->events) {
            if (\is_array($this->events)) {
                $res['Events'] = [];
                $n1 = 0;
                foreach ($this->events as $item1) {
                    $res['Events'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->latestEventOffest) {
            $res['LatestEventOffest'] = $this->latestEventOffest;
        }

        if (null !== $this->maxLines) {
            $res['MaxLines'] = $this->maxLines;
        }

        if (null !== $this->pods) {
            if (\is_array($this->pods)) {
                $res['Pods'] = [];
                $n1 = 0;
                foreach ($this->pods as $item1) {
                    $res['Pods'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->reverse) {
            $res['Reverse'] = $this->reverse;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->totalEventsCount) {
            $res['TotalEventsCount'] = $this->totalEventsCount;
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
        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['Events'])) {
            if (!empty($map['Events'])) {
                $model->events = [];
                $n1 = 0;
                foreach ($map['Events'] as $item1) {
                    $model->events[$n1] = EventInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['LatestEventOffest'])) {
            $model->latestEventOffest = $map['LatestEventOffest'];
        }

        if (isset($map['MaxLines'])) {
            $model->maxLines = $map['MaxLines'];
        }

        if (isset($map['Pods'])) {
            if (!empty($map['Pods'])) {
                $model->pods = [];
                $n1 = 0;
                foreach ($map['Pods'] as $item1) {
                    $model->pods[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Reverse'])) {
            $model->reverse = $map['Reverse'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['TotalEventsCount'])) {
            $model->totalEventsCount = $map['TotalEventsCount'];
        }

        return $model;
    }
}
