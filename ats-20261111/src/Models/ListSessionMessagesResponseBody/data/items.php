<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionMessagesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionMessagesResponseBody\data\items\runtimeInput;

class items extends Model
{
    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $messageId;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var runtimeInput
     */
    public $runtimeInput;

    /**
     * @var string
     */
    public $text;
    protected $_name = [
        'createdAt' => 'CreatedAt',
        'messageId' => 'MessageId',
        'role' => 'Role',
        'runId' => 'RunId',
        'runtimeInput' => 'RuntimeInput',
        'text' => 'Text',
    ];

    public function validate()
    {
        if (null !== $this->runtimeInput) {
            $this->runtimeInput->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->messageId) {
            $res['MessageId'] = $this->messageId;
        }

        if (null !== $this->role) {
            $res['Role'] = $this->role;
        }

        if (null !== $this->runId) {
            $res['RunId'] = $this->runId;
        }

        if (null !== $this->runtimeInput) {
            $res['RuntimeInput'] = null !== $this->runtimeInput ? $this->runtimeInput->toArray($noStream) : $this->runtimeInput;
        }

        if (null !== $this->text) {
            $res['Text'] = $this->text;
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
        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['MessageId'])) {
            $model->messageId = $map['MessageId'];
        }

        if (isset($map['Role'])) {
            $model->role = $map['Role'];
        }

        if (isset($map['RunId'])) {
            $model->runId = $map['RunId'];
        }

        if (isset($map['RuntimeInput'])) {
            $model->runtimeInput = runtimeInput::fromMap($map['RuntimeInput']);
        }

        if (isset($map['Text'])) {
            $model->text = $map['Text'];
        }

        return $model;
    }
}
