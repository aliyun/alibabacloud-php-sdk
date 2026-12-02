<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity\cdrExtendDTO;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity\events;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity\failoverStrategy;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity\replicationStrategy;

class protectionEntity extends Model
{
    /**
     * @var int
     */
    public $actualRpo;

    /**
     * @var string[]
     */
    public $allowActions;

    /**
     * @var cdrExtendDTO
     */
    public $cdrExtendDTO;

    /**
     * @var bool
     */
    public $deletionProtection;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var int
     */
    public $diskCount;

    /**
     * @var int
     */
    public $diskSize;

    /**
     * @var string
     */
    public $drChargeType;

    /**
     * @var string
     */
    public $drInstanceId;

    /**
     * @var string
     */
    public $drInstanceName;

    /**
     * @var string
     */
    public $drillInstanceId;

    /**
     * @var string
     */
    public $drillInstanceName;

    /**
     * @var string
     */
    public $drillStatus;

    /**
     * @var string
     */
    public $entityId;

    /**
     * @var string
     */
    public $errno;

    /**
     * @var events[]
     */
    public $events;

    /**
     * @var int
     */
    public $expectRpo;

    /**
     * @var failoverStrategy
     */
    public $failoverStrategy;

    /**
     * @var int
     */
    public $fullSyncCurrentSize;

    /**
     * @var int
     */
    public $fullSyncProgress;

    /**
     * @var int
     */
    public $fullSyncStartTime;

    /**
     * @var int
     */
    public $fullSyncTotalSize;

    /**
     * @var string
     */
    public $groupId;

    /**
     * @var string
     */
    public $productChargeType;

    /**
     * @var string
     */
    public $productInstanceId;

    /**
     * @var string
     */
    public $productInstanceName;

    /**
     * @var string
     */
    public $protectionInstanceId;

    /**
     * @var string
     */
    public $recoveredInstanceId;

    /**
     * @var string
     */
    public $recoveredInstanceName;

    /**
     * @var string
     */
    public $replicationHealth;

    /**
     * @var string
     */
    public $replicationInstanceId;

    /**
     * @var string
     */
    public $replicationInstanceName;

    /**
     * @var replicationStrategy
     */
    public $replicationStrategy;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $sourceInstanceId;

    /**
     * @var string
     */
    public $sourceInstanceName;

    /**
     * @var string
     */
    public $startProtectTimestamp;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $targetInstanceId;

    /**
     * @var string
     */
    public $targetInstanceName;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $testRecoveredInstanceId;

    /**
     * @var string
     */
    public $testRecoveredInstanceName;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'actualRpo' => 'ActualRpo',
        'allowActions' => 'AllowActions',
        'cdrExtendDTO' => 'CdrExtendDTO',
        'deletionProtection' => 'DeletionProtection',
        'direction' => 'Direction',
        'diskCount' => 'DiskCount',
        'diskSize' => 'DiskSize',
        'drChargeType' => 'DrChargeType',
        'drInstanceId' => 'DrInstanceId',
        'drInstanceName' => 'DrInstanceName',
        'drillInstanceId' => 'DrillInstanceId',
        'drillInstanceName' => 'DrillInstanceName',
        'drillStatus' => 'DrillStatus',
        'entityId' => 'EntityId',
        'errno' => 'Errno',
        'events' => 'Events',
        'expectRpo' => 'ExpectRpo',
        'failoverStrategy' => 'FailoverStrategy',
        'fullSyncCurrentSize' => 'FullSyncCurrentSize',
        'fullSyncProgress' => 'FullSyncProgress',
        'fullSyncStartTime' => 'FullSyncStartTime',
        'fullSyncTotalSize' => 'FullSyncTotalSize',
        'groupId' => 'GroupId',
        'productChargeType' => 'ProductChargeType',
        'productInstanceId' => 'ProductInstanceId',
        'productInstanceName' => 'ProductInstanceName',
        'protectionInstanceId' => 'ProtectionInstanceId',
        'recoveredInstanceId' => 'RecoveredInstanceId',
        'recoveredInstanceName' => 'RecoveredInstanceName',
        'replicationHealth' => 'ReplicationHealth',
        'replicationInstanceId' => 'ReplicationInstanceId',
        'replicationInstanceName' => 'ReplicationInstanceName',
        'replicationStrategy' => 'ReplicationStrategy',
        'sitePairId' => 'SitePairId',
        'sourceInstanceId' => 'SourceInstanceId',
        'sourceInstanceName' => 'SourceInstanceName',
        'startProtectTimestamp' => 'StartProtectTimestamp',
        'status' => 'Status',
        'targetInstanceId' => 'TargetInstanceId',
        'targetInstanceName' => 'TargetInstanceName',
        'taskId' => 'TaskId',
        'testRecoveredInstanceId' => 'TestRecoveredInstanceId',
        'testRecoveredInstanceName' => 'TestRecoveredInstanceName',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->allowActions)) {
            Model::validateArray($this->allowActions);
        }
        if (null !== $this->cdrExtendDTO) {
            $this->cdrExtendDTO->validate();
        }
        if (\is_array($this->events)) {
            Model::validateArray($this->events);
        }
        if (null !== $this->failoverStrategy) {
            $this->failoverStrategy->validate();
        }
        if (null !== $this->replicationStrategy) {
            $this->replicationStrategy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actualRpo) {
            $res['ActualRpo'] = $this->actualRpo;
        }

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

        if (null !== $this->cdrExtendDTO) {
            $res['CdrExtendDTO'] = null !== $this->cdrExtendDTO ? $this->cdrExtendDTO->toArray($noStream) : $this->cdrExtendDTO;
        }

        if (null !== $this->deletionProtection) {
            $res['DeletionProtection'] = $this->deletionProtection;
        }

        if (null !== $this->direction) {
            $res['Direction'] = $this->direction;
        }

        if (null !== $this->diskCount) {
            $res['DiskCount'] = $this->diskCount;
        }

        if (null !== $this->diskSize) {
            $res['DiskSize'] = $this->diskSize;
        }

        if (null !== $this->drChargeType) {
            $res['DrChargeType'] = $this->drChargeType;
        }

        if (null !== $this->drInstanceId) {
            $res['DrInstanceId'] = $this->drInstanceId;
        }

        if (null !== $this->drInstanceName) {
            $res['DrInstanceName'] = $this->drInstanceName;
        }

        if (null !== $this->drillInstanceId) {
            $res['DrillInstanceId'] = $this->drillInstanceId;
        }

        if (null !== $this->drillInstanceName) {
            $res['DrillInstanceName'] = $this->drillInstanceName;
        }

        if (null !== $this->drillStatus) {
            $res['DrillStatus'] = $this->drillStatus;
        }

        if (null !== $this->entityId) {
            $res['EntityId'] = $this->entityId;
        }

        if (null !== $this->errno) {
            $res['Errno'] = $this->errno;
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

        if (null !== $this->expectRpo) {
            $res['ExpectRpo'] = $this->expectRpo;
        }

        if (null !== $this->failoverStrategy) {
            $res['FailoverStrategy'] = null !== $this->failoverStrategy ? $this->failoverStrategy->toArray($noStream) : $this->failoverStrategy;
        }

        if (null !== $this->fullSyncCurrentSize) {
            $res['FullSyncCurrentSize'] = $this->fullSyncCurrentSize;
        }

        if (null !== $this->fullSyncProgress) {
            $res['FullSyncProgress'] = $this->fullSyncProgress;
        }

        if (null !== $this->fullSyncStartTime) {
            $res['FullSyncStartTime'] = $this->fullSyncStartTime;
        }

        if (null !== $this->fullSyncTotalSize) {
            $res['FullSyncTotalSize'] = $this->fullSyncTotalSize;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->productChargeType) {
            $res['ProductChargeType'] = $this->productChargeType;
        }

        if (null !== $this->productInstanceId) {
            $res['ProductInstanceId'] = $this->productInstanceId;
        }

        if (null !== $this->productInstanceName) {
            $res['ProductInstanceName'] = $this->productInstanceName;
        }

        if (null !== $this->protectionInstanceId) {
            $res['ProtectionInstanceId'] = $this->protectionInstanceId;
        }

        if (null !== $this->recoveredInstanceId) {
            $res['RecoveredInstanceId'] = $this->recoveredInstanceId;
        }

        if (null !== $this->recoveredInstanceName) {
            $res['RecoveredInstanceName'] = $this->recoveredInstanceName;
        }

        if (null !== $this->replicationHealth) {
            $res['ReplicationHealth'] = $this->replicationHealth;
        }

        if (null !== $this->replicationInstanceId) {
            $res['ReplicationInstanceId'] = $this->replicationInstanceId;
        }

        if (null !== $this->replicationInstanceName) {
            $res['ReplicationInstanceName'] = $this->replicationInstanceName;
        }

        if (null !== $this->replicationStrategy) {
            $res['ReplicationStrategy'] = null !== $this->replicationStrategy ? $this->replicationStrategy->toArray($noStream) : $this->replicationStrategy;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->sourceInstanceId) {
            $res['SourceInstanceId'] = $this->sourceInstanceId;
        }

        if (null !== $this->sourceInstanceName) {
            $res['SourceInstanceName'] = $this->sourceInstanceName;
        }

        if (null !== $this->startProtectTimestamp) {
            $res['StartProtectTimestamp'] = $this->startProtectTimestamp;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->targetInstanceId) {
            $res['TargetInstanceId'] = $this->targetInstanceId;
        }

        if (null !== $this->targetInstanceName) {
            $res['TargetInstanceName'] = $this->targetInstanceName;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->testRecoveredInstanceId) {
            $res['TestRecoveredInstanceId'] = $this->testRecoveredInstanceId;
        }

        if (null !== $this->testRecoveredInstanceName) {
            $res['TestRecoveredInstanceName'] = $this->testRecoveredInstanceName;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['ActualRpo'])) {
            $model->actualRpo = $map['ActualRpo'];
        }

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

        if (isset($map['CdrExtendDTO'])) {
            $model->cdrExtendDTO = cdrExtendDTO::fromMap($map['CdrExtendDTO']);
        }

        if (isset($map['DeletionProtection'])) {
            $model->deletionProtection = $map['DeletionProtection'];
        }

        if (isset($map['Direction'])) {
            $model->direction = $map['Direction'];
        }

        if (isset($map['DiskCount'])) {
            $model->diskCount = $map['DiskCount'];
        }

        if (isset($map['DiskSize'])) {
            $model->diskSize = $map['DiskSize'];
        }

        if (isset($map['DrChargeType'])) {
            $model->drChargeType = $map['DrChargeType'];
        }

        if (isset($map['DrInstanceId'])) {
            $model->drInstanceId = $map['DrInstanceId'];
        }

        if (isset($map['DrInstanceName'])) {
            $model->drInstanceName = $map['DrInstanceName'];
        }

        if (isset($map['DrillInstanceId'])) {
            $model->drillInstanceId = $map['DrillInstanceId'];
        }

        if (isset($map['DrillInstanceName'])) {
            $model->drillInstanceName = $map['DrillInstanceName'];
        }

        if (isset($map['DrillStatus'])) {
            $model->drillStatus = $map['DrillStatus'];
        }

        if (isset($map['EntityId'])) {
            $model->entityId = $map['EntityId'];
        }

        if (isset($map['Errno'])) {
            $model->errno = $map['Errno'];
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

        if (isset($map['ExpectRpo'])) {
            $model->expectRpo = $map['ExpectRpo'];
        }

        if (isset($map['FailoverStrategy'])) {
            $model->failoverStrategy = failoverStrategy::fromMap($map['FailoverStrategy']);
        }

        if (isset($map['FullSyncCurrentSize'])) {
            $model->fullSyncCurrentSize = $map['FullSyncCurrentSize'];
        }

        if (isset($map['FullSyncProgress'])) {
            $model->fullSyncProgress = $map['FullSyncProgress'];
        }

        if (isset($map['FullSyncStartTime'])) {
            $model->fullSyncStartTime = $map['FullSyncStartTime'];
        }

        if (isset($map['FullSyncTotalSize'])) {
            $model->fullSyncTotalSize = $map['FullSyncTotalSize'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['ProductChargeType'])) {
            $model->productChargeType = $map['ProductChargeType'];
        }

        if (isset($map['ProductInstanceId'])) {
            $model->productInstanceId = $map['ProductInstanceId'];
        }

        if (isset($map['ProductInstanceName'])) {
            $model->productInstanceName = $map['ProductInstanceName'];
        }

        if (isset($map['ProtectionInstanceId'])) {
            $model->protectionInstanceId = $map['ProtectionInstanceId'];
        }

        if (isset($map['RecoveredInstanceId'])) {
            $model->recoveredInstanceId = $map['RecoveredInstanceId'];
        }

        if (isset($map['RecoveredInstanceName'])) {
            $model->recoveredInstanceName = $map['RecoveredInstanceName'];
        }

        if (isset($map['ReplicationHealth'])) {
            $model->replicationHealth = $map['ReplicationHealth'];
        }

        if (isset($map['ReplicationInstanceId'])) {
            $model->replicationInstanceId = $map['ReplicationInstanceId'];
        }

        if (isset($map['ReplicationInstanceName'])) {
            $model->replicationInstanceName = $map['ReplicationInstanceName'];
        }

        if (isset($map['ReplicationStrategy'])) {
            $model->replicationStrategy = replicationStrategy::fromMap($map['ReplicationStrategy']);
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SourceInstanceId'])) {
            $model->sourceInstanceId = $map['SourceInstanceId'];
        }

        if (isset($map['SourceInstanceName'])) {
            $model->sourceInstanceName = $map['SourceInstanceName'];
        }

        if (isset($map['StartProtectTimestamp'])) {
            $model->startProtectTimestamp = $map['StartProtectTimestamp'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TargetInstanceId'])) {
            $model->targetInstanceId = $map['TargetInstanceId'];
        }

        if (isset($map['TargetInstanceName'])) {
            $model->targetInstanceName = $map['TargetInstanceName'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TestRecoveredInstanceId'])) {
            $model->testRecoveredInstanceId = $map['TestRecoveredInstanceId'];
        }

        if (isset($map['TestRecoveredInstanceName'])) {
            $model->testRecoveredInstanceName = $map['TestRecoveredInstanceName'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
