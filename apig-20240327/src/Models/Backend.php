<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\Backend\services;

class Backend extends Model
{
    /**
     * @var string
     */
    public $aiAutoRouterSubtype;

    /**
     * @var bool
     */
    public $enableSystemModels;

    /**
     * @var string
     */
    public $scene;

    /**
     * @var services[]
     */
    public $services;

    /**
     * @var TaskScenarioRouting
     */
    public $taskScenarioRouting;
    protected $_name = [
        'aiAutoRouterSubtype' => 'aiAutoRouterSubtype',
        'enableSystemModels' => 'enableSystemModels',
        'scene' => 'scene',
        'services' => 'services',
        'taskScenarioRouting' => 'taskScenarioRouting',
    ];

    public function validate()
    {
        if (\is_array($this->services)) {
            Model::validateArray($this->services);
        }
        if (null !== $this->taskScenarioRouting) {
            $this->taskScenarioRouting->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiAutoRouterSubtype) {
            $res['aiAutoRouterSubtype'] = $this->aiAutoRouterSubtype;
        }

        if (null !== $this->enableSystemModels) {
            $res['enableSystemModels'] = $this->enableSystemModels;
        }

        if (null !== $this->scene) {
            $res['scene'] = $this->scene;
        }

        if (null !== $this->services) {
            if (\is_array($this->services)) {
                $res['services'] = [];
                $n1 = 0;
                foreach ($this->services as $item1) {
                    $res['services'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taskScenarioRouting) {
            $res['taskScenarioRouting'] = null !== $this->taskScenarioRouting ? $this->taskScenarioRouting->toArray($noStream) : $this->taskScenarioRouting;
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
        if (isset($map['aiAutoRouterSubtype'])) {
            $model->aiAutoRouterSubtype = $map['aiAutoRouterSubtype'];
        }

        if (isset($map['enableSystemModels'])) {
            $model->enableSystemModels = $map['enableSystemModels'];
        }

        if (isset($map['scene'])) {
            $model->scene = $map['scene'];
        }

        if (isset($map['services'])) {
            if (!empty($map['services'])) {
                $model->services = [];
                $n1 = 0;
                foreach ($map['services'] as $item1) {
                    $model->services[$n1] = services::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['taskScenarioRouting'])) {
            $model->taskScenarioRouting = TaskScenarioRouting::fromMap($map['taskScenarioRouting']);
        }

        return $model;
    }
}
