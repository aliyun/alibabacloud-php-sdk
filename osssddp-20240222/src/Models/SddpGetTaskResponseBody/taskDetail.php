<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetTaskResponseBody;

use AlibabaCloud\Dara\Model;

class taskDetail extends Model
{
    /**
     * @var int
     */
    public $concurrency;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $id;

    /**
     * @var bool
     */
    public $incrementScan;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var bool
     */
    public $instantlyScan;

    /**
     * @var int
     */
    public $lastEndTime;

    /**
     * @var int
     */
    public $lastFinishTime;

    /**
     * @var int
     */
    public $lastStartTime;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $scanPeriodConfig;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $unStructIdentifyRange;
    protected $_name = [
        'concurrency' => 'Concurrency',
        'gmtCreate' => 'GmtCreate',
        'id' => 'Id',
        'incrementScan' => 'IncrementScan',
        'instanceId' => 'InstanceId',
        'instantlyScan' => 'InstantlyScan',
        'lastEndTime' => 'LastEndTime',
        'lastFinishTime' => 'LastFinishTime',
        'lastStartTime' => 'LastStartTime',
        'name' => 'Name',
        'regionId' => 'RegionId',
        'scanPeriodConfig' => 'ScanPeriodConfig',
        'status' => 'Status',
        'unStructIdentifyRange' => 'UnStructIdentifyRange',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->concurrency) {
            $res['Concurrency'] = $this->concurrency;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->incrementScan) {
            $res['IncrementScan'] = $this->incrementScan;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->instantlyScan) {
            $res['InstantlyScan'] = $this->instantlyScan;
        }

        if (null !== $this->lastEndTime) {
            $res['LastEndTime'] = $this->lastEndTime;
        }

        if (null !== $this->lastFinishTime) {
            $res['LastFinishTime'] = $this->lastFinishTime;
        }

        if (null !== $this->lastStartTime) {
            $res['LastStartTime'] = $this->lastStartTime;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->scanPeriodConfig) {
            $res['ScanPeriodConfig'] = $this->scanPeriodConfig;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['Concurrency'])) {
            $model->concurrency = $map['Concurrency'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IncrementScan'])) {
            $model->incrementScan = $map['IncrementScan'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['InstantlyScan'])) {
            $model->instantlyScan = $map['InstantlyScan'];
        }

        if (isset($map['LastEndTime'])) {
            $model->lastEndTime = $map['LastEndTime'];
        }

        if (isset($map['LastFinishTime'])) {
            $model->lastFinishTime = $map['LastFinishTime'];
        }

        if (isset($map['LastStartTime'])) {
            $model->lastStartTime = $map['LastStartTime'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ScanPeriodConfig'])) {
            $model->scanPeriodConfig = $map['ScanPeriodConfig'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UnStructIdentifyRange'])) {
            $model->unStructIdentifyRange = $map['UnStructIdentifyRange'];
        }

        return $model;
    }
}
