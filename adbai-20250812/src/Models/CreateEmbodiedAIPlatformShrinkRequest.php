<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ADBAI\V20250812\Models;

use AlibabaCloud\Dara\Model;

class CreateEmbodiedAIPlatformShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var int
     */
    public $deviceCount;

    /**
     * @var bool
     */
    public $enableLakeCache;

    /**
     * @var int
     */
    public $lakeCacheCapacityTB;

    /**
     * @var string
     */
    public $platformName;

    /**
     * @var string
     */
    public $rayConfigShrink;

    /**
     * @var string
     */
    public $rayTrainConfigShrink;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $webserverSpecName;
    protected $_name = [
        'DBClusterId' => 'DBClusterId',
        'deviceCount' => 'DeviceCount',
        'enableLakeCache' => 'EnableLakeCache',
        'lakeCacheCapacityTB' => 'LakeCacheCapacityTB',
        'platformName' => 'PlatformName',
        'rayConfigShrink' => 'RayConfig',
        'rayTrainConfigShrink' => 'RayTrainConfig',
        'regionId' => 'RegionId',
        'webserverSpecName' => 'WebserverSpecName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->deviceCount) {
            $res['DeviceCount'] = $this->deviceCount;
        }

        if (null !== $this->enableLakeCache) {
            $res['EnableLakeCache'] = $this->enableLakeCache;
        }

        if (null !== $this->lakeCacheCapacityTB) {
            $res['LakeCacheCapacityTB'] = $this->lakeCacheCapacityTB;
        }

        if (null !== $this->platformName) {
            $res['PlatformName'] = $this->platformName;
        }

        if (null !== $this->rayConfigShrink) {
            $res['RayConfig'] = $this->rayConfigShrink;
        }

        if (null !== $this->rayTrainConfigShrink) {
            $res['RayTrainConfig'] = $this->rayTrainConfigShrink;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->webserverSpecName) {
            $res['WebserverSpecName'] = $this->webserverSpecName;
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
        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['DeviceCount'])) {
            $model->deviceCount = $map['DeviceCount'];
        }

        if (isset($map['EnableLakeCache'])) {
            $model->enableLakeCache = $map['EnableLakeCache'];
        }

        if (isset($map['LakeCacheCapacityTB'])) {
            $model->lakeCacheCapacityTB = $map['LakeCacheCapacityTB'];
        }

        if (isset($map['PlatformName'])) {
            $model->platformName = $map['PlatformName'];
        }

        if (isset($map['RayConfig'])) {
            $model->rayConfigShrink = $map['RayConfig'];
        }

        if (isset($map['RayTrainConfig'])) {
            $model->rayTrainConfigShrink = $map['RayTrainConfig'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['WebserverSpecName'])) {
            $model->webserverSpecName = $map['WebserverSpecName'];
        }

        return $model;
    }
}
