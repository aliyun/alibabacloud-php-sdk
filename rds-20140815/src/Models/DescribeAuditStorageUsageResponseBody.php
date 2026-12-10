<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class DescribeAuditStorageUsageResponseBody extends Model
{
    /**
     * @var bool
     */
    public $billable;

    /**
     * @var int
     */
    public $billableStorageBytes;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var int
     */
    public $hourEndUtc;

    /**
     * @var int
     */
    public $hourStartUtc;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $sampleFinishedAtUtc;

    /**
     * @var int
     */
    public $sampleStartedAtUtc;

    /**
     * @var int
     */
    public $sealedAtUtc;

    /**
     * @var int
     */
    public $storageBytes;

    /**
     * @var string
     */
    public $usageStatus;
    protected $_name = [
        'billable' => 'Billable',
        'billableStorageBytes' => 'BillableStorageBytes',
        'DBInstanceId' => 'DBInstanceId',
        'hourEndUtc' => 'HourEndUtc',
        'hourStartUtc' => 'HourStartUtc',
        'requestId' => 'RequestId',
        'sampleFinishedAtUtc' => 'SampleFinishedAtUtc',
        'sampleStartedAtUtc' => 'SampleStartedAtUtc',
        'sealedAtUtc' => 'SealedAtUtc',
        'storageBytes' => 'StorageBytes',
        'usageStatus' => 'UsageStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->billable) {
            $res['Billable'] = $this->billable;
        }

        if (null !== $this->billableStorageBytes) {
            $res['BillableStorageBytes'] = $this->billableStorageBytes;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->hourEndUtc) {
            $res['HourEndUtc'] = $this->hourEndUtc;
        }

        if (null !== $this->hourStartUtc) {
            $res['HourStartUtc'] = $this->hourStartUtc;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->sampleFinishedAtUtc) {
            $res['SampleFinishedAtUtc'] = $this->sampleFinishedAtUtc;
        }

        if (null !== $this->sampleStartedAtUtc) {
            $res['SampleStartedAtUtc'] = $this->sampleStartedAtUtc;
        }

        if (null !== $this->sealedAtUtc) {
            $res['SealedAtUtc'] = $this->sealedAtUtc;
        }

        if (null !== $this->storageBytes) {
            $res['StorageBytes'] = $this->storageBytes;
        }

        if (null !== $this->usageStatus) {
            $res['UsageStatus'] = $this->usageStatus;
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
        if (isset($map['Billable'])) {
            $model->billable = $map['Billable'];
        }

        if (isset($map['BillableStorageBytes'])) {
            $model->billableStorageBytes = $map['BillableStorageBytes'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['HourEndUtc'])) {
            $model->hourEndUtc = $map['HourEndUtc'];
        }

        if (isset($map['HourStartUtc'])) {
            $model->hourStartUtc = $map['HourStartUtc'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SampleFinishedAtUtc'])) {
            $model->sampleFinishedAtUtc = $map['SampleFinishedAtUtc'];
        }

        if (isset($map['SampleStartedAtUtc'])) {
            $model->sampleStartedAtUtc = $map['SampleStartedAtUtc'];
        }

        if (isset($map['SealedAtUtc'])) {
            $model->sealedAtUtc = $map['SealedAtUtc'];
        }

        if (isset($map['StorageBytes'])) {
            $model->storageBytes = $map['StorageBytes'];
        }

        if (isset($map['UsageStatus'])) {
            $model->usageStatus = $map['UsageStatus'];
        }

        return $model;
    }
}
