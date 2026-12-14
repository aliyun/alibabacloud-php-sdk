<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData\realNameEvidence;

use AlibabaCloud\Dara\Model;

class results extends Model
{
    /**
     * @var string
     */
    public $auditInterface;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var int
     */
    public $ianaId;

    /**
     * @var string
     */
    public $registrantId;

    /**
     * @var string
     */
    public $registrarAuditStatus;

    /**
     * @var string
     */
    public $registry;

    /**
     * @var string
     */
    public $resultId;

    /**
     * @var string
     */
    public $rnvc;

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
    public $vspContactId;
    protected $_name = [
        'auditInterface' => 'AuditInterface',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'ianaId' => 'IanaId',
        'registrantId' => 'RegistrantId',
        'registrarAuditStatus' => 'RegistrarAuditStatus',
        'registry' => 'Registry',
        'resultId' => 'ResultId',
        'rnvc' => 'Rnvc',
        'stage' => 'Stage',
        'status' => 'Status',
        'vspContactId' => 'VspContactId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->auditInterface) {
            $res['AuditInterface'] = $this->auditInterface;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->ianaId) {
            $res['IanaId'] = $this->ianaId;
        }

        if (null !== $this->registrantId) {
            $res['RegistrantId'] = $this->registrantId;
        }

        if (null !== $this->registrarAuditStatus) {
            $res['RegistrarAuditStatus'] = $this->registrarAuditStatus;
        }

        if (null !== $this->registry) {
            $res['Registry'] = $this->registry;
        }

        if (null !== $this->resultId) {
            $res['ResultId'] = $this->resultId;
        }

        if (null !== $this->rnvc) {
            $res['Rnvc'] = $this->rnvc;
        }

        if (null !== $this->stage) {
            $res['Stage'] = $this->stage;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->vspContactId) {
            $res['VspContactId'] = $this->vspContactId;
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
        if (isset($map['AuditInterface'])) {
            $model->auditInterface = $map['AuditInterface'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['IanaId'])) {
            $model->ianaId = $map['IanaId'];
        }

        if (isset($map['RegistrantId'])) {
            $model->registrantId = $map['RegistrantId'];
        }

        if (isset($map['RegistrarAuditStatus'])) {
            $model->registrarAuditStatus = $map['RegistrarAuditStatus'];
        }

        if (isset($map['Registry'])) {
            $model->registry = $map['Registry'];
        }

        if (isset($map['ResultId'])) {
            $model->resultId = $map['ResultId'];
        }

        if (isset($map['Rnvc'])) {
            $model->rnvc = $map['Rnvc'];
        }

        if (isset($map['Stage'])) {
            $model->stage = $map['Stage'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['VspContactId'])) {
            $model->vspContactId = $map['VspContactId'];
        }

        return $model;
    }
}
