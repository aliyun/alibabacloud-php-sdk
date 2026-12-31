<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ComparePipelineVersionsResponseBody\data;

use AlibabaCloud\Dara\Model;

class right extends Model
{
    /**
     * @var string
     */
    public $basicInfo;

    /**
     * @var string
     */
    public $pipelineConfig;

    /**
     * @var string
     */
    public $scheduleConfig;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'basicInfo' => 'BasicInfo',
        'pipelineConfig' => 'PipelineConfig',
        'scheduleConfig' => 'ScheduleConfig',
        'version' => 'Version',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->basicInfo) {
            $res['BasicInfo'] = $this->basicInfo;
        }

        if (null !== $this->pipelineConfig) {
            $res['PipelineConfig'] = $this->pipelineConfig;
        }

        if (null !== $this->scheduleConfig) {
            $res['ScheduleConfig'] = $this->scheduleConfig;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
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
        if (isset($map['BasicInfo'])) {
            $model->basicInfo = $map['BasicInfo'];
        }

        if (isset($map['PipelineConfig'])) {
            $model->pipelineConfig = $map['PipelineConfig'];
        }

        if (isset($map['ScheduleConfig'])) {
            $model->scheduleConfig = $map['ScheduleConfig'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
