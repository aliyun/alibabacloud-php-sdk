<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\BssOpenApi\V20230930\Models\ListSplitDetailSummaryResponseBody;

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
    public $costCategories;

    /**
     * @var string
     */
    public $costCenter;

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
    public $instanceSpec;

    /**
     * @var string
     */
    public $internetIp;

    /**
     * @var string
     */
    public $intranetIp;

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
    public $resourceGroup;

    /**
     * @var string
     */
    public $resourceId;

    /**
     * @var string
     */
    public $resourceName;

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
    public $resourceTag;

    /**
     * @var string
     */
    public $serviceEntity;

    /**
     * @var string
     */
    public $splitItemId;

    /**
     * @var string
     */
    public $splitItemName;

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

    /**
     * @var string
     */
    public $zone;
    protected $_name = [
        'amountAfterDiscount' => 'AmountAfterDiscount',
        'amountAfterSubscriptionDeduction' => 'AmountAfterSubscriptionDeduction',
        'billingDate' => 'BillingDate',
        'billingItemCode' => 'BillingItemCode',
        'billingItemName' => 'BillingItemName',
        'billingMonth' => 'BillingMonth',
        'chargeDuration' => 'ChargeDuration',
        'chargeDurationUnit' => 'ChargeDurationUnit',
        'commodityCode' => 'CommodityCode',
        'commodityName' => 'CommodityName',
        'consumeType' => 'ConsumeType',
        'costCategories' => 'CostCategories',
        'costCenter' => 'CostCenter',
        'couponDeductionAmount' => 'CouponDeductionAmount',
        'currency' => 'Currency',
        'discountAmount' => 'DiscountAmount',
        'grossAmount' => 'GrossAmount',
        'instanceId' => 'InstanceId',
        'instanceSpec' => 'InstanceSpec',
        'internetIp' => 'InternetIp',
        'intranetIp' => 'IntranetIp',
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
        'resourceGroup' => 'ResourceGroup',
        'resourceId' => 'ResourceId',
        'resourceName' => 'ResourceName',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceOwnerAccountId' => 'ResourceOwnerAccountId',
        'resourcePurchaseAccount' => 'ResourcePurchaseAccount',
        'resourcePurchaseAccountId' => 'ResourcePurchaseAccountId',
        'resourceTag' => 'ResourceTag',
        'serviceEntity' => 'ServiceEntity',
        'splitItemId' => 'SplitItemId',
        'splitItemName' => 'SplitItemName',
        'subscriptionDeductAmount' => 'SubscriptionDeductAmount',
        'subscriptionDeductGrossAmount' => 'SubscriptionDeductGrossAmount',
        'usage' => 'Usage',
        'usageUnit' => 'UsageUnit',
        'zone' => 'Zone',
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

        if (null !== $this->costCategories) {
            $res['CostCategories'] = $this->costCategories;
        }

        if (null !== $this->costCenter) {
            $res['CostCenter'] = $this->costCenter;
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

        if (null !== $this->instanceSpec) {
            $res['InstanceSpec'] = $this->instanceSpec;
        }

        if (null !== $this->internetIp) {
            $res['InternetIp'] = $this->internetIp;
        }

        if (null !== $this->intranetIp) {
            $res['IntranetIp'] = $this->intranetIp;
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

        if (null !== $this->resourceGroup) {
            $res['ResourceGroup'] = $this->resourceGroup;
        }

        if (null !== $this->resourceId) {
            $res['ResourceId'] = $this->resourceId;
        }

        if (null !== $this->resourceName) {
            $res['ResourceName'] = $this->resourceName;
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

        if (null !== $this->resourceTag) {
            $res['ResourceTag'] = $this->resourceTag;
        }

        if (null !== $this->serviceEntity) {
            $res['ServiceEntity'] = $this->serviceEntity;
        }

        if (null !== $this->splitItemId) {
            $res['SplitItemId'] = $this->splitItemId;
        }

        if (null !== $this->splitItemName) {
            $res['SplitItemName'] = $this->splitItemName;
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

        if (null !== $this->zone) {
            $res['Zone'] = $this->zone;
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

        if (isset($map['CostCategories'])) {
            $model->costCategories = $map['CostCategories'];
        }

        if (isset($map['CostCenter'])) {
            $model->costCenter = $map['CostCenter'];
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

        if (isset($map['InstanceSpec'])) {
            $model->instanceSpec = $map['InstanceSpec'];
        }

        if (isset($map['InternetIp'])) {
            $model->internetIp = $map['InternetIp'];
        }

        if (isset($map['IntranetIp'])) {
            $model->intranetIp = $map['IntranetIp'];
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

        if (isset($map['ResourceGroup'])) {
            $model->resourceGroup = $map['ResourceGroup'];
        }

        if (isset($map['ResourceId'])) {
            $model->resourceId = $map['ResourceId'];
        }

        if (isset($map['ResourceName'])) {
            $model->resourceName = $map['ResourceName'];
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

        if (isset($map['ResourceTag'])) {
            $model->resourceTag = $map['ResourceTag'];
        }

        if (isset($map['ServiceEntity'])) {
            $model->serviceEntity = $map['ServiceEntity'];
        }

        if (isset($map['SplitItemId'])) {
            $model->splitItemId = $map['SplitItemId'];
        }

        if (isset($map['SplitItemName'])) {
            $model->splitItemName = $map['SplitItemName'];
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

        if (isset($map['Zone'])) {
            $model->zone = $map['Zone'];
        }

        return $model;
    }
}
