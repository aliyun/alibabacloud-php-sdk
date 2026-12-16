<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ListGatewayFeaturesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\ListGatewayFeaturesResponseBody\data\items\constraints;
use AlibabaCloud\SDK\APIG\V20240327\Models\ListGatewayFeaturesResponseBody\data\items\definition;

class items extends Model
{
    /**
     * @var constraints
     */
    public $constraints;

    /**
     * @var definition
     */
    public $definition;

    /**
     * @var string
     */
    public $value;

    /**
     * @var string
     */
    public $valueState;
    protected $_name = [
        'constraints' => 'constraints',
        'definition' => 'definition',
        'value' => 'value',
        'valueState' => 'valueState',
    ];

    public function validate()
    {
        if (null !== $this->constraints) {
            $this->constraints->validate();
        }
        if (null !== $this->definition) {
            $this->definition->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->constraints) {
            $res['constraints'] = null !== $this->constraints ? $this->constraints->toArray($noStream) : $this->constraints;
        }

        if (null !== $this->definition) {
            $res['definition'] = null !== $this->definition ? $this->definition->toArray($noStream) : $this->definition;
        }

        if (null !== $this->value) {
            $res['value'] = $this->value;
        }

        if (null !== $this->valueState) {
            $res['valueState'] = $this->valueState;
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
        if (isset($map['constraints'])) {
            $model->constraints = constraints::fromMap($map['constraints']);
        }

        if (isset($map['definition'])) {
            $model->definition = definition::fromMap($map['definition']);
        }

        if (isset($map['value'])) {
            $model->value = $map['value'];
        }

        if (isset($map['valueState'])) {
            $model->valueState = $map['valueState'];
        }

        return $model;
    }
}
