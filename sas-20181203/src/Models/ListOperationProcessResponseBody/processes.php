<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListOperationProcessResponseBody;

use AlibabaCloud\Dara\Model;

class processes extends Model
{
    /**
     * @var int
     */
    public $checkId;

    /**
     * @var string
     */
    public $checkName;

    /**
     * @var int
     */
    public $checkResult;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var int
     */
    public $detailTaskReadyCount;

    /**
     * @var int
     */
    public $detailTaskTotalCount;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var int
     */
    public $finishCount;

    /**
     * @var bool
     */
    public $hasRisk;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $previousStatus;

    /**
     * @var string
     */
    public $reasonCode;

    /**
     * @var string
     */
    public $reasonMessage;

    /**
     * @var string
     */
    public $resultChange;

    /**
     * @var bool
     */
    public $resultChanged;

    /**
     * @var string
     */
    public $riskChange;

    /**
     * @var bool
     */
    public $riskChanged;

    /**
     * @var string
     */
    public $serviceName;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var int
     */
    public $statusCode;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $taskSource;

    /**
     * @var string
     */
    public $taskType;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'checkId' => 'CheckId',
        'checkName' => 'CheckName',
        'checkResult' => 'CheckResult',
        'createTime' => 'CreateTime',
        'detailTaskReadyCount' => 'DetailTaskReadyCount',
        'detailTaskTotalCount' => 'DetailTaskTotalCount',
        'endTime' => 'EndTime',
        'finishCount' => 'FinishCount',
        'hasRisk' => 'HasRisk',
        'instanceId' => 'InstanceId',
        'previousStatus' => 'PreviousStatus',
        'reasonCode' => 'ReasonCode',
        'reasonMessage' => 'ReasonMessage',
        'resultChange' => 'ResultChange',
        'resultChanged' => 'ResultChanged',
        'riskChange' => 'RiskChange',
        'riskChanged' => 'RiskChanged',
        'serviceName' => 'ServiceName',
        'startTime' => 'StartTime',
        'statusCode' => 'StatusCode',
        'taskId' => 'TaskId',
        'taskSource' => 'TaskSource',
        'taskType' => 'TaskType',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkId) {
            $res['CheckId'] = $this->checkId;
        }

        if (null !== $this->checkName) {
            $res['CheckName'] = $this->checkName;
        }

        if (null !== $this->checkResult) {
            $res['CheckResult'] = $this->checkResult;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->detailTaskReadyCount) {
            $res['DetailTaskReadyCount'] = $this->detailTaskReadyCount;
        }

        if (null !== $this->detailTaskTotalCount) {
            $res['DetailTaskTotalCount'] = $this->detailTaskTotalCount;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->finishCount) {
            $res['FinishCount'] = $this->finishCount;
        }

        if (null !== $this->hasRisk) {
            $res['HasRisk'] = $this->hasRisk;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->previousStatus) {
            $res['PreviousStatus'] = $this->previousStatus;
        }

        if (null !== $this->reasonCode) {
            $res['ReasonCode'] = $this->reasonCode;
        }

        if (null !== $this->reasonMessage) {
            $res['ReasonMessage'] = $this->reasonMessage;
        }

        if (null !== $this->resultChange) {
            $res['ResultChange'] = $this->resultChange;
        }

        if (null !== $this->resultChanged) {
            $res['ResultChanged'] = $this->resultChanged;
        }

        if (null !== $this->riskChange) {
            $res['RiskChange'] = $this->riskChange;
        }

        if (null !== $this->riskChanged) {
            $res['RiskChanged'] = $this->riskChanged;
        }

        if (null !== $this->serviceName) {
            $res['ServiceName'] = $this->serviceName;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->statusCode) {
            $res['StatusCode'] = $this->statusCode;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->taskSource) {
            $res['TaskSource'] = $this->taskSource;
        }

        if (null !== $this->taskType) {
            $res['TaskType'] = $this->taskType;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['CheckId'])) {
            $model->checkId = $map['CheckId'];
        }

        if (isset($map['CheckName'])) {
            $model->checkName = $map['CheckName'];
        }

        if (isset($map['CheckResult'])) {
            $model->checkResult = $map['CheckResult'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['DetailTaskReadyCount'])) {
            $model->detailTaskReadyCount = $map['DetailTaskReadyCount'];
        }

        if (isset($map['DetailTaskTotalCount'])) {
            $model->detailTaskTotalCount = $map['DetailTaskTotalCount'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['FinishCount'])) {
            $model->finishCount = $map['FinishCount'];
        }

        if (isset($map['HasRisk'])) {
            $model->hasRisk = $map['HasRisk'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['PreviousStatus'])) {
            $model->previousStatus = $map['PreviousStatus'];
        }

        if (isset($map['ReasonCode'])) {
            $model->reasonCode = $map['ReasonCode'];
        }

        if (isset($map['ReasonMessage'])) {
            $model->reasonMessage = $map['ReasonMessage'];
        }

        if (isset($map['ResultChange'])) {
            $model->resultChange = $map['ResultChange'];
        }

        if (isset($map['ResultChanged'])) {
            $model->resultChanged = $map['ResultChanged'];
        }

        if (isset($map['RiskChange'])) {
            $model->riskChange = $map['RiskChange'];
        }

        if (isset($map['RiskChanged'])) {
            $model->riskChanged = $map['RiskChanged'];
        }

        if (isset($map['ServiceName'])) {
            $model->serviceName = $map['ServiceName'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['StatusCode'])) {
            $model->statusCode = $map['StatusCode'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TaskSource'])) {
            $model->taskSource = $map['TaskSource'];
        }

        if (isset($map['TaskType'])) {
            $model->taskType = $map['TaskType'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
