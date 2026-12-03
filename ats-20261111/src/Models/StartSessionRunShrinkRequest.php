<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class StartSessionRunShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $messageShrink;

    /**
     * @var string
     */
    public $resourcesShrink;

    /**
     * @var string
     */
    public $resumeShrink;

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
        'messageShrink' => 'Message',
        'resourcesShrink' => 'Resources',
        'resumeShrink' => 'Resume',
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
        if (null !== $this->messageShrink) {
            $res['Message'] = $this->messageShrink;
        }

        if (null !== $this->resourcesShrink) {
            $res['Resources'] = $this->resourcesShrink;
        }

        if (null !== $this->resumeShrink) {
            $res['Resume'] = $this->resumeShrink;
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
            $model->messageShrink = $map['Message'];
        }

        if (isset($map['Resources'])) {
            $model->resourcesShrink = $map['Resources'];
        }

        if (isset($map['Resume'])) {
            $model->resumeShrink = $map['Resume'];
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
