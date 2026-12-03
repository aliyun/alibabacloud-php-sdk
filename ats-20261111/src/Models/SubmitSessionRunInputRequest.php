<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\SubmitSessionRunInputRequest\knowledgeRefs;
use AlibabaCloud\SDK\ATS\V20261111\Models\SubmitSessionRunInputRequest\message;

class SubmitSessionRunInputRequest extends Model
{
    /**
     * @var string
     */
    public $inputId;

    /**
     * @var knowledgeRefs[]
     */
    public $knowledgeRefs;

    /**
     * @var message
     */
    public $message;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'inputId' => 'InputId',
        'knowledgeRefs' => 'KnowledgeRefs',
        'message' => 'Message',
        'runId' => 'RunId',
        'sessionId' => 'SessionId',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (\is_array($this->knowledgeRefs)) {
            Model::validateArray($this->knowledgeRefs);
        }
        if (null !== $this->message) {
            $this->message->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->inputId) {
            $res['InputId'] = $this->inputId;
        }

        if (null !== $this->knowledgeRefs) {
            if (\is_array($this->knowledgeRefs)) {
                $res['KnowledgeRefs'] = [];
                $n1 = 0;
                foreach ($this->knowledgeRefs as $item1) {
                    $res['KnowledgeRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->message) {
            $res['Message'] = null !== $this->message ? $this->message->toArray($noStream) : $this->message;
        }

        if (null !== $this->runId) {
            $res['RunId'] = $this->runId;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['InputId'])) {
            $model->inputId = $map['InputId'];
        }

        if (isset($map['KnowledgeRefs'])) {
            if (!empty($map['KnowledgeRefs'])) {
                $model->knowledgeRefs = [];
                $n1 = 0;
                foreach ($map['KnowledgeRefs'] as $item1) {
                    $model->knowledgeRefs[$n1] = knowledgeRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Message'])) {
            $model->message = message::fromMap($map['Message']);
        }

        if (isset($map['RunId'])) {
            $model->runId = $map['RunId'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
