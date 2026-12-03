<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data\schedule\duration;
use AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data\schedule\start;

class schedule extends Model
{
    /**
     * @var duration
     */
    public $duration;

    /**
     * @var string
     */
    public $frequency;

    /**
     * @var start
     */
    public $start;

    /**
     * @var string
     */
    public $timeZone;
    protected $_name = [
        'duration' => 'duration',
        'frequency' => 'frequency',
        'start' => 'start',
        'timeZone' => 'timeZone',
    ];

    public function validate()
    {
        if (null !== $this->duration) {
            $this->duration->validate();
        }
        if (null !== $this->start) {
            $this->start->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->duration) {
            $res['duration'] = null !== $this->duration ? $this->duration->toArray($noStream) : $this->duration;
        }

        if (null !== $this->frequency) {
            $res['frequency'] = $this->frequency;
        }

        if (null !== $this->start) {
            $res['start'] = null !== $this->start ? $this->start->toArray($noStream) : $this->start;
        }

        if (null !== $this->timeZone) {
            $res['timeZone'] = $this->timeZone;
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
        if (isset($map['duration'])) {
            $model->duration = duration::fromMap($map['duration']);
        }

        if (isset($map['frequency'])) {
            $model->frequency = $map['frequency'];
        }

        if (isset($map['start'])) {
            $model->start = start::fromMap($map['start']);
        }

        if (isset($map['timeZone'])) {
            $model->timeZone = $map['timeZone'];
        }

        return $model;
    }
}
