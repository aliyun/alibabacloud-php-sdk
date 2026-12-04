<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsaic\V20230930\Models\DescribeScheduledTaskExecutionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Edsaic\V20230930\Models\DescribeScheduledTaskExecutionsResponseBody\executions\artifacts;

class executions extends Model
{
    /**
     * @var string
     */
    public $agentId;

    /**
     * @var int
     */
    public $artifactCount;

    /**
     * @var artifacts[]
     */
    public $artifacts;

    /**
     * @var string
     */
    public $completedAt;

    /**
     * @var string
     */
    public $configSnapshot;

    /**
     * @var int
     */
    public $durationMs;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $output;

    /**
     * @var string
     */
    public $scheduledId;

    /**
     * @var string
     */
    public $sessionId;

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
    public $taskDigest;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'agentId' => 'AgentId',
        'artifactCount' => 'ArtifactCount',
        'artifacts' => 'Artifacts',
        'completedAt' => 'CompletedAt',
        'configSnapshot' => 'ConfigSnapshot',
        'durationMs' => 'DurationMs',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'instanceId' => 'InstanceId',
        'output' => 'Output',
        'scheduledId' => 'ScheduledId',
        'sessionId' => 'SessionId',
        'startedAt' => 'StartedAt',
        'status' => 'Status',
        'taskDigest' => 'TaskDigest',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        if (\is_array($this->artifacts)) {
            Model::validateArray($this->artifacts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentId) {
            $res['AgentId'] = $this->agentId;
        }

        if (null !== $this->artifactCount) {
            $res['ArtifactCount'] = $this->artifactCount;
        }

        if (null !== $this->artifacts) {
            if (\is_array($this->artifacts)) {
                $res['Artifacts'] = [];
                $n1 = 0;
                foreach ($this->artifacts as $item1) {
                    $res['Artifacts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->completedAt) {
            $res['CompletedAt'] = $this->completedAt;
        }

        if (null !== $this->configSnapshot) {
            $res['ConfigSnapshot'] = $this->configSnapshot;
        }

        if (null !== $this->durationMs) {
            $res['DurationMs'] = $this->durationMs;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->output) {
            $res['Output'] = $this->output;
        }

        if (null !== $this->scheduledId) {
            $res['ScheduledId'] = $this->scheduledId;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->startedAt) {
            $res['StartedAt'] = $this->startedAt;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskDigest) {
            $res['TaskDigest'] = $this->taskDigest;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['AgentId'])) {
            $model->agentId = $map['AgentId'];
        }

        if (isset($map['ArtifactCount'])) {
            $model->artifactCount = $map['ArtifactCount'];
        }

        if (isset($map['Artifacts'])) {
            if (!empty($map['Artifacts'])) {
                $model->artifacts = [];
                $n1 = 0;
                foreach ($map['Artifacts'] as $item1) {
                    $model->artifacts[$n1] = artifacts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['CompletedAt'])) {
            $model->completedAt = $map['CompletedAt'];
        }

        if (isset($map['ConfigSnapshot'])) {
            $model->configSnapshot = $map['ConfigSnapshot'];
        }

        if (isset($map['DurationMs'])) {
            $model->durationMs = $map['DurationMs'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['Output'])) {
            $model->output = $map['Output'];
        }

        if (isset($map['ScheduledId'])) {
            $model->scheduledId = $map['ScheduledId'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['StartedAt'])) {
            $model->startedAt = $map['StartedAt'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskDigest'])) {
            $model->taskDigest = $map['TaskDigest'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
