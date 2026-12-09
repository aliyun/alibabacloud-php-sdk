<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\BssOpenApi\V20230930\Models\ListConsumeDetailSummaryResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $amountAfterDiscount;

    /**
     * @var string
     */
    public $amountAfterSubscriptionDeduction;

    /**
     * @var string
     */
    public $billingDate;

    /**
     * @var string
     */
    public $billingFormula;

    /**
     * @var string
     */
    public $billingItemCode;

    /**
     * @var string
     */
    public $billingItemName;

    /**
     * @var string
     */
    public $billingMonth;

    /**
     * @var string
     */
    public $chargeDuration;

    /**
     * @var string
     */
    public $chargeDurationUnit;

    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var string
     */
    public $commodityName;

    /**
     * @var string
     */
    public $consumeType;

    /**
     * @var string
     */
    public $couponDeductionAmount;

    /**
     * @var string
     */
    public $currency;

    /**
     * @var string
     */
    public $discountAmount;

    /**
     * @var string
     */
    public $grossAmount;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $instanceSpec;

    /**
     * @var string
     */
    public $lineItemId;

    /**
     * @var string
     */
    public $lineItemType;

    /**
     * @var string
     */
    public $listPrice;

    /**
     * @var string
     */
    public $listPriceUnit;

    /**
     * @var string
     */
    public $payableAmount;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var string
     */
    public $productName;

    /**
     * @var string
     */
    public $purchaseConfiguration;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $regionCode;

    /**
     * @var string
     */
    public $resourceId;

    /**
     * @var string
     */
    public $resourceOwnerAccount;

    /**
     * @var string
     */
    public $resourceOwnerAccountId;

    /**
     * @var string
     */
    public $resourcePurchaseAccount;

    /**
     * @var string
     */
    public $resourcePurchaseAccountId;

    /**
     * @var string
     */
    public $serviceEntity;

    /**
     * @var string
     */
    public $subscriptionDeductAmount;

    /**
     * @var string
     */
    public $subscriptionDeductGrossAmount;

    /**
     * @var string
     */
    public $usage;

    /**
     * @var string
     */
    public $usageUnit;
    protected $_name = [
        'amountAfterDiscount' => 'AmountAfterDiscount',
        'amountAfterSubscriptionDeduction' => 'AmountAfterSubscriptionDeduction',
        'billingDate' => 'BillingDate',
        'billingFormula' => 'BillingFormula',
        'billingItemCode' => 'BillingItemCode',
        'billingItemName' => 'BillingItemName',
        'billingMonth' => 'BillingMonth',
        'chargeDuration' => 'ChargeDuration',
        'chargeDurationUnit' => 'ChargeDurationUnit',
        'commodityCode' => 'CommodityCode',
        'commodityName' => 'CommodityName',
        'consumeType' => 'ConsumeType',
        'couponDeductionAmount' => 'CouponDeductionAmount',
        'currency' => 'Currency',
        'discountAmount' => 'DiscountAmount',
        'grossAmount' => 'GrossAmount',
        'instanceId' => 'InstanceId',
        'instanceName' => 'InstanceName',
        'instanceSpec' => 'InstanceSpec',
        'lineItemId' => 'LineItemId',
        'lineItemType' => 'LineItemType',
        'listPrice' => 'ListPrice',
        'listPriceUnit' => 'ListPriceUnit',
        'payableAmount' => 'PayableAmount',
        'productCode' => 'ProductCode',
        'productName' => 'ProductName',
        'purchaseConfiguration' => 'PurchaseConfiguration',
        'region' => 'Region',
        'regionCode' => 'RegionCode',
        'resourceId' => 'ResourceId',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceOwnerAccountId' => 'ResourceOwnerAccountId',
        'resourcePurchaseAccount' => 'ResourcePurchaseAccount',
        'resourcePurchaseAccountId' => 'ResourcePurchaseAccountId',
        'serviceEntity' => 'ServiceEntity',
        'subscriptionDeductAmount' => 'SubscriptionDeductAmount',
        'subscriptionDeductGrossAmount' => 'SubscriptionDeductGrossAmount',
        'usage' => 'Usage',
        'usageUnit' => 'UsageUnit',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->amountAfterDiscount) {
            $res['AmountAfterDiscount'] = $this->amountAfterDiscount;
        }

        if (null !== $this->amountAfterSubscriptionDeduction) {
            $res['AmountAfterSubscriptionDeduction'] = $this->amountAfterSubscriptionDeduction;
        }

        if (null !== $this->billingDate) {
            $res['BillingDate'] = $this->billingDate;
        }

        if (null !== $this->billingFormula) {
            $res['BillingFormula'] = $this->billingFormula;
        }

        if (null !== $this->billingItemCode) {
            $res['BillingItemCode'] = $this->billingItemCode;
        }

        if (null !== $this->billingItemName) {
            $res['BillingItemName'] = $this->billingItemName;
        }

        if (null !== $this->billingMonth) {
            $res['BillingMonth'] = $this->billingMonth;
        }

        if (null !== $this->chargeDuration) {
            $res['ChargeDuration'] = $this->chargeDuration;
        }

        if (null !== $this->chargeDurationUnit) {
            $res['ChargeDurationUnit'] = $this->chargeDurationUnit;
        }

        if (null !== $this->commodityCode) {
            $res['CommodityCode'] = $this->commodityCode;
        }

        if (null !== $this->commodityName) {
            $res['CommodityName'] = $this->commodityName;
        }

        if (null !== $this->consumeType) {
            $res['ConsumeType'] = $this->consumeType;
        }

        if (null !== $this->couponDeductionAmount) {
            $res['CouponDeductionAmount'] = $this->couponDeductionAmount;
        }

        if (null !== $this->currency) {
            $res['Currency'] = $this->currency;
        }

        if (null !== $this->discountAmount) {
            $res['DiscountAmount'] = $this->discountAmount;
        }

        if (null !== $this->grossAmount) {
            $res['GrossAmount'] = $this->grossAmount;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->instanceName) {
            $res['InstanceName'] = $this->instanceName;
        }

        if (null !== $this->instanceSpec) {
            $res['InstanceSpec'] = $this->instanceSpec;
        }

        if (null !== $this->lineItemId) {
            $res['LineItemId'] = $this->lineItemId;
        }

        if (null !== $this->lineItemType) {
            $res['LineItemType'] = $this->lineItemType;
        }

        if (null !== $this->listPrice) {
            $res['ListPrice'] = $this->listPrice;
        }

        if (null !== $this->listPriceUnit) {
            $res['ListPriceUnit'] = $this->listPriceUnit;
        }

        if (null !== $this->payableAmount) {
            $res['PayableAmount'] = $this->payableAmount;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->productName) {
            $res['ProductName'] = $this->productName;
        }

        if (null !== $this->purchaseConfiguration) {
            $res['PurchaseConfiguration'] = $this->purchaseConfiguration;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->regionCode) {
            $res['RegionCode'] = $this->regionCode;
        }

        if (null !== $this->resourceId) {
            $res['ResourceId'] = $this->resourceId;
        }

        if (null !== $this->resourceOwnerAccount) {
            $res['ResourceOwnerAccount'] = $this->resourceOwnerAccount;
        }

        if (null !== $this->resourceOwnerAccountId) {
            $res['ResourceOwnerAccountId'] = $this->resourceOwnerAccountId;
        }

        if (null !== $this->resourcePurchaseAccount) {
            $res['ResourcePurchaseAccount'] = $this->resourcePurchaseAccount;
        }

        if (null !== $this->resourcePurchaseAccountId) {
            $res['ResourcePurchaseAccountId'] = $this->resourcePurchaseAccountId;
        }

        if (null !== $this->serviceEntity) {
            $res['ServiceEntity'] = $this->serviceEntity;
        }

        if (null !== $this->subscriptionDeductAmount) {
            $res['SubscriptionDeductAmount'] = $this->subscriptionDeductAmount;
        }

        if (null !== $this->subscriptionDeductGrossAmount) {
            $res['SubscriptionDeductGrossAmount'] = $this->subscriptionDeductGrossAmount;
        }

        if (null !== $this->usage) {
            $res['Usage'] = $this->usage;
        }

        if (null !== $this->usageUnit) {
            $res['UsageUnit'] = $this->usageUnit;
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
        if (isset($map['AmountAfterDiscount'])) {
            $model->amountAfterDiscount = $map['AmountAfterDiscount'];
        }

        if (isset($map['AmountAfterSubscriptionDeduction'])) {
            $model->amountAfterSubscriptionDeduction = $map['AmountAfterSubscriptionDeduction'];
        }

        if (isset($map['BillingDate'])) {
            $model->billingDate = $map['BillingDate'];
        }

        if (isset($map['BillingFormula'])) {
            $model->billingFormula = $map['BillingFormula'];
        }

        if (isset($map['BillingItemCode'])) {
            $model->billingItemCode = $map['BillingItemCode'];
        }

        if (isset($map['BillingItemName'])) {
            $model->billingItemName = $map['BillingItemName'];
        }

        if (isset($map['BillingMonth'])) {
            $model->billingMonth = $map['BillingMonth'];
        }

        if (isset($map['ChargeDuration'])) {
            $model->chargeDuration = $map['ChargeDuration'];
        }

        if (isset($map['ChargeDurationUnit'])) {
            $model->chargeDurationUnit = $map['ChargeDurationUnit'];
        }

        if (isset($map['CommodityCode'])) {
            $model->commodityCode = $map['CommodityCode'];
        }

        if (isset($map['CommodityName'])) {
            $model->commodityName = $map['CommodityName'];
        }

        if (isset($map['ConsumeType'])) {
            $model->consumeType = $map['ConsumeType'];
        }

        if (isset($map['CouponDeductionAmount'])) {
            $model->couponDeductionAmount = $map['CouponDeductionAmount'];
        }

        if (isset($map['Currency'])) {
            $model->currency = $map['Currency'];
        }

        if (isset($map['DiscountAmount'])) {
            $model->discountAmount = $map['DiscountAmount'];
        }

        if (isset($map['GrossAmount'])) {
            $model->grossAmount = $map['GrossAmount'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['InstanceName'])) {
            $model->instanceName = $map['InstanceName'];
        }

        if (isset($map['InstanceSpec'])) {
            $model->instanceSpec = $map['InstanceSpec'];
        }

        if (isset($map['LineItemId'])) {
            $model->lineItemId = $map['LineItemId'];
        }

        if (isset($map['LineItemType'])) {
            $model->lineItemType = $map['LineItemType'];
        }

        if (isset($map['ListPrice'])) {
            $model->listPrice = $map['ListPrice'];
        }

        if (isset($map['ListPriceUnit'])) {
            $model->listPriceUnit = $map['ListPriceUnit'];
        }

        if (isset($map['PayableAmount'])) {
            $model->payableAmount = $map['PayableAmount'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['ProductName'])) {
            $model->productName = $map['ProductName'];
        }

        if (isset($map['PurchaseConfiguration'])) {
            $model->purchaseConfiguration = $map['PurchaseConfiguration'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['RegionCode'])) {
            $model->regionCode = $map['RegionCode'];
        }

        if (isset($map['ResourceId'])) {
            $model->resourceId = $map['ResourceId'];
        }

        if (isset($map['ResourceOwnerAccount'])) {
            $model->resourceOwnerAccount = $map['ResourceOwnerAccount'];
        }

        if (isset($map['ResourceOwnerAccountId'])) {
            $model->resourceOwnerAccountId = $map['ResourceOwnerAccountId'];
        }

        if (isset($map['ResourcePurchaseAccount'])) {
            $model->resourcePurchaseAccount = $map['ResourcePurchaseAccount'];
        }

        if (isset($map['ResourcePurchaseAccountId'])) {
            $model->resourcePurchaseAccountId = $map['ResourcePurchaseAccountId'];
        }

        if (isset($map['ServiceEntity'])) {
            $model->serviceEntity = $map['ServiceEntity'];
        }

        if (isset($map['SubscriptionDeductAmount'])) {
            $model->subscriptionDeductAmount = $map['SubscriptionDeductAmount'];
        }

        if (isset($map['SubscriptionDeductGrossAmount'])) {
            $model->subscriptionDeductGrossAmount = $map['SubscriptionDeductGrossAmount'];
        }

        if (isset($map['Usage'])) {
            $model->usage = $map['Usage'];
        }

        if (isset($map['UsageUnit'])) {
            $model->usageUnit = $map['UsageUnit'];
        }

        return $model;
    }
}
