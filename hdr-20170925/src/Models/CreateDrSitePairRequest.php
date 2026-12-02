<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class CreateDrSitePairRequest extends Model
{
    /**
     * @var bool
     */
    public $autoCreateDrVpc;

    /**
     * @var string
     */
    public $primarySiteCloudId;

    /**
     * @var string
     */
    public $primarySiteName;

    /**
     * @var string
     */
    public $primarySiteRegionId;

    /**
     * @var string
     */
    public $primarySiteType;

    /**
     * @var string
     */
    public $primarySiteVpcId;

    /**
     * @var string
     */
    public $primarySiteZoneId;

    /**
     * @var string
     */
    public $replicationType;

    /**
     * @var string
     */
    public $secondarySiteCloudId;

    /**
     * @var string
     */
    public $secondarySiteName;

    /**
     * @var string
     */
    public $secondarySiteRegionId;

    /**
     * @var string
     */
    public $secondarySiteType;

    /**
     * @var string
     */
    public $secondarySiteVpcId;

    /**
     * @var string
     */
    public $secondarySiteZoneId;

    /**
     * @var string
     */
    public $sitePairType;
    protected $_name = [
        'autoCreateDrVpc' => 'AutoCreateDrVpc',
        'primarySiteCloudId' => 'PrimarySiteCloudId',
        'primarySiteName' => 'PrimarySiteName',
        'primarySiteRegionId' => 'PrimarySiteRegionId',
        'primarySiteType' => 'PrimarySiteType',
        'primarySiteVpcId' => 'PrimarySiteVpcId',
        'primarySiteZoneId' => 'PrimarySiteZoneId',
        'replicationType' => 'ReplicationType',
        'secondarySiteCloudId' => 'SecondarySiteCloudId',
        'secondarySiteName' => 'SecondarySiteName',
        'secondarySiteRegionId' => 'SecondarySiteRegionId',
        'secondarySiteType' => 'SecondarySiteType',
        'secondarySiteVpcId' => 'SecondarySiteVpcId',
        'secondarySiteZoneId' => 'SecondarySiteZoneId',
        'sitePairType' => 'SitePairType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoCreateDrVpc) {
            $res['AutoCreateDrVpc'] = $this->autoCreateDrVpc;
        }

        if (null !== $this->primarySiteCloudId) {
            $res['PrimarySiteCloudId'] = $this->primarySiteCloudId;
        }

        if (null !== $this->primarySiteName) {
            $res['PrimarySiteName'] = $this->primarySiteName;
        }

        if (null !== $this->primarySiteRegionId) {
            $res['PrimarySiteRegionId'] = $this->primarySiteRegionId;
        }

        if (null !== $this->primarySiteType) {
            $res['PrimarySiteType'] = $this->primarySiteType;
        }

        if (null !== $this->primarySiteVpcId) {
            $res['PrimarySiteVpcId'] = $this->primarySiteVpcId;
        }

        if (null !== $this->primarySiteZoneId) {
            $res['PrimarySiteZoneId'] = $this->primarySiteZoneId;
        }

        if (null !== $this->replicationType) {
            $res['ReplicationType'] = $this->replicationType;
        }

        if (null !== $this->secondarySiteCloudId) {
            $res['SecondarySiteCloudId'] = $this->secondarySiteCloudId;
        }

        if (null !== $this->secondarySiteName) {
            $res['SecondarySiteName'] = $this->secondarySiteName;
        }

        if (null !== $this->secondarySiteRegionId) {
            $res['SecondarySiteRegionId'] = $this->secondarySiteRegionId;
        }

        if (null !== $this->secondarySiteType) {
            $res['SecondarySiteType'] = $this->secondarySiteType;
        }

        if (null !== $this->secondarySiteVpcId) {
            $res['SecondarySiteVpcId'] = $this->secondarySiteVpcId;
        }

        if (null !== $this->secondarySiteZoneId) {
            $res['SecondarySiteZoneId'] = $this->secondarySiteZoneId;
        }

        if (null !== $this->sitePairType) {
            $res['SitePairType'] = $this->sitePairType;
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
        if (isset($map['AutoCreateDrVpc'])) {
            $model->autoCreateDrVpc = $map['AutoCreateDrVpc'];
        }

        if (isset($map['PrimarySiteCloudId'])) {
            $model->primarySiteCloudId = $map['PrimarySiteCloudId'];
        }

        if (isset($map['PrimarySiteName'])) {
            $model->primarySiteName = $map['PrimarySiteName'];
        }

        if (isset($map['PrimarySiteRegionId'])) {
            $model->primarySiteRegionId = $map['PrimarySiteRegionId'];
        }

        if (isset($map['PrimarySiteType'])) {
            $model->primarySiteType = $map['PrimarySiteType'];
        }

        if (isset($map['PrimarySiteVpcId'])) {
            $model->primarySiteVpcId = $map['PrimarySiteVpcId'];
        }

        if (isset($map['PrimarySiteZoneId'])) {
            $model->primarySiteZoneId = $map['PrimarySiteZoneId'];
        }

        if (isset($map['ReplicationType'])) {
            $model->replicationType = $map['ReplicationType'];
        }

        if (isset($map['SecondarySiteCloudId'])) {
            $model->secondarySiteCloudId = $map['SecondarySiteCloudId'];
        }

        if (isset($map['SecondarySiteName'])) {
            $model->secondarySiteName = $map['SecondarySiteName'];
        }

        if (isset($map['SecondarySiteRegionId'])) {
            $model->secondarySiteRegionId = $map['SecondarySiteRegionId'];
        }

        if (isset($map['SecondarySiteType'])) {
            $model->secondarySiteType = $map['SecondarySiteType'];
        }

        if (isset($map['SecondarySiteVpcId'])) {
            $model->secondarySiteVpcId = $map['SecondarySiteVpcId'];
        }

        if (isset($map['SecondarySiteZoneId'])) {
            $model->secondarySiteZoneId = $map['SecondarySiteZoneId'];
        }

        if (isset($map['SitePairType'])) {
            $model->sitePairType = $map['SitePairType'];
        }

        return $model;
    }
}
