<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayCachesResponseBody\caches;

use AlibabaCloud\Dara\Model;

class cache extends Model
{
    /**
     * @var string
     */
    public $buyURL;

    /**
     * @var string
     */
    public $cacheId;

    /**
     * @var string
     */
    public $cacheType;

    /**
     * @var int
     */
    public $expireStatus;

    /**
     * @var int
     */
    public $expiredTime;

    /**
     * @var int
     */
    public $iops;

    /**
     * @var string
     */
    public $isDirectExpand;

    /**
     * @var bool
     */
    public $isNoPartition;

    /**
     * @var bool
     */
    public $isUsed;

    /**
     * @var string
     */
    public $localFilePath;

    /**
     * @var string
     */
    public $performanceLevel;

    /**
     * @var string
     */
    public $renewURL;

    /**
     * @var int
     */
    public $sizeInGB;

    /**
     * @var string
     */
    public $subscriptionInstanceId;
    protected $_name = [
        'buyURL' => 'BuyURL',
        'cacheId' => 'CacheId',
        'cacheType' => 'CacheType',
        'expireStatus' => 'ExpireStatus',
        'expiredTime' => 'ExpiredTime',
        'iops' => 'Iops',
        'isDirectExpand' => 'IsDirectExpand',
        'isNoPartition' => 'IsNoPartition',
        'isUsed' => 'IsUsed',
        'localFilePath' => 'LocalFilePath',
        'performanceLevel' => 'PerformanceLevel',
        'renewURL' => 'RenewURL',
        'sizeInGB' => 'SizeInGB',
        'subscriptionInstanceId' => 'SubscriptionInstanceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->buyURL) {
            $res['BuyURL'] = $this->buyURL;
        }

        if (null !== $this->cacheId) {
            $res['CacheId'] = $this->cacheId;
        }

        if (null !== $this->cacheType) {
            $res['CacheType'] = $this->cacheType;
        }

        if (null !== $this->expireStatus) {
            $res['ExpireStatus'] = $this->expireStatus;
        }

        if (null !== $this->expiredTime) {
            $res['ExpiredTime'] = $this->expiredTime;
        }

        if (null !== $this->iops) {
            $res['Iops'] = $this->iops;
        }

        if (null !== $this->isDirectExpand) {
            $res['IsDirectExpand'] = $this->isDirectExpand;
        }

        if (null !== $this->isNoPartition) {
            $res['IsNoPartition'] = $this->isNoPartition;
        }

        if (null !== $this->isUsed) {
            $res['IsUsed'] = $this->isUsed;
        }

        if (null !== $this->localFilePath) {
            $res['LocalFilePath'] = $this->localFilePath;
        }

        if (null !== $this->performanceLevel) {
            $res['PerformanceLevel'] = $this->performanceLevel;
        }

        if (null !== $this->renewURL) {
            $res['RenewURL'] = $this->renewURL;
        }

        if (null !== $this->sizeInGB) {
            $res['SizeInGB'] = $this->sizeInGB;
        }

        if (null !== $this->subscriptionInstanceId) {
            $res['SubscriptionInstanceId'] = $this->subscriptionInstanceId;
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
        if (isset($map['BuyURL'])) {
            $model->buyURL = $map['BuyURL'];
        }

        if (isset($map['CacheId'])) {
            $model->cacheId = $map['CacheId'];
        }

        if (isset($map['CacheType'])) {
            $model->cacheType = $map['CacheType'];
        }

        if (isset($map['ExpireStatus'])) {
            $model->expireStatus = $map['ExpireStatus'];
        }

        if (isset($map['ExpiredTime'])) {
            $model->expiredTime = $map['ExpiredTime'];
        }

        if (isset($map['Iops'])) {
            $model->iops = $map['Iops'];
        }

        if (isset($map['IsDirectExpand'])) {
            $model->isDirectExpand = $map['IsDirectExpand'];
        }

        if (isset($map['IsNoPartition'])) {
            $model->isNoPartition = $map['IsNoPartition'];
        }

        if (isset($map['IsUsed'])) {
            $model->isUsed = $map['IsUsed'];
        }

        if (isset($map['LocalFilePath'])) {
            $model->localFilePath = $map['LocalFilePath'];
        }

        if (isset($map['PerformanceLevel'])) {
            $model->performanceLevel = $map['PerformanceLevel'];
        }

        if (isset($map['RenewURL'])) {
            $model->renewURL = $map['RenewURL'];
        }

        if (isset($map['SizeInGB'])) {
            $model->sizeInGB = $map['SizeInGB'];
        }

        if (isset($map['SubscriptionInstanceId'])) {
            $model->subscriptionInstanceId = $map['SubscriptionInstanceId'];
        }

        return $model;
    }
}
