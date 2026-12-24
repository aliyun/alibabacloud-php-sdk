<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetObjectResponseBody\ossObjectDetail;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetObjectResponseBody\ossObjectDetail\ruleList\modelTags;

class ruleList extends Model
{
    /**
     * @var string
     */
    public $categoryName;

    /**
     * @var int
     */
    public $count;

    /**
     * @var modelTags[]
     */
    public $modelTags;

    /**
     * @var int
     */
    public $riskLevelId;

    /**
     * @var string
     */
    public $ruleName;

    /**
     * @var string[]
     */
    public $sampleList;

    /**
     * @var string
     */
    public $sampleListString;
    protected $_name = [
        'categoryName' => 'CategoryName',
        'count' => 'Count',
        'modelTags' => 'ModelTags',
        'riskLevelId' => 'RiskLevelId',
        'ruleName' => 'RuleName',
        'sampleList' => 'SampleList',
        'sampleListString' => 'SampleListString',
    ];

    public function validate()
    {
        if (\is_array($this->modelTags)) {
            Model::validateArray($this->modelTags);
        }
        if (\is_array($this->sampleList)) {
            Model::validateArray($this->sampleList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->categoryName) {
            $res['CategoryName'] = $this->categoryName;
        }

        if (null !== $this->count) {
            $res['Count'] = $this->count;
        }

        if (null !== $this->modelTags) {
            if (\is_array($this->modelTags)) {
                $res['ModelTags'] = [];
                $n1 = 0;
                foreach ($this->modelTags as $item1) {
                    $res['ModelTags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->riskLevelId) {
            $res['RiskLevelId'] = $this->riskLevelId;
        }

        if (null !== $this->ruleName) {
            $res['RuleName'] = $this->ruleName;
        }

        if (null !== $this->sampleList) {
            if (\is_array($this->sampleList)) {
                $res['SampleList'] = [];
                $n1 = 0;
                foreach ($this->sampleList as $item1) {
                    $res['SampleList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sampleListString) {
            $res['SampleListString'] = $this->sampleListString;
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
        if (isset($map['CategoryName'])) {
            $model->categoryName = $map['CategoryName'];
        }

        if (isset($map['Count'])) {
            $model->count = $map['Count'];
        }

        if (isset($map['ModelTags'])) {
            if (!empty($map['ModelTags'])) {
                $model->modelTags = [];
                $n1 = 0;
                foreach ($map['ModelTags'] as $item1) {
                    $model->modelTags[$n1] = modelTags::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RiskLevelId'])) {
            $model->riskLevelId = $map['RiskLevelId'];
        }

        if (isset($map['RuleName'])) {
            $model->ruleName = $map['RuleName'];
        }

        if (isset($map['SampleList'])) {
            if (!empty($map['SampleList'])) {
                $model->sampleList = [];
                $n1 = 0;
                foreach ($map['SampleList'] as $item1) {
                    $model->sampleList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SampleListString'])) {
            $model->sampleListString = $map['SampleListString'];
        }

        return $model;
    }
}
