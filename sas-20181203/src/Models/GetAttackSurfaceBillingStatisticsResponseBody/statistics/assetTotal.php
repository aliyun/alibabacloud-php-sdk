<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceBillingStatisticsResponseBody\statistics;

use AlibabaCloud\Dara\Model;

class assetTotal extends Model
{
    /**
     * @var int
     */
    public $billableAssetCount;

    /**
     * @var string
     */
    public $billingDate;

    /**
     * @var int
     */
    public $purchasedAssetCount;
    protected $_name = [
        'billableAssetCount' => 'BillableAssetCount',
        'billingDate' => 'BillingDate',
        'purchasedAssetCount' => 'PurchasedAssetCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->billableAssetCount) {
            $res['BillableAssetCount'] = $this->billableAssetCount;
        }

        if (null !== $this->billingDate) {
            $res['BillingDate'] = $this->billingDate;
        }

        if (null !== $this->purchasedAssetCount) {
            $res['PurchasedAssetCount'] = $this->purchasedAssetCount;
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
        if (isset($map['BillableAssetCount'])) {
            $model->billableAssetCount = $map['BillableAssetCount'];
        }

        if (isset($map['BillingDate'])) {
            $model->billingDate = $map['BillingDate'];
        }

        if (isset($map['PurchasedAssetCount'])) {
            $model->purchasedAssetCount = $map['PurchasedAssetCount'];
        }

        return $model;
    }
}
