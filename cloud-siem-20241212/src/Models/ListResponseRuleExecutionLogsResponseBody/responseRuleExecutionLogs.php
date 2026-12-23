<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ListResponseRuleExecutionLogsResponseBody\responseRuleExecutionLogs\conditionResults;

class responseRuleExecutionLogs extends Model
{
    /**
     * @var string
     */
    public $conditionCoverage;

    /**
     * @var conditionResults[]
     */
    public $conditionResults;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $evaluationId;

    /**
     * @var string
     */
    public $executionMode;

    /**
     * @var mixed[]
     */
    public $intendedActionDetails;

    /**
     * @var string[]
     */
    public $intendedActions;

    /**
     * @var string
     */
    public $matchResult;

    /**
     * @var string
     */
    public $reasonCode;

    /**
     * @var int
     */
    public $responseRuleId;

    /**
     * @var string
     */
    public $sourceId;

    /**
     * @var string
     */
    public $triggerType;
    protected $_name = [
        'conditionCoverage' => 'ConditionCoverage',
        'conditionResults' => 'ConditionResults',
        'createTime' => 'CreateTime',
        'evaluationId' => 'EvaluationId',
        'executionMode' => 'ExecutionMode',
        'intendedActionDetails' => 'IntendedActionDetails',
        'intendedActions' => 'IntendedActions',
        'matchResult' => 'MatchResult',
        'reasonCode' => 'ReasonCode',
        'responseRuleId' => 'ResponseRuleId',
        'sourceId' => 'SourceId',
        'triggerType' => 'TriggerType',
    ];

    public function validate()
    {
        if (\is_array($this->conditionResults)) {
            Model::validateArray($this->conditionResults);
        }
        if (\is_array($this->intendedActionDetails)) {
            Model::validateArray($this->intendedActionDetails);
        }
        if (\is_array($this->intendedActions)) {
            Model::validateArray($this->intendedActions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conditionCoverage) {
            $res['ConditionCoverage'] = $this->conditionCoverage;
        }

        if (null !== $this->conditionResults) {
            if (\is_array($this->conditionResults)) {
                $res['ConditionResults'] = [];
                $n1 = 0;
                foreach ($this->conditionResults as $item1) {
                    $res['ConditionResults'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->evaluationId) {
            $res['EvaluationId'] = $this->evaluationId;
        }

        if (null !== $this->executionMode) {
            $res['ExecutionMode'] = $this->executionMode;
        }

        if (null !== $this->intendedActionDetails) {
            if (\is_array($this->intendedActionDetails)) {
                $res['IntendedActionDetails'] = [];
                $n1 = 0;
                foreach ($this->intendedActionDetails as $item1) {
                    $res['IntendedActionDetails'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->intendedActions) {
            if (\is_array($this->intendedActions)) {
                $res['IntendedActions'] = [];
                $n1 = 0;
                foreach ($this->intendedActions as $item1) {
                    $res['IntendedActions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->matchResult) {
            $res['MatchResult'] = $this->matchResult;
        }

        if (null !== $this->reasonCode) {
            $res['ReasonCode'] = $this->reasonCode;
        }

        if (null !== $this->responseRuleId) {
            $res['ResponseRuleId'] = $this->responseRuleId;
        }

        if (null !== $this->sourceId) {
            $res['SourceId'] = $this->sourceId;
        }

        if (null !== $this->triggerType) {
            $res['TriggerType'] = $this->triggerType;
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
        if (isset($map['ConditionCoverage'])) {
            $model->conditionCoverage = $map['ConditionCoverage'];
        }

        if (isset($map['ConditionResults'])) {
            if (!empty($map['ConditionResults'])) {
                $model->conditionResults = [];
                $n1 = 0;
                foreach ($map['ConditionResults'] as $item1) {
                    $model->conditionResults[$n1] = conditionResults::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['EvaluationId'])) {
            $model->evaluationId = $map['EvaluationId'];
        }

        if (isset($map['ExecutionMode'])) {
            $model->executionMode = $map['ExecutionMode'];
        }

        if (isset($map['IntendedActionDetails'])) {
            if (!empty($map['IntendedActionDetails'])) {
                $model->intendedActionDetails = [];
                $n1 = 0;
                foreach ($map['IntendedActionDetails'] as $item1) {
                    $model->intendedActionDetails[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IntendedActions'])) {
            if (!empty($map['IntendedActions'])) {
                $model->intendedActions = [];
                $n1 = 0;
                foreach ($map['IntendedActions'] as $item1) {
                    $model->intendedActions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['MatchResult'])) {
            $model->matchResult = $map['MatchResult'];
        }

        if (isset($map['ReasonCode'])) {
            $model->reasonCode = $map['ReasonCode'];
        }

        if (isset($map['ResponseRuleId'])) {
            $model->responseRuleId = $map['ResponseRuleId'];
        }

        if (isset($map['SourceId'])) {
            $model->sourceId = $map['SourceId'];
        }

        if (isset($map['TriggerType'])) {
            $model->triggerType = $map['TriggerType'];
        }

        return $model;
    }
}
