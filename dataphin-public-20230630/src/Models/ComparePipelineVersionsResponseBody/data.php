<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ComparePipelineVersionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ComparePipelineVersionsResponseBody\data\left;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ComparePipelineVersionsResponseBody\data\right;

class data extends Model
{
    /**
     * @var bool
     */
    public $basicInfoEqual;

    /**
     * @var left
     */
    public $left;

    /**
     * @var bool
     */
    public $pipelineConfigEqual;

    /**
     * @var right
     */
    public $right;

    /**
     * @var bool
     */
    public $scheduleConfigEqual;
    protected $_name = [
        'basicInfoEqual' => 'BasicInfoEqual',
        'left' => 'Left',
        'pipelineConfigEqual' => 'PipelineConfigEqual',
        'right' => 'Right',
        'scheduleConfigEqual' => 'ScheduleConfigEqual',
    ];

    public function validate()
    {
        if (null !== $this->left) {
            $this->left->validate();
        }
        if (null !== $this->right) {
            $this->right->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->basicInfoEqual) {
            $res['BasicInfoEqual'] = $this->basicInfoEqual;
        }

        if (null !== $this->left) {
            $res['Left'] = null !== $this->left ? $this->left->toArray($noStream) : $this->left;
        }

        if (null !== $this->pipelineConfigEqual) {
            $res['PipelineConfigEqual'] = $this->pipelineConfigEqual;
        }

        if (null !== $this->right) {
            $res['Right'] = null !== $this->right ? $this->right->toArray($noStream) : $this->right;
        }

        if (null !== $this->scheduleConfigEqual) {
            $res['ScheduleConfigEqual'] = $this->scheduleConfigEqual;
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
        if (isset($map['BasicInfoEqual'])) {
            $model->basicInfoEqual = $map['BasicInfoEqual'];
        }

        if (isset($map['Left'])) {
            $model->left = left::fromMap($map['Left']);
        }

        if (isset($map['PipelineConfigEqual'])) {
            $model->pipelineConfigEqual = $map['PipelineConfigEqual'];
        }

        if (isset($map['Right'])) {
            $model->right = right::fromMap($map['Right']);
        }

        if (isset($map['ScheduleConfigEqual'])) {
            $model->scheduleConfigEqual = $map['ScheduleConfigEqual'];
        }

        return $model;
    }
}
