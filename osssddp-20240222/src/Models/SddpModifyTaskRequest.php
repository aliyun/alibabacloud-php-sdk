<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models;

use AlibabaCloud\Dara\Model;

class SddpModifyTaskRequest extends Model
{
    /**
     * @var string
     */
    public $bucketName;

    /**
     * @var string
     */
    public $bucketRegionId;

    /**
     * @var int
     */
    public $concurrency;

    /**
     * @var int
     */
    public $id;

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
        'bucketName' => 'BucketName',
        'bucketRegionId' => 'BucketRegionId',
        'concurrency' => 'Concurrency',
        'id' => 'Id',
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
        if (null !== $this->bucketName) {
            $res['BucketName'] = $this->bucketName;
        }

        if (null !== $this->bucketRegionId) {
            $res['BucketRegionId'] = $this->bucketRegionId;
        }

        if (null !== $this->concurrency) {
            $res['Concurrency'] = $this->concurrency;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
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
        if (isset($map['BucketName'])) {
            $model->bucketName = $map['BucketName'];
        }

        if (isset($map['BucketRegionId'])) {
            $model->bucketRegionId = $map['BucketRegionId'];
        }

        if (isset($map['Concurrency'])) {
            $model->concurrency = $map['Concurrency'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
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
