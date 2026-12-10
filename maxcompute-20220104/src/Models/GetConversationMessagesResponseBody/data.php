<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data\executionError;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data\messages;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data\runRefresh;

class data extends Model
{
    /**
     * @var executionError
     */
    public $executionError;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var messages[]
     */
    public $messages;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var runRefresh
     */
    public $runRefresh;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'executionError' => 'executionError',
        'maxResults' => 'maxResults',
        'messages' => 'messages',
        'nextToken' => 'nextToken',
        'runRefresh' => 'runRefresh',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->executionError) {
            $this->executionError->validate();
        }
        if (\is_array($this->messages)) {
            Model::validateArray($this->messages);
        }
        if (null !== $this->runRefresh) {
            $this->runRefresh->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->executionError) {
            $res['executionError'] = null !== $this->executionError ? $this->executionError->toArray($noStream) : $this->executionError;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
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

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->runRefresh) {
            $res['runRefresh'] = null !== $this->runRefresh ? $this->runRefresh->toArray($noStream) : $this->runRefresh;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['executionError'])) {
            $model->executionError = executionError::fromMap($map['executionError']);
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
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

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['runRefresh'])) {
            $model->runRefresh = runRefresh::fromMap($map['runRefresh']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
