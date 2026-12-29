<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceConfigResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceConfigResponseBody\attackSurfaceConfig\postPaidInstance;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceConfigResponseBody\attackSurfaceConfig\resourceDirectoryPurchaseInfo;

class attackSurfaceConfig extends Model
{
    /**
     * @var int
     */
    public $authCount;

    /**
     * @var string
     */
    public $billingType;

    /**
     * @var int
     */
    public $closeTime;

    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var int
     */
    public $credits;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $onTrial;

    /**
     * @var int
     */
    public $openTime;

    /**
     * @var bool
     */
    public $paidUser;

    /**
     * @var postPaidInstance
     */
    public $postPaidInstance;

    /**
     * @var resourceDirectoryPurchaseInfo
     */
    public $resourceDirectoryPurchaseInfo;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $totalSwitch;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'authCount' => 'AuthCount',
        'billingType' => 'BillingType',
        'closeTime' => 'CloseTime',
        'commodityCode' => 'CommodityCode',
        'credits' => 'Credits',
        'instanceId' => 'InstanceId',
        'onTrial' => 'OnTrial',
        'openTime' => 'OpenTime',
        'paidUser' => 'PaidUser',
        'postPaidInstance' => 'PostPaidInstance',
        'resourceDirectoryPurchaseInfo' => 'ResourceDirectoryPurchaseInfo',
        'status' => 'Status',
        'totalSwitch' => 'TotalSwitch',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (null !== $this->postPaidInstance) {
            $this->postPaidInstance->validate();
        }
        if (null !== $this->resourceDirectoryPurchaseInfo) {
            $this->resourceDirectoryPurchaseInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authCount) {
            $res['AuthCount'] = $this->authCount;
        }

        if (null !== $this->billingType) {
            $res['BillingType'] = $this->billingType;
        }

        if (null !== $this->closeTime) {
            $res['CloseTime'] = $this->closeTime;
        }

        if (null !== $this->commodityCode) {
            $res['CommodityCode'] = $this->commodityCode;
        }

        if (null !== $this->credits) {
            $res['Credits'] = $this->credits;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->onTrial) {
            $res['OnTrial'] = $this->onTrial;
        }

        if (null !== $this->openTime) {
            $res['OpenTime'] = $this->openTime;
        }

        if (null !== $this->paidUser) {
            $res['PaidUser'] = $this->paidUser;
        }

        if (null !== $this->postPaidInstance) {
            $res['PostPaidInstance'] = null !== $this->postPaidInstance ? $this->postPaidInstance->toArray($noStream) : $this->postPaidInstance;
        }

        if (null !== $this->resourceDirectoryPurchaseInfo) {
            $res['ResourceDirectoryPurchaseInfo'] = null !== $this->resourceDirectoryPurchaseInfo ? $this->resourceDirectoryPurchaseInfo->toArray($noStream) : $this->resourceDirectoryPurchaseInfo;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->totalSwitch) {
            $res['TotalSwitch'] = $this->totalSwitch;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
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
        if (isset($map['AuthCount'])) {
            $model->authCount = $map['AuthCount'];
        }

        if (isset($map['BillingType'])) {
            $model->billingType = $map['BillingType'];
        }

        if (isset($map['CloseTime'])) {
            $model->closeTime = $map['CloseTime'];
        }

        if (isset($map['CommodityCode'])) {
            $model->commodityCode = $map['CommodityCode'];
        }

        if (isset($map['Credits'])) {
            $model->credits = $map['Credits'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['OnTrial'])) {
            $model->onTrial = $map['OnTrial'];
        }

        if (isset($map['OpenTime'])) {
            $model->openTime = $map['OpenTime'];
        }

        if (isset($map['PaidUser'])) {
            $model->paidUser = $map['PaidUser'];
        }

        if (isset($map['PostPaidInstance'])) {
            $model->postPaidInstance = postPaidInstance::fromMap($map['PostPaidInstance']);
        }

        if (isset($map['ResourceDirectoryPurchaseInfo'])) {
            $model->resourceDirectoryPurchaseInfo = resourceDirectoryPurchaseInfo::fromMap($map['ResourceDirectoryPurchaseInfo']);
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TotalSwitch'])) {
            $model->totalSwitch = $map['TotalSwitch'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
