<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs\sitePair\primarySiteInfo;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs\sitePair\secondarySiteInfo;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeDrSitePairsResponseBody\sitePairs\sitePair\statistics;

class sitePair extends Model
{
    /**
     * @var string[]
     */
    public $allowActions;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var int
     */
    public $createdTime;

    /**
     * @var string
     */
    public $organizationId;

    /**
     * @var string
     */
    public $primaryCloudId;

    /**
     * @var string
     */
    public $primaryRegionId;

    /**
     * @var primarySiteInfo
     */
    public $primarySiteInfo;

    /**
     * @var string
     */
    public $primarySiteName;

    /**
     * @var string
     */
    public $primarySiteType;

    /**
     * @var string
     */
    public $primaryVpcId;

    /**
     * @var string
     */
    public $replicationType;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $secondaryCloudId;

    /**
     * @var string
     */
    public $secondaryRegionId;

    /**
     * @var secondarySiteInfo
     */
    public $secondarySiteInfo;

    /**
     * @var string
     */
    public $secondarySiteName;

    /**
     * @var string
     */
    public $secondarySiteType;

    /**
     * @var string
     */
    public $secondaryVpcId;

    /**
     * @var int
     */
    public $serverCount;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $sitePairType;

    /**
     * @var statistics
     */
    public $statistics;

    /**
     * @var string
     */
    public $upgradeStatus;

    /**
     * @var string
     */
    public $version;
    protected $_name = [
        'allowActions' => 'AllowActions',
        'createTime' => 'CreateTime',
        'createdTime' => 'CreatedTime',
        'organizationId' => 'OrganizationId',
        'primaryCloudId' => 'PrimaryCloudId',
        'primaryRegionId' => 'PrimaryRegionId',
        'primarySiteInfo' => 'PrimarySiteInfo',
        'primarySiteName' => 'PrimarySiteName',
        'primarySiteType' => 'PrimarySiteType',
        'primaryVpcId' => 'PrimaryVpcId',
        'replicationType' => 'ReplicationType',
        'resourceGroupId' => 'ResourceGroupId',
        'secondaryCloudId' => 'SecondaryCloudId',
        'secondaryRegionId' => 'SecondaryRegionId',
        'secondarySiteInfo' => 'SecondarySiteInfo',
        'secondarySiteName' => 'SecondarySiteName',
        'secondarySiteType' => 'SecondarySiteType',
        'secondaryVpcId' => 'SecondaryVpcId',
        'serverCount' => 'ServerCount',
        'sitePairId' => 'SitePairId',
        'sitePairType' => 'SitePairType',
        'statistics' => 'Statistics',
        'upgradeStatus' => 'UpgradeStatus',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (\is_array($this->allowActions)) {
            Model::validateArray($this->allowActions);
        }
        if (null !== $this->primarySiteInfo) {
            $this->primarySiteInfo->validate();
        }
        if (null !== $this->secondarySiteInfo) {
            $this->secondarySiteInfo->validate();
        }
        if (null !== $this->statistics) {
            $this->statistics->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowActions) {
            if (\is_array($this->allowActions)) {
                $res['AllowActions'] = [];
                $n1 = 0;
                foreach ($this->allowActions as $item1) {
                    $res['AllowActions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->organizationId) {
            $res['OrganizationId'] = $this->organizationId;
        }

        if (null !== $this->primaryCloudId) {
            $res['PrimaryCloudId'] = $this->primaryCloudId;
        }

        if (null !== $this->primaryRegionId) {
            $res['PrimaryRegionId'] = $this->primaryRegionId;
        }

        if (null !== $this->primarySiteInfo) {
            $res['PrimarySiteInfo'] = null !== $this->primarySiteInfo ? $this->primarySiteInfo->toArray($noStream) : $this->primarySiteInfo;
        }

        if (null !== $this->primarySiteName) {
            $res['PrimarySiteName'] = $this->primarySiteName;
        }

        if (null !== $this->primarySiteType) {
            $res['PrimarySiteType'] = $this->primarySiteType;
        }

        if (null !== $this->primaryVpcId) {
            $res['PrimaryVpcId'] = $this->primaryVpcId;
        }

        if (null !== $this->replicationType) {
            $res['ReplicationType'] = $this->replicationType;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->secondaryCloudId) {
            $res['SecondaryCloudId'] = $this->secondaryCloudId;
        }

        if (null !== $this->secondaryRegionId) {
            $res['SecondaryRegionId'] = $this->secondaryRegionId;
        }

        if (null !== $this->secondarySiteInfo) {
            $res['SecondarySiteInfo'] = null !== $this->secondarySiteInfo ? $this->secondarySiteInfo->toArray($noStream) : $this->secondarySiteInfo;
        }

        if (null !== $this->secondarySiteName) {
            $res['SecondarySiteName'] = $this->secondarySiteName;
        }

        if (null !== $this->secondarySiteType) {
            $res['SecondarySiteType'] = $this->secondarySiteType;
        }

        if (null !== $this->secondaryVpcId) {
            $res['SecondaryVpcId'] = $this->secondaryVpcId;
        }

        if (null !== $this->serverCount) {
            $res['ServerCount'] = $this->serverCount;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->sitePairType) {
            $res['SitePairType'] = $this->sitePairType;
        }

        if (null !== $this->statistics) {
            $res['Statistics'] = null !== $this->statistics ? $this->statistics->toArray($noStream) : $this->statistics;
        }

        if (null !== $this->upgradeStatus) {
            $res['UpgradeStatus'] = $this->upgradeStatus;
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
        if (isset($map['AllowActions'])) {
            if (!empty($map['AllowActions'])) {
                $model->allowActions = [];
                $n1 = 0;
                foreach ($map['AllowActions'] as $item1) {
                    $model->allowActions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['OrganizationId'])) {
            $model->organizationId = $map['OrganizationId'];
        }

        if (isset($map['PrimaryCloudId'])) {
            $model->primaryCloudId = $map['PrimaryCloudId'];
        }

        if (isset($map['PrimaryRegionId'])) {
            $model->primaryRegionId = $map['PrimaryRegionId'];
        }

        if (isset($map['PrimarySiteInfo'])) {
            $model->primarySiteInfo = primarySiteInfo::fromMap($map['PrimarySiteInfo']);
        }

        if (isset($map['PrimarySiteName'])) {
            $model->primarySiteName = $map['PrimarySiteName'];
        }

        if (isset($map['PrimarySiteType'])) {
            $model->primarySiteType = $map['PrimarySiteType'];
        }

        if (isset($map['PrimaryVpcId'])) {
            $model->primaryVpcId = $map['PrimaryVpcId'];
        }

        if (isset($map['ReplicationType'])) {
            $model->replicationType = $map['ReplicationType'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['SecondaryCloudId'])) {
            $model->secondaryCloudId = $map['SecondaryCloudId'];
        }

        if (isset($map['SecondaryRegionId'])) {
            $model->secondaryRegionId = $map['SecondaryRegionId'];
        }

        if (isset($map['SecondarySiteInfo'])) {
            $model->secondarySiteInfo = secondarySiteInfo::fromMap($map['SecondarySiteInfo']);
        }

        if (isset($map['SecondarySiteName'])) {
            $model->secondarySiteName = $map['SecondarySiteName'];
        }

        if (isset($map['SecondarySiteType'])) {
            $model->secondarySiteType = $map['SecondarySiteType'];
        }

        if (isset($map['SecondaryVpcId'])) {
            $model->secondaryVpcId = $map['SecondaryVpcId'];
        }

        if (isset($map['ServerCount'])) {
            $model->serverCount = $map['ServerCount'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SitePairType'])) {
            $model->sitePairType = $map['SitePairType'];
        }

        if (isset($map['Statistics'])) {
            $model->statistics = statistics::fromMap($map['Statistics']);
        }

        if (isset($map['UpgradeStatus'])) {
            $model->upgradeStatus = $map['UpgradeStatus'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
