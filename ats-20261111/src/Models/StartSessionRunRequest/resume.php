<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resume\targetTaskRef;

class resume extends Model
{
    /**
     * @var string
     */
    public $interruptId;

    /**
     * @var mixed[]
     */
    public $payload;

    /**
     * @var string
     */
    public $status;

    /**
     * @var targetTaskRef
     */
    public $targetTaskRef;
    protected $_name = [
        'interruptId' => 'InterruptId',
        'payload' => 'Payload',
        'status' => 'Status',
        'targetTaskRef' => 'TargetTaskRef',
    ];

    public function validate()
    {
        if (\is_array($this->payload)) {
            Model::validateArray($this->payload);
        }
        if (null !== $this->targetTaskRef) {
            $this->targetTaskRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->interruptId) {
            $res['InterruptId'] = $this->interruptId;
        }

        if (null !== $this->payload) {
            if (\is_array($this->payload)) {
                $res['Payload'] = [];
                foreach ($this->payload as $key1 => $value1) {
                    $res['Payload'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->targetTaskRef) {
            $res['TargetTaskRef'] = null !== $this->targetTaskRef ? $this->targetTaskRef->toArray($noStream) : $this->targetTaskRef;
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
        if (isset($map['InterruptId'])) {
            $model->interruptId = $map['InterruptId'];
        }

        if (isset($map['Payload'])) {
            if (!empty($map['Payload'])) {
                $model->payload = [];
                foreach ($map['Payload'] as $key1 => $value1) {
                    $model->payload[$key1] = $value1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TargetTaskRef'])) {
            $model->targetTaskRef = targetTaskRef::fromMap($map['TargetTaskRef']);
        }

        return $model;
    }
}
