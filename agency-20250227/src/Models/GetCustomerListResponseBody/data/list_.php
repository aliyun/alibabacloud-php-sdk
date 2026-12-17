<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\GetCustomerListResponseBody\data;

use AlibabaCloud\Dara\Model;

class list_ extends Model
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
    public $cashBalance;

    /**
     * @var string
     */
    public $currentMonthConsumptionAmount;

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
     * @var string
     */
    public $globalConsumptionTag;

    /**
     * @var int
     */
    public $isNewCustomer;

    /**
     * @var string
     */
    public $maasConsumptionTag;

    /**
     * @var int
     */
    public $maasLibraryType;

    /**
     * @var int
     */
    public $paymentNotificationStatus;

    /**
     * @var string
     */
    public $pendingInvoiceAmount;

    /**
     * @var int
     */
    public $planReleaseDate;

    /**
     * @var int
     */
    public $planReleaseReason;

    /**
     * @var string
     */
    public $previousMonthConsumptionAmount;

    /**
     * @var string
     */
    public $realName;

    /**
     * @var int
     */
    public $reportType;
    protected $_name = [
        'associationTime' => 'AssociationTime',
        'businessRelationType' => 'BusinessRelationType',
        'cashBalance' => 'CashBalance',
        'currentMonthConsumptionAmount' => 'CurrentMonthConsumptionAmount',
        'customerAccount' => 'CustomerAccount',
        'customerClassification' => 'CustomerClassification',
        'customerPk' => 'CustomerPk',
        'customerRebateType' => 'CustomerRebateType',
        'followUpAccountNames' => 'FollowUpAccountNames',
        'globalConsumptionTag' => 'GlobalConsumptionTag',
        'isNewCustomer' => 'IsNewCustomer',
        'maasConsumptionTag' => 'MaasConsumptionTag',
        'maasLibraryType' => 'MaasLibraryType',
        'paymentNotificationStatus' => 'PaymentNotificationStatus',
        'pendingInvoiceAmount' => 'PendingInvoiceAmount',
        'planReleaseDate' => 'PlanReleaseDate',
        'planReleaseReason' => 'PlanReleaseReason',
        'previousMonthConsumptionAmount' => 'PreviousMonthConsumptionAmount',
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
        if (null !== $this->associationTime) {
            $res['AssociationTime'] = $this->associationTime;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->cashBalance) {
            $res['CashBalance'] = $this->cashBalance;
        }

        if (null !== $this->currentMonthConsumptionAmount) {
            $res['CurrentMonthConsumptionAmount'] = $this->currentMonthConsumptionAmount;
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

        if (null !== $this->globalConsumptionTag) {
            $res['GlobalConsumptionTag'] = $this->globalConsumptionTag;
        }

        if (null !== $this->isNewCustomer) {
            $res['IsNewCustomer'] = $this->isNewCustomer;
        }

        if (null !== $this->maasConsumptionTag) {
            $res['MaasConsumptionTag'] = $this->maasConsumptionTag;
        }

        if (null !== $this->maasLibraryType) {
            $res['MaasLibraryType'] = $this->maasLibraryType;
        }

        if (null !== $this->paymentNotificationStatus) {
            $res['PaymentNotificationStatus'] = $this->paymentNotificationStatus;
        }

        if (null !== $this->pendingInvoiceAmount) {
            $res['PendingInvoiceAmount'] = $this->pendingInvoiceAmount;
        }

        if (null !== $this->planReleaseDate) {
            $res['PlanReleaseDate'] = $this->planReleaseDate;
        }

        if (null !== $this->planReleaseReason) {
            $res['PlanReleaseReason'] = $this->planReleaseReason;
        }

        if (null !== $this->previousMonthConsumptionAmount) {
            $res['PreviousMonthConsumptionAmount'] = $this->previousMonthConsumptionAmount;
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
        if (isset($map['AssociationTime'])) {
            $model->associationTime = $map['AssociationTime'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CashBalance'])) {
            $model->cashBalance = $map['CashBalance'];
        }

        if (isset($map['CurrentMonthConsumptionAmount'])) {
            $model->currentMonthConsumptionAmount = $map['CurrentMonthConsumptionAmount'];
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

        if (isset($map['GlobalConsumptionTag'])) {
            $model->globalConsumptionTag = $map['GlobalConsumptionTag'];
        }

        if (isset($map['IsNewCustomer'])) {
            $model->isNewCustomer = $map['IsNewCustomer'];
        }

        if (isset($map['MaasConsumptionTag'])) {
            $model->maasConsumptionTag = $map['MaasConsumptionTag'];
        }

        if (isset($map['MaasLibraryType'])) {
            $model->maasLibraryType = $map['MaasLibraryType'];
        }

        if (isset($map['PaymentNotificationStatus'])) {
            $model->paymentNotificationStatus = $map['PaymentNotificationStatus'];
        }

        if (isset($map['PendingInvoiceAmount'])) {
            $model->pendingInvoiceAmount = $map['PendingInvoiceAmount'];
        }

        if (isset($map['PlanReleaseDate'])) {
            $model->planReleaseDate = $map['PlanReleaseDate'];
        }

        if (isset($map['PlanReleaseReason'])) {
            $model->planReleaseReason = $map['PlanReleaseReason'];
        }

        if (isset($map['PreviousMonthConsumptionAmount'])) {
            $model->previousMonthConsumptionAmount = $map['PreviousMonthConsumptionAmount'];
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
