<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsRequest\filter;
use AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsRequest\measures;
use AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsRequest\orderBy;
use AlibabaCloud\SDK\Rds\V20140815\Models\AggregateAuditLogsRequest\timeBucket;

class AggregateAuditLogsRequest extends Model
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
     * @var filter
     */
    public $filter;

    /**
     * @var string[]
     */
    public $groupBy;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var measures[]
     */
    public $measures;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $nodeId;

    /**
     * @var orderBy[]
     */
    public $orderBy;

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
     * @var timeBucket
     */
    public $timeBucket;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'dryRun' => 'DryRun',
        'endTime' => 'EndTime',
        'filter' => 'Filter',
        'groupBy' => 'GroupBy',
        'limit' => 'Limit',
        'measures' => 'Measures',
        'nextToken' => 'NextToken',
        'nodeId' => 'NodeId',
        'orderBy' => 'OrderBy',
        'regionId' => 'RegionId',
        'requireCommitted' => 'RequireCommitted',
        'startTime' => 'StartTime',
        'timeBucket' => 'TimeBucket',
    ];

    public function validate()
    {
        if (null !== $this->filter) {
            $this->filter->validate();
        }
        if (\is_array($this->groupBy)) {
            Model::validateArray($this->groupBy);
        }
        if (\is_array($this->measures)) {
            Model::validateArray($this->measures);
        }
        if (\is_array($this->orderBy)) {
            Model::validateArray($this->orderBy);
        }
        if (null !== $this->timeBucket) {
            $this->timeBucket->validate();
        }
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

        if (null !== $this->filter) {
            $res['Filter'] = null !== $this->filter ? $this->filter->toArray($noStream) : $this->filter;
        }

        if (null !== $this->groupBy) {
            if (\is_array($this->groupBy)) {
                $res['GroupBy'] = [];
                $n1 = 0;
                foreach ($this->groupBy as $item1) {
                    $res['GroupBy'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->measures) {
            if (\is_array($this->measures)) {
                $res['Measures'] = [];
                $n1 = 0;
                foreach ($this->measures as $item1) {
                    $res['Measures'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->nodeId) {
            $res['NodeId'] = $this->nodeId;
        }

        if (null !== $this->orderBy) {
            if (\is_array($this->orderBy)) {
                $res['OrderBy'] = [];
                $n1 = 0;
                foreach ($this->orderBy as $item1) {
                    $res['OrderBy'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->timeBucket) {
            $res['TimeBucket'] = null !== $this->timeBucket ? $this->timeBucket->toArray($noStream) : $this->timeBucket;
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
            $model->filter = filter::fromMap($map['Filter']);
        }

        if (isset($map['GroupBy'])) {
            if (!empty($map['GroupBy'])) {
                $model->groupBy = [];
                $n1 = 0;
                foreach ($map['GroupBy'] as $item1) {
                    $model->groupBy[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['Measures'])) {
            if (!empty($map['Measures'])) {
                $model->measures = [];
                $n1 = 0;
                foreach ($map['Measures'] as $item1) {
                    $model->measures[$n1] = measures::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['NodeId'])) {
            $model->nodeId = $map['NodeId'];
        }

        if (isset($map['OrderBy'])) {
            if (!empty($map['OrderBy'])) {
                $model->orderBy = [];
                $n1 = 0;
                foreach ($map['OrderBy'] as $item1) {
                    $model->orderBy[$n1] = orderBy::fromMap($item1);
                    ++$n1;
                }
            }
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
            $model->timeBucket = timeBucket::fromMap($map['TimeBucket']);
        }

        return $model;
    }
}
