<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class WorkspaceGroupTaskRetry extends Model
{
    /**
     * @var bool
     */
    public $accepted;

    /**
     * @var string
     */
    public $retryAt;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'accepted' => 'accepted',
        'retryAt' => 'retryAt',
        'taskId' => 'taskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accepted) {
            $res['accepted'] = $this->accepted;
        }

        if (null !== $this->retryAt) {
            $res['retryAt'] = $this->retryAt;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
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
        if (isset($map['accepted'])) {
            $model->accepted = $map['accepted'];
        }

        if (isset($map['retryAt'])) {
            $model->retryAt = $map['retryAt'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        return $model;
    }
}
