<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\message;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resources;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resume;

class StartSessionRunRequest extends Model
{
    /**
     * @var message
     */
    public $message;

    /**
     * @var resources
     */
    public $resources;

    /**
     * @var resume
     */
    public $resume;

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
        'message' => 'Message',
        'resources' => 'Resources',
        'resume' => 'Resume',
        'runId' => 'RunId',
        'sessionId' => 'SessionId',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (null !== $this->message) {
            $this->message->validate();
        }
        if (null !== $this->resources) {
            $this->resources->validate();
        }
        if (null !== $this->resume) {
            $this->resume->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->message) {
            $res['Message'] = null !== $this->message ? $this->message->toArray($noStream) : $this->message;
        }

        if (null !== $this->resources) {
            $res['Resources'] = null !== $this->resources ? $this->resources->toArray($noStream) : $this->resources;
        }

        if (null !== $this->resume) {
            $res['Resume'] = null !== $this->resume ? $this->resume->toArray($noStream) : $this->resume;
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
        if (isset($map['Message'])) {
            $model->message = message::fromMap($map['Message']);
        }

        if (isset($map['Resources'])) {
            $model->resources = resources::fromMap($map['Resources']);
        }

        if (isset($map['Resume'])) {
            $model->resume = resume::fromMap($map['Resume']);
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
