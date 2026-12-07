<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListAuthorizedJobSchedulesResponseBody\data;

use AlibabaCloud\Dara\Model;

class jobSchedules extends Model
{
    /**
     * @var string
     */
    public $jobScheduleId;

    /**
     * @var string
     */
    public $jobScheduleName;

    /**
     * @var string
     */
    public $scheduleExpression;

    /**
     * @var string
     */
    public $scheduleType;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'jobScheduleId' => 'jobScheduleId',
        'jobScheduleName' => 'jobScheduleName',
        'scheduleExpression' => 'scheduleExpression',
        'scheduleType' => 'scheduleType',
        'startTime' => 'startTime',
        'status' => 'status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobScheduleId) {
            $res['jobScheduleId'] = $this->jobScheduleId;
        }

        if (null !== $this->jobScheduleName) {
            $res['jobScheduleName'] = $this->jobScheduleName;
        }

        if (null !== $this->scheduleExpression) {
            $res['scheduleExpression'] = $this->scheduleExpression;
        }

        if (null !== $this->scheduleType) {
            $res['scheduleType'] = $this->scheduleType;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['jobScheduleId'])) {
            $model->jobScheduleId = $map['jobScheduleId'];
        }

        if (isset($map['jobScheduleName'])) {
            $model->jobScheduleName = $map['jobScheduleName'];
        }

        if (isset($map['scheduleExpression'])) {
            $model->scheduleExpression = $map['scheduleExpression'];
        }

        if (isset($map['scheduleType'])) {
            $model->scheduleType = $map['scheduleType'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
