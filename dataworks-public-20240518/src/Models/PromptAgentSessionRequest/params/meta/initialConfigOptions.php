<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\PromptAgentSessionRequest\params\meta;

use AlibabaCloud\Dara\Model;

class initialConfigOptions extends Model
{
    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $model;

    /**
     * @var string
     */
    public $reasoningEffort;
    protected $_name = [
        'mode' => 'Mode',
        'model' => 'Model',
        'reasoningEffort' => 'ReasoningEffort',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->model) {
            $res['Model'] = $this->model;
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
        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['Model'])) {
            $model->model = $map['Model'];
        }

        if (isset($map['ReasoningEffort'])) {
            $model->reasoningEffort = $map['ReasoningEffort'];
        }

        return $model;
    }
}
