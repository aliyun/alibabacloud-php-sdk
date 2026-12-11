<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class DescribeAuditStoragePriceResponseBody extends Model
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
    public $currency;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var int
     */
    public $estimateHours;

    /**
     * @var string
     */
    public $estimateSource;

    /**
     * @var string
     */
    public $estimatedCost;

    /**
     * @var string
     */
    public $estimatedStorageGB;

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
    public $priceStatus;

    /**
     * @var string
     */
    public $priceUnit;

    /**
     * @var string
     */
    public $regionId;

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
    public $unitPrice;

    /**
     * @var string
     */
    public $usageStatus;
    protected $_name = [
        'billable' => 'Billable',
        'billableStorageBytes' => 'BillableStorageBytes',
        'currency' => 'Currency',
        'DBInstanceId' => 'DBInstanceId',
        'estimateHours' => 'EstimateHours',
        'estimateSource' => 'EstimateSource',
        'estimatedCost' => 'EstimatedCost',
        'estimatedStorageGB' => 'EstimatedStorageGB',
        'hourEndUtc' => 'HourEndUtc',
        'hourStartUtc' => 'HourStartUtc',
        'priceStatus' => 'PriceStatus',
        'priceUnit' => 'PriceUnit',
        'regionId' => 'RegionId',
        'requestId' => 'RequestId',
        'sampleFinishedAtUtc' => 'SampleFinishedAtUtc',
        'sampleStartedAtUtc' => 'SampleStartedAtUtc',
        'sealedAtUtc' => 'SealedAtUtc',
        'storageBytes' => 'StorageBytes',
        'unitPrice' => 'UnitPrice',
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

        if (null !== $this->currency) {
            $res['Currency'] = $this->currency;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->estimateHours) {
            $res['EstimateHours'] = $this->estimateHours;
        }

        if (null !== $this->estimateSource) {
            $res['EstimateSource'] = $this->estimateSource;
        }

        if (null !== $this->estimatedCost) {
            $res['EstimatedCost'] = $this->estimatedCost;
        }

        if (null !== $this->estimatedStorageGB) {
            $res['EstimatedStorageGB'] = $this->estimatedStorageGB;
        }

        if (null !== $this->hourEndUtc) {
            $res['HourEndUtc'] = $this->hourEndUtc;
        }

        if (null !== $this->hourStartUtc) {
            $res['HourStartUtc'] = $this->hourStartUtc;
        }

        if (null !== $this->priceStatus) {
            $res['PriceStatus'] = $this->priceStatus;
        }

        if (null !== $this->priceUnit) {
            $res['PriceUnit'] = $this->priceUnit;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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

        if (null !== $this->unitPrice) {
            $res['UnitPrice'] = $this->unitPrice;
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

        if (isset($map['Currency'])) {
            $model->currency = $map['Currency'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['EstimateHours'])) {
            $model->estimateHours = $map['EstimateHours'];
        }

        if (isset($map['EstimateSource'])) {
            $model->estimateSource = $map['EstimateSource'];
        }

        if (isset($map['EstimatedCost'])) {
            $model->estimatedCost = $map['EstimatedCost'];
        }

        if (isset($map['EstimatedStorageGB'])) {
            $model->estimatedStorageGB = $map['EstimatedStorageGB'];
        }

        if (isset($map['HourEndUtc'])) {
            $model->hourEndUtc = $map['HourEndUtc'];
        }

        if (isset($map['HourStartUtc'])) {
            $model->hourStartUtc = $map['HourStartUtc'];
        }

        if (isset($map['PriceStatus'])) {
            $model->priceStatus = $map['PriceStatus'];
        }

        if (isset($map['PriceUnit'])) {
            $model->priceUnit = $map['PriceUnit'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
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

        if (isset($map['UnitPrice'])) {
            $model->unitPrice = $map['UnitPrice'];
        }

        if (isset($map['UsageStatus'])) {
            $model->usageStatus = $map['UsageStatus'];
        }

        return $model;
    }
}
