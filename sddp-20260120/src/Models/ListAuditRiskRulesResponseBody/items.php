<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models\ListAuditRiskRulesResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var int
     */
    public $alarmCount;

    /**
     * @var string
     */
    public $alarmSource;

    /**
     * @var string
     */
    public $alertFrequency;

    /**
     * @var int
     */
    public $clientIpCount;

    /**
     * @var int
     */
    public $firstAlarmTime;

    /**
     * @var int
     */
    public $handleMarkTime;

    /**
     * @var string
     */
    public $handleStatus;

    /**
     * @var int
     */
    public $instanceCount;

    /**
     * @var int
     */
    public $lastAlarmTime;

    /**
     * @var string
     */
    public $modelId;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var int
     */
    public $riskHandleId;

    /**
     * @var int
     */
    public $riskId;

    /**
     * @var int
     */
    public $ruleCategoryId;

    /**
     * @var string
     */
    public $ruleCategoryName;

    /**
     * @var int
     */
    public $ruleId;

    /**
     * @var string
     */
    public $ruleName;

    /**
     * @var bool
     */
    public $supportAi;

    /**
     * @var int
     */
    public $totalAlarmCount;

    /**
     * @var int
     */
    public $totalClientIpCount;

    /**
     * @var int
     */
    public $totalInstanceCount;

    /**
     * @var int
     */
    public $totalUserNameCount;

    /**
     * @var int
     */
    public $userNameCount;

    /**
     * @var int
     */
    public $warnLevel;

    /**
     * @var string
     */
    public $warnLevelName;
    protected $_name = [
        'alarmCount' => 'AlarmCount',
        'alarmSource' => 'AlarmSource',
        'alertFrequency' => 'AlertFrequency',
        'clientIpCount' => 'ClientIpCount',
        'firstAlarmTime' => 'FirstAlarmTime',
        'handleMarkTime' => 'HandleMarkTime',
        'handleStatus' => 'HandleStatus',
        'instanceCount' => 'InstanceCount',
        'lastAlarmTime' => 'LastAlarmTime',
        'modelId' => 'ModelId',
        'modelName' => 'ModelName',
        'productCode' => 'ProductCode',
        'riskHandleId' => 'RiskHandleId',
        'riskId' => 'RiskId',
        'ruleCategoryId' => 'RuleCategoryId',
        'ruleCategoryName' => 'RuleCategoryName',
        'ruleId' => 'RuleId',
        'ruleName' => 'RuleName',
        'supportAi' => 'SupportAi',
        'totalAlarmCount' => 'TotalAlarmCount',
        'totalClientIpCount' => 'TotalClientIpCount',
        'totalInstanceCount' => 'TotalInstanceCount',
        'totalUserNameCount' => 'TotalUserNameCount',
        'userNameCount' => 'UserNameCount',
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
        if (null !== $this->alarmCount) {
            $res['AlarmCount'] = $this->alarmCount;
        }

        if (null !== $this->alarmSource) {
            $res['AlarmSource'] = $this->alarmSource;
        }

        if (null !== $this->alertFrequency) {
            $res['AlertFrequency'] = $this->alertFrequency;
        }

        if (null !== $this->clientIpCount) {
            $res['ClientIpCount'] = $this->clientIpCount;
        }

        if (null !== $this->firstAlarmTime) {
            $res['FirstAlarmTime'] = $this->firstAlarmTime;
        }

        if (null !== $this->handleMarkTime) {
            $res['HandleMarkTime'] = $this->handleMarkTime;
        }

        if (null !== $this->handleStatus) {
            $res['HandleStatus'] = $this->handleStatus;
        }

        if (null !== $this->instanceCount) {
            $res['InstanceCount'] = $this->instanceCount;
        }

        if (null !== $this->lastAlarmTime) {
            $res['LastAlarmTime'] = $this->lastAlarmTime;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->riskHandleId) {
            $res['RiskHandleId'] = $this->riskHandleId;
        }

        if (null !== $this->riskId) {
            $res['RiskId'] = $this->riskId;
        }

        if (null !== $this->ruleCategoryId) {
            $res['RuleCategoryId'] = $this->ruleCategoryId;
        }

        if (null !== $this->ruleCategoryName) {
            $res['RuleCategoryName'] = $this->ruleCategoryName;
        }

        if (null !== $this->ruleId) {
            $res['RuleId'] = $this->ruleId;
        }

        if (null !== $this->ruleName) {
            $res['RuleName'] = $this->ruleName;
        }

        if (null !== $this->supportAi) {
            $res['SupportAi'] = $this->supportAi;
        }

        if (null !== $this->totalAlarmCount) {
            $res['TotalAlarmCount'] = $this->totalAlarmCount;
        }

        if (null !== $this->totalClientIpCount) {
            $res['TotalClientIpCount'] = $this->totalClientIpCount;
        }

        if (null !== $this->totalInstanceCount) {
            $res['TotalInstanceCount'] = $this->totalInstanceCount;
        }

        if (null !== $this->totalUserNameCount) {
            $res['TotalUserNameCount'] = $this->totalUserNameCount;
        }

        if (null !== $this->userNameCount) {
            $res['UserNameCount'] = $this->userNameCount;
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
        if (isset($map['AlarmCount'])) {
            $model->alarmCount = $map['AlarmCount'];
        }

        if (isset($map['AlarmSource'])) {
            $model->alarmSource = $map['AlarmSource'];
        }

        if (isset($map['AlertFrequency'])) {
            $model->alertFrequency = $map['AlertFrequency'];
        }

        if (isset($map['ClientIpCount'])) {
            $model->clientIpCount = $map['ClientIpCount'];
        }

        if (isset($map['FirstAlarmTime'])) {
            $model->firstAlarmTime = $map['FirstAlarmTime'];
        }

        if (isset($map['HandleMarkTime'])) {
            $model->handleMarkTime = $map['HandleMarkTime'];
        }

        if (isset($map['HandleStatus'])) {
            $model->handleStatus = $map['HandleStatus'];
        }

        if (isset($map['InstanceCount'])) {
            $model->instanceCount = $map['InstanceCount'];
        }

        if (isset($map['LastAlarmTime'])) {
            $model->lastAlarmTime = $map['LastAlarmTime'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['RiskHandleId'])) {
            $model->riskHandleId = $map['RiskHandleId'];
        }

        if (isset($map['RiskId'])) {
            $model->riskId = $map['RiskId'];
        }

        if (isset($map['RuleCategoryId'])) {
            $model->ruleCategoryId = $map['RuleCategoryId'];
        }

        if (isset($map['RuleCategoryName'])) {
            $model->ruleCategoryName = $map['RuleCategoryName'];
        }

        if (isset($map['RuleId'])) {
            $model->ruleId = $map['RuleId'];
        }

        if (isset($map['RuleName'])) {
            $model->ruleName = $map['RuleName'];
        }

        if (isset($map['SupportAi'])) {
            $model->supportAi = $map['SupportAi'];
        }

        if (isset($map['TotalAlarmCount'])) {
            $model->totalAlarmCount = $map['TotalAlarmCount'];
        }

        if (isset($map['TotalClientIpCount'])) {
            $model->totalClientIpCount = $map['TotalClientIpCount'];
        }

        if (isset($map['TotalInstanceCount'])) {
            $model->totalInstanceCount = $map['TotalInstanceCount'];
        }

        if (isset($map['TotalUserNameCount'])) {
            $model->totalUserNameCount = $map['TotalUserNameCount'];
        }

        if (isset($map['UserNameCount'])) {
            $model->userNameCount = $map['UserNameCount'];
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
