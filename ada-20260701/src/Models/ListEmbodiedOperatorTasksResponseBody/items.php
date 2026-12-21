<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListEmbodiedOperatorTasksResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var bool
     */
    public $cancelRequested;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $operatorId;

    /**
     * @var string
     */
    public $resolvedVersion;

    /**
     * @var string
     */
    public $resultStatus;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var int
     */
    public $updatedAt;
    protected $_name = [
        'cancelRequested' => 'CancelRequested',
        'createdAt' => 'CreatedAt',
        'errorCode' => 'ErrorCode',
        'name' => 'Name',
        'operatorId' => 'OperatorId',
        'resolvedVersion' => 'ResolvedVersion',
        'resultStatus' => 'ResultStatus',
        'state' => 'State',
        'taskId' => 'TaskId',
        'updatedAt' => 'UpdatedAt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cancelRequested) {
            $res['CancelRequested'] = $this->cancelRequested;
        }

        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->operatorId) {
            $res['OperatorId'] = $this->operatorId;
        }

        if (null !== $this->resolvedVersion) {
            $res['ResolvedVersion'] = $this->resolvedVersion;
        }

        if (null !== $this->resultStatus) {
            $res['ResultStatus'] = $this->resultStatus;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->updatedAt) {
            $res['UpdatedAt'] = $this->updatedAt;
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
        if (isset($map['CancelRequested'])) {
            $model->cancelRequested = $map['CancelRequested'];
        }

        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OperatorId'])) {
            $model->operatorId = $map['OperatorId'];
        }

        if (isset($map['ResolvedVersion'])) {
            $model->resolvedVersion = $map['ResolvedVersion'];
        }

        if (isset($map['ResultStatus'])) {
            $model->resultStatus = $map['ResultStatus'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['UpdatedAt'])) {
            $model->updatedAt = $map['UpdatedAt'];
        }

        return $model;
    }
}
