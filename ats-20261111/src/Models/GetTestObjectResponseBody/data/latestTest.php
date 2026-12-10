<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data;

use AlibabaCloud\Dara\Model;

/**
 * @internal
 *
 * @coversNothing
 */
class latestTest extends Model
{
    /**
     * @var int
     */
    public $caseCount;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var int
     */
    public $executionFailed;

    /**
     * @var string
     */
    public $executionId;

    /**
     * @var int
     */
    public $failed;

    /**
     * @var string
     */
    public $finishedAt;

    /**
     * @var int
     */
    public $notEvaluated;

    /**
     * @var int
     */
    public $passed;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'caseCount' => 'CaseCount',
        'conversationId' => 'ConversationId',
        'executionFailed' => 'ExecutionFailed',
        'executionId' => 'ExecutionId',
        'failed' => 'Failed',
        'finishedAt' => 'FinishedAt',
        'notEvaluated' => 'NotEvaluated',
        'passed' => 'Passed',
        'revision' => 'Revision',
        'taskId' => 'TaskId',
        'title' => 'Title',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseCount) {
            $res['CaseCount'] = $this->caseCount;
        }

        if (null !== $this->conversationId) {
            $res['ConversationId'] = $this->conversationId;
        }

        if (null !== $this->executionFailed) {
            $res['ExecutionFailed'] = $this->executionFailed;
        }

        if (null !== $this->executionId) {
            $res['ExecutionId'] = $this->executionId;
        }

        if (null !== $this->failed) {
            $res['Failed'] = $this->failed;
        }

        if (null !== $this->finishedAt) {
            $res['FinishedAt'] = $this->finishedAt;
        }

        if (null !== $this->notEvaluated) {
            $res['NotEvaluated'] = $this->notEvaluated;
        }

        if (null !== $this->passed) {
            $res['Passed'] = $this->passed;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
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
        if (isset($map['CaseCount'])) {
            $model->caseCount = $map['CaseCount'];
        }

        if (isset($map['ConversationId'])) {
            $model->conversationId = $map['ConversationId'];
        }

        if (isset($map['ExecutionFailed'])) {
            $model->executionFailed = $map['ExecutionFailed'];
        }

        if (isset($map['ExecutionId'])) {
            $model->executionId = $map['ExecutionId'];
        }

        if (isset($map['Failed'])) {
            $model->failed = $map['Failed'];
        }

        if (isset($map['FinishedAt'])) {
            $model->finishedAt = $map['FinishedAt'];
        }

        if (isset($map['NotEvaluated'])) {
            $model->notEvaluated = $map['NotEvaluated'];
        }

        if (isset($map['Passed'])) {
            $model->passed = $map['Passed'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
