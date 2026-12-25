<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20211001\Models;

use AlibabaCloud\Dara\Model;

class ModifyLogAutoScalePolicyRequest extends Model
{
    /**
     * @var bool
     */
    public $expandEnabled;

    /**
     * @var float
     */
    public $expandMaxCapacityTB;

    /**
     * @var float
     */
    public $expandStepTB;

    /**
     * @var int
     */
    public $expandThresholdPercent;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $resourceManagerResourceGroupId;
    protected $_name = [
        'expandEnabled' => 'ExpandEnabled',
        'expandMaxCapacityTB' => 'ExpandMaxCapacityTB',
        'expandStepTB' => 'ExpandStepTB',
        'expandThresholdPercent' => 'ExpandThresholdPercent',
        'instanceId' => 'InstanceId',
        'regionId' => 'RegionId',
        'resourceManagerResourceGroupId' => 'ResourceManagerResourceGroupId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expandEnabled) {
            $res['ExpandEnabled'] = $this->expandEnabled;
        }

        if (null !== $this->expandMaxCapacityTB) {
            $res['ExpandMaxCapacityTB'] = $this->expandMaxCapacityTB;
        }

        if (null !== $this->expandStepTB) {
            $res['ExpandStepTB'] = $this->expandStepTB;
        }

        if (null !== $this->expandThresholdPercent) {
            $res['ExpandThresholdPercent'] = $this->expandThresholdPercent;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resourceManagerResourceGroupId) {
            $res['ResourceManagerResourceGroupId'] = $this->resourceManagerResourceGroupId;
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
        if (isset($map['ExpandEnabled'])) {
            $model->expandEnabled = $map['ExpandEnabled'];
        }

        if (isset($map['ExpandMaxCapacityTB'])) {
            $model->expandMaxCapacityTB = $map['ExpandMaxCapacityTB'];
        }

        if (isset($map['ExpandStepTB'])) {
            $model->expandStepTB = $map['ExpandStepTB'];
        }

        if (isset($map['ExpandThresholdPercent'])) {
            $model->expandThresholdPercent = $map['ExpandThresholdPercent'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResourceManagerResourceGroupId'])) {
            $model->resourceManagerResourceGroupId = $map['ResourceManagerResourceGroupId'];
        }

        return $model;
    }
}
