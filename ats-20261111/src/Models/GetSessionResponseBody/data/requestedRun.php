<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\businessTaskRefs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\taskRefs;

class requestedRun extends Model
{
    /**
     * @var businessTaskRefs[]
     */
    public $businessTaskRefs;

    /**
     * @var string
     */
    public $lastSequence;

    /**
     * @var string
     */
    public $outcome;

    /**
     * @var resolvedScopes[]
     */
    public $resolvedScopes;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var taskRefs[]
     */
    public $taskRefs;
    protected $_name = [
        'businessTaskRefs' => 'BusinessTaskRefs',
        'lastSequence' => 'LastSequence',
        'outcome' => 'Outcome',
        'resolvedScopes' => 'ResolvedScopes',
        'runId' => 'RunId',
        'status' => 'Status',
        'taskRefs' => 'TaskRefs',
    ];

    public function validate()
    {
        if (\is_array($this->businessTaskRefs)) {
            Model::validateArray($this->businessTaskRefs);
        }
        if (\is_array($this->resolvedScopes)) {
            Model::validateArray($this->resolvedScopes);
        }
        if (\is_array($this->taskRefs)) {
            Model::validateArray($this->taskRefs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessTaskRefs) {
            if (\is_array($this->businessTaskRefs)) {
                $res['BusinessTaskRefs'] = [];
                $n1 = 0;
                foreach ($this->businessTaskRefs as $item1) {
                    $res['BusinessTaskRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->lastSequence) {
            $res['LastSequence'] = $this->lastSequence;
        }

        if (null !== $this->outcome) {
            $res['Outcome'] = $this->outcome;
        }

        if (null !== $this->resolvedScopes) {
            if (\is_array($this->resolvedScopes)) {
                $res['ResolvedScopes'] = [];
                $n1 = 0;
                foreach ($this->resolvedScopes as $item1) {
                    $res['ResolvedScopes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->runId) {
            $res['RunId'] = $this->runId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskRefs) {
            if (\is_array($this->taskRefs)) {
                $res['TaskRefs'] = [];
                $n1 = 0;
                foreach ($this->taskRefs as $item1) {
                    $res['TaskRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['BusinessTaskRefs'])) {
            if (!empty($map['BusinessTaskRefs'])) {
                $model->businessTaskRefs = [];
                $n1 = 0;
                foreach ($map['BusinessTaskRefs'] as $item1) {
                    $model->businessTaskRefs[$n1] = businessTaskRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['LastSequence'])) {
            $model->lastSequence = $map['LastSequence'];
        }

        if (isset($map['Outcome'])) {
            $model->outcome = $map['Outcome'];
        }

        if (isset($map['ResolvedScopes'])) {
            if (!empty($map['ResolvedScopes'])) {
                $model->resolvedScopes = [];
                $n1 = 0;
                foreach ($map['ResolvedScopes'] as $item1) {
                    $model->resolvedScopes[$n1] = resolvedScopes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RunId'])) {
            $model->runId = $map['RunId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskRefs'])) {
            if (!empty($map['TaskRefs'])) {
                $model->taskRefs = [];
                $n1 = 0;
                foreach ($map['TaskRefs'] as $item1) {
                    $model->taskRefs[$n1] = taskRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
