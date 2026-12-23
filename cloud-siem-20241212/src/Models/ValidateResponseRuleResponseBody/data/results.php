<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\ValidateResponseRuleResponseBody\data\results\conditionResults;

class results extends Model
{
    /**
     * @var conditionResults[]
     */
    public $conditionResults;

    /**
     * @var string
     */
    public $eligibility;

    /**
     * @var string[]
     */
    public $intendedActions;

    /**
     * @var string
     */
    public $reasonCode;

    /**
     * @var string
     */
    public $result;

    /**
     * @var int
     */
    public $sampleIndex;

    /**
     * @var int
     */
    public $sourceIndex;
    protected $_name = [
        'conditionResults' => 'ConditionResults',
        'eligibility' => 'Eligibility',
        'intendedActions' => 'IntendedActions',
        'reasonCode' => 'ReasonCode',
        'result' => 'Result',
        'sampleIndex' => 'SampleIndex',
        'sourceIndex' => 'SourceIndex',
    ];

    public function validate()
    {
        if (\is_array($this->conditionResults)) {
            Model::validateArray($this->conditionResults);
        }
        if (\is_array($this->intendedActions)) {
            Model::validateArray($this->intendedActions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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

        if (null !== $this->eligibility) {
            $res['Eligibility'] = $this->eligibility;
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

        if (null !== $this->reasonCode) {
            $res['ReasonCode'] = $this->reasonCode;
        }

        if (null !== $this->result) {
            $res['Result'] = $this->result;
        }

        if (null !== $this->sampleIndex) {
            $res['SampleIndex'] = $this->sampleIndex;
        }

        if (null !== $this->sourceIndex) {
            $res['SourceIndex'] = $this->sourceIndex;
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

        if (isset($map['Eligibility'])) {
            $model->eligibility = $map['Eligibility'];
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

        if (isset($map['ReasonCode'])) {
            $model->reasonCode = $map['ReasonCode'];
        }

        if (isset($map['Result'])) {
            $model->result = $map['Result'];
        }

        if (isset($map['SampleIndex'])) {
            $model->sampleIndex = $map['SampleIndex'];
        }

        if (isset($map['SourceIndex'])) {
            $model->sourceIndex = $map['SourceIndex'];
        }

        return $model;
    }
}
