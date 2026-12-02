<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity;

use AlibabaCloud\Dara\Model;

class cdrExtendDTO extends Model
{
    /**
     * @var string
     */
    public $protectionInstanceId;

    /**
     * @var int
     */
    public $recoveryCpu;

    /**
     * @var string
     */
    public $recoveryDiskCategory;

    /**
     * @var string
     */
    public $recoveryEipAddressId;

    /**
     * @var string
     */
    public $recoveryInstanceName;

    /**
     * @var string
     */
    public $recoveryInstanceType;

    /**
     * @var int
     */
    public $recoveryMemory;

    /**
     * @var string
     */
    public $recoveryPointId;

    /**
     * @var int
     */
    public $recoveryPointTime;

    /**
     * @var string
     */
    public $recoveryPostScriptContent;

    /**
     * @var string
     */
    public $recoveryPostScriptType;

    /**
     * @var string
     */
    public $recoveryStorageSetId;

    /**
     * @var int
     */
    public $recoveryStorageSetPartitionNumber;

    /**
     * @var bool
     */
    public $replicationUseOriginalInstance;
    protected $_name = [
        'protectionInstanceId' => 'ProtectionInstanceId',
        'recoveryCpu' => 'RecoveryCpu',
        'recoveryDiskCategory' => 'RecoveryDiskCategory',
        'recoveryEipAddressId' => 'RecoveryEipAddressId',
        'recoveryInstanceName' => 'RecoveryInstanceName',
        'recoveryInstanceType' => 'RecoveryInstanceType',
        'recoveryMemory' => 'RecoveryMemory',
        'recoveryPointId' => 'RecoveryPointId',
        'recoveryPointTime' => 'RecoveryPointTime',
        'recoveryPostScriptContent' => 'RecoveryPostScriptContent',
        'recoveryPostScriptType' => 'RecoveryPostScriptType',
        'recoveryStorageSetId' => 'RecoveryStorageSetId',
        'recoveryStorageSetPartitionNumber' => 'RecoveryStorageSetPartitionNumber',
        'replicationUseOriginalInstance' => 'ReplicationUseOriginalInstance',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->protectionInstanceId) {
            $res['ProtectionInstanceId'] = $this->protectionInstanceId;
        }

        if (null !== $this->recoveryCpu) {
            $res['RecoveryCpu'] = $this->recoveryCpu;
        }

        if (null !== $this->recoveryDiskCategory) {
            $res['RecoveryDiskCategory'] = $this->recoveryDiskCategory;
        }

        if (null !== $this->recoveryEipAddressId) {
            $res['RecoveryEipAddressId'] = $this->recoveryEipAddressId;
        }

        if (null !== $this->recoveryInstanceName) {
            $res['RecoveryInstanceName'] = $this->recoveryInstanceName;
        }

        if (null !== $this->recoveryInstanceType) {
            $res['RecoveryInstanceType'] = $this->recoveryInstanceType;
        }

        if (null !== $this->recoveryMemory) {
            $res['RecoveryMemory'] = $this->recoveryMemory;
        }

        if (null !== $this->recoveryPointId) {
            $res['RecoveryPointId'] = $this->recoveryPointId;
        }

        if (null !== $this->recoveryPointTime) {
            $res['RecoveryPointTime'] = $this->recoveryPointTime;
        }

        if (null !== $this->recoveryPostScriptContent) {
            $res['RecoveryPostScriptContent'] = $this->recoveryPostScriptContent;
        }

        if (null !== $this->recoveryPostScriptType) {
            $res['RecoveryPostScriptType'] = $this->recoveryPostScriptType;
        }

        if (null !== $this->recoveryStorageSetId) {
            $res['RecoveryStorageSetId'] = $this->recoveryStorageSetId;
        }

        if (null !== $this->recoveryStorageSetPartitionNumber) {
            $res['RecoveryStorageSetPartitionNumber'] = $this->recoveryStorageSetPartitionNumber;
        }

        if (null !== $this->replicationUseOriginalInstance) {
            $res['ReplicationUseOriginalInstance'] = $this->replicationUseOriginalInstance;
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
        if (isset($map['ProtectionInstanceId'])) {
            $model->protectionInstanceId = $map['ProtectionInstanceId'];
        }

        if (isset($map['RecoveryCpu'])) {
            $model->recoveryCpu = $map['RecoveryCpu'];
        }

        if (isset($map['RecoveryDiskCategory'])) {
            $model->recoveryDiskCategory = $map['RecoveryDiskCategory'];
        }

        if (isset($map['RecoveryEipAddressId'])) {
            $model->recoveryEipAddressId = $map['RecoveryEipAddressId'];
        }

        if (isset($map['RecoveryInstanceName'])) {
            $model->recoveryInstanceName = $map['RecoveryInstanceName'];
        }

        if (isset($map['RecoveryInstanceType'])) {
            $model->recoveryInstanceType = $map['RecoveryInstanceType'];
        }

        if (isset($map['RecoveryMemory'])) {
            $model->recoveryMemory = $map['RecoveryMemory'];
        }

        if (isset($map['RecoveryPointId'])) {
            $model->recoveryPointId = $map['RecoveryPointId'];
        }

        if (isset($map['RecoveryPointTime'])) {
            $model->recoveryPointTime = $map['RecoveryPointTime'];
        }

        if (isset($map['RecoveryPostScriptContent'])) {
            $model->recoveryPostScriptContent = $map['RecoveryPostScriptContent'];
        }

        if (isset($map['RecoveryPostScriptType'])) {
            $model->recoveryPostScriptType = $map['RecoveryPostScriptType'];
        }

        if (isset($map['RecoveryStorageSetId'])) {
            $model->recoveryStorageSetId = $map['RecoveryStorageSetId'];
        }

        if (isset($map['RecoveryStorageSetPartitionNumber'])) {
            $model->recoveryStorageSetPartitionNumber = $map['RecoveryStorageSetPartitionNumber'];
        }

        if (isset($map['ReplicationUseOriginalInstance'])) {
            $model->replicationUseOriginalInstance = $map['ReplicationUseOriginalInstance'];
        }

        return $model;
    }
}
