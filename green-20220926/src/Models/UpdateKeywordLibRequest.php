<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Green\V20220926\Models;

use AlibabaCloud\Dara\Model;

class UpdateKeywordLibRequest extends Model
{
    /**
     * @var bool
     */
    public $distanceEnabled;

    /**
     * @var int
     */
    public $distanceValue;

    /**
     * @var string
     */
    public $libId;

    /**
     * @var string
     */
    public $libName;

    /**
     * @var string
     */
    public $matchMode;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $tenantCode;
    protected $_name = [
        'distanceEnabled' => 'DistanceEnabled',
        'distanceValue' => 'DistanceValue',
        'libId' => 'LibId',
        'libName' => 'LibName',
        'matchMode' => 'MatchMode',
        'regionId' => 'RegionId',
        'tenantCode' => 'TenantCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->distanceEnabled) {
            $res['DistanceEnabled'] = $this->distanceEnabled;
        }

        if (null !== $this->distanceValue) {
            $res['DistanceValue'] = $this->distanceValue;
        }

        if (null !== $this->libId) {
            $res['LibId'] = $this->libId;
        }

        if (null !== $this->libName) {
            $res['LibName'] = $this->libName;
        }

        if (null !== $this->matchMode) {
            $res['MatchMode'] = $this->matchMode;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->tenantCode) {
            $res['TenantCode'] = $this->tenantCode;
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
        if (isset($map['DistanceEnabled'])) {
            $model->distanceEnabled = $map['DistanceEnabled'];
        }

        if (isset($map['DistanceValue'])) {
            $model->distanceValue = $map['DistanceValue'];
        }

        if (isset($map['LibId'])) {
            $model->libId = $map['LibId'];
        }

        if (isset($map['LibName'])) {
            $model->libName = $map['LibName'];
        }

        if (isset($map['MatchMode'])) {
            $model->matchMode = $map['MatchMode'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['TenantCode'])) {
            $model->tenantCode = $map['TenantCode'];
        }

        return $model;
    }
}
