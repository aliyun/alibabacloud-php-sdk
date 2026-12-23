<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;

class ValidateResponseRuleRequest extends Model
{
    /**
     * @var string
     */
    public $inputMode;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $responseActionConfig;

    /**
     * @var string
     */
    public $responseActionType;

    /**
     * @var string
     */
    public $responseExecutionCondition;

    /**
     * @var string
     */
    public $responseExecutionMode;

    /**
     * @var int
     */
    public $responseRuleId;

    /**
     * @var string
     */
    public $responseTriggerType;

    /**
     * @var bool
     */
    public $returnSamples;

    /**
     * @var int
     */
    public $roleFor;

    /**
     * @var int
     */
    public $roleType;

    /**
     * @var string
     */
    public $samplesJson;

    /**
     * @var string
     */
    public $sourceIdsJson;

    /**
     * @var string
     */
    public $sourceType;
    protected $_name = [
        'inputMode' => 'InputMode',
        'lang' => 'Lang',
        'regionId' => 'RegionId',
        'responseActionConfig' => 'ResponseActionConfig',
        'responseActionType' => 'ResponseActionType',
        'responseExecutionCondition' => 'ResponseExecutionCondition',
        'responseExecutionMode' => 'ResponseExecutionMode',
        'responseRuleId' => 'ResponseRuleId',
        'responseTriggerType' => 'ResponseTriggerType',
        'returnSamples' => 'ReturnSamples',
        'roleFor' => 'RoleFor',
        'roleType' => 'RoleType',
        'samplesJson' => 'SamplesJson',
        'sourceIdsJson' => 'SourceIdsJson',
        'sourceType' => 'SourceType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->inputMode) {
            $res['InputMode'] = $this->inputMode;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->responseActionConfig) {
            $res['ResponseActionConfig'] = $this->responseActionConfig;
        }

        if (null !== $this->responseActionType) {
            $res['ResponseActionType'] = $this->responseActionType;
        }

        if (null !== $this->responseExecutionCondition) {
            $res['ResponseExecutionCondition'] = $this->responseExecutionCondition;
        }

        if (null !== $this->responseExecutionMode) {
            $res['ResponseExecutionMode'] = $this->responseExecutionMode;
        }

        if (null !== $this->responseRuleId) {
            $res['ResponseRuleId'] = $this->responseRuleId;
        }

        if (null !== $this->responseTriggerType) {
            $res['ResponseTriggerType'] = $this->responseTriggerType;
        }

        if (null !== $this->returnSamples) {
            $res['ReturnSamples'] = $this->returnSamples;
        }

        if (null !== $this->roleFor) {
            $res['RoleFor'] = $this->roleFor;
        }

        if (null !== $this->roleType) {
            $res['RoleType'] = $this->roleType;
        }

        if (null !== $this->samplesJson) {
            $res['SamplesJson'] = $this->samplesJson;
        }

        if (null !== $this->sourceIdsJson) {
            $res['SourceIdsJson'] = $this->sourceIdsJson;
        }

        if (null !== $this->sourceType) {
            $res['SourceType'] = $this->sourceType;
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
        if (isset($map['InputMode'])) {
            $model->inputMode = $map['InputMode'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResponseActionConfig'])) {
            $model->responseActionConfig = $map['ResponseActionConfig'];
        }

        if (isset($map['ResponseActionType'])) {
            $model->responseActionType = $map['ResponseActionType'];
        }

        if (isset($map['ResponseExecutionCondition'])) {
            $model->responseExecutionCondition = $map['ResponseExecutionCondition'];
        }

        if (isset($map['ResponseExecutionMode'])) {
            $model->responseExecutionMode = $map['ResponseExecutionMode'];
        }

        if (isset($map['ResponseRuleId'])) {
            $model->responseRuleId = $map['ResponseRuleId'];
        }

        if (isset($map['ResponseTriggerType'])) {
            $model->responseTriggerType = $map['ResponseTriggerType'];
        }

        if (isset($map['ReturnSamples'])) {
            $model->returnSamples = $map['ReturnSamples'];
        }

        if (isset($map['RoleFor'])) {
            $model->roleFor = $map['RoleFor'];
        }

        if (isset($map['RoleType'])) {
            $model->roleType = $map['RoleType'];
        }

        if (isset($map['SamplesJson'])) {
            $model->samplesJson = $map['SamplesJson'];
        }

        if (isset($map['SourceIdsJson'])) {
            $model->sourceIdsJson = $map['SourceIdsJson'];
        }

        if (isset($map['SourceType'])) {
            $model->sourceType = $map['SourceType'];
        }

        return $model;
    }
}
