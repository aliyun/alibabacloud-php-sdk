<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\SubmitEmbodiedOperatorTaskRequest\input;
use AlibabaCloud\SDK\Ada\V20260701\Models\SubmitEmbodiedOperatorTaskRequest\parameters;

class SubmitEmbodiedOperatorTaskRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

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
    public $operatorVersion;

    /**
     * @var string
     */
    public $outputUri;

    /**
     * @var parameters
     */
    public $parameters;

    /**
     * @var string
     */
    public $targetSourceId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'input' => 'Input',
        'name' => 'Name',
        'operatorId' => 'OperatorId',
        'operatorVersion' => 'OperatorVersion',
        'outputUri' => 'OutputUri',
        'parameters' => 'Parameters',
        'targetSourceId' => 'TargetSourceId',
    ];

    public function validate()
    {
        if (null !== $this->input) {
            $this->input->validate();
        }
        if (null !== $this->parameters) {
            $this->parameters->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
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

        if (null !== $this->operatorVersion) {
            $res['OperatorVersion'] = $this->operatorVersion;
        }

        if (null !== $this->outputUri) {
            $res['OutputUri'] = $this->outputUri;
        }

        if (null !== $this->parameters) {
            $res['Parameters'] = null !== $this->parameters ? $this->parameters->toArray($noStream) : $this->parameters;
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
            $model->input = input::fromMap($map['Input']);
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
            $model->parameters = parameters::fromMap($map['Parameters']);
        }

        if (isset($map['TargetSourceId'])) {
            $model->targetSourceId = $map['TargetSourceId'];
        }

        return $model;
    }
}
