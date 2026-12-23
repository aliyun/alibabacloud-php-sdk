<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class GetSessionScanExecutionResponseBody extends Model
{
    /**
     * @var string
     */
    public $analysisType;

    /**
     * @var string
     */
    public $blockedReason;

    /**
     * @var bool
     */
    public $canContinue;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $countUnit;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var int
     */
    public $definitionVersion;

    /**
     * @var string
     */
    public $dispatchStatus;

    /**
     * @var string
     */
    public $endedAt;

    /**
     * @var string
     */
    public $executionMode;

    /**
     * @var string
     */
    public $failureReason;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $progressPhase;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $resultType;

    /**
     * @var string
     */
    public $scanNotice;

    /**
     * @var int
     */
    public $scannedCount;

    /**
     * @var string
     */
    public $scenario;

    /**
     * @var string
     */
    public $startedAt;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskKey;

    /**
     * @var int
     */
    public $totalCount;

    /**
     * @var string
     */
    public $triggerType;

    /**
     * @var string
     */
    public $windowEnd;

    /**
     * @var string
     */
    public $windowStart;
    protected $_name = [
        'analysisType' => 'analysisType',
        'blockedReason' => 'blockedReason',
        'canContinue' => 'canContinue',
        'code' => 'code',
        'countUnit' => 'countUnit',
        'createdAt' => 'createdAt',
        'definitionId' => 'definitionId',
        'definitionVersion' => 'definitionVersion',
        'dispatchStatus' => 'dispatchStatus',
        'endedAt' => 'endedAt',
        'executionMode' => 'executionMode',
        'failureReason' => 'failureReason',
        'message' => 'message',
        'name' => 'name',
        'progressPhase' => 'progressPhase',
        'requestId' => 'requestId',
        'resultType' => 'resultType',
        'scanNotice' => 'scanNotice',
        'scannedCount' => 'scannedCount',
        'scenario' => 'scenario',
        'startedAt' => 'startedAt',
        'status' => 'status',
        'taskKey' => 'taskKey',
        'totalCount' => 'totalCount',
        'triggerType' => 'triggerType',
        'windowEnd' => 'windowEnd',
        'windowStart' => 'windowStart',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisType) {
            $res['analysisType'] = $this->analysisType;
        }

        if (null !== $this->blockedReason) {
            $res['blockedReason'] = $this->blockedReason;
        }

        if (null !== $this->canContinue) {
            $res['canContinue'] = $this->canContinue;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->countUnit) {
            $res['countUnit'] = $this->countUnit;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->definitionVersion) {
            $res['definitionVersion'] = $this->definitionVersion;
        }

        if (null !== $this->dispatchStatus) {
            $res['dispatchStatus'] = $this->dispatchStatus;
        }

        if (null !== $this->endedAt) {
            $res['endedAt'] = $this->endedAt;
        }

        if (null !== $this->executionMode) {
            $res['executionMode'] = $this->executionMode;
        }

        if (null !== $this->failureReason) {
            $res['failureReason'] = $this->failureReason;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->progressPhase) {
            $res['progressPhase'] = $this->progressPhase;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->resultType) {
            $res['resultType'] = $this->resultType;
        }

        if (null !== $this->scanNotice) {
            $res['scanNotice'] = $this->scanNotice;
        }

        if (null !== $this->scannedCount) {
            $res['scannedCount'] = $this->scannedCount;
        }

        if (null !== $this->scenario) {
            $res['scenario'] = $this->scenario;
        }

        if (null !== $this->startedAt) {
            $res['startedAt'] = $this->startedAt;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->taskKey) {
            $res['taskKey'] = $this->taskKey;
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
        }

        if (null !== $this->triggerType) {
            $res['triggerType'] = $this->triggerType;
        }

        if (null !== $this->windowEnd) {
            $res['windowEnd'] = $this->windowEnd;
        }

        if (null !== $this->windowStart) {
            $res['windowStart'] = $this->windowStart;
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
        if (isset($map['analysisType'])) {
            $model->analysisType = $map['analysisType'];
        }

        if (isset($map['blockedReason'])) {
            $model->blockedReason = $map['blockedReason'];
        }

        if (isset($map['canContinue'])) {
            $model->canContinue = $map['canContinue'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['countUnit'])) {
            $model->countUnit = $map['countUnit'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['definitionVersion'])) {
            $model->definitionVersion = $map['definitionVersion'];
        }

        if (isset($map['dispatchStatus'])) {
            $model->dispatchStatus = $map['dispatchStatus'];
        }

        if (isset($map['endedAt'])) {
            $model->endedAt = $map['endedAt'];
        }

        if (isset($map['executionMode'])) {
            $model->executionMode = $map['executionMode'];
        }

        if (isset($map['failureReason'])) {
            $model->failureReason = $map['failureReason'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['progressPhase'])) {
            $model->progressPhase = $map['progressPhase'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['resultType'])) {
            $model->resultType = $map['resultType'];
        }

        if (isset($map['scanNotice'])) {
            $model->scanNotice = $map['scanNotice'];
        }

        if (isset($map['scannedCount'])) {
            $model->scannedCount = $map['scannedCount'];
        }

        if (isset($map['scenario'])) {
            $model->scenario = $map['scenario'];
        }

        if (isset($map['startedAt'])) {
            $model->startedAt = $map['startedAt'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        if (isset($map['triggerType'])) {
            $model->triggerType = $map['triggerType'];
        }

        if (isset($map['windowEnd'])) {
            $model->windowEnd = $map['windowEnd'];
        }

        if (isset($map['windowStart'])) {
            $model->windowStart = $map['windowStart'];
        }

        return $model;
    }
}
