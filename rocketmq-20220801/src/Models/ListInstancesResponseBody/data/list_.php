<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RocketMQ\V20220801\Models\ListInstancesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\RocketMQ\V20220801\Models\ListInstancesResponseBody\data\list_\productInfo;
use AlibabaCloud\SDK\RocketMQ\V20220801\Models\ListInstancesResponseBody\data\list_\tags;

class list_ extends Model
{
    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var int
     */
    public $createTimestamp;

    /**
     * @var string
     */
    public $expireTime;

    /**
     * @var int
     */
    public $expireTimestamp;

    /**
     * @var int
     */
    public $gmtEndTimestamp;

    /**
     * @var int
     */
    public $gmtStartTimestamp;

    /**
     * @var int
     */
    public $groupCount;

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
    public $paymentType;

    /**
     * @var productInfo
     */
    public $productInfo;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $releaseTime;

    /**
     * @var int
     */
    public $releaseTimestamp;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $seriesCode;

    /**
     * @var string
     */
    public $serviceCode;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var int
     */
    public $startTimestamp;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $subSeriesCode;

    /**
     * @var tags[]
     */
    public $tags;

    /**
     * @var int
     */
    public $topicCount;

    /**
     * @var string
     */
    public $updateTime;

    /**
     * @var int
     */
    public $updateTimestamp;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'commodityCode' => 'commodityCode',
        'createTime' => 'createTime',
        'createTimestamp' => 'createTimestamp',
        'expireTime' => 'expireTime',
        'expireTimestamp' => 'expireTimestamp',
        'gmtEndTimestamp' => 'gmtEndTimestamp',
        'gmtStartTimestamp' => 'gmtStartTimestamp',
        'groupCount' => 'groupCount',
        'instanceId' => 'instanceId',
        'instanceName' => 'instanceName',
        'paymentType' => 'paymentType',
        'productInfo' => 'productInfo',
        'regionId' => 'regionId',
        'releaseTime' => 'releaseTime',
        'releaseTimestamp' => 'releaseTimestamp',
        'remark' => 'remark',
        'resourceGroupId' => 'resourceGroupId',
        'seriesCode' => 'seriesCode',
        'serviceCode' => 'serviceCode',
        'startTime' => 'startTime',
        'startTimestamp' => 'startTimestamp',
        'status' => 'status',
        'subSeriesCode' => 'subSeriesCode',
        'tags' => 'tags',
        'topicCount' => 'topicCount',
        'updateTime' => 'updateTime',
        'updateTimestamp' => 'updateTimestamp',
        'userId' => 'userId',
    ];

    public function validate()
    {
        if (null !== $this->productInfo) {
            $this->productInfo->validate();
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->commodityCode) {
            $res['commodityCode'] = $this->commodityCode;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->createTimestamp) {
            $res['createTimestamp'] = $this->createTimestamp;
        }

        if (null !== $this->expireTime) {
            $res['expireTime'] = $this->expireTime;
        }

        if (null !== $this->expireTimestamp) {
            $res['expireTimestamp'] = $this->expireTimestamp;
        }

        if (null !== $this->gmtEndTimestamp) {
            $res['gmtEndTimestamp'] = $this->gmtEndTimestamp;
        }

        if (null !== $this->gmtStartTimestamp) {
            $res['gmtStartTimestamp'] = $this->gmtStartTimestamp;
        }

        if (null !== $this->groupCount) {
            $res['groupCount'] = $this->groupCount;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->instanceName) {
            $res['instanceName'] = $this->instanceName;
        }

        if (null !== $this->paymentType) {
            $res['paymentType'] = $this->paymentType;
        }

        if (null !== $this->productInfo) {
            $res['productInfo'] = null !== $this->productInfo ? $this->productInfo->toArray($noStream) : $this->productInfo;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->releaseTime) {
            $res['releaseTime'] = $this->releaseTime;
        }

        if (null !== $this->releaseTimestamp) {
            $res['releaseTimestamp'] = $this->releaseTimestamp;
        }

        if (null !== $this->remark) {
            $res['remark'] = $this->remark;
        }

        if (null !== $this->resourceGroupId) {
            $res['resourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->seriesCode) {
            $res['seriesCode'] = $this->seriesCode;
        }

        if (null !== $this->serviceCode) {
            $res['serviceCode'] = $this->serviceCode;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->startTimestamp) {
            $res['startTimestamp'] = $this->startTimestamp;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->subSeriesCode) {
            $res['subSeriesCode'] = $this->subSeriesCode;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['tags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->topicCount) {
            $res['topicCount'] = $this->topicCount;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
        }

        if (null !== $this->updateTimestamp) {
            $res['updateTimestamp'] = $this->updateTimestamp;
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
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
        if (isset($map['commodityCode'])) {
            $model->commodityCode = $map['commodityCode'];
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['createTimestamp'])) {
            $model->createTimestamp = $map['createTimestamp'];
        }

        if (isset($map['expireTime'])) {
            $model->expireTime = $map['expireTime'];
        }

        if (isset($map['expireTimestamp'])) {
            $model->expireTimestamp = $map['expireTimestamp'];
        }

        if (isset($map['gmtEndTimestamp'])) {
            $model->gmtEndTimestamp = $map['gmtEndTimestamp'];
        }

        if (isset($map['gmtStartTimestamp'])) {
            $model->gmtStartTimestamp = $map['gmtStartTimestamp'];
        }

        if (isset($map['groupCount'])) {
            $model->groupCount = $map['groupCount'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['instanceName'])) {
            $model->instanceName = $map['instanceName'];
        }

        if (isset($map['paymentType'])) {
            $model->paymentType = $map['paymentType'];
        }

        if (isset($map['productInfo'])) {
            $model->productInfo = productInfo::fromMap($map['productInfo']);
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['releaseTime'])) {
            $model->releaseTime = $map['releaseTime'];
        }

        if (isset($map['releaseTimestamp'])) {
            $model->releaseTimestamp = $map['releaseTimestamp'];
        }

        if (isset($map['remark'])) {
            $model->remark = $map['remark'];
        }

        if (isset($map['resourceGroupId'])) {
            $model->resourceGroupId = $map['resourceGroupId'];
        }

        if (isset($map['seriesCode'])) {
            $model->seriesCode = $map['seriesCode'];
        }

        if (isset($map['serviceCode'])) {
            $model->serviceCode = $map['serviceCode'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['startTimestamp'])) {
            $model->startTimestamp = $map['startTimestamp'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['subSeriesCode'])) {
            $model->subSeriesCode = $map['subSeriesCode'];
        }

        if (isset($map['tags'])) {
            if (!empty($map['tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['tags'] as $item1) {
                    $model->tags[$n1] = tags::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['topicCount'])) {
            $model->topicCount = $map['topicCount'];
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        if (isset($map['updateTimestamp'])) {
            $model->updateTimestamp = $map['updateTimestamp'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        return $model;
    }
}
