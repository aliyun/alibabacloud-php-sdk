<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponseBody\data\readyScope;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponseBody\data\reportRefs;

class data extends Model
{
    /**
     * @var string
     */
    public $cleanupStatus;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $evaluationStatus;

    /**
     * @var string
     */
    public $executionStatus;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var mixed[]
     */
    public $preparationError;

    /**
     * @var string
     */
    public $preparationStatus;

    /**
     * @var readyScope
     */
    public $readyScope;

    /**
     * @var reportRefs[]
     */
    public $reportRefs;

    /**
     * @var mixed[][]
     */
    public $requiredInputs;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $targetId;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $verdict;
    protected $_name = [
        'cleanupStatus' => 'CleanupStatus',
        'conversationId' => 'ConversationId',
        'createdAt' => 'CreatedAt',
        'evaluationStatus' => 'EvaluationStatus',
        'executionStatus' => 'ExecutionStatus',
        'name' => 'Name',
        'phase' => 'Phase',
        'preparationError' => 'PreparationError',
        'preparationStatus' => 'PreparationStatus',
        'readyScope' => 'ReadyScope',
        'reportRefs' => 'ReportRefs',
        'requiredInputs' => 'RequiredInputs',
        'revision' => 'Revision',
        'status' => 'Status',
        'targetId' => 'TargetId',
        'taskId' => 'TaskId',
        'updatedAt' => 'UpdatedAt',
        'verdict' => 'Verdict',
    ];

    public function validate()
    {
        if (\is_array($this->preparationError)) {
            Model::validateArray($this->preparationError);
        }
        if (null !== $this->readyScope) {
            $this->readyScope->validate();
        }
        if (\is_array($this->reportRefs)) {
            Model::validateArray($this->reportRefs);
        }
        if (\is_array($this->requiredInputs)) {
            Model::validateArray($this->requiredInputs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cleanupStatus) {
            $res['CleanupStatus'] = $this->cleanupStatus;
        }

        if (null !== $this->conversationId) {
            $res['ConversationId'] = $this->conversationId;
        }

        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->evaluationStatus) {
            $res['EvaluationStatus'] = $this->evaluationStatus;
        }

        if (null !== $this->executionStatus) {
            $res['ExecutionStatus'] = $this->executionStatus;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->phase) {
            $res['Phase'] = $this->phase;
        }

        if (null !== $this->preparationError) {
            if (\is_array($this->preparationError)) {
                $res['PreparationError'] = [];
                foreach ($this->preparationError as $key1 => $value1) {
                    $res['PreparationError'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->preparationStatus) {
            $res['PreparationStatus'] = $this->preparationStatus;
        }

        if (null !== $this->readyScope) {
            $res['ReadyScope'] = null !== $this->readyScope ? $this->readyScope->toArray($noStream) : $this->readyScope;
        }

        if (null !== $this->reportRefs) {
            if (\is_array($this->reportRefs)) {
                $res['ReportRefs'] = [];
                $n1 = 0;
                foreach ($this->reportRefs as $item1) {
                    $res['ReportRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requiredInputs) {
            if (\is_array($this->requiredInputs)) {
                $res['RequiredInputs'] = [];
                $n1 = 0;
                foreach ($this->requiredInputs as $item1) {
                    if (\is_array($item1)) {
                        $res['RequiredInputs'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['RequiredInputs'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->targetId) {
            $res['TargetId'] = $this->targetId;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->updatedAt) {
            $res['UpdatedAt'] = $this->updatedAt;
        }

        if (null !== $this->verdict) {
            $res['Verdict'] = $this->verdict;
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
        if (isset($map['CleanupStatus'])) {
            $model->cleanupStatus = $map['CleanupStatus'];
        }

        if (isset($map['ConversationId'])) {
            $model->conversationId = $map['ConversationId'];
        }

        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['EvaluationStatus'])) {
            $model->evaluationStatus = $map['EvaluationStatus'];
        }

        if (isset($map['ExecutionStatus'])) {
            $model->executionStatus = $map['ExecutionStatus'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Phase'])) {
            $model->phase = $map['Phase'];
        }

        if (isset($map['PreparationError'])) {
            if (!empty($map['PreparationError'])) {
                $model->preparationError = [];
                foreach ($map['PreparationError'] as $key1 => $value1) {
                    $model->preparationError[$key1] = $value1;
                }
            }
        }

        if (isset($map['PreparationStatus'])) {
            $model->preparationStatus = $map['PreparationStatus'];
        }

        if (isset($map['ReadyScope'])) {
            $model->readyScope = readyScope::fromMap($map['ReadyScope']);
        }

        if (isset($map['ReportRefs'])) {
            if (!empty($map['ReportRefs'])) {
                $model->reportRefs = [];
                $n1 = 0;
                foreach ($map['ReportRefs'] as $item1) {
                    $model->reportRefs[$n1] = reportRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequiredInputs'])) {
            if (!empty($map['RequiredInputs'])) {
                $model->requiredInputs = [];
                $n1 = 0;
                foreach ($map['RequiredInputs'] as $item1) {
                    if (!empty($item1)) {
                        $model->requiredInputs[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->requiredInputs[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TargetId'])) {
            $model->targetId = $map['TargetId'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['UpdatedAt'])) {
            $model->updatedAt = $map['UpdatedAt'];
        }

        if (isset($map['Verdict'])) {
            $model->verdict = $map['Verdict'];
        }

        return $model;
    }
}
