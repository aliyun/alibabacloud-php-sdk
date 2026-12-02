<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairsResponseBody\sitePairs;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairsResponseBody\sitePairs\sitePair\replicationStatistics;

class sitePair extends Model
{
    /**
     * @var string
     */
    public $cloudSiteName;

    /**
     * @var int
     */
    public $createdTime;

    /**
     * @var string
     */
    public $localSiteName;

    /**
     * @var string
     */
    public $primarySiteId;

    /**
     * @var string
     */
    public $primarySiteName;

    /**
     * @var replicationStatistics
     */
    public $replicationStatistics;

    /**
     * @var string
     */
    public $secondarySiteId;

    /**
     * @var string
     */
    public $secondarySiteName;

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
     * @var string
     */
    public $version;
    protected $_name = [
        'cloudSiteName' => 'CloudSiteName',
        'createdTime' => 'CreatedTime',
        'localSiteName' => 'LocalSiteName',
        'primarySiteId' => 'PrimarySiteId',
        'primarySiteName' => 'PrimarySiteName',
        'replicationStatistics' => 'ReplicationStatistics',
        'secondarySiteId' => 'SecondarySiteId',
        'secondarySiteName' => 'SecondarySiteName',
        'serverCount' => 'ServerCount',
        'sitePairId' => 'SitePairId',
        'sitePairType' => 'SitePairType',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (null !== $this->replicationStatistics) {
            $this->replicationStatistics->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloudSiteName) {
            $res['CloudSiteName'] = $this->cloudSiteName;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->localSiteName) {
            $res['LocalSiteName'] = $this->localSiteName;
        }

        if (null !== $this->primarySiteId) {
            $res['PrimarySiteId'] = $this->primarySiteId;
        }

        if (null !== $this->primarySiteName) {
            $res['PrimarySiteName'] = $this->primarySiteName;
        }

        if (null !== $this->replicationStatistics) {
            $res['ReplicationStatistics'] = null !== $this->replicationStatistics ? $this->replicationStatistics->toArray($noStream) : $this->replicationStatistics;
        }

        if (null !== $this->secondarySiteId) {
            $res['SecondarySiteId'] = $this->secondarySiteId;
        }

        if (null !== $this->secondarySiteName) {
            $res['SecondarySiteName'] = $this->secondarySiteName;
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
        if (isset($map['CloudSiteName'])) {
            $model->cloudSiteName = $map['CloudSiteName'];
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['LocalSiteName'])) {
            $model->localSiteName = $map['LocalSiteName'];
        }

        if (isset($map['PrimarySiteId'])) {
            $model->primarySiteId = $map['PrimarySiteId'];
        }

        if (isset($map['PrimarySiteName'])) {
            $model->primarySiteName = $map['PrimarySiteName'];
        }

        if (isset($map['ReplicationStatistics'])) {
            $model->replicationStatistics = replicationStatistics::fromMap($map['ReplicationStatistics']);
        }

        if (isset($map['SecondarySiteId'])) {
            $model->secondarySiteId = $map['SecondarySiteId'];
        }

        if (isset($map['SecondarySiteName'])) {
            $model->secondarySiteName = $map['SecondarySiteName'];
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

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
