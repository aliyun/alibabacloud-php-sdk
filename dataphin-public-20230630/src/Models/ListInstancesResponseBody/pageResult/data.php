<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo;

class data extends Model
{
    /**
     * @var int
     */
    public $autoRetryTimes;

    /**
     * @var string[]
     */
    public $belongBaselineName;

    /**
     * @var string
     */
    public $bizDate;

    /**
     * @var string
     */
    public $dueTime;

    /**
     * @var string
     */
    public $duration;

    /**
     * @var int
     */
    public $endExecuteTime;

    /**
     * @var string
     */
    public $extendInfo;

    /**
     * @var bool
     */
    public $hasRelatedBaseline;

    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $inNonSchedulePeriod;

    /**
     * @var int
     */
    public $index;

    /**
     * @var nodeInfo
     */
    public $nodeInfo;

    /**
     * @var int
     */
    public $retryTimes;

    /**
     * @var string[]
     */
    public $scheduleInPeriod;

    /**
     * @var int
     */
    public $startExecuteTime;

    /**
     * @var string[]
     */
    public $statusList;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'autoRetryTimes' => 'AutoRetryTimes',
        'belongBaselineName' => 'BelongBaselineName',
        'bizDate' => 'BizDate',
        'dueTime' => 'DueTime',
        'duration' => 'Duration',
        'endExecuteTime' => 'EndExecuteTime',
        'extendInfo' => 'ExtendInfo',
        'hasRelatedBaseline' => 'HasRelatedBaseline',
        'id' => 'Id',
        'inNonSchedulePeriod' => 'InNonSchedulePeriod',
        'index' => 'Index',
        'nodeInfo' => 'NodeInfo',
        'retryTimes' => 'RetryTimes',
        'scheduleInPeriod' => 'ScheduleInPeriod',
        'startExecuteTime' => 'StartExecuteTime',
        'statusList' => 'StatusList',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->belongBaselineName)) {
            Model::validateArray($this->belongBaselineName);
        }
        if (null !== $this->nodeInfo) {
            $this->nodeInfo->validate();
        }
        if (\is_array($this->scheduleInPeriod)) {
            Model::validateArray($this->scheduleInPeriod);
        }
        if (\is_array($this->statusList)) {
            Model::validateArray($this->statusList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoRetryTimes) {
            $res['AutoRetryTimes'] = $this->autoRetryTimes;
        }

        if (null !== $this->belongBaselineName) {
            if (\is_array($this->belongBaselineName)) {
                $res['BelongBaselineName'] = [];
                $n1 = 0;
                foreach ($this->belongBaselineName as $item1) {
                    $res['BelongBaselineName'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bizDate) {
            $res['BizDate'] = $this->bizDate;
        }

        if (null !== $this->dueTime) {
            $res['DueTime'] = $this->dueTime;
        }

        if (null !== $this->duration) {
            $res['Duration'] = $this->duration;
        }

        if (null !== $this->endExecuteTime) {
            $res['EndExecuteTime'] = $this->endExecuteTime;
        }

        if (null !== $this->extendInfo) {
            $res['ExtendInfo'] = $this->extendInfo;
        }

        if (null !== $this->hasRelatedBaseline) {
            $res['HasRelatedBaseline'] = $this->hasRelatedBaseline;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->inNonSchedulePeriod) {
            $res['InNonSchedulePeriod'] = $this->inNonSchedulePeriod;
        }

        if (null !== $this->index) {
            $res['Index'] = $this->index;
        }

        if (null !== $this->nodeInfo) {
            $res['NodeInfo'] = null !== $this->nodeInfo ? $this->nodeInfo->toArray($noStream) : $this->nodeInfo;
        }

        if (null !== $this->retryTimes) {
            $res['RetryTimes'] = $this->retryTimes;
        }

        if (null !== $this->scheduleInPeriod) {
            if (\is_array($this->scheduleInPeriod)) {
                $res['ScheduleInPeriod'] = [];
                $n1 = 0;
                foreach ($this->scheduleInPeriod as $item1) {
                    $res['ScheduleInPeriod'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->startExecuteTime) {
            $res['StartExecuteTime'] = $this->startExecuteTime;
        }

        if (null !== $this->statusList) {
            if (\is_array($this->statusList)) {
                $res['StatusList'] = [];
                $n1 = 0;
                foreach ($this->statusList as $item1) {
                    $res['StatusList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['AutoRetryTimes'])) {
            $model->autoRetryTimes = $map['AutoRetryTimes'];
        }

        if (isset($map['BelongBaselineName'])) {
            if (!empty($map['BelongBaselineName'])) {
                $model->belongBaselineName = [];
                $n1 = 0;
                foreach ($map['BelongBaselineName'] as $item1) {
                    $model->belongBaselineName[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BizDate'])) {
            $model->bizDate = $map['BizDate'];
        }

        if (isset($map['DueTime'])) {
            $model->dueTime = $map['DueTime'];
        }

        if (isset($map['Duration'])) {
            $model->duration = $map['Duration'];
        }

        if (isset($map['EndExecuteTime'])) {
            $model->endExecuteTime = $map['EndExecuteTime'];
        }

        if (isset($map['ExtendInfo'])) {
            $model->extendInfo = $map['ExtendInfo'];
        }

        if (isset($map['HasRelatedBaseline'])) {
            $model->hasRelatedBaseline = $map['HasRelatedBaseline'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['InNonSchedulePeriod'])) {
            $model->inNonSchedulePeriod = $map['InNonSchedulePeriod'];
        }

        if (isset($map['Index'])) {
            $model->index = $map['Index'];
        }

        if (isset($map['NodeInfo'])) {
            $model->nodeInfo = nodeInfo::fromMap($map['NodeInfo']);
        }

        if (isset($map['RetryTimes'])) {
            $model->retryTimes = $map['RetryTimes'];
        }

        if (isset($map['ScheduleInPeriod'])) {
            if (!empty($map['ScheduleInPeriod'])) {
                $model->scheduleInPeriod = [];
                $n1 = 0;
                foreach ($map['ScheduleInPeriod'] as $item1) {
                    $model->scheduleInPeriod[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['StartExecuteTime'])) {
            $model->startExecuteTime = $map['StartExecuteTime'];
        }

        if (isset($map['StatusList'])) {
            if (!empty($map['StatusList'])) {
                $model->statusList = [];
                $n1 = 0;
                foreach ($map['StatusList'] as $item1) {
                    $model->statusList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
