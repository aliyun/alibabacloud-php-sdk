<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictDetection extends Model
{
    /**
     * @var string
     */
    public $completedAt;

    /**
     * @var string
     */
    public $detectionId;

    /**
     * @var int
     */
    public $evaluatedCount;

    /**
     * @var AlertTargetConflictFailure
     */
    public $failure;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var int
     */
    public $processedRows;

    /**
     * @var string
     */
    public $queuedAt;

    /**
     * @var string
     */
    public $readCompletedAt;

    /**
     * @var string
     */
    public $readStartedAt;

    /**
     * @var string
     */
    public $startedAt;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'completedAt' => 'completedAt',
        'detectionId' => 'detectionId',
        'evaluatedCount' => 'evaluatedCount',
        'failure' => 'failure',
        'phase' => 'phase',
        'processedRows' => 'processedRows',
        'queuedAt' => 'queuedAt',
        'readCompletedAt' => 'readCompletedAt',
        'readStartedAt' => 'readStartedAt',
        'startedAt' => 'startedAt',
        'state' => 'state',
    ];

    public function validate()
    {
        if (null !== $this->failure) {
            $this->failure->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->completedAt) {
            $res['completedAt'] = $this->completedAt;
        }

        if (null !== $this->detectionId) {
            $res['detectionId'] = $this->detectionId;
        }

        if (null !== $this->evaluatedCount) {
            $res['evaluatedCount'] = $this->evaluatedCount;
        }

        if (null !== $this->failure) {
            $res['failure'] = null !== $this->failure ? $this->failure->toArray($noStream) : $this->failure;
        }

        if (null !== $this->phase) {
            $res['phase'] = $this->phase;
        }

        if (null !== $this->processedRows) {
            $res['processedRows'] = $this->processedRows;
        }

        if (null !== $this->queuedAt) {
            $res['queuedAt'] = $this->queuedAt;
        }

        if (null !== $this->readCompletedAt) {
            $res['readCompletedAt'] = $this->readCompletedAt;
        }

        if (null !== $this->readStartedAt) {
            $res['readStartedAt'] = $this->readStartedAt;
        }

        if (null !== $this->startedAt) {
            $res['startedAt'] = $this->startedAt;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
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
        if (isset($map['completedAt'])) {
            $model->completedAt = $map['completedAt'];
        }

        if (isset($map['detectionId'])) {
            $model->detectionId = $map['detectionId'];
        }

        if (isset($map['evaluatedCount'])) {
            $model->evaluatedCount = $map['evaluatedCount'];
        }

        if (isset($map['failure'])) {
            $model->failure = AlertTargetConflictFailure::fromMap($map['failure']);
        }

        if (isset($map['phase'])) {
            $model->phase = $map['phase'];
        }

        if (isset($map['processedRows'])) {
            $model->processedRows = $map['processedRows'];
        }

        if (isset($map['queuedAt'])) {
            $model->queuedAt = $map['queuedAt'];
        }

        if (isset($map['readCompletedAt'])) {
            $model->readCompletedAt = $map['readCompletedAt'];
        }

        if (isset($map['readStartedAt'])) {
            $model->readStartedAt = $map['readStartedAt'];
        }

        if (isset($map['startedAt'])) {
            $model->startedAt = $map['startedAt'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
