<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody;

use AlibabaCloud\Dara\Model;

class schedule extends Model
{
    /**
     * @var string
     */
    public $frequency;

    /**
     * @var int
     */
    public $lookbackDays;

    /**
     * @var string
     */
    public $runTime;

    /**
     * @var string
     */
    public $timezone;

    /**
     * @var int
     */
    public $weekday;
    protected $_name = [
        'frequency' => 'frequency',
        'lookbackDays' => 'lookbackDays',
        'runTime' => 'runTime',
        'timezone' => 'timezone',
        'weekday' => 'weekday',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->frequency) {
            $res['frequency'] = $this->frequency;
        }

        if (null !== $this->lookbackDays) {
            $res['lookbackDays'] = $this->lookbackDays;
        }

        if (null !== $this->runTime) {
            $res['runTime'] = $this->runTime;
        }

        if (null !== $this->timezone) {
            $res['timezone'] = $this->timezone;
        }

        if (null !== $this->weekday) {
            $res['weekday'] = $this->weekday;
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
        if (isset($map['frequency'])) {
            $model->frequency = $map['frequency'];
        }

        if (isset($map['lookbackDays'])) {
            $model->lookbackDays = $map['lookbackDays'];
        }

        if (isset($map['runTime'])) {
            $model->runTime = $map['runTime'];
        }

        if (isset($map['timezone'])) {
            $model->timezone = $map['timezone'];
        }

        if (isset($map['weekday'])) {
            $model->weekday = $map['weekday'];
        }

        return $model;
    }
}
