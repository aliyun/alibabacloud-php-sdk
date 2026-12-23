<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Emr\V20210320\Models\ListOperationsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Emr\V20210320\Models\OperationData;
use AlibabaCloud\SDK\Emr\V20210320\Models\StateChangeReason;

class operations extends Model
{
    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var int
     */
    public $costTime;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var string
     */
    public $operateUserId;

    /**
     * @var OperationData
     */
    public $operationData;

    /**
     * @var string
     */
    public $operationId;

    /**
     * @var string
     */
    public $operationState;

    /**
     * @var string
     */
    public $operationStatus;

    /**
     * @var string
     */
    public $operationType;

    /**
     * @var string
     */
    public $parentActivityId;

    /**
     * @var int
     */
    public $progress;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var StateChangeReason
     */
    public $stateChangeReason;

    /**
     * @var string
     */
    public $statusSummary;

    /**
     * @var string[]
     */
    public $supportActions;

    /**
     * @var string
     */
    public $targetResourceIds;

    /**
     * @var string
     */
    public $targetResourceType;
    protected $_name = [
        'clusterId' => 'ClusterId',
        'costTime' => 'CostTime',
        'createTime' => 'CreateTime',
        'description' => 'Description',
        'endTime' => 'EndTime',
        'operateUserId' => 'OperateUserId',
        'operationData' => 'OperationData',
        'operationId' => 'OperationId',
        'operationState' => 'OperationState',
        'operationStatus' => 'OperationStatus',
        'operationType' => 'OperationType',
        'parentActivityId' => 'ParentActivityId',
        'progress' => 'Progress',
        'startTime' => 'StartTime',
        'stateChangeReason' => 'StateChangeReason',
        'statusSummary' => 'StatusSummary',
        'supportActions' => 'SupportActions',
        'targetResourceIds' => 'TargetResourceIds',
        'targetResourceType' => 'TargetResourceType',
    ];

    public function validate()
    {
        if (null !== $this->operationData) {
            $this->operationData->validate();
        }
        if (null !== $this->stateChangeReason) {
            $this->stateChangeReason->validate();
        }
        if (\is_array($this->supportActions)) {
            Model::validateArray($this->supportActions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clusterId) {
            $res['ClusterId'] = $this->clusterId;
        }

        if (null !== $this->costTime) {
            $res['CostTime'] = $this->costTime;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->operateUserId) {
            $res['OperateUserId'] = $this->operateUserId;
        }

        if (null !== $this->operationData) {
            $res['OperationData'] = null !== $this->operationData ? $this->operationData->toArray($noStream) : $this->operationData;
        }

        if (null !== $this->operationId) {
            $res['OperationId'] = $this->operationId;
        }

        if (null !== $this->operationState) {
            $res['OperationState'] = $this->operationState;
        }

        if (null !== $this->operationStatus) {
            $res['OperationStatus'] = $this->operationStatus;
        }

        if (null !== $this->operationType) {
            $res['OperationType'] = $this->operationType;
        }

        if (null !== $this->parentActivityId) {
            $res['ParentActivityId'] = $this->parentActivityId;
        }

        if (null !== $this->progress) {
            $res['Progress'] = $this->progress;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->stateChangeReason) {
            $res['StateChangeReason'] = null !== $this->stateChangeReason ? $this->stateChangeReason->toArray($noStream) : $this->stateChangeReason;
        }

        if (null !== $this->statusSummary) {
            $res['StatusSummary'] = $this->statusSummary;
        }

        if (null !== $this->supportActions) {
            if (\is_array($this->supportActions)) {
                $res['SupportActions'] = [];
                $n1 = 0;
                foreach ($this->supportActions as $item1) {
                    $res['SupportActions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetResourceIds) {
            $res['TargetResourceIds'] = $this->targetResourceIds;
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

        if (isset($map['CostTime'])) {
            $model->costTime = $map['CostTime'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['OperateUserId'])) {
            $model->operateUserId = $map['OperateUserId'];
        }

        if (isset($map['OperationData'])) {
            $model->operationData = OperationData::fromMap($map['OperationData']);
        }

        if (isset($map['OperationId'])) {
            $model->operationId = $map['OperationId'];
        }

        if (isset($map['OperationState'])) {
            $model->operationState = $map['OperationState'];
        }

        if (isset($map['OperationStatus'])) {
            $model->operationStatus = $map['OperationStatus'];
        }

        if (isset($map['OperationType'])) {
            $model->operationType = $map['OperationType'];
        }

        if (isset($map['ParentActivityId'])) {
            $model->parentActivityId = $map['ParentActivityId'];
        }

        if (isset($map['Progress'])) {
            $model->progress = $map['Progress'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['StateChangeReason'])) {
            $model->stateChangeReason = StateChangeReason::fromMap($map['StateChangeReason']);
        }

        if (isset($map['StatusSummary'])) {
            $model->statusSummary = $map['StatusSummary'];
        }

        if (isset($map['SupportActions'])) {
            if (!empty($map['SupportActions'])) {
                $model->supportActions = [];
                $n1 = 0;
                foreach ($map['SupportActions'] as $item1) {
                    $model->supportActions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetResourceIds'])) {
            $model->targetResourceIds = $map['TargetResourceIds'];
        }

        if (isset($map['TargetResourceType'])) {
            $model->targetResourceType = $map['TargetResourceType'];
        }

        return $model;
    }
}
