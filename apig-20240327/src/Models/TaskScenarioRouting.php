<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\TaskScenarioRouting\fallbackModel;
use AlibabaCloud\SDK\APIG\V20240327\Models\TaskScenarioRouting\scenarios;

class TaskScenarioRouting extends Model
{
    /**
     * @var fallbackModel
     */
    public $fallbackModel;

    /**
     * @var scenarios[]
     */
    public $scenarios;
    protected $_name = [
        'fallbackModel' => 'fallbackModel',
        'scenarios' => 'scenarios',
    ];

    public function validate()
    {
        if (null !== $this->fallbackModel) {
            $this->fallbackModel->validate();
        }
        if (\is_array($this->scenarios)) {
            Model::validateArray($this->scenarios);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fallbackModel) {
            $res['fallbackModel'] = null !== $this->fallbackModel ? $this->fallbackModel->toArray($noStream) : $this->fallbackModel;
        }

        if (null !== $this->scenarios) {
            if (\is_array($this->scenarios)) {
                $res['scenarios'] = [];
                $n1 = 0;
                foreach ($this->scenarios as $item1) {
                    $res['scenarios'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['fallbackModel'])) {
            $model->fallbackModel = fallbackModel::fromMap($map['fallbackModel']);
        }

        if (isset($map['scenarios'])) {
            if (!empty($map['scenarios'])) {
                $model->scenarios = [];
                $n1 = 0;
                foreach ($map['scenarios'] as $item1) {
                    $model->scenarios[$n1] = scenarios::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
