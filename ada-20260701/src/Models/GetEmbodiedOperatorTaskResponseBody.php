<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskResponseBody\input;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskResponseBody\parameters;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskResponseBody\progress;

class GetEmbodiedOperatorTaskResponseBody extends Model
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
    public $errorMessage;

    /**
     * @var input
     */
    public $input;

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
    public $outputUri;

    /**
     * @var parameters
     */
    public $parameters;

    /**
     * @var progress
     */
    public $progress;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $resolvedVersion;

    /**
     * @var string
     */
    public $resultErrorCode;

    /**
     * @var string
     */
    public $resultStatus;

    /**
     * @var string
     */
    public $state;

    /**
     * @var bool
     */
    public $success;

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
        'errorMessage' => 'ErrorMessage',
        'input' => 'Input',
        'name' => 'Name',
        'operatorId' => 'OperatorId',
        'outputUri' => 'OutputUri',
        'parameters' => 'Parameters',
        'progress' => 'Progress',
        'requestId' => 'RequestId',
        'resolvedVersion' => 'ResolvedVersion',
        'resultErrorCode' => 'ResultErrorCode',
        'resultStatus' => 'ResultStatus',
        'state' => 'State',
        'success' => 'Success',
        'taskId' => 'TaskId',
        'updatedAt' => 'UpdatedAt',
    ];

    public function validate()
    {
        if (null !== $this->input) {
            $this->input->validate();
        }
        if (null !== $this->parameters) {
            $this->parameters->validate();
        }
        if (null !== $this->progress) {
            $this->progress->validate();
        }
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

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->input) {
            $res['Input'] = null !== $this->input ? $this->input->toArray($noStream) : $this->input;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->operatorId) {
            $res['OperatorId'] = $this->operatorId;
        }

        if (null !== $this->outputUri) {
            $res['OutputUri'] = $this->outputUri;
        }

        if (null !== $this->parameters) {
            $res['Parameters'] = null !== $this->parameters ? $this->parameters->toArray($noStream) : $this->parameters;
        }

        if (null !== $this->progress) {
            $res['Progress'] = null !== $this->progress ? $this->progress->toArray($noStream) : $this->progress;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->resolvedVersion) {
            $res['ResolvedVersion'] = $this->resolvedVersion;
        }

        if (null !== $this->resultErrorCode) {
            $res['ResultErrorCode'] = $this->resultErrorCode;
        }

        if (null !== $this->resultStatus) {
            $res['ResultStatus'] = $this->resultStatus;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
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

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['Input'])) {
            $model->input = input::fromMap($map['Input']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OperatorId'])) {
            $model->operatorId = $map['OperatorId'];
        }

        if (isset($map['OutputUri'])) {
            $model->outputUri = $map['OutputUri'];
        }

        if (isset($map['Parameters'])) {
            $model->parameters = parameters::fromMap($map['Parameters']);
        }

        if (isset($map['Progress'])) {
            $model->progress = progress::fromMap($map['Progress']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ResolvedVersion'])) {
            $model->resolvedVersion = $map['ResolvedVersion'];
        }

        if (isset($map['ResultErrorCode'])) {
            $model->resultErrorCode = $map['ResultErrorCode'];
        }

        if (isset($map['ResultStatus'])) {
            $model->resultStatus = $map['ResultStatus'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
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
