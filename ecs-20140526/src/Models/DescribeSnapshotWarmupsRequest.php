<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models;

use AlibabaCloud\Dara\Model;

class DescribeSnapshotWarmupsRequest extends Model
{
    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $resourceOwnerId;

    /**
     * @var string[]
     */
    public $snapshotId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string[]
     */
    public $zoneId;
    protected $_name = [
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'regionId' => 'RegionId',
        'resourceOwnerId' => 'ResourceOwnerId',
        'snapshotId' => 'SnapshotId',
        'status' => 'Status',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (\is_array($this->snapshotId)) {
            Model::validateArray($this->snapshotId);
        }
        if (\is_array($this->zoneId)) {
            Model::validateArray($this->zoneId);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
        }

        if (null !== $this->snapshotId) {
            if (\is_array($this->snapshotId)) {
                $res['SnapshotId'] = [];
                $n1 = 0;
                foreach ($this->snapshotId as $item1) {
                    $res['SnapshotId'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->zoneId) {
            if (\is_array($this->zoneId)) {
                $res['ZoneId'] = [];
                $n1 = 0;
                foreach ($this->zoneId as $item1) {
                    $res['ZoneId'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        if (isset($map['SnapshotId'])) {
            if (!empty($map['SnapshotId'])) {
                $model->snapshotId = [];
                $n1 = 0;
                foreach ($map['SnapshotId'] as $item1) {
                    $model->snapshotId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['ZoneId'])) {
            if (!empty($map['ZoneId'])) {
                $model->zoneId = [];
                $n1 = 0;
                foreach ($map['ZoneId'] as $item1) {
                    $model->zoneId[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
