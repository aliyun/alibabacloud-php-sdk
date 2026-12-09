<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionGroupsResponseBody\protectionGroups;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionGroupsResponseBody\protectionGroups\protectionGroup\events;

class protectionGroup extends Model
{
    /**
     * @var string[]
     */
    public $allowActions;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var string
     */
    public $drStorageSetId;

    /**
     * @var string
     */
    public $drStorageSetName;

    /**
     * @var string
     */
    public $drillGroupId;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorParams;

    /**
     * @var events[]
     */
    public $events;

    /**
     * @var int
     */
    public $fullSyncProgress;

    /**
     * @var int
     */
    public $fullSyncRemainingTime;

    /**
     * @var int
     */
    public $fullSyncStartTime;

    /**
     * @var string
     */
    public $groupId;

    /**
     * @var int
     */
    public $lastRto;

    /**
     * @var int
     */
    public $latestRecoveryPoint;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $numberOfEntities;

    /**
     * @var string
     */
    public $primaryZoneId;

    /**
     * @var string
     */
    public $productStorageSetId;

    /**
     * @var string
     */
    public $productStorageSetName;

    /**
     * @var int
     */
    public $realRpo;

    /**
     * @var int
     */
    public $replicaBandwidth;

    /**
     * @var bool
     */
    public $replicationEnabled;

    /**
     * @var int
     */
    public $rpo;

    /**
     * @var string
     */
    public $secondaryZoneId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var int
     */
    public $totalTargetInstances;
    protected $_name = [
        'allowActions' => 'AllowActions',
        'createTime' => 'CreateTime',
        'direction' => 'Direction',
        'drStorageSetId' => 'DrStorageSetId',
        'drStorageSetName' => 'DrStorageSetName',
        'drillGroupId' => 'DrillGroupId',
        'errorCode' => 'ErrorCode',
        'errorParams' => 'ErrorParams',
        'events' => 'Events',
        'fullSyncProgress' => 'FullSyncProgress',
        'fullSyncRemainingTime' => 'FullSyncRemainingTime',
        'fullSyncStartTime' => 'FullSyncStartTime',
        'groupId' => 'GroupId',
        'lastRto' => 'LastRto',
        'latestRecoveryPoint' => 'LatestRecoveryPoint',
        'name' => 'Name',
        'numberOfEntities' => 'NumberOfEntities',
        'primaryZoneId' => 'PrimaryZoneId',
        'productStorageSetId' => 'ProductStorageSetId',
        'productStorageSetName' => 'ProductStorageSetName',
        'realRpo' => 'RealRpo',
        'replicaBandwidth' => 'ReplicaBandwidth',
        'replicationEnabled' => 'ReplicationEnabled',
        'rpo' => 'Rpo',
        'secondaryZoneId' => 'SecondaryZoneId',
        'sitePairId' => 'SitePairId',
        'status' => 'Status',
        'taskId' => 'TaskId',
        'totalTargetInstances' => 'TotalTargetInstances',
    ];

    public function validate()
    {
        if (\is_array($this->allowActions)) {
            Model::validateArray($this->allowActions);
        }
        if (\is_array($this->events)) {
            Model::validateArray($this->events);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowActions) {
            if (\is_array($this->allowActions)) {
                $res['AllowActions'] = [];
                $n1 = 0;
                foreach ($this->allowActions as $item1) {
                    $res['AllowActions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->direction) {
            $res['Direction'] = $this->direction;
        }

        if (null !== $this->drStorageSetId) {
            $res['DrStorageSetId'] = $this->drStorageSetId;
        }

        if (null !== $this->drStorageSetName) {
            $res['DrStorageSetName'] = $this->drStorageSetName;
        }

        if (null !== $this->drillGroupId) {
            $res['DrillGroupId'] = $this->drillGroupId;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorParams) {
            $res['ErrorParams'] = $this->errorParams;
        }

        if (null !== $this->events) {
            if (\is_array($this->events)) {
                $res['Events'] = [];
                $n1 = 0;
                foreach ($this->events as $item1) {
                    $res['Events'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->fullSyncProgress) {
            $res['FullSyncProgress'] = $this->fullSyncProgress;
        }

        if (null !== $this->fullSyncRemainingTime) {
            $res['FullSyncRemainingTime'] = $this->fullSyncRemainingTime;
        }

        if (null !== $this->fullSyncStartTime) {
            $res['FullSyncStartTime'] = $this->fullSyncStartTime;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->lastRto) {
            $res['LastRto'] = $this->lastRto;
        }

        if (null !== $this->latestRecoveryPoint) {
            $res['LatestRecoveryPoint'] = $this->latestRecoveryPoint;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->numberOfEntities) {
            $res['NumberOfEntities'] = $this->numberOfEntities;
        }

        if (null !== $this->primaryZoneId) {
            $res['PrimaryZoneId'] = $this->primaryZoneId;
        }

        if (null !== $this->productStorageSetId) {
            $res['ProductStorageSetId'] = $this->productStorageSetId;
        }

        if (null !== $this->productStorageSetName) {
            $res['ProductStorageSetName'] = $this->productStorageSetName;
        }

        if (null !== $this->realRpo) {
            $res['RealRpo'] = $this->realRpo;
        }

        if (null !== $this->replicaBandwidth) {
            $res['ReplicaBandwidth'] = $this->replicaBandwidth;
        }

        if (null !== $this->replicationEnabled) {
            $res['ReplicationEnabled'] = $this->replicationEnabled;
        }

        if (null !== $this->rpo) {
            $res['Rpo'] = $this->rpo;
        }

        if (null !== $this->secondaryZoneId) {
            $res['SecondaryZoneId'] = $this->secondaryZoneId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->totalTargetInstances) {
            $res['TotalTargetInstances'] = $this->totalTargetInstances;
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
        if (isset($map['AllowActions'])) {
            if (!empty($map['AllowActions'])) {
                $model->allowActions = [];
                $n1 = 0;
                foreach ($map['AllowActions'] as $item1) {
                    $model->allowActions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Direction'])) {
            $model->direction = $map['Direction'];
        }

        if (isset($map['DrStorageSetId'])) {
            $model->drStorageSetId = $map['DrStorageSetId'];
        }

        if (isset($map['DrStorageSetName'])) {
            $model->drStorageSetName = $map['DrStorageSetName'];
        }

        if (isset($map['DrillGroupId'])) {
            $model->drillGroupId = $map['DrillGroupId'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorParams'])) {
            $model->errorParams = $map['ErrorParams'];
        }

        if (isset($map['Events'])) {
            if (!empty($map['Events'])) {
                $model->events = [];
                $n1 = 0;
                foreach ($map['Events'] as $item1) {
                    $model->events[$n1] = events::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['FullSyncProgress'])) {
            $model->fullSyncProgress = $map['FullSyncProgress'];
        }

        if (isset($map['FullSyncRemainingTime'])) {
            $model->fullSyncRemainingTime = $map['FullSyncRemainingTime'];
        }

        if (isset($map['FullSyncStartTime'])) {
            $model->fullSyncStartTime = $map['FullSyncStartTime'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['LastRto'])) {
            $model->lastRto = $map['LastRto'];
        }

        if (isset($map['LatestRecoveryPoint'])) {
            $model->latestRecoveryPoint = $map['LatestRecoveryPoint'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NumberOfEntities'])) {
            $model->numberOfEntities = $map['NumberOfEntities'];
        }

        if (isset($map['PrimaryZoneId'])) {
            $model->primaryZoneId = $map['PrimaryZoneId'];
        }

        if (isset($map['ProductStorageSetId'])) {
            $model->productStorageSetId = $map['ProductStorageSetId'];
        }

        if (isset($map['ProductStorageSetName'])) {
            $model->productStorageSetName = $map['ProductStorageSetName'];
        }

        if (isset($map['RealRpo'])) {
            $model->realRpo = $map['RealRpo'];
        }

        if (isset($map['ReplicaBandwidth'])) {
            $model->replicaBandwidth = $map['ReplicaBandwidth'];
        }

        if (isset($map['ReplicationEnabled'])) {
            $model->replicationEnabled = $map['ReplicationEnabled'];
        }

        if (isset($map['Rpo'])) {
            $model->rpo = $map['Rpo'];
        }

        if (isset($map['SecondaryZoneId'])) {
            $model->secondaryZoneId = $map['SecondaryZoneId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TotalTargetInstances'])) {
            $model->totalTargetInstances = $map['TotalTargetInstances'];
        }

        return $model;
    }
}
