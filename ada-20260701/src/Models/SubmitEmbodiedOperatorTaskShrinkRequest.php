<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class SubmitEmbodiedOperatorTaskShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $inputShrink;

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
    public $operatorVersion;

    /**
     * @var string
     */
    public $outputUri;

    /**
     * @var string
     */
    public $parametersShrink;

    /**
     * @var string
     */
    public $targetSourceId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'inputShrink' => 'Input',
        'name' => 'Name',
        'operatorId' => 'OperatorId',
        'operatorVersion' => 'OperatorVersion',
        'outputUri' => 'OutputUri',
        'parametersShrink' => 'Parameters',
        'targetSourceId' => 'TargetSourceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->inputShrink) {
            $res['Input'] = $this->inputShrink;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->operatorId) {
            $res['OperatorId'] = $this->operatorId;
        }

        if (null !== $this->operatorVersion) {
            $res['OperatorVersion'] = $this->operatorVersion;
        }

        if (null !== $this->outputUri) {
            $res['OutputUri'] = $this->outputUri;
        }

        if (null !== $this->parametersShrink) {
            $res['Parameters'] = $this->parametersShrink;
        }

        if (null !== $this->targetSourceId) {
            $res['TargetSourceId'] = $this->targetSourceId;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['Input'])) {
            $model->inputShrink = $map['Input'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OperatorId'])) {
            $model->operatorId = $map['OperatorId'];
        }

        if (isset($map['OperatorVersion'])) {
            $model->operatorVersion = $map['OperatorVersion'];
        }

        if (isset($map['OutputUri'])) {
            $model->outputUri = $map['OutputUri'];
        }

        if (isset($map['Parameters'])) {
            $model->parametersShrink = $map['Parameters'];
        }

        if (isset($map['TargetSourceId'])) {
            $model->targetSourceId = $map['TargetSourceId'];
        }

        return $model;
    }
}
