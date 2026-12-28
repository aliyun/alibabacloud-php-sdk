<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models\DescribeIntelligentGuardTaskInstanceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeIntelligentGuardTaskInstanceResponseBody\data\guardStatus;

class data extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $description;

    /**
     * @var guardStatus[]
     */
    public $guardStatus;

    /**
     * @var string
     */
    public $instance;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'category' => 'Category',
        'description' => 'Description',
        'guardStatus' => 'GuardStatus',
        'instance' => 'Instance',
        'regionId' => 'RegionId',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        if (\is_array($this->guardStatus)) {
            Model::validateArray($this->guardStatus);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->guardStatus) {
            if (\is_array($this->guardStatus)) {
                $res['GuardStatus'] = [];
                $n1 = 0;
                foreach ($this->guardStatus as $item1) {
                    $res['GuardStatus'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->instance) {
            $res['Instance'] = $this->instance;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['GuardStatus'])) {
            if (!empty($map['GuardStatus'])) {
                $model->guardStatus = [];
                $n1 = 0;
                foreach ($map['GuardStatus'] as $item1) {
                    $model->guardStatus[$n1] = guardStatus::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Instance'])) {
            $model->instance = $map['Instance'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
