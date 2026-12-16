<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints\entries\fallbacks;
use AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints\entries\primaryTargets;
use AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints\entries\reasons;

class entries extends Model
{
    /**
     * @var string
     */
    public $directSupply;

    /**
     * @var string
     */
    public $directSupplyModel;

    /**
     * @var fallbacks[]
     */
    public $fallbacks;

    /**
     * @var string
     */
    public $modelCardId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $policy;

    /**
     * @var primaryTargets[]
     */
    public $primaryTargets;

    /**
     * @var reasons[]
     */
    public $reasons;
    protected $_name = [
        'directSupply' => 'directSupply',
        'directSupplyModel' => 'directSupplyModel',
        'fallbacks' => 'fallbacks',
        'modelCardId' => 'modelCardId',
        'name' => 'name',
        'policy' => 'policy',
        'primaryTargets' => 'primaryTargets',
        'reasons' => 'reasons',
    ];

    public function validate()
    {
        if (\is_array($this->fallbacks)) {
            Model::validateArray($this->fallbacks);
        }
        if (\is_array($this->primaryTargets)) {
            Model::validateArray($this->primaryTargets);
        }
        if (\is_array($this->reasons)) {
            Model::validateArray($this->reasons);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->directSupply) {
            $res['directSupply'] = $this->directSupply;
        }

        if (null !== $this->directSupplyModel) {
            $res['directSupplyModel'] = $this->directSupplyModel;
        }

        if (null !== $this->fallbacks) {
            if (\is_array($this->fallbacks)) {
                $res['fallbacks'] = [];
                $n1 = 0;
                foreach ($this->fallbacks as $item1) {
                    $res['fallbacks'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelCardId) {
            $res['modelCardId'] = $this->modelCardId;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->policy) {
            $res['policy'] = $this->policy;
        }

        if (null !== $this->primaryTargets) {
            if (\is_array($this->primaryTargets)) {
                $res['primaryTargets'] = [];
                $n1 = 0;
                foreach ($this->primaryTargets as $item1) {
                    $res['primaryTargets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->reasons) {
            if (\is_array($this->reasons)) {
                $res['reasons'] = [];
                $n1 = 0;
                foreach ($this->reasons as $item1) {
                    $res['reasons'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['directSupply'])) {
            $model->directSupply = $map['directSupply'];
        }

        if (isset($map['directSupplyModel'])) {
            $model->directSupplyModel = $map['directSupplyModel'];
        }

        if (isset($map['fallbacks'])) {
            if (!empty($map['fallbacks'])) {
                $model->fallbacks = [];
                $n1 = 0;
                foreach ($map['fallbacks'] as $item1) {
                    $model->fallbacks[$n1] = fallbacks::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['modelCardId'])) {
            $model->modelCardId = $map['modelCardId'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['policy'])) {
            $model->policy = $map['policy'];
        }

        if (isset($map['primaryTargets'])) {
            if (!empty($map['primaryTargets'])) {
                $model->primaryTargets = [];
                $n1 = 0;
                foreach ($map['primaryTargets'] as $item1) {
                    $model->primaryTargets[$n1] = primaryTargets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['reasons'])) {
            if (!empty($map['reasons'])) {
                $model->reasons = [];
                $n1 = 0;
                foreach ($map['reasons'] as $item1) {
                    $model->reasons[$n1] = reasons::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
