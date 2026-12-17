<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class GetReleasedCustomerListRequest extends Model
{
    /**
     * @var int
     */
    public $actualReleaseDateEnd;

    /**
     * @var int
     */
    public $actualReleaseDateStart;

    /**
     * @var int
     */
    public $actualReleaseReason;

    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var float
     */
    public $cashBalanceMax;

    /**
     * @var float
     */
    public $cashBalanceMin;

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
     * @var int
     */
    public $pageNum;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $paymentNotificationStatus;

    /**
     * @var float
     */
    public $pendingInvoiceAmountMax;

    /**
     * @var float
     */
    public $pendingInvoiceAmountMin;

    /**
     * @var string
     */
    public $realName;

    /**
     * @var int
     */
    public $reportType;
    protected $_name = [
        'actualReleaseDateEnd' => 'ActualReleaseDateEnd',
        'actualReleaseDateStart' => 'ActualReleaseDateStart',
        'actualReleaseReason' => 'ActualReleaseReason',
        'businessRelationType' => 'BusinessRelationType',
        'cashBalanceMax' => 'CashBalanceMax',
        'cashBalanceMin' => 'CashBalanceMin',
        'customerAccount' => 'CustomerAccount',
        'customerClassification' => 'CustomerClassification',
        'customerPk' => 'CustomerPk',
        'customerRebateType' => 'CustomerRebateType',
        'pageNum' => 'PageNum',
        'pageSize' => 'PageSize',
        'paymentNotificationStatus' => 'PaymentNotificationStatus',
        'pendingInvoiceAmountMax' => 'PendingInvoiceAmountMax',
        'pendingInvoiceAmountMin' => 'PendingInvoiceAmountMin',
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
        if (null !== $this->actualReleaseDateEnd) {
            $res['ActualReleaseDateEnd'] = $this->actualReleaseDateEnd;
        }

        if (null !== $this->actualReleaseDateStart) {
            $res['ActualReleaseDateStart'] = $this->actualReleaseDateStart;
        }

        if (null !== $this->actualReleaseReason) {
            $res['ActualReleaseReason'] = $this->actualReleaseReason;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->cashBalanceMax) {
            $res['CashBalanceMax'] = $this->cashBalanceMax;
        }

        if (null !== $this->cashBalanceMin) {
            $res['CashBalanceMin'] = $this->cashBalanceMin;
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

        if (null !== $this->pageNum) {
            $res['PageNum'] = $this->pageNum;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->paymentNotificationStatus) {
            $res['PaymentNotificationStatus'] = $this->paymentNotificationStatus;
        }

        if (null !== $this->pendingInvoiceAmountMax) {
            $res['PendingInvoiceAmountMax'] = $this->pendingInvoiceAmountMax;
        }

        if (null !== $this->pendingInvoiceAmountMin) {
            $res['PendingInvoiceAmountMin'] = $this->pendingInvoiceAmountMin;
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
        if (isset($map['ActualReleaseDateEnd'])) {
            $model->actualReleaseDateEnd = $map['ActualReleaseDateEnd'];
        }

        if (isset($map['ActualReleaseDateStart'])) {
            $model->actualReleaseDateStart = $map['ActualReleaseDateStart'];
        }

        if (isset($map['ActualReleaseReason'])) {
            $model->actualReleaseReason = $map['ActualReleaseReason'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CashBalanceMax'])) {
            $model->cashBalanceMax = $map['CashBalanceMax'];
        }

        if (isset($map['CashBalanceMin'])) {
            $model->cashBalanceMin = $map['CashBalanceMin'];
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

        if (isset($map['PageNum'])) {
            $model->pageNum = $map['PageNum'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PaymentNotificationStatus'])) {
            $model->paymentNotificationStatus = $map['PaymentNotificationStatus'];
        }

        if (isset($map['PendingInvoiceAmountMax'])) {
            $model->pendingInvoiceAmountMax = $map['PendingInvoiceAmountMax'];
        }

        if (isset($map['PendingInvoiceAmountMin'])) {
            $model->pendingInvoiceAmountMin = $map['PendingInvoiceAmountMin'];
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
