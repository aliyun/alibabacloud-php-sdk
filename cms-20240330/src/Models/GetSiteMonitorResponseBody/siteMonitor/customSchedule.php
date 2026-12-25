<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor;

use AlibabaCloud\Dara\Model;

class customSchedule extends Model
{
    /**
     * @var int[]
     */
    public $days;

    /**
     * @var int
     */
    public $endHour;

    /**
     * @var int
     */
    public $startHour;

    /**
     * @var string
     */
    public $timeZone;
    protected $_name = [
        'days' => 'days',
        'endHour' => 'endHour',
        'startHour' => 'startHour',
        'timeZone' => 'timeZone',
    ];

    public function validate()
    {
        if (\is_array($this->days)) {
            Model::validateArray($this->days);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->days) {
            if (\is_array($this->days)) {
                $res['days'] = [];
                $n1 = 0;
                foreach ($this->days as $item1) {
                    $res['days'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->endHour) {
            $res['endHour'] = $this->endHour;
        }

        if (null !== $this->startHour) {
            $res['startHour'] = $this->startHour;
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
        if (isset($map['days'])) {
            if (!empty($map['days'])) {
                $model->days = [];
                $n1 = 0;
                foreach ($map['days'] as $item1) {
                    $model->days[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['endHour'])) {
            $model->endHour = $map['endHour'];
        }

        if (isset($map['startHour'])) {
            $model->startHour = $map['startHour'];
        }

        if (isset($map['timeZone'])) {
            $model->timeZone = $map['timeZone'];
        }

        return $model;
    }
}
