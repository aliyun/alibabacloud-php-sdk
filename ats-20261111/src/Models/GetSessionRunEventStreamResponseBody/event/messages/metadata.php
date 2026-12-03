<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\messages;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\messages\metadata\runtimeInput;

class metadata extends Model
{
    /**
     * @var runtimeInput
     */
    public $runtimeInput;
    protected $_name = [
        'runtimeInput' => 'runtimeInput',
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
        if (null !== $this->runtimeInput) {
            $res['runtimeInput'] = null !== $this->runtimeInput ? $this->runtimeInput->toArray($noStream) : $this->runtimeInput;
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
        if (isset($map['runtimeInput'])) {
            $model->runtimeInput = runtimeInput::fromMap($map['runtimeInput']);
        }

        return $model;
    }
}
