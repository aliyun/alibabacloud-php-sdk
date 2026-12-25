<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class WorkspaceGroupTask extends Model
{
    /**
     * @var int
     */
    public $attempts;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $errorType;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var int
     */
    public $processedCount;

    /**
     * @var string
     */
    public $retryAt;

    /**
     * @var string
     */
    public $supersededBy;

    /**
     * @var int
     */
    public $targetVersion;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $updatedAt;
    protected $_name = [
        'attempts' => 'attempts',
        'createdAt' => 'createdAt',
        'errorType' => 'errorType',
        'phase' => 'phase',
        'processedCount' => 'processedCount',
        'retryAt' => 'retryAt',
        'supersededBy' => 'supersededBy',
        'targetVersion' => 'targetVersion',
        'taskId' => 'taskId',
        'updatedAt' => 'updatedAt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attempts) {
            $res['attempts'] = $this->attempts;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->errorType) {
            $res['errorType'] = $this->errorType;
        }

        if (null !== $this->phase) {
            $res['phase'] = $this->phase;
        }

        if (null !== $this->processedCount) {
            $res['processedCount'] = $this->processedCount;
        }

        if (null !== $this->retryAt) {
            $res['retryAt'] = $this->retryAt;
        }

        if (null !== $this->supersededBy) {
            $res['supersededBy'] = $this->supersededBy;
        }

        if (null !== $this->targetVersion) {
            $res['targetVersion'] = $this->targetVersion;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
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
        if (isset($map['attempts'])) {
            $model->attempts = $map['attempts'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['errorType'])) {
            $model->errorType = $map['errorType'];
        }

        if (isset($map['phase'])) {
            $model->phase = $map['phase'];
        }

        if (isset($map['processedCount'])) {
            $model->processedCount = $map['processedCount'];
        }

        if (isset($map['retryAt'])) {
            $model->retryAt = $map['retryAt'];
        }

        if (isset($map['supersededBy'])) {
            $model->supersededBy = $map['supersededBy'];
        }

        if (isset($map['targetVersion'])) {
            $model->targetVersion = $map['targetVersion'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        return $model;
    }
}
