<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoSuperResolutionJobResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Aiad\V20261022\Models\ListVideoSuperResolutionJobResponseBody\jobs\result;

class jobs extends Model
{
    /**
     * @var string
     */
    public $algoType;

    /**
     * @var string
     */
    public $currentStep;

    /**
     * @var string
     */
    public $displayErrorMessage;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $gmtCreateTime;

    /**
     * @var string
     */
    public $gmtModifiedTime;

    /**
     * @var string
     */
    public $jobId;

    /**
     * @var string
     */
    public $mediaId;

    /**
     * @var result
     */
    public $result;

    /**
     * @var bool
     */
    public $retryable;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $strength;

    /**
     * @var int
     */
    public $targetResolution;

    /**
     * @var string
     */
    public $userData;
    protected $_name = [
        'algoType' => 'AlgoType',
        'currentStep' => 'CurrentStep',
        'displayErrorMessage' => 'DisplayErrorMessage',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'gmtCreateTime' => 'GmtCreateTime',
        'gmtModifiedTime' => 'GmtModifiedTime',
        'jobId' => 'JobId',
        'mediaId' => 'MediaId',
        'result' => 'Result',
        'retryable' => 'Retryable',
        'status' => 'Status',
        'strength' => 'Strength',
        'targetResolution' => 'TargetResolution',
        'userData' => 'UserData',
    ];

    public function validate()
    {
        if (null !== $this->result) {
            $this->result->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->algoType) {
            $res['AlgoType'] = $this->algoType;
        }

        if (null !== $this->currentStep) {
            $res['CurrentStep'] = $this->currentStep;
        }

        if (null !== $this->displayErrorMessage) {
            $res['DisplayErrorMessage'] = $this->displayErrorMessage;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->gmtCreateTime) {
            $res['GmtCreateTime'] = $this->gmtCreateTime;
        }

        if (null !== $this->gmtModifiedTime) {
            $res['GmtModifiedTime'] = $this->gmtModifiedTime;
        }

        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->mediaId) {
            $res['MediaId'] = $this->mediaId;
        }

        if (null !== $this->result) {
            $res['Result'] = null !== $this->result ? $this->result->toArray($noStream) : $this->result;
        }

        if (null !== $this->retryable) {
            $res['Retryable'] = $this->retryable;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->strength) {
            $res['Strength'] = $this->strength;
        }

        if (null !== $this->targetResolution) {
            $res['TargetResolution'] = $this->targetResolution;
        }

        if (null !== $this->userData) {
            $res['UserData'] = $this->userData;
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
        if (isset($map['AlgoType'])) {
            $model->algoType = $map['AlgoType'];
        }

        if (isset($map['CurrentStep'])) {
            $model->currentStep = $map['CurrentStep'];
        }

        if (isset($map['DisplayErrorMessage'])) {
            $model->displayErrorMessage = $map['DisplayErrorMessage'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['GmtCreateTime'])) {
            $model->gmtCreateTime = $map['GmtCreateTime'];
        }

        if (isset($map['GmtModifiedTime'])) {
            $model->gmtModifiedTime = $map['GmtModifiedTime'];
        }

        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['MediaId'])) {
            $model->mediaId = $map['MediaId'];
        }

        if (isset($map['Result'])) {
            $model->result = result::fromMap($map['Result']);
        }

        if (isset($map['Retryable'])) {
            $model->retryable = $map['Retryable'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Strength'])) {
            $model->strength = $map['Strength'];
        }

        if (isset($map['TargetResolution'])) {
            $model->targetResolution = $map['TargetResolution'];
        }

        if (isset($map['UserData'])) {
            $model->userData = $map['UserData'];
        }

        return $model;
    }
}
