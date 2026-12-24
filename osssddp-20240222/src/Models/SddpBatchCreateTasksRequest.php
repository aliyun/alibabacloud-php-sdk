<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models;

use AlibabaCloud\Dara\Model;

class SddpBatchCreateTasksRequest extends Model
{
    /**
     * @var string
     */
    public $bucketList;

    /**
     * @var string
     */
    public $bucketRegionId;

    /**
     * @var int
     */
    public $concurrency;

    /**
     * @var bool
     */
    public $incrementScan;

    /**
     * @var bool
     */
    public $instantlyScan;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $scanPeriodConfig;

    /**
     * @var string
     */
    public $unStructIdentifyRange;
    protected $_name = [
        'bucketList' => 'BucketList',
        'bucketRegionId' => 'BucketRegionId',
        'concurrency' => 'Concurrency',
        'incrementScan' => 'IncrementScan',
        'instantlyScan' => 'InstantlyScan',
        'lang' => 'Lang',
        'scanPeriodConfig' => 'ScanPeriodConfig',
        'unStructIdentifyRange' => 'UnStructIdentifyRange',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bucketList) {
            $res['BucketList'] = $this->bucketList;
        }

        if (null !== $this->bucketRegionId) {
            $res['BucketRegionId'] = $this->bucketRegionId;
        }

        if (null !== $this->concurrency) {
            $res['Concurrency'] = $this->concurrency;
        }

        if (null !== $this->incrementScan) {
            $res['IncrementScan'] = $this->incrementScan;
        }

        if (null !== $this->instantlyScan) {
            $res['InstantlyScan'] = $this->instantlyScan;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->scanPeriodConfig) {
            $res['ScanPeriodConfig'] = $this->scanPeriodConfig;
        }

        if (null !== $this->unStructIdentifyRange) {
            $res['UnStructIdentifyRange'] = $this->unStructIdentifyRange;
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
        if (isset($map['BucketList'])) {
            $model->bucketList = $map['BucketList'];
        }

        if (isset($map['BucketRegionId'])) {
            $model->bucketRegionId = $map['BucketRegionId'];
        }

        if (isset($map['Concurrency'])) {
            $model->concurrency = $map['Concurrency'];
        }

        if (isset($map['IncrementScan'])) {
            $model->incrementScan = $map['IncrementScan'];
        }

        if (isset($map['InstantlyScan'])) {
            $model->instantlyScan = $map['InstantlyScan'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['ScanPeriodConfig'])) {
            $model->scanPeriodConfig = $map['ScanPeriodConfig'];
        }

        if (isset($map['UnStructIdentifyRange'])) {
            $model->unStructIdentifyRange = $map['UnStructIdentifyRange'];
        }

        return $model;
    }
}
