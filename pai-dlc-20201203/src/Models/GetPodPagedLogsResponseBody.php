<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class GetPodPagedLogsResponseBody extends Model
{
    /**
     * @var string
     */
    public $container;

    /**
     * @var ContainerInfo
     */
    public $containerInfo;

    /**
     * @var string
     */
    public $endTime;

    /**
     * @var string
     */
    public $jobId;

    /**
     * @var int
     */
    public $latestLogOffset;

    /**
     * @var LogInfo[]
     */
    public $logs;

    /**
     * @var int
     */
    public $maxLines;

    /**
     * @var string
     */
    public $podId;

    /**
     * @var string[]
     */
    public $podUids;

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
    public $totalLogsCount;
    protected $_name = [
        'container' => 'Container',
        'containerInfo' => 'ContainerInfo',
        'endTime' => 'EndTime',
        'jobId' => 'JobId',
        'latestLogOffset' => 'LatestLogOffset',
        'logs' => 'Logs',
        'maxLines' => 'MaxLines',
        'podId' => 'PodId',
        'podUids' => 'PodUids',
        'requestId' => 'RequestId',
        'reverse' => 'Reverse',
        'startTime' => 'StartTime',
        'totalLogsCount' => 'TotalLogsCount',
    ];

    public function validate()
    {
        if (null !== $this->containerInfo) {
            $this->containerInfo->validate();
        }
        if (\is_array($this->logs)) {
            Model::validateArray($this->logs);
        }
        if (\is_array($this->podUids)) {
            Model::validateArray($this->podUids);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->container) {
            $res['Container'] = $this->container;
        }

        if (null !== $this->containerInfo) {
            $res['ContainerInfo'] = null !== $this->containerInfo ? $this->containerInfo->toArray($noStream) : $this->containerInfo;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->latestLogOffset) {
            $res['LatestLogOffset'] = $this->latestLogOffset;
        }

        if (null !== $this->logs) {
            if (\is_array($this->logs)) {
                $res['Logs'] = [];
                $n1 = 0;
                foreach ($this->logs as $item1) {
                    $res['Logs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxLines) {
            $res['MaxLines'] = $this->maxLines;
        }

        if (null !== $this->podId) {
            $res['PodId'] = $this->podId;
        }

        if (null !== $this->podUids) {
            if (\is_array($this->podUids)) {
                $res['PodUids'] = [];
                $n1 = 0;
                foreach ($this->podUids as $item1) {
                    $res['PodUids'][$n1] = $item1;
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

        if (null !== $this->totalLogsCount) {
            $res['TotalLogsCount'] = $this->totalLogsCount;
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
        if (isset($map['Container'])) {
            $model->container = $map['Container'];
        }

        if (isset($map['ContainerInfo'])) {
            $model->containerInfo = ContainerInfo::fromMap($map['ContainerInfo']);
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['LatestLogOffset'])) {
            $model->latestLogOffset = $map['LatestLogOffset'];
        }

        if (isset($map['Logs'])) {
            if (!empty($map['Logs'])) {
                $model->logs = [];
                $n1 = 0;
                foreach ($map['Logs'] as $item1) {
                    $model->logs[$n1] = LogInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['MaxLines'])) {
            $model->maxLines = $map['MaxLines'];
        }

        if (isset($map['PodId'])) {
            $model->podId = $map['PodId'];
        }

        if (isset($map['PodUids'])) {
            if (!empty($map['PodUids'])) {
                $model->podUids = [];
                $n1 = 0;
                foreach ($map['PodUids'] as $item1) {
                    $model->podUids[$n1] = $item1;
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

        if (isset($map['TotalLogsCount'])) {
            $model->totalLogsCount = $map['TotalLogsCount'];
        }

        return $model;
    }
}
