<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\blueprint\calendar;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\blueprint\cron;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\blueprint\event;

class blueprint extends Model
{
    /**
     * @var calendar[]
     */
    public $calendar;

    /**
     * @var cron[]
     */
    public $cron;

    /**
     * @var event[]
     */
    public $event;
    protected $_name = [
        'calendar' => 'calendar',
        'cron' => 'cron',
        'event' => 'event',
    ];

    public function validate()
    {
        if (\is_array($this->calendar)) {
            Model::validateArray($this->calendar);
        }
        if (\is_array($this->cron)) {
            Model::validateArray($this->cron);
        }
        if (\is_array($this->event)) {
            Model::validateArray($this->event);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->calendar) {
            if (\is_array($this->calendar)) {
                $res['calendar'] = [];
                $n1 = 0;
                foreach ($this->calendar as $item1) {
                    $res['calendar'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cron) {
            if (\is_array($this->cron)) {
                $res['cron'] = [];
                $n1 = 0;
                foreach ($this->cron as $item1) {
                    $res['cron'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->event) {
            if (\is_array($this->event)) {
                $res['event'] = [];
                $n1 = 0;
                foreach ($this->event as $item1) {
                    $res['event'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['calendar'])) {
            if (!empty($map['calendar'])) {
                $model->calendar = [];
                $n1 = 0;
                foreach ($map['calendar'] as $item1) {
                    $model->calendar[$n1] = calendar::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['cron'])) {
            if (!empty($map['cron'])) {
                $model->cron = [];
                $n1 = 0;
                foreach ($map['cron'] as $item1) {
                    $model->cron[$n1] = cron::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['event'])) {
            if (!empty($map['event'])) {
                $model->event = [];
                $n1 = 0;
                foreach ($map['event'] as $item1) {
                    $model->event[$n1] = event::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
