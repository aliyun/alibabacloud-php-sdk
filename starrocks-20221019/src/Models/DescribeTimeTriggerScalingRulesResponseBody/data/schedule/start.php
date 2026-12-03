<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data\schedule;

use AlibabaCloud\Dara\Model;

class start extends Model
{
    /**
     * @var string
     */
    public $date;

    /**
     * @var int
     */
    public $dayOfMonth;

    /**
     * @var int[]
     */
    public $daysOfMonth;

    /**
     * @var int
     */
    public $fromMonthEnd;

    /**
     * @var int[]
     */
    public $fromMonthEnds;

    /**
     * @var string
     */
    public $offset;

    /**
     * @var string
     */
    public $time;

    /**
     * @var int
     */
    public $weekday;

    /**
     * @var int[]
     */
    public $weekdays;
    protected $_name = [
        'date' => 'date',
        'dayOfMonth' => 'dayOfMonth',
        'daysOfMonth' => 'daysOfMonth',
        'fromMonthEnd' => 'fromMonthEnd',
        'fromMonthEnds' => 'fromMonthEnds',
        'offset' => 'offset',
        'time' => 'time',
        'weekday' => 'weekday',
        'weekdays' => 'weekdays',
    ];

    public function validate()
    {
        if (\is_array($this->daysOfMonth)) {
            Model::validateArray($this->daysOfMonth);
        }
        if (\is_array($this->fromMonthEnds)) {
            Model::validateArray($this->fromMonthEnds);
        }
        if (\is_array($this->weekdays)) {
            Model::validateArray($this->weekdays);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->date) {
            $res['date'] = $this->date;
        }

        if (null !== $this->dayOfMonth) {
            $res['dayOfMonth'] = $this->dayOfMonth;
        }

        if (null !== $this->daysOfMonth) {
            if (\is_array($this->daysOfMonth)) {
                $res['daysOfMonth'] = [];
                $n1 = 0;
                foreach ($this->daysOfMonth as $item1) {
                    $res['daysOfMonth'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->fromMonthEnd) {
            $res['fromMonthEnd'] = $this->fromMonthEnd;
        }

        if (null !== $this->fromMonthEnds) {
            if (\is_array($this->fromMonthEnds)) {
                $res['fromMonthEnds'] = [];
                $n1 = 0;
                foreach ($this->fromMonthEnds as $item1) {
                    $res['fromMonthEnds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->offset) {
            $res['offset'] = $this->offset;
        }

        if (null !== $this->time) {
            $res['time'] = $this->time;
        }

        if (null !== $this->weekday) {
            $res['weekday'] = $this->weekday;
        }

        if (null !== $this->weekdays) {
            if (\is_array($this->weekdays)) {
                $res['weekdays'] = [];
                $n1 = 0;
                foreach ($this->weekdays as $item1) {
                    $res['weekdays'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['date'])) {
            $model->date = $map['date'];
        }

        if (isset($map['dayOfMonth'])) {
            $model->dayOfMonth = $map['dayOfMonth'];
        }

        if (isset($map['daysOfMonth'])) {
            if (!empty($map['daysOfMonth'])) {
                $model->daysOfMonth = [];
                $n1 = 0;
                foreach ($map['daysOfMonth'] as $item1) {
                    $model->daysOfMonth[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['fromMonthEnd'])) {
            $model->fromMonthEnd = $map['fromMonthEnd'];
        }

        if (isset($map['fromMonthEnds'])) {
            if (!empty($map['fromMonthEnds'])) {
                $model->fromMonthEnds = [];
                $n1 = 0;
                foreach ($map['fromMonthEnds'] as $item1) {
                    $model->fromMonthEnds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['offset'])) {
            $model->offset = $map['offset'];
        }

        if (isset($map['time'])) {
            $model->time = $map['time'];
        }

        if (isset($map['weekday'])) {
            $model->weekday = $map['weekday'];
        }

        if (isset($map['weekdays'])) {
            if (!empty($map['weekdays'])) {
                $model->weekdays = [];
                $n1 = 0;
                foreach ($map['weekdays'] as $item1) {
                    $model->weekdays[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
