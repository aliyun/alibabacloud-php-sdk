<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest\input;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateViralReplicaTaskRequest\parameters;

class CreateViralReplicaTaskRequest extends Model
{
    /**
     * @var input
     */
    public $input;

    /**
     * @var parameters
     */
    public $parameters;
    protected $_name = [
        'input' => 'input',
        'parameters' => 'parameters',
    ];

    public function validate()
    {
        if (null !== $this->input) {
            $this->input->validate();
        }
        if (null !== $this->parameters) {
            $this->parameters->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->input) {
            $res['input'] = null !== $this->input ? $this->input->toArray($noStream) : $this->input;
        }

        if (null !== $this->parameters) {
            $res['parameters'] = null !== $this->parameters ? $this->parameters->toArray($noStream) : $this->parameters;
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
        if (isset($map['input'])) {
            $model->input = input::fromMap($map['input']);
        }

        if (isset($map['parameters'])) {
            $model->parameters = parameters::fromMap($map['parameters']);
        }

        return $model;
    }
}
