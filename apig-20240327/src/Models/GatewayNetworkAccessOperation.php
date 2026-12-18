<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;

class GatewayNetworkAccessOperation extends Model
{
    /**
     * @var string
     */
    public $effectiveNetworkAccessType;

    /**
     * @var string
     */
    public $endpointSecurityGroupId;

    /**
     * @var string
     */
    public $lastErrorCode;

    /**
     * @var string
     */
    public $lastErrorMessage;

    /**
     * @var string
     */
    public $observedAt;

    /**
     * @var string
     */
    public $operationId;

    /**
     * @var bool
     */
    public $resourceMayBeCharged;

    /**
     * @var bool
     */
    public $retryable;

    /**
     * @var string
     */
    public $sourceNetworkAccessType;

    /**
     * @var string
     */
    public $stage;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $targetNetworkAccessType;
    protected $_name = [
        'effectiveNetworkAccessType' => 'effectiveNetworkAccessType',
        'endpointSecurityGroupId' => 'endpointSecurityGroupId',
        'lastErrorCode' => 'lastErrorCode',
        'lastErrorMessage' => 'lastErrorMessage',
        'observedAt' => 'observedAt',
        'operationId' => 'operationId',
        'resourceMayBeCharged' => 'resourceMayBeCharged',
        'retryable' => 'retryable',
        'sourceNetworkAccessType' => 'sourceNetworkAccessType',
        'stage' => 'stage',
        'status' => 'status',
        'targetNetworkAccessType' => 'targetNetworkAccessType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->effectiveNetworkAccessType) {
            $res['effectiveNetworkAccessType'] = $this->effectiveNetworkAccessType;
        }

        if (null !== $this->endpointSecurityGroupId) {
            $res['endpointSecurityGroupId'] = $this->endpointSecurityGroupId;
        }

        if (null !== $this->lastErrorCode) {
            $res['lastErrorCode'] = $this->lastErrorCode;
        }

        if (null !== $this->lastErrorMessage) {
            $res['lastErrorMessage'] = $this->lastErrorMessage;
        }

        if (null !== $this->observedAt) {
            $res['observedAt'] = $this->observedAt;
        }

        if (null !== $this->operationId) {
            $res['operationId'] = $this->operationId;
        }

        if (null !== $this->resourceMayBeCharged) {
            $res['resourceMayBeCharged'] = $this->resourceMayBeCharged;
        }

        if (null !== $this->retryable) {
            $res['retryable'] = $this->retryable;
        }

        if (null !== $this->sourceNetworkAccessType) {
            $res['sourceNetworkAccessType'] = $this->sourceNetworkAccessType;
        }

        if (null !== $this->stage) {
            $res['stage'] = $this->stage;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->targetNetworkAccessType) {
            $res['targetNetworkAccessType'] = $this->targetNetworkAccessType;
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
        if (isset($map['effectiveNetworkAccessType'])) {
            $model->effectiveNetworkAccessType = $map['effectiveNetworkAccessType'];
        }

        if (isset($map['endpointSecurityGroupId'])) {
            $model->endpointSecurityGroupId = $map['endpointSecurityGroupId'];
        }

        if (isset($map['lastErrorCode'])) {
            $model->lastErrorCode = $map['lastErrorCode'];
        }

        if (isset($map['lastErrorMessage'])) {
            $model->lastErrorMessage = $map['lastErrorMessage'];
        }

        if (isset($map['observedAt'])) {
            $model->observedAt = $map['observedAt'];
        }

        if (isset($map['operationId'])) {
            $model->operationId = $map['operationId'];
        }

        if (isset($map['resourceMayBeCharged'])) {
            $model->resourceMayBeCharged = $map['resourceMayBeCharged'];
        }

        if (isset($map['retryable'])) {
            $model->retryable = $map['retryable'];
        }

        if (isset($map['sourceNetworkAccessType'])) {
            $model->sourceNetworkAccessType = $map['sourceNetworkAccessType'];
        }

        if (isset($map['stage'])) {
            $model->stage = $map['stage'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['targetNetworkAccessType'])) {
            $model->targetNetworkAccessType = $map['targetNetworkAccessType'];
        }

        return $model;
    }
}
