<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeZoneMappingsResponseBody\zoneMappings;

use AlibabaCloud\Dara\Model;

class zoneMapping extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $primaryInfrastructureId;

    /**
     * @var string
     */
    public $primaryRegionId;

    /**
     * @var string
     */
    public $primaryZoneId;

    /**
     * @var string
     */
    public $primaryZoneName;

    /**
     * @var string
     */
    public $secondaryInfrastructureId;

    /**
     * @var string
     */
    public $secondaryRegionId;

    /**
     * @var string
     */
    public $secondaryZoneId;

    /**
     * @var string
     */
    public $secondaryZoneName;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var bool
     */
    public $willCreate;

    /**
     * @var string
     */
    public $zoneMappingId;
    protected $_name = [
        'createTime' => 'CreateTime',
        'primaryInfrastructureId' => 'PrimaryInfrastructureId',
        'primaryRegionId' => 'PrimaryRegionId',
        'primaryZoneId' => 'PrimaryZoneId',
        'primaryZoneName' => 'PrimaryZoneName',
        'secondaryInfrastructureId' => 'SecondaryInfrastructureId',
        'secondaryRegionId' => 'SecondaryRegionId',
        'secondaryZoneId' => 'SecondaryZoneId',
        'secondaryZoneName' => 'SecondaryZoneName',
        'sitePairId' => 'SitePairId',
        'willCreate' => 'WillCreate',
        'zoneMappingId' => 'ZoneMappingId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->primaryInfrastructureId) {
            $res['PrimaryInfrastructureId'] = $this->primaryInfrastructureId;
        }

        if (null !== $this->primaryRegionId) {
            $res['PrimaryRegionId'] = $this->primaryRegionId;
        }

        if (null !== $this->primaryZoneId) {
            $res['PrimaryZoneId'] = $this->primaryZoneId;
        }

        if (null !== $this->primaryZoneName) {
            $res['PrimaryZoneName'] = $this->primaryZoneName;
        }

        if (null !== $this->secondaryInfrastructureId) {
            $res['SecondaryInfrastructureId'] = $this->secondaryInfrastructureId;
        }

        if (null !== $this->secondaryRegionId) {
            $res['SecondaryRegionId'] = $this->secondaryRegionId;
        }

        if (null !== $this->secondaryZoneId) {
            $res['SecondaryZoneId'] = $this->secondaryZoneId;
        }

        if (null !== $this->secondaryZoneName) {
            $res['SecondaryZoneName'] = $this->secondaryZoneName;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->willCreate) {
            $res['WillCreate'] = $this->willCreate;
        }

        if (null !== $this->zoneMappingId) {
            $res['ZoneMappingId'] = $this->zoneMappingId;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['PrimaryInfrastructureId'])) {
            $model->primaryInfrastructureId = $map['PrimaryInfrastructureId'];
        }

        if (isset($map['PrimaryRegionId'])) {
            $model->primaryRegionId = $map['PrimaryRegionId'];
        }

        if (isset($map['PrimaryZoneId'])) {
            $model->primaryZoneId = $map['PrimaryZoneId'];
        }

        if (isset($map['PrimaryZoneName'])) {
            $model->primaryZoneName = $map['PrimaryZoneName'];
        }

        if (isset($map['SecondaryInfrastructureId'])) {
            $model->secondaryInfrastructureId = $map['SecondaryInfrastructureId'];
        }

        if (isset($map['SecondaryRegionId'])) {
            $model->secondaryRegionId = $map['SecondaryRegionId'];
        }

        if (isset($map['SecondaryZoneId'])) {
            $model->secondaryZoneId = $map['SecondaryZoneId'];
        }

        if (isset($map['SecondaryZoneName'])) {
            $model->secondaryZoneName = $map['SecondaryZoneName'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['WillCreate'])) {
            $model->willCreate = $map['WillCreate'];
        }

        if (isset($map['ZoneMappingId'])) {
            $model->zoneMappingId = $map['ZoneMappingId'];
        }

        return $model;
    }
}
