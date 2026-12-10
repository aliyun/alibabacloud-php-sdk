<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class AggregateAuditLogsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $endTime;

    /**
     * @var string
     */
    public $filterShrink;

    /**
     * @var string
     */
    public $groupByShrink;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $measuresShrink;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $nodeId;

    /**
     * @var string
     */
    public $orderByShrink;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var bool
     */
    public $requireCommitted;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var string
     */
    public $timeBucketShrink;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'dryRun' => 'DryRun',
        'endTime' => 'EndTime',
        'filterShrink' => 'Filter',
        'groupByShrink' => 'GroupBy',
        'limit' => 'Limit',
        'measuresShrink' => 'Measures',
        'nextToken' => 'NextToken',
        'nodeId' => 'NodeId',
        'orderByShrink' => 'OrderBy',
        'regionId' => 'RegionId',
        'requireCommitted' => 'RequireCommitted',
        'startTime' => 'StartTime',
        'timeBucketShrink' => 'TimeBucket',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->filterShrink) {
            $res['Filter'] = $this->filterShrink;
        }

        if (null !== $this->groupByShrink) {
            $res['GroupBy'] = $this->groupByShrink;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->measuresShrink) {
            $res['Measures'] = $this->measuresShrink;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->nodeId) {
            $res['NodeId'] = $this->nodeId;
        }

        if (null !== $this->orderByShrink) {
            $res['OrderBy'] = $this->orderByShrink;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requireCommitted) {
            $res['RequireCommitted'] = $this->requireCommitted;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->timeBucketShrink) {
            $res['TimeBucket'] = $this->timeBucketShrink;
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
        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['Filter'])) {
            $model->filterShrink = $map['Filter'];
        }

        if (isset($map['GroupBy'])) {
            $model->groupByShrink = $map['GroupBy'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['Measures'])) {
            $model->measuresShrink = $map['Measures'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['NodeId'])) {
            $model->nodeId = $map['NodeId'];
        }

        if (isset($map['OrderBy'])) {
            $model->orderByShrink = $map['OrderBy'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequireCommitted'])) {
            $model->requireCommitted = $map['RequireCommitted'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['TimeBucket'])) {
            $model->timeBucketShrink = $map['TimeBucket'];
        }

        return $model;
    }
}
