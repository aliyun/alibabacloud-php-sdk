<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\CS\V20151215\Models\DescribeSessionMessagesResponseBody;

use AlibabaCloud\Dara\Model;

class messages extends Model
{
    /**
     * @var string
     */
    public $arguments;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $reasoningContent;

    /**
     * @var string
     */
    public $toolName;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'arguments' => 'arguments',
        'content' => 'content',
        'id' => 'id',
        'reasoningContent' => 'reasoning_content',
        'toolName' => 'tool_name',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->arguments) {
            $res['arguments'] = $this->arguments;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->reasoningContent) {
            $res['reasoning_content'] = $this->reasoningContent;
        }

        if (null !== $this->toolName) {
            $res['tool_name'] = $this->toolName;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['arguments'])) {
            $model->arguments = $map['arguments'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['reasoning_content'])) {
            $model->reasoningContent = $map['reasoning_content'];
        }

        if (isset($map['tool_name'])) {
            $model->toolName = $map['tool_name'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
