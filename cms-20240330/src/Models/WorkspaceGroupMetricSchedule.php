<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class WorkspaceGroupMetricSchedule extends Model
{
    /**
     * @var int
     */
    public $attempts;

    /**
     * @var int
     */
    public $desiredVersion;

    /**
     * @var string
     */
    public $errorType;

    /**
     * @var string
     */
    public $lastRoundFinishedAt;

    /**
     * @var string
     */
    public $nextDueAt;

    /**
     * @var int
     */
    public $processedCount;

    /**
     * @var int
     */
    public $roundVersion;

    /**
     * @var string
     */
    public $updatedAt;
    protected $_name = [
        'attempts' => 'attempts',
        'desiredVersion' => 'desiredVersion',
        'errorType' => 'errorType',
        'lastRoundFinishedAt' => 'lastRoundFinishedAt',
        'nextDueAt' => 'nextDueAt',
        'processedCount' => 'processedCount',
        'roundVersion' => 'roundVersion',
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

        if (null !== $this->desiredVersion) {
            $res['desiredVersion'] = $this->desiredVersion;
        }

        if (null !== $this->errorType) {
            $res['errorType'] = $this->errorType;
        }

        if (null !== $this->lastRoundFinishedAt) {
            $res['lastRoundFinishedAt'] = $this->lastRoundFinishedAt;
        }

        if (null !== $this->nextDueAt) {
            $res['nextDueAt'] = $this->nextDueAt;
        }

        if (null !== $this->processedCount) {
            $res['processedCount'] = $this->processedCount;
        }

        if (null !== $this->roundVersion) {
            $res['roundVersion'] = $this->roundVersion;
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

        if (isset($map['desiredVersion'])) {
            $model->desiredVersion = $map['desiredVersion'];
        }

        if (isset($map['errorType'])) {
            $model->errorType = $map['errorType'];
        }

        if (isset($map['lastRoundFinishedAt'])) {
            $model->lastRoundFinishedAt = $map['lastRoundFinishedAt'];
        }

        if (isset($map['nextDueAt'])) {
            $model->nextDueAt = $map['nextDueAt'];
        }

        if (isset($map['processedCount'])) {
            $model->processedCount = $map['processedCount'];
        }

        if (isset($map['roundVersion'])) {
            $model->roundVersion = $map['roundVersion'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        return $model;
    }
}
