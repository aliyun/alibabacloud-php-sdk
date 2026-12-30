<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceOperationResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceOperationResponseBody\operation\stateChangeReason;

class operation extends Model
{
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
    public $failReason;

    /**
     * @var string
     */
    public $operationData;

    /**
     * @var string
     */
    public $operationId;

    /**
     * @var string
     */
    public $operationType;

    /**
     * @var string
     */
    public $resourceType;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var stateChangeReason
     */
    public $stateChangeReason;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'description' => 'description',
        'endTime' => 'endTime',
        'failReason' => 'failReason',
        'operationData' => 'operationData',
        'operationId' => 'operationId',
        'operationType' => 'operationType',
        'resourceType' => 'resourceType',
        'startTime' => 'startTime',
        'stateChangeReason' => 'stateChangeReason',
        'status' => 'status',
        'workspaceId' => 'workspaceId',
    ];

    public function validate()
    {
        if (null !== $this->stateChangeReason) {
            $this->stateChangeReason->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->failReason) {
            $res['failReason'] = $this->failReason;
        }

        if (null !== $this->operationData) {
            $res['operationData'] = $this->operationData;
        }

        if (null !== $this->operationId) {
            $res['operationId'] = $this->operationId;
        }

        if (null !== $this->operationType) {
            $res['operationType'] = $this->operationType;
        }

        if (null !== $this->resourceType) {
            $res['resourceType'] = $this->resourceType;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->stateChangeReason) {
            $res['stateChangeReason'] = null !== $this->stateChangeReason ? $this->stateChangeReason->toArray($noStream) : $this->stateChangeReason;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->workspaceId) {
            $res['workspaceId'] = $this->workspaceId;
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
        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['failReason'])) {
            $model->failReason = $map['failReason'];
        }

        if (isset($map['operationData'])) {
            $model->operationData = $map['operationData'];
        }

        if (isset($map['operationId'])) {
            $model->operationId = $map['operationId'];
        }

        if (isset($map['operationType'])) {
            $model->operationType = $map['operationType'];
        }

        if (isset($map['resourceType'])) {
            $model->resourceType = $map['resourceType'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['stateChangeReason'])) {
            $model->stateChangeReason = stateChangeReason::fromMap($map['stateChangeReason']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['workspaceId'])) {
            $model->workspaceId = $map['workspaceId'];
        }

        return $model;
    }
}
