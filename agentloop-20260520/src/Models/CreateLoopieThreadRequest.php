<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieThreadRequest\variables;

class CreateLoopieThreadRequest extends Model
{
    /**
     * @var string
     */
    public $agentspace;

    /**
     * @var string[]
     */
    public $attributes;

    /**
     * @var string
     */
    public $title;

    /**
     * @var variables
     */
    public $variables;
    protected $_name = [
        'agentspace' => 'agentspace',
        'attributes' => 'attributes',
        'title' => 'title',
        'variables' => 'variables',
    ];

    public function validate()
    {
        if (\is_array($this->attributes)) {
            Model::validateArray($this->attributes);
        }
        if (null !== $this->variables) {
            $this->variables->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentspace) {
            $res['agentspace'] = $this->agentspace;
        }

        if (null !== $this->attributes) {
            if (\is_array($this->attributes)) {
                $res['attributes'] = [];
                foreach ($this->attributes as $key1 => $value1) {
                    $res['attributes'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->title) {
            $res['title'] = $this->title;
        }

        if (null !== $this->variables) {
            $res['variables'] = null !== $this->variables ? $this->variables->toArray($noStream) : $this->variables;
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
        if (isset($map['agentspace'])) {
            $model->agentspace = $map['agentspace'];
        }

        if (isset($map['attributes'])) {
            if (!empty($map['attributes'])) {
                $model->attributes = [];
                foreach ($map['attributes'] as $key1 => $value1) {
                    $model->attributes[$key1] = $value1;
                }
            }
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        if (isset($map['variables'])) {
            $model->variables = variables::fromMap($map['variables']);
        }

        return $model;
    }
}
