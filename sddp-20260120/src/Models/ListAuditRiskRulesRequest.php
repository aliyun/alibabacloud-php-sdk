<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models;

use AlibabaCloud\Dara\Model;

class ListAuditRiskRulesRequest extends Model
{
    /**
     * @var string
     */
    public $alarmSource;

    /**
     * @var int
     */
    public $currentPage;

    /**
     * @var int
     */
    public $handleEndTime;

    /**
     * @var int
     */
    public $handleStartTime;

    /**
     * @var string
     */
    public $handleStatus;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var int
     */
    public $ruleCategoryId;

    /**
     * @var string
     */
    public $ruleCategoryIds;

    /**
     * @var int
     */
    public $ruleId;

    /**
     * @var string
     */
    public $ruleName;

    /**
     * @var int
     */
    public $warnLevel;

    /**
     * @var string
     */
    public $warnLevelName;
    protected $_name = [
        'alarmSource' => 'AlarmSource',
        'currentPage' => 'CurrentPage',
        'handleEndTime' => 'HandleEndTime',
        'handleStartTime' => 'HandleStartTime',
        'handleStatus' => 'HandleStatus',
        'instanceId' => 'InstanceId',
        'pageSize' => 'PageSize',
        'productCode' => 'ProductCode',
        'ruleCategoryId' => 'RuleCategoryId',
        'ruleCategoryIds' => 'RuleCategoryIds',
        'ruleId' => 'RuleId',
        'ruleName' => 'RuleName',
        'warnLevel' => 'WarnLevel',
        'warnLevelName' => 'WarnLevelName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alarmSource) {
            $res['AlarmSource'] = $this->alarmSource;
        }

        if (null !== $this->currentPage) {
            $res['CurrentPage'] = $this->currentPage;
        }

        if (null !== $this->handleEndTime) {
            $res['HandleEndTime'] = $this->handleEndTime;
        }

        if (null !== $this->handleStartTime) {
            $res['HandleStartTime'] = $this->handleStartTime;
        }

        if (null !== $this->handleStatus) {
            $res['HandleStatus'] = $this->handleStatus;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->ruleCategoryId) {
            $res['RuleCategoryId'] = $this->ruleCategoryId;
        }

        if (null !== $this->ruleCategoryIds) {
            $res['RuleCategoryIds'] = $this->ruleCategoryIds;
        }

        if (null !== $this->ruleId) {
            $res['RuleId'] = $this->ruleId;
        }

        if (null !== $this->ruleName) {
            $res['RuleName'] = $this->ruleName;
        }

        if (null !== $this->warnLevel) {
            $res['WarnLevel'] = $this->warnLevel;
        }

        if (null !== $this->warnLevelName) {
            $res['WarnLevelName'] = $this->warnLevelName;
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
        if (isset($map['AlarmSource'])) {
            $model->alarmSource = $map['AlarmSource'];
        }

        if (isset($map['CurrentPage'])) {
            $model->currentPage = $map['CurrentPage'];
        }

        if (isset($map['HandleEndTime'])) {
            $model->handleEndTime = $map['HandleEndTime'];
        }

        if (isset($map['HandleStartTime'])) {
            $model->handleStartTime = $map['HandleStartTime'];
        }

        if (isset($map['HandleStatus'])) {
            $model->handleStatus = $map['HandleStatus'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['RuleCategoryId'])) {
            $model->ruleCategoryId = $map['RuleCategoryId'];
        }

        if (isset($map['RuleCategoryIds'])) {
            $model->ruleCategoryIds = $map['RuleCategoryIds'];
        }

        if (isset($map['RuleId'])) {
            $model->ruleId = $map['RuleId'];
        }

        if (isset($map['RuleName'])) {
            $model->ruleName = $map['RuleName'];
        }

        if (isset($map['WarnLevel'])) {
            $model->warnLevel = $map['WarnLevel'];
        }

        if (isset($map['WarnLevelName'])) {
            $model->warnLevelName = $map['WarnLevelName'];
        }

        return $model;
    }
}
