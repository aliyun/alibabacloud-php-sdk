<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class GetCustomerListRequest extends Model
{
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
     * @var string[]
     */
    public $globalConsumptionTag;

    /**
     * @var int
     */
    public $isNewCustomer;

    /**
     * @var string[]
     */
    public $maasConsumptionTag;

    /**
     * @var int
     */
    public $maasLibraryType;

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
     * @var int
     */
    public $planReleaseDateEnd;

    /**
     * @var int
     */
    public $planReleaseDateStart;

    /**
     * @var int
     */
    public $planReleaseReason;

    /**
     * @var string
     */
    public $realName;

    /**
     * @var int
     */
    public $reportType;
    protected $_name = [
        'businessRelationType' => 'BusinessRelationType',
        'cashBalanceMax' => 'CashBalanceMax',
        'cashBalanceMin' => 'CashBalanceMin',
        'customerAccount' => 'CustomerAccount',
        'customerClassification' => 'CustomerClassification',
        'customerPk' => 'CustomerPk',
        'customerRebateType' => 'CustomerRebateType',
        'globalConsumptionTag' => 'GlobalConsumptionTag',
        'isNewCustomer' => 'IsNewCustomer',
        'maasConsumptionTag' => 'MaasConsumptionTag',
        'maasLibraryType' => 'MaasLibraryType',
        'pageNum' => 'PageNum',
        'pageSize' => 'PageSize',
        'paymentNotificationStatus' => 'PaymentNotificationStatus',
        'pendingInvoiceAmountMax' => 'PendingInvoiceAmountMax',
        'pendingInvoiceAmountMin' => 'PendingInvoiceAmountMin',
        'planReleaseDateEnd' => 'PlanReleaseDateEnd',
        'planReleaseDateStart' => 'PlanReleaseDateStart',
        'planReleaseReason' => 'PlanReleaseReason',
        'realName' => 'RealName',
        'reportType' => 'ReportType',
    ];

    public function validate()
    {
        if (\is_array($this->globalConsumptionTag)) {
            Model::validateArray($this->globalConsumptionTag);
        }
        if (\is_array($this->maasConsumptionTag)) {
            Model::validateArray($this->maasConsumptionTag);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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

        if (null !== $this->globalConsumptionTag) {
            if (\is_array($this->globalConsumptionTag)) {
                $res['GlobalConsumptionTag'] = [];
                $n1 = 0;
                foreach ($this->globalConsumptionTag as $item1) {
                    $res['GlobalConsumptionTag'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->isNewCustomer) {
            $res['IsNewCustomer'] = $this->isNewCustomer;
        }

        if (null !== $this->maasConsumptionTag) {
            if (\is_array($this->maasConsumptionTag)) {
                $res['MaasConsumptionTag'] = [];
                $n1 = 0;
                foreach ($this->maasConsumptionTag as $item1) {
                    $res['MaasConsumptionTag'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maasLibraryType) {
            $res['MaasLibraryType'] = $this->maasLibraryType;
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

        if (null !== $this->planReleaseDateEnd) {
            $res['PlanReleaseDateEnd'] = $this->planReleaseDateEnd;
        }

        if (null !== $this->planReleaseDateStart) {
            $res['PlanReleaseDateStart'] = $this->planReleaseDateStart;
        }

        if (null !== $this->planReleaseReason) {
            $res['PlanReleaseReason'] = $this->planReleaseReason;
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

        if (isset($map['GlobalConsumptionTag'])) {
            if (!empty($map['GlobalConsumptionTag'])) {
                $model->globalConsumptionTag = [];
                $n1 = 0;
                foreach ($map['GlobalConsumptionTag'] as $item1) {
                    $model->globalConsumptionTag[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IsNewCustomer'])) {
            $model->isNewCustomer = $map['IsNewCustomer'];
        }

        if (isset($map['MaasConsumptionTag'])) {
            if (!empty($map['MaasConsumptionTag'])) {
                $model->maasConsumptionTag = [];
                $n1 = 0;
                foreach ($map['MaasConsumptionTag'] as $item1) {
                    $model->maasConsumptionTag[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['MaasLibraryType'])) {
            $model->maasLibraryType = $map['MaasLibraryType'];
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

        if (isset($map['PlanReleaseDateEnd'])) {
            $model->planReleaseDateEnd = $map['PlanReleaseDateEnd'];
        }

        if (isset($map['PlanReleaseDateStart'])) {
            $model->planReleaseDateStart = $map['PlanReleaseDateStart'];
        }

        if (isset($map['PlanReleaseReason'])) {
            $model->planReleaseReason = $map['PlanReleaseReason'];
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
