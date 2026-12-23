<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Emr\V20210320\Models;

use AlibabaCloud\Dara\Model;

class ListOperationsRequest extends Model
{
    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var int
     */
    public $endTime;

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
    public $operateUserId;

    /**
     * @var string[]
     */
    public $operationIds;

    /**
     * @var string
     */
    public $operationState;

    /**
     * @var string[]
     */
    public $operationStates;

    /**
     * @var string
     */
    public $operationType;

    /**
     * @var string
     */
    public $parentActivityId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $statusSummary;

    /**
     * @var Tag[]
     */
    public $tags;

    /**
     * @var string
     */
    public $targetResourceType;
    protected $_name = [
        'clusterId' => 'ClusterId',
        'endTime' => 'EndTime',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'operateUserId' => 'OperateUserId',
        'operationIds' => 'OperationIds',
        'operationState' => 'OperationState',
        'operationStates' => 'OperationStates',
        'operationType' => 'OperationType',
        'parentActivityId' => 'ParentActivityId',
        'regionId' => 'RegionId',
        'startTime' => 'StartTime',
        'statusSummary' => 'StatusSummary',
        'tags' => 'Tags',
        'targetResourceType' => 'TargetResourceType',
    ];

    public function validate()
    {
        if (\is_array($this->operationIds)) {
            Model::validateArray($this->operationIds);
        }
        if (\is_array($this->operationStates)) {
            Model::validateArray($this->operationStates);
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clusterId) {
            $res['ClusterId'] = $this->clusterId;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->operateUserId) {
            $res['OperateUserId'] = $this->operateUserId;
        }

        if (null !== $this->operationIds) {
            if (\is_array($this->operationIds)) {
                $res['OperationIds'] = [];
                $n1 = 0;
                foreach ($this->operationIds as $item1) {
                    $res['OperationIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->operationState) {
            $res['OperationState'] = $this->operationState;
        }

        if (null !== $this->operationStates) {
            if (\is_array($this->operationStates)) {
                $res['OperationStates'] = [];
                $n1 = 0;
                foreach ($this->operationStates as $item1) {
                    $res['OperationStates'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->operationType) {
            $res['OperationType'] = $this->operationType;
        }

        if (null !== $this->parentActivityId) {
            $res['ParentActivityId'] = $this->parentActivityId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->statusSummary) {
            $res['StatusSummary'] = $this->statusSummary;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['Tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['Tags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetResourceType) {
            $res['TargetResourceType'] = $this->targetResourceType;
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
        if (isset($map['ClusterId'])) {
            $model->clusterId = $map['ClusterId'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['OperateUserId'])) {
            $model->operateUserId = $map['OperateUserId'];
        }

        if (isset($map['OperationIds'])) {
            if (!empty($map['OperationIds'])) {
                $model->operationIds = [];
                $n1 = 0;
                foreach ($map['OperationIds'] as $item1) {
                    $model->operationIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['OperationState'])) {
            $model->operationState = $map['OperationState'];
        }

        if (isset($map['OperationStates'])) {
            if (!empty($map['OperationStates'])) {
                $model->operationStates = [];
                $n1 = 0;
                foreach ($map['OperationStates'] as $item1) {
                    $model->operationStates[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['OperationType'])) {
            $model->operationType = $map['OperationType'];
        }

        if (isset($map['ParentActivityId'])) {
            $model->parentActivityId = $map['ParentActivityId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['StatusSummary'])) {
            $model->statusSummary = $map['StatusSummary'];
        }

        if (isset($map['Tags'])) {
            if (!empty($map['Tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['Tags'] as $item1) {
                    $model->tags[$n1] = Tag::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetResourceType'])) {
            $model->targetResourceType = $map['TargetResourceType'];
        }

        return $model;
    }
}
