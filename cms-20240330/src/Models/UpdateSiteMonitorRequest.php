<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSiteMonitorRequest\customSchedule;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSiteMonitorRequest\ispCities;

class UpdateSiteMonitorRequest extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var customSchedule
     */
    public $customSchedule;

    /**
     * @var int
     */
    public $interval;

    /**
     * @var string
     */
    public $intervalUnit;

    /**
     * @var ispCities[]
     */
    public $ispCities;

    /**
     * @var string
     */
    public $option;

    /**
     * @var string
     */
    public $taskName;
    protected $_name = [
        'address' => 'address',
        'customSchedule' => 'customSchedule',
        'interval' => 'interval',
        'intervalUnit' => 'intervalUnit',
        'ispCities' => 'ispCities',
        'option' => 'option',
        'taskName' => 'taskName',
    ];

    public function validate()
    {
        if (null !== $this->customSchedule) {
            $this->customSchedule->validate();
        }
        if (\is_array($this->ispCities)) {
            Model::validateArray($this->ispCities);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['address'] = $this->address;
        }

        if (null !== $this->customSchedule) {
            $res['customSchedule'] = null !== $this->customSchedule ? $this->customSchedule->toArray($noStream) : $this->customSchedule;
        }

        if (null !== $this->interval) {
            $res['interval'] = $this->interval;
        }

        if (null !== $this->intervalUnit) {
            $res['intervalUnit'] = $this->intervalUnit;
        }

        if (null !== $this->ispCities) {
            if (\is_array($this->ispCities)) {
                $res['ispCities'] = [];
                $n1 = 0;
                foreach ($this->ispCities as $item1) {
                    $res['ispCities'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->option) {
            $res['option'] = $this->option;
        }

        if (null !== $this->taskName) {
            $res['taskName'] = $this->taskName;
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
        if (isset($map['address'])) {
            $model->address = $map['address'];
        }

        if (isset($map['customSchedule'])) {
            $model->customSchedule = customSchedule::fromMap($map['customSchedule']);
        }

        if (isset($map['interval'])) {
            $model->interval = $map['interval'];
        }

        if (isset($map['intervalUnit'])) {
            $model->intervalUnit = $map['intervalUnit'];
        }

        if (isset($map['ispCities'])) {
            if (!empty($map['ispCities'])) {
                $model->ispCities = [];
                $n1 = 0;
                foreach ($map['ispCities'] as $item1) {
                    $model->ispCities[$n1] = ispCities::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['option'])) {
            $model->option = $map['option'];
        }

        if (isset($map['taskName'])) {
            $model->taskName = $map['taskName'];
        }

        return $model;
    }
}
