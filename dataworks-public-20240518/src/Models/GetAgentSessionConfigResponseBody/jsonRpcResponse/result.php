<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\GetAgentSessionConfigResponseBody\jsonRpcResponse;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\GetAgentSessionConfigResponseBody\jsonRpcResponse\result\configOptions;

class result extends Model
{
    /**
     * @var configOptions[]
     */
    public $configOptions;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $modelId;

    /**
     * @var string
     */
    public $reasoningEffort;
    protected $_name = [
        'configOptions' => 'ConfigOptions',
        'mode' => 'Mode',
        'modelId' => 'ModelId',
        'reasoningEffort' => 'ReasoningEffort',
    ];

    public function validate()
    {
        if (\is_array($this->configOptions)) {
            Model::validateArray($this->configOptions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->configOptions) {
            if (\is_array($this->configOptions)) {
                $res['ConfigOptions'] = [];
                $n1 = 0;
                foreach ($this->configOptions as $item1) {
                    $res['ConfigOptions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->reasoningEffort) {
            $res['ReasoningEffort'] = $this->reasoningEffort;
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
        if (isset($map['ConfigOptions'])) {
            if (!empty($map['ConfigOptions'])) {
                $model->configOptions = [];
                $n1 = 0;
                foreach ($map['ConfigOptions'] as $item1) {
                    $model->configOptions[$n1] = configOptions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ReasoningEffort'])) {
            $model->reasoningEffort = $map['ReasoningEffort'];
        }

        return $model;
    }
}
