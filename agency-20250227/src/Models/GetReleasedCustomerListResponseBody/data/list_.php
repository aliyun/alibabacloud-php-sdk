<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\GetReleasedCustomerListResponseBody\data;

use AlibabaCloud\Dara\Model;

class list_ extends Model
{
    /**
     * @var int
     */
    public $actualReleaseDate;

    /**
     * @var int
     */
    public $actualReleaseReason;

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
    public $cashBalance;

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
    public $followUpAccountNames;

    /**
     * @var int
     */
    public $paymentNotificationStatus;

    /**
     * @var string
     */
    public $pendingInvoiceAmount;

    /**
     * @var string
     */
    public $realName;

    /**
     * @var int
     */
    public $reportType;
    protected $_name = [
        'actualReleaseDate' => 'ActualReleaseDate',
        'actualReleaseReason' => 'ActualReleaseReason',
        'associationTime' => 'AssociationTime',
        'businessRelationType' => 'BusinessRelationType',
        'cashBalance' => 'CashBalance',
        'customerAccount' => 'CustomerAccount',
        'customerClassification' => 'CustomerClassification',
        'customerPk' => 'CustomerPk',
        'customerRebateType' => 'CustomerRebateType',
        'followUpAccountNames' => 'FollowUpAccountNames',
        'paymentNotificationStatus' => 'PaymentNotificationStatus',
        'pendingInvoiceAmount' => 'PendingInvoiceAmount',
        'realName' => 'RealName',
        'reportType' => 'ReportType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actualReleaseDate) {
            $res['ActualReleaseDate'] = $this->actualReleaseDate;
        }

        if (null !== $this->actualReleaseReason) {
            $res['ActualReleaseReason'] = $this->actualReleaseReason;
        }

        if (null !== $this->associationTime) {
            $res['AssociationTime'] = $this->associationTime;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->cashBalance) {
            $res['CashBalance'] = $this->cashBalance;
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

        if (null !== $this->followUpAccountNames) {
            $res['FollowUpAccountNames'] = $this->followUpAccountNames;
        }

        if (null !== $this->paymentNotificationStatus) {
            $res['PaymentNotificationStatus'] = $this->paymentNotificationStatus;
        }

        if (null !== $this->pendingInvoiceAmount) {
            $res['PendingInvoiceAmount'] = $this->pendingInvoiceAmount;
        }

        if (null !== $this->realName) {
            $res['RealName'] = $this->realName;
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
        if (isset($map['ActualReleaseDate'])) {
            $model->actualReleaseDate = $map['ActualReleaseDate'];
        }

        if (isset($map['ActualReleaseReason'])) {
            $model->actualReleaseReason = $map['ActualReleaseReason'];
        }

        if (isset($map['AssociationTime'])) {
            $model->associationTime = $map['AssociationTime'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CashBalance'])) {
            $model->cashBalance = $map['CashBalance'];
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

        if (isset($map['FollowUpAccountNames'])) {
            $model->followUpAccountNames = $map['FollowUpAccountNames'];
        }

        if (isset($map['PaymentNotificationStatus'])) {
            $model->paymentNotificationStatus = $map['PaymentNotificationStatus'];
        }

        if (isset($map['PendingInvoiceAmount'])) {
            $model->pendingInvoiceAmount = $map['PendingInvoiceAmount'];
        }

        if (isset($map['RealName'])) {
            $model->realName = $map['RealName'];
        }

        if (isset($map['ReportType'])) {
            $model->reportType = $map['ReportType'];
        }

        return $model;
    }
}
