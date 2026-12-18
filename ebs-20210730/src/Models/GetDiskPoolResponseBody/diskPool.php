<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ebs\V20210730\Models\GetDiskPoolResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ebs\V20210730\Models\GetDiskPoolResponseBody\diskPool\tag;

class diskPool extends Model
{
    /**
     * @var string
     */
    public $aliUid;

    /**
     * @var string
     */
    public $autoResizePolicy;

    /**
     * @var float
     */
    public $bpsPerGb;

    /**
     * @var int
     */
    public $capacityGb;

    /**
     * @var int
     */
    public $createAt;

    /**
     * @var int
     */
    public $deleteAt;

    /**
     * @var int
     */
    public $deviceCreatedCount;

    /**
     * @var int
     */
    public $deviceCreatedSizeGb;

    /**
     * @var string
     */
    public $diskCategory;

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
     * @var bool
     */
    public $enableAutoShrink;

    /**
     * @var float
     */
    public $expandTargetThreshold;

    /**
     * @var float
     */
    public $expandTriggerFreeThreshold;

    /**
     * @var int
     */
    public $lastResizeAt;

    /**
     * @var int
     */
    public $modifyAt;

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
     * @var string
     */
    public $status;

    /**
     * @var tag[]
     */
    public $tag;

    /**
     * @var string
     */
    public $type;

    /**
     * @var int
     */
    public $typeChangedAt;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'aliUid' => 'AliUid',
        'autoResizePolicy' => 'AutoResizePolicy',
        'bpsPerGb' => 'BpsPerGb',
        'capacityGb' => 'CapacityGb',
        'createAt' => 'CreateAt',
        'deleteAt' => 'DeleteAt',
        'deviceCreatedCount' => 'DeviceCreatedCount',
        'deviceCreatedSizeGb' => 'DeviceCreatedSizeGb',
        'diskCategory' => 'DiskCategory',
        'diskPoolId' => 'DiskPoolId',
        'diskPoolName' => 'DiskPoolName',
        'enableAutoExpand' => 'EnableAutoExpand',
        'enableAutoShrink' => 'EnableAutoShrink',
        'expandTargetThreshold' => 'ExpandTargetThreshold',
        'expandTriggerFreeThreshold' => 'ExpandTriggerFreeThreshold',
        'lastResizeAt' => 'LastResizeAt',
        'modifyAt' => 'ModifyAt',
        'paymentType' => 'PaymentType',
        'regionId' => 'RegionId',
        'resourceGroupId' => 'ResourceGroupId',
        'status' => 'Status',
        'tag' => 'Tag',
        'type' => 'Type',
        'typeChangedAt' => 'TypeChangedAt',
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
        if (null !== $this->aliUid) {
            $res['AliUid'] = $this->aliUid;
        }

        if (null !== $this->autoResizePolicy) {
            $res['AutoResizePolicy'] = $this->autoResizePolicy;
        }

        if (null !== $this->bpsPerGb) {
            $res['BpsPerGb'] = $this->bpsPerGb;
        }

        if (null !== $this->capacityGb) {
            $res['CapacityGb'] = $this->capacityGb;
        }

        if (null !== $this->createAt) {
            $res['CreateAt'] = $this->createAt;
        }

        if (null !== $this->deleteAt) {
            $res['DeleteAt'] = $this->deleteAt;
        }

        if (null !== $this->deviceCreatedCount) {
            $res['DeviceCreatedCount'] = $this->deviceCreatedCount;
        }

        if (null !== $this->deviceCreatedSizeGb) {
            $res['DeviceCreatedSizeGb'] = $this->deviceCreatedSizeGb;
        }

        if (null !== $this->diskCategory) {
            $res['DiskCategory'] = $this->diskCategory;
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

        if (null !== $this->enableAutoShrink) {
            $res['EnableAutoShrink'] = $this->enableAutoShrink;
        }

        if (null !== $this->expandTargetThreshold) {
            $res['ExpandTargetThreshold'] = $this->expandTargetThreshold;
        }

        if (null !== $this->expandTriggerFreeThreshold) {
            $res['ExpandTriggerFreeThreshold'] = $this->expandTriggerFreeThreshold;
        }

        if (null !== $this->lastResizeAt) {
            $res['LastResizeAt'] = $this->lastResizeAt;
        }

        if (null !== $this->modifyAt) {
            $res['ModifyAt'] = $this->modifyAt;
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

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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

        if (null !== $this->typeChangedAt) {
            $res['TypeChangedAt'] = $this->typeChangedAt;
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
        if (isset($map['AliUid'])) {
            $model->aliUid = $map['AliUid'];
        }

        if (isset($map['AutoResizePolicy'])) {
            $model->autoResizePolicy = $map['AutoResizePolicy'];
        }

        if (isset($map['BpsPerGb'])) {
            $model->bpsPerGb = $map['BpsPerGb'];
        }

        if (isset($map['CapacityGb'])) {
            $model->capacityGb = $map['CapacityGb'];
        }

        if (isset($map['CreateAt'])) {
            $model->createAt = $map['CreateAt'];
        }

        if (isset($map['DeleteAt'])) {
            $model->deleteAt = $map['DeleteAt'];
        }

        if (isset($map['DeviceCreatedCount'])) {
            $model->deviceCreatedCount = $map['DeviceCreatedCount'];
        }

        if (isset($map['DeviceCreatedSizeGb'])) {
            $model->deviceCreatedSizeGb = $map['DeviceCreatedSizeGb'];
        }

        if (isset($map['DiskCategory'])) {
            $model->diskCategory = $map['DiskCategory'];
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

        if (isset($map['EnableAutoShrink'])) {
            $model->enableAutoShrink = $map['EnableAutoShrink'];
        }

        if (isset($map['ExpandTargetThreshold'])) {
            $model->expandTargetThreshold = $map['ExpandTargetThreshold'];
        }

        if (isset($map['ExpandTriggerFreeThreshold'])) {
            $model->expandTriggerFreeThreshold = $map['ExpandTriggerFreeThreshold'];
        }

        if (isset($map['LastResizeAt'])) {
            $model->lastResizeAt = $map['LastResizeAt'];
        }

        if (isset($map['ModifyAt'])) {
            $model->modifyAt = $map['ModifyAt'];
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

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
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

        if (isset($map['TypeChangedAt'])) {
            $model->typeChangedAt = $map['TypeChangedAt'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
