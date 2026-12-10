<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\fallback;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\fallback\config\target;

class config extends Model
{
    /**
     * @var target
     */
    public $target;

    /**
     * @var string
     */
    public $triggerScope;
    protected $_name = [
        'target' => 'target',
        'triggerScope' => 'triggerScope',
    ];

    public function validate()
    {
        if (null !== $this->target) {
            $this->target->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->target) {
            $res['target'] = null !== $this->target ? $this->target->toArray($noStream) : $this->target;
        }

        if (null !== $this->triggerScope) {
            $res['triggerScope'] = $this->triggerScope;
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
        if (isset($map['target'])) {
            $model->target = target::fromMap($map['target']);
        }

        if (isset($map['triggerScope'])) {
            $model->triggerScope = $map['triggerScope'];
        }

        return $model;
    }
}
