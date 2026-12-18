<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ebs\V20210730\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ebs\V20210730\Models\CreateDiskPoolRequest\tag;

class CreateDiskPoolRequest extends Model
{
    /**
     * @var int
     */
    public $capacityGb;

    /**
     * @var string
     */
    public $clientToken;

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
    public $paymentType;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var tag[]
     */
    public $tag;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'capacityGb' => 'CapacityGb',
        'clientToken' => 'ClientToken',
        'diskPoolName' => 'DiskPoolName',
        'enableAutoExpand' => 'EnableAutoExpand',
        'expandTargetThreshold' => 'ExpandTargetThreshold',
        'expandTriggerFreeThreshold' => 'ExpandTriggerFreeThreshold',
        'paymentType' => 'PaymentType',
        'regionId' => 'RegionId',
        'resourceGroupId' => 'ResourceGroupId',
        'tag' => 'Tag',
        'type' => 'Type',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (\is_array($this->tag)) {
            Model::validateArray($this->tag);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->capacityGb) {
            $res['CapacityGb'] = $this->capacityGb;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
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

        if (null !== $this->paymentType) {
            $res['PaymentType'] = $this->paymentType;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->tag) {
            if (\is_array($this->tag)) {
                $res['Tag'] = [];
                $n1 = 0;
                foreach ($this->tag as $item1) {
                    $res['Tag'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['CapacityGb'])) {
            $model->capacityGb = $map['CapacityGb'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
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

        if (isset($map['PaymentType'])) {
            $model->paymentType = $map['PaymentType'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['Tag'])) {
            if (!empty($map['Tag'])) {
                $model->tag = [];
                $n1 = 0;
                foreach ($map['Tag'] as $item1) {
                    $model->tag[$n1] = tag::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
