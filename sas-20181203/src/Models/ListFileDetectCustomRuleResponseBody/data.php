<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListFileDetectCustomRuleResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListFileDetectCustomRuleResponseBody\data\ruleContent;

class data extends Model
{
    /**
     * @var string
     */
    public $assetSelectionFlag;

    /**
     * @var string[]
     */
    public $bucketList;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $eventName;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var string
     */
    public $riskLevel;

    /**
     * @var ruleContent[]
     */
    public $ruleContent;

    /**
     * @var string
     */
    public $source;

    /**
     * @var int
     */
    public $status;
    protected $_name = [
        'assetSelectionFlag' => 'AssetSelectionFlag',
        'bucketList' => 'BucketList',
        'description' => 'Description',
        'eventName' => 'EventName',
        'gmtModified' => 'GmtModified',
        'id' => 'Id',
        'remark' => 'Remark',
        'riskLevel' => 'RiskLevel',
        'ruleContent' => 'RuleContent',
        'source' => 'Source',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (\is_array($this->bucketList)) {
            Model::validateArray($this->bucketList);
        }
        if (\is_array($this->ruleContent)) {
            Model::validateArray($this->ruleContent);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetSelectionFlag) {
            $res['AssetSelectionFlag'] = $this->assetSelectionFlag;
        }

        if (null !== $this->bucketList) {
            if (\is_array($this->bucketList)) {
                $res['BucketList'] = [];
                $n1 = 0;
                foreach ($this->bucketList as $item1) {
                    $res['BucketList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->eventName) {
            $res['EventName'] = $this->eventName;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->remark) {
            $res['Remark'] = $this->remark;
        }

        if (null !== $this->riskLevel) {
            $res['RiskLevel'] = $this->riskLevel;
        }

        if (null !== $this->ruleContent) {
            if (\is_array($this->ruleContent)) {
                $res['RuleContent'] = [];
                $n1 = 0;
                foreach ($this->ruleContent as $item1) {
                    $res['RuleContent'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['AssetSelectionFlag'])) {
            $model->assetSelectionFlag = $map['AssetSelectionFlag'];
        }

        if (isset($map['BucketList'])) {
            if (!empty($map['BucketList'])) {
                $model->bucketList = [];
                $n1 = 0;
                foreach ($map['BucketList'] as $item1) {
                    $model->bucketList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EventName'])) {
            $model->eventName = $map['EventName'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Remark'])) {
            $model->remark = $map['Remark'];
        }

        if (isset($map['RiskLevel'])) {
            $model->riskLevel = $map['RiskLevel'];
        }

        if (isset($map['RuleContent'])) {
            if (!empty($map['RuleContent'])) {
                $model->ruleContent = [];
                $n1 = 0;
                foreach ($map['RuleContent'] as $item1) {
                    $model->ruleContent[$n1] = ruleContent::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
