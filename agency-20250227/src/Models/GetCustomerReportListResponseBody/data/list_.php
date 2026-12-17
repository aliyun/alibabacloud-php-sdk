<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerReportListResponseBody\data;

use AlibabaCloud\Dara\Model;

class list_ extends Model
{
    /**
     * @var int
     */
    public $applyType;

    /**
     * @var int
     */
    public $associationTime;

    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var string
     */
    public $customerAccount;

    /**
     * @var int
     */
    public $customerPk;

    /**
     * @var string
     */
    public $phone;

    /**
     * @var string
     */
    public $realName;

    /**
     * @var int
     */
    public $recordId;

    /**
     * @var int
     */
    public $registrationTime;

    /**
     * @var int
     */
    public $reportInvalidTime;

    /**
     * @var string
     */
    public $reportName;

    /**
     * @var int
     */
    public $reportStatus;

    /**
     * @var int
     */
    public $reportTime;

    /**
     * @var int
     */
    public $sceneType;

    /**
     * @var string
     */
    public $submittedByAccount;

    /**
     * @var string
     */
    public $submittedByName;
    protected $_name = [
        'applyType' => 'ApplyType',
        'associationTime' => 'AssociationTime',
        'businessRelationType' => 'BusinessRelationType',
        'customerAccount' => 'CustomerAccount',
        'customerPk' => 'CustomerPk',
        'phone' => 'Phone',
        'realName' => 'RealName',
        'recordId' => 'RecordId',
        'registrationTime' => 'RegistrationTime',
        'reportInvalidTime' => 'ReportInvalidTime',
        'reportName' => 'ReportName',
        'reportStatus' => 'ReportStatus',
        'reportTime' => 'ReportTime',
        'sceneType' => 'SceneType',
        'submittedByAccount' => 'SubmittedByAccount',
        'submittedByName' => 'SubmittedByName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applyType) {
            $res['ApplyType'] = $this->applyType;
        }

        if (null !== $this->associationTime) {
            $res['AssociationTime'] = $this->associationTime;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerAccount) {
            $res['CustomerAccount'] = $this->customerAccount;
        }

        if (null !== $this->customerPk) {
            $res['CustomerPk'] = $this->customerPk;
        }

        if (null !== $this->phone) {
            $res['Phone'] = $this->phone;
        }

        if (null !== $this->realName) {
            $res['RealName'] = $this->realName;
        }

        if (null !== $this->recordId) {
            $res['RecordId'] = $this->recordId;
        }

        if (null !== $this->registrationTime) {
            $res['RegistrationTime'] = $this->registrationTime;
        }

        if (null !== $this->reportInvalidTime) {
            $res['ReportInvalidTime'] = $this->reportInvalidTime;
        }

        if (null !== $this->reportName) {
            $res['ReportName'] = $this->reportName;
        }

        if (null !== $this->reportStatus) {
            $res['ReportStatus'] = $this->reportStatus;
        }

        if (null !== $this->reportTime) {
            $res['ReportTime'] = $this->reportTime;
        }

        if (null !== $this->sceneType) {
            $res['SceneType'] = $this->sceneType;
        }

        if (null !== $this->submittedByAccount) {
            $res['SubmittedByAccount'] = $this->submittedByAccount;
        }

        if (null !== $this->submittedByName) {
            $res['SubmittedByName'] = $this->submittedByName;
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
        if (isset($map['ApplyType'])) {
            $model->applyType = $map['ApplyType'];
        }

        if (isset($map['AssociationTime'])) {
            $model->associationTime = $map['AssociationTime'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerAccount'])) {
            $model->customerAccount = $map['CustomerAccount'];
        }

        if (isset($map['CustomerPk'])) {
            $model->customerPk = $map['CustomerPk'];
        }

        if (isset($map['Phone'])) {
            $model->phone = $map['Phone'];
        }

        if (isset($map['RealName'])) {
            $model->realName = $map['RealName'];
        }

        if (isset($map['RecordId'])) {
            $model->recordId = $map['RecordId'];
        }

        if (isset($map['RegistrationTime'])) {
            $model->registrationTime = $map['RegistrationTime'];
        }

        if (isset($map['ReportInvalidTime'])) {
            $model->reportInvalidTime = $map['ReportInvalidTime'];
        }

        if (isset($map['ReportName'])) {
            $model->reportName = $map['ReportName'];
        }

        if (isset($map['ReportStatus'])) {
            $model->reportStatus = $map['ReportStatus'];
        }

        if (isset($map['ReportTime'])) {
            $model->reportTime = $map['ReportTime'];
        }

        if (isset($map['SceneType'])) {
            $model->sceneType = $map['SceneType'];
        }

        if (isset($map['SubmittedByAccount'])) {
            $model->submittedByAccount = $map['SubmittedByAccount'];
        }

        if (isset($map['SubmittedByName'])) {
            $model->submittedByName = $map['SubmittedByName'];
        }

        return $model;
    }
}
