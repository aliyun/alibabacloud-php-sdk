<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateDerivedIndexRequest\command;

use AlibabaCloud\Dara\Model;

class schedule extends Model
{
    /**
     * @var string
     */
    public $cronExpression;

    /**
     * @var string
     */
    public $scheduleIntervalType;
    protected $_name = [
        'cronExpression' => 'CronExpression',
        'scheduleIntervalType' => 'ScheduleIntervalType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cronExpression) {
            $res['CronExpression'] = $this->cronExpression;
        }

        if (null !== $this->scheduleIntervalType) {
            $res['ScheduleIntervalType'] = $this->scheduleIntervalType;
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
        if (isset($map['CronExpression'])) {
            $model->cronExpression = $map['CronExpression'];
        }

        if (isset($map['ScheduleIntervalType'])) {
            $model->scheduleIntervalType = $map['ScheduleIntervalType'];
        }

        return $model;
    }
}
