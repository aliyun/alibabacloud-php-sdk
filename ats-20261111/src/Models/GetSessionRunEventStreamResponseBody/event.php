<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\messages;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\outcome;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\value;

class event extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $delta;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $messageId;

    /**
     * @var messages[]
     */
    public $messages;

    /**
     * @var string
     */
    public $name;

    /**
     * @var outcome
     */
    public $outcome;

    /**
     * @var string
     */
    public $protocolVersion;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var snapshot
     */
    public $snapshot;

    /**
     * @var string
     */
    public $stepName;

    /**
     * @var string
     */
    public $threadId;

    /**
     * @var string
     */
    public $type;

    /**
     * @var value
     */
    public $value;
    protected $_name = [
        'code' => 'code',
        'delta' => 'delta',
        'message' => 'message',
        'messageId' => 'messageId',
        'messages' => 'messages',
        'name' => 'name',
        'outcome' => 'outcome',
        'protocolVersion' => 'protocolVersion',
        'role' => 'role',
        'runId' => 'runId',
        'snapshot' => 'snapshot',
        'stepName' => 'stepName',
        'threadId' => 'threadId',
        'type' => 'type',
        'value' => 'value',
    ];

    public function validate()
    {
        if (\is_array($this->messages)) {
            Model::validateArray($this->messages);
        }
        if (null !== $this->outcome) {
            $this->outcome->validate();
        }
        if (null !== $this->snapshot) {
            $this->snapshot->validate();
        }
        if (null !== $this->value) {
            $this->value->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->delta) {
            $res['delta'] = $this->delta;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->messageId) {
            $res['messageId'] = $this->messageId;
        }

        if (null !== $this->messages) {
            if (\is_array($this->messages)) {
                $res['messages'] = [];
                $n1 = 0;
                foreach ($this->messages as $item1) {
                    $res['messages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->outcome) {
            $res['outcome'] = null !== $this->outcome ? $this->outcome->toArray($noStream) : $this->outcome;
        }

        if (null !== $this->protocolVersion) {
            $res['protocolVersion'] = $this->protocolVersion;
        }

        if (null !== $this->role) {
            $res['role'] = $this->role;
        }

        if (null !== $this->runId) {
            $res['runId'] = $this->runId;
        }

        if (null !== $this->snapshot) {
            $res['snapshot'] = null !== $this->snapshot ? $this->snapshot->toArray($noStream) : $this->snapshot;
        }

        if (null !== $this->stepName) {
            $res['stepName'] = $this->stepName;
        }

        if (null !== $this->threadId) {
            $res['threadId'] = $this->threadId;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->value) {
            $res['value'] = null !== $this->value ? $this->value->toArray($noStream) : $this->value;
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
        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['delta'])) {
            $model->delta = $map['delta'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['messageId'])) {
            $model->messageId = $map['messageId'];
        }

        if (isset($map['messages'])) {
            if (!empty($map['messages'])) {
                $model->messages = [];
                $n1 = 0;
                foreach ($map['messages'] as $item1) {
                    $model->messages[$n1] = messages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['outcome'])) {
            $model->outcome = outcome::fromMap($map['outcome']);
        }

        if (isset($map['protocolVersion'])) {
            $model->protocolVersion = $map['protocolVersion'];
        }

        if (isset($map['role'])) {
            $model->role = $map['role'];
        }

        if (isset($map['runId'])) {
            $model->runId = $map['runId'];
        }

        if (isset($map['snapshot'])) {
            $model->snapshot = snapshot::fromMap($map['snapshot']);
        }

        if (isset($map['stepName'])) {
            $model->stepName = $map['stepName'];
        }

        if (isset($map['threadId'])) {
            $model->threadId = $map['threadId'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['value'])) {
            $model->value = value::fromMap($map['value']);
        }

        return $model;
    }
}
