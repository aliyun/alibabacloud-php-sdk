<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerBasicDetailResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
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
     * @var string
     */
    public $customerClassification;

    /**
     * @var int
     */
    public $customerPk;

    /**
     * @var int
     */
    public $customerRebateType;

    /**
     * @var string
     */
    public $email;

    /**
     * @var string
     */
    public $globalConsumptionTag;

    /**
     * @var string
     */
    public $maasConsumptionTag;

    /**
     * @var int
     */
    public $paymentNotificationStatus;

    /**
     * @var string
     */
    public $phone;

    /**
     * @var string
     */
    public $realName;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var int
     */
    public $reportType;
    protected $_name = [
        'associationTime' => 'AssociationTime',
        'businessRelationType' => 'BusinessRelationType',
        'customerAccount' => 'CustomerAccount',
        'customerClassification' => 'CustomerClassification',
        'customerPk' => 'CustomerPk',
        'customerRebateType' => 'CustomerRebateType',
        'email' => 'Email',
        'globalConsumptionTag' => 'GlobalConsumptionTag',
        'maasConsumptionTag' => 'MaasConsumptionTag',
        'paymentNotificationStatus' => 'PaymentNotificationStatus',
        'phone' => 'Phone',
        'realName' => 'RealName',
        'remark' => 'Remark',
        'reportType' => 'ReportType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->associationTime) {
            $res['AssociationTime'] = $this->associationTime;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerAccount) {
            $res['CustomerAccount'] = $this->customerAccount;
        }

        if (null !== $this->customerClassification) {
            $res['CustomerClassification'] = $this->customerClassification;
        }

        if (null !== $this->customerPk) {
            $res['CustomerPk'] = $this->customerPk;
        }

        if (null !== $this->customerRebateType) {
            $res['CustomerRebateType'] = $this->customerRebateType;
        }

        if (null !== $this->email) {
            $res['Email'] = $this->email;
        }

        if (null !== $this->globalConsumptionTag) {
            $res['GlobalConsumptionTag'] = $this->globalConsumptionTag;
        }

        if (null !== $this->maasConsumptionTag) {
            $res['MaasConsumptionTag'] = $this->maasConsumptionTag;
        }

        if (null !== $this->paymentNotificationStatus) {
            $res['PaymentNotificationStatus'] = $this->paymentNotificationStatus;
        }

        if (null !== $this->phone) {
            $res['Phone'] = $this->phone;
        }

        if (null !== $this->realName) {
            $res['RealName'] = $this->realName;
        }

        if (null !== $this->remark) {
            $res['Remark'] = $this->remark;
        }

        if (null !== $this->reportType) {
            $res['ReportType'] = $this->reportType;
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
        if (isset($map['AssociationTime'])) {
            $model->associationTime = $map['AssociationTime'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerAccount'])) {
            $model->customerAccount = $map['CustomerAccount'];
        }

        if (isset($map['CustomerClassification'])) {
            $model->customerClassification = $map['CustomerClassification'];
        }

        if (isset($map['CustomerPk'])) {
            $model->customerPk = $map['CustomerPk'];
        }

        if (isset($map['CustomerRebateType'])) {
            $model->customerRebateType = $map['CustomerRebateType'];
        }

        if (isset($map['Email'])) {
            $model->email = $map['Email'];
        }

        if (isset($map['GlobalConsumptionTag'])) {
            $model->globalConsumptionTag = $map['GlobalConsumptionTag'];
        }

        if (isset($map['MaasConsumptionTag'])) {
            $model->maasConsumptionTag = $map['MaasConsumptionTag'];
        }

        if (isset($map['PaymentNotificationStatus'])) {
            $model->paymentNotificationStatus = $map['PaymentNotificationStatus'];
        }

        if (isset($map['Phone'])) {
            $model->phone = $map['Phone'];
        }

        if (isset($map['RealName'])) {
            $model->realName = $map['RealName'];
        }

        if (isset($map['Remark'])) {
            $model->remark = $map['Remark'];
        }

        if (isset($map['ReportType'])) {
            $model->reportType = $map['ReportType'];
        }

        return $model;
    }
}
