<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class SubmitSessionRunInputShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $inputId;

    /**
     * @var string
     */
    public $knowledgeRefsShrink;

    /**
     * @var string
     */
    public $messageShrink;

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
        'knowledgeRefsShrink' => 'KnowledgeRefs',
        'messageShrink' => 'Message',
        'runId' => 'RunId',
        'sessionId' => 'SessionId',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->inputId) {
            $res['InputId'] = $this->inputId;
        }

        if (null !== $this->knowledgeRefsShrink) {
            $res['KnowledgeRefs'] = $this->knowledgeRefsShrink;
        }

        if (null !== $this->messageShrink) {
            $res['Message'] = $this->messageShrink;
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
            $model->knowledgeRefsShrink = $map['KnowledgeRefs'];
        }

        if (isset($map['Message'])) {
            $model->messageShrink = $map['Message'];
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
