<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanExecutionsResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $analysisType;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var string
     */
    public $dispatchStatus;

    /**
     * @var string
     */
    public $endedAt;

    /**
     * @var string
     */
    public $executionMode;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $scenario;

    /**
     * @var string
     */
    public $startedAt;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskKey;

    /**
     * @var string
     */
    public $triggerType;

    /**
     * @var string
     */
    public $windowEnd;

    /**
     * @var string
     */
    public $windowStart;
    protected $_name = [
        'analysisType' => 'analysisType',
        'createdAt' => 'createdAt',
        'definitionId' => 'definitionId',
        'dispatchStatus' => 'dispatchStatus',
        'endedAt' => 'endedAt',
        'executionMode' => 'executionMode',
        'name' => 'name',
        'scenario' => 'scenario',
        'startedAt' => 'startedAt',
        'status' => 'status',
        'taskKey' => 'taskKey',
        'triggerType' => 'triggerType',
        'windowEnd' => 'windowEnd',
        'windowStart' => 'windowStart',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisType) {
            $res['analysisType'] = $this->analysisType;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->dispatchStatus) {
            $res['dispatchStatus'] = $this->dispatchStatus;
        }

        if (null !== $this->endedAt) {
            $res['endedAt'] = $this->endedAt;
        }

        if (null !== $this->executionMode) {
            $res['executionMode'] = $this->executionMode;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->scenario) {
            $res['scenario'] = $this->scenario;
        }

        if (null !== $this->startedAt) {
            $res['startedAt'] = $this->startedAt;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->taskKey) {
            $res['taskKey'] = $this->taskKey;
        }

        if (null !== $this->triggerType) {
            $res['triggerType'] = $this->triggerType;
        }

        if (null !== $this->windowEnd) {
            $res['windowEnd'] = $this->windowEnd;
        }

        if (null !== $this->windowStart) {
            $res['windowStart'] = $this->windowStart;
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
        if (isset($map['analysisType'])) {
            $model->analysisType = $map['analysisType'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['dispatchStatus'])) {
            $model->dispatchStatus = $map['dispatchStatus'];
        }

        if (isset($map['endedAt'])) {
            $model->endedAt = $map['endedAt'];
        }

        if (isset($map['executionMode'])) {
            $model->executionMode = $map['executionMode'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['scenario'])) {
            $model->scenario = $map['scenario'];
        }

        if (isset($map['startedAt'])) {
            $model->startedAt = $map['startedAt'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        if (isset($map['triggerType'])) {
            $model->triggerType = $map['triggerType'];
        }

        if (isset($map['windowEnd'])) {
            $model->windowEnd = $map['windowEnd'];
        }

        if (isset($map['windowStart'])) {
            $model->windowStart = $map['windowStart'];
        }

        return $model;
    }
}
