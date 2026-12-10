<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features\targetScope\scenarios;

use AlibabaCloud\Dara\Model;

class operations extends Model
{
    /**
     * @var string
     */
    public $accessConfigKey;

    /**
     * @var string
     */
    public $configId;

    /**
     * @var bool
     */
    public $documentedOnly;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $operationId;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $targetId;
    protected $_name = [
        'accessConfigKey' => 'AccessConfigKey',
        'configId' => 'ConfigId',
        'documentedOnly' => 'DocumentedOnly',
        'method' => 'Method',
        'operationId' => 'OperationId',
        'path' => 'Path',
        'targetId' => 'TargetId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessConfigKey) {
            $res['AccessConfigKey'] = $this->accessConfigKey;
        }

        if (null !== $this->configId) {
            $res['ConfigId'] = $this->configId;
        }

        if (null !== $this->documentedOnly) {
            $res['DocumentedOnly'] = $this->documentedOnly;
        }

        if (null !== $this->method) {
            $res['Method'] = $this->method;
        }

        if (null !== $this->operationId) {
            $res['OperationId'] = $this->operationId;
        }

        if (null !== $this->path) {
            $res['Path'] = $this->path;
        }

        if (null !== $this->targetId) {
            $res['TargetId'] = $this->targetId;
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
        if (isset($map['AccessConfigKey'])) {
            $model->accessConfigKey = $map['AccessConfigKey'];
        }

        if (isset($map['ConfigId'])) {
            $model->configId = $map['ConfigId'];
        }

        if (isset($map['DocumentedOnly'])) {
            $model->documentedOnly = $map['DocumentedOnly'];
        }

        if (isset($map['Method'])) {
            $model->method = $map['Method'];
        }

        if (isset($map['OperationId'])) {
            $model->operationId = $map['OperationId'];
        }

        if (isset($map['Path'])) {
            $model->path = $map['Path'];
        }

        if (isset($map['TargetId'])) {
            $model->targetId = $map['TargetId'];
        }

        return $model;
    }
}
