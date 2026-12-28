<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeSnapshotWarmupsResponseBody;

use AlibabaCloud\Dara\Model;

class snapshotWarmups extends Model
{
    /**
     * @var int
     */
    public $availablePerformancePreservedCount;

    /**
     * @var string
     */
    public $disabledTime;

    /**
     * @var string
     */
    public $disablingTime;

    /**
     * @var string
     */
    public $enabledTime;

    /**
     * @var string
     */
    public $enablingTime;

    /**
     * @var int
     */
    public $maxConcurrencyCreateDiskCount;

    /**
     * @var int
     */
    public $retentionHours;

    /**
     * @var string
     */
    public $snapshotId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'availablePerformancePreservedCount' => 'AvailablePerformancePreservedCount',
        'disabledTime' => 'DisabledTime',
        'disablingTime' => 'DisablingTime',
        'enabledTime' => 'EnabledTime',
        'enablingTime' => 'EnablingTime',
        'maxConcurrencyCreateDiskCount' => 'MaxConcurrencyCreateDiskCount',
        'retentionHours' => 'RetentionHours',
        'snapshotId' => 'SnapshotId',
        'status' => 'Status',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availablePerformancePreservedCount) {
            $res['AvailablePerformancePreservedCount'] = $this->availablePerformancePreservedCount;
        }

        if (null !== $this->disabledTime) {
            $res['DisabledTime'] = $this->disabledTime;
        }

        if (null !== $this->disablingTime) {
            $res['DisablingTime'] = $this->disablingTime;
        }

        if (null !== $this->enabledTime) {
            $res['EnabledTime'] = $this->enabledTime;
        }

        if (null !== $this->enablingTime) {
            $res['EnablingTime'] = $this->enablingTime;
        }

        if (null !== $this->maxConcurrencyCreateDiskCount) {
            $res['MaxConcurrencyCreateDiskCount'] = $this->maxConcurrencyCreateDiskCount;
        }

        if (null !== $this->retentionHours) {
            $res['RetentionHours'] = $this->retentionHours;
        }

        if (null !== $this->snapshotId) {
            $res['SnapshotId'] = $this->snapshotId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['AvailablePerformancePreservedCount'])) {
            $model->availablePerformancePreservedCount = $map['AvailablePerformancePreservedCount'];
        }

        if (isset($map['DisabledTime'])) {
            $model->disabledTime = $map['DisabledTime'];
        }

        if (isset($map['DisablingTime'])) {
            $model->disablingTime = $map['DisablingTime'];
        }

        if (isset($map['EnabledTime'])) {
            $model->enabledTime = $map['EnabledTime'];
        }

        if (isset($map['EnablingTime'])) {
            $model->enablingTime = $map['EnablingTime'];
        }

        if (isset($map['MaxConcurrencyCreateDiskCount'])) {
            $model->maxConcurrencyCreateDiskCount = $map['MaxConcurrencyCreateDiskCount'];
        }

        if (isset($map['RetentionHours'])) {
            $model->retentionHours = $map['RetentionHours'];
        }

        if (isset($map['SnapshotId'])) {
            $model->snapshotId = $map['SnapshotId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
