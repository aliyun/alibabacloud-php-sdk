<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class DescribeVulAiAssessmentResultsRequest extends Model
{
    /**
     * @var string[]
     */
    public $ruleNameList;

    /**
     * @var string[]
     */
    public $typeList;
    protected $_name = [
        'ruleNameList' => 'RuleNameList',
        'typeList' => 'TypeList',
    ];

    public function validate()
    {
        if (\is_array($this->ruleNameList)) {
            Model::validateArray($this->ruleNameList);
        }
        if (\is_array($this->typeList)) {
            Model::validateArray($this->typeList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ruleNameList) {
            if (\is_array($this->ruleNameList)) {
                $res['RuleNameList'] = [];
                $n1 = 0;
                foreach ($this->ruleNameList as $item1) {
                    $res['RuleNameList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->typeList) {
            if (\is_array($this->typeList)) {
                $res['TypeList'] = [];
                $n1 = 0;
                foreach ($this->typeList as $item1) {
                    $res['TypeList'][$n1] = $item1;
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
        if (isset($map['RuleNameList'])) {
            if (!empty($map['RuleNameList'])) {
                $model->ruleNameList = [];
                $n1 = 0;
                foreach ($map['RuleNameList'] as $item1) {
                    $model->ruleNameList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TypeList'])) {
            if (!empty($map['TypeList'])) {
                $model->typeList = [];
                $n1 = 0;
                foreach ($map['TypeList'] as $item1) {
                    $model->typeList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
