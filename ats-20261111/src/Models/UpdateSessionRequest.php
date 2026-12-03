<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class UpdateSessionRequest extends Model
{
    /**
     * @var bool
     */
    public $archived;

    /**
     * @var string
     */
    public $expectedLifecycleETag;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'archived' => 'Archived',
        'expectedLifecycleETag' => 'ExpectedLifecycleETag',
        'sessionId' => 'SessionId',
        'title' => 'Title',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archived) {
            $res['Archived'] = $this->archived;
        }

        if (null !== $this->expectedLifecycleETag) {
            $res['ExpectedLifecycleETag'] = $this->expectedLifecycleETag;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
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
        if (isset($map['Archived'])) {
            $model->archived = $map['Archived'];
        }

        if (isset($map['ExpectedLifecycleETag'])) {
            $model->expectedLifecycleETag = $map['ExpectedLifecycleETag'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
