<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning;

use AlibabaCloud\Dara\Model;

class runtime extends Model
{
    /**
     * @var bool
     */
    public $canPrepare;

    /**
     * @var string
     */
    public $confirmedAt;

    /**
     * @var string
     */
    public $diagnosticId;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $failedOperationId;

    /**
     * @var int
     */
    public $generation;

    /**
     * @var string
     */
    public $lastStatus;

    /**
     * @var string
     */
    public $publicEgressIp;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'canPrepare' => 'CanPrepare',
        'confirmedAt' => 'ConfirmedAt',
        'diagnosticId' => 'DiagnosticId',
        'errorCode' => 'ErrorCode',
        'failedOperationId' => 'FailedOperationId',
        'generation' => 'Generation',
        'lastStatus' => 'LastStatus',
        'publicEgressIp' => 'PublicEgressIp',
        'state' => 'State',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->canPrepare) {
            $res['CanPrepare'] = $this->canPrepare;
        }

        if (null !== $this->confirmedAt) {
            $res['ConfirmedAt'] = $this->confirmedAt;
        }

        if (null !== $this->diagnosticId) {
            $res['DiagnosticId'] = $this->diagnosticId;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->failedOperationId) {
            $res['FailedOperationId'] = $this->failedOperationId;
        }

        if (null !== $this->generation) {
            $res['Generation'] = $this->generation;
        }

        if (null !== $this->lastStatus) {
            $res['LastStatus'] = $this->lastStatus;
        }

        if (null !== $this->publicEgressIp) {
            $res['PublicEgressIp'] = $this->publicEgressIp;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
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
        if (isset($map['CanPrepare'])) {
            $model->canPrepare = $map['CanPrepare'];
        }

        if (isset($map['ConfirmedAt'])) {
            $model->confirmedAt = $map['ConfirmedAt'];
        }

        if (isset($map['DiagnosticId'])) {
            $model->diagnosticId = $map['DiagnosticId'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['FailedOperationId'])) {
            $model->failedOperationId = $map['FailedOperationId'];
        }

        if (isset($map['Generation'])) {
            $model->generation = $map['Generation'];
        }

        if (isset($map['LastStatus'])) {
            $model->lastStatus = $map['LastStatus'];
        }

        if (isset($map['PublicEgressIp'])) {
            $model->publicEgressIp = $map['PublicEgressIp'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        return $model;
    }
}
