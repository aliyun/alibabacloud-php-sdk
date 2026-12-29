<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ebs\V20210730\Models;

use AlibabaCloud\Dara\Model;

class ModifyDiskPoolAttributeRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $diskPoolId;

    /**
     * @var string
     */
    public $diskPoolName;

    /**
     * @var bool
     */
    public $enableAutoExpand;

    /**
     * @var float
     */
    public $expandTargetThreshold;

    /**
     * @var float
     */
    public $expandTriggerFreeThreshold;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'diskPoolId' => 'DiskPoolId',
        'diskPoolName' => 'DiskPoolName',
        'enableAutoExpand' => 'EnableAutoExpand',
        'expandTargetThreshold' => 'ExpandTargetThreshold',
        'expandTriggerFreeThreshold' => 'ExpandTriggerFreeThreshold',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->diskPoolId) {
            $res['DiskPoolId'] = $this->diskPoolId;
        }

        if (null !== $this->diskPoolName) {
            $res['DiskPoolName'] = $this->diskPoolName;
        }

        if (null !== $this->enableAutoExpand) {
            $res['EnableAutoExpand'] = $this->enableAutoExpand;
        }

        if (null !== $this->expandTargetThreshold) {
            $res['ExpandTargetThreshold'] = $this->expandTargetThreshold;
        }

        if (null !== $this->expandTriggerFreeThreshold) {
            $res['ExpandTriggerFreeThreshold'] = $this->expandTriggerFreeThreshold;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DiskPoolId'])) {
            $model->diskPoolId = $map['DiskPoolId'];
        }

        if (isset($map['DiskPoolName'])) {
            $model->diskPoolName = $map['DiskPoolName'];
        }

        if (isset($map['EnableAutoExpand'])) {
            $model->enableAutoExpand = $map['EnableAutoExpand'];
        }

        if (isset($map['ExpandTargetThreshold'])) {
            $model->expandTargetThreshold = $map['ExpandTargetThreshold'];
        }

        if (isset($map['ExpandTriggerFreeThreshold'])) {
            $model->expandTriggerFreeThreshold = $map['ExpandTriggerFreeThreshold'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
